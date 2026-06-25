<?php
include("includes/header.php");
include("../conn.php");

// Fetch pending shop owners
$pending_query = "SELECT id, owner_name, shop_name, email, phone_number, address, status FROM shop_owners WHERE status = 'pending'";
$pending_result = $conn->query($pending_query);

// Handle status update via POST request
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $owner_id = $_POST['owner_id'];
    $action = $_POST['action'];

    if ($action == "approve") {
        $new_status = "approved";
        $redirect_page = "approved.php"; // Redirect to approved.php
    } elseif ($action == "reject") {
        $new_status = "rejected";
        $redirect_page = "rejected.php"; // Redirect to rejected.php
    }

    // Update the status in the database
    $update_query = "UPDATE shop_owners SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("si", $new_status, $owner_id);

    if ($stmt->execute()) {
        echo "<script>alert('Status updated successfully!'); window.location.href='$redirect_page';</script>";
    } else {
        echo "<script>alert('Error updating status. Please try again.');</script>";
    }
    $stmt->close();
}
?>

<style>
    .action-btn {
        min-width: 110px;   /* equal button width */
        font-weight: 600;
        text-align: center;
    }
</style>

<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid mt-4">

            <!-- Pending Shop Owners -->
            <div class="card shadow-lg border-0">
                <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0"><i class="fas fa-clock me-2"></i> Pending Shop Owners</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Owner Name</th>
                                    <th>Shop Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Address</th>
                                    <th>Status</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="pendingOwnersTable">
                                <?php
                                if ($pending_result->num_rows > 0) {
                                    $counter = 1;
                                    while ($row = $pending_result->fetch_assoc()) {
                                        echo "<tr>";
                                        echo "<td>" . $counter++ . "</td>";
                                        echo "<td>" . htmlspecialchars($row['owner_name']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['shop_name']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['phone_number']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['address']) . "</td>";
                                        echo "<td><span class='badge bg-warning px-3 py-2'>" . ucfirst(htmlspecialchars($row['status'])) . "</span></td>";
                                        echo "<td class='text-center'>
                                                <form method='POST' style='display:inline;'>
                                                    <input type='hidden' name='owner_id' value='" . $row['id'] . "'>
                                                    <button type='submit' name='action' value='approve' 
                                                        class='btn btn-sm btn-success me-1 action-btn'>
                                                        <i class='fas fa-check'></i> Approve
                                                    </button>
                                                </form>
                                                <br>
                                                <form method='POST' style='display:inline;'>
                                                    <input type='hidden' name='owner_id' value='" . $row['id'] . "'>
                                                    <button type='submit' name='action' value='reject' 
                                                        class='btn btn-sm btn-danger action-btn'>
                                                        <i class='fas fa-times'></i> Reject
                                                    </button>
                                                </form>
                                              </td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='8' class='text-center text-muted'>No pending shop owners found.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        <!-- Footer Filter -->
        <div class="card-footer status-filter text-center">
            <button class="btn btn-outline-primary" onclick="window.location.href='all.php'">All</button>
            <button class="btn btn-outline-success" onclick="window.location.href='approved.php'">Approved</button>
            <button class="btn btn-outline-warning active" onclick="window.location.href='pending.php'">Pending</button>
            <button class="btn btn-outline-danger" onclick="window.location.href='rejected.php'">Rejected</button>
        </div>

    </section>
</div>

<?php
include("includes/footer.php");
?>
