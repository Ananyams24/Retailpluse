<?php
include("includes/header.php");

include '../conn.php'; // Adjust path if conn.php is elsewhere

// Fetch top 3 best-selling products
$most_selling = [];

$sql = "SELECT 
            p.id,
            p.name,
            p.image,
            p.price,
            SUM(oi.quantity) AS total_sold,
            SUM(oi.quantity * p.price) AS total_revenue
        FROM products p 
        JOIN order_items oi ON p.id = oi.product_id 
        GROUP BY p.id, p.name, p.image, p.price
        ORDER BY total_sold DESC 
        LIMIT 3";

$result = mysqli_query($conn, $sql);
if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}

while ($row = mysqli_fetch_assoc($result)) {
    $most_selling[] = $row;
}
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1 class="text-center">Top 3 Best-Selling Products</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <?php if (count($most_selling) > 0): ?>
                    <?php foreach ($most_selling as $index => $product): ?>
                        <div class="col-md-4 mb-4 d-flex">
                            <div class="card w-100 shadow-sm">
                                <div class="position-relative">
                                    <span class="badge badge-primary position-absolute m-2" style="top:0; left:0;">#<?php echo $index + 1; ?></span>
                                    <img src="../uploads/products/<?php echo htmlspecialchars($product['image']); ?>" class="card-img-top" style="height:250px; object-fit:cover;" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                </div>
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                    <!-- <p class="card-text mb-1"><strong>Price:</strong> ₹<?php echo number_format($product['price'], 2); ?></p> -->
                                    <p class="card-text mb-1"><strong>Total Sold:</strong> <?php echo $product['total_sold']; ?> units</p>
                                    <!-- <p class="card-text"><strong>Total Revenue:</strong> ₹<?php echo number_format($product['total_revenue'], 2); ?></p> -->
                                </div>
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
</div>

<?php include("includes/footer.php"); ?>
