<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$name        = trim($_POST['name'] ?? '');
$category    = trim($_POST['category'] ?? '');
$price       = (float) ($_POST['price'] ?? 0);
$stock       = (int) ($_POST['stock'] ?? 0);
$threshold   = (int) ($_POST['low_stock_threshold'] ?? 5);
$description = trim($_POST['description'] ?? '');

if ($name === '' || $category === '' || $price < 0 || $stock < 0) {
    header('Location: ../add_product.php?error=invalid');
    exit;
}

$stmt = $pdo->prepare(
    "INSERT INTO products (name, category, price, stock, sold, description, low_stock_threshold)
     VALUES (:name, :category, :price, :stock, 0, :description, :threshold)"
);
$stmt->execute([
    ':name'        => $name,
    ':category'    => $category,
    ':price'       => $price,
    ':stock'       => $stock,
    ':description' => $description,
    ':threshold'   => $threshold,
]);

header('Location: ../index.php?msg=' . urlencode("Product \"{$name}\" added successfully."));
exit;
