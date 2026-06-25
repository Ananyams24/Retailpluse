<?php
include 'conn.php';

$category = $_POST['category'] ?? 'all';
$search = $_POST['search'] ?? '';

$query = "SELECT * FROM products WHERE 1";
$params = [];
$types = "";

// Search filter
if (!empty($search)) {
    $query .= " AND name LIKE ?";
    $params[] = "%" . $search . "%";
    $types .= "s";
}

// Category filter
if ($category !== 'all') {
    $query .= " AND category_id = ?";
    $params[] = $category;
    $types .= "i";
}

$query .= " ORDER BY id DESC";

$stmt = $conn->prepare($query);
if ($stmt === false) {
    die('Prepare failed: ' . htmlspecialchars($conn->error));
}

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result === false) {
    die('Execute failed: ' . htmlspecialchars($stmt->error));
}

if ($result->num_rows > 0) {
    while ($product = $result->fetch_assoc()) {
        $image = !empty($product['image']) && file_exists('uploads/products/' . $product['image'])
            ? 'uploads/products/' . $product['image']
            : 'uploads/products/default.png';

        $product_id = $product['id'];
        $stock = $product['stock'] ?? 0;
        $is_offer = $product['is_offer_product'] ?? 0;

        echo '<div class="col-sm-6 col-md-4 col-lg-3 mb-4">';
        echo '  <div class="card product-card border-0 shadow-sm rounded-4 p-3 h-100 position-relative">';

        // Offer badge
        if ($is_offer == 1) {
            echo '<span class="badge bg-danger position-absolute top-0 start-0 m-2">Offer</span>';
        }

        echo '    <a href="product_details.php?id=' . $product_id . '" class="text-decoration-none text-dark">';
        echo '      <img src="' . htmlspecialchars($image) . '" alt="' . htmlspecialchars($product['name']) . '" class="product-img rounded" style="height:180px; object-fit:contain;">';
        echo '      <h5 class="fw-bold mt-3">' . htmlspecialchars($product['name']) . '</h5>';
        echo '      <p class="mb-1"><strong>Package Size:</strong> ' . htmlspecialchars($product['package_size']) . '</p>';

        // Price display
        if ($is_offer == 1) {
            echo '      <p class="mb-1"><strong>Selling Price:</strong> 
                        <span style="text-decoration: line-through; color:#888;">₹' . number_format($product['sp_per_unit'], 2) . '</span> 
                        <span class="text-danger fw-bold">₹' . number_format($product['price'], 2) . '</span>
                       </p>';
        } else {
            echo '      <p class="text-success fw-bold fs-5 mb-1"><strong>Selling Price:</strong> ₹' . number_format($product['sp_per_unit'], 2) . '</p>';
        }

        echo '      <p class="mb-1"><strong>Stock:</strong> ' . $stock . '</p>';
        echo '    </a>';


        if ($stock > 0) {
            echo '    <div class="d-flex justify-content-between align-items-center mt-auto">';
            echo '      <div class="quantity-selector d-flex align-items-center">';
            echo '        <button type="button" class="btn btn-outline-danger btn-sm quantity-btn" data-target="quantity_' . $product_id . '" data-type="minus">-</button>';
            echo '        <input type="text" id="quantity_' . $product_id . '" class="form-control form-control-sm text-center mx-1" value="1" data-stock="' . $stock . '" style="width: 50px;">';
            echo '        <button type="button" class="btn btn-outline-success btn-sm quantity-btn" data-target="quantity_' . $product_id . '" data-type="plus">+</button>';
            echo '      </div>';
            echo '      <button type="button" class="btn btn-primary btn-sm rounded-pill add-to-cart-btn" data-id="' . $product_id . '" data-price="' . $product['sp_per_unit'] . '">Add to Cart</button>';
            echo '    </div>';
        } else {
            echo '    <p class="text-danger fw-bold mt-3 mb-0" style="padding-bottom: 1.375rem;">Out of Stock</p>';
        }

        echo '  </div>';
        echo '</div>';
    }
} else {
    echo '<div class="col-12 text-center py-5">';
    echo '  <i class="fa fa-box-open fa-3x text-muted mb-3"></i>';
    echo '  <h5 class="text-muted">No products found</h5>';
    echo '  <a href="index.php" class="btn btn-outline-primary mt-3">Go Back</a>';
    echo '</div>';
}

$stmt->close();
$conn->close();
?>

<script>
    // Quantity buttons
    document.querySelectorAll('.quantity-btn').forEach(function (button) {
        button.addEventListener('click', function (e) {
            e.stopPropagation(); // Prevent bubbling to avoid link click

            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            const stock = parseInt(input.getAttribute('data-stock'));
            let value = parseInt(input.value);

            if (this.getAttribute('data-type') === 'plus') {
                if (value < stock) {
                    input.value = value + 1;
                } else {
                    alert('Only ' + stock + ' in stock');
                }
            } else if (value > 1) {
                input.value = value - 1;
            }
        });
    });

    // Add to Cart button
    document.querySelectorAll('.add-to-cart-btn').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.stopPropagation(); // Prevent bubbling to avoid link click

            const productId = this.getAttribute('data-id');
            const quantityInput = document.getElementById('quantity_' + productId);
            const quantity = parseInt(quantityInput.value);
            const stock = parseInt(quantityInput.getAttribute('data-stock'));

            if (quantity > stock) {
                alert(`Only ${stock} item(s) available in stock.`);
                return;
            }

            fetch('add_cart.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `product_id=${productId}&quantity=${quantity}`
            })
            .then(res => res.text())
            .then(data => {
                alert(data.trim());

                // Update cart badge
                fetch('cart_count.php')
                    .then(response => response.text())
                    .then(count => {
                        const badge = document.getElementById('cart-badge');
                        if (badge) {
                            badge.textContent = count;
                            badge.style.display = (parseInt(count) > 0) ? 'inline-block' : 'none';
                        }
                    });
            })
            .catch(err => {
                console.error("Fetch error:", err);
                alert('Error adding to cart.');
            });
        });
    });
</script>
