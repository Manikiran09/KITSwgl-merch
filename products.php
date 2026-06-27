<?php
// ============================================
// Campus Mart - Products Listing Page
// ============================================

$pageTitle = 'Products';
$extraCSS = ['forms.css'];
$extraJS = ['search.js', 'cart.js'];
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

// Get filters from URL
$category = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';
$sort = $_GET['sort'] ?? 'newest';

// Get products with filters
$products = getProducts($category, $search, $sort);

// Get all categories for filter
$categories = getCategories();

require_once __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container">
        <!-- Page Header -->
        <div class="section-header">
            <h2 class="section-title">
                <?php if ($category): ?>
                    <?php echo htmlspecialchars($category); ?>
                <?php elseif ($search): ?>
                    Search: "<?php echo htmlspecialchars($search); ?>"
                <?php else: ?>
                    All Products
                <?php endif; ?>
            </h2>
            <p class="section-subtitle"><?php echo count($products); ?> products found</p>
        </div>

        <!-- Filters -->
        <div style="display:flex; gap:16px; margin-bottom:30px; flex-wrap:wrap; align-items:center;">
            <!-- Search -->
            <input type="text" id="liveSearch" class="form-control" placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>" style="max-width:250px;">

            <!-- Category Filter -->
            <select id="categoryFilter" class="form-control" style="max-width:200px;">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo $category === $cat ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cat); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <!-- Sort Filter -->
            <select id="sortFilter" class="form-control" style="max-width:180px;">
                <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Newest First</option>
                <option value="price_low" <?php echo $sort === 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                <option value="price_high" <?php echo $sort === 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                <option value="name" <?php echo $sort === 'name' ? 'selected' : ''; ?>>Name: A-Z</option>
            </select>
        </div>

        <!-- Products Grid -->
        <?php if (empty($products)): ?>
            <div class="empty-state">
                <div class="empty-state-icon">🔍</div>
                <h3 class="empty-state-title">No products found</h3>
                <p class="empty-state-text">Try adjusting your filters or search terms</p>
                <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-primary">View All Products</a>
            </div>
        <?php else: ?>
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <div class="product-card-image">
                            <img src="<?php echo getProductImageUrl($product['image'], $product['category']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        </div>
                        <div class="product-card-body">
                            <span class="product-card-category"><?php echo htmlspecialchars($product['category']); ?></span>
                            <h3 class="product-card-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <?php echo generateStarRating(4); ?>
                            <div class="product-card-price"><?php echo formatPrice($product['price']); ?></div>
                            <?php if ($product['stock'] > 10): ?>
                                <span class="stock-badge in-stock">In Stock</span>
                            <?php elseif ($product['stock'] > 0): ?>
                                <span class="stock-badge low-stock">Only <?php echo $product['stock']; ?> left</span>
                            <?php else: ?>
                                <span class="stock-badge out-of-stock">Out of Stock</span>
                            <?php endif; ?>
                            <div class="product-card-footer">
                                <a href="<?php echo SITE_URL; ?>/product.php?id=<?php echo $product['id']; ?>" class="btn btn-outline btn-sm">View</a>
                                <?php if ($product['stock'] > 0): ?>
                                    <button class="btn btn-primary btn-sm add-to-cart-btn" data-product-id="<?php echo $product['id']; ?>">Add to Cart</button>
                                <?php else: ?>
                                    <button class="btn btn-sm" disabled style="background:#e5e7eb;color:#6b7280;">Sold Out</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
