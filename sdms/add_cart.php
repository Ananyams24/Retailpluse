<?php
session_start();
include 'conn.php';

header('Content-Type: text/plain');

if (!isset($_SESSION['shop_owner_id'])) {
    echo "Please login first.";
    exit();
}

$shop_owner_id = $_SESSION['shop_owner_id'];
$product_id = $_POST['product_id'] ?? null;
$quantity = (int) ($_POST['quantity'] ?? 1);

if (!$product_id || $quantity < 1) {
    echo "Invalid product or quantity.";
    exit();
}

// Step 1: Get product stock
$stmt = $conn->prepare("SELECT stock FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();

if (!$product) {
    echo "Product not found.";
    exit();
}

$stock = $product['stock'];

// Step 2: Check if product already in cart
$stmt = $conn->prepare("SELECT id, quantity FROM cart WHERE shop_owner_id = ? AND product_id = ?");
$stmt->bind_param("ii", $shop_owner_id, $product_id);
$stmt->execute();
$result = $stmt->get_result();
$existing = $result->fetch_assoc();
$stmt->close();

$current_quantity = $existing ? $existing['quantity'] : 0;
$new_quantity = $current_quantity + $quantity;

if ($new_quantity > $stock) {
    echo "Only $stock items in stock. You already have $current_quantity in cart.";
    exit();
}

// Step 3: Add or Update cart
if ($existing) {
    $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
    $stmt->bind_param("ii", $new_quantity, $existing['id']);
    $stmt->execute();
    $stmt->close();
} else {
    $stmt = $conn->prepare("INSERT INTO cart (shop_owner_id, product_id, quantity) VALUES (?, ?, ?)");
    $stmt->bind_param("iii", $shop_owner_id, $product_id, $quantity);
    $stmt->execute();
    $stmt->close();
}

echo "Item added to cart successfully.";
exit();
