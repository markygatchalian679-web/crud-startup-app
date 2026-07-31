<?php
/**
 * Database connection (PDO)
 * ---------------------------------------------
 * Update these values only if your XAMPP MySQL
 * uses a different host / username / password.
 */

$DB_HOST = "localhost";
$DB_NAME = "crud_startup_db";
$DB_USER = "root";
$DB_PASS = "";          // default XAMPP password is empty

try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die("<div style='font-family:sans-serif;padding:40px;color:#b91c1c;'>
            <h2>Database connection failed</h2>
            <p>{$e->getMessage()}</p>
            <p>Make sure XAMPP's Apache &amp; MySQL are running, and that you imported
            <code>database/crud_startup_db.sql</code> in phpMyAdmin.</p>
         </div>");
}

/** Helper: format a number as Philippine Peso, e.g. ₱1,500.00 */
function peso(float $amount): string {
    return "₱" . number_format($amount, 2);
}

/** Helper: escape output safely */
function h($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
