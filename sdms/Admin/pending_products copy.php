<?php
include("includes/header.php");
include("../conn.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $new_status = $_POST['new_status'];

    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $order_id);
    $stmt->execute();

    echo "<script>window.location.href='pending_products.php';</script>";
    exit();
}

// Fetch all pending orders
$sql = "SELECT orders.*, shop_owners.owner_name 
        FROM orders 
        JOIN shop_owners ON orders.shop_owner_id = shop_owners.id 
        WHERE orders.status = 'Pending' 
        ORDER BY orders.created_at DESC";


$result = $conn->query($sql);
?>
<div class="content-wrapper">
    <div class="container my-5">
        <h2 class="mb-4">Pending Orders</h2>
        <div class="table-responsive">
            <table id="pendingTable" class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Order ID</th>
                        <th>Owner</th>
                        <th>Phone</th>
                        <th>Total</th>
                        <th>Address</th>
                        <th>Payment</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['owner_name']) ?></td>
                            <td><?= htmlspecialchars($row['phone']) ?></td>
                            <td>₹<?= number_format($row['grand_total'], 2) ?></td>
                            <td><?= htmlspecialchars($row['address'] . ', ' . $row['city'] . ' - ' . $row['pincode']) ?>
                            </td>
                            <td><?= strtoupper($row['payment_method']) ?></td>
                            <td><?= date('d M Y, h:i A', strtotime($row['created_at'])) ?></td>
                            <td>
                                <a href="order_details.php?order_id=<?= $row['id'] ?>" class="btn btn-info btn-sm">View</a>
                                <button class="btn btn-success btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#confirmModal<?= $row['id'] ?>">Dispatch</button>

                                <!-- Modal -->
                                <div class="modal fade" id="confirmModal<?= $row['id'] ?>" tabindex="-1"
                                    aria-labelledby="confirmLabel<?= $row['id'] ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form method="post" class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="confirmLabel<?= $row['id'] ?>">Confirm Dispatch
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                Are you sure you want to dispatch Order #<?= $row['id'] ?>?
                                                <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
                                                <input type="hidden" name="new_status" value="Dispatched">
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" name="update_status" class="btn btn-primary">Yes,
                                                    Dispatch</button>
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
<!-- Bootstrap & DataTable Scripts -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function () {
        $('#pendingTable').DataTable();
    });
</script>

<?php include '../includes/footer.php'; ?>