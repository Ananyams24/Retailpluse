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

// Fetch order items with product details
$item_stmt = $conn->prepare("
    SELECT 
        oi.*, 
        p.name AS product_name,
        p.image AS product_image,
        p.sp_per_unit,
        p.price,
        p.is_offer_product,
        CASE 
            WHEN p.is_offer_product = 1 THEN p.price 
            ELSE p.sp_per_unit 
        END AS selling_price,
        (CASE 
            WHEN p.is_offer_product = 1 THEN p.price 
            ELSE p.sp_per_unit 
        END * oi.quantity) AS subtotal
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = ?
");
$item_stmt->bind_param("i", $order_id);
$item_stmt->execute();
$item_result = $item_stmt->get_result();

// Calculate totals dynamically
$order_subtotal = 0;
$items = [];
while ($row = $item_result->fetch_assoc()) {
    $order_subtotal += $row['subtotal'];
    $items[] = $row;
}

$tax = $order_subtotal * 0.05; // 5% tax
$shipping = ($order_subtotal > 0 && $order_subtotal < 500) ? 50 : 0;
$grand_total = $order_subtotal + $tax + $shipping;

// Update order array with calculated values
$order['subtotal'] = $order_subtotal;
$order['tax'] = $tax;
$order['shipping'] = $shipping;
$order['grand_total'] = $grand_total;

// Hardcoded billing information
$billing_name = "RetailPulse";
$billing_address = "Thannirbhavi Main Road
Panamburu Post, Mangalore 575010, Karnataka, India";
$billing_email = "RetailPulse23@gmail.com";
$billing_phone_numbers = "8150947767, 9844022365";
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
                        <div class="col-md-3 mb-3"><strong>Placed On:</strong><br><?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></div>
                        <div class="col-md-3 mb-3"><strong>Owner:</strong><br><?= $order['owner_name'] ?></div>
                        <div class="col-md-3 mb-3"><strong>Phone:</strong><br><?= $order['phone'] ?></div>
                        <div class="col-md-3 mb-3"><strong>Status:</strong><br><span class="badge bg-success"><?= $order['status'] ?></span></div>
                        <div class="col-md-6 mt-2"><strong>Shipping:</strong><br><?= $order['address'] ?>,
                            <?= $order['city'] ?> - <?= $order['pincode'] ?>
                        </div>
                        <div class="col-md-6 mt-2">
                            <strong>Payment:</strong><br>
                            <?php if (strtoupper($order['payment_method']) === 'PENDING' || strtoupper($order['payment_method']) === 'OFFLINE'): ?>
                                <span class="badge bg-warning text-dark">COD</span>
                            <?php else: ?>
                                <?php if (!empty($order['transaction_id'])): ?>
                                    <span class="badge bg-success">Online Paid</span><br>
                                    <small>Txn ID: <?= htmlspecialchars($order['transaction_id']) ?></small>
                                <?php else: ?>
                                    <span class="badge bg-danger">Payment Error</span>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>

                <!-- Product List -->
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="../uploads/products/<?= !empty($item['product_image']) ? $item['product_image'] : 'default.png' ?>"
                                            class="img-fluid rounded me-2"
                                            style="width:50px;height:50px;border:1px solid #ccc;">
                                        <span><?= htmlspecialchars($item['product_name']) ?></span>
                                    </div>
                                </td>
                                <td><?= $item['quantity'] ?></td>
                                <td>
                                    <?php if ($item['is_offer_product'] == 1): ?>
                                        <s>₹<?= number_format($item['sp_per_unit'], 2) ?></s>
                                        <span class="text-danger">₹<?= number_format($item['price'], 2) ?></span>
                                    <?php else: ?>
                                        ₹<?= number_format($item['sp_per_unit'], 2) ?>
                                    <?php endif; ?>
                                </td>
                                <td>₹<?= number_format($item['subtotal'], 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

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
                            <!-- <li class="list-group-item d-flex justify-content-between">
                                <span>Payment Method:</span><strong><?= strtoupper($order['payment_method']) ?></strong>
                            </li> -->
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

<!-- Print Invoice Section -->
<div class="container" id="print-invoice" style="display:none;">
    <div class="row">
        <div class="col-md-12">
            <div class="invoice-title">
                <h2 style="text-align: center;">RetailPulse</h2>
                <h2>Invoice</h2>
                <h3 class="pull-right">Order #<?= $order['id'] ?></h3>
            </div>
            <hr>

            <article class="card mb-4">
                <div class="card-body row">
                    <div class="col-md-3 mb-3"><strong>Placed On:</strong><br><?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></div>
                    <div class="col-md-3 mb-3"><strong>Phone:</strong><br><?= $order['phone'] ?></div>
                    <div class="col-md-3 mb-3"><strong>Status:</strong><br><span class="badge bg-success"><?= $order['status'] ?></span></div>
                    <div class="col-md-6 mt-2"><strong>Shipping:</strong><br><?= $order['address'] ?>,
                        <?= $order['city'] ?> - <?= $order['pincode'] ?>
                    </div>
                    <div class="col-md-6 mt-2">
                        <strong>Payment:</strong><br>
                        <?php if (strtoupper($order['payment_method']) === 'PENDING' || strtoupper($order['payment_method']) === 'OFFLINE' || strtoupper($order['payment_method']) === 'COD'): ?>
                            <span class="badge bg-warning text-dark">COD</span>
                        <?php else: ?>
                            <?php if (!empty($order['transaction_id'])): ?>
                                <span class="badge bg-success">Online Paid</span><br>
                                <small>Txn ID: <?= htmlspecialchars($order['transaction_id']) ?></small>
                                <?php if (!empty($order['paid_via'])): ?>
                                    <br><small>Via: <?= htmlspecialchars(strtoupper($order['paid_via'])) ?></small>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="badge bg-danger">Payment Error</span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </article>

            <h6>Billing Address:</h6>
            <p><?= $billing_name ?><br>
                <?= $billing_address ?><br>
                Email: <?= $billing_email ?><br>
                Phone Numbers: <?= $billing_phone_numbers ?></p>

            <table class="table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['product_name']) ?></td>
                            <td><?= $item['quantity'] ?></td>
                            <td>
                                <?php if ($item['is_offer_product'] == 1): ?>
                                    <s>₹<?= number_format($item['sp_per_unit'], 2) ?></s>
                                    <span class="text-danger">₹<?= number_format($item['price'], 2) ?></span>
                                <?php else: ?>
                                    ₹<?= number_format($item['sp_per_unit'], 2) ?>
                                <?php endif; ?>
                            </td>
                            <td>₹<?= number_format($item['subtotal'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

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
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function printInvoice() {
    var printContents = document.getElementById('print-invoice').innerHTML;
    var originalContents = document.body.innerHTML;

    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
}
</script>


<?php include 'includes/footer.php'; ?>
