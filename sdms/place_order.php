<?php
session_start();
header('Content-Type: application/json');
include 'conn.php';

// Enable error reporting (remove in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Check login
if (!isset($_SESSION['shop_owner_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

$shop_owner_id = $_SESSION['shop_owner_id'];

// Collect inputs
$phone          = $_POST['phone'] ?? '';
$city           = $_POST['city'] ?? '';
$state          = $_POST['state'] ?? '';
$district       = $_POST['district'] ?? '';
$address        = $_POST['address'] ?? '';
$pincode        = $_POST['pincode'] ?? '';
$payment_method = $_POST['payment_method'] ?? 'cod';
$transaction_id = !empty($_POST['transaction_id']) ? $_POST['transaction_id'] : null; // NULL if empty

// Fetch cart
$stmt = $conn->prepare("
    SELECT c.id as cart_id, p.id as product_id, p.name, p.image, p.sp_per_unit, p.cp_per_unit, p.stock, c.quantity 
    FROM cart c 
    JOIN products p ON c.product_id = p.id 
    WHERE c.shop_owner_id = ?
");
$stmt->bind_param("i", $shop_owner_id);
$stmt->execute();
$result = $stmt->get_result();

$items = [];
$subtotal = 0;

while ($row = $result->fetch_assoc()) {
    $row['subtotal'] = $row['sp_per_unit'] * $row['quantity'];
    $subtotal += $row['subtotal'];
    $items[] = $row;
}

if (empty($items)) {
    echo json_encode(['success' => false, 'message' => 'Cart is empty']);
    exit();
}

// Totals
$tax = round($subtotal * 0.05, 2);
$shipping = ($subtotal > 0 && $subtotal < 500) ? 50 : 0;
$grand_total = $subtotal + $tax + $shipping;

try {
    // Start transaction
    $conn->begin_transaction();

    // Insert order
    $order_stmt = $conn->prepare("
    INSERT INTO orders 
    (shop_owner_id, phone, city, address, pincode, payment_method, subtotal, tax, shipping, grand_total, transaction_id, state, district, status, created_at) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending', NOW())
");

$order_stmt->bind_param(
    "isssssdddssss",
    $shop_owner_id,   // i
    $phone,           // s
    $city,            // s
    $address,         // s
    $pincode,         // s
    $payment_method,  // s
    $subtotal,        // d
    $tax,             // d
    $shipping,        // d
    $grand_total,     // d
    $transaction_id,  // s ✅ now correct
    $state,           // s
    $district         // s
);


    if (!$order_stmt->execute()) {
        throw new Exception("Order insert failed: " . $order_stmt->error);
    }

    $order_id = $order_stmt->insert_id;

    // Insert items + update stock
    $item_stmt = $conn->prepare("
        INSERT INTO order_items (order_id, product_id, product_name, product_image, quantity, selling_price, cost_price, subtotal, gross_profit) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stock_stmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");

    foreach ($items as $item) {
        $quantity       = $item['quantity'];
        $sp             = $item['sp_per_unit'];
        $cp             = $item['cp_per_unit'];
        $item_subtotal  = $sp * $quantity;
        $gross_profit   = ($sp - $cp) * $quantity;

        $item_stmt->bind_param(
            "iissidddd",
            $order_id,
            $item['product_id'],
            $item['name'],
            $item['image'],
            $quantity,
            $sp,
            $cp,
            $item_subtotal,
            $gross_profit
        );
        if (!$item_stmt->execute()) {
            throw new Exception("Order item insert failed: " . $item_stmt->error);
        }

        $stock_stmt->bind_param("ii", $quantity, $item['product_id']);
        if (!$stock_stmt->execute()) {
            throw new Exception("Stock update failed: " . $stock_stmt->error);
        }
    }

    // Clear cart
    $clear_stmt = $conn->prepare("DELETE FROM cart WHERE shop_owner_id = ?");
    $clear_stmt->bind_param("i", $shop_owner_id);
    if (!$clear_stmt->execute()) {
        throw new Exception("Cart clear failed: " . $clear_stmt->error);
    }

    // Commit transaction
    $conn->commit();

    echo json_encode(['success' => true, 'message' => 'Your order has been placed successfully!']);

} catch (Exception $e) {
    // Rollback on error
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => 'Order failed: ' . $e->getMessage()]);
}
?>
