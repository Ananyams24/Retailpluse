<?php
include("includes/header.php");
include("../conn.php");

// Fetch approved shop owners
$approved_query = "SELECT id, owner_name, shop_name, email, phone_number, address, status FROM shop_owners WHERE status = 'approved'";
$approved_result = $conn->query($approved_query);

// Handle status update via POST request
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['owner_id'])) {
    $owner_id = $_POST['owner_id'];

    if (isset($_POST['action']) && $_POST['action'] == "reject") {
        $new_status = "rejected";
        $redirect_page = "rejected.php";
    } elseif (isset($_POST['action']) && $_POST['action'] == "pending") {
        $new_status = "pending";
        $redirect_page = "pending.php";
    }

    if (isset($new_status)) {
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

    // Handle Update Request
    if (isset($_POST['update'])) {
        $owner_name = $_POST['owner_name'];
        $shop_name = $_POST['shop_name'];
        $email = $_POST['email'];
        $phone_number = $_POST['phone_number'];
        $address = $_POST['address'];

        $update_query = "UPDATE shop_owners SET owner_name = ?, shop_name = ?, email = ?, phone_number = ?, address = ? WHERE id = ?";
        $stmt = $conn->prepare($update_query);
        $stmt->bind_param("sssssi", $owner_name, $shop_name, $email, $phone_number, $address, $owner_id);

        if ($stmt->execute()) {
            echo "<script>alert('Owner details updated successfully!'); window.location.href='approved.php';</script>";
        } else {
            echo "<script>alert('Error updating details. Please try again.');</script>";
        }
        $stmt->close();
    }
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

            <!-- Approved Shop Owners -->
            <div class="card shadow-lg border-0">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0"><i class="fas fa-check-circle me-2"></i> Approved Shop Owners</h3>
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
                            <tbody id="approvedOwnersTable">
                                <?php
                                if ($approved_result->num_rows > 0) {
                                    $counter = 1;
                                    while ($row = $approved_result->fetch_assoc()) {
                                        echo "<tr>";
                                        echo "<td>" . $counter++ . "</td>";
                                        echo "<td id='owner_name_{$row['id']}'>" . htmlspecialchars($row['owner_name']) . "</td>";
                                        echo "<td id='shop_name_{$row['id']}'>" . htmlspecialchars($row['shop_name']) . "</td>";
                                        echo "<td id='email_{$row['id']}'>" . htmlspecialchars($row['email']) . "</td>";
                                        echo "<td id='phone_number_{$row['id']}'>" . htmlspecialchars($row['phone_number']) . "</td>";
                                        echo "<td id='address_{$row['id']}'>" . htmlspecialchars($row['address']) . "</td>";
                                        echo "<td><span class='badge bg-success px-3 py-2'>" . ucfirst(htmlspecialchars($row['status'])) . "</span></td>";
                                        echo "<td class='text-center'>
                                                <form method='POST' style='display:inline;'>
    <input type='hidden' name='owner_id' value='" . $row['id'] . "'>
    <button type='submit' name='action' value='reject' 
        class='btn btn-sm btn-danger me-1 action-btn'>
        <i class='fas fa-times'></i> Reject
    </button>
</form>
<br>
<form method='POST' style='display:inline;'>
    <input type='hidden' name='owner_id' value='" . $row['id'] . "'>
    <button type='submit' name='action' value='pending' 
        class='btn btn-sm btn-warning me-1 action-btn'>
        <i class='fas fa-clock'></i> Pending
    </button>
</form>

                                                
                                              </td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='8' class='text-center text-muted'>No approved shop owners found.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
       <div class="card-footer status-filter text-center">
    <!-- <button class="btn btn-outline-primary active" onclick="window.location.href='allowners.php'">All</button> -->
    <button class="btn btn-outline-success" onclick="window.location.href='approved.php'">Approved</button>
    <button class="btn btn-outline-warning" onclick="window.location.href='pending.php'">Pending</button>
    <button class="btn btn-outline-danger" onclick="window.location.href='rejected.php'">Rejected</button>
</div>

    </section>
</div>

<!-- Update Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="editModalLabel"><i class="fas fa-edit me-2"></i> Update Shop Owner</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST">
                    <input type="hidden" name="owner_id" id="edit_owner_id">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Owner Name</label>
                            <input type="text" class="form-control" name="owner_name" id="edit_owner_name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Shop Name</label>
                            <input type="text" class="form-control" name="shop_name" id="edit_shop_name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" id="edit_email" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number</label>
                            <input type="text" class="form-control" name="phone_number" id="edit_phone_number" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control" name="address" id="edit_address" required>
                        </div>
                    </div>
                    <div class="text-end mt-3">
                        <button type="submit" name="update" class="btn btn-success px-4">
                            <i class="fas fa-save"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function editOwner(id) {
        document.getElementById('edit_owner_id').value = id;
        document.getElementById('edit_owner_name').value = document.getElementById('owner_name_' + id).innerText;
        document.getElementById('edit_shop_name').value = document.getElementById('shop_name_' + id).innerText;
        document.getElementById('edit_email').value = document.getElementById('email_' + id).innerText;
        document.getElementById('edit_phone_number').value = document.getElementById('phone_number_' + id).innerText;
        document.getElementById('edit_address').value = document.getElementById('address_' + id).innerText;

        var modal = new bootstrap.Modal(document.getElementById('editModal'));
        modal.show();
    }
</script>

<?php
include("includes/footer.php");
?>
