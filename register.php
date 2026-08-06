<?php
/**
 * User Registration Page
 */
require_once __DIR__ . '/includes/auth.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header("Location: index.php");
    exit;
}

$error = '';
$fullName = '';
$username = '';
$email    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName        = trim($_POST['full_name'] ?? '');
    $username        = trim($_POST['username'] ?? '');
    $email           = trim($_POST['email'] ?? '');
    $password        = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (empty($fullName) || empty($username) || empty($email) || empty($password)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($username) < 3) {
        $error = 'Username must be at least 3 characters long.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } else {
        try {
            // Check existing user
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :username OR email = :email LIMIT 1");
            $stmt->execute([':username' => $username, ':email' => $email]);
            if ($stmt->fetch()) {
                $error = 'Username or email address is already registered.';
            } else {
                $hashedPass = password_hash($password, PASSWORD_DEFAULT);
                $insert = $pdo->prepare("
                    INSERT INTO users (full_name, username, email, password)
                    VALUES (:full_name, :username, :email, :password)
                ");
                $insert->execute([
                    ':full_name' => $fullName,
                    ':username'  => $username,
                    ':email'     => $email,
                    ':password'  => $hashedPass
                ]);

                header("Location: login.php?registered=1");
                exit;
            }
        } catch (PDOException $e) {
            $error = 'Failed to create account. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | TY Computer & Laptop Shop</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom stylesheet -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100 py-4">

    <div class="container" style="max-width: 480px;">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-circle mb-3 shadow" style="width: 64px; height: 64px; font-size: 1.8rem;">
                <i class="bi bi-laptop"></i>
            </div>
            <h3 class="fw-bold text-dark mb-1">Create Account</h3>
            <p class="text-muted small">Register a new staff user for TY Computer &amp; Laptop Shop</p>
        </div>

        <div class="panel p-4 shadow-sm rounded-4 bg-white border">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger d-flex align-items-center mb-3 py-2 px-3 rounded-3" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                    <div class="small"><?= h($error) ?></div>
                </div>
            <?php endif; ?>

            <form action="register.php" method="POST" autocomplete="off">
                <div class="mb-3">
                    <label for="full_name" class="form-label text-secondary small fw-medium">Full Name</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-card-heading"></i></span>
                        <input type="text" 
                               name="full_name" 
                               id="full_name" 
                               class="form-control border-start-0 ps-0" 
                               placeholder="John Doe" 
                               value="<?= h($fullName) ?>" 
                               required 
                               autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="username" class="form-label text-secondary small fw-medium">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-at"></i></span>
                        <input type="text" 
                               name="username" 
                               id="username" 
                               class="form-control border-start-0 ps-0" 
                               placeholder="johndoe" 
                               value="<?= h($username) ?>" 
                               required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label text-secondary small fw-medium">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-envelope"></i></span>
                        <input type="email" 
                               name="email" 
                               id="email" 
                               class="form-control border-start-0 ps-0" 
                               placeholder="john@example.com" 
                               value="<?= h($email) ?>" 
                               required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label text-secondary small fw-medium">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-lock"></i></span>
                        <input type="password" 
                               name="password" 
                               id="password" 
                               class="form-control border-start-0 ps-0" 
                               placeholder="At least 6 characters" 
                               required>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="confirm_password" class="form-label text-secondary small fw-medium">Confirm Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-shield-check"></i></span>
                        <input type="password" 
                               name="confirm_password" 
                               id="confirm_password" 
                               class="form-control border-start-0 ps-0" 
                               placeholder="Re-enter password" 
                               required>
                    </div>
                </div>

                <button type="submit" class="btn btn-brand w-100 py-2 fw-semibold shadow-sm rounded-pill">
                    <i class="bi bi-check-circle me-2"></i>Register Account
                </button>
            </form>

            <div class="mt-4 pt-3 border-top text-center">
                <p class="small text-muted mb-0">
                    Already have an account? <a href="login.php" class="text-primary fw-semibold text-decoration-none">Sign In</a>
                </p>
            </div>
        </div>
    </div>

</body>
</html>
