<?php
include '../conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = intval($_POST['product_id']);
    $offer_price = floatval($_POST['offer_price']);

    if ($product_id > 0 && $offer_price > 0) {
        $stmt = $conn->prepare("UPDATE products SET price = ?, is_offer_product = 1 WHERE id = ?");
        $stmt->bind_param("di", $offer_price, $product_id);
        if ($stmt->execute()) {
            header("Location: offer_products.php?success=1");
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Invalid data submitted.";
    }
} else {
    echo "Invalid request.";
}
?>
