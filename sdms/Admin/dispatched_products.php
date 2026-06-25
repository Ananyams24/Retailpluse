<?php
$pageTitle = "Dispatched Orders"; // <--- Set Page Title here

include("includes/header.php");
include("../conn.php");

// Handle status update with payment confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $new_status = $_POST['new_status'];
    $paid = "Yes";  // Always set to Yes

    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $order_id);
    $stmt->execute();

    echo "<script>window.location.href='dispatched_products.php';</script>";
    exit();
}

// Fetch dispatched orders
$sql = "SELECT orders.*, shop_owners.owner_name 
        FROM orders 
        JOIN shop_owners ON orders.shop_owner_id = shop_owners.id 
        WHERE orders.status = 'Dispatched' 
        ORDER BY orders.created_at DESC";
$result = $conn->query($sql);
?>

<div class="content-wrapper">
    <div class="container my-3">

        <!-- 🔎 Search Bar -->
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

        <div class="table-responsive">
            <table id="dispatchedTable" class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Order ID</th>
                        <th>Owner</th>
                        <th>Phone</th>
                        <th>Total</th>
                        <th>Address</th>
                        <th>Date</th>
                        <th>Payment</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="ordersTableBody">
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <?php
                        // 🔹 Recalculate total for this order
                        $order_id = $row['id'];
                        $item_stmt = $conn->prepare("
                            SELECT oi.quantity, p.sp_per_unit, p.price, p.is_offer_product
                            FROM order_items oi
                            JOIN products p ON oi.product_id = p.id
                            WHERE oi.order_id = ?
                        ");
                        $item_stmt->bind_param("i", $order_id);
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
                        ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['owner_name']) ?></td>
                            <td><?= htmlspecialchars($row['phone']) ?></td>
                            <td>₹<?= number_format($grand_total, 2) ?></td>
                            <td>
    <div style="max-width: 220px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"
         title="<?= htmlspecialchars($row['address'] . ', ' . $row['city'] . ' - ' . $row['pincode']) ?>">
        <?= htmlspecialchars($row['address'] . ', ' . $row['city'] . ' - ' . $row['pincode']) ?>
    </div>
</td>

                            <td><?= date('d M Y, h:i A', strtotime($row['created_at'])) ?></td>
                            <td>
    <?php
if ($row['payment_method'] === 'pending') { 
    // Offline Payment
    echo '<span class="badge bg-secondary">Pending</span>';
} elseif ($row['payment_method'] === 'paid') { 
    // Online Payment
    if (!empty($row['transaction_id'])) {
        echo '<span class="badge bg-success">Paid</span><br>';
        echo '<small>Txn: ' . htmlspecialchars($row['transaction_id']) . '</small>';
    } else {
        echo '<span class="badge bg-danger">Payment Error</span>';
    }
} elseif (strtoupper($row['payment_method']) === 'COD') { 
    // Cash on Delivery (if you keep COD separately)
    if ($row['status'] === 'Delivered') {
        echo '<span class="badge bg-warning text-dark">COD</span>';
    } else {
        echo '<span class="badge bg-secondary">Pending</span>';
    }
}
?>

</td>

                            <td>
                                <a href="order_details.php?order_id=<?= $row['id'] ?>" class="btn btn-info btn-sm">View</a>
                                <button class="btn btn-success btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#confirmModal<?= $row['id'] ?>">Deliver</button>

                                <!-- Modal -->
                                <div class="modal fade" id="confirmModal<?= $row['id'] ?>" tabindex="-1"
                                    aria-labelledby="confirmLabel<?= $row['id'] ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form method="post" class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="confirmLabel<?= $row['id'] ?>">Confirm Delivery & Payment</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                Are you sure you want to mark Order #<?= $row['id'] ?> as Delivered?
                                                <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
                                                <input type="hidden" name="new_status" value="Delivered">
                                                <input type="hidden" name="paid" value="Yes"> <!-- Always set to 'Yes' -->
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" name="update_status" class="btn btn-primary">Confirm</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- 🔎 Search Bar Logic -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const rows = document.querySelectorAll('#ordersTableBody tr');

    searchInput.addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();

        rows.forEach(row => {
            const rowText = row.textContent.toLowerCase();
            if (rowText.includes(searchTerm)) {
                row.style.display = '';
                row.style.animation = 'highlight 0.5s ease';
                setTimeout(() => row.style.animation = '', 500);
            } else {
                row.style.display = 'none';
            }
        });
    });
});

// Highlight animation
const style = document.createElement('style');
style.textContent = `
    @keyframes highlight {
        0% { background-color: rgba(106, 17, 203, 0.1); }
        100% { background-color: transparent; }
    }
    .search-box {
        background: white;
        border-radius: 50px;
        padding: 8px 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
    .search-box:focus-within {
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        transform: translateY(-2px);
    }
`;
document.head.appendChild(style);
</script>

<?php include 'includes/footer.php'; ?>
