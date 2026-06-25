<?php
include("includes/header.php");
include("../conn.php");

// Fetch categories from the database
$result = $conn->query("SELECT * FROM categories");

// Handle deletion of a category
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_id'])) {
    $delete_id = intval($_POST['delete_id']); // Ensure it's an integer

    // First, fetch the image path from the database
    $stmt = $conn->prepare("SELECT image FROM categories WHERE id=?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $category = $result->fetch_assoc();

    // Check if the category exists and get the image path
    if ($category) {
        $imagePath = "../uploads/categories/" . $category['image']; // Updated path

        // Delete the category from the database
        $stmt = $conn->prepare("DELETE FROM categories WHERE id=?");
        $stmt->bind_param("i", $delete_id);
        if ($stmt->execute()) {
            // If the category is deleted, remove the image file
            if (file_exists($imagePath) && !empty($category['image'])) {
                unlink($imagePath); // Delete the image file
            }
            $message = "<div class='alert alert-success'>Category deleted successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger'>Error deleting category!</div>";
        }
    } else {
        $message = "<div class='alert alert-danger'>Category not found!</div>";
    }
}
?>

<div class="content-wrapper">
    <div class="container mt-5">
        <div class="card p-4 shadow border-0">
            <h2 class="text-center text-success mb-3">Manage Categories</h2>

            <?php if (isset($message))
                echo $message; ?>

            <!-- Searchable Dropdown -->
            <div class="mb-3 position-relative">
                <input type="text" class="form-control" id="searchInput" placeholder="Search categories..."
                    autocomplete="off">
                <div class="dropdown-menu w-100" id="dropdownMenu">
                    <button class="dropdown-item category-option" data-id="all">All</button> <!-- ALL Option -->
                    <?php
                    $categories = $conn->query("SELECT id, name FROM categories");
                    while ($cat = $categories->fetch_assoc()) {
                        echo "<button class='dropdown-item category-option' data-id='{$cat['id']}'>{$cat['name']}</button>";
                    }
                    ?>
                </div>
            </div>

            <div class="d-flex justify-content-between mb-3">
                <button class="btn btn-primary" id="sortBtn">Sort</button>
                <button class="btn btn-secondary" id="clearBtn">Clear</button>
            </div>

            <table class="table table-bordered table-hover" id="categoryTable">
                <thead class="table-success">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Image</th>
                        <th>Visibility</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['description']); ?></td>
                            <td>
                                <?php if (!empty($row['image'])) { ?>
                                    <img src="../uploads/categories/<?php echo htmlspecialchars($row['image']); ?>" width="50"
                                        class="rounded border">
                                <?php } else {
                                    echo "No Image";
                                } ?>
                            </td>
                            <td><?php echo ucfirst(htmlspecialchars($row['visible'])); ?></td>
                            <td>
                                <button class="btn btn-warning btn-sm editBtn" data-bs-toggle="modal"
                                    data-bs-target="#editModal" data-id="<?php echo $row['id']; ?>"
                                    data-name="<?php echo htmlspecialchars($row['name']); ?>"
                                    data-description="<?php echo htmlspecialchars($row['description']); ?>"
                                    data-visible="<?php echo htmlspecialchars($row['visible']); ?>"
                                    data-image="<?php echo htmlspecialchars($row['image']); ?>">
                                    Edit
                                </button>

                                <button class="btn btn-danger btn-sm deleteBtn" data-bs-toggle="modal"
                                    data-bs-target="#deleteModal" data-id="<?php echo $row['id']; ?>">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel">Confirm Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this category?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST" action="">
                    <input type="hidden" name="delete_id" id="delete_id">
                    <button type="submit" class="btn btn-danger">Yes, Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Category Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="editModalLabel">Edit Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="edit_category.php" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="edit_id" id="edit_id">

                    <div class="mb-3">
                        <label for="edit_name" class="form-label">Category Name</label>
                        <input type="text" class="form-control" id="edit_name" name="edit_name" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_description" class="form-label">Description</label>
                        <textarea class="form-control" id="edit_description" name="edit_description"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="edit_visible" class="form-label">Visibility</label>
                        <select class="form-select" id="edit_visible" name="edit_visible">
                            <option value="visible">Visible</option>
                            <option value="hidden">Hidden</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="edit_image" class="form-label">Change Image</label>
                        <input type="file" class="form-control" id="edit_image" name="edit_image" accept="image/*">
                        <img id="editImagePreview" src="#" class="mt-2 d-none" width="100">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        // DELETE BUTTON HANDLING
        document.querySelectorAll(".deleteBtn").forEach(button => {
            button.addEventListener("click", function () {
                let categoryId = this.getAttribute("data-id");
                document.getElementById("delete_id").value = categoryId;
            });
        });

        // EDIT BUTTON HANDLING
        document.querySelectorAll(".editBtn").forEach(button => {
            button.addEventListener("click", function () {
                let categoryId = this.getAttribute("data-id");
                let categoryName = this.getAttribute("data-name");
                let categoryDescription = this.getAttribute("data-description");
                let categoryVisibility = this.getAttribute("data-visible");
                let categoryImage = this.getAttribute("data-image");

                document.getElementById("edit_id").value = categoryId;
                document.getElementById("edit_name").value = categoryName;
                document.getElementById("edit_description").value = categoryDescription;
                document.getElementById("edit_visible").value = categoryVisibility;

                let imagePreview = document.getElementById("editImagePreview");
                if (categoryImage) {
                    imagePreview.src = "../uploads/categories/" + categoryImage; // Updated path
                    imagePreview.classList.remove("d-none");
                } else {
                    imagePreview.classList.add("d-none");
                }
            });
        });

        // Sort and Clear button functionality
        document.getElementById("sortBtn").addEventListener("click", function () {
            // Implement sorting logic here
            alert("Sort functionality not implemented yet.");
        });

        document.getElementById("clearBtn").addEventListener("click", function () {
            document.getElementById("searchInput").value = "";
            // Reset the table to show all categories
            let rows = document.querySelectorAll("#categoryTable tbody tr");
            rows.forEach(row => row.style.display = "");
        });
    });
</script>

<?php include("includes/footer.php"); ?>