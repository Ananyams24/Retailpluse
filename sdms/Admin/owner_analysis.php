<?php
include("../conn.php");

// Validate database connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Validate owner_id
if (!isset($_GET['owner_id']) || !is_numeric($_GET['owner_id'])) {
    die("Invalid Owner ID.");
}
$owner_id = intval($_GET['owner_id']);

// Fetch Owner Info
$owner_sql = "SELECT owner_name FROM shop_owners WHERE id = ?";
$stmt = $conn->prepare($owner_sql);
$stmt->bind_param("i", $owner_id);
$stmt->execute();
$result = $stmt->get_result();
$owner = $result->fetch_assoc();
if (!$owner) {
    die("Owner not found.");
}
$stmt->close();

// Fetch Orders for this Owner
$order_sql = "SELECT id, shop_owner_id, grand_total, status, created_at 
              FROM orders WHERE shop_owner_id = ? ORDER BY created_at DESC";
$stmt_orders = $conn->prepare($order_sql);
$stmt_orders->bind_param("i", $owner_id);
$stmt_orders->execute();
$orders = $stmt_orders->get_result();

// Query for total purchases
$purchase_sql = "SELECT SUM(grand_total) as total_purchases,
                        AVG(grand_total) as avg_purchase,
                        COUNT(id) as total_orders
                 FROM orders 
                 WHERE shop_owner_id = ?";
$stmt = $conn->prepare($purchase_sql);
$stmt->bind_param("i", $owner_id);
$stmt->execute();
$purchase_result = $stmt->get_result();
$purchase = $purchase_result->fetch_assoc();
$total_purchases = $purchase['total_purchases'] ?? 0;
$avg_purchase = $purchase['avg_purchase'] ?? 0;
$total_orders = $purchase['total_orders'] ?? 0;
$stmt->close();

// Top Products
$product_sql = "SELECT p.name, SUM(oi.quantity) as qty_sold
                FROM order_items oi
                JOIN products p ON oi.product_id = p.id
                JOIN orders o ON oi.order_id = o.id
                WHERE o.shop_owner_id = ?
                GROUP BY p.id
                ORDER BY qty_sold DESC
                LIMIT 5";
$stmt3 = $conn->prepare($product_sql);
$stmt3->bind_param("i", $owner_id);
$stmt3->execute();
$top_products = $stmt3->get_result();
$product_names = [];
$product_qty = [];
while ($row = $top_products->fetch_assoc()) {
    $product_names[] = $row['name'];
    $product_qty[] = (int)$row['qty_sold'];
}
$stmt3->close();

// Monthly Purchases
$purchase_sql = "SELECT DATE_FORMAT(created_at, '%Y-%m') as month, 
                        SUM(grand_total) as monthly_purchases
                 FROM orders
                 WHERE shop_owner_id = ?
                 GROUP BY month
                 ORDER BY month ASC";
$stmt5 = $conn->prepare($purchase_sql);
$stmt5->bind_param("i", $owner_id);
$stmt5->execute();
$purchase_result = $stmt5->get_result();
$purchase_months = [];
$monthly_purchases = [];
while ($row = $purchase_result->fetch_assoc()) {
    $purchase_months[] = $row['month'];
    $monthly_purchases[] = (float)$row['monthly_purchases'];
}
$stmt5->close();

// Payment Methods
$payment_sql = "SELECT payment_method, COUNT(*) as count
                FROM orders
                WHERE shop_owner_id = ?
                GROUP BY payment_method";
$stmt6 = $conn->prepare($payment_sql);
$stmt6->bind_param("i", $owner_id);
$stmt6->execute();
$payment_result = $stmt6->get_result();
$payment_methods = [];
$payment_counts = [];
while ($row = $payment_result->fetch_assoc()) {
    $payment_methods[] = $row['payment_method'];
    $payment_counts[] = (int)$row['count'];
}
$stmt6->close();

// Delivered vs Cancelled
$status_sql = "SELECT 
                    SUM(CASE WHEN status='delivered' THEN 1 ELSE 0 END) as delivered,
                    SUM(CASE WHEN status='cancelled' THEN 1 ELSE 0 END) as cancelled
               FROM orders
               WHERE shop_owner_id = ?";
$stmt7 = $conn->prepare($status_sql);
$stmt7->bind_param("i", $owner_id);
$stmt7->execute();
$status_result = $stmt7->get_result();
$status_data = $status_result->fetch_assoc();
$delivered_count = $status_data['delivered'] ?? 0;
$cancelled_count = $status_data['cancelled'] ?? 0;
$stmt7->close();
$stmt_orders->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>Behavior Analysis - <?php echo htmlspecialchars($owner['owner_name']); ?></title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body {
    background-color: #f8f9fc;
    font-family: 'Nunito', sans-serif;
}
.dashboard-header {
    background: linear-gradient(135deg, #4e73df 0%, #2a3e9d 100%);
    color: white;
    padding: 1.5rem;
    border-radius: 0.5rem;
    margin-bottom: 2rem;
}
.card {
    border: none;
    border-radius: 0.75rem;
    box-shadow: 0 0.15rem 0.75rem rgba(0,0,0,0.05);
}
.card-header {
    font-weight: bold;
    background: #fff;
    border-bottom: 1px solid #eee;
}
.stat-card {
    padding: 1rem;
    color: #444;
}
.stat-value {
    font-size: 1.5rem;
    font-weight: bold;
}
.chart-container {
    height: 300px;
}
</style>
</head>
<body>
<div class="container-fluid p-4">

    <!-- Header -->
    <div class="dashboard-header">
        <h3 class="mb-1">Behavior Analysis: <b><?php echo htmlspecialchars($owner['owner_name']); ?></b></h3>
        <p class="mb-0">Comprehensive overview of customer purchasing behavior</p>
       <a href="home.php" class="btn btn-outline-primary rounded-pill px-4 py-2 mt-3 shadow-sm text-white">
    <i class="fas fa-arrow-left mr-2"></i> Back to Admin Panel
</a>

    </div>

    <!-- Stats -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted text-uppercase small">Total Orders</div>
                        <div class="stat-value"><?php echo $total_orders; ?></div>
                    </div>
                    <i class="fas fa-shopping-cart fa-2x text-primary"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted text-uppercase small">Total Purchase</div>
                        <div class="stat-value">₹<?php echo number_format($total_purchases, 2); ?></div>
                    </div>
                    <i class="fas fa-money-bill-wave fa-2x text-success"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted text-uppercase small">Average Purchase</div>
                        <div class="stat-value">₹<?php echo number_format($avg_purchase, 2); ?></div>
                    </div>
                    <i class="fas fa-calculator fa-2x text-warning"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row 1 -->
    <div class="row mb-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">Top 5 Products Sold</div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="productChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">Purchase Trend Over Time</div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="purchaseChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row 2 -->
    <div class="row mb-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">Payment Method Distribution</div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="paymentChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">Order Status Distribution</div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
const colors = {
    primary: '#4e73df',
    success: '#1cc88a',
    info: '#36b9cc',
    warning: '#f6c23e',
    danger: '#e74a3b'
};
const chartOptions = {
    maintainAspectRatio: false,
    plugins: {
        legend: { position: 'bottom' }
    }
};
document.addEventListener("DOMContentLoaded", function(){
    // Product Chart
    if (<?php echo !empty($product_names) ? 'true' : 'false'; ?>) {
        new Chart(document.getElementById('productChart'), {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($product_names); ?>,
                datasets: [{ 
                    label: "Qty Sold",
                    data: <?php echo json_encode($product_qty); ?>,
                    backgroundColor: colors.primary
                }]
            },
            options: chartOptions
        });
    }

    // Monthly Purchases
    if (<?php echo !empty($purchase_months) ? 'true' : 'false'; ?>) {
        new Chart(document.getElementById('purchaseChart'), {
            type: 'line',
            data: {
                labels: <?php echo json_encode($purchase_months); ?>,
                datasets: [{
                    label: "Monthly Purchases ₹",
                    data: <?php echo json_encode($monthly_purchases); ?>,
                    borderColor: colors.success,
                    backgroundColor: 'rgba(28,200,138,0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: chartOptions
        });
    }

    // Payment Methods
    if (<?php echo !empty($payment_methods) ? 'true' : 'false'; ?>) {
        new Chart(document.getElementById('paymentChart'), {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode($payment_methods); ?>,
                datasets: [{
                    data: <?php echo json_encode($payment_counts); ?>,
                    backgroundColor: [colors.primary, colors.success, colors.warning, colors.danger]
                }]
            },
            options: { ...chartOptions, cutout: '70%' }
        });
    }

    // Status Chart
    if (<?php echo ($delivered_count + $cancelled_count) > 0 ? 'true' : 'false'; ?>) {
        new Chart(document.getElementById('statusChart'), {
            type: 'pie',
            data: {
                labels: ["Delivered", "Cancelled"],
                datasets: [{
                    data: [<?php echo $delivered_count; ?>, <?php echo $cancelled_count; ?>],
                    backgroundColor: [colors.success, colors.danger]
                }]
            },
            options: chartOptions
        });
    }
});
</script>
</body>
</html>
