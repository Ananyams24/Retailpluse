<?php
session_start();
include 'conn.php';

header('Content-Type: application/json');

$response = ['success' => false];
$shop_owner_id = $_SESSION['shop_owner_id'] ?? null;

if (!$shop_owner_id) {
    echo json_encode($response);
    exit();
}

$action = $_POST['action'] ?? '';
$cart_id = intval($_POST['cart_id'] ?? 0);
$quantity = 1;

if ($action === 'remove') {
    $stmt = $conn->prepare("DELETE FROM cart WHERE id = ? AND shop_owner_id = ?");
    $stmt->bind_param("ii", $cart_id, $shop_owner_id);
    $stmt->execute();
    $stmt->close();
} elseif ($action === 'update') {
    $quantity = intval($_POST['quantity'] ?? 1);
    if ($quantity < 1)
        $quantity = 1;

    // Get stock info
    $stmt = $conn->prepare("SELECT p.stock, c.product_id FROM cart c JOIN products p ON c.product_id = p.id WHERE c.id = ? AND c.shop_owner_id = ?");
    $stmt->bind_param("ii", $cart_id, $shop_owner_id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$product) {
        echo json_encode(['success' => false, 'message' => 'Product not found.']);
        exit;
    }

    if ($quantity > $product['stock']) {
        echo json_encode([
            'success' => false,
            'message' => "Only {$product['stock']} item(s) available in stock.",
            'quantity' => $product['stock']
        ]);
        exit;
    }

    // Update cart quantity
    $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND shop_owner_id = ?");
    $stmt->bind_param("iii", $quantity, $cart_id, $shop_owner_id);
    $stmt->execute();
    $stmt->close();
}

// Recalculate all totals
$subtotal = 0;
$updated_subtotal = 0;
$cart_count = 0;

$stmt = $conn->prepare("SELECT p.sp_per_unit, c.quantity, c.id 
                        FROM cart c 
                        JOIN products p ON c.product_id = p.id 
                        WHERE c.shop_owner_id = ?");
$stmt->bind_param("i", $shop_owner_id);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $item_total = $row['sp_per_unit'] * $row['quantity'];
    if ($row['id'] == $cart_id) {
        $updated_subtotal = number_format($item_total, 2);
        $quantity = $row['quantity'];
    }
    $subtotal += $item_total;
    $cart_count++;
}
$stmt->close();

// Tax and shipping logic
$tax = $subtotal * 0.05;
$shipping = ($subtotal < 500 && $cart_count > 0) ? 50 : 0;
$grand_total = $subtotal + $tax + $shipping;

$response = [
    'success' => true,
    'quantity' => $quantity,
    'subtotal' => $updated_subtotal,
    'subtotal_amount' => number_format($subtotal, 2),
    'tax' => number_format($tax, 2),
    'shipping' => $shipping == 0 ? 'Free' : number_format($shipping, 2),
    'grand_total' => number_format($grand_total, 2),
    'cart_count' => $cart_count
];

echo json_encode($response);
