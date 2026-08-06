<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
requireLogin();

$pageTitle = 'Sell Product';

$products = $pdo->query("SELECT * FROM products WHERE stock > 0 ORDER BY name ASC")->fetchAll();

include 'includes/header.php';
?>

<div class="page-header d-flex flex-wrap align-items-center gap-2">
    <a href="index.php" class="btn btn-outline-secondary btn-sm rounded-pill"><i class="bi bi-arrow-left"></i></a>
    <div>
        <h2 class="panel-title mb-0"><i class="bi bi-cart-fill text-success me-1"></i>Sell Product</h2>
        <p class="text-muted small mb-0">Enter a sale and update the inventory instantly.</p>
    </div>
</div>

<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger alert-auto-dismiss"><?= h($_GET['error']) ?></div>
<?php endif; ?>

<div class="row justify-content-center">
    <div class="col-12 col-lg-7">
        <div class="panel">
            <?php if (count($products) === 0): ?>
                <div class="empty-state">
                    <i class="bi bi-emoji-frown"></i>
                    <p class="mt-3">No products currently in stock to sell.</p>
                </div>
            <?php else: ?>
            <form action="actions/sell_action.php" method="POST" class="row g-3">
        <div class="col-12">
            <label class="form-label">Select Product</label>
            <select name="product_id" id="productSelect" class="form-select" required>
                <?php foreach ($products as $p): ?>
                    <option value="<?= (int) $p['id'] ?>"
                            data-price="<?= h($p['price']) ?>"
                            data-stock="<?= (int) $p['stock'] ?>">
                        <?= h($p['name']) ?> (<?= h($p['category']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <small id="stockHint" class="text-muted"></small>
        </div>

        <div class="col-md-6">
            <label class="form-label">Unit Price (₱)</label>
            <input type="number" id="unitPriceField" name="price_each" class="form-control" step="0.01" readonly>
        </div>
        <div class="col-md-6">
            <label class="form-label">Quantity to Sell</label>
            <input type="number" id="quantityInput" name="quantity" class="form-control" min="1" value="1" required>
        </div>

        <div class="col-12">
            <div class="summary-tile tone-green d-flex justify-content-between align-items-center">
                <span>Total Amount</span>
                <span id="totalOutput" class="fs-4 fw-bold">₱0.00</span>
            </div>
        </div>

                <div class="col-12 d-flex flex-wrap gap-2 mt-2">
                    <button type="submit" class="btn btn-brand px-4"><i class="bi bi-cart-check-fill me-1"></i>Confirm Sale</button>
                    <a href="index.php" class="btn btn-outline-secondary px-4">Cancel</a>
                </div>
            </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
