<?php
session_start();
include 'conn.php';

if (!isset($_SESSION['shop_owner_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

$order_id = $_POST['order_id'];
$shop_owner_id = $_SESSION['shop_owner_id'];

$stmt = $conn->prepare("UPDATE orders SET status = 'Cancelled' WHERE id = ? AND shop_owner_id = ? AND status = 'Pending'");
$stmt->bind_param("ii", $order_id, $shop_owner_id);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    echo json_encode(['success' => true, 'message' => 'Order cancelled successfully.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Unable to cancel order. It may already be processed.']);
}
