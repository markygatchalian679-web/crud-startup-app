<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
requireLogin();

$pageTitle = 'Add Product';
include 'includes/header.php';
?>

<div class="page-header d-flex flex-wrap align-items-center gap-2">
    <a href="index.php" class="btn btn-outline-secondary btn-sm rounded-pill"><i class="bi bi-arrow-left"></i></a>
    <div>
        <h2 class="panel-title mb-0">Add New Product</h2>
        <p class="text-muted small mb-0">Create a new inventory item with complete product details.</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="panel">
            <form action="actions/add_action.php" method="POST" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="name" class="form-control" placeholder="e.g. Wireless Mouse" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Category</label>
                    <input type="text" name="category" class="form-control" placeholder="e.g. Accessories" required list="categoryList">
                    <datalist id="categoryList">
                        <option value="ASUS">
                        <option value="Acer">
                        <option value="Lenovo">
                        <option value="Toshiba">
                        <option value="Apple">
                        <option value="Sony">
                        <option value="Samsung">
                        <option value="Dell">
                        <option value="HP">
                        <option value="Accessories">
                        <option value="Components">
                    </datalist>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Price (₱)</label>
                    <div class="input-group">
                        <span class="input-group-text">₱</span>
                        <input type="number" step="0.01" min="0" name="price" class="form-control" placeholder="0.00" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Initial Stock</label>
                    <input type="number" min="0" name="stock" class="form-control" placeholder="0" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Low Stock Alert</label>
                    <input type="number" min="0" name="low_stock_threshold" class="form-control" value="5" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Short product description"></textarea>
                </div>
                <div class="col-12 d-flex flex-wrap gap-2 mt-2">
                    <button type="submit" class="btn btn-brand px-4"><i class="bi bi-check-lg me-1"></i>Save Product</button>
                    <a href="index.php" class="btn btn-outline-secondary px-4">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
