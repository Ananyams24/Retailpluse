<?php
$page = basename($_SERVER['SCRIPT_NAME']);

function navItem($href, $icon, $text, $currentPage) {
    $active = ($currentPage === $href) ? 'active' : '';
    return <<<HTML
    <li class="nav-item">
        <a href="$href" class="nav-link $active">
            <i class="nav-icon $icon blink-icon"></i>
            <p>$text</p>
        </a>
    </li>
HTML;
}

function navTree($title, $icon, $mainLink, $subPages, $currentPage) {
    $open = in_array($currentPage, array_column($subPages, 'link')) ? 'menu-open' : '';
    $active = in_array($currentPage, array_column($subPages, 'link')) ? 'active' : '';

    $subItems = '';
    foreach ($subPages as $sub) {
        $subActive = ($currentPage === $sub['link']) ? 'active' : '';
        $subItems .= <<<HTML
        <li class="nav-item">
            <a href="{$sub['link']}" class="nav-link $subActive">
                <i class="far fa-circle nav-icon blink-icon"></i>
                <p>{$sub['label']}</p>
            </a>
        </li>
HTML;
    }

    return <<<HTML
    <li class="nav-item has-treeview $open">
        <a href="$mainLink" class="nav-link $active">
            <i class="nav-icon $icon blink-icon"></i>
            <p>
                $title
                <i class="right fas fa-angle-left"></i>
            </p>
        </a>
        <ul class="nav nav-treeview">
            $subItems
        </ul>
    </li>
HTML;
}
?>

<style>
.blink-icon {
    animation: blink 1.5s infinite;
    color: #ffc107;
}

@keyframes blink {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.4; }
}
</style>

<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="home.php" class="brand-link">
        <img src="dist/img/AdminLTELogo.png" alt="Admin Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">Admin</span>
    </a>

    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <?= navItem('home.php', 'fas fa-tachometer-alt', 'Dashboard', $page) ?>

                <?= navTree('Shops', 'fas fa-store', 'allowners.php', [
                    ['link' => 'allowners.php', 'label' => 'All Shops'],
                    ['link' => 'view_reviews.php', 'label' => 'Customer Reviews'],
                    ['link' => 'add_blog.php', 'label' => 'Add Blog'],
                    ['link' => 'manage_blog.php', 'label' => 'Manage Blogs'],
                ], $page) ?>

                <?= navTree('Category', 'fas fa-tags', 'category.php', [
                    ['link' => 'category.php', 'label' => 'Add Category'],
                    ['link' => 'manage_category.php', 'label' => 'Manage Category'],
                ], $page) ?>

                <?= navItem('offer_products.php', 'fas fa-fire', 'Offer Products', $page) ?>

                <?= navTree('Products', 'fas fa-box', 'add_products.php', [
                    ['link' => 'add_products.php', 'label' => 'Add Products'],
                    ['link' => 'manage_products.php', 'label' => 'Manage Products'],
                ], $page) ?>

                <?= navTree('Orders', 'fas fa-shopping-cart', 'pending_products.php', [
                    ['link' => 'pending_products.php', 'label' => 'Pending Orders'],
                    ['link' => 'dispatched_products.php', 'label' => 'Dispatched Orders'],
                    ['link' => 'delivered_products.php', 'label' => 'Delivered Orders'],
                    ['link' => 'cancelled_products.php', 'label' => 'Cancelled Orders'],
                ], $page) ?>
                
                <?= navTree('Reports', 'fas fa-chart-pie', '#', [
                    ['link' => 'sales_report.php', 'label' => 'Sales Report'],
                    // ['link' => 'inventory_valuation_report.php', 'label' => 'Inventory Valuation Report'],
                    // Add more reports as needed
                ], $page) ?>
            </ul>
        </nav>
    </div>
</aside>