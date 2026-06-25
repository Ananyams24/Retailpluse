<?php
include("includes/header.php");
include("../conn.php");

// Fetch all categories initially
$result = $conn->query("SELECT * FROM categories");
?>

<div class="content-wrapper">
    <div class="container mt-5">
        <div class="card p-4 shadow border-0">
            <h2 class="text-center text-success mb-3">Manage Categories</h2>

            <!-- Search Box -->
            <input type="text" id="searchBox" class="form-control mb-3" placeholder="Search categories...">

            <table class="table table-bordered table-hover">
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
                <tbody id="categoryTable">
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['name']; ?></td>
                            <td><?php echo $row['description']; ?></td>
                            <td>
                                <?php if (!empty($row['image'])) { ?>
                                    <img src="../uploads/categories/<?php echo $row['image']; ?>" width="50"
                                        class="rounded border">
                                <?php } else {
                                    echo "No Image";
                                } ?>
                            </td>
                            <td><?php echo ucfirst($row['visible']); ?></td>
                            <td>
                                <button class="btn btn-warning btn-sm editBtn" data-bs-toggle="modal"
                                    data-bs-target="#editModal" data-id="<?php echo $row['id']; ?>"
                                    data-name="<?php echo $row['name']; ?>"
                                    data-description="<?php echo $row['description']; ?>"
                                    data-visible="<?php echo $row['visible']; ?>" data-image="<?php echo $row['image']; ?>">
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

<script>
    document.addEventListener("DOMContentLoaded", function () {
        let searchBox = document.getElementById("searchBox");

        // Live search
        searchBox.addEventListener("input", function () {
            let query = searchBox.value.trim();
            fetchCategories(query);
        });

        // Fetch all categories when clicking on search box
        searchBox.addEventListener("focus", function () {
            if (searchBox.value.trim() === "") {
                fetchCategories("");
            }
        });

        function fetchCategories(query) {
            let xhr = new XMLHttpRequest();
            xhr.open("POST", "fetch_categories.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

            xhr.onload = function () {
                if (xhr.status === 200) {
                    document.getElementById("categoryTable").innerHTML = xhr.responseText;
                } else {
                    console.error("Error fetching categories.");
                }
            };
            xhr.send("query=" + encodeURIComponent(query));
        }
    });
</script>

<?php include("includes/footer.php"); ?>