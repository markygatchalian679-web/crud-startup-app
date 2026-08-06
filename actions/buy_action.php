<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../buy_product.php');
    exit;
}

$productId = (int) ($_POST['product_id'] ?? 0);
$quantity  = (int) ($_POST['quantity'] ?? 0);
$costEach  = (float) ($_POST['cost_each'] ?? 0);

if ($productId <= 0 || $quantity <= 0 || $costEach < 0) {
    header('Location: ../buy_product.php?error=' . urlencode('Please fill in valid values.'));
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$productId]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: ../buy_product.php?error=' . urlencode('Product not found.'));
    exit;
}

$totalCost = $quantity * $costEach;

try {
    $pdo->beginTransaction();

    // 1. Increase stock
    $update = $pdo->prepare("UPDATE products SET stock = stock + :qty WHERE id = :id");
    $update->execute([':qty' => $quantity, ':id' => $productId]);

    // 2. Log the restock
    $log = $pdo->prepare(
        "INSERT INTO restocks (product_id, product_name, quantity, cost_each, total_cost)
         VALUES (:pid, :pname, :qty, :cost, :total)"
    );
    $log->execute([
        ':pid'   => $productId,
        ':pname' => $product['name'],
        ':qty'   => $quantity,
        ':cost'  => $costEach,
        ':total' => $totalCost,
    ]);

    $pdo->commit();
} catch (Exception $e) {
    $pdo->rollBack();
    header('Location: ../buy_product.php?error=' . urlencode('Transaction failed. Please try again.'));
    exit;
}

$msg = "Restocked {$quantity} x \"{$product['name']}\" for " . peso($totalCost) . ".";
header('Location: ../index.php?msg=' . urlencode($msg));
exit;
