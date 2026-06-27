<?php
// ============================================
// Campus Mart - Configuration File
// ============================================
// Update these values based on your XAMPP setup

// Database Configuration
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', ''); // Enter your MySQL password here
define('DB_NAME', 'campusmart');
define('DB_PORT', 3307);

// Site Configuration
define('SITE_NAME', 'Campus Mart');
define('SITE_URL', 'http://localhost:8000');

// Upload Configuration
define('UPLOAD_DIR', __DIR__ . '/../uploads/products/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_TYPES', ['image/jpeg', 'image/png', 'image/webp', 'image/gif']);

// Admin Registration Configuration
define('ADMIN_SECRET_KEY', 'campus_admin_secret');
?>
