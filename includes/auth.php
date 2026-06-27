<?php
// ============================================
// Campus Mart - Authentication Functions
// ============================================

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/session.php';

/**
 * Register a new user
 * @param string $name Full name
 * @param string $reg_number Registration number
 * @param string $email Email address
 * @param string $phone Phone number
 * @param string $password Plain text password
 * @return array ['success' => bool, 'message' => string]
 */
function registerUser($name, $reg_number, $email, $phone, $password) {
    global $conn;

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $stmt->close();
        return ['success' => false, 'message' => 'Email already registered'];
    }
    $stmt->close();

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert user
    $stmt = $conn->prepare("INSERT INTO users (name, registration_number, email, phone, password, role) VALUES (?, ?, ?, ?, ?, 'customer')");
    $stmt->bind_param("sssss", $name, $reg_number, $email, $phone, $hashed_password);

    if ($stmt->execute()) {
        $stmt->close();
        return ['success' => true, 'message' => 'Registration successful'];
    } else {
        $stmt->close();
        return ['success' => false, 'message' => 'Registration failed. Please try again.'];
    }
}

/**
 * Login a user
 * @param string $email Email address
 * @param string $password Plain text password
 * @return array ['success' => bool, 'message' => string, 'role' => string|null]
 */
function loginUser($email, $password) {
    global $conn;

    $stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        $stmt->close();
        return ['success' => false, 'message' => 'Invalid email or password', 'role' => null];
    }

    $user = $result->fetch_assoc();
    $stmt->close();

    // Verify password
    if (!password_verify($password, $user['password'])) {
        return ['success' => false, 'message' => 'Invalid email or password', 'role' => null];
    }

    // Set session variables
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['role'] = $user['role'];

    return ['success' => true, 'message' => 'Login successful', 'role' => $user['role']];
}

/**
 * Register a new admin user
 * @param string $name Full name
 * @param string $reg_number Registration number
 * @param string $email Email address
 * @param string $phone Phone number
 * @param string $password Plain text password
 * @param string $secret_key Admin secret key
 * @return array ['success' => bool, 'message' => string]
 */
function registerAdminUser($name, $reg_number, $email, $phone, $password, $secret_key) {
    global $conn;

    // Validate secret key
    if ($secret_key !== ADMIN_SECRET_KEY) {
        return ['success' => false, 'message' => 'Invalid Admin Secret Key'];
    }

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $stmt->close();
        return ['success' => false, 'message' => 'Email already registered'];
    }
    $stmt->close();

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert admin user
    $stmt = $conn->prepare("INSERT INTO users (name, registration_number, email, phone, password, role) VALUES (?, ?, ?, ?, ?, 'admin')");
    $stmt->bind_param("sssss", $name, $reg_number, $email, $phone, $hashed_password);

    if ($stmt->execute()) {
        $stmt->close();
        return ['success' => true, 'message' => 'Admin registration successful'];
    } else {
        $stmt->close();
        return ['success' => false, 'message' => 'Registration failed. Please try again.'];
    }
}

/**
 * Logout the current user
 */
function logoutUser() {
    session_unset();
    session_destroy();
}
?>
