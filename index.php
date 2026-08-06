<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
requireLogin();

$pageTitle = 'Dashboard';

// ---- Fetch stats ----
$totalProducts = (int) $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalStock    = (int) $pdo->query("SELECT COALESCE(SUM(stock),0) FROM products")->fetchColumn();
$totalSold     = (int) $pdo->query("SELECT COALESCE(SUM(sold),0) FROM products")->fetchColumn();
$inventoryValue = (float) $pdo->query("SELECT COALESCE(SUM(stock * price),0) FROM products")->fetchColumn();
$lowStockCount = (int) $pdo->query("SELECT COUNT(*) FROM products WHERE stock <= low_stock_threshold")->fetchColumn();

// ---- Fetch products for the list (with optional brand filter) ----
$selectedBrand = $_GET['brand'] ?? '';
if (!empty($selectedBrand)) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE category = :brand ORDER BY id DESC");
    $stmt->execute([':brand' => $selectedBrand]);
    $products = $stmt->fetchAll();
} else {
    $products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
}

include 'includes/header.php';
?>

<!-- Welcome banner -->
<div class="hero-banner">
    <i class="bi bi-laptop hero-icon"></i>
    <h1>Welcome to TY Computer &amp; Laptop Shop</h1>
    <p>Manage computer inventory, laptop stock, track sales, and generate reports.</p>
</div>

<!-- Computer & Laptop Brands Showcase -->
<div class="no-print mb-4">
    <div class="d-flex align-items-center justify-content-between mb-2">
        <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-cpu me-2 text-primary"></i>Browse by Computer &amp; Laptop Brand</h5>
        <?php if (!empty($selectedBrand)): ?>
            <a href="index.php" class="btn btn-sm btn-outline-secondary rounded-pill"><i class="bi bi-x-circle me-1"></i>Show All Brands</a>
        <?php endif; ?>
    </div>
    <div class="brand-grid">
        <a href="index.php" class="brand-card all">ALL BRANDS</a>
        <a href="index.php?brand=ASUS" class="brand-card asus">ASUS</a>
        <a href="index.php?brand=Acer" class="brand-card acer">acer</a>
        <a href="index.php?brand=Lenovo" class="brand-card lenovo">Lenovo</a>
        <a href="index.php?brand=Toshiba" class="brand-card toshiba">TOSHIBA</a>
        <a href="index.php?brand=Apple" class="brand-card apple"><i class="bi bi-apple me-1"></i> Apple</a>
        <a href="index.php?brand=Sony" class="brand-card sony">SONY</a>
        <a href="index.php?brand=Samsung" class="brand-card samsung">SAMSUNG</a>
        <a href="index.php?brand=Dell" class="brand-card dell">DELL</a>
        <a href="index.php?brand=HP" class="brand-card hp">hp</a>
    </div>
</div>

<!-- Only visible when printing / exporting to PDF -->
<div class="print-header">
    <h2>Product Inventory List</h2>
    <div class="print-date">Generated on <?= date('F d, Y h:i A') ?></div>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-auto-dismiss no-print d-flex align-items-center gap-2" role="alert">
        <i class="bi bi-check-circle-fill"></i> <?= h($_GET['msg']) ?>
    </div>
<?php endif; ?>

<!-- Stat cards -->
<div class="row g-3 mb-4 no-print">
    <div class="col-6 col-lg">
        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon bg-blue"><i class="bi bi-box-seam-fill"></i></div>
                <div>
                    <div class="stat-label">Total Products</div>
                    <div class="stat-value"><?= $totalProducts ?></div>
                </div>
            </div>
            <div class="stat-footer">
                View all products <i class="bi bi-chevron-right"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg">
        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon bg-green"><i class="bi bi-stack"></i></div>
                <div>
                    <div class="stat-label">Total Stock</div>
                    <div class="stat-value"><?= $totalStock ?></div>
                </div>
            </div>
            <div class="stat-footer">
                Total quantity in stock <i class="bi bi-chevron-right"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg">
        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon bg-orange"><i class="bi bi-cart-check-fill"></i></div>
                <div>
                    <div class="stat-label">Total Sold</div>
                    <div class="stat-value"><?= $totalSold ?></div>
                </div>
            </div>
            <div class="stat-footer">
                Total quantity sold <i class="bi bi-chevron-right"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg">
        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon bg-purple"><i class="bi bi-currency-exchange"></i></div>
                <div>
                    <div class="stat-label">Inventory Value</div>
                    <div class="stat-value"><?= peso($inventoryValue) ?></div>
                </div>
            </div>
            <div class="stat-footer">
                Total stock value <i class="bi bi-chevron-right"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg">
        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon bg-red"><i class="bi bi-exclamation-triangle-fill"></i></div>
                <div>
                    <div class="stat-label">Low Stock Items</div>
                    <div class="stat-value"><?= $lowStockCount ?></div>
                </div>
            </div>
            <div class="stat-footer">
                Stock at or below 5 <i class="bi bi-chevron-right"></i>
            </div>
        </div>
    </div>
</div>

<!-- Product list -->
<div class="panel">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
        <h2 class="panel-title">Product List</h2>
            <div class="d-flex flex-wrap gap-2">
            <input type="text" id="searchProducts" class="form-control no-print" placeholder="Search products..." style="min-width:220px;">
            <a href="add_product.php" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i>Add</a>
            <a href="sell_product.php" class="btn btn-soft-green"><i class="bi bi-cart-fill me-1"></i>Sell Product</a>
            <button type="button" class="btn btn-outline-secondary" onclick="window.print()">
                <i class="bi bi-printer-fill me-1"></i>Print / PDF
            </button>
            <a href="report.php" class="btn btn-outline-secondary"><i class="bi bi-bar-chart-fill me-1"></i>Report</a>
        </div>
    </div>

    <?php if (count($products) === 0): ?>
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <p class="mt-3 mb-2">No products yet.</p>
            <a href="add_product.php" class="btn btn-brand btn-sm">Add your first product</a>
        </div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table table-modern mb-0" id="productTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Sold</th>
                    <th>Description</th>
                    <th class="no-print">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                <tr data-name="<?= h(strtolower($p['name'])) ?>" data-category="<?= h(strtolower($p['category'])) ?>">
                    <td>#<?= (int) $p['id'] ?></td>
                    <td class="fw-semibold"><?= h($p['name']) ?></td>
                    <td><span class="badge-category"><?= h($p['category']) ?></span></td>
                    <td><?= peso($p['price']) ?></td>
                    <td>
                        <?= (int) $p['stock'] ?>
                        <?php if ($p['stock'] <= $p['low_stock_threshold']): ?>
                            <i class="bi bi-exclamation-circle-fill text-lowstock ms-1" title="Low stock"></i>
                        <?php endif; ?>
                    </td>
                    <td><span class="text-sold"><?= (int) $p['sold'] ?></span></td>
                    <td class="text-muted"><?= h($p['description']) ?></td>
                    <td class="no-print">
                        <div class="d-flex gap-2">
                            <a href="edit_product.php?id=<?= (int) $p['id'] ?>" class="btn btn-edit btn-icon-sm">
                                <i class="bi bi-pencil-fill"></i> Edit
                            </a>
                            <form action="actions/delete_action.php" method="POST" class="js-delete-form" data-name="<?= h($p['name']) ?>">
                                <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                <button type="submit" class="btn btn-delete btn-icon-sm">
                                    <i class="bi bi-trash-fill"></i> Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="text-muted small mt-3">Showing 1 to <?= count($products) ?> of <?= count($products) ?> products</div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
