<?php
// Admin/sales_report.php
$pageTitle = "Sales Report";
include('../conn.php');

// --- Helper functions
function h($v){ return htmlspecialchars($v); }
function json_safe($v){ return json_encode($v, JSON_UNESCAPED_UNICODE); }

// --- Inputs & validation
$report_type = $_GET['report_type'] ?? 'range';
$from        = $_GET['from'] ?? date('Y-m-01');
$to          = $_GET['to'] ?? date('Y-m-d');
$month       = $_GET['month'] ?? date('Y-m');
$year        = $_GET['year'] ?? date('Y');
$exclude_cancelled = isset($_GET['exclude_cancelled']) ? (int)$_GET['exclude_cancelled'] : 1;

if ($report_type === 'range') {
    $start_date = $from . " 00:00:00";
    $end_date   = $to   . " 23:59:59";
    $title = "Custom Range: " . date('M j, Y', strtotime($from)) . " — " . date('M j, Y', strtotime($to));
} elseif ($report_type === 'monthly') {
    $start_date = date('Y-m-01 00:00:00', strtotime($month . '-01'));
    $end_date   = date('Y-m-t 23:59:59', strtotime($month . '-01'));
    $title = "Monthly: " . date('F Y', strtotime($month . '-01'));
} elseif ($report_type === 'yearly') {
    $start_date = $year . "-01-01 00:00:00";
    $end_date   = $year . "-12-31 23:59:59";
    $title = "Yearly: " . $year;
}

$status_clause = "";
if ($exclude_cancelled) {
    $status_clause = " AND IFNULL(LOWER(o.status),'') <> 'cancelled' ";
}

// --- KPI: revenue, cost, profit, etc
$kpi = [
    'revenue' => 0.0,
    'cost'    => 0.0,
    'profit'  => 0.0,
    'orders'  => 0,
    'avg'     => 0.0,
    'profit_margin' => 0.0,
    'offer_loss' => 0.0
];

// ✅ FIX: Use products.sp_per_unit or products.price for revenue, and price for cost
$sql = "
SELECT
  COUNT(DISTINCT o.id) AS order_count,
  COALESCE(SUM(
      CASE 
        WHEN p.is_offer_product = 1 THEN p.price * oi.quantity
        ELSE p.sp_per_unit * oi.quantity
      END * 1.05
  ),0) AS revenue,
  COALESCE(SUM(p.price * oi.quantity),0) AS cost,
  COALESCE(SUM(GREATEST(p.sp_per_unit - p.price,0) * oi.quantity),0) AS offer_loss
FROM orders o
JOIN order_items oi ON o.id = oi.order_id
JOIN products p ON p.id = oi.product_id
WHERE o.created_at BETWEEN ? AND ? {$status_clause}
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $start_date, $end_date);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();
$stmt->close();

$kpi['orders']   = (int)$res['order_count'];
$kpi['revenue']  = (float)$res['revenue'];
$kpi['cost']     = (float)$res['cost'];
$kpi['offer_loss'] = (float)$res['offer_loss'];
$kpi['profit']   = $kpi['revenue'] - $kpi['cost'];
$kpi['avg']      = $kpi['orders'] > 0 ? $kpi['revenue'] / $kpi['orders'] : 0.0;
$kpi['profit_margin'] = $kpi['revenue'] > 0 ? ($kpi['profit'] / $kpi['revenue']) * 100.0 : 0.0;

// --- Top products
$top_products = [];
$sql = "
 SELECT oi.product_id, oi.product_name,
       COALESCE(SUM(oi.quantity),0) AS qty,
       COALESCE(SUM(
          CASE 
            WHEN p.is_offer_product = 1 THEN p.price * oi.quantity
            ELSE p.sp_per_unit * oi.quantity
          END * 1.05
       ),0) AS revenue,
       COALESCE(SUM(p.price * oi.quantity),0) AS cost
 FROM order_items oi
 JOIN orders o ON o.id = oi.order_id
 JOIN products p ON p.id = oi.product_id
 WHERE o.created_at BETWEEN ? AND ? {$status_clause}
 GROUP BY oi.product_id, oi.product_name
 ORDER BY revenue DESC
 LIMIT 10
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $start_date, $end_date);
$stmt->execute();
$res = $stmt->get_result();
while ($r = $res->fetch_assoc()){
    $r['profit'] = (float)$r['revenue'] - (float)$r['cost'];
    $r['profit_margin'] = $r['revenue'] > 0 ? ($r['profit'] / $r['revenue']) * 100.0 : 0.0;
    $top_products[] = $r;
}
$stmt->close();

// --- Orders table
$orders_table = [];
$sql = "
 SELECT o.id, o.created_at, o.status, IFNULL(o.payment_method,'') as payment_method,
        COALESCE(SUM(
          CASE 
            WHEN p.is_offer_product = 1 THEN p.price * oi.quantity
            ELSE p.sp_per_unit * oi.quantity
          END * 1.05
        ),0) AS revenue,
        COALESCE(SUM(p.price * oi.quantity),0) AS cost
 FROM orders o
 JOIN order_items oi ON o.id = oi.order_id
 JOIN products p ON p.id = oi.product_id
 WHERE o.created_at BETWEEN ? AND ? {$status_clause}
 GROUP BY o.id
 ORDER BY o.created_at DESC
 LIMIT 500
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $start_date, $end_date);
$stmt->execute();
$res = $stmt->get_result();
while ($r = $res->fetch_assoc()){
    $r['profit'] = (float)$r['revenue'] - (float)$r['cost'];
    $r['profit_margin'] = $r['revenue'] > 0 ? ($r['profit'] / $r['revenue']) * 100.0 : 0.0;
    $orders_table[] = $r;
}
$stmt->close();

// --- Charts data

$labels = [];
$sales_series = [];
$orders_series = [];
$profit_series = [];

// Daily sales (for range or month view)
$sql = "
SELECT DATE(o.created_at) as d,
       COALESCE(SUM(
         CASE 
           WHEN p.is_offer_product = 1 THEN p.price * oi.quantity
           ELSE p.sp_per_unit * oi.quantity
         END * 1.05
       ),0) as revenue,
       COALESCE(SUM(p.price * oi.quantity),0) as cost,
       COUNT(DISTINCT o.id) as orders
FROM orders o
JOIN order_items oi ON o.id = oi.order_id
JOIN products p ON p.id = oi.product_id
WHERE o.created_at BETWEEN ? AND ? {$status_clause}
GROUP BY DATE(o.created_at)
ORDER BY d ASC
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $start_date, $end_date);
$stmt->execute();
$res = $stmt->get_result();
while ($r = $res->fetch_assoc()){
    $labels[] = date('M j', strtotime($r['d']));
    $sales_series[] = (float)$r['revenue'];
    $orders_series[] = (int)$r['orders'];
    $profit_series[] = (float)$r['revenue'] - (float)$r['cost'];
}
$stmt->close();

// Payment method breakdown
$pay_labels = [];
$pay_values = [];
$sql = "
SELECT IFNULL(o.payment_method,'Unknown') as pm,
       COUNT(*) as cnt
FROM orders o
WHERE o.created_at BETWEEN ? AND ? {$status_clause}
GROUP BY pm
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $start_date, $end_date);
$stmt->execute();
$res = $stmt->get_result();
while ($r = $res->fetch_assoc()){
    $pay_labels[] = $r['pm'];
    $pay_values[] = (int)$r['cnt'];
}
$stmt->close();

// Order status breakdown
$status_labels = [];
$status_values = [];
$sql = "
SELECT IFNULL(o.status,'Unknown') as st,
       COUNT(*) as cnt
FROM orders o
WHERE o.created_at BETWEEN ? AND ? {$status_clause}
GROUP BY st
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $start_date, $end_date);
$stmt->execute();
$res = $stmt->get_result();
while ($r = $res->fetch_assoc()){
    $status_labels[] = $r['st'];
    $status_values[] = (int)$r['cnt'];
}
$stmt->close();


// Close DB connection
$conn->close();
?>


<?php
function getStatusClass($status) {
    $status = strtolower(trim($status));
    return match($status) {
        'delivered' => 'status-delivered',
        'pending'   => 'status-pending',
        'dispatched' => 'status-dispatched',
        default     => 'status-default',
    };
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Sales Report</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>

    
:root{
  --purple1:#4a23f7; --purple2:#A26BFF; --muted:#6c757d; --bg:#f5f7fa; --card:#fff;
}
body{font-family:Arial,Helvetica,sans-serif;background:var(--bg);margin:0;padding:18px}
.container{max-width:1200px;margin:0 auto}
.header{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px}
.h-title{font-size:20px;color:#222}
.panel{background:var(--card);padding:12px;border-radius:10px;box-shadow:0 8px 20px rgba(0,0,0,0.05);margin-bottom:12px}
.filters{display:flex;gap:8px;flex-wrap:wrap}
.filters input,.filters select{padding:8px;border-radius:8px;border:1px solid #e7e9ef}
.kpis{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:10px;margin-bottom:12px}
.kpi{background:linear-gradient(135deg,#fff,#f8f9ff);padding:12px;border-radius:8px}
.kpi .label{font-size:12px;color:var(--muted);text-transform:uppercase}
.kpi .value{font-size:18px;font-weight:700;color:#222;margin-top:6px}
.grid{display:grid;gap:12px}
.grid-cols-2{grid-template-columns:1fr;gap:12px}
@media(min-width:900px){.grid-cols-2{grid-template-columns:1fr 1fr}}
.table{width:100%;border-collapse:collapse}
.table thead th{background:linear-gradient(90deg,var(--purple1),var(--purple2));color:#fff;padding:8px;text-align:left;font-size:12px;border-radius:6px}
.table tbody tr{background:#fff}
.table td{padding:8px;border-bottom:1px solid #eee}
.small{font-size:12px;color:var(--muted)}
.top-products td{font-size:13px}
.btn{padding:8px 10px;border-radius:8px;border:0;background:var(--purple1);color:#fff;cursor:pointer}
.checkbox{display:flex;align-items:center;gap:6px}
.print-header {
    display: none;
    text-align: center;
    font-size: 24px;
    font-weight: bold;
    margin-bottom: 20px;
}

@media print {
    .print-header {
        display: block;
    }
}

@media print {
    .filters, .btn, .header a { display: none; } /* hide controls */
    body { background: white; }
}

.kpi.warning {
    background: linear-gradient(135deg, #fff5e6, #ffe0b3);
    border: 2px solid #ff9800;
    box-shadow: 0 0 12px rgba(255, 152, 0, 0.6);
    animation: pulseWarning 2s infinite;
}

@keyframes pulseWarning {
    0% { box-shadow: 0 0 5px rgba(255, 152, 0, 0.4); }
    50% { box-shadow: 0 0 20px rgba(255, 87, 34, 0.8); transform: scale(1.02); }
    100% { box-shadow: 0 0 5px rgba(255, 152, 0, 0.4); transform: scale(1); }
}

.kpi.warning .value {
    color: #e65100; /* stronger orange */
    font-weight: bold;
}


</style>
</head>
<body>
      <div class="print-header">RetailPluse</div>
<div class="container">

<div class="header">
    <div class="h-title"><?= h($pageTitle) ?> — <?= h($title) ?></div>
    <div>
        <a href="#" class="small" style="text-decoration:none;" onclick="window.print(); return false;">
            Export / Print
        </a>
    </div>
</div>




    <div class="panel">
        <form method="get" class="filters">
            <input type="hidden" name="report_type" id="report_type" value="<?= h($report_type) ?>">
            <div>
                <a href="home.php" class="btn btn-primary" style="margin-right: 15px; text-decoration: none;">
    ← Back to Dashboard
</a>


                <button type="button" class="btn gap-3" onclick="setQuick('today')">Today</button>
                
            </div>
            <div>
                <button type="button" class="btn" onclick="setQuick('month')">This Month</button>
            </div>
            <div>
                <button type="button" class="btn" onclick="setQuick('year')">This Year</button>
            </div>

            <div>
                <select id="rt" name="report_type" onchange="toggleFields()">
                    <option value="range" <?= $report_type==='range'?'selected':'' ?>>Date Range</option>
                    <option value="monthly" <?= $report_type==='monthly'?'selected':'' ?>>Monthly</option>
                    <option value="yearly" <?= $report_type==='yearly'?'selected':'' ?>>Yearly</option>
                </select>
            </div>

            <div id="rangeFields" style="display:<?= $report_type==='range'?'block':'none' ?>">
                <input type="date" name="from" value="<?= h(substr($start_date,0,10)) ?>">
                <input type="date" name="to" value="<?= h(substr($end_date,0,10)) ?>">
            </div>

            <div id="monthField" style="display:<?= $report_type==='monthly'?'block':'none' ?>">
                <input type="month" name="month" value="<?= h(substr($start_date,0,7)) ?>">
            </div>

            <div id="yearField" style="display:<?= $report_type==='yearly'?'block':'none' ?>">
                <select name="year">
                    <?php $cy = (int)date('Y'); for ($y=$cy;$y>=$cy-5;$y--): ?>
                        <option value="<?= $y ?>" <?= ($year==$y)?'selected':'' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <label class="checkbox small">
                <input type="checkbox" name="exclude_cancelled" value="1" <?= $exclude_cancelled?'checked':'' ?>> Exclude Cancelled
            </label>

            <div>
                <button type="submit" class="btn">Apply</button>
            </div>

            
        </form>
    </div>

    <!-- KPIs -->
    <div class="kpis">
    <div class="kpi"><div class="label">Total Revenue</div><div class="value">₹<?= number_format($kpi['revenue'],2) ?></div></div>
    <div class="kpi"><div class="label">Total Orders</div><div class="value"><?= number_format($kpi['orders']) ?></div></div>
    <div class="kpi"><div class="label">Total Cost</div><div class="value">₹<?= number_format($kpi['cost'],2) ?></div></div>
    <div class="kpi"><div class="label">Gross Profit</div><div class="value">₹<?= number_format($kpi['profit'],2) ?></div></div>
<div class="kpi <?= ($kpi['profit_margin'] < 50) ? 'warning' : '' ?>">
    <div class="label">Profit Margin</div>
    <div class="value">
        <?= number_format($kpi['profit_margin'],2) ?>%
    </div>
</div>
    <div class="kpi"><div class="label">Avg Order Value</div><div class="value">₹<?= number_format($kpi['avg'],2) ?></div></div>
    <!-- <div class="kpi"><div class="label">Offer Loss</div><div class="value">₹<?= number_format($kpi['offer_loss'],2) ?></div></div> -->
</div>

    <!-- Charts -->
    <div class="grid grid-cols-2" style="margin-bottom:12px">
        <div class="panel">
            <canvas id="salesChart" height="120"></canvas>
        </div>
        <div class="panel">
            <canvas id="ordersChart" height="120"></canvas>
        </div>
    </div>

  <div class="grid grid-cols-2" style="margin-bottom:15px; display:flex; justify-content:center;">
    <div class="panel" style="max-width:600px; margin:0 auto;">
    <canvas id="payChart" height="200"></canvas>
</div>

</div>


    <!-- Top products & Orders table -->
    <div class="grid grid-cols-2">
        <div class="panel">
            <h4 style="margin-top:0">Top Products</h4>
            <table class="table top-products">
                <thead><tr><th>Product</th><th>Qty</th><th>Revenue</th></tr></thead>
                <tbody>
                    <?php if(count($top_products)): foreach($top_products as $p): ?>
                        <tr>
                            <td><?= h($p['product_name']) ?></td>
                            <td><?= (int)$p['qty'] ?></td>
                            <td>₹<?= number_format($p['revenue'],2) ?></td>
                            <!-- <td>₹<?= number_format($p['profit'],2) ?></td> -->
                        </tr>
                    <?php endforeach; else: ?>
                        <tr><td colspan="4" class="small muted">No product data.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="panel" style="overflow:auto;max-height:420px">
    <h4 style="margin-top:0">Orders (up to 500)</h4>
    <table class="table">
        <thead>
            <tr>
                <th>Order #</th>
                <th>Date</th>
                <th>Revenue</th>
                <th>Cost</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($orders_table)): foreach($orders_table as $o): ?>
                <tr>
                    <td><?= h($o['id']) ?></td>
                    <td><?= h(date('M j, Y g:i a', strtotime($o['created_at']))) ?></td>
                    <td>₹<?= number_format($o['revenue'],2) ?></td>
                    <td>₹<?= number_format($o['cost'],2) ?></td>
                    <td>
                        <span class="status-badge <?= getStatusClass($o['status']) ?>">
                            <?= h($o['status']) ?>
                        </span>
                    </td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="5" class="small muted">No orders in this range.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
    </div>

</div> <!-- container -->

<script>



// Toggle fields
function toggleFields(){
    const rt = document.getElementById('rt').value;
    document.getElementById('rangeFields').style.display = rt === 'range' ? 'block' : 'none';
    document.getElementById('monthField').style.display = rt === 'monthly' ? 'block' : 'none';
    document.getElementById('yearField').style.display = rt === 'yearly' ? 'block' : 'none';
}
document.addEventListener("click", function (e) {
    if (!searchInput.contains(e.target) && !dropdownMenu.contains(e.target)) {
        dropdownMenu.classList.remove("show");
    }
});
// Quick sets
function setQuick(which){
    const d = new Date();
    if (which === 'today'){
        const s = d.toISOString().slice(0,10);
        document.querySelector('input[name="from"]').value = s;
        document.querySelector('input[name="to"]').value = s;
        document.getElementById('rt').value = 'range';
    } else if (which === 'month'){
        const y = d.getFullYear(), m = (d.getMonth()+1).toString().padStart(2,'0');
        document.querySelector('input[name="month"]').value = y + '-' + m;
        document.getElementById('rt').value = 'monthly';
    } else if (which === 'year'){
        const y = d.getFullYear();
        document.querySelector('select[name="year"]').value = y;
        document.getElementById('rt').value = 'yearly';
    }
    toggleFields();
}

// Charts data from PHP
const labels = <?= json_safe($labels_out ?? $labels) ?>;
const salesData = <?= json_safe($sales_out ?? $sales_series) ?>;
const ordersData = <?= json_safe($orders_out ?? $orders_series) ?>;
const profitData = <?= json_safe($profit_out ?? $profit_series) ?>;
const payLabels = <?= json_safe($pay_labels) ?>;
const payValues = <?= json_safe($pay_values) ?>;

// Sales chart (Revenue Over Time)
new Chart(document.getElementById('salesChart'), {
    type: 'bar',
    data: { 
        labels: labels, 
        datasets: [{
            label: 'Revenue (₹)', 
            data: salesData, 
            backgroundColor: 'rgba(74,35,247,0.20)', 
            borderColor: '#4a23f7', 
            borderWidth: 1 
        }]
    },
    options:{
        responsive:true, 
        plugins:{
            legend:{display:false},
            title:{display:true, text:'Revenue Over Time', font:{size:16}}
        }
    }
});

// Orders chart (Orders Over Time)
new Chart(document.getElementById('ordersChart'), {
    type: 'line',
    data: { 
        labels: labels, 
        datasets: [{
            label: 'Orders', 
            data: ordersData, 
            borderColor: '#A26BFF', 
            backgroundColor:'rgba(162,107,255,0.12)', 
            fill:true, 
            tension:0.3 
        }]
    },
    options:{
        responsive:true, 
        plugins:{
            legend:{display:false},
            title:{display:true, text:'Orders Over Time', font:{size:16}}
        }
    }
});

// Profit chart (Profit Over Time)
// new Chart(document.getElementById('profitChart'), {
//     type: 'bar',
//     data: { 
//         labels: labels, 
//         datasets: [{
//             label: 'Profit (₹)', 
//             data: profitData, 
//             backgroundColor: 'rgba(23,162,184,0.18)', 
//             borderColor:'#17a2b8', 
//             borderWidth:1 
//         }]
//     },
//     options:{
//         responsive:true, 
//         plugins:{
//             legend:{display:false},
//             title:{display:true, text:'Profit Over Time', font:{size:16}}
//         }
//     }
// });

// Payment Breakdown - Horizontal Bar Chart
new Chart(document.getElementById('payChart'), {
    type: 'doughnut',
    data: {
        labels: payLabels,
        datasets: [{
            data: payValues,
            backgroundColor: ['#4a23f7','#17a2b8','#ffc107','#28a745'],
            borderRadius: 10, // rounded edges for modern look
            cutout: '70%' // makes it look like a ring
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom' },
            title: { display: true, text: 'Payment Method Breakdown', font:{size:16} }
        }
    }
});

</script>



<script>
// Toggle fields
function toggleFields(){
    const rt = document.getElementById('rt').value;
    document.getElementById('rangeFields').style.display = rt === 'range' ? 'block' : 'none';
    document.getElementById('monthField').style.display = rt === 'monthly' ? 'block' : 'none';
    document.getElementById('yearField').style.display = rt === 'yearly' ? 'block' : 'none';
}
document.addEventListener("click", function (e) {
            if (!searchInput.contains(e.target) && !dropdownMenu.contains(e.target)) {
                dropdownMenu.classList.remove("show");
            }
        });
// Quick sets
function setQuick(which){
    const d = new Date();
    if (which === 'today'){
        const s = d.toISOString().slice(0,10);
        document.querySelector('input[name="from"]').value = s;
        document.querySelector('input[name="to"]').value = s;
        document.getElementById('rt').value = 'range';
    } else if (which === 'month'){
        const y = d.getFullYear(), m = (d.getMonth()+1).toString().padStart(2,'0');
        document.querySelector('input[name="month"]').value = y + '-' + m;
        document.getElementById('rt').value = 'monthly';
    } else if (which === 'year'){
        const y = d.getFullYear();
        document.querySelector('select[name="year"]').value = y;
        document.getElementById('rt').value = 'yearly';
    }
    toggleFields();
}

// Charts data from PHP
const labels = <?= json_safe($labels_out ?? $labels) ?>;
const salesData = <?= json_safe($sales_out ?? $sales_series) ?>;
const ordersData = <?= json_safe($orders_out ?? $orders_series) ?>;
const profitData = <?= json_safe($profit_out ?? $profit_series) ?>;
const payLabels = <?= json_safe($pay_labels) ?>;
const payValues = <?= json_safe($pay_values) ?>;
const statusLabels = <?= json_safe($status_labels) ?>;
const statusValues = <?= json_safe($status_values) ?>;

// Sales chart
new Chart(document.getElementById('salesChart'), {
    type: 'bar',
    data: { labels: labels, datasets: [{ label: 'Revenue (₹)', data: salesData, backgroundColor: 'rgba(74,35,247,0.20)', borderColor: '#4a23f7', borderWidth: 1 }]},
    options:{ responsive:true, plugins:{legend:{display:false}}}
});

// Orders chart
new Chart(document.getElementById('ordersChart'), {
    type: 'line',
    data: { labels: labels, datasets: [{ label: 'Orders', data: ordersData, borderColor: '#A26BFF', backgroundColor:'rgba(162,107,255,0.12)', fill:true, tension:0.3 }]},
    options:{ responsive:true, plugins:{legend:{display:false}}}
});

// Profit chart
new Chart(document.getElementById('profitChart'), {
    type: 'bar',
    data: { labels: labels, datasets: [{ label: 'Profit (₹)', data: profitData, backgroundColor: 'rgba(23,162,184,0.18)', borderColor:'#17a2b8', borderWidth:1 }]},
    options:{ responsive:true, plugins:{legend:{display:false}}}
});

// Payment donut
new Chart(document.getElementById('payChart'), {
    type: 'doughnut',
    data: { labels: payLabels, datasets: [{ data: payValues }] },
    options:{ responsive:true, plugins:{legend:{position:'bottom'}}}
});
</script>
<style>
.status-badge {
    display: inline-block;
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    color: white;
    text-transform: capitalize;
}
.status-delivered { background-color: #28a745; } /* green */
.status-pending { background-color: #ffc107; color: #212529; } /* yellow */
.status-dispatched { background-color: #dc3545; } /* red */
.status-default { background-color: #6c757d; } /* gray */



</style>

