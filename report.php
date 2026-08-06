<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
requireLogin();

$pageTitle = 'Report';

// ---- Summary figures ----
$totalRevenue   = (float) $pdo->query("SELECT COALESCE(SUM(total_amount),0) FROM sales")->fetchColumn();
$totalUnitsSold = (int) $pdo->query("SELECT COALESCE(SUM(quantity),0) FROM sales")->fetchColumn();
$totalRestockCost = (float) $pdo->query("SELECT COALESCE(SUM(total_cost),0) FROM restocks")->fetchColumn();
$totalTransactions = (int) $pdo->query("SELECT COUNT(*) FROM sales")->fetchColumn();
$netProfit = $totalRevenue - $totalRestockCost;

// ---- Revenue by category (for chart) ----
$byCategory = $pdo->query(
    "SELECT p.category AS category, COALESCE(SUM(s.total_amount),0) AS revenue
     FROM sales s
     JOIN products p ON p.id = s.product_id
     GROUP BY p.category
     ORDER BY revenue DESC"
)->fetchAll();

// ---- Top selling products (for chart) ----
$topProducts = $pdo->query(
    "SELECT product_name, SUM(quantity) AS qty, SUM(total_amount) AS revenue
     FROM sales
     GROUP BY product_name
     ORDER BY revenue DESC
     LIMIT 5"
)->fetchAll();

// ---- Recent sales history ----
$salesHistory = $pdo->query(
    "SELECT * FROM sales ORDER BY sold_at DESC LIMIT 20"
)->fetchAll();

// ---- Recent restock history ----
$restockHistory = $pdo->query(
    "SELECT * FROM restocks ORDER BY restocked_at DESC LIMIT 20"
)->fetchAll();

include 'includes/header.php';
?>

<div class="page-header d-flex align-items-center justify-content-between flex-wrap gap-2">
    <div class="d-flex align-items-center gap-2">
        <a href="index.php" class="btn btn-outline-secondary btn-sm rounded-pill"><i class="bi bi-arrow-left"></i></a>
        <div>
            <h2 class="panel-title mb-0"><i class="bi bi-bar-chart-fill me-1"></i>Sales &amp; Inventory Report</h2>
            <p class="text-muted small mb-0">Review sales performance and stock movement at a glance.</p>
        </div>
    </div>
    <button type="button" class="btn btn-brand px-4" onclick="window.print()">
        <i class="bi bi-printer-fill me-1"></i>Print / Export PDF
    </button>
</div>

<!-- Only visible when printing / exporting to PDF -->
<div class="print-header">
    <h2>Sales &amp; Inventory Report</h2>
    <div class="print-date">Generated on <?= date('F d, Y h:i A') ?></div>
</div>

<!-- Summary tiles -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="summary-tile tone-green h-100">
            <div class="small opacity-75">Total Revenue</div>
            <div class="fs-4 fw-bold"><?= peso($totalRevenue) ?></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="summary-tile tone-blue h-100">
            <div class="small opacity-75">Units Sold</div>
            <div class="fs-4 fw-bold"><?= $totalUnitsSold ?></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="summary-tile tone-orange h-100">
            <div class="small opacity-75">Restock Cost</div>
            <div class="fs-4 fw-bold"><?= peso($totalRestockCost) ?></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="summary-tile tone-purple h-100">
            <div class="small opacity-75">Net Profit</div>
            <div class="fs-4 fw-bold"><?= peso($netProfit) ?></div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="panel h-100">
            <h3 class="fs-6 fw-bold mb-3">Revenue by Category</h3>
            <?php if (count($byCategory) === 0): ?>
                <p class="text-muted small mb-0">No sales recorded yet.</p>
            <?php else: ?>
                <canvas id="categoryChart" height="220"></canvas>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="panel h-100">
            <h3 class="fs-6 fw-bold mb-3">Top Selling Products</h3>
            <?php if (count($topProducts) === 0): ?>
                <p class="text-muted small mb-0">No sales recorded yet.</p>
            <?php else: ?>
                <canvas id="topProductsChart" height="220"></canvas>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="panel h-100">
            <h3 class="fs-6 fw-bold mb-3"><i class="bi bi-cart-fill text-success me-1"></i>Recent Sales</h3>
            <?php if (count($salesHistory) === 0): ?>
                <p class="text-muted small mb-0">No sales yet.</p>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead><tr><th>Date</th><th>Product</th><th>Qty</th><th>Total</th></tr></thead>
                    <tbody>
                    <?php foreach ($salesHistory as $s): ?>
                        <tr>
                            <td class="text-muted small"><?= date('M d, Y', strtotime($s['sold_at'])) ?></td>
                            <td><?= h($s['product_name']) ?></td>
                            <td><?= (int) $s['quantity'] ?></td>
                            <td class="text-sold"><?= peso($s['total_amount']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="panel h-100">
            <h3 class="fs-6 fw-bold mb-3"><i class="bi bi-bag-plus-fill text-primary me-1"></i>Recent Restocks</h3>
            <?php if (count($restockHistory) === 0): ?>
                <p class="text-muted small mb-0">No restocks yet.</p>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead><tr><th>Date</th><th>Product</th><th>Qty</th><th>Cost</th></tr></thead>
                    <tbody>
                    <?php foreach ($restockHistory as $r): ?>
                        <tr>
                            <td class="text-muted small"><?= date('M d, Y', strtotime($r['restocked_at'])) ?></td>
                            <td><?= h($r['product_name']) ?></td>
                            <td><?= (int) $r['quantity'] ?></td>
                            <td><?= peso($r['total_cost']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Chart.js (only for this page) -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
    const peso = (v) => '₱' + Number(v).toLocaleString('en-PH', {minimumFractionDigits: 2});

    <?php if (count($byCategory) > 0): ?>
    new Chart(document.getElementById('categoryChart'), {
        type: 'doughnut',
        data: {
            labels: <?= json_encode(array_column($byCategory, 'category')) ?>,
            datasets: [{
                data: <?= json_encode(array_map('floatval', array_column($byCategory, 'revenue'))) ?>,
                backgroundColor: ['#3457D5', '#17A673', '#F0993B', '#7B5FE0', '#E5484D'],
                borderWidth: 0
            }]
        },
        options: {
            plugins: {
                legend: { position: 'bottom' },
                tooltip: { callbacks: { label: (ctx) => ctx.label + ': ' + peso(ctx.parsed) } }
            }
        }
    });
    <?php endif; ?>

    <?php if (count($topProducts) > 0): ?>
    new Chart(document.getElementById('topProductsChart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_column($topProducts, 'product_name')) ?>,
            datasets: [{
                label: 'Revenue (₱)',
                data: <?= json_encode(array_map('floatval', array_column($topProducts, 'revenue'))) ?>,
                backgroundColor: '#3457D5',
                borderRadius: 6
            }]
        },
        options: {
            indexAxis: 'y',
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: (ctx) => peso(ctx.parsed.x) } }
            },
            scales: { x: { ticks: { callback: (v) => '₱' + v } } }
        }
    });
    <?php endif; ?>
</script>

<?php include 'includes/footer.php'; ?>
