<?php
$pageTitle = "Delivered Orders"; // <--- Set Page Title here

include("includes/header.php");
include("../conn.php");

// Fetch delivered orders
$sql = "SELECT orders.*, shop_owners.owner_name 
        FROM orders 
        JOIN shop_owners ON orders.shop_owner_id = shop_owners.id 
        WHERE orders.status = 'Delivered' 
        ORDER BY orders.created_at DESC";
$result = $conn->query($sql);
?>

<div class="content-wrapper">
    <div class="container my-4">

        <!-- 🔎 Custom Search Bar -->
        <div class="d-flex justify-content-end mb-3">
            <div class="input-group search-box">
                <input type="text" class="form-control" placeholder="Search delivered orders..." id="searchInput">
                <button class="btn btn-primary">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>

        <!-- 📝 Table Card -->
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-primary text-white fw-bold">
                Delivered Orders
            </div>
            <div class="card-body p-3">
                <div class="table-responsive" id="deliveredTable"></div>
            </div>
        </div>
    </div>
</div>

<!-- Grid.js CDN -->
<link href="https://unpkg.com/gridjs/dist/theme/mermaid.min.css" rel="stylesheet" />
<script src="https://unpkg.com/gridjs/dist/gridjs.umd.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<style>
    /* 🔎 Search Bar Styling */
    .search-box {
        max-width: 320px;
        border-radius: 50px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
    }
    .search-box:focus-within {
        box-shadow: 0 6px 18px rgba(0,0,0,0.12);
        transform: translateY(-1px);
    }
    .search-box input {
        border: none;
        font-size: 14px;
    }

    /* Table Enhancements */
    .gridjs-table {
        width: 100% !important;
        margin-bottom: 0;
    }
    .gridjs-table th {
        background: #f8f9fa;
        font-weight: 600;
        text-align: center;
        vertical-align: middle;
    }
    .gridjs-table td {
        vertical-align: middle;
        text-align: center;
    }
    .gridjs-container {
        overflow-x: auto;
    }

    /* Highlight animation for matching rows */
    @keyframes highlight {
        from { background-color: #fff9c4; }
        to { background-color: transparent; }
    }
    .highlight {
        animation: highlight 1s ease;
    }
</style>

<script>
    const data = [
        <?php
        while ($row = $result->fetch_assoc()):
            $id = $row['id'];
            $name = htmlspecialchars($row['owner_name']);
            $phone = htmlspecialchars($row['phone']);

            // 🔹 Recalculate order total dynamically
            $item_stmt = $conn->prepare("
                SELECT oi.quantity, p.sp_per_unit, p.price, p.is_offer_product
                FROM order_items oi
                JOIN products p ON oi.product_id = p.id
                WHERE oi.order_id = ?
            ");
            $item_stmt->bind_param("i", $id);
            $item_stmt->execute();
            $item_result = $item_stmt->get_result();

            $subtotal = 0;
            while ($item = $item_result->fetch_assoc()) {
                if ($item['is_offer_product'] == 1) {
                    $subtotal += $item['price'] * $item['quantity'];
                } else {
                    $subtotal += $item['sp_per_unit'] * $item['quantity'];
                }
            }
            $tax = $subtotal * 0.05;
            $shipping = ($subtotal > 0 && $subtotal < 500) ? 50 : 0;
            $grand_total = $subtotal + $tax + $shipping;

            $total = '₹' . number_format($grand_total, 2);

            $address = htmlspecialchars($row['address'] . ', ' . $row['city'] . ' - ' . $row['pincode']);
            $date = date('d M Y, h:i A', strtotime($row['created_at']));

            // 🔹 Normalize payment label
            $payment_method = strtolower($row['payment_method']);
            $status = $row['status'];

            if ($status === 'Delivered' && in_array($payment_method, ['offline', 'pending', 'unpaid'])) {
                $paid = 'COD';
            } elseif ($payment_method === 'paid') {
                $paid = 'PAID';
            } elseif ($payment_method === 'cod') {
                $paid = 'COD';
            } else {
                $paid = 'PENDING';
            }

            $viewBtn = "<a href='order_details.php?order_id=$id' class='btn btn-secondary btn-sm'>View</a>";

            echo "['$id', '$name', '$phone', '$total', gridjs.html(`<div style=\"max-width:250px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis\">$address</div>`), '$paid', '$date', gridjs.html(`$viewBtn`)],";
        endwhile;
        ?>
    ];

    // Init Grid.js (without built-in search)
    const grid = new gridjs.Grid({
        columns: [
            'Order ID',
            'Owner',
            'Phone',
            'Total',
            'Address',
            'Paid',
            'Date',
            'View'
        ],
        data: data,
        pagination: { limit: 10 },
        sort: true,
        fixedHeader: true,
        className: {
            table: 'table table-bordered table-hover align-middle text-center'
        }
    }).render(document.getElementById("deliveredTable"));

    // 🔎 Custom Search Logic
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        document.querySelectorAll('#deliveredTable table tbody tr').forEach(row => {
            const rowText = row.textContent.toLowerCase();
            if (rowText.includes(searchTerm)) {
                row.style.display = '';
                row.classList.add('highlight');
                setTimeout(() => row.classList.remove('highlight'), 1000);
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>
<!-- <script src="plugins/jquery/jquery.min.js"></script>
<script src="dist/js/adminlte.min.js"></script> -->
<?php include 'includes/footer.php'; ?>
