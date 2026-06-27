<?php
// ============================================
// Campus Mart - User Profile Page
// ============================================

$pageTitle = 'My Profile';
$extraCSS = ['cards.css', 'forms.css'];
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/session.php';

// Require login
requireLogin();

$userId = getCurrentUserId();
$user = getUserProfile($userId);

$success = '';
$error = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');

    if (empty($name) || empty($phone)) {
        $error = 'Name and phone are required';
    } elseif (!preg_match('/^\d{10}$/', preg_replace('/\D/', '', $phone))) {
        $error = 'Enter a valid 10-digit phone number';
    } else {
        $updated = updateUserProfile($userId, ['name' => $name, 'phone' => $phone]);
        if ($updated) {
            $_SESSION['user_name'] = $name;
            $success = 'Profile updated successfully';
            $user = getUserProfile($userId); // Refresh data
        } else {
            $error = 'Failed to update profile';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="profile-page">
    <div class="profile-card">
        <h1>My Profile</h1>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <!-- Profile Info (Read-only) -->
        <div class="profile-info">
            <div class="profile-info-row">
                <span class="profile-info-label">Email</span>
                <span class="profile-info-value"><?php echo htmlspecialchars($user['email']); ?></span>
            </div>
            <div class="profile-info-row">
                <span class="profile-info-label">Registration No.</span>
                <span class="profile-info-value"><?php echo htmlspecialchars($user['registration_number']); ?></span>
            </div>
            <div class="profile-info-row">
                <span class="profile-info-label">Member Since</span>
                <span class="profile-info-value"><?php echo date('d M Y', strtotime($user['created_at'])); ?></span>
            </div>
        </div>

        <!-- Editable Fields -->
        <h2 style="font-size:1.2rem;font-weight:600;margin-bottom:16px;">Edit Profile</h2>
        <form method="POST" action="">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" required>
            </div>
            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Update Profile</button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
