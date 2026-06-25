<?php
include 'includes/header.php';
include 'includes/nav.php';
include 'conn.php';

if (!isset($_SESSION['shop_owner_id'])) {
    header("Location: login.php");
    exit();
}

$shop_owner_id = $_SESSION['shop_owner_id'];
$stmt = $conn->prepare("
    SELECT c.id as cart_id, 
           p.id as product_id, 
           p.name, 
           p.image, 
           p.sp_per_unit, 
           p.price, 
           p.is_offer_product,
           p.stock, 
           c.quantity 
    FROM cart c 
    JOIN products p ON c.product_id = p.id 
    WHERE c.shop_owner_id = ?
");

$stmt->bind_param("i", $shop_owner_id);
$stmt->execute();
$result = $stmt->get_result();

$total = 0;
$has_items = $result->num_rows > 0;
?>

<!-- Breadcrumb -->
<div class="container-fluid bg-breadcrumb"
     style="background: url('img/cart.jpg') no-repeat center 70% / cover; height: 350px;">
    <div class="container text-center py-5" style="max-width: 900px">
        <!-- <h4 class="text-white display-4 mb-4">Check Out</h4> -->
        <ol class="breadcrumb d-flex justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active text-primary">Cart</li>
        </ol>
    </div>
</div>



<!-- Main Cart -->
<div class="container py-5">
    <div class="row">
        <!-- Cart Items -->
        <div class="col-md-8">
            <h4 class="mb-4">Your Items</h4>
            <div id="cart-items">
                <?php if ($has_items): ?>
                    <?php while ($row = $result->fetch_assoc()):
    $image = !empty($row['image']) && file_exists('uploads/products/' . $row['image'])
        ? 'uploads/products/' . $row['image']
        : 'uploads/products/default.png';

    // If it's an offer product, use offer price; otherwise original price
    $unit_price = ($row['is_offer_product'] == 1) ? $row['price'] : $row['sp_per_unit'];
    $subtotal = $unit_price * $row['quantity'];
    $total += $subtotal;
?>
<div class="cart-card cart-item row" data-id="<?= $row['cart_id'] ?>">
    <div class="col-md-3 text-center mb-2 mb-md-0">
        <img src="<?= $image ?>" class="img-fluid cart-product-img" alt="<?= $row['name'] ?>">
    </div>
    <div class="col-md-5">
        <h5 class="mb-1"><?= htmlspecialchars($row['name']) ?></h5>

        <?php if ($row['is_offer_product'] == 1): ?>
            <p class="text-muted mb-1">
                <span style="text-decoration: line-through;">₹<?= number_format($row['sp_per_unit'], 2) ?></span>
                <strong>₹<?= number_format($row['price'], 2) ?></strong>
            </p>
        <?php else: ?>
            <p class="text-muted mb-1">Unit Price: ₹<?= number_format($row['sp_per_unit'], 2) ?></p>
        <?php endif; ?>

        <p class="text-muted small mb-2">In Stock: <?= $row['stock'] ?></p>

        <?php if ($row['quantity'] > $row['stock']): ?>
            <p class="text-danger small">⚠ Only <?= $row['stock'] ?> left in stock</p>
        <?php endif; ?>

        <div class="d-flex align-items-center mb-2">
            <button class="btn btn-sm btn-outline-secondary qty-btn" data-id="<?= $row['cart_id'] ?>" data-type="decrease">−</button>
            <input type="number" class="form-control form-control-sm mx-2 quantity-input text-center"
                min="1" value="<?= $row['quantity'] ?>" data-id="<?= $row['cart_id'] ?>" style="width: 60px;">
            <button class="btn btn-sm btn-outline-secondary qty-btn" data-id="<?= $row['cart_id'] ?>" data-type="increase">+</button>
        </div>
        <button class="btn btn-sm btn-outline-danger remove-item" data-id="<?= $row['cart_id'] ?>">Remove</button>
    </div>
    <div class="col-md-4 text-end">
        <p class="subtotal fw-bold mt-3 mt-md-0">₹<?= number_format($subtotal, 2) ?></p>
    </div>
</div>
<hr>
<?php endwhile; ?>

                    
                <?php else: ?>
                    <div class="text-center p-5 border rounded shadow-sm empty-cart">
                        <i class="bi bi-cart-x text-muted" style="font-size: 64px;"></i>
                        <h5 class="mt-3 mb-3">Your cart is currently empty.</h5>
                        <a href="products.php" class="btn btn-outline-primary">Shop Now</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Cart Summary -->
        <?php if ($has_items): ?>
            <div class="col-md-4">
                <div class="cart-summary-box">
                    <h5 class="mb-3">Order Summary</h5>
                    <ul class="list-group mb-3">
                        <li class="list-group-item d-flex justify-content-between border-0">
                            <span>Subtotal</span>
                            <strong id="summary-subtotal">₹<?= number_format($total, 2) ?></strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between border-0">
                            <span>Tax (5%)</span>
                            <strong id="summary-tax">₹<?= number_format($total * 0.05, 2) ?></strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between border-0">
                            <span>Shipping</span>
                            <strong id="summary-shipping"><?= $total < 500 && $total > 0 ? '₹50.00' : 'Free' ?></strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between border-top pt-3">
                            <span class="fw-bold">Grand Total</span>
                            <strong id="summary-grand-total">
                                ₹<?= number_format($total + ($total * 0.05) + ($total < 500 && $total > 0 ? 50 : 0), 2) ?>
                            </strong>
                        </li>
                    </ul>

                    <a href="checkout.php" class="btn btn-primary w-100">Go to Checkout</a>

                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Styles -->
<style>
.navbar .nav-link,
.navbar .navbar-brand {
    color: #f3cb56ff !important;
}

.navbar .nav-link:hover {
    color: #d4af37 !important; /* golden hover */
}


    .cart-card {
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease-in-out;
    }

    .cart-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .cart-summary-box {
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 20px;
        background-color: #fafafa;
    }

    .cart-product-img {
        max-height: 120px;
        object-fit: contain;
        border-radius: 8px;
        border: 1px solid #ddd;
        background-color: #fff;
    }
</style>

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- JS Script -->
<script>
    function updateQuantity(cartId, qty) {
        fetch('update_cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `action=update&cart_id=${cartId}&quantity=${qty}`
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const item = document.querySelector(`.cart-item[data-id="${cartId}"]`);
                    item.querySelector('input.quantity-input').value = data.quantity;
                    item.querySelector('.subtotal').textContent = `₹${data.subtotal}`;
                    updateSummary(data);
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Stock Limit',
                        text: data.message || 'Unable to update quantity.'
                    });

                    if (data.quantity) {
                        const input = document.querySelector(`.quantity-input[data-id="${cartId}"]`);
                        input.value = data.quantity;
                    }
                }
            });
    }

    function updateSummary(data) {
        document.getElementById('summary-subtotal').textContent = `₹${data.subtotal_amount}`;
        document.getElementById('summary-tax').textContent = `₹${data.tax}`;
        document.getElementById('summary-shipping').textContent = data.shipping;
        document.getElementById('summary-grand-total').textContent = `₹${data.grand_total}`;

        // Hide summary if cart is empty
        if (data.cart_count === 0) {
            document.querySelector('.cart-summary-box').remove();
        }
    }

    // Quantity Button Click
    document.querySelectorAll('.qty-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const cartId = this.dataset.id;
            const type = this.dataset.type;
            const input = document.querySelector(`.quantity-input[data-id="${cartId}"]`);
            let qty = parseInt(input.value);
            if (type === 'increase') qty++;
            else if (type === 'decrease' && qty > 1) qty--;
            updateQuantity(cartId, qty);
        });
    });

    // Quantity Input Change
    document.querySelectorAll('.quantity-input').forEach(input => {
        input.addEventListener('change', function () {
            const cartId = this.dataset.id;
            let qty = parseInt(this.value);
            if (qty < 1) qty = 1;
            updateQuantity(cartId, qty);
        });
    });

    // Remove Item
    document.querySelectorAll('.remove-item').forEach(btn => {
        btn.addEventListener('click', function () {
            const cartId = this.dataset.id;
            if (confirm("Are you sure you want to remove this item?")) {
                fetch('update_cart.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `action=remove&cart_id=${cartId}`
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            const item = document.querySelector(`.cart-item[data-id="${cartId}"]`);
                            item.remove();
                            updateSummary(data);

                            if (document.querySelectorAll('.cart-item').length === 0) {
                                document.getElementById('cart-items').innerHTML = `
                            <div class="text-center p-5 border rounded shadow-sm empty-cart">
                                <i class="bi bi-cart-x text-muted" style="font-size: 64px;"></i>
                                <h5 class="mt-3 mb-3">Your cart is currently empty.</h5>
                                <a href="products.php" class="btn btn-outline-primary">Shop Now</a>
                            </div>`;
                            }
                        }
                    });
            }
        });
    });
</script>

<?php include 'includes/footer.php'; ?>