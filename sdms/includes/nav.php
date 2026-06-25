<?php

include 'conn.php';

$cart_count = 0;
if (isset($_SESSION['shop_owner_id'])) {
    $shop_owner_id = $_SESSION['shop_owner_id'];
    $stmt = $conn->prepare("SELECT COUNT(*) AS total_items FROM cart WHERE shop_owner_id = ?");
    $stmt->bind_param("i", $shop_owner_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $cart_count = $row['total_items'] ?? 0;
    $stmt->close();
}
?>

<div class="container-fluid position-relative p-0"> 
    <nav class="navbar navbar-expand-lg navbar-light px-4 px-lg-5 py-3 py-lg-0">
        <a href="index.php" class="navbar-brand p-0">
           
            <img src="img\photos\lg.png" alt="Kateeleshwari Agencies Logo" style="height: 120px; max-height: 180px;">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="fa fa-bars"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto py-0">
                <a href="index.php" class="nav-item nav-link active">Home</a>
                <a href="about.php" class="nav-item nav-link">About</a>
                <a href="service.php" class="nav-item nav-link">Services</a>

                <?php if (isset($_SESSION['shop_owner_id'])): ?>
                    <a href="products.php" class="nav-item nav-link">Products</a>
                    <a href="my_orders.php" class="nav-item nav-link">Orders</a>

                    <!-- Cart Icon with Badge -->
                    <a href="cart.php" class="nav-item nav-link position-relative" style="margin-right: 17px; ">
                        <i class="fa fa-shopping-cart" style="font-size: 1.2rem;"></i>
                        <span id="cart-badge" style="
    position: absolute;
    bottom: 40%;
    left: 5px;
    transform: translate(50%, -50%);
    background-color: red;
    color: white;
    font-size: 0.85rem;
    padding: 1px 6px;
    border-radius: 50%;
    display: <?php echo ($cart_count > 0 ? 'inline-block' : 'none'); ?>;
">
                            <?= $cart_count ?>
                        </span>

                    </a>

                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <?= htmlspecialchars($_SESSION['shop_owner_name']); ?>
                            <i class="fa fa-caret-down"></i>
                        </a>
                        <div class="dropdown-menu m-0">
                            <a href="profile.php" class="dropdown-item">Profile</a>
                            <a href="logout.php" class="dropdown-item">Logout</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            Login <i class="fa fa-caret-down"></i>
                        </a>
                        <div class="dropdown-menu m-0">
                            <a href="login.php" class="dropdown-item">Shop Owner</a>
                            <a href="Admin/adminlogin.php" class="dropdown-item">Admin</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </nav>
</div>