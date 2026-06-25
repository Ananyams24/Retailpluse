<?php
$pageTitle = "Cancelled Orders"; // <--- Set Page Title here

include("includes/header.php");
include("../conn.php");

// Fetch cancelled orders
$sql = "SELECT orders.*, shop_owners.owner_name 
        FROM orders 
        JOIN shop_owners ON orders.shop_owner_id = shop_owners.id 
        WHERE orders.status = 'Cancelled' 
        ORDER BY orders.created_at DESC";
$result = $conn->query($sql);
?>

<div class="content-wrapper">
    <div class="container my-3">
        <!-- <h3 class="mb-3 text-danger"><i class="fas fa-ban"></i> Cancelled Orders</h3> -->

        <!-- Custom Search Bar -->
        <div class="d-flex justify-content-end mb-3">
            <div class="input-group input-group-sm search-box" style="max-width:300px;">
                <input type="text" class="form-control" placeholder="Search..." id="searchInput">
                <div class="input-group-append">
                    <button class="btn btn-primary">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Grid.js Mount Point -->
        <div id="cancelledTable"></div>
    </div>
</div>

<!-- Grid.js CDN -->
<link href="https://unpkg.com/gridjs/dist/theme/mermaid.min.css" rel="stylesheet" />
<script src="https://unpkg.com/gridjs/dist/gridjs.umd.js"></script>

<style>
    /* Search Box Styling */
    .search-box {
        background: #fff;
        border-radius: 50px;
        padding: 6px 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        width: 280px;
    }
    .search-box:focus-within {
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        transform: translateY(-2px);
    }
    .search-box input {
        border: none;
        outline: none;
        box-shadow: none;
    }

    /* Highlight animation */
    @keyframes highlight {
        from { background-color: #ffff99; }
        to { background-color: transparent; }
    }
    .highlight {
        animation: highlight 1s ease;
    }
</style>

<script>
    // Data for Grid.js
    const data = [
        <?php
        while ($row = $result->fetch_assoc()):
            $id = $row['id'];
            $name = htmlspecialchars($row['owner_name']);
            $phone = htmlspecialchars($row['phone']);
            $total = '₹' . number_format($row['grand_total'], 2);
            $address = htmlspecialchars($row['address'] . ', ' . $row['city'] . ' - ' . $row['pincode']);
            $date = date('d M Y, h:i A', strtotime($row['created_at']));
            $viewBtn = "<a href='order_details.php?order_id=$id' class='btn btn-info btn-sm'><i class='fas fa-eye'></i> View</a>";
            echo "['$id', '$name', '$phone', '$total', '$address', '$date', gridjs.html(`$viewBtn`)],";
        endwhile;
        ?>
    ];

    // Render Grid.js Table
    const grid = new gridjs.Grid({
        columns: [
            'Order ID',
            'Owner',
            'Phone',
            'Total',
            'Address',
            'Date',
            { name: 'Details', sort: false }
        ],
        data: data,
        pagination: { limit: 10 },
        sort: true,
        search: false, // disable built-in search (we use custom one)
        fixedHeader: true,
        className: { table: 'table table-bordered table-hover' },
        style: {
            td: { whiteSpace: 'normal', wordWrap: 'break-word' }
        }
    }).render(document.getElementById("cancelledTable"));

    // Custom Search - only Owner + Phone columns
    document.getElementById('searchInput').addEventListener('keyup', function () {
        const searchTerm = this.value.toLowerCase();
        document.querySelectorAll('#cancelledTable table tbody tr').forEach(row => {
            const owner = row.cells[1]?.textContent.toLowerCase() || "";
            const phone = row.cells[2]?.textContent.toLowerCase() || "";
            if (owner.includes(searchTerm) || phone.includes(searchTerm)) {
                row.style.display = '';
                row.classList.add("highlight");
                setTimeout(() => row.classList.remove("highlight"), 1000);
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>
<script src="plugins/jquery/jquery.min.js"></script>
<script src="dist/js/adminlte.min.js"></script>
<?php include 'includes/footer.php'; ?>
