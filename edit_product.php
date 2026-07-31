<?php
require_once 'config/database.php';
$pageTitle = 'Edit Product';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: index.php?msg=' . urlencode('Product not found.'));
    exit;
}

include 'includes/header.php';
?>

<div class="d-flex align-items-center gap-2 mb-3">
    <a href="index.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
    <h2 class="panel-title mb-0">Edit Product</h2>
</div>

<div class="panel" style="max-width: 720px;">
    <form action="actions/edit_action.php" method="POST" class="row g-3">
        <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">

        <div class="col-md-6">
            <label class="form-label">Product Name</label>
            <input type="text" name="name" class="form-control" value="<?= h($product['name']) ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Category</label>
            <input type="text" name="category" class="form-control" value="<?= h($product['category']) ?>" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Price (₱)</label>
            <div class="input-group">
                <span class="input-group-text">₱</span>
                <input type="number" step="0.01" min="0" name="price" class="form-control" value="<?= h($product['price']) ?>" required>
            </div>
        </div>
        <div class="col-md-4">
            <label class="form-label">Stock</label>
            <input type="number" min="0" name="stock" class="form-control" value="<?= (int) $product['stock'] ?>" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Low Stock Alert</label>
            <input type="number" min="0" name="low_stock_threshold" class="form-control" value="<?= (int) $product['low_stock_threshold'] ?>" required>
        </div>
        <div class="col-12">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3"><?= h($product['description']) ?></textarea>
        </div>
        <div class="col-12 d-flex gap-2 mt-2">
            <button type="submit" class="btn btn-brand"><i class="bi bi-check-lg me-1"></i>Update Product</button>
            <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
