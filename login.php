<?php
/**
 * User Login Page
 */
require_once __DIR__ . '/includes/auth.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header("Location: index.php");
    exit;
}

$error = '';
$usernameOrEmail = '';
$redirect = $_GET['redirect'] ?? 'index.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameOrEmail = trim($_POST['username_or_email'] ?? '');
    $password        = $_POST['password'] ?? '';

    if (empty($usernameOrEmail) || empty($password)) {
        $error = 'Please enter both username/email and password.';
    } else {
        try {
            $stmt = $pdo->prepare("
                SELECT * FROM users 
                WHERE username = :input OR email = :input
                LIMIT 1
            ");
            $stmt->execute([':input' => $usernameOrEmail]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                loginUser($user);
                // Sanitize redirect target
                $target = filter_var($redirect, FILTER_SANITIZE_URL);
                if (empty($target) || strpos($target, 'login.php') !== false) {
                    $target = 'index.php';
                }
                header("Location: {$target}");
                exit;
            } else {
                $error = 'Invalid username/email or password.';
            }
        } catch (PDOException $e) {
            $error = 'Database error. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | TY Computer & Laptop Shop</title>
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

    <div class="container" style="max-width: 440px;">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-circle mb-3 shadow" style="width: 64px; height: 64px; font-size: 1.8rem;">
                <i class="bi bi-laptop"></i>
            </div>
            <h3 class="fw-bold text-dark mb-1">TY Computer & Laptop Shop</h3>
            <p class="text-muted small">Sign in to manage computer &amp; laptop inventory</p>
        </div>

        <div class="panel p-4 shadow-sm rounded-4 bg-white border">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger d-flex align-items-center mb-3 py-2 px-3 rounded-3" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                    <div class="small"><?= h($error) ?></div>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['registered'])): ?>
                <div class="alert alert-success d-flex align-items-center mb-3 py-2 px-3 rounded-3" role="alert">
                    <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                    <div class="small">Account created successfully! You can now log in.</div>
                </div>
            <?php endif; ?>

            <form action="login.php?redirect=<?= h($redirect) ?>" method="POST" autocomplete="off">
                <div class="mb-3">
                    <label for="username_or_email" class="form-label text-secondary small fw-medium">Username or Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-person"></i></span>
                        <input type="text" 
                               name="username_or_email" 
                               id="username_or_email" 
                               class="form-control border-start-0 ps-0" 
                               placeholder="admin or user@example.com"
                               value="<?= h($usernameOrEmail) ?>" 
                               required 
                               autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label text-secondary small fw-medium">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-lock"></i></span>
                        <input type="password" 
                               name="password" 
                               id="password" 
                               class="form-control border-start-0 ps-0" 
                               placeholder="••••••••" 
                               required>
                    </div>
                </div>

                <button type="submit" class="btn btn-brand w-100 py-2 fw-semibold shadow-sm rounded-pill">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                </button>
            </form>

            <div class="mt-4 pt-3 border-top text-center">
                <p class="small text-muted mb-1">
                    Don't have an account? <a href="register.php" class="text-primary fw-semibold text-decoration-none">Create Account</a>
                </p>
            </div>
        </div>
    </div>

</body>
</html>
