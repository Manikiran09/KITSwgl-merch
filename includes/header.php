<?php
// ============================================
// Campus Mart - Reusable Header Component
// ============================================
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/functions.php';

// Check if user is logged in. Exclude public landing pages (index.php, login.php, register.php, admin-register.php)
$currentPage = basename($_SERVER['PHP_SELF']);
$hideNavbar = in_array($currentPage, ['login.php', 'register.php', 'admin-register.php']);
$isPublicPage = in_array($currentPage, ['index.php', 'login.php', 'register.php', 'admin-register.php']);

if (!$isPublicPage && !isLoggedIn()) {
    header('Location: ' . SITE_URL . '/login.php');
    exit();
}

// Get cart count for logged-in users
$cartCount = 0;
if (isLoggedIn()) {
    $cartCount = getCartCount(getCurrentUserId());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' | ' . SITE_NAME : SITE_NAME; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/css/style.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/css/navbar.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/css/footer.css">
    <?php if (isset($extraCSS)): ?>
        <?php foreach ($extraCSS as $css): ?>
            <link rel="stylesheet" href="<?php echo SITE_URL; ?>/css/<?php echo $css; ?>">
        <?php endforeach; ?>
    <?php endif; ?>
    <script>
        const SITE_URL = '<?php echo SITE_URL; ?>';
    </script>
</head>
<body>
    <?php if (!$hideNavbar): ?>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-container">
            <!-- Logo -->
            <a href="<?php echo SITE_URL; ?>/index.php" class="nav-logo">
                <span class="logo-icon">🎓</span>
                <span class="logo-text">Campus Mart</span>
            </a>

            <!-- Navigation Links -->
            <ul class="nav-links">
                <li><a href="<?php echo SITE_URL; ?>/index.php" class="nav-link">Home</a></li>
                <li><a href="<?php echo SITE_URL; ?>/products.php" class="nav-link">Products</a></li>
                <li><a href="<?php echo SITE_URL; ?>/about.php" class="nav-link">About</a></li>
                <li><a href="<?php echo SITE_URL; ?>/contact.php" class="nav-link">Contact</a></li>
            </ul>

            <!-- Search Bar -->
            <div class="nav-search">
                <form action="<?php echo SITE_URL; ?>/products.php" method="GET" class="search-form">
                    <input type="text" name="search" placeholder="Search products..." class="search-input" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    <button type="submit" class="search-btn">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.35-4.35"></path>
                        </svg>
                    </button>
                </form>
            </div>

            <!-- Right Actions -->
            <div class="nav-actions">
                <!-- Cart -->
                <a href="<?php echo SITE_URL; ?>/cart.php" class="nav-cart">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                    <?php if ($cartCount > 0): ?>
                        <span class="cart-badge"><?php echo $cartCount; ?></span>
                    <?php endif; ?>
                </a>

                <!-- User Menu -->
                <?php if (isLoggedIn()): ?>
                    <div class="nav-user-menu">
                        <button class="nav-user-btn">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                            <span><?php echo getCurrentUserName(); ?></span>
                        </button>
                        <div class="user-dropdown">
                            <?php if (isAdmin()): ?>
                                <a href="<?php echo SITE_URL; ?>/admin/dashboard.php">Dashboard</a>
                            <?php endif; ?>
                            <a href="<?php echo SITE_URL; ?>/profile.php">Profile</a>
                            <a href="<?php echo SITE_URL; ?>/orders.php">My Orders</a>
                            <a href="<?php echo SITE_URL; ?>/logout.php" class="logout-link">Logout</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?php echo SITE_URL; ?>/login.php" class="nav-login-btn">Login</a>
                <?php endif; ?>
            </div>

            <!-- Mobile Hamburger -->
            <button class="nav-hamburger" id="navHamburger">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div class="mobile-menu" id="mobileMenu">
            <a href="<?php echo SITE_URL; ?>/index.php">Home</a>
            <a href="<?php echo SITE_URL; ?>/products.php">Products</a>
            <a href="<?php echo SITE_URL; ?>/about.php">About</a>
            <a href="<?php echo SITE_URL; ?>/contact.php">Contact</a>
            <a href="<?php echo SITE_URL; ?>/cart.php">Cart (<?php echo $cartCount; ?>)</a>
            <?php if (isLoggedIn()): ?>
                <?php if (isAdmin()): ?>
                    <a href="<?php echo SITE_URL; ?>/admin/dashboard.php">Dashboard</a>
                <?php endif; ?>
                <a href="<?php echo SITE_URL; ?>/profile.php">Profile</a>
                <a href="<?php echo SITE_URL; ?>/orders.php">My Orders</a>
                <a href="<?php echo SITE_URL; ?>/logout.php">Logout</a>
            <?php else: ?>
                <a href="<?php echo SITE_URL; ?>/login.php">Login</a>
                <a href="<?php echo SITE_URL; ?>/register.php">Register</a>
            <?php endif; ?>
        </div>
    </nav>
    <?php endif; ?>

    <!-- Main Content -->
    <main class="main-content <?php echo $hideNavbar ? 'no-navbar' : ''; ?>">
