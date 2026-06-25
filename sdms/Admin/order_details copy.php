<?php
include("includes/header.php");
include("../conn.php");

if (!isset($_GET['order_id'])) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Order ID is missing.</div></div>";
    include 'includes/footer.php';
    exit;
}

$order_id = intval($_GET['order_id']);

// Fetch order with owner name
$order_stmt = $conn->prepare("SELECT orders.*, shop_owners.owner_name 
                              FROM orders 
                              JOIN shop_owners ON orders.shop_owner_id = shop_owners.id 
                              WHERE orders.id = ?");
$order_stmt->bind_param("i", $order_id);
$order_stmt->execute();
$order_result = $order_stmt->get_result();

if ($order_result->num_rows === 0) {
    echo "<div class='container mt-5'><div class='alert alert-warning'>Order not found.</div></div>";
    include 'includes/footer.php';
    exit;
}

$order = $order_result->fetch_assoc();

// Fetch order items
$item_stmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
$item_stmt->bind_param("i", $order_id);
$item_stmt->execute();
$items = $item_stmt->get_result();
?>
<div class="content-wrapper">
    <div class="container my-5" id="invoice-area">
        <article class="card shadow">
            <header class="card-header bg-primary text-white d-flex justify-content-between">
                <h5 class="mb-0">Order Details - #<?= $order['id'] ?></h5>
                <?php if ($order['status'] === 'Delivered'): ?>
                    <button class="btn btn-light btn-sm ms-auto" onclick="printInvoice()"><i class="fa fa-print"></i>
                        Print</button>
                <?php endif; ?>
            </header>

            <div class="card-body">
                <h6>Order ID: <?= $order['id'] ?></h6>
                <article class="card mb-4">
                    <div class="card-body row">
                        <div class="col-md-3 mb-3"><strong>Placed
                                On:</strong><br><?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></div>
                        <div class="col-md-3 mb-3"><strong>Owner:</strong><br><?= $order['owner_name'] ?></div>
                        <div class="col-md-3 mb-3"><strong>Phone:</strong><br><?= $order['phone'] ?></div>
                        <div class="col-md-3 mb-3"><strong>Status:</strong><br><span
                                class="badge bg-success"><?= $order['status'] ?></span></div>
                        <div class="col-md-6 mt-2"><strong>Shipping:</strong><br><?= $order['address'] ?>,
                            <?= $order['city'] ?> - <?= $order['pincode'] ?>
                        </div>
                    </div>
                </article>


                <!-- Product List -->
                <ul class="row list-unstyled">
                    <?php while ($item = $items->fetch_assoc()): ?>
                        <li class="col-md-4 mb-4">
                            <figure class="itemside d-flex">
                                <div class="aside me-3">
                                    <img src="../uploads/products/<?= !empty($item['product_image']) ? $item['product_image'] : 'default.png' ?>"
                                        class="img-fluid rounded" style="width:80px;height:80px;border:1px solid #ccc;">
                                </div>

                                <figcaption class="info">
                                    <p class="title mb-1 fw-bold"><?= htmlspecialchars($item['product_name']) ?></p>
                                    <p class="text-muted mb-0">Qty: <?= $item['quantity'] ?> | Price:
                                        ₹<?= $item['selling_price'] ?></p>
                                    <p class="text-muted">Subtotal: ₹<?= number_format($item['subtotal'], 2) ?></p>
                                </figcaption>
                            </figure>
                        </li>
                    <?php endwhile; ?>
                </ul>

                <!-- Summary -->
                <hr>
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
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Payment Method:</span><strong><?= strtoupper($order['payment_method']) ?></strong>
                            </li>
                            <?php if (!empty($order['paid_via'])): ?>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>Paid Via:</span><strong><?= strtoupper($order['paid_via']) ?></strong>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="pending_products.php" class="btn btn-secondary"><i class="fa fa-chevron-left"></i> Back</a>
                </div>
            </div>
        </article>
    </div>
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