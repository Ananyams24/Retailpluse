<?php
include 'includes/header.php';
include 'includes/nav.php';

if (!isset($_SESSION['shop_owner_id'])) {
    header("Location: login.php");
    exit();
}
include "conn.php";

$offer_products = [];
$sql = "SELECT p.id, p.name, p.image, p.description, p.sp_per_unit, p.price, p.stock
        FROM products p
        WHERE p.is_offer_product = 1
        AND p.id NOT IN (
            SELECT oi.product_id 
            FROM order_items oi 
            JOIN orders o ON oi.order_id = o.id 
            WHERE o.status NOT IN ('cancelled', 'rejected')
        )";

$result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($result)) {
    $offer_products[] = $row;
}
?>

<style>
    .breadcrumb-wrapper {
        background-color: #292c2f;
        padding: 40px 0;
        color: #fff;
        text-align: center;
    }

    .breadcrumb-wrapper h2 {
        margin-bottom: 10px;
        color: #ffc107;
    }

    .offer-section {
        padding: 60px 0;
        background: #f4f6f9;
    }

    .offer-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.07);
        transition: transform 0.3s ease;
        overflow: hidden;
        padding: 20px;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .offer-card:hover {
        transform: translateY(-8px);
    }

    .offer-card img {
        width: 100%;
        height: 220px;
        object-fit: cover;
        border-radius: 12px;
        margin-bottom: 15px;
    }

    .product-name {
        font-size: 1.2rem;
        font-weight: 600;
        color: #333;
    }

    .product-description {
        font-size: 0.95rem;
        color: #666;
        margin: 10px 0;
    }

    .product-price {
        font-size: 1.2rem;
        font-weight: bold;
        color: #28a745;
        margin-top: auto;
    }

    .original-price {
        font-size: 1rem;
        color: #888;
        text-decoration: line-through;
        margin-right: 10px;
    }

    .discount-percentage {
        background: #dc3545;
        color: #fff;
        font-size: 0.85rem;
        padding: 3px 6px;
        border-radius: 4px;
        margin-left: 5px;
    }

    .quantity-selector {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: 10px;
        gap: 10px;
    }

    .quantity-selector input {
        width: 60px;
        text-align: center;
        font-weight: bold;
        border: 1px solid #ccc;
        border-radius: 6px;
        height: 38px;
    }

    .quantity-btn {
        width: 35px;
        height: 35px;
        border-radius: 6px;
        background: #f8f9fa;
        border: 1px solid #ccc;
        font-weight: bold;
        transition: background 0.3s;
    }

    .quantity-btn:hover {
        background-color: #e2e6ea;
    }

    .out-of-stock {
        background: #dc3545;
        color: #fff;
        font-size: 0.9rem;
        padding: 6px 10px;
        border-radius: 4px;
        text-align: center;
        margin-top: 10px;
    }
</style>

<div class="container-fluid bg-breadcrumb"
     style="background: url('img/sale1.jpg') no-repeat center 41% / cover; height: 400px;">
    <div class="container text-center py-5" style="max-width: 900px">
        <br>
        <ol class="breadcrumb d-flex justify-content-center mb-0">
            <!-- <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active text-primary">Cart</li> -->
        </ol>
    </div>
</div>

<section class="offer-section">
    <div class="container">
        <div class="row">
            <?php if (count($offer_products) > 0): ?>
                <?php foreach ($offer_products as $product): ?>
                    <div class="col-lg-4 col-md-6 mb-4 d-flex">
                        <div class="offer-card w-100">
                            <img src="uploads/products/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <h5 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h5>
                            <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
                            
                            <?php
                            $original_price = $product['sp_per_unit'];
                            $offer_price = $product['price'];
                            $stock_qty = (int)$product['stock'];
                            $discount = 0;
                            if ($original_price > 0) {
                                $discount = round((($original_price - $offer_price) / $original_price) * 100);
                            }
                            ?>
                            
                            <div class="product-price">
                                <span class="original-price">₹<?php echo number_format($original_price, 2); ?></span>
                                ₹<?php echo number_format($offer_price, 2); ?>
                                <?php if ($discount > 0): ?>
                                    <span class="discount-percentage">-<?php echo $discount; ?>%</span>
                                <?php endif; ?>
                            </div>

                            <?php if ($stock_qty > 0): ?>
                                <form class="add-offer-cart-form mt-3" data-id="<?php echo $product['id']; ?>">
                                    <div class="quantity-selector">
                                        <button type="button" class="quantity-btn" onclick="this.nextElementSibling.stepDown()">-</button>
                                        <input type="number" name="quantity" min="1" max="<?php echo $stock_qty; ?>" value="1" class="form-control quantity-input">
                                        <button type="button" class="quantity-btn" onclick="this.previousElementSibling.stepUp()">+</button>
                                    </div>
                                    <button type="submit" class="btn btn-success btn-block mt-3">Add to Cart</button>
                                    <small class="text-muted">Stock left: <?php echo $stock_qty; ?></small>
                                </form>
                            <?php else: ?>
                                <div class="out-of-stock">Out of Stock</div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <p>No offer products available right now. Check back later!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.querySelectorAll('.add-offer-cart-form').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const productId = this.getAttribute('data-id');
            const quantity = this.querySelector('input[name="quantity"]').value;

            fetch('add_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: `product_id=${productId}&quantity=${quantity}`
            })
            .then(res => res.text())
            .then(data => {
                if (data.trim().startsWith('<!DOCTYPE')) {
                    Swal.fire("Session Expired", "Please login again.", "warning");
                    return;
                }

                Swal.fire({
                    icon: 'success',
                    title: 'Added to Cart',
                    text: data.trim(),
                    timer: 2000,
                    showConfirmButton: false
                });

                fetch('cart_count.php')
                    .then(r => r.text())
                    .then(count => {
                        const badge = document.getElementById('cart-badge');
                        if (badge) {
                            badge.textContent = count;
                            badge.style.display = (parseInt(count) > 0) ? 'inline-block' : 'none';
                        }
                    });

            })
            .catch(err => {
                Swal.fire("Error", "Could not add item to cart.", "error");
                console.error(err);
            });
        });
    });
</script>

<?php include 'includes/footer.php'; ?>
