<?php
include("includes/header.php");
include("../conn.php");

// Fetch rejected shop owners
$rejected_query = "SELECT id, owner_name, shop_name, email, phone_number, address, status FROM shop_owners WHERE status = 'rejected'";
$rejected_result = $conn->query($rejected_query);

// Handle deletion via POST request
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $owner_id = $_POST['owner_id'];

    // Delete the shop owner from the database
    $delete_query = "DELETE FROM shop_owners WHERE id = ?";
    $stmt = $conn->prepare($delete_query);
    $stmt->bind_param("i", $owner_id);

    if ($stmt->execute()) {
        echo "<script>alert('Shop owner deleted successfully!'); window.location.href='rejected.php';</script>";
    } else {
        echo "<script>alert('Error deleting shop owner. Please try again.');</script>";
    }
    $stmt->close();
}
?>
<style>
    .action-btn {
        min-width: 110px;   /* Equal button width */
        font-weight: 600;
        text-align: center;
    }
</style>

<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid mt-4">

            <!-- Rejected Shop Owners -->
            <div class="card shadow-lg border-0">
                <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0"><i class="fas fa-times-circle me-2"></i> Rejected Shop Owners</h3>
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
                            <tbody id="rejectedOwnersTable">
                                <?php
                                if ($rejected_result->num_rows > 0) {
                                    $counter = 1;
                                    while ($row = $rejected_result->fetch_assoc()) {
                                        echo "<tr>";
                                        echo "<td>" . $counter++ . "</td>";
                                        echo "<td>" . htmlspecialchars($row['owner_name']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['shop_name']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['phone_number']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['address']) . "</td>";
                                        echo "<td><span class='badge bg-danger px-3 py-2'>" . ucfirst(htmlspecialchars($row['status'])) . "</span></td>";
                                        echo "<td class='text-center'>
                                                <form method='POST' style='display:inline;' onsubmit='return confirm(\"Are you sure you want to delete this shop owner?\")'>
                                                    <input type='hidden' name='owner_id' value='" . $row['id'] . "'>
                                                    <button type='submit' class='btn btn-sm btn-danger action-btn'>
                                                        <i class='fas fa-trash'></i> Delete
                                                    </button>
                                                </form>
                                              </td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='8' class='text-center text-muted'>No rejected shop owners found.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        <!-- Footer filter buttons -->
        <div class="card-footer status-filter text-center">
            <button class="btn btn-outline-success" onclick="window.location.href='approved.php'">Approved</button>
            <button class="btn btn-outline-warning" onclick="window.location.href='pending.php'">Pending</button>
            <!-- Rejected stays active -->
            <button class="btn btn-outline-danger active">Rejected</button>
        </div>
    </section>
</div>

<?php
include("includes/footer.php");
?>
