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

// Get shop owner's name
$owner_stmt = $conn->prepare("SELECT owner_name FROM shop_owners WHERE id = ?");
$owner_stmt->bind_param("i", $shop_owner_id);
$owner_stmt->execute();
$owner_result = $owner_stmt->get_result();

if ($owner_result->num_rows > 0) {
    $owner = $owner_result->fetch_assoc();
    $shop_owner_name = $owner['owner_name']; // Store shop owner's name
} else {
    $shop_owner_name = "Unknown Owner"; // Fallback if owner not found
}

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

// If status is Delivered and payment_method is not COD, update it
if ($order['status'] === 'Delivered' && in_array($order['payment_method'], ['offline', 'pending', 'unpaid'])) {
    $update_stmt = $conn->prepare("UPDATE orders SET payment_method = 'cod' WHERE id = ?");
    $update_stmt->bind_param("i", $order_id);
    $update_stmt->execute();

    $order['payment_method'] = 'cod';
}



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

// Calculate order summary dynamically from fetched items
$order_subtotal = 0;

while ($item = $item_result->fetch_assoc()) {
    $order_subtotal += $item['subtotal'];
    $items[] = $item; // store item for later display
}

$tax = $order_subtotal * 0.05; // 5% tax
$shipping = ($order_subtotal > 0 && $order_subtotal < 500) ? 50 : 0;
$grand_total = $order_subtotal + $tax + $shipping;



// Define billing information
$billing_name = "RetailPulse"; // This is the billing name
$billing_address = "Thannirbhavi Main Road
Panamburu Post, Mangalore 575010, Karnataka, India";
$billing_email = "RetailPulse23@gmail.com";
$billing_phone_numbers = "8150947767";
?>

<!-- Your HTML and further processing goes here -->

<style>
    .card-body {
        padding: 1.5rem !important;
    }

    .track {
        display: flex;
        justify-content: space-between;
        position: relative;
        margin-top: 20px;
    }

    .track .step {
        position: relative;
        flex: 1;
        text-align: center;
    }

    .track .step .icon {
        width: 36px;
        height: 36px;
        margin: auto;
        background: #ddd;
        border-radius: 50%;
        line-height: 36px;
        color: #555;
        transition: background 0.3s;
    }

    .track .step.active .icon {
        background: #007bff;
        color: #fff;
    }

    .track .step .text {
        font-size: 12px;
        margin-top: 4px;
    }

    .progress {
        height: 20px;
        border-radius: 10px;
        background: #e9ecef;
    }

    .progress-bar {
        height: 100%;
        border-radius: 10px;
        transition: width 0.4s ease;
    }

    .progress-bar.bg-primary {
        background-color: #007bff;
    }

    .progress-bar.bg-warning {
        background-color: #ffc107;
    }

    .progress-bar.bg-success {
        background-color: #28a745;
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

    /* Force navbar text to black */
.navbar .nav-link,
.navbar .navbar-brand {
    color: #000 !important;
}

.navbar .nav-link:hover,
.navbar .nav-link:focus {
    color: #333 !important; /* darker shade on hover */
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
                    <?= htmlspecialchars($order['state']) ?>, <?= $order['district'] ?> - <?= $order['address'] ?>
                </div>
                <div class="col-md-3"><strong>Phone:</strong><br>
                    <?= $order['phone'] ?> </div>
                <div class="col-md-3">
    <strong>Status:</strong><br>
   <span class="btn btn-sm btn-success mt-2 no-hover-style">
    <?= $order['status'] ?>
</span>

<style>
.no-hover-style:hover {
    background-color: #198754 !important; /* Bootstrap 'success' green */
    color: white !important;
    cursor: default;
    box-shadow: none;
}
</style>
  
    <a href="delivery_tracking.php?order_id=<?= $order['id'] ?>" class="btn btn-sm btn-outline-primary mt-2">
        Trace Delivery
    </a>
</div>

            <?php if ($order['status'] !== 'Cancelled'): ?>
                <!-- Progress bar -->
                <div class="progress mb-4">
                    <?php
                    $progress = 0;
                    $statusClass = 'bg-info'; // Default color
                
                    switch ($order['status']) {
                        case 'Pending':
                            $progress = 0;
                            $statusClass = 'bg-primary';
                            break;
                        case 'Dispatched':
                            $progress = 50;
                            $statusClass = 'bg-warning';
                            break;
                        case 'Delivered':
                            $progress = 100;
                            $statusClass = 'bg-success';
                            break;
                    }
                    ?>
                    <div class="progress-bar <?= $statusClass ?>"
                        style="width: <?= $progress ?>%; transition: width 0.4s ease;"></div>
                </div>

                <!-- Order Tracking Steps -->
                <div class="track d-flex justify-content-around text-center mb-4">
                    <div class="step <?= $order['status'] === 'Pending' ? 'active' : '' ?>">
                        <span class="icon"><i class="fa fa-check"></i></span>
                        <span class="text">Pending</span>
                    </div>
                    <div class="step <?= $order['status'] === 'Dispatched' ? 'active' : '' ?>">
                        <span class="icon"><i class="fa fa-truck"></i></span>
                        <span class="text">Dispatched</span>
                    </div>
                    <div class="step <?= $order['status'] === 'Delivered' ? 'active' : '' ?>">
                        <span class="icon"><i class="fa fa-box"></i></span>
                        <span class="text">Delivered</span>
                    </div>
                </div>
            <?php endif; ?>

            <ul class="row list-unstyled mb-4">
                <?php foreach ($items as $item): ?>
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
<?php endforeach; ?>

            </ul>

            <div class="row justify-content-start">
    <div class="col-md-6">
        <ul class="list-group list-group-flush">
            <li class="list-group-item d-flex justify-content-between">
                <span>Subtotal:</span><strong>₹<?= number_format($order_subtotal, 2) ?></strong>
            </li>
            <li class="list-group-item d-flex justify-content-between">
                <span>Tax (5%):</span><strong>₹<?= number_format($tax, 2) ?></strong>
            </li>
            <li class="list-group-item d-flex justify-content-between">
                <span>Shipping:</span><strong>₹<?= number_format($shipping, 2) ?></strong>
            </li>
            <li class="list-group-item d-flex justify-content-between fw-bold">
                <span>Total:</span><strong>₹<?= number_format($grand_total, 2) ?></strong>
            </li>
            <li class="list-group-item d-flex justify-content-between">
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

<!-- Print Invoice Section -->
<div class="container" id="print-invoice" style="display:none;">
    <div class="row">
        <div class="col-md-12">
            <div class="invoice-title">
                <h3>Invoice</h3>
                <h3 class="pull-right">Order #<?= $order['id'] ?></h3>
            </div>
            <hr>

            <article class="card mb-4">
                <div class="card-body row">
                    <div class="col-md-3 mb-3"><strong>Placed
                            On:</strong><br><?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></div>
                    <div class="col-md-3 mb-3"><strong>Owner:</strong><br><?= htmlspecialchars($shop_owner_name) ?>
                    </div>
                    <div class="col-md-3 mb-3"><strong>Phone:</strong><br><?= $order['phone'] ?></div>
                    <div class="col-md-3 mb-3"><strong>Status:</strong><br><span
                            class="badge bg-success"><?= $order['status'] ?></span></div>
                    <div class="col-md-6 mt-2"><strong>Shipping:</strong><br><?= $order['address'] ?>,
                        <?= $order['city'] ?> - <?= $order['pincode'] ?>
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
                    <?php
                    // Reset the items result set to fetch again for the invoice
                    $item_stmt->execute();
                    $items = $item_stmt->get_result();
                    while ($item = $items->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['product_name']) ?></td>
                            <td><?= $item['quantity'] ?></td>
                            <td>₹<?= number_format($item['selling_price'], 2) ?></td>
                            <td>₹<?= number_format($item['subtotal'], 2) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

            <hr>
            <div class="row justify-content-start">
    <div class="col-md-6">
        <ul class="list-group list-group-flush">
            <li class="list-group-item d-flex justify-content-between">
                <span>Subtotal:</span><strong>₹<?= number_format($order_subtotal, 2) ?></strong>
            </li>
            <li class="list-group-item d-flex justify-content-between">
                <span>Tax (5%):</span><strong>₹<?= number_format($tax, 2) ?></strong>
            </li>
            <li class="list-group-item d-flex justify-content-between">
                <span>Shipping:</span><strong>₹<?= number_format($shipping, 2) ?></strong>
            </li>
            <li class="list-group-item d-flex justify-content-between fw-bold">
                <span>Total:</span><strong>₹<?= number_format($grand_total, 2) ?></strong>
            </li>
            <li class="list-group-item d-flex justify-content-between">
                <span>Payment Method:</span><strong><?= strtoupper($order['payment_method']) ?></strong>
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