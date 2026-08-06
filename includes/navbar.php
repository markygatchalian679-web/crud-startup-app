<?php
require_once __DIR__ . '/auth.php';

// Determine current page to highlight active nav link
$current = basename($_SERVER['PHP_SELF']);
function navActive($page, $current) {
    return $page === $current ? 'active' : '';
}
$user = currentUser();
?>
<nav class="navbar navbar-expand-lg navbar-dark app-navbar sticky-top">
    <div class="container-fluid px-3 px-lg-4">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">
            <i class="bi bi-laptop me-2 text-primary"></i><span>TY Computers</span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-between ms-lg-4" id="mainNav">
            <ul class="navbar-nav gap-1 align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link nav-btn <?= navActive('index.php', $current) ?>" href="index.php">
                        <i class="bi bi-house-door-fill me-1"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-btn <?= navActive('add_product.php', $current) ?>" href="add_product.php">
                        <i class="bi bi-plus-circle me-1"></i>Add Product
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-btn <?= navActive('sell_product.php', $current) ?>" href="sell_product.php">
                        <i class="bi bi-cart-fill me-1"></i>Sell Product
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-btn <?= navActive('buy_product.php', $current) ?>" href="buy_product.php">
                        <i class="bi bi-bag-plus-fill me-1"></i>Buy / Restock
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-btn <?= navActive('report.php', $current) ?>" href="report.php">
                        <i class="bi bi-bar-chart-fill me-1"></i>Report
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav gap-2 align-items-lg-center mt-2 mt-lg-0">
                <?php if (isLoggedIn()): ?>
                    <li class="nav-item d-flex align-items-center me-lg-2">
                        <span class="badge bg-secondary bg-opacity-25 text-white px-3 py-2 rounded-pill border border-secondary border-opacity-25">
                            <i class="bi bi-person-circle text-info me-1"></i> <?= h($user['full_name'] ?? $user['username']) ?>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a href="logout.php" class="btn btn-outline-danger btn-sm px-3 rounded-pill">
                            <i class="bi bi-box-arrow-right me-1"></i>Logout
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a href="login.php" class="btn btn-brand btn-sm px-3 rounded-pill">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Login
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
