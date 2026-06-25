<?php
include 'conn.php';
include 'includes/header.php';
include 'includes/nav.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('Invalid product ID.');
}

$product_id = (int) $_GET['id'];

$query = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($query);
if ($stmt === false) {
    die('Prepare failed: ' . htmlspecialchars($conn->error));
}
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die('Product not found.');
}

$product = $result->fetch_assoc();

$image = !empty($product['image']) && file_exists('uploads/products/' . $product['image'])
    ? 'uploads/products/' . $product['image']
    : 'uploads/products/default.png';


// Fetch additional images for this product
$img_stmt = $conn->prepare("SELECT image FROM product_images WHERE product_id = ?");
$img_stmt->bind_param("i", $product_id);
$img_stmt->execute();
$extra_images = $img_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$img_stmt->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title><?php echo htmlspecialchars($product['name']); ?> - Product Details</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    .price-original {
        text-decoration: line-through;
        color: red;
        font-weight: 500;
    }
    .price-discount {
        font-size: 1.5rem;
        font-weight: bold;
        color: #28a745;
    }
    .quantity-selector input {
        width: 50px;
        text-align: center;
    }

    .navbar .nav-link,
.navbar .navbar-brand {
    color: #000000ff !important;
}

.navbar .nav-link:hover {
    color: #d4af37 !important; /* golden hover */
}

.extra-img-box {
    width: 150px;
    height: 150px;
    overflow: hidden;
    position: relative;
    border: 1px solid #ddd;
    border-radius: 8px;
    cursor: zoom-in;
}

.extra-img-box img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    transition: transform 0.2s ease;
}


</style>
</head>
<body>
<div class="container-fluid bg-breadcrumb"
     style="background: url('img/shop1.jpg') no-repeat center 30% / 100%;  height: 375px;">
    <div class="container text-center py-5" style="max-width: 100px">
        <br>
        <ol class="breadcrumb d-flex justify-content-center mb-0">
            <!-- <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active text-primary">Cart</li> -->
        </ol>
    </div>
</div>
<div class="container my-5">
    <!-- <a href="products.php" class="btn btn-outline-primary mb-4">← Back to Products</a> -->
    <div class="row">
        <!-- Left column: main image + price + stock + cart -->
        <div class="col-md-6">
            <img src="<?php echo htmlspecialchars($image); ?>" 
                 alt="<?php echo htmlspecialchars($product['name']); ?>" 
                 class="img-fluid rounded mb-4" 
                 style="max-height:400px; object-fit:contain;">

            <?php
            // ✅ Price/discount logic stays here
            $is_offer = ($product['is_offer_product'] ?? 0) == 1;

            if ($is_offer) {
                $original_price = $product['sp_per_unit'];
                $final_price = $product['price'];
                $discount_percent = round((($original_price - $final_price) / $original_price) * 100);
            } else {
                $original_price = $product['cp_per_unit'];
                $final_price = $product['sp_per_unit'];
                $discount_percent = round((($original_price - $final_price) / $original_price) * 100);
            }
            ?>

            <p>
                <strong>Price:</strong><br>
                <?php if ($discount_percent > 0): ?>
                    <span class="price-original">₹<?= number_format($original_price, 2) ?></span>
                    <span class="price-discount">₹<?= number_format($final_price, 2) ?></span>
                    <span class="badge bg-danger ms-2">Save <?= $discount_percent ?>%</span>
                <?php else: ?>
                    <span class="price-discount">₹<?= number_format($final_price, 2) ?></span>
                <?php endif; ?>
            </p>

            <p><strong>Stock:</strong> <?php echo $product['stock']; ?></p>

            <?php if ($product['stock'] > 0): ?>
                <div class="d-flex align-items-center mt-3">
                    <div class="quantity-selector d-flex align-items-center me-3">
                        <button type="button" class="btn btn-outline-danger btn-sm" id="decrease-btn">-</button>
                        <input type="text" id="quantity" class="form-control form-control-sm mx-2" 
                               value="1" data-stock="<?php echo $product['stock']; ?>">
                        <button type="button" class="btn btn-outline-success btn-sm" id="increase-btn">+</button>
                    </div>
                    <button id="add-to-cart-btn" class="btn btn-primary">Add to Cart</button>
                </div>
            <?php else: ?>
                <p class="text-danger fw-bold mt-3">Out of Stock</p>
            <?php endif; ?>
        </div>

        <!-- Right column: product details only -->
        <div class="col-md-6">
            <h2><?php echo htmlspecialchars($product['name']); ?></h2>
            <p><strong>Package Size:</strong> <?php echo htmlspecialchars($product['package_size']); ?></p>
            <p><strong>Description:</strong><br><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
        </div>
    </div>

    <!-- ✅ Extra images row (centered below both columns) -->
    <?php if (!empty($extra_images)): ?>
    <div class="row mt-4 justify-content-center text-center">
        <?php foreach ($extra_images as $img): 
            $filePath = 'uploads/products/' . $img['image'];
            if (!file_exists($filePath)) continue;
        ?>
            <div class="col-auto mb-3">
    <div class="extra-img-box shadow-sm">
        <img src="<?= htmlspecialchars($filePath) ?>" 
             alt="<?= htmlspecialchars($product['name']) ?>">
    </div>
</div>

        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>


<script>
    const input = document.getElementById('quantity');
    const maxStock = parseInt(input.getAttribute('data-stock'));
    const decreaseBtn = document.getElementById('decrease-btn');
    const increaseBtn = document.getElementById('increase-btn');

    decreaseBtn.addEventListener('click', () => {
        let value = parseInt(input.value);
        if (value > 1) {
            input.value = value - 1;
        }
    });

    increaseBtn.addEventListener('click', () => {
        let value = parseInt(input.value);
        if (value < maxStock) {
            input.value = value + 1;
        } else {
            alert('Only ' + maxStock + ' in stock');
        }
    });

    document.getElementById('add-to-cart-btn')?.addEventListener('click', function() {
        const quantity = parseInt(input.value);
        const productId = <?php echo $product_id; ?>;

        if (quantity < 1 || quantity > maxStock) {
            alert(`Please enter a quantity between 1 and ${maxStock}.`);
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

            // Optional: update cart badge
            fetch('cart_count.php')
                .then(res => res.text())
                .then(count => {
                    const badge = document.getElementById('cart-badge');
                    if (badge) {
                        badge.textContent = count;
                        badge.style.display = (parseInt(count) > 0) ? 'inline-block' : 'none';
                    }
                });
        })
        .catch(err => {
            console.error(err);
            alert('Error adding to cart.');
        });
    });


    document.querySelectorAll('.extra-img-box').forEach(box => {
    const img = box.querySelector('img');

    box.addEventListener('mousemove', function(e) {
        const rect = box.getBoundingClientRect();
        const x = ((e.clientX - rect.left) / rect.width) * 100;
        const y = ((e.clientY - rect.top) / rect.height) * 100;

        img.style.transformOrigin = `${x}% ${y}%`;
        img.style.transform = "scale(2)";
    });

    box.addEventListener('mouseleave', function() {
        img.style.transform = "scale(1)";
        img.style.transformOrigin = "center center";
    });
});

</script>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
