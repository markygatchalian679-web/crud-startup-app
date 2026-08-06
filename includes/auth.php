<?php
/**
 * Authentication Module & Helpers
 * Handles session state, user login checks, and user management.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

/**
 * Ensure users table exists and default admin user exists
 */
function ensureUsersTableExists(PDO $pdo): void {
    try {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS users (
                id          INT AUTO_INCREMENT PRIMARY KEY,
                username    VARCHAR(60)  NOT NULL UNIQUE,
                email       VARCHAR(120) NOT NULL UNIQUE,
                password    VARCHAR(255) NOT NULL,
                full_name   VARCHAR(100) DEFAULT 'Admin User',
                created_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB;
        ");

        // Seed default admin if missing
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = 'admin'");
        $stmt->execute();
        if ($stmt->fetchColumn() == 0) {
            $defaultPass = password_hash('admin123', PASSWORD_DEFAULT);
            $seedStmt = $pdo->prepare("
                INSERT INTO users (username, email, password, full_name)
                VALUES ('admin', 'admin@example.com', :pass, 'System Admin')
            ");
            $seedStmt->execute([':pass' => $defaultPass]);
        }
    } catch (PDOException $e) {
        // Table created or error handled gracefully
    }
}

// Auto-run table check on auth include
ensureUsersTableExists($pdo);

/**
 * Check if current user is logged in
 */
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Require login for protected pages; redirect to login.php if unauthenticated
 */
function requireLogin(): void {
    if (!isLoggedIn()) {
        $redirect = urlencode($_SERVER['REQUEST_URI'] ?? 'index.php');
        header("Location: login.php?redirect={$redirect}");
        exit;
    }
}

/**
 * Get current logged in user details from session
 */
function currentUser(): ?array {
    if (!isLoggedIn()) {
        return null;
    }
    return [
        'id'        => $_SESSION['user_id'] ?? null,
        'username'  => $_SESSION['username'] ?? '',
        'email'     => $_SESSION['user_email'] ?? '',
        'full_name' => $_SESSION['full_name'] ?? 'User',
    ];
}

/**
 * Log in user by setting session variables
 */
function loginUser(array $user): void {
    session_regenerate_id(true);
    $_SESSION['user_id']    = $user['id'];
    $_SESSION['username']   = $user['username'];
    $_SESSION['user_email']  = $user['email'];
    $_SESSION['full_name']  = $user['full_name'] ?? $user['username'];
}

/**
 * Log out user by clearing session
 */
function logoutUser(): void {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}
