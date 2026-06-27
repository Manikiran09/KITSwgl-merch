<?php
// ============================================
// Campus Mart - Login Page
// ============================================

$pageTitle = 'Login';
$extraCSS = ['forms.css'];
$extraJS = ['validation.js'];
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

// Redirect if already logged in
if (isLoggedIn()) {
    if (isAdmin()) {
        header('Location: ' . SITE_URL . '/admin/dashboard.php');
    } else {
        header('Location: ' . SITE_URL . '/index.php');
    }
    exit();
}

$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'All fields are required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address';
    } else {
        $result = loginUser($email, $password);
        if ($result['success']) {
            // Redirect based on role
            if ($result['role'] === 'admin') {
                header('Location: ' . SITE_URL . '/admin/dashboard.php');
            } else {
                header('Location: ' . SITE_URL . '/index.php');
            }
            exit();
        } else {
            $error = $result['message'];
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="form-page-glass">
    <!-- Floating background bubbles -->
    <div class="bg-bubble bubble-1"></div>
    <div class="bg-bubble bubble-2"></div>
    <div class="bg-bubble bubble-3"></div>

    <div class="form-container-glass">
        <div class="form-header-glass">
            <h1>Welcome Back</h1>
            <p>Login to your Campus Mart account</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error" style="margin-bottom:20px; border-radius:12px;"><?php echo $error; ?></div>
        <?php endif; ?>

        <form id="loginForm" method="POST" action="<?php echo SITE_URL; ?>/login.php" style="display:flex; flex-direction:column; gap:16px;">
            <!-- Email field -->
            <div class="glass-input-group">
                <label for="login_email" class="glass-label">Email Address / Gmail</label>
                <input type="email" id="login_email" name="email" class="glass-control" placeholder="example@gmail.com" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
                <span class="glass-input-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                </span>
                <span class="form-error"></span>
            </div>

            <!-- Password field -->
            <div class="glass-input-group">
                <label for="login_password" class="glass-label">Password</label>
                <input type="password" id="login_password" name="password" class="glass-control" placeholder="••••••••" required>
                <span class="glass-input-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                </span>
                <span class="form-error"></span>
            </div>

            <button type="submit" class="btn-glass">
                <span>Login</span>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
            </button>
            
            <div class="form-footer-glass">
                Don't have an account? <a href="register.php">Register here</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
