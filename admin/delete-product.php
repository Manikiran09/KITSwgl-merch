<?php
// ============================================
// Campus Mart - Delete Product (Admin)
// ============================================

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/session.php';

// Require admin access
requireAdmin();

$productId = (int)($_GET['id'] ?? 0);

if ($productId <= 0) {
    header('Location: ' . SITE_URL . '/admin/products.php?error=Invalid product');
    exit();
}

// Get product image to delete
$stmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
$stmt->bind_param("i", $productId);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();

if (!$product) {
    header('Location: ' . SITE_URL . '/admin/products.php?error=Product not found');
    exit();
}

// Delete product image if exists
if ($product['image']) {
    $imagePath = __DIR__ . '/../uploads/products/' . $product['image'];
    if (file_exists($imagePath)) {
        unlink($imagePath);
    }
}

// Delete product from database
$stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
$stmt->bind_param("i", $productId);

if ($stmt->execute()) {
    $stmt->close();
    header('Location: ' . SITE_URL . '/admin/products.php?success=Product deleted successfully');
} else {
    $stmt->close();
    header('Location: ' . SITE_URL . '/admin/products.php?error=Failed to delete product');
}
exit();
?>
