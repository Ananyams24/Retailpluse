<?php
include 'includes/header.php';
include 'includes/nav.php';
include 'conn.php';

if (!isset($_SESSION['shop_owner_id'])) {
    header("Location: login.php");
    exit();
}

$stmt = $conn->prepare("
    SELECT 
        o.id, 
        o.status, 
        o.created_at,
        SUM(
            (CASE 
                WHEN p.is_offer_product = 1 THEN p.price
                ELSE p.sp_per_unit
            END) * oi.quantity
        ) AS subtotal
    FROM orders o
    JOIN order_items oi ON o.id = oi.order_id
    JOIN products p ON oi.product_id = p.id
    WHERE o.shop_owner_id = ?
    GROUP BY o.id
    ORDER BY o.created_at DESC
");
$stmt->bind_param("i", $shop_owner_id);
$stmt->execute();
$result = $stmt->get_result();

?>

<style>

    /* Force navbar text to black */
.navbar .nav-link,
.navbar .navbar-brand {
    color: #000 !important;
}

.navbar .nav-link:hover,
.navbar .nav-link:focus {
    color: #333 !important; /* darker shade on hover */
}
/* REVIEW BUTTON */
.review-button {
    background: linear-gradient(270deg, #ff6b6b, #f8c471, #7bed9f, #70a1ff, #ff6b6b);
    background-size: 800% 800%;
    animation: gradientFlow 8s ease infinite, pulseGlow 2.5s infinite;
    color: #fff;
    padding: 14px 24px;
    border-radius: 10px;
    font-weight: bold;
    font-size: 1.1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 0 18px rgba(0, 0, 0, 0.2);
    cursor: pointer;
    border: none;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.review-button:hover {
    transform: scale(1.05);
    box-shadow: 0 0 25px rgba(0, 0, 0, 0.3);
}

.review-button i {
    margin-right: 10px;
    font-size: 1.4rem;
}

@keyframes gradientFlow {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

@keyframes pulseGlow {
    0%, 100% { box-shadow: 0 0 10px rgba(255, 255, 255, 0.4); }
    50% { box-shadow: 0 0 20px rgba(255, 255, 255, 0.7); }
}


</style>

<div class="container-fluid bg-breadcrumb"
     style="background: url('img/delivery33.jpg') no-repeat center 90% / 100%; height: 357px;">
    <div class="container text-center py-5" style="max-width: 900px">
        <br>
        <ol class="breadcrumb d-flex justify-content-center mb-0">
            <!-- <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active text-primary">Cart</li> -->
        </ol>
    </div>
</div>

<div class="container py-5">


    <h3 class="mb-4 text-center">My Orders</h3>

    <?php if ($result->num_rows > 0): ?>
        <div class="list-group">
            <?php while ($order = $result->fetch_assoc()): ?>
                <?php
        $tax = $order['subtotal'] * 0.05;
        $shipping = ($order['subtotal'] > 0 && $order['subtotal'] < 500) ? 50 : 0;
        $grand_total = $order['subtotal'] + $tax + $shipping;
    ?>
                <div class="list-group-item list-group-item-action mb-4 rounded shadow-sm d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center"
                    onclick="window.location.href='order_details.php?order_id=<?= $order['id'] ?>'"
                    style="cursor: pointer; min-height: 130px; padding: 1.5rem 1.5rem; font-size: 1.05rem;">
                    <div class="mb-3 mb-md-0">
                        <h5 class="text-primary mb-2">Order #<?= $order['id'] ?></h5>
                        <p class="mb-2">
                            <strong>Total:</strong> ₹<?= number_format($grand_total, 2) ?>

                            <span class="mx-3">|</span>
                            <strong>Status:</strong>
                            <span class="badge 
                                <?php
                                if ($order['status'] === 'Pending') {
                                    echo 'bg-warning text-dark';
                                } elseif ($order['status'] === 'Cancelled') {
                                    echo 'bg-danger';
                                } elseif ($order['status'] === 'Dispatched') {
                                    echo 'bg-primary';
                                } else {
                                    echo 'bg-success';
                                }
                                ?>">
                                <?= htmlspecialchars($order['status']) ?>
                            </span>
                        </p>
                        <p class="mb-0 text-muted">
                            <small>Placed on: <?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></small>
                        </p>
                    </div>

                    <?php if ($order['status'] === 'Pending'): ?>
                        <button class="btn btn-outline-danger btn-sm ms-md-3 mt-2 mt-md-0"
                            onclick="confirmCancel(event, <?= $order['id'] ?>)">
                            Cancel
                        </button>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center">You have no orders yet.</div>
    <?php endif; ?>

    <!-- REVIEW BUTTON -->
    <div class="container">
    <!-- Review Button -->
            <div class="d-flex justify-content-between align-items-center mt-4">
                <button class="review-button w-100"
                        onclick="window.location.href='testimonial_submit.php'">
                    <i class="fas fa-comment-dots"></i> We value your feedback – Leave a Review
                </button>
            </div>

    </div>
</div>

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmCancel(event, orderId) {
        event.stopPropagation(); // Prevent row click
        Swal.fire({
            title: 'Cancel this order?',
            text: "This action cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, cancel it',
            cancelButtonText: 'No, keep it'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('cancel_order.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'order_id=' + orderId
                })
                    .then(res => res.json())
                    .then(data => {
                        Swal.fire(
                            data.success ? 'Cancelled!' : 'Oops!',
                            data.message,
                            data.success ? 'success' : 'error'
                        ).then(() => {
                            if (data.success) location.reload();
                        });
                    });
            }
        });
    }
</script>

<?php include 'includes/footer.php'; ?>