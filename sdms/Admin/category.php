<?php
$pageTitle = "Add a New Category"; // <--- Set Page Title here

include("includes/header.php");
include("../conn.php");

$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $visible = $_POST['visible'];
    $image = '';

    if (!empty($_FILES['image']['name'])) {
        $target_dir = "../uploads/categories/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $imageFileType = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
        $allowed_types = ["jpg", "jpeg", "png", "gif"];

        if (!in_array($imageFileType, $allowed_types)) {
            $message = "<div class='alert alert-danger'>Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed.</div>";
        } elseif ($_FILES["image"]["error"] !== 0) {
            $message = "<div class='alert alert-danger'>Error uploading image.</div>";
        } else {
            $image = time() . "_" . basename($_FILES["image"]["name"]);
            $target_file = $target_dir . $image;
            if (!move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $message = "<div class='alert alert-danger'>Error moving uploaded image.</div>";
            }
        }
    }

    if (empty($message)) {
        $check = $conn->prepare("SELECT id FROM categories WHERE name = ?");
        $check->bind_param("s", $name);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "<div class='alert alert-danger'>Category name already exists. Please choose a different name.</div>";
        } else {
            $stmt = $conn->prepare("INSERT INTO categories (name, description, image, visible) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $description, $image, $visible);

            if ($stmt->execute()) {
                $message = "<div class='alert alert-success'>Category added successfully!</div>";
            } else {
                $message = "<div class='alert alert-danger'>Error: " . $stmt->error . "</div>";
            }
            $stmt->close();
        }
        $check->close();
    }
}
?>

<div class="content-wrapper">
    <div class="container mt-4">
        <div class="card floating shadow border-0">
            <div class="card-header bg-gradient-success text-white">
                <h3 class="card-title mb-0">
                    <i class="fas fa-plus-circle me-2"></i> Add a New Category
                </h3>
            </div>

            <div class="card-body">
                <?php echo $message; ?>

                <!-- Form starts here -->
                <form method="POST" action="" enctype="multipart/form-data" class="needs-validation" novalidate>
                    <div class="mb-3">
                        <label for="name" class="form-label fw-bold">Category Name</label>
                        <input type="text" class="form-control border-success" id="name" name="name" required>
                        <div class="invalid-feedback">Please enter a category name.</div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-bold">Description</label>
                        <textarea class="form-control border-success" id="description" name="description"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label fw-bold">Upload Image</label>
                        <input type="file" class="form-control border-success" id="image" name="image" accept="image/*"
                               onchange="previewImage(event)" required>
                        <div class="invalid-feedback">Please upload an image.</div>
                        <img id="imagePreview" src="#" class="mt-2 d-none rounded border border-success p-1 shadow-sm" width="120">
                    </div>

                    <div class="mb-3">
                        <label for="visible" class="form-label fw-bold">Visibility</label>
                        <select class="form-select border-success" id="visible" name="visible" required>
                            <option value="">-- Select Visibility --</option>
                            <option value="visible">Visible</option>
                            <option value="hidden">Hidden</option>
                        </select>
                        <div class="invalid-feedback">Please select visibility status.</div>
                    </div>

                    <!-- Submit button INSIDE form -->
                    <div class="text-center">
                        <button type="submit" class="btn btn-success w-50 fw-bold">
                            <i class="fas fa-save me-1"></i> Add Category
                        </button>
                    </div>
                </form>
                <!-- Form ends here -->
            </div>
        </div>
    </div>
</div>

<script>
    // Image Preview
    function previewImage(event) {
        let reader = new FileReader();
        reader.onload = function () {
            let output = document.getElementById('imagePreview');
            output.src = reader.result;
            output.classList.remove("d-none");
        };
        reader.readAsDataURL(event.target.files[0]);
    }

    // Bootstrap form validation
    (() => {
        'use strict'
        const forms = document.querySelectorAll('.needs-validation')
        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }
                form.classList.add('was-validated')
            }, false)
        })
    })()
</script>
<!-- <script src="plugins/jquery/jquery.min.js"></script>
<script src="dist/js/adminlte.min.js"></script> -->
<?php include("includes/footer.php"); ?>
