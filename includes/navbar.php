<?php
// Determine current page to highlight active nav link
$current = basename($_SERVER['PHP_SELF']);
function navActive($page, $current) {
    return $page === $current ? 'active' : '';
}
?>
<nav class="navbar navbar-expand-lg navbar-dark app-navbar sticky-top">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-boxes me-2"></i>CRUD App
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="mainNav">
            <ul class="navbar-nav gap-1">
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
        </div>
    </div>
</nav>
