<?php
include "conn.php";

$search = isset($_POST['search']) ? trim($_POST['search']) : '';

$sql = "SELECT id, name, image, description, sp_per_unit, price, stock
        FROM products
        WHERE is_offer_product = 1";

if ($search !== '') {
    $searchEscaped = mysqli_real_escape_string($conn, $search);
    $sql .= " AND name LIKE '%$searchEscaped%'";
}

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $original_price = $row['sp_per_unit'];
        $offer_price = $row['price'];
        $stock = (int)$row['stock'];
        $discount = ($original_price > 0) ? round((($original_price - $offer_price) / $original_price) * 100) : 0;

        echo '<div class="col-lg-3 col-md-4 col-sm-6">';
        echo '<div class="product-card">';
        echo '<img src="uploads/products/' . htmlspecialchars($row['image']) . '" class="product-img" alt="' . htmlspecialchars($row['name']) . '">';
        echo '<h5>' . htmlspecialchars($row['name']) . '</h5>';
        echo '<p>' . htmlspecialchars($row['description']) . '</p>';
        echo '<p><span class="original-price">₹' . number_format($original_price, 2) . '</span> ₹' . number_format($offer_price, 2);
        if ($discount > 0) echo ' <span class="discount-badge">-' . $discount . '%</span>';
        echo '</p>';

        if ($stock > 0) {
            echo '<form class="add-offer-cart-form mt-3" data-id="' . $row['id'] . '">';
            echo '<div class="quantity-selector">';
            echo '<button type="button" onclick="this.nextElementSibling.stepDown()">-</button>';
            echo '<input type="number" name="quantity" min="1" max="' . $stock . '" value="1" class="form-control">';
            echo '<button type="button" onclick="this.previousElementSibling.stepUp()">+</button>';
            echo '</div>';
            echo '<button type="submit" class="btn btn-success btn-block mt-3">Add to Cart</button>';
            echo '<small class="text-muted">Stock left: ' . $stock . '</small>';
            echo '</form>';
        } else {
            echo '<div class="out-of-stock">Out of Stock</div>';
        }

        echo '</div></div>';
    }
} else {
    echo '<div class="col-12 text-center"><p>No offer products found!</p></div>';
}
?>
