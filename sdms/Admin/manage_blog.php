<?php
$pageTitle = "Manage Blogs"; // <--- Set Page Title here

include("includes/header.php");
include("../conn.php");

$message = "";

// Delete blog
if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['delete_id'])) {
    $id = intval($_POST['delete_id']);

    $stmt = $conn->prepare("SELECT image FROM blogs WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $blog = $result->fetch_assoc();

    if ($blog) {
        $imgPath = "../uploads/blogs/" . $blog['image'];
        $conn->query("DELETE FROM blogs WHERE id = $id");
        if (file_exists($imgPath)) unlink($imgPath);
        $message = "<div class='alert alert-success'>Blog deleted!</div>";
    }
}

$blogs = $conn->query("SELECT * FROM blogs ORDER BY created_at ASC");
?>

<style>
    /* 3D Interactive Styles */
    .content-wrapper {
        perspective: 1000px;
    }
    
    .table-container {
        transform-style: preserve-3d;
        transition: all 0.5s ease;
        /* ensure all rows keep styling beyond the fold */
        max-height: 70vh;
        overflow: auto;
        -webkit-overflow-scrolling: touch;
        padding-right: 6px; /* space for scrollbar so header gradient stays full-width */
    }
    
   /* 3D Gradient Table Styling */
   /* ===== TABLE STYLING ONLY ===== */
.table {
    border-collapse: separate;
    border-spacing: 0 12px;
    margin: 0;
    width: 100%;
    background: transparent;
}

/* Header gradient */
.table thead th {
    background: linear-gradient(to right, #4a23f7, #A26BFF);
    color: white;
    font-weight: 600;
    padding: 15px;
    text-transform: uppercase;
    font-size: 0.8rem;
    letter-spacing: 1px;
    border: none !important;
    position: sticky;
    top: 0;
    z-index: 10;
}

/* Table rows */
.table tbody tr {
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    border-radius: 10px;
    background: white;
    position: relative; /* for z-index on hover */
}

.table tbody tr:hover {
    transform: scale(1.02) translateY(-5px) rotateY(2deg);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    z-index: 2;
}

/* Table cells */
.table td {
    padding: 15px;
    vertical-align: middle;
    border-top: none;
    border-bottom: 1px solid rgba(0,0,0,0.05);
}

/* Rounded corners for first/last cells */
.table td:first-child {
    border-radius: 10px 0 0 10px;
}

.table td:last-child {
    border-radius: 0 10px 10px 0;
}

/* Light border style */
.table-bordered {
    border: none;
}

.table-bordered th, 
.table-bordered td {
    border: 1px solid rgba(0,0,0,0.05);
}

/* Image hover effect */
.table img {
    transition: all 0.3s ease;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.table img:hover {
    transform: scale(1.5);
    z-index: 10;
    box-shadow: 0 15px 30px rgba(0,0,0,0.2);
}

    
    .btn {
        transform-style: preserve-3d;
        transition: all 0.2s ease;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        border: none;
    }
    
    .btn:hover {
        transform: translateY(-2px) translateZ(5px);
        box-shadow: 0 6px 12px rgba(0,0,0,0.15);
    }
    
    .btn-warning {
        background: linear-gradient(to right, #ffc107, #ff9800);
    }
    
    .btn-danger {
        background: linear-gradient(to right, #dc3545, #c82333);
    }
    
    .alert {
        transform: translateZ(20px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        border: none;
    }
    
    /* Image styling */
    .table img {
        transition: all 0.3s ease;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .table img:hover {
        transform: scale(1.5) translateZ(10px);
        z-index: 10;
        box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    }
    
    /* Container animation */
    @keyframes float {
        0% { transform: translateY(0px) rotateX(5deg); }
        50% { transform: translateY(-10px) rotateX(5deg); }
        100% { transform: translateY(0px) rotateX(5deg); }
    }
    
    .table-container {
        animation: float 6s ease-in-out infinite;
    }
</style>

<div class="content-wrapper">
    <div class="container mt-5">
        <div class="table-container">
            <?= $message ?>
            <table class="table table-bordered table-striped">
                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Image</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $blogs->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['title']) ?></td>
                            <td>
                                <?php if ($row['image']): ?>
                                    <img src="../uploads/blogs/<?= $row['image'] ?>" width="50" class="border rounded">
                                <?php else: ?>
                                    <span class="text-muted">No Image</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge <?= $row['status'] == 'published' ? 'bg-success' : 'bg-secondary' ?>">
                                    <?= ucfirst($row['status']) ?>
                                </span>
                            </td>
                            <td><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
                            <td>
                                <a href="edit_blog.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                <form method="POST" style="display:inline-block;">
                                    <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete blog?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    // Add interactive mouse movement effects
    document.addEventListener('mousemove', function(e) {
        const container = document.querySelector('.table-container');
        const xAxis = (window.innerWidth / 2 - e.pageX) / 25;
        const yAxis = (window.innerHeight / 2 - e.pageY) / 25;
        container.style.transform = `rotateY(${xAxis}deg) rotateX(${yAxis}deg)`;
    });
    
    // Reset position when mouse leaves
    document.querySelector('.content-wrapper').addEventListener('mouseleave', function() {
        document.querySelector('.table-container').style.transform = 'rotateX(5deg)';
    });
</script>
<!-- <script src="plugins/jquery/jquery.min.js"></script>
<script src="dist/js/adminlte.min.js"></script> -->
<?php include("includes/footer.php"); ?>
