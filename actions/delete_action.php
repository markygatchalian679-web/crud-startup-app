<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT name FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();

    if ($product) {
        $del = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $del->execute([$id]);
        header('Location: ../index.php?msg=' . urlencode("Product \"{$product['name']}\" deleted."));
        exit;
    }
}

header('Location: ../index.php?msg=' . urlencode('Product not found.'));
exit;
