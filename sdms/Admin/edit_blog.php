<?php
include("includes/header.php");
include("../conn.php");

$message = "";
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    echo "<div class='alert alert-danger'>Invalid blog ID.</div>";
    exit;
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $status = $_POST['status'];

    // --- Validation ---
    $errors = [];
    if (empty($title)) {
        $errors[] = "Title is required.";
    }
    if (empty($content)) {
        $errors[] = "Content is required.";
    }
    if (empty($status) || !in_array($status, ['draft', 'published'])) {
        $errors[] = "Please select a valid status.";
    }

    if (count($errors) === 0) {
        // File upload handling
        if (!empty($_FILES['image']['name'])) {
            $imageName = time() . '_' . basename($_FILES['image']['name']);
            $uploadPath = "../uploads/blogs/" . $imageName;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                // Update with image
                $stmt = $conn->prepare("UPDATE blogs SET title=?, content=?, image=?, status=? WHERE id=?");
                $stmt->bind_param("ssssi", $title, $content, $imageName, $status, $id);
            } else {
                $errors[] = "Image upload failed.";
            }
        } else {
            // Update without image
            $stmt = $conn->prepare("UPDATE blogs SET title=?, content=?, status=? WHERE id=?");
            $stmt->bind_param("sssi", $title, $content, $status, $id);
        }

        // If no errors and query exists
        if (count($errors) === 0 && isset($stmt) && $stmt->execute()) {
            $message = "<div class='alert alert-success'>Blog updated successfully.</div>";
        } else {
            $message = "<div class='alert alert-danger'>Update failed.</div>";
        }
    } else {
        // Show validation errors
        $message = "<div class='alert alert-danger'><ul>";
        foreach ($errors as $err) {
            $message .= "<li>" . htmlspecialchars($err) . "</li>";
        }
        $message .= "</ul></div>";
    }
}

// Fetch existing blog
$result = $conn->prepare("SELECT * FROM blogs WHERE id=?");
$result->bind_param("i", $id);
$result->execute();
$blog = $result->get_result()->fetch_assoc();

if (!$blog) {
    echo "<div class='alert alert-danger'>Blog not found.</div>";
    exit;
}
?>

<div class="content-wrapper">
    <div class="container mt-5">
    <h2>Edit Blog</h2>
    <?= $message ?>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" 
                   value="<?= htmlspecialchars($blog['title']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Content</label>
            <textarea name="content" class="form-control" rows="6" required><?= htmlspecialchars($blog['content']) ?></textarea>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-select" required>
                <option value="draft" <?= $blog['status'] == 'draft' ? 'selected' : '' ?>>Draft</option>
                <option value="published" <?= $blog['status'] == 'published' ? 'selected' : '' ?>>Published</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Image (optional)</label><br>
            <?php if ($blog['image']): ?>
                <img src="../uploads/blogs/<?= htmlspecialchars($blog['image']) ?>" width="100" class="mb-2"><br>
            <?php endif; ?>
            <input type="file" name="image" class="form-control">
        </div>
        <button class="btn btn-success">Update Blog</button>
        <a href="manage_blog.php" class="btn btn-secondary">Cancel</a>
    </form>
    </div>
</div>
<script>
document.querySelector("form").addEventListener("submit", function(e) {
    let title = document.querySelector("input[name='title']").value.trim();
    let content = document.querySelector("textarea[name='content']").value.trim();
    let errors = [];

    if (title === "") {
        errors.push("Title is required.");
    }
    if (content === "") {
        errors.push("Content is required.");
    }

    if (errors.length > 0) {
        e.preventDefault(); // stop form submit
        let alertBox = document.createElement("div");
        alertBox.className = "alert alert-danger";
        alertBox.innerHTML = "<ul>" + errors.map(err => "<li>" + err + "</li>").join("") + "</ul>";
        
        // remove old alerts
        let oldAlert = document.querySelector(".alert-danger");
        if (oldAlert) oldAlert.remove();

        // insert new one above form
        document.querySelector("form").insertAdjacentElement("beforebegin", alertBox);
    }
});
</script>
<!-- <script src="plugins/jquery/jquery.min.js"></script>
<script src="dist/js/adminlte.min.js"></script> -->
<?php include("includes/footer.php"); ?>
