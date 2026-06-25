<?php
$pageTitle = "Add Product"; 
include("includes/header.php");
include("../conn.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_product'])) {
    $category_id = intval($_POST['category_id']);
    $name = trim($_POST['product_name']);
    $description = trim($_POST['product_description']);
    $package_size = trim($_POST['product_package_size']);
    $cp_per_unit = floatval($_POST['product_cp']);
    $sp_per_unit = floatval($_POST['product_sp']);
    $stock = intval($_POST['product_stock']);
    $image = ""; 

    // Check for duplicate product (name + package_size)
    $stmt = $conn->prepare("SELECT COUNT(*) FROM products WHERE name = ? AND package_size = ?");
    $stmt->bind_param("ss", $name, $package_size);
    $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $stmt->close();

    if ($count > 0) {
        $message = "<div class='alert alert-danger'>Product with the name '$name' and package size '$package_size' already exists!</div>";
    } else {
        $target_dir = "../uploads/products/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        // ⭐ Handle Main Image
        if (!empty($_FILES['product_image']['name'])) {
            $imageFileType = strtolower(pathinfo($_FILES["product_image"]["name"], PATHINFO_EXTENSION));
            $allowed_types = ["jpg", "jpeg", "png", "gif"];

            if (!in_array($imageFileType, $allowed_types)) {
                $message = "<div class='alert alert-danger'>Invalid file type for main image.</div>";
            } elseif ($_FILES["product_image"]["error"] !== 0) {
                $message = "<div class='alert alert-danger'>Error uploading main image.</div>";
            } else {
                $image = time() . "_" . basename($_FILES["product_image"]["name"]);
                $target_file = $target_dir . $image;
                if (!move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file)) {
                    $message = "<div class='alert alert-danger'>Error saving main image.</div>";
                    $image = "";
                }
            }
        }

        // ⭐ Insert product into DB
        if (empty($message) && $category_id > 0 && !empty($name) && !empty($package_size) && $cp_per_unit > 0 && $sp_per_unit > 0 && $stock >= 0) {
            $stmt = $conn->prepare("INSERT INTO products (category_id, name, description, package_size, cp_per_unit, sp_per_unit, stock, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("isssdsss", $category_id, $name, $description, $package_size, $cp_per_unit, $sp_per_unit, $stock, $image);

            if ($stmt->execute()) {
                $product_id = $stmt->insert_id; // ⭐ Get new product ID

                // ⭐ Handle Additional Images
                if (!empty($_FILES['additional_images']['name'][0])) {
                    foreach ($_FILES['additional_images']['tmp_name'] as $key => $tmp_name) {
                        if ($_FILES['additional_images']['error'][$key] === 0) {
                            $filename = time() . "_" . basename($_FILES['additional_images']['name'][$key]);
                            $target_file = $target_dir . $filename;

                            if (move_uploaded_file($tmp_name, $target_file)) {
                                $stmt_img = $conn->prepare("INSERT INTO product_images (product_id, image) VALUES (?, ?)");
                                $stmt_img->bind_param("is", $product_id, $filename);
                                $stmt_img->execute();
                                $stmt_img->close();
                            }
                        }
                    }
                }

                $message = "<div class='alert alert-success'>✅ Product added successfully with images!</div>";
            } else {
                $message = "<div class='alert alert-danger'>Error: " . $stmt->error . "</div>";
            }

            $stmt->close();
        } else {
            if (empty($message)) {
                $message = "<div class='alert alert-danger'>Invalid input! Ensure all fields are correctly filled.</div>";
            }
        }
    }
}
?>


<div class="content-wrapper">
    <div class="container mt-1">
        <?php echo $message; ?>

        <form method="POST" action="" enctype="multipart/form-data" onsubmit="return validateAddProductForm();"
            class="p-4 border rounded">
            <div class="mb-3">
                <label class="form-label">Category:</label>
                <select class="form-control" name="category_id" id="category_id" required>
                    <option value="">Select a Category</option>
                    <?php
                    // Fetch categories for dropdown
                    $categories = [];
                    $result = $conn->query("SELECT id, name FROM categories");
                    while ($row = $result->fetch_assoc()) {
                        $categories[] = $row;
                    }
                    foreach ($categories as $category): ?>
                        <option value="<?= $category['id'] ?>"><?= $category['name'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Name:</label>
                <input type="text" class="form-control" name="product_name" id="product_name"
                    placeholder="Enter product name" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Package Size:</label>
                <input type="text" class="form-control" name="product_package_size" id="product_package_size"
                    placeholder="e.g., 5kg, 1L, 500g" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description:</label>
                <textarea class="form-control" name="product_description" id="product_description"
                    placeholder="Enter product description"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Cost Price per Unit:</label>
                <input type="number" step="0.01" class="form-control" name="product_cp" id="product_cp"
                    placeholder="Enter cost price" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Selling Price per Unit:</label>
                <input type="number" step="0.01" class="form-control" name="product_sp" id="product_sp"
                    placeholder="Enter selling price" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Stock Quantity:</label>
                <input type="number" class="form-control" name="product_stock" id="product_stock"
                    placeholder="Enter stock quantity" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Upload Image:</label>
                <input type="file" class="form-control" name="product_image" id="product_image" accept="image/*"
                    onchange="previewImage(event)">
                <img id="imagePreview" src="#" class="mt-2 d-none rounded border border-success p-1" width="100">
            </div>

            <div class="mb-3">
    <label class="form-label">Additional Images:</label>
    <input type="file" class="form-control" name="additional_images[]" id="additional_images" accept="image/*" multiple>
    <div class="form-text">You can upload multiple images (JPG, JPEG, PNG, GIF).</div>
</div>

            <button type="submit" name="add_product" class="btn btn-success">Add Product</button>
        </form>
    </div>
</div>

<script>
    function previewImage(event) {
        let reader = new FileReader();
        reader.onload = function () {
            let output = document.getElementById('imagePreview');
            output.src = reader.result;
            output.classList.remove("d-none");
        };
        reader.readAsDataURL(event.target.files[0]);
    }

    function validateAddProductForm() {
        let category = document.getElementById("category_id").value.trim();
        let name = document.getElementById("product_name").value.trim();
        let packageSize = document.getElementById("product_package_size").value.trim();
        let cp = document.getElementById("product_cp").value.trim();
        let sp = document.getElementById("product_sp").value.trim();
        let stock = document.getElementById("product_stock").value.trim();

        if (category === "") {
            alert("Please select a category.");
            return false;
        }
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
        if (isNaN(stock) || parseInt(stock) < 0) {
            alert("Stock must be a non-negative number.");
            return false;
        }
        return true;
    }
</script>
<!-- <script src="plugins/jquery/jquery.min.js"></script>
<script src="dist/js/adminlte.min.js"></script> -->
<?php include("includes/footer.php"); ?>