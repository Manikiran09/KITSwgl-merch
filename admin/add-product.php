<?php
// ============================================
// Campus Mart - Add Product (Admin)
// ============================================

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

// Require admin access
requireAdmin();

$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $category = sanitize($_POST['category'] ?? '');
    $stock = (int)($_POST['stock'] ?? 0);
    $image = null;

    // Validate
    if (empty($name) || empty($category) || $price <= 0) {
        $error = 'Product name, category, and valid price are required';
    } else {
        // Handle image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = uploadProductImage($_FILES['image']);
            if ($uploadResult['success']) {
                $image = $uploadResult['filename'];
            } else {
                $error = $uploadResult['message'];
            }
        }

        if (empty($error)) {
            $stmt = $conn->prepare("INSERT INTO products (name, description, price, category, stock, image) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssdsis", $name, $description, $price, $category, $stock, $image);

            if ($stmt->execute()) {
                $stmt->close();
                header('Location: ' . SITE_URL . '/admin/products.php?success=Product added successfully');
                exit();
            } else {
                $error = 'Failed to add product';
            }
            $stmt->close();
        }
    }
}

// Get existing categories for dropdown
$categories = getCategories();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product | Campus Mart Admin</title>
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
                <h1>Add Product</h1>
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
                            <input type="text" id="name" name="name" class="form-control" placeholder="Enter product name" value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea id="description" name="description" class="form-control" placeholder="Enter product description" rows="4"><?php echo isset($description) ? htmlspecialchars($description) : ''; ?></textarea>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="price">Price (₹) *</label>
                                <input type="number" id="price" name="price" class="form-control" step="0.01" min="0" placeholder="0.00" value="<?php echo isset($price) ? $price : ''; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="stock">Stock Quantity *</label>
                                <input type="number" id="stock" name="stock" class="form-control" min="0" placeholder="0" value="<?php echo isset($stock) ? $stock : ''; ?>" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="category">Category *</label>
                            <select id="category" name="category" class="form-control" required>
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo (isset($category) && $category === $cat) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat); ?>
                                    </option>
                                <?php endforeach; ?>
                                <option value="Hoodies">Hoodies</option>
                                <option value="T-Shirts">T-Shirts</option>
                                <option value="Water Bottles">Water Bottles</option>
                                <option value="Laptop Sleeves">Laptop Sleeves</option>
                                <option value="Pendrives">Pendrives</option>
                                <option value="Calculators">Calculators</option>
                                <option value="Notebooks">Notebooks</option>
                                <option value="Stationery">Stationery</option>
                                <option value="ID Card Holders">ID Card Holders</option>
                                <option value="Backpacks">Backpacks</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="image">Product Image</label>
                            <input type="file" id="image" name="image" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif">
                            <small style="color:var(--muted);font-size:0.8rem;">Max 5MB. Accepted: JPG, PNG, WebP, GIF</small>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg">Add Product</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
