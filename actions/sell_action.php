<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../sell_product.php');
    exit;
}

$productId = (int) ($_POST['product_id'] ?? 0);
$quantity  = (int) ($_POST['quantity'] ?? 0);

if ($productId <= 0 || $quantity <= 0) {
    header('Location: ../sell_product.php?error=' . urlencode('Please choose a product and a valid quantity.'));
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$productId]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: ../sell_product.php?error=' . urlencode('Product not found.'));
    exit;
}

if ($quantity > $product['stock']) {
    header('Location: ../sell_product.php?error=' . urlencode('Not enough stock available for that quantity.'));
    exit;
}

$totalAmount = $quantity * $product['price'];

try {
    $pdo->beginTransaction();

    // 1. Reduce stock, increase sold count
    $update = $pdo->prepare(
        "UPDATE products SET stock = stock - :qty, sold = sold + :qty WHERE id = :id"
    );
    $update->execute([':qty' => $quantity, ':id' => $productId]);

    // 2. Log the sale
    $log = $pdo->prepare(
        "INSERT INTO sales (product_id, product_name, quantity, price_each, total_amount)
         VALUES (:pid, :pname, :qty, :price, :total)"
    );
    $log->execute([
        ':pid'   => $productId,
        ':pname' => $product['name'],
        ':qty'   => $quantity,
        ':price' => $product['price'],
        ':total' => $totalAmount,
    ]);

    $pdo->commit();
} catch (Exception $e) {
    $pdo->rollBack();
    header('Location: ../sell_product.php?error=' . urlencode('Transaction failed. Please try again.'));
    exit;
}

$msg = "Sold {$quantity} x \"{$product['name']}\" for " . peso($totalAmount) . ".";
header('Location: ../index.php?msg=' . urlencode($msg));
exit;
