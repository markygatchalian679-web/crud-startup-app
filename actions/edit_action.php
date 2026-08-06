<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$id          = (int) ($_POST['id'] ?? 0);
$name        = trim($_POST['name'] ?? '');
$category    = trim($_POST['category'] ?? '');
$price       = (float) ($_POST['price'] ?? 0);
$stock       = (int) ($_POST['stock'] ?? 0);
$threshold   = (int) ($_POST['low_stock_threshold'] ?? 5);
$description = trim($_POST['description'] ?? '');

if ($id <= 0 || $name === '' || $category === '') {
    header('Location: ../index.php?msg=' . urlencode('Invalid data submitted.'));
    exit;
}

$stmt = $pdo->prepare(
    "UPDATE products
     SET name = :name, category = :category, price = :price,
         stock = :stock, low_stock_threshold = :threshold, description = :description
     WHERE id = :id"
);
$stmt->execute([
    ':name'        => $name,
    ':category'    => $category,
    ':price'       => $price,
    ':stock'       => $stock,
    ':description' => $description,
    ':threshold'   => $threshold,
    ':id'          => $id,
]);

header('Location: ../index.php?msg=' . urlencode("Product \"{$name}\" updated successfully."));
exit;
