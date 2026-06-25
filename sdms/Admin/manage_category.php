<?php
$pageTitle = "Manage Category"; // <--- Set Page Title here

include("includes/header.php");
include("../conn.php");

// Function to fetch categories
function fetchCategories($conn)
{
    return $conn->query("SELECT * FROM categories");
}

// Function to delete a category
function deleteCategory($conn, $delete_id)
{
    // Fetch the image path from the database
    $stmt = $conn->prepare("SELECT image FROM categories WHERE id=?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $category = $result->fetch_assoc();

    if ($category) {
        $imagePath = "../uploads/categories/" . $category['image'];

        // Delete the category from the database
        $stmt = $conn->prepare("DELETE FROM categories WHERE id=?");
        $stmt->bind_param("i", $delete_id);
        if ($stmt->execute()) {
            // Remove the image file if it exists
            if (!empty($category['image']) && file_exists($imagePath)) {
                unlink($imagePath);
            }
            return "<div class='alert alert-success'>Category deleted successfully!</div>";
        } else {
            return "<div class='alert alert-danger'>Error deleting category!</div>";
        }
    } else {
        return "<div class='alert alert-danger'>Category not found!</div>";
    }
}

// Handle deletion of a category
$message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_id'])) {
    $delete_id = intval($_POST['delete_id']);
    $message = deleteCategory($conn, $delete_id);
}

// Fetch categories from the database
$result = fetchCategories($conn);
?>

<style>
    /* ===== Reuse Modern Card & Table Styling ===== */
    .card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        transform-style: preserve-3d;
        transition: all 0.5s ease;
        overflow: hidden;
        background: linear-gradient(145deg, #ffffff, #f8f9fa);
    }

    .card:hover {
        transform: translateY(-5px) rotateX(2deg);
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    }

    .card-header {
        background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
        color: white;
        border-radius: 15px 15px 0 0 !important;
        padding: 15px 20px;
        border-bottom: none;
    }

    .table {
        border-collapse: separate;
        border-spacing: 0 10px;
    }

    .table thead th {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        border: none !important;
        color: #2c3e50;
        font-weight: 600;
        padding: 15px;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 1px;
        position: sticky;
        top: 0;
        z-index: 10;
    }

    .table tbody tr {
        transition: all 0.3s ease;
        transform-style: preserve-3d;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        border-radius: 10px;
        margin-bottom: 10px;
        background: white;
    }

    .table tbody tr:hover {
        transform: scale(1.01) translateY(-3px) rotateY(1deg);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        z-index: 2;
    }

    .table td {
        padding: 15px;
        vertical-align: middle;
        border-top: none;
        border-bottom: 1px solid #f1f1f1;
        position: relative;
    }

    .table td:first-child {
        border-radius: 10px 0 0 10px;
    }

    .table td:last-child {
        border-radius: 0 10px 10px 0;
    }

    /* Badges for visibility */
    .badge {
        padding: 8px 12px;
        font-weight: 500;
        font-size: 0.75rem;
        border-radius: 50px;
        text-transform: uppercase;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .bg-visible {
        background: linear-gradient(135deg, #2ecc71, #27ae60);
        color: white;
    }

    .bg-hidden {
        background: linear-gradient(135deg, #e74c3c, #c0392b);
        color: white;
    }

    /* Search box styling */
    .search-box {
        background: white;
        border-radius: 50px;
        padding: 8px 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .search-box:focus-within {
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        transform: translateY(-2px);
    }

    /* Dropdown style */
    .dropdown-menu {
        max-height: 200px;
        overflow-y: auto;
    }
</style>

<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-md-12">
                    <div class="card floating">

                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                <!-- <i class="fas fa-list-alt mr-2"></i> -->
                                Manage Categories
                            </h3>
                            <div class="card-tools">
                                <div class="input-group input-group-sm search-box">
                                    <input type="text" class="form-control" placeholder="Search categories..." id="searchInput">
                                    <div class="input-group-append">
                                        <button class="btn btn-primary">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <?php if (!empty($message)) echo $message; ?>

                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Description</th>
                                            <th>Image</th>
                                            <th>Visibility</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="categoryTableBody">
                                        <?php 
                                        $counter = 1;
                                        while ($row = $result->fetch_assoc()) { ?>
                                            <tr>
                                                <td><?php echo $counter++; ?></td>
                                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                                <td><?php echo htmlspecialchars($row['description']); ?></td>
                                                <td>
                                                    <?php if (!empty($row['image'])) { ?>
                                                        <img src="../uploads/categories/<?php echo htmlspecialchars($row['image']); ?>" width="50" class="rounded border">
                                                    <?php } else { echo "No Image"; } ?>
                                                </td>
                                                <td>
                                                    <span class="badge <?php echo $row['visible'] === 'visible' ? 'bg-visible' : 'bg-hidden'; ?>">
                                                        <?php echo ucfirst(htmlspecialchars($row['visible'])); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <button class="btn btn-warning btn-sm editBtn" 
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editModal"
                                                        data-id="<?php echo $row['id']; ?>"
                                                        data-name="<?php echo htmlspecialchars($row['name']); ?>"
                                                        data-description="<?php echo htmlspecialchars($row['description']); ?>"
                                                        data-visible="<?php echo htmlspecialchars($row['visible']); ?>"
                                                        data-image="<?php echo htmlspecialchars($row['image']); ?>">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button class="btn btn-danger btn-sm deleteBtn"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#deleteModal"
                                                        data-id="<?php echo $row['id']; ?>">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="card-footer text-center">
                            <button class="btn btn-outline-primary active">All</button>
                            <button class="btn btn-outline-success">Visible</button>
                            <button class="btn btn-outline-danger">Hidden</button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Confirm Deletion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">Are you sure you want to delete this category?</div>
                <div class="modal-footer">
                    <input type="hidden" name="delete_id" id="delete_id">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Yes, Delete</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="edit_category.php" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title">Edit Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="edit_id" id="edit_id">
                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" class="form-control" id="edit_name" name="edit_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" id="edit_description" name="edit_description"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Visibility</label>
                        <select class="form-select" id="edit_visible" name="edit_visible">
                            <option value="visible">Visible</option>
                            <option value="hidden">Hidden</option>
                        </select>
                    </div>
                    <img id="editImagePreview" class="d-none mt-2 rounded border" width="100">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">Save Changes</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    // DELETE
    document.querySelectorAll(".deleteBtn").forEach(btn => {
        btn.addEventListener("click", function () {
            document.getElementById("delete_id").value = this.dataset.id;
        });
    });

    // EDIT
    document.querySelectorAll(".editBtn").forEach(btn => {
        btn.addEventListener("click", function () {
            document.getElementById("edit_id").value = this.dataset.id;
            document.getElementById("edit_name").value = this.dataset.name;
            document.getElementById("edit_description").value = this.dataset.description;
            document.getElementById("edit_visible").value = this.dataset.visible;

            let preview = document.getElementById("editImagePreview");
            if (this.dataset.image) {
                preview.src = "../uploads/categories/" + this.dataset.image;
                preview.classList.remove("d-none");
            } else {
                preview.classList.add("d-none");
            }
        });
    });

    // SEARCH filter (live search)
    const searchInput = document.getElementById("searchInput");
    const rows = document.querySelectorAll("#categoryTableBody tr");

    searchInput.addEventListener("keyup", function () {
        const val = this.value.toLowerCase();
        rows.forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(val) ? "" : "none";
        });
    });

    // STATUS FILTER
    const filterBtns = document.querySelectorAll(".card-footer button");
    filterBtns.forEach(btn => {
        btn.addEventListener("click", function () {
            filterBtns.forEach(b => b.classList.remove("active"));
            this.classList.add("active");
            const status = this.textContent.toLowerCase();
            rows.forEach(row => {
                const vis = row.querySelector("td:nth-child(5)").innerText.toLowerCase();
                if (status === "all" || vis === status) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }
            });
        });
    });
});
</script>
<!-- <script src="plugins/jquery/jquery.min.js"></script>
<script src="dist/js/adminlte.min.js"></script> -->
<?php include("includes/footer.php"); ?>
