<?php
include 'includes/header.php';
include 'includes/nav.php';

if (!isset($_SESSION['shop_owner_id'])) {
    header("Location: login.php");
    exit();
}

// Define how many results you want per page
$results_per_page = 12; // You can change this to any number you want

// Get the current page number from the URL, if not set default to 1
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;

// Calculate the starting limit for the SQL query
$start_from = ($page - 1) * $results_per_page;

// Get the total number of products
$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM products");
$stmt->execute();
$totalResult = $stmt->get_result();
$totalRow = $totalResult->fetch_assoc();
$total_products = $totalRow['total'];

// Calculate total pages
$total_pages = ceil($total_products / $results_per_page);
?>

<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f8f9fa;
    }

    .bg-breadcrumb {
        background-color: #343a40;
        padding: 20px 0;
    }

    .breadcrumb {
        margin-bottom: 0;
    }

    .category-list {
        display: flex;
        overflow-x: auto;
        padding: 10px 0;
        scrollbar-width: thin;
        scroll-behavior: smooth;
        cursor: grab;
    }

    .category-list:active {
        cursor: grabbing;
    }

    .category-list::-webkit-scrollbar {
        height: 8px;
    }

    .category-list::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 10px;
    }

    .category-list::-webkit-scrollbar-thumb:hover {
        background: #555;
    }

    .category-item {
        background-color: #ffffff;
        border: 1px solid #dee2e6;
        border-radius: 20px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        margin: 10px;
        padding: 10px;
        text-align: center;
        width: 150px;
        flex-shrink: 0;
        transition: transform 0.3s;
    }

    .category-item img {
        max-width: 80%;
        height: auto;
        border-radius: 20px;
    }

    .category-title {
        font-size: 1em;
        margin-top: 5px;
        color: #333;
    }

    .category-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
    }

    /* Scroll Buttons */
    .scroll-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background-color: #ffffffcc;
        border: none;
        font-size: 24px;
        padding: 8px 12px;
        cursor: pointer;
        z-index: 2;
        border-radius: 50%;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.15);
        transition: background 0.3s;
    }

    .scroll-btn:hover {
        background-color: #f0f0f0;
    }

    .scroll-btn.left {
        left: 10px;
    }

    .scroll-btn.right {
        right: 10px;
    }


    .search-bar-container {
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 20px 0;
    }

    @media (max-width: 768px) {
        .category-item {
            width: 120px;
        }
    }

    @media (max-width: 480px) {
        .category-item {
            width: 100px;
        }
    }

    .product-card {
        width: 300px;
        background: #fff;
        padding: 15px;
        border-radius: 12px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .product-img {
        height: 250px;
        width: 250px;
        object-fit: cover;
        margin: auto;
        border-radius: 8px;
    }

    .quantity-selector {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .quantity-selector input {
        width: 50px;
        text-align: center;
        font-weight: bold;
    }

    .product-card h5,
    .product-card p {
        text-align: left;
    }

    .quantity-btn {
        width: 30px;
        height: 30px;
        padding: 0;
        border-radius: 6px;
    }

    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
    }

    .btn-primary:hover {
        background-color: #0056b3;
    }

    .pagination {
        margin: 20px 0;
        text-align: center;
    }

    .pagination a {
        margin: 0 5px;
        text-decoration: none;
        color: #007bff;
        padding: 8px 12px;
        border: 1px solid #007bff;
        border-radius: 5px;
        transition: background-color 0.3s, color 0.3s;
    }

    .pagination a:hover {
        background-color: #007bff;
        color: white;
    }

    .pagination strong {
        margin: 0 5px;
        font-weight: bold;
        padding: 8px 12px;
        border: 1px solid #007bff;
        border-radius: 5px;
        background-color: #007bff;
        color: white;
    }
</style>

<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px">
        <h4 class="text-white display-4 mb-4">Products</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active text-primary">Products</li>
        </ol>
    </div>
</div>

<?php
$stmt = $conn->prepare("SELECT * FROM categories WHERE visible = ?");
$visible = 'visible';
$stmt->bind_param("s", $visible);
$stmt->execute();
$categoryResult = $stmt->get_result();
?>

<section class="py-5">
    <div class="container-fluid position-relative">
        <div class="row">
            <div class="col-md-12">
                <div class="section-header text-center mb-3">
                    <h2 class="section-title">Categories</h2>
                </div>

                <!-- Scroll Buttons -->
                <button id="scrollLeft" class="scroll-btn left">&#10094;</button>
                <button id="scrollRight" class="scroll-btn right">&#10095;</button>

                <!-- Scrollable & Draggable Category List -->
                <div class="category-list" id="categoryList">
                    <?php
                    if ($categoryResult->num_rows > 0) {
                        while ($row = $categoryResult->fetch_assoc()) {
                            $imagePath = 'uploads/categories/' . htmlspecialchars($row['image']);
                            echo '<div class="category-item">';
                            echo '<img src="' . $imagePath . '" alt="Category Thumbnail">';
                            echo '<h3 class="category-title">' . htmlspecialchars($row['name']) . '</h3>';
                            echo '</div>';
                        }
                    } else {
                        echo '<div>No categories found.</div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>


<div class="container search-bar-container">
    <div class="col-sm-6 col-lg-5">
        <div class="search-bar row bg-light p-2 my-2 rounded-4">
            <div class="col-md-4 d-none d-md-block">
                <select class="form-select border-0 bg-transparent">
                    <option>All Categories</option>
                    <?php
                    $stmt = $conn->prepare("SELECT * FROM categories WHERE visible = ?");
                    $visible = 'visible';
                    $stmt->bind_param("s", $visible);
                    $stmt->execute();
                    $categoryResult = $stmt->get_result();
                    if ($categoryResult->num_rows > 0) {
                        while ($row = $categoryResult->fetch_assoc()) {
                            echo '<option>' . htmlspecialchars($row['name']) . '</option>';
                        }
                    }
                    ?>
                </select>
            </div>
            <div class="col-11 col-md-7">
                <form id="search-form" class="text-center" action="#" method="post">
                    <input type="text" class="form-control border-0 bg-transparent"
                        placeholder="Search for more than 20,000 products" />
                </form>
            </div>
            <div class="col-1">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                    <path fill="currentColor"
                        d="M21.71 20.29L18 16.61A9 9 0 1 0 16.61 18l3.68 3.68a1 1 0 0 0 1.42 0a1 1 0 0 0 0-1.39ZM11 18a7 7 0 1 1 7-7a7 7 0 0 1-7 7Z" />
                </svg>
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
    <div class="row g-4">
        <?php
        // Fetch products with pagination
        $stmt = $conn->prepare("SELECT * FROM products LIMIT ?, ?");
        $stmt->bind_param("ii", $start_from, $results_per_page);
        $stmt->execute();
        $productResult = $stmt->get_result();

        if ($productResult->num_rows > 0) {
            while ($product = $productResult->fetch_assoc()) {
                $imageFile = 'uploads/products/' . $product['image'];
                $productImagePath = (!empty($product['image']) && file_exists($imageFile))
                    ? htmlspecialchars($imageFile)
                    : 'uploads/products/default.png';

                echo '<div class="col-sm-6 col-md-4 col-lg-3">';
                echo '  <div class="card product-card border-0 shadow-sm rounded-4 p-3">';
                echo '    <img src="' . $productImagePath . '" alt="' . htmlspecialchars($product['name']) . '" class="product-img">';
                echo '    <h5 class="fw-bold mt-2">' . htmlspecialchars($product['name']) . '</h5>';
                echo '    <p class="text-success fw-bold fs-5 mt-1">₹' . number_format($product['sp_per_unit'], 2) . '</p>';
                echo '    <div class="d-flex justify-content-between align-items-center mt-3">';
                echo '      <div class="quantity-selector">';
                echo '        <button class="btn btn-outline-danger btn-sm quantity-btn" data-target="quantity_' . $product['id'] . '" data-type="minus">-</button>';
                echo '        <input type="text" id="quantity_' . $product['id'] . '" class="form-control form-control-sm text-center" value="1">';
                echo '        <button class="btn btn-outline-success btn-sm quantity-btn" data-target="quantity_' . $product['id'] . '" data-type="plus">+</button>';
                echo '      </div>';
                echo '      <button class="btn btn-primary btn-sm rounded-pill">Add to Cart</button>';
                echo '    </div>';
                echo '  </div>';
                echo '</div>';
            }
        } else {
            echo '<div class="col-12"><div class="alert alert-warning">No products found.</div></div>';
        }
        ?>
    </div>
</div>

<div class="pagination">
    <?php
    for ($i = 1; $i <= $total_pages; $i++) {
        if ($i == $page) {
            echo '<strong>' . $i . '</strong> '; // Current page
        } else {
            echo '<a href="products.php?page=' . $i . '">' . $i . '</a> '; // Other pages
        }
    }
    ?>
</div>

<script>
    document.querySelectorAll('.quantity-btn').forEach(function (button) {
        button.addEventListener('click', function () {
            const type = this.getAttribute('data-type');
            const target = document.getElementById(this.getAttribute('data-target'));
            let value = parseInt(target.value);

            if (type === 'plus') {
                target.value = value + 1;
            } else if (type === 'minus' && value > 1) {
                target.value = value - 1;
            }
        });
    });

    const categoryList = document.getElementById('categoryList');
    const scrollLeftBtn = document.getElementById('scrollLeft');
    const scrollRightBtn = document.getElementById('scrollRight');

    scrollLeftBtn.addEventListener('click', () => {
        categoryList.scrollBy({ left: -200, behavior: 'smooth' });
    });

    scrollRightBtn.addEventListener('click', () => {
        categoryList.scrollBy({ left: 200, behavior: 'smooth' });
    });

    // Drag Scroll with Mouse
    let isDown = false;
    let startX;
    let scrollLeft;

    categoryList.addEventListener('mousedown', (e) => {
        isDown = true;
        categoryList.classList.add('dragging');
        startX = e.pageX - categoryList.offsetLeft;
        scrollLeft = categoryList.scrollLeft;
    });

    categoryList.addEventListener('mouseleave', () => {
        isDown = false;
        categoryList.classList.remove('dragging');
    });

    categoryList.addEventListener('mouseup', () => {
        isDown = false;
        categoryList.classList.remove('dragging');
    });

    categoryList.addEventListener('mousemove', (e) => {
        if (!isDown) return;
        e.preventDefault();
        const x = e.pageX - categoryList.offsetLeft;
        const walk = (x - startX) * 1.5; // scroll speed
        categoryList.scrollLeft = scrollLeft - walk;
    });
</script>



<?php include 'includes/footer.php'; ?>