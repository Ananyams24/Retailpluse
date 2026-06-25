<?php
$pageTitle = "Add Blog"; 
include("includes/header.php");
include("../conn.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $status = $_POST['status'];
    $image = '';

    // Server-side required check
    if (empty($title) || empty($content)) {
        $message = "<div class='alert alert-danger'>All required fields must be filled!</div>";
    } else {
        if (!empty($_FILES['image']['name'])) {
            $target_dir = "../uploads/blogs/";
            if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

            $imageFileType = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
            $allowed_types = ["jpg", "jpeg", "png", "gif"];

            if (!in_array($imageFileType, $allowed_types)) {
                $message = "<div class='alert alert-danger'>Only JPG, JPEG, PNG, GIF allowed.</div>";
            } elseif ($_FILES["image"]["error"] !== 0) {
                $message = "<div class='alert alert-danger'>Upload error.</div>";
            } else {
                $image = time() . "_" . basename($_FILES["image"]["name"]);
                $target_file = $target_dir . $image;

                if (!move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                    $message = "<div class='alert alert-danger'>Error moving image.</div>";
                }
            }
        }

        if (empty($message)) {
            $stmt = $conn->prepare("INSERT INTO blogs (title, content, image, status) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $title, $content, $image, $status);

            if ($stmt->execute()) {
                $message = "<div class='alert alert-success'>✅ Blog added successfully!</div>";
            } else {
                $message = "<div class='alert alert-danger'>Error: " . $stmt->error . "</div>";
            }
            $stmt->close();
        }
    }
}
?>

<div class="content-wrapper">
    <div class="container mt-4">
        <div class="card floating shadow border-0">
            <div class="card-header bg-gradient-success text-white">
                <h3 class="card-title mb-0">
                    <i class="fas fa-blog me-2"></i> Add a New Blog
                </h3>
            </div>

            <div class="card-body">
                <?= $message ?>

                <!-- Blog Form -->
                <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control border-success" required>
                        <div class="invalid-feedback">Please enter a blog title.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Content <span class="text-danger">*</span></label>
                        <textarea name="content" class="form-control border-success" rows="6" required></textarea>
                        <div class="invalid-feedback">Please enter blog content.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Upload Image</label>
                        <input type="file" name="image" class="form-control border-success" accept="image/*" required onchange="previewImage(event)">
                        <img id="imagePreview" src="#" class="mt-2 d-none rounded border border-success p-1 shadow-sm" width="120">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Status</label>
                        <select name="status" class="form-select border-success" required>
                            <option value="">-- Select Status --</option>
                            <option value="published">Published</option>
                            <option value="draft">Draft</option>
                        </select>
                        <div class="invalid-feedback">Please select a status.</div>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-success w-50 fw-bold">
                            <i class="fas fa-save me-1"></i> Add Blog
                        </button>
                    </div>
                </form>
                <!-- End Blog Form -->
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

    // Bootstrap validation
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
