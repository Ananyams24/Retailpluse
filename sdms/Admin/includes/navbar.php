<nav class="main-header navbar navbar-expand navbar-white navbar-light">

    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>

        <!-- Page Title -->
        <li class="nav-item d-flex align-items-center ps-3">
            <span class="fw-bold h2 mb-0"><?= isset($pageTitle) ? htmlspecialchars($pageTitle) : '' ?></span>
        </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <?php include 'message_notification.php'; ?>
        <li class="nav-item">
            <a class="nav-link text-danger" href="../logout.php">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </li>
    </ul>

</nav>
