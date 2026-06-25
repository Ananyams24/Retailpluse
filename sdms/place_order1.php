<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
include 'conn.php';

if (!isset($_SESSION['shop_owner_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

$shop_owner_id = $_SESSION['shop_owner_id'];
$phone = $_POST['phone'];
$city = $_POST['city'];
$address = $_POST['address'];
$pincode = $_POST['pincode'];
$payment_method = $_POST['payment_method'] ?? 'cod';

// Validation
if (empty($phone) || empty($city) || empty($address) || empty($pincode)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required.']);
    exit();
}

// Fetch cart items
$stmt = $conn->prepare("SELECT c.id as cart_id, p.id as product_id, p.name, p.image, p.sp_per_unit, p.cp_per_unit, p.stock, c.quantity 
                        FROM cart c 
                        JOIN products p ON c.product_id = p.id 
                        WHERE c.shop_owner_id = ?");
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

$tax = round($subtotal * 0.05, 2);
$shipping = $subtotal > 0 && $subtotal < 500 ? 50 : 0;
$grand_total = $subtotal + $tax + $shipping;

// Insert into orders table
$order_stmt = $conn->prepare("INSERT INTO orders (shop_owner_id, phone, city, address, pincode, payment_method, subtotal, tax, shipping, grand_total) 
                              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$order_stmt->bind_param("isssssdddd", $shop_owner_id, $phone, $city, $address, $pincode, $payment_method, $subtotal, $tax, $shipping, $grand_total);

if ($order_stmt->execute()) {
    $order_id = $order_stmt->insert_id;

    // Insert order items and update stock
    $item_stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, selling_price, cost_price, subtotal, gross_profit) 
                                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

    $stock_stmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");

    foreach ($items as $item) {
        $quantity = $item['quantity'];
        $sp = $item['sp_per_unit'];
        $cp = $item['cp_per_unit'];
        $item_subtotal = $sp * $quantity;
        $gross_profit = ($sp - $cp) * $quantity;

        $item_stmt->bind_param(
            "iisidddd",
            $order_id,
            $item['product_id'],
            $item['name'],
            $quantity,
            $sp,
            $cp,
            $item_subtotal,
            $gross_profit
        );
        $item_stmt->execute();

        $stock_stmt->bind_param("ii", $quantity, $item['product_id']);
        $stock_stmt->execute();
    }

    // Clear cart
    $clear_stmt = $conn->prepare("DELETE FROM cart WHERE shop_owner_id = ?");
    $clear_stmt->bind_param("i", $shop_owner_id);
    $clear_stmt->execute();

    echo json_encode(['success' => true, 'message' => 'Your order has been placed successfully!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Order placement failed: ' . $order_stmt->error]);
}
?>
