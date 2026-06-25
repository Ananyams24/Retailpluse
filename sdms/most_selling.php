<?php
include 'includes/header.php';
include 'includes/nav.php';

if (!isset($_SESSION['shop_owner_id'])) {
    header("Location: login.php");
    exit();
}

include "conn.php";

// Fetch top 3 best-selling products
$most_selling = [];

$sql = "SELECT p.id, p.name, p.image, p.description, p.sp_per_unit 
        FROM products p 
        JOIN order_items oi ON p.id = oi.product_id 
        GROUP BY p.id 
        ORDER BY SUM(oi.quantity) DESC 
        LIMIT 3";

$result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($result)) {
    $most_selling[] = $row;
}
?>
<head>
    <meta charset="UTF-8">
    <title>Your Website</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Lobster&family=Bebas+Neue&family=Montserrat:wght@400;600&family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <!-- Your custom CSS -->
    <link href="assets/css/style.css" rel="stylesheet">
</head>

<style>

    .product-rank {
    position: absolute;
    top: 12px;
    left: 12px;
    background: linear-gradient(135deg, #ff7e5f,rgb(212, 238, 65));
    color: white;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.4rem;
    font-weight: bold;
    box-shadow: 0 0 15px rgba(221, 255, 0, 0.5);
    animation: pulseBadge 1.5s infinite ease-in-out;
    z-index: 10;
}
@keyframes pulseBadge {
    0% {
        transform: scale(1);
        box-shadow: 0 0 10px rgba(255, 94, 0, 0.6);
    }
    50% {
        transform: scale(1.15);
        box-shadow: 0 0 25px rgba(255, 94, 0, 0.9);
    }
    100% {
        transform: scale(1);
        box-shadow: 0 0 10px rgba(255, 94, 0, 0.6);
    }
}

    .breadcrumb-wrapper {
        background-color:rgb(41, 12, 30);
        padding: 30px 0;
        color: #fff;
        text-align: center;
    }

    .breadcrumb-wrapper h2 {
        color: gold;
        margin-bottom: 10px;
    }

    .best-selling-page {
        padding: 50px 0;
        background-color: #f4f4f4;
    }

    .product-card {
        background-color: #fff;
        border-radius: 12px;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
        padding: 20px;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        transition: transform 0.3s ease;
    }

    .product-card:hover {
        transform: translateY(-5px);
    }

    .product-image-container {
        position: relative;
    }

    .product-rank {
        position: absolute;
        top: 10px;
        left: 10px;
        background-color: rgba(77, 146, 155, 0.77);
        color: white;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        font-weight: bold;
    }

    .product-card img {
        width: 100%;
        height: 230px;
        object-fit: cover;
        border-radius: 8px;
        margin-bottom: 15px;
    }

    .product-name {
        font-size: 1.3rem;
        font-weight: 600;
        margin-top: 10px;
    }

    .product-description {
        font-size: 0.95rem;
        color: #666;
        margin: 10px 0;
    }

    .product-price {
        font-size: 1.2rem;
        font-weight: bold;
        color: #28a745;
        margin-bottom: 10px;
    }

    .quantity-selector {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        margin-top: 10px;
    }

    .quantity-selector input {
        width: 60px;
        text-align: center;
        font-weight: bold;
        border: 1px solid #ccc;
        border-radius: 6px;
        height: 36px;
    }

    .quantity-btn {
        width: 35px;
        height: 35px;
        border-radius: 6px;
        background: #f8f9fa;
        border: 1px solid #ccc;
        font-weight: bold;
        transition: background 0.3s;
    }

    .quantity-btn:hover {
        background-color: #e2e6ea;
    }

</style>

<div class="container-fluid bg-breadcrumb"
     style="background: url('img/big.jpg') no-repeat center 10% / 100%; height: 357px;">
    <div class="container text-center py-5" style="max-width: 700px">
<h1 style="margin-top: -40px;margin-left: -50px;  font-family: 'Comic Sans MS', cursive; background-color: #dc3545; 
           color: #fff; padding: 12px 24px; border-radius: 8px; display: inline-block ;">
  Top Picks – Selling Out Fast!
</h1>





        <br>
        <ol class="breadcrumb d-flex justify-content-center mb-0">
            <!-- <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active text-primary">Cart</li> -->
        </ol>
    </div>
</div>

<section class="best-selling-page">
    <div class="container">
        <div class="row justify-content-center">
            <?php if (count($most_selling) > 0): ?>
                <?php foreach ($most_selling as $index => $product): ?>
                    <div class="col-md-4 mb-4 d-flex">
                        <div class="product-card w-100">
                            <div class="product-image-container">
                                <div class="product-rank"><?php echo $index + 1; ?></div>
                                <img src="uploads/products/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            </div>
                            <div>
                                <h4 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h4>
                                <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
                                <div class="product-price">₹<?php echo number_format($product['sp_per_unit'], 2); ?></div>
                            </div>
                            <form class="add-bestseller-cart-form mt-3" data-id="<?php echo $product['id']; ?>">
                                <div class="quantity-selector">
                                    <button type="button" class="quantity-btn" onclick="this.nextElementSibling.stepDown()">-</button>
                                    <input type="number" name="quantity" min="1" value="1" class="form-control quantity-input">
                                    <button type="button" class="quantity-btn" onclick="this.previousElementSibling.stepUp()">+</button>
                                </div>
                                <button type="submit" class="btn btn-success btn-block mt-3">Add to Cart</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <p>No best-selling products found.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.querySelectorAll('.add-bestseller-cart-form').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const productId = this.getAttribute('data-id');
            const quantity = this.querySelector('input[name="quantity"]').value;

            fetch('add_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: `product_id=${productId}&quantity=${quantity}`
            })
            .then(res => res.text())
            .then(data => {
                if (data.trim().startsWith('<!DOCTYPE')) {
                    Swal.fire("Session Expired", "Please login again.", "warning");
                    return;
                }

                Swal.fire({
                    icon: 'success',
                    title: 'Added to Cart',
                    text: data.trim(),
                    timer: 2000,
                    showConfirmButton: false
                });

                fetch('cart_count.php')
                    .then(r => r.text())
                    .then(count => {
                        const badge = document.getElementById('cart-badge');
                        if (badge) {
                            badge.textContent = count;
                            badge.style.display = (parseInt(count) > 0) ? 'inline-block' : 'none';
                        }
                    });
            })
            .catch(err => {
                Swal.fire("Error", "Could not add item to cart.", "error");
                console.error(err);
            });
        });
    });
</script>

<?php include 'includes/footer.php'; ?>
