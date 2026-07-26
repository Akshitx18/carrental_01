<?php
$pageTitle = 'Login';
require_once 'includes/db.php';
require_once 'includes/header.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('dashboard.php');
}

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $errors = [];

    if (empty($email)) $errors[] = 'Email is required.';
    if (empty($password)) $errors[] = 'Password is required.';

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND status = 'active'");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_email'] = $user['email'];

            // ── Log login activity for audit trail ──
            logActivity($pdo, 'login', 'User logged in: ' . $user['full_name'], 'user', $user['id']);

            setFlash('success', 'Welcome back, ' . $user['full_name'] . '!');
            redirect('dashboard.php');
        } else {
            $errors[] = 'Invalid email or password.';
        }
    }
}
?>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="text-center mb-4">
            <i class="fas fa-user-circle" style="font-size: 3rem; color: var(--gold); margin-bottom: 16px;"></i>
        </div>
        <h2>Welcome Back</h2>
        <p class="auth-subtitle">Sign in to access your luxury dashboard</p>

        <?php if (!empty($errors)): ?>
            <div class="flash-message flash-error" style="position: static; margin-bottom: 20px; max-width: 100%;">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo implode('<br>', $errors); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="form-group">
                <input type="email" name="email" id="loginEmail" placeholder=" " value="<?php echo isset($email) ? sanitize($email) : ''; ?>" required>
                <label for="loginEmail">Email Address</label>
            </div>
            <div class="form-group">
                <input type="password" name="password" id="loginPassword" placeholder=" " required>
                <label for="loginPassword">Password</label>
            </div>
            <button type="submit" class="btn btn-primary btn-block" style="margin-top: 8px;">
                <i class="fas fa-sign-in-alt"></i> Sign In
            </button>
        </form>

        <p class="auth-footer">
            Don't have an account? <a href="register.php">Create one now</a>
        </p>

        <div class="text-center" style="margin-top:12px;">
            <a href="admin/login.php" style="font-size: 0.85rem; color: var(--gray);">
                <i class="fas fa-shield-alt"></i> Admin Login
            </a>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
