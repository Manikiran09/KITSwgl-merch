<?php
// ============================================
// Campus Mart - Database Connection
// ============================================
// Uses MySQLi with prepared statements for security

require_once __DIR__ . '/config.php';

// Create database connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8mb4 for full Unicode support
$conn->set_charset("utf8mb4");
?>
