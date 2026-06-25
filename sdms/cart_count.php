<?php
session_start();
include 'conn.php';

$count = 0;
if (isset($_SESSION['shop_owner_id'])) {
    $shop_owner_id = $_SESSION['shop_owner_id'];
    $stmt = $conn->prepare("SELECT COUNT(*) AS total_items FROM cart WHERE shop_owner_id = ?");
    $stmt->bind_param("i", $shop_owner_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $count = $row['total_items'] ?? 0;
    $stmt->close();
}
echo $count;
?>