<?php
include 'includes/header.php';
include 'includes/nav.php';
include 'conn.php';

if (!isset($_SESSION['shop_owner_id'])) {
    header("Location: login.php");
    exit();
}

$shop_owner_id = $_SESSION['shop_owner_id'];
$stmt = $conn->prepare("SELECT c.id as cart_id, p.id as product_id, p.name, p.image, p.sp_per_unit, c.quantity 
                        FROM cart c 
                        JOIN products p ON c.product_id = p.id 
                        WHERE c.shop_owner_id = ?");
$stmt->bind_param("i", $shop_owner_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px">
        <h4 class="text-white display-4 mb-4">Products</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active text-primary">Products</li>
        </ol>
    </div>
</div>
<div class="container py-5">
    <div class="row">
        <!-- Left: Cart Items -->
        <div class="col-md-8">
            <h4 class="mb-4">Shopping Cart</h4>
            <div id="cart-items">
                <?php
                $total = 0;
                if ($result->num_rows > 0):
                    while ($row = $result->fetch_assoc()):
                        $image = !empty($row['image']) && file_exists('uploads/products/' . $row['image']) ? 'uploads/products/' . $row['image'] : 'uploads/products/default.png';
                        $subtotal = $row['sp_per_unit'] * $row['quantity'];
                        $total += $subtotal;
                        ?>
                        <div class="row mb-4 cart-item" data-id="<?= $row['cart_id'] ?>">
                            <div class="col-md-3">
                                <img src="<?= $image ?>" class="img-fluid rounded" alt="<?= $row['name'] ?>">
                            </div>
                            <div class="col-md-5">
                                <h5><?= $row['name'] ?></h5>
                                <p class="text-muted">Unit Price: ₹<?= number_format($row['sp_per_unit'], 2) ?></p>
                                <div class="d-flex align-items-center">
                                    <button class="btn btn-sm btn-outline-primary me-2 qty-btn" data-id="<?= $row['cart_id'] ?>"
                                        data-type="decrease">-</button>
                                    <input type="number" class="form-control form-control-sm text-center quantity-input"
                                        value="<?= $row['quantity'] ?>" min="1" data-id="<?= $row['cart_id'] ?>"
                                        style="width: 60px;">
                                    <button class="btn btn-sm btn-outline-primary ms-2 qty-btn" data-id="<?= $row['cart_id'] ?>"
                                        data-type="increase">+</button>
                                </div>
                                <button class="btn btn-sm btn-danger mt-2 remove-item"
                                    data-id="<?= $row['cart_id'] ?>">Remove</button>
                            </div>
                            <div class="col-md-4 text-end">
                                <p class="fw-bold subtotal">₹<?= number_format($subtotal, 2) ?></p>
                            </div>
                        </div>
                        <hr>
                    <?php endwhile; else: ?>
                    <p class="text-center">Your cart is empty.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Right: Summary -->
        <div class="col-md-4">
            <h5 class="mb-4">Summary</h5>
            <ul class="list-group mb-3">
                <li class="list-group-item d-flex justify-content-between">
                    <span>Subtotal</span>
                    <strong id="summary-subtotal">₹<?= number_format($total, 2) ?></strong>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span>Shipping</span>
                    <span>Free</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span><strong>Total</strong></span>
                    <strong id="summary-total">₹<?= number_format($total, 2) ?></strong>
                </li>
            </ul>
            <button class="btn btn-primary w-100">Go to Checkout</button>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.qty-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const cartId = this.dataset.id;
            const type = this.dataset.type;
            const qtyInput = document.querySelector(`input.quantity-input[data-id="${cartId}"]`);
            let qty = parseInt(qtyInput.value);

            if (type === 'increase') qty++;
            else if (type === 'decrease' && qty > 1) qty--;

            updateQuantity(cartId, qty);
        });
    });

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
                            document.querySelector(`.cart-item[data-id="${cartId}"]`).remove();
                            updateSummary(data.total);
                        }
                    });
            }
        });
    });

    document.querySelectorAll('.quantity-input').forEach(input => {
        input.addEventListener('change', function () {
            const cartId = this.dataset.id;
            let qty = parseInt(this.value);
            if (qty < 1) qty = 1;
            updateQuantity(cartId, qty);
        });
    });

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
                    updateSummary(data.total);
                }
            });
    }

    function updateSummary(total) {
        document.getElementById('summary-subtotal').textContent = `₹${total}`;
        document.getElementById('summary-total').textContent = `₹${total}`;
    }
</script>

<?php include 'includes/footer.php'; ?>