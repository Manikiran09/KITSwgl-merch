<?php
// ============================================
// Campus Mart - Edit Product (Admin)
// ============================================

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

// Require admin access
requireAdmin();

// Get product ID
$productId = (int)($_GET['id'] ?? 0);
if ($productId <= 0) {
    header('Location: ' . SITE_URL . '/admin/products.php');
    exit();
}

// Get product data
$product = getProductById($productId);
if (!$product) {
    header('Location: ' . SITE_URL . '/admin/products.php?error=Product not found');
    exit();
}

$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $category = sanitize($_POST['category'] ?? '');
    $stock = (int)($_POST['stock'] ?? 0);
    $image = $product['image']; // Keep existing image

    // Validate
    if (empty($name) || empty($category) || $price <= 0) {
        $error = 'Product name, category, and valid price are required';
    } else {
        // Handle new image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = uploadProductImage($_FILES['image']);
            if ($uploadResult['success']) {
                // Delete old image
                if ($product['image'] && file_exists(UPLOAD_DIR . $product['image'])) {
                    unlink(UPLOAD_DIR . $product['image']);
                }
                $image = $uploadResult['filename'];
            } else {
                $error = $uploadResult['message'];
            }
        }

        if (empty($error)) {
            $stmt = $conn->prepare("UPDATE products SET name = ?, description = ?, price = ?, category = ?, stock = ?, image = ? WHERE id = ?");
            $stmt->bind_param("ssdsisi", $name, $description, $price, $category, $stock, $image, $productId);

            if ($stmt->execute()) {
                $stmt->close();
                header('Location: ' . SITE_URL . '/admin/products.php?success=Product updated successfully');
                exit();
            } else {
                $error = 'Failed to update product';
            }
            $stmt->close();
        }
    }
}

$categories = getCategories();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product | Campus Mart Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/css/style.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/css/dashboard.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/css/forms.css">
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="admin-sidebar-logo">
                <span>🎓</span>
                <span>Campus Mart</span>
            </div>
            <nav class="admin-nav">
                <a href="<?php echo SITE_URL; ?>/admin/dashboard.php" class="admin-nav-link">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                    Dashboard
                </a>
                <a href="<?php echo SITE_URL; ?>/admin/products.php" class="admin-nav-link active">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                    Products
                </a>
                <a href="<?php echo SITE_URL; ?>/admin/orders.php" class="admin-nav-link">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                    Orders
                </a>
                <a href="<?php echo SITE_URL; ?>/admin/customers.php" class="admin-nav-link">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg>
                    Customers
                </a>
                <a href="<?php echo SITE_URL; ?>/logout.php" class="admin-nav-link" style="margin-top:20px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                    Logout
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="admin-main">
            <div class="admin-header">
                <h1>Edit Product</h1>
                <a href="<?php echo SITE_URL; ?>/admin/products.php" class="btn btn-outline">← Back to Products</a>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="admin-form-page">
                <div class="admin-form-card">
                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="name">Product Name *</label>
                            <input type="text" id="name" name="name" class="form-control" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea id="description" name="description" class="form-control" rows="4"><?php echo htmlspecialchars($product['description']); ?></textarea>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="price">Price (₹) *</label>
                                <input type="number" id="price" name="price" class="form-control" step="0.01" min="0" value="<?php echo $product['price']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="stock">Stock Quantity *</label>
                                <input type="number" id="stock" name="stock" class="form-control" min="0" value="<?php echo $product['stock']; ?>" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="category">Category *</label>
                            <select id="category" name="category" class="form-control" required>
                                <option value="Hoodies" <?php echo $product['category'] === 'Hoodies' ? 'selected' : ''; ?>>Hoodies</option>
                                <option value="T-Shirts" <?php echo $product['category'] === 'T-Shirts' ? 'selected' : ''; ?>>T-Shirts</option>
                                <option value="Water Bottles" <?php echo $product['category'] === 'Water Bottles' ? 'selected' : ''; ?>>Water Bottles</option>
                                <option value="Laptop Sleeves" <?php echo $product['category'] === 'Laptop Sleeves' ? 'selected' : ''; ?>>Laptop Sleeves</option>
                                <option value="Pendrives" <?php echo $product['category'] === 'Pendrives' ? 'selected' : ''; ?>>Pendrives</option>
                                <option value="Calculators" <?php echo $product['category'] === 'Calculators' ? 'selected' : ''; ?>>Calculators</option>
                                <option value="Notebooks" <?php echo $product['category'] === 'Notebooks' ? 'selected' : ''; ?>>Notebooks</option>
                                <option value="Stationery" <?php echo $product['category'] === 'Stationery' ? 'selected' : ''; ?>>Stationery</option>
                                <option value="ID Card Holders" <?php echo $product['category'] === 'ID Card Holders' ? 'selected' : ''; ?>>ID Card Holders</option>
                                <option value="Backpacks" <?php echo $product['category'] === 'Backpacks' ? 'selected' : ''; ?>>Backpacks</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="image">Product Image</label>
                            <?php if ($product['image']): ?>
                                <div style="margin-bottom:10px;">
                                    <p style="font-size:0.85rem;color:var(--muted);margin-bottom:5px;">Current image:</p>
                                    <img src="<?php echo getProductImageUrl($product['image'], $product['category']); ?>" class="image-preview" alt="Current">
                                </div>
                            <?php endif; ?>
                            <input type="file" id="image" name="image" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif">
                            <small style="color:var(--muted);font-size:0.8rem;">Leave empty to keep current image. Max 5MB.</small>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg">Update Product</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
