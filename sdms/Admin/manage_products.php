<?php
$pageTitle = "Manage Products"; // <--- Set Page Title here

include("includes/header.php");
include("../conn.php");

$message = "";

// Handle form submissions (update, restock, delete)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Update Product
    if (isset($_POST['update_product'])) {
        $update_id = intval($_POST['update_id']); // Ensure it's an integer
        $name = trim($_POST['update_name']);
        $description = trim($_POST['update_description']);
        $package_size = trim($_POST['update_package_size']); // New package size field
        $cp_per_unit = floatval($_POST['update_cp_per_unit']); // Cost Price
        $sp_per_unit = floatval($_POST['update_sp_per_unit']); // Selling Price
        $image = ""; // Initialize image variable

        // Fetch the existing image from the database
        $stmt = $conn->prepare("SELECT image FROM products WHERE id=?");
        $stmt->bind_param("i", $update_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $product = $result->fetch_assoc();

        // Check if the product exists and get the existing image
        if ($product) {
            $existing_image = $product['image'];
        } else {
            $existing_image = ""; // Handle case where product does not exist
        }

        // Handle Image Upload
        if (!empty($_FILES['update_image']['name'])) {
            $imageFileType = strtolower(pathinfo($_FILES["update_image"]["name"], PATHINFO_EXTENSION));
            $allowed_types = ["jpg", "jpeg", "png", "gif"];
            $target_dir = "../uploads/products/";

            // Check if the directory exists, if not, create it
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true); // Create directory with full permissions
            }

            if (!in_array($imageFileType, $allowed_types)) {
                $message = "<div class='alert alert-danger'>Invalid file type! Only JPG, JPEG, PNG, and GIF are allowed.</div>";
            } elseif ($_FILES["update_image"]["error"] !== 0) {
                $message = "<div class='alert alert-danger'>Error uploading image.</div>";
            } else {
                // Unique file name
                $image = time() . "_" . basename($_FILES["update_image"]["name"]);
                $target_file = $target_dir . $image;

                if (move_uploaded_file($_FILES["update_image"]["tmp_name"], $target_file)) {
                    // If the image upload is successful, use the new image
                    $image = $image; // Set the new image
                } else {
                    $message = "<div class='alert alert-danger'>Error saving image.</div>";
                    $image = $existing_image; // Reset to existing image if upload fails
                }
            }
        } else {
            // If no new image is uploaded, keep the existing image
            $image = $existing_image;
        }

        // Update product in the database
        if ($update_id && !empty($name) && $cp_per_unit > 0 && $sp_per_unit > 0 && !empty($package_size)) {
            $stmt = $conn->prepare("UPDATE products SET name=?, description=?, package_size=?, cp_per_unit=?, sp_per_unit=?, image=? WHERE id=?");
            $stmt->bind_param("sssdssi", $name, $description, $package_size, $cp_per_unit, $sp_per_unit, $image, $update_id);
            $message = $stmt->execute() ? "<div class='alert alert-success'>Product updated successfully!</div>"
                : "<div class='alert alert-danger'>Error updating product!</div>";
        } else {
            $message = "<div class='alert alert-danger'>Invalid input! Ensure name is filled, package size is specified, and prices are greater than zero.</div>";
        }
    }

    // Restock Product
    if (isset($_POST['restock_product'])) {
        $restock_id = intval($_POST['restock_id']); // Ensure it's an integer
        $quantity = floatval($_POST['restock_quantity']);

        if ($restock_id && $quantity > 0) {
            $stmt = $conn->prepare("UPDATE products SET stock = stock + ? WHERE id=?");
            $stmt->bind_param("di", $quantity, $restock_id);
            $message = $stmt->execute() ? "<div class='alert alert-success'>Stock updated successfully!</div>"
                : "<div class='alert alert-danger'>Error restocking product!</div>";
        } else {
            $message = "<div class='alert alert-danger'>Invalid restock quantity!</div>";
        }
    }

    // Delete Product
    if (isset($_POST['delete_product'])) {
        $delete_id = intval($_POST['delete_id']); // Ensure it's an integer
        if ($delete_id) {
            // First, fetch the image path from the database
            $stmt = $conn->prepare("SELECT image FROM products WHERE id=?");
            $stmt->bind_param("i", $delete_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $product = $result->fetch_assoc();

            // Check if the product exists and get the image path
            if ($product) {
                $imagePath = "../uploads/products/" . $product['image'];

                // Delete the product from the database
                $stmt = $conn->prepare("DELETE FROM products WHERE id=?");
                $stmt->bind_param("i", $delete_id);
                if ($stmt->execute()) {
                    // If the product is deleted, remove the image file
                    $message = "<div class='alert alert-success'>Product deleted successfully!</div>";
                } else {
                    $message = "<div class='alert alert-danger'>Error deleting product!</div>";
                }
            } else {
                $message = "<div class='alert alert-danger'>Product not found!</div>";
            }
        } else {
            $message = "<div class='alert alert-danger'>Invalid product selection!</div>";
        }
    }
}

// Fetch products with category names
$result = $conn->query("
    SELECT p.id, p.name, p.description, p.package_size, p.cp_per_unit, p.sp_per_unit, p.stock, p.image, c.name AS category_name
    FROM products p
    JOIN categories c ON p.category_id = c.id
");
?>
<style>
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

/* Tables */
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
.table td:first-child { border-radius: 10px 0 0 10px; }
.table td:last-child { border-radius: 0 10px 10px 0; }

/* Badges */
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

/* Search Box */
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

/* Modal Headers */
.modal-header.bg-danger { background: #e74c3c; color: #fff; }
.modal-header.bg-warning { background: #f39c12; color: #fff; }
</style>

<div class="content-wrapper">
    <div class="container mt-0">
        <?php echo $message; ?>

        <!-- Search Bar -->
        <div class="mb-3 position-relative">
            <input type="text" class="form-control" id="searchInput" placeholder="Search products..."
                autocomplete="off">

            <!-- Dropdown Menu -->
            <div class="dropdown-menu w-100" id="dropdownMenu">
                <button type="button" class="dropdown-item product-option" data-id="all">All</button>
                <?php
                $products = $conn->query("SELECT id, name FROM products");
                while ($product = $products->fetch_assoc()) {
                    echo "<button type='button' class='dropdown-item product-option' data-id='{$product['id']}'>{$product['name']}</button>";
                }
                ?>
            </div>
        </div>



        <table id="productTable" class="table table-bordered table-hover">

            <thead class="table-success">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Package Size</th> <!-- Updated to include package size -->
                    <th>Cost Price</th>
                    <th>Selling Price</th>
                    <th>Stock</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="productTable">
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?= $row['id']; ?></td>
                        <td><?= $row['name']; ?></td>
                        <td><?= $row['category_name']; ?></td>
                        <td><?= $row['description']; ?></td>
                        <td><?= $row['package_size']; ?></td> <!-- Display package size -->
                        <td><?= number_format($row['cp_per_unit'], 2); ?></td>
                        <td><?= number_format($row['sp_per_unit'], 2); ?></td>
                        <td>
                            <?= ($row['stock'] == 0) ? '<span class="text-danger fw-bold">Out of Stock</span>' : number_format($row['stock'], 2); ?>
                        </td>
                        <td>
                            <img src="../uploads/products/<?= $row['image']; ?>" alt="<?= $row['name']; ?>"
                                style="width: 100px; height: 100px; object-fit: contain;">
                        </td>
                        <td>
                            <!-- <button class="btn btn-warning btn-sm py-0 px-1 small" data-bs-toggle="modal"
                                data-bs-target="#updateModal"
                                onclick="setUpdateData(<?= $row['id']; ?>, '<?= $row['name']; ?>', '<?= $row['description']; ?>', '<?= $row['package_size']; ?>', <?= $row['cp_per_unit']; ?>, <?= $row['sp_per_unit']; ?>, '<?= $row['image']; ?>')">
                                Update
                            </button> -->

                            <button class="btn btn-info btn-sm py-0 px-1 small" data-bs-toggle="modal"
                                data-bs-target="#restockModal"
                                onclick="setRestockData(<?= $row['id']; ?>, '<?= $row['name']; ?>')">
                                Restock
                            </button>

                            <button class="btn btn-danger btn-sm py-0 px-1 small" data-bs-toggle="modal"
                                data-bs-target="#confirmationModal" onclick="setDeleteData(<?= $row['id']; ?>)">
                                Delete
                            </button>

                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- Update Modal -->
    <div class="modal fade" id="updateModal" tabindex="-1">
        <div class="modal-dialog">
            <form method="POST" enctype="multipart/form-data" onsubmit="return validateUpdateForm();">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Update Product</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="update_id" id="update_id">
                        <label>Name:</label>
                        <input type="text" class="form-control" name="update_name" id="update_name" required>
                        <label>Description:</label>
                        <textarea class="form-control" name="update_description" id="update_description"></textarea>
                        <label>Package Size:</label> <!-- New package size field in modal -->
                        <input type="text" class="form-control" name="update_package_size" id="update_package_size"
                            required>
                        <label>Cost Price:</label>
                        <input type="number" step="0.01" class="form-control" name="update_cp_per_unit"
                            id="update_cp_per_unit" required>
                        <label>Selling Price:</label>
                        <input type="number" step="0.01" class="form-control" name="update_sp_per_unit"
                            id="update_sp_per_unit" required>
                        <label>Upload New Image (optional):</label>
                        <input type="file" class="form-control" name="update_image" id="update_image" accept="image/*">
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="update_product" class="btn btn-success">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Restock Modal -->
    <div class="modal fade" id="restockModal" tabindex="-1">
        <div class="modal-dialog">
            <form method="POST" onsubmit="return validateRestockForm();">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Restock Product</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="restock_id" id="restock_id">
                        <label>Product Name:</label>
                        <span id="restock_product_name" class="fw-bold"></span>
                        <label>Quantity to Add:</label>
                        <input type="number" step="0.01" class="form-control" name="restock_quantity"
                            id="restock_quantity" required>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="restock_product" class="btn btn-info">Restock</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="confirmationModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Deletion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this product?
                </div>
                <div class="modal-footer">
                    <form method="POST">
                        <input type="hidden" name="delete_id" id="delete_id">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                        <button type="submit" name="delete_product" class="btn btn-danger">Yes, Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        let searchInput = document.getElementById("searchInput");
        let dropdownMenu = document.getElementById("dropdownMenu");

        // Create "No Results Found" message for dropdown
        let noResultsDropdown = document.createElement("div");
        noResultsDropdown.className = "dropdown-item text-center text-muted";
        noResultsDropdown.style.display = "none";
        noResultsDropdown.innerText = "No products found";
        dropdownMenu.appendChild(noResultsDropdown);

        // Show dropdown when input is clicked
        searchInput.addEventListener("focus", function () {
            dropdownMenu.classList.add("show");
        });

        // Hide dropdown when clicking outside
        document.addEventListener("click", function (event) {
            if (!searchInput.contains(event.target) && !dropdownMenu.contains(event.target)) {
                dropdownMenu.classList.remove("show");
            }
        });

        // Filter products as user types in the search input
        searchInput.addEventListener("keyup", function () {
            let filter = searchInput.value.toLowerCase();
            let productOptions = document.querySelectorAll(".product-option");
            let hasResults = false;

            productOptions.forEach(option => {
                let text = option.textContent.toLowerCase();
                if (text.includes(filter)) {
                    option.style.display = "block";
                    hasResults = true;
                } else {
                    option.style.display = "none";
                }
            });

            noResultsDropdown.style.display = hasResults ? "none" : "block"; // Show/hide "No products found"
            dropdownMenu.classList.toggle("show", hasResults || filter.length > 0);
        });

        // Handle product selection from dropdown
        document.addEventListener("click", function (event) {
            if (event.target.classList.contains("product-option")) {
                // Set the search input to the selected product name
                searchInput.value = event.target.textContent;
                dropdownMenu.classList.remove("show");

                // Filter the table based on the selected product
                filterTable(searchInput.value);
            }
        });

        // Product Table Search Filter
        document.getElementById("search").addEventListener("keyup", function () {
            let filter = this.value.toLowerCase();
            let rows = document.querySelectorAll("#productTable tbody tr");
            let hasVisibleRow = false;

            rows.forEach(row => {
                if (row.innerText.toLowerCase().includes(filter)) {
                    row.style.display = "";
                    hasVisibleRow = true;
                } else {
                    row.style.display = "none";
                }
            });

            document.getElementById("noResultsRow").style.display = hasVisibleRow ? "none" : "table-row";
        });

        // Ensure "No Results Found" row exists in the product table
        let tableBody = document.querySelector("#productTable tbody");
        if (!document.getElementById("noResultsRow")) {
            let noResultsRow = document.createElement("tr");
            noResultsRow.id = "noResultsRow";
            noResultsRow.innerHTML = `<td colspan="100%" class="text-center text-muted">No matching products found.</td>`;
            noResultsRow.style.display = "none";
            tableBody.appendChild(noResultsRow);
        }

        // Filter table rows based on the product name
        function filterTable(productName) {
            let rows = document.querySelectorAll("#productTable tbody tr");
            let hasVisibleRow = false;

            rows.forEach(row => {
                let productNameCell = row.cells[1].innerText.toLowerCase(); // Assuming product name is in the second column
                if (productNameCell.includes(productName.toLowerCase())) {
                    row.style.display = "";
                    hasVisibleRow = true;
                } else {
                    row.style.display = "none";
                }
            });

            document.getElementById("noResultsRow").style.display = hasVisibleRow ? "none" : "table-row";
        }

        // Show all products when the "All" button is clicked
        document.getElementById("dropdownMenu").addEventListener("click", function (event) {
            if (event.target && event.target.classList.contains("product-option") && event.target.getAttribute("data-id") === "all") {
                searchInput.value = ''; // Clear the search input
                let productOptions = document.querySelectorAll(".product-option");
                productOptions.forEach(option => option.style.display = "block"); // Show all products
                dropdownMenu.classList.add("show"); // Ensure dropdown stays open
                document.getElementById("noResultsRow").style.display = "none"; // Hide "No Results" message
            }
        });
    });



    // Functions to Set Data for Update, Restock, and Delete
    function setUpdateData(id, name, desc, packageSize, cp, sp, unit, image) {
        document.getElementById('update_id').value = id;
        document.getElementById('update_name').value = name;
        document.getElementById('update_description').value = desc;
        document.getElementById('update_package_size').value = packageSize; // Set package size
        document.getElementById('update_cp_per_unit').value = cp;
        document.getElementById('update_sp_per_unit').value = sp;
        document.getElementById('update_unit').value = unit;
    }

    function setRestockData(id, name) {
        document.getElementById('restock_id').value = id;
        document.getElementById('restock_product_name').innerText = name;
    }

    function setDeleteData(id) {
        document.getElementById('delete_id').value = id;
    }

    // Validate Update Form
    function validateUpdateForm() {
        let name = document.getElementById("update_name").value.trim();
        let packageSize = document.getElementById("update_package_size").value.trim();
        let cp = document.getElementById("update_cp_per_unit").value.trim();
        let sp = document.getElementById("update_sp_per_unit").value.trim();

        if (name === "") {
            alert("Product Name cannot be empty.");
            return false;
        }
        if (packageSize === "") {
            alert("Package Size cannot be empty.");
            return false;
        }
        if (isNaN(cp) || parseFloat(cp) <= 0) {
            alert("Cost Price must be a positive number.");
            return false;
        }
        if (isNaN(sp) || parseFloat(sp) <= 0) {
            alert("Selling Price must be a positive number.");
            return false;
        }
        return true;
    }

    // Validate Restock Form
    function validateRestockForm() {
        let quantity = document.getElementById("restock_quantity").value.trim();
        if (quantity === "" || isNaN(quantity) || parseFloat(quantity) <= 0) {
            alert("Enter a valid restock quantity greater than 0.");
            return false;
        }
        return true;
    }

</script>
<!-- <script src="plugins/jquery/jquery.min.js"></script>
<script src="dist/js/adminlte.min.js"></script> -->
<?php include("includes/footer.php"); ?>