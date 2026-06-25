<?php
include 'includes/header.php';
include 'includes/nav.php';

if (!isset($_SESSION['shop_owner_id'])) {
    header("Location: login.php");
    exit();
}
?>

<style>

    /* Force navbar text to black */
.navbar .nav-link,
.navbar .navbar-brand {
    color: #000 !important;
}

.navbar .nav-link:hover,
.navbar .nav-link:focus {
    color: #333 !important; /* darker shade on hover */
}

    /* Add your existing styles here (same as before)... */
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
        border: 2px solid rgba(0, 0, 0, 0.15);
        border-radius: 10px;
        margin-top: 20px;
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


.most-selling-box {
        background: linear-gradient(90deg, #ff0000, #ff7300, #fffb00, #48ff00, #00ffd5, #002bff, #7a00ff, #ff00c8, #ff0000);
        background-size: 400% 400%;
        animation: gradient 5s ease infinite;
        color: white;
        padding: 10px 15px;
        border-radius: 8px;
        font-weight: bold;
        display: flex;
        align-items: center;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        transition: transform 0.3s;
        height: 45px;
        min-width: 120px;
        text-align: center;
        justify-content: center;
    }

    .most-selling-box:hover {
        transform: scale(1.05);
        box-shadow: 0 6px 20px rgba(0,0,0,0.3);
    }

    @keyframes gradient {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    /* Adjust container layout */
    .search-bar-container {
        margin-left: auto; /* Push search bar to the right */
    }
    .floating-offer-cloud {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background: #f9a825;
    color: white;
    font-weight: bold;
    padding: 18px 28px;
    border-radius: 50px;
    font-size: 18px;
    cursor: pointer;
    z-index: 9999;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    transition: background 0.3s ease, transform 0.3s ease;
    animation: floatCloud 3s ease-in-out infinite;
}

.floating-offer-cloud:hover {
    background-color: #ff8f00;
    transform: scale(1.05);
}

.floating-offer-cloud::before,
.floating-offer-cloud::after {
    content: "";
    position: absolute;
    background: #f9a825;
    border-radius: 50%;
    z-index: -1;
}

.floating-offer-cloud::before {
    width: 50px;
    height: 50px;
    top: -20px;
    left: 10px;
}

.floating-offer-cloud::after {
    width: 70px;
    height: 70px;
    top: -35px;
    right: 15px;
}

@keyframes floatCloud {
    0% { transform: translateY(0); }
    50% { transform: translateY(-5px); }
    100% { transform: translateY(0); }
}


</style>

<div class="container-fluid bg-breadcrumb"
     style="background: url('img/bannerfinal.jpg') no-repeat center 90% / 100%; height: 350px;">
    <div class="container text-center py-5" style="max-width: 900px">
        <br>
        <ol class="breadcrumb d-flex justify-content-center mb-0">
            <!-- <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active text-primary">Cart</li> -->
        </ol>
    </div>
</div>

<!-- Category Section -->
<section class="py-5">
    <div class="container-fluid position-relative">
        <div class="row">
            <div class="col-md-12">
                <button id="scrollLeft" class="scroll-btn left">&#10094;</button>
                <button id="scrollRight" class="scroll-btn right">&#10095;</button>
                <div class="category-list" id="categoryList">
                    <div class="category-item filter-category active" data-category="all">
                        <img src="uploads/banner.png" alt="All">
                        <h3 class="category-title">All</h3>
                    </div>
                    <?php
                    $stmt = $conn->prepare("SELECT * FROM categories WHERE visible = ?");
                    $visible = 'visible';
                    $stmt->bind_param("s", $visible);
                    $stmt->execute();
                    $categoryResult = $stmt->get_result();
                    while ($row = $categoryResult->fetch_assoc()) {
                        echo '<div class="category-item filter-category" data-category="' . $row['id'] . '">';
                        echo '<img src="uploads/categories/' . htmlspecialchars($row['image']) . '" alt="Category">';
                        echo '<h3 class="category-title">' . htmlspecialchars($row['name']) . '</h3>';
                        echo '</div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Search Bar -->
<div class="container">
    <div class="d-flex justify-content-between align-items-center mt-4">
        <!-- Left Side: Most Selling Products Box -->
        <div class="most-selling-box" 
             onclick="window.location.href='most_selling.php'"
             style="cursor: pointer;">
            <span class="d-none d-md-inline">🔥 </span>Top Sellers
        </div>
        <div class="floating-offer-cloud" id="offerCloud" onclick="goToOffer()">
  <span class="offer-text">☁️ Offer Zone</span>
</div>

        <!-- Right Side: Search Bar -->
        <div class="search-bar-container" style="max-width: 300px; width: 100%;">
            <div class="search-bar row bg-light p-2 rounded-4 m-0 w-100">
                <div class="col-10 p-0">
                    <input type="text" id="searchInput" class="form-control border-0 bg-transparent"
                        placeholder="Search products" />
                </div>
                <div class="col-2 d-flex align-items-center justify-content-center p-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24">
                        <path fill="currentColor"
                            d="M21.71 20.29L18 16.61A9 9 0 1 0 16.61 18l3.68 3.68a1 1 0 0 0 1.42 0a1 1 0 0 0 0-1.39ZM11 18a7 7 0 1 1 7-7a7 7 0 0 1-7 7Z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>
    <div id="search-status" class="text-muted small text-end mt-2"></div>
</div>
<!-- Product Container -->
<div class="container my-5">
    <div id="product-container" class="row g-4">
        <!-- Products will load here via AJAX -->
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    let selectedCategory = 'all';
    let searchTerm = '';

    function loadProducts() {
        $.ajax({
            url: "fetch_products.php",
            type: "POST",
            data: {
                category: selectedCategory,
                search: searchTerm
            },
            success: function (data) {
                $("#product-container").html(data);

                let status = '';
                if (searchTerm !== '') {
                    status += `Results for "<strong>${searchTerm}</strong>"`;
                }
                if (selectedCategory !== 'all') {
                    status += ` in selected category`;
                }
                $("#search-status").html(status);
            }
        });
    }

    // Category click
    $(document).on('click', '.filter-category', function () {
        $(".filter-category").removeClass('active');
        $(this).addClass('active');
        selectedCategory = $(this).data("category");
        loadProducts();
    });

    // Search input
    $("#searchInput").on("input", function () {
        searchTerm = $(this).val().trim();
        loadProducts();
    });

    // Initial load
    loadProducts();

document.addEventListener('DOMContentLoaded', function() {
        const box = document.querySelector('.most-selling-box');
        
        // Initial pulse animation
        setTimeout(() => {
            box.style.transform = 'scale(1.1)';
            setTimeout(() => {
                box.style.transform = 'scale(1)';
            }, 300);
        }, 1000);
        
        // Continuous subtle pulse every 3 seconds
        setInterval(() => {
            box.style.transform = 'scale(1.02)';
            setTimeout(() => {
                box.style.transform = 'scale(1)';
            }, 300);
        }, 3000);
    });

    // Scroll buttons
    document.getElementById("scrollLeft").onclick = () => {
        document.getElementById("categoryList").scrollBy({ left: -200, behavior: 'smooth' });
    };
    document.getElementById("scrollRight").onclick = () => {
        document.getElementById("categoryList").scrollBy({ left: 200, behavior: 'smooth' });
    };

</script>
<script>
function goToOffer() {
    const cloud = document.getElementById("offerCloud");
    const text = cloud.querySelector(".offer-text");

    // Store redirect state
    sessionStorage.setItem("offerRedirecting", "1");

    // Show redirecting message
    text.textContent = "Redirecting... ☁️";
    cloud.style.backgroundColor = "#28a745";

    // Redirect
    setTimeout(() => {
        window.location.href = "offer.php";
    }, 600);
}

// Reset after redirect
document.addEventListener("DOMContentLoaded", () => {
    if (sessionStorage.getItem("offerRedirecting")) {
        sessionStorage.removeItem("offerRedirecting");
        const cloud = document.getElementById("offerCloud");
        if (cloud) {
            cloud.querySelector(".offer-text").textContent = "☁️ Offer Zone";
            cloud.style.backgroundColor = "#f9a825";
        }
    }
});
</script>


<?php include 'includes/footer.php'; ?>