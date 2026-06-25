<?php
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
    <div class="container my-5">
        <h2 class="mb-4">Delivered Orders</h2>

        <!-- Grid.js Table -->
        <div id="deliveredTable"></div>
    </div>
</div>

<!-- Grid.js CDN -->
<link href="https://unpkg.com/gridjs/dist/theme/mermaid.min.css" rel="stylesheet" />
<script src="https://unpkg.com/gridjs/dist/gridjs.umd.js"></script>

<script>
    const data = [
        <?php
        while ($row = $result->fetch_assoc()):
            $id = $row['id'];
            $name = htmlspecialchars($row['owner_name']);
            $phone = htmlspecialchars($row['phone']);
            $total = '₹' . number_format($row['grand_total'], 2);
            $address = htmlspecialchars($row['address'] . ', ' . $row['city'] . ' - ' . $row['pincode']);
            $date = date('d M Y, h:i A', strtotime($row['created_at']));
            $paid = strtoupper($row['paid'] ?? 'NO'); // Fetch YES or NO
            $printBtn = "<a href='order_details.php?order_id=$id' class='btn btn-secondary btn-sm'><i class='fa fa-print'></i> Print</a>";
            echo "['$id', '$name', '$phone', '$total', gridjs.html(`<div style=\"max-width:250px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis\">$address</div>`), '$paid', '$date', gridjs.html(`$printBtn`)],";
        endwhile;
        ?>
    ];

    new gridjs.Grid({
        columns: [
            'Order ID',
            'Owner',
            'Phone',
            'Total',
            'Address',
            'Paid',
            'Date',
            'Print'
        ],
        data: data,
        pagination: { limit: 10 },
        sort: true,
        search: true,
        fixedHeader: true,
        className: {
            table: 'table table-bordered'
        }
    }).render(document.getElementById("deliveredTable"));
</script>

<?php include '../includes/footer.php'; ?>