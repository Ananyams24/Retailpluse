<?php
include 'includes/header.php';
include 'includes/nav.php';
include 'conn.php';

if (!isset($_SESSION['shop_owner_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['order_id'])) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Order ID missing.</div></div>";
    include 'includes/footer.php';
    exit();
}

$order_id = intval($_GET['order_id']);
$shop_owner_id = $_SESSION['shop_owner_id'];

// Get order
$order_stmt = $conn->prepare("SELECT * FROM orders WHERE id = ? AND shop_owner_id = ?");
$order_stmt->bind_param("ii", $order_id, $shop_owner_id);
$order_stmt->execute();
$order_result = $order_stmt->get_result();

if ($order_result->num_rows === 0) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Order not found.</div></div>";
    include 'includes/footer.php';
    exit();
}

$order = $order_result->fetch_assoc();

// Get items
$item_stmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
$item_stmt->bind_param("i", $order_id);
$item_stmt->execute();
$item_result = $item_stmt->get_result();
?>

<style>
    .card-body {
        padding: 1.5rem !important;
    }

    .track .step {
        width: 100px;
        text-align: center;
        position: relative;
    }

    .track .step .icon {
        width: 36px;
        height: 36px;
        margin: auto;
        background: #ddd;
        border-radius: 50%;
        line-height: 36px;
        color: #555;
    }

    .track .step.active .icon {
        background: #007bff;
        color: #fff;
    }

    .track .step .text {
        font-size: 12px;
        margin-top: 4px;
    }

    .track {
        padding: 15px 0;
        background: #f4f4f4;
        border-radius: 8px;
    }

    .itemside {
        align-items: center;
    }

    .itemside .info {
        flex: 1;
        padding-left: 10px;
    }

    .list-group-item {
        padding: 0.6rem 1rem;
    }

    .progress-bar {
        height: 20px;
        line-height: 20px;
    }

    @media print {

        .btn,
        nav,
        footer {
            display: none !important;
        }

        body {
            margin: 0;
            background: #fff;
        }
    }
</style>

<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px">
        <h4 class="text-white display-4 mb-4">Shopping Cart</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0"></ol>
    </div>
</div>

<div class="container my-4" id="invoice-area">
    <article class="card shadow-sm">
        <header class="card-header bg-primary text-white py-2">
            <h5 class="mb-0">Order Details - #<?= $order['id'] ?></h5>
        </header>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-3"><strong>Placed On:</strong><br>
                    <?= date('d M Y, h:i A', strtotime($order['created_at'])) ?>
                </div>
                <div class="col-md-3"><strong>Shipping:</strong><br>
                    <?= htmlspecialchars($order['address']) ?>, <?= $order['city'] ?> - <?= $order['pincode'] ?>
                </div>
                <div class="col-md-3"><strong>Phone:</strong><br>
                    <?= $order['phone'] ?>
                </div>
                <div class="col-md-3"><strong>Status:</strong><br><span
                        class="badge bg-success"><?= $order['status'] ?></span></div>
            </div>

            <!-- Progress bar -->
            <div class="progress mb-4">
                <?php
                $progress = 0;
                $statusClass = 'bg-info'; // Default color
                
                switch ($order['status']) {
                    case 'Pending':
                        $progress = 33;
                        $statusClass = 'bg-primary';
                        break;
                    case 'Dispatched':
                        $progress = 66;
                        $statusClass = 'bg-warning';
                        break;
                    case 'Delivered':
                        $progress = 100;
                        $statusClass = 'bg-success';
                        break;
                }
                ?>
                <div class="progress-bar <?= $statusClass ?>" style="width: <?= $progress ?>%;"></div>
            </div>

            <!-- Order Tracking Steps -->
            <div class="track d-flex justify-content-around text-center mb-4">
                <div
                    class="step <?= in_array($order['status'], ['Pending', 'Dispatched', 'Delivered']) ? 'active' : '' ?>">
                    <span class="icon"><i class="fa fa-check"></i></span>
                    <span class="text">Pending</span>
                </div>
                <div class="step <?= in_array($order['status'], ['Dispatched', 'Delivered']) ? 'active' : '' ?>">
                    <span class="icon"><i class="fa fa-truck"></i></span>
                    <span class="text">Dispatched</span>
                </div>
                <div class="step <?= $order['status'] === 'Delivered' ? 'active' : '' ?>">
                    <span class="icon"><i class="fa fa-box"></i></span>
                    <span class="text">Delivered</span>
                </div>
            </div>

            <ul class="row list-unstyled mb-4">
                <?php while ($item = $item_result->fetch_assoc()): ?>
                    <li class="col-md-4 mb-3">
                        <figure class="itemside d-flex p-2 border rounded bg-light">
                            <div class="aside">
                                <img src="uploads/products/<?= $item['product_image'] ?? 'default.png' ?>"
                                    class="img-fluid rounded" style="width:70px;height:70px;">
                            </div>
                            <figcaption class="info">
                                <p class="title mb-1 fw-bold"><?= htmlspecialchars($item['product_name']) ?></p>
                                <small class="text-muted">Qty: <?= $item['quantity'] ?> | Price:
                                    ₹<?= $item['selling_price'] ?></small><br>
                                <small class="text-muted">Subtotal: ₹<?= number_format($item['subtotal'], 2) ?></small>
                            </figcaption>
                        </figure>
                    </li>
                <?php endwhile; ?>
            </ul>

            <div class="row justify-content-start">
                <div class="col-md-6">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Subtotal:</span><strong>₹<?= number_format($order['subtotal'], 2) ?></strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Tax (5%):</span><strong>₹<?= number_format($order['tax'], 2) ?></strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Shipping:</span><strong>₹<?= number_format($order['shipping'], 2) ?></strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between fw-bold">
                            <span>Total:</span><strong>₹<?= number_format($order['grand_total'], 2) ?></strong>
                        </li>
                        <li class=" list-group-item d-flex justify-content-between">
                            <span>Payment Method:</span><strong><?= strtoupper($order['payment_method']) ?></strong>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-4">
                <a href="my_orders.php" class="btn btn-secondary"><i class="fa fa-chevron-left"></i> Back to Orders</a>
                <?php if ($order['status'] === 'Delivered'): ?>
                    <button class="btn btn-outline-primary float-end" onclick="printInvoice()"><i class="fa fa-print"></i>
                        Print</button>
                <?php endif; ?>
            </div>
        </div>
    </article>
</div>

<script>
    function printInvoice() {
        const printContents = document.getElementById('invoice-area').innerHTML;
        const originalContents = document.body.innerHTML;
        document.body.innerHTML = printContents;
        window.print();
        document.body.innerHTML = originalContents;
    }
</script>

<?php include 'includes/footer.php'; ?>