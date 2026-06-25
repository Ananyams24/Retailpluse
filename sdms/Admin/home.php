<?php
$pageTitle = "Dashboard";
include('../conn.php');
include("includes/header.php");

// Handle restock request
$message = '';
if (isset($_POST['restock_product'])) {
    $restock_id = intval($_POST['restock_id']);
    $quantity = floatval($_POST['restock_quantity']);
    if ($restock_id && $quantity > 0) {
        $stmt = $conn->prepare("UPDATE products SET stock = stock + ? WHERE id = ?");
        $stmt->bind_param("di", $quantity, $restock_id);
        $message = $stmt->execute() ? "<div class='alert alert-success'>Stock updated successfully!</div>" : "<div class='alert alert-danger'>Error restocking product!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Invalid restock quantity!</div>";
    }
}

// Dashboard stats
$totalUsers = $conn->query("SELECT COUNT(*) as total FROM shop_owners")->fetch_assoc()['total'];
$totalPendingOrders = $conn->query("SELECT COUNT(*) as total FROM orders WHERE status = 'pending'")->fetch_assoc()['total'];
$totalCategories = $conn->query("SELECT COUNT(*) as total FROM categories")->fetch_assoc()['total'];
$totalProducts = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];
$totalOutOfStock = $conn->query("SELECT COUNT(*) as total FROM products WHERE stock = 0")->fetch_assoc()['total'];
$firstOutOfStockProduct = $conn->query("SELECT id, name FROM products WHERE stock = 0 LIMIT 1")->fetch_assoc();

$mostSellingProduct = $conn->query("
    SELECT product_id, product_name, SUM(quantity) AS total_sold 
    FROM order_items 
    GROUP BY product_id 
    ORDER BY total_sold DESC 
    LIMIT 1
")->fetch_assoc();

// Daily Sales Data for Area Chart
$dailySales = [];
$salesResult = $conn->query("
    SELECT DATE(created_at) AS day, 
           SUM(grand_total) AS total_sales 
    FROM orders 
    WHERE status = 'Delivered' 
    GROUP BY DATE(created_at) 
    ORDER BY DATE(created_at) DESC 
    LIMIT 30
");
while ($row = $salesResult->fetch_assoc()) {
    $dailySales[] = $row;
}

// Product Sales Distribution
$productSales = [];
$productResult = $conn->query("
    SELECT product_name, SUM(quantity) AS total_sold 
    FROM order_items 
    GROUP BY product_id 
    ORDER BY total_sold DESC 
    LIMIT 5
");
while ($row = $productResult->fetch_assoc()) {
    $productSales[] = $row;
}

// Top 5 Shop Owners
$topOwners = $conn->query("
    SELECT o.id, o.owner_name, SUM(ord.grand_total) as total_sales
    FROM shop_owners o
    LEFT JOIN orders ord ON o.id = ord.shop_owner_id
    GROUP BY o.id
    ORDER BY total_sales DESC
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

// Customer Segmentation Data
$segmentationData = [];
$segResult = $conn->query("
    SELECT o.id, o.owner_name,
           COUNT(ord.id) AS order_count,
           COALESCE(SUM(ord.grand_total),0) AS total_spent
    FROM shop_owners o
    LEFT JOIN orders ord ON o.id = ord.shop_owner_id
    GROUP BY o.id, o.owner_name
");
while ($row = $segResult->fetch_assoc()) {
    // Assign segment labels
    if ($row['total_spent'] > 10000) {
        $row['segment'] = "High Value";
    } elseif ($row['total_spent'] > 5000) {
        $row['segment'] = "Medium Value";
    } else {
        $row['segment'] = "Low Value";
    }
    $segmentationData[] = $row;
}
?>

<div class="content-wrapper d-grid gap-4 p-3">
    <?= $message ?>
    
    <!-- Dashboard Stats -->
    <section class="content">
        <div class="container-fluid">
    <div class="row g-4">
        <!-- Total Users -->
        <div class="col-lg-3 col-md-6 col-12">
            <div class="stat-card card bg-gradient-info text-white shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-box bg-white text-info shadow-sm">
                        <i class="ion ion-person"></i>
                    </div>
                    <div class="ms-3">
                        <h3 class="mb-0"><?= $totalUsers ?></h3>
                        <p class="mb-1">Total Users</p>
                        <a href="allowners.php" class="stretched-link text-white-50 small">
                            More info <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Orders -->
        <div class="col-lg-3 col-md-6 col-12">
            <div class="stat-card card bg-gradient-success text-white shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-box bg-white text-success shadow-sm">
                        <i class="ion ion-checkmark"></i>
                    </div>
                    <div class="ms-3">
                        <h3 class="mb-0"><?= $totalPendingOrders ?></h3>
                        <p class="mb-1">Pending Orders</p>
                        <a href="pending_products.php" class="stretched-link text-white-50 small">
                            More info <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Most Selling Product -->
       <div class="col-lg-3 col-md-6 col-12">
    <div class="stat-card card bg-gradient-purple text-white shadow-sm border-0 tall-card">
        <div class="card-body d-flex align-items-center justify-content-between">
            <div class="icon-box bg-white text-purple shadow-sm">
                <i class="ion ion-trophy"></i>
            </div>
            <div class="ms-3 flex-grow-1">
                <h4 class="mb-2">Best Selling Products</h4>
                <a href="best_selling_products.php" class="stretched-link text-white-50 small">
                    View Products <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Custom Purple Gradient -->
<style>
.bg-gradient-purple {
    background: linear-gradient(135deg, #6a11cb, #2575fc);
}
.text-purple {
    color: #6a11cb !important;
}
</style>




        <!-- Out of Stock -->
        <div class="col-lg-3 col-md-6 col-12">
            <div class="stat-card card bg-gradient-danger text-white shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-box bg-white text-danger shadow-sm">
                        <i class="ion ion-close-circled"></i>
                    </div>
                    <div class="ms-3 w-100">
                        <h3 class="mb-0"><?= $totalOutOfStock ?></h3>
                        <p class="mb-1">Out-of-Stock</p>
                        <?php if ($firstOutOfStockProduct): ?>
                            <a href="manage_products.php" class="stretched-link text-white-50 small">
                            More info <i class="fas fa-arrow-circle-right"></i>
                        </a>
                        <?php else: ?>
                            <p class="text-light small mb-0">All products in stock</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

  <!-- Categories -->
<div class="col-lg-4 col-md-6 col-12">
    <div class="stat-card card bg-gradient-analytics text-white shadow-sm border-0 category-card">
        <div class="card-body d-flex align-items-center">
            <!-- Icon with glow -->
            <div class="icon-box bg-white text-analytics shadow-sm glow-icon">
                <i class="ion ion-stats-bars"></i>
            </div>
            <div class="ms-3">
                <h3 class="mb-0"><?= $totalCategories ?></h3>
                <p class="mb-1">Categories</p>
                <a href="manage_category.php" class="stretched-link text-white-50 small fw-bold">
                    More info <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Custom CSS -->
<style>
/* Gradient background for analytics look */
.bg-gradient-analytics {
    background: linear-gradient(135deg, #4facfe, #5c52dbff);
}

/* Custom text color */
.text-analytics {
    color: #4facfe !important;
}

/* Icon glow animation */
.glow-icon {
    animation: glow 2s infinite alternate;
}
@keyframes glow {
    from { box-shadow: 0 0 5px #4facfe, 0 0 10px #493ee7ff; }
    to { box-shadow: 0 0 15px #4facfe, 0 0 30px #4c4ee0ff; }
}

/* Hover effect on card */
.category-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.category-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0 25px rgba(79, 172, 254, 0.6);
}
</style>


<!-- Action (UNIQUE & ATTRACTIVE SECTION) -->
<div class="col-lg-4 col-md-6 col-12">
    <div class="stat-card card bg-gradient-warning text-dark shadow-lg border-0 action-card">
        <div class="card-body d-flex align-items-center">
            <!-- Icon with pulse + rotate effect -->
            <div class="icon-box bg-white text-warning shadow-sm pulse-icon">
                <i class="ion ion-flash"></i>
            </div>
            <div class="ms-3">
                <h3 class="mb-0 fw-bold">⚡ Take Action!</h3>
                <p class="mb-1">Review Approved Requests</p>
                <a href="approved.php" class="stretched-link text-dark small fw-bold">
                    Proceed Now <i class="fas fa-exclamation-circle"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Extra CSS for Animation -->
<style>
/* Smooth transition effects */
.action-card {
    position: relative;
    overflow: hidden;
    transition: transform 0.5s ease, box-shadow 0.5s ease;
    background: linear-gradient(135deg, #ff9800, #ffc107);
}
.action-card:hover {
    transform: scale(1.08) rotate(-1deg);
    box-shadow: 0 0 30px rgba(255, 152, 0, 0.9);
}

/* Shimmer effect */
.action-card::before {
    content: "";
    position: absolute;
    top: 0; left: -75%;
    width: 50%; height: 100%;
    background: linear-gradient(120deg, rgba(255,255,255,0.3) 0%, rgba(255,255,255,0) 80%);
    transform: skewX(-25deg);
}
.action-card:hover::before {
    animation: shimmer 1.5s forwards;
}
@keyframes shimmer {
    0% { left: -75%; }
    100% { left: 125%; }
}

/* Pulse + rotation for icon */
.pulse-icon {
    position: relative;
    animation: pulse 1.5s infinite, rotateIcon 3s linear infinite;
}
@keyframes pulse {
    0% { box-shadow: 0 0 0 0 rgba(255, 193, 7, 0.7); }
    70% { box-shadow: 0 0 0 20px rgba(255, 193, 7, 0); }
    100% { box-shadow: 0 0 0 0 rgba(255, 193, 7, 0); }
}
@keyframes rotateIcon {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>


<!-- Products -->
<div class="col-lg-4 col-md-6 col-12">
    <div class="stat-card card bg-gradient-info text-white shadow-sm border-0">
        <div class="card-body d-flex align-items-center">
            <div class="icon-box bg-white text-info shadow-sm">
                <i class="ion ion-bag"></i>
            </div>
            <div class="ms-3">
                <h3 class="mb-0"><?= $totalProducts ?></h3>
                <p class="mb-1">Products</p>
                <a href="manage_products.php" class="stretched-link text-white-50 small">
                    More info <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>



<style>
/* Gradient backgrounds */
.bg-gradient-info { background: linear-gradient(135deg, #36c, #4facfe); }
.bg-gradient-success { background: linear-gradient(135deg, #11998e, #38ef7d); }
.bg-gradient-warning { background: linear-gradient(135deg, #f7971e, #ffd200); }
.bg-gradient-danger { background: linear-gradient(135deg, #ff416c, #ff4b2b); }

/* Card styling */
.stat-card {
    border-radius: 1rem;
    transition: all 0.3s ease;
    overflow: hidden;
}
.stat-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 1rem 2rem rgba(0,0,0,0.2);
}

/* Icon circle */
.icon-box {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.6rem;
    transition: all 0.3s ease;
}
.stat-card:hover .icon-box {
    transform: rotate(10deg) scale(1.1);
}

/* Typography */
.stat-card h3, 
.stat-card h5 {
    font-weight: 700;
}
.stat-card p {
    margin: 0;
    font-size: 0.9rem;
}

/* Links */
.stat-card a {
    text-decoration: none;
}
</style>

            <!-- Top Shop Owners Analysis -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-gradient-primary text-white d-flex align-items-center">
                <i class="fas fa-chart-line me-2"></i>
                <h5 class="mb-0">Top Shop Owners Analysis</h5>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <?php 
                    $rank = 1;
                    foreach ($topOwners as $owner): ?>
                        <div class="col-lg-4 col-md-6">
                            <div class="owner-card card border-0 h-100 position-relative text-center">
                                <!-- Rank Badge -->
                                <div class="rank-badge position-absolute top-0 start-50 translate-middle-x">
                                    #<?= $rank ?>
                                </div>

                                <div class="card-body">
                                    <!-- Avatar -->
                                    <div class="owner-avatar mx-auto mb-3">
                                        <i class="fas fa-store"></i>
                                    </div>

                                    <!-- Name -->
                                    <h5 class="fw-bold mb-1"><?= htmlspecialchars($owner['owner_name']) ?></h5>
                                    
                                    <!-- Sales -->
                                    <p class="text-muted mb-3">
                                        <i class="fas fa-dollar-sign text-success me-1"></i>
                                        <span class="fw-semibold">Total Sales:</span> 
                                        <span class="fw-bold text-dark">$<?= number_format($owner['total_sales'] ?? 0, 2) ?></span>
                                    </p>

                                    <!-- Button -->
                                    <a href="owner_analysis.php?owner_id=<?= $owner['id'] ?>" 
                                       class="btn btn-primary btn-sm rounded-pill px-3">
                                        <i class="fas fa-chart-pie me-1"></i> Analyze
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php 
                    $rank++;
                    endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Gradient Header */
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: .5rem .5rem 0 0;
}

/* Owner Card Styling */
.owner-card {
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(12px);
    border-radius: 1rem;
    transition: all 0.3s ease;
    padding-top: 2.5rem;
}
.owner-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 1rem 2rem rgba(0,0,0,0.15);
}

/* Rank Badge */
.rank-badge {
    background: linear-gradient(135deg, #ff7eb3, #ff758c);
    color: #fff;
    font-weight: bold;
    font-size: 0.9rem;
    padding: 0.4rem 0.8rem;
    border-radius: 50px;
    box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15);
    margin-top: -15px;
}

/* Avatar */
.owner-avatar {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    background: linear-gradient(135deg, #4e73df, #2a3f9d);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: #fff;
    box-shadow: 0 0.5rem 1rem rgba(78,115,223,0.4);
    transition: transform 0.3s ease;
}
.owner-card:hover .owner-avatar {
    transform: scale(1.1) rotate(5deg);
}

/* Button Styling */
.owner-card .btn {
    transition: all 0.3s ease;
}
.owner-card .btn:hover {
    background: linear-gradient(135deg, #4e73df, #2a3f9d);
    border: none;
    color: #fff;
    box-shadow: 0 0.5rem 1rem rgba(78,115,223,0.4);
}
</style>


            <!-- Customer Segmentation -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow-lg border-0">
            <!-- Gradient Header -->
            <div class="card-header bg-gradient-primary text-white d-flex align-items-center">
                <i class="fas fa-users me-2"></i>
                <h5 class="mb-0">Customer Segmentation (Shop Owners)</h5>
            </div>

            <div class="card-body">
                <!-- <h5 class="fw-bold mb-3 text-primary">Segmentation Table</h5> -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-center">
                        <thead class="table-primary">
                            <tr>
                                <th>Owner Name</th>
                                <th>Orders</th>
                                <th>Total Spent ($)</th>
                                <th>Segment</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($segmentationData as $seg): ?>
                            <tr>
                                <td class="fw-semibold"><?= htmlspecialchars($seg['owner_name']) ?></td>
                                <td><?= $seg['order_count'] ?></td>
                                <td>$<?= number_format($seg['total_spent'], 2) ?></td>
                                <td>
                                    <span class="badge px-3 py-2 rounded-pill 
                                        <?= $seg['segment']=='High Value'
                                            ?'bg-success'
                                            :($seg['segment']=='Medium Value'
                                                ?'bg-warning text-dark'
                                                :'bg-secondary') ?>">
                                        <?= $seg['segment'] ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Gradient header */
.bg-gradient-primary {
    background: linear-gradient(135deg, #4e73df 0%, #1e3c72 100%);
}

/* Table row hover effect */
.table-hover tbody tr:hover {
    background-color: #f1f5ff;
    transform: scale(1.01);
    transition: all 0.2s ease-in-out;
}

/* Card shadow hover */
.card:hover {
    transform: translateY(-5px);
    transition: 0.3s ease;
    box-shadow: 0 0.75rem 1.5rem rgba(0,0,0,0.15);
}
</style>


            <!-- Sales Charts -->
            <div class="row mt-4">
    <div class="col-12">
        <div class="card shadow-lg">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">
                    <i class="fas fa-chart-pie me-2"></i> Sales Analytics
                </h3>
                <div class="card-tools">
                    <ul class="nav nav-pills">
                        <li class="nav-item">
                            <a class="nav-link active" href="#revenue-chart" data-bs-toggle="tab">Revenue</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#sales-chart" data-bs-toggle="tab">Top Products</a>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="card-body">
                <div class="tab-content w-100">
                    <!-- Revenue Chart -->
                    <div class="tab-pane fade show active" id="revenue-chart" style="position: relative; height: 450px;">
                        <canvas id="revenue-chart-canvas"></canvas>
                    </div>

                    <!-- Sales Chart -->
                    <div class="tab-pane fade" id="sales-chart" style="position: relative; height: 450px;">
                        <canvas id="sales-chart-canvas"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


    <!-- Restock Modal -->
    <div class="modal fade" id="restockModal" tabindex="-1">
        <div class="modal-dialog">
            <form method="POST" onsubmit="return validateRestockForm();">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Restock Product</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="restock_id" id="restock_id">
                        <label>Product Name:</label>
                        <p id="restock_product_name" class="fw-bold mb-2"></p>
                        <label>Quantity to Add:</label>
                        <input type="number" step="0.01" class="form-control" name="restock_quantity" id="restock_quantity" required>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="restock_product" class="btn btn-danger text-white">Restock</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>

<!-- JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Set restock data
function setRestockData(id, name) {
    document.getElementById('restock_id').value = id;
    document.getElementById('restock_product_name').innerText = name;
}
function validateRestockForm() {
    let quantity = document.getElementById("restock_quantity").value.trim();
    if (quantity === "" || isNaN(quantity) || parseFloat(quantity) <= 0) {
        alert("Enter a valid restock quantity greater than 0.");
        return false;
    }
    return true;
}

// Chart rendering
document.addEventListener('DOMContentLoaded', function() {
    const dailyLabels = <?= json_encode(array_column($dailySales, 'day')) ?>;
    const dailyData = <?= json_encode(array_column($dailySales, 'total_sales')) ?>;
    const productLabels = <?= json_encode(array_column($productSales, 'product_name')) ?>;
    const productData = <?= json_encode(array_column($productSales, 'total_sold')) ?>;
    const segmentationLabels = <?= json_encode(array_column($segmentationData, 'owner_name')) ?>;
    const orderCounts = <?= json_encode(array_column($segmentationData, 'order_count')) ?>;
    const totalSpent = <?= json_encode(array_column($segmentationData, 'total_spent')) ?>;

    // Revenue Trend
    new Chart(document.getElementById('revenue-chart-canvas').getContext('2d'), {
        type: 'line',
        data: {
            labels: dailyLabels.reverse(),
            datasets: [{
                label: 'Daily Revenue',
                data: dailyData.reverse(),
                backgroundColor: 'rgba(60, 141, 188, 0.1)',
                borderColor: 'rgba(60, 141, 188, 1)',
                borderWidth: 2,
                tension: 0.3,
                fill: true
            }]
        },
        options: { responsive: true, plugins: { title: { display: true, text: 'Daily Revenue Trend' } } }
    });

    // Top Products
    new Chart(document.getElementById('sales-chart-canvas').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: productLabels,
            datasets: [{ data: productData, backgroundColor: ['#f56954','#00a65a','#f39c12','#00c0ef','#3c8dbc'] }]
        },
        options: { responsive: true, plugins: { title: { display: true, text: 'Top Selling Products' } } }
    });

    // Customer Segmentation
    new Chart(document.getElementById('segmentation-chart').getContext('2d'), {
        type: 'bubble',
        data: {
            datasets: [{
                label: 'Shop Owners',
                data: segmentationLabels.map((label, i) => ({
                    x: orderCounts[i],
                    y: totalSpent[i],
                    r: Math.max(5, orderCounts[i])
                })),
                backgroundColor: 'rgba(54,162,235,0.5)',
                borderColor: 'rgba(54,162,235,1)'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                title: { display: true, text: 'Customer Segmentation (Orders vs Spending)' },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let i = context.dataIndex;
                            return segmentationLabels[i] +
                                   ' | Orders: ' + orderCounts[i] +
                                   ' | Spent: $' + totalSpent[i];
                        }
                    }
                }
            },
            scales: {
                x: { title: { display: true, text: 'Number of Orders' }, beginAtZero: true },
                y: { title: { display: true, text: 'Total Spending ($)' }, beginAtZero: true }
            }
        }
    });
});
</script>
