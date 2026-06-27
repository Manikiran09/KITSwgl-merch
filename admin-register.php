<?php
// ============================================
// Campus Mart - Admin Registration Page
// ============================================

$pageTitle = 'Admin Register';
$extraCSS = ['forms.css'];
$extraJS = ['validation.js'];
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

// Redirect if already logged in as admin
if (isLoggedIn() && isAdmin()) {
    header('Location: ' . SITE_URL . '/admin/dashboard.php');
    exit();
}

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $reg_number = sanitize($_POST['registration_number'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $secret_key = $_POST['admin_secret_key'] ?? '';

    // Server-side validation
    if (empty($name) || empty($reg_number) || empty($email) || empty($phone) || empty($password) || empty($secret_key)) {
        $error = 'All fields are required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address';
    } elseif (!preg_match('/^\d{10}$/', preg_replace('/\D/', '', $phone))) {
        $error = 'Phone number must be exactly 10 digits';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } else {
        $result = registerAdminUser($name, $reg_number, $email, $phone, $password, $secret_key);
        if ($result['success']) {
            $success = 'Admin registration successful! You can now log in.';
            // Clear inputs
            $name = $reg_number = $email = $phone = '';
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
            <h1>Admin Registration</h1>
            <p>Enter details and Admin Authorization Key</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error" style="margin-bottom:20px; border-radius:12px;"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success" style="margin-bottom:20px; border-radius:12px;"><?php echo $success; ?></div>
        <?php endif; ?>

        <form id="registerForm" method="POST" action="<?php echo SITE_URL; ?>/admin-register.php" style="display:flex; flex-direction:column; gap:16px;">
            <!-- Full Name field -->
            <div class="glass-input-group">
                <label for="reg_name" class="glass-label">Full Name</label>
                <input type="text" id="reg_name" name="name" class="glass-control" placeholder="John Doe" value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>" required>
                <span class="glass-input-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                </span>
                <span class="form-error"></span>
            </div>

            <!-- Roll/Registration Number field -->
            <div class="glass-input-group">
                <label for="reg_roll" class="glass-label">Registration / Roll Number</label>
                <input type="text" id="reg_roll" name="registration_number" class="glass-control" placeholder="e.g. 21BCE0001" value="<?php echo isset($reg_number) ? htmlspecialchars($reg_number) : ''; ?>" required>
                <span class="glass-input-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
                </span>
                <span class="form-error"></span>
            </div>

            <!-- Gmail/Email field -->
            <div class="glass-input-group">
                <label for="reg_email" class="glass-label">Admin Email Address / Gmail</label>
                <input type="email" id="reg_email" name="email" class="glass-control" placeholder="admin@campusmart.com" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
                <span class="glass-input-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                </span>
                <span class="form-error"></span>
            </div>

            <!-- Phone Number field -->
            <div class="glass-input-group">
                <label for="reg_phone" class="glass-label">Phone Number</label>
                <input type="tel" id="reg_phone" name="phone" class="glass-control" placeholder="10-digit phone number" value="<?php echo isset($phone) ? htmlspecialchars($phone) : ''; ?>" required>
                <span class="glass-input-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                </span>
                <span class="form-error"></span>
            </div>

            <!-- Password row -->
            <div class="form-row-glass">
                <div class="glass-input-group">
                    <label for="reg_password" class="glass-label">Password</label>
                    <input type="password" id="reg_password" name="password" class="glass-control" placeholder="Min 6 chars" required>
                    <span class="glass-input-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                    </span>
                    <span class="form-error"></span>
                </div>
                <div class="glass-input-group">
                    <label for="reg_confirm_password" class="glass-label">Confirm</label>
                    <input type="password" id="reg_confirm_password" name="confirm_password" class="glass-control" placeholder="Re-type" required>
                    <span class="glass-input-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                    </span>
                    <span class="form-error"></span>
                </div>
            </div>

            <!-- Admin Secret Key field -->
            <div class="glass-input-group">
                <label for="admin_secret_key" class="glass-label">Admin Secret Key</label>
                <input type="password" id="admin_secret_key" name="admin_secret_key" class="glass-control" placeholder="Enter registration secret key" required>
                <span class="glass-input-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                </span>
                <span class="form-error"></span>
            </div>

            <button type="submit" class="btn-glass" style="background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);">
                <span>Create Admin</span>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><line x1="19" y1="8" x2="19" y2="14"></line><line x1="22" y1="11" x2="16" y2="11"></line></svg>
            </button>
            
            <div class="form-footer-glass">
                Already registered? <a href="login.php">Login here</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
