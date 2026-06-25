<?php
$pageTitle = "Offer Products (Unsold)"; // <-- Set Page Title First
include("includes/header.php");

include '../conn.php';
$page = basename($_SERVER['SCRIPT_NAME']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Offer Products - Admin</title>
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="dist/css/adminlte.min.css">
    <style>
        .offer-card {
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 15px;
            margin: 15px 0;
            display: flex;
            align-items: center;
            background-color: #fdfdfd;
        }
        .offer-card img {
            width: 100px;
            height: 100px;
            margin-right: 15px;
            object-fit: cover;
            border-radius: 5px;
        }
        .offer-card h4 {
            margin: 0 0 5px;
        }
        .already-offer-badge {
            background-color: #ffc107;
            color: #000;
            font-weight: bold;
            font-size: 12px;
            padding: 3px 8px;
            border-radius: 4px;
            margin-bottom: 5px;
            display: inline-block;
        }
    </style>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

    <div class="content-wrapper p-3">
       <!-- class="mb-4"><?= $pageTitle ?> -->


        <section class="content">
            <div class="container-fluid">
                <?php
               $sql = "SELECT p.id, p.name, p.image, p.description, p.sp_per_unit, p.is_offer_product
        FROM products p
        WHERE p.id NOT IN (
            SELECT DISTINCT oi.product_id
            FROM order_items oi
            JOIN orders o ON oi.order_id = o.id
            WHERE o.status NOT IN ('cancelled', 'rejected')  -- Exclude successful or pending orders
        )";



                $result = mysqli_query($conn, $sql);
                if (mysqli_num_rows($result) > 0) {
                    while ($product = mysqli_fetch_assoc($result)) {
                        echo '<div class="offer-card">';
                        echo '<img src="../uploads/products/' . htmlspecialchars($product['image']) . '" alt="' . htmlspecialchars($product['name']) . '">';
                        echo '<div>';
                        if ($product['is_offer_product'] == 1) {
                            echo '<span class="already-offer-badge">Already in Offer</span><br>';
                        }
                        echo '<h4>' . htmlspecialchars($product['name']) . '</h4>';
                        echo '<p>' . htmlspecialchars($product['description']) . '</p>';
                        echo '<p><strong>Current Price:</strong> ₹' . number_format($product['sp_per_unit'], 2) . '</p>';
                        echo '<form method="POST" action="set_offer.php" class="form-inline">';
                        echo '<input type="hidden" name="product_id" value="' . $product['id'] . '">';
                        echo '<input type="number" step="0.01" name="offer_price" placeholder="Offer Price ₹" required class="form-control mr-2" style="width:150px;">';
                        echo '<button type="submit" class="btn btn-sm btn-success">Set/Update Offer</button>';
                        echo '</form>';
                        echo '</div>';
                        echo '</div>';
                    }
                } else {
                    echo "<p>No unsold products found!</p>";
                }
                ?>
            </div>
        </section>
    </div>
</div>

<script src="plugins/jquery/jquery.min.js"></script>
<script src="dist/js/adminlte.min.js"></script>
</body>
</html>
