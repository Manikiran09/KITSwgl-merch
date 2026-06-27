<?php
// ============================================
// Campus Mart - Landing Page (Home)
// ============================================

$pageTitle = 'Home';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

// Get featured products (latest 8)
$featuredProducts = getProducts('', '', 'newest');
$featuredProducts = array_slice($featuredProducts, 0, 8);

// Get categories
$categories = getCategories();

// Category icons mapping
$categoryIcons = [
    'Hoodies' => '🧥',
    'T-Shirts' => '👕',
    'Water Bottles' => '🧴',
    'Laptop Sleeves' => '💻',
    'Pendrives' => '💾',
    'Calculators' => '🔢',
    'Notebooks' => '📓',
    'Stationery' => '✏️',
    'ID Card Holders' => '🪪',
    'Backpacks' => '🎒'
];

require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <h1 class="hero-title">Your Campus, Your Style</h1>
        <p class="hero-subtitle">Shop the best college essentials — hoodies, stationery, tech accessories, and more. Made for students, by students.</p>
        <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-accent btn-lg">Shop Now</a>
    </div>
</section>

<!-- Categories Section -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Shop by Category</h2>
            <p class="section-subtitle">Find exactly what you need for campus life</p>
        </div>
        <div class="categories-grid">
            <?php foreach ($categories as $cat): ?>
                <a href="<?php echo SITE_URL; ?>/products.php?category=<?php echo urlencode($cat); ?>" class="category-card">
                    <div class="category-icon"><?php echo $categoryIcons[$cat] ?? '📦'; ?></div>
                    <div class="category-name"><?php echo htmlspecialchars($cat); ?></div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="section" style="background: #fff;">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Featured Products</h2>
            <p class="section-subtitle">Trending picks loved by students</p>
        </div>
        <div class="products-grid">
            <?php foreach ($featuredProducts as $product): ?>
                <div class="product-card">
                    <div class="product-card-image">
                        <img src="<?php echo getProductImageUrl($product['image'], $product['category']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    </div>
                    <div class="product-card-body">
                        <span class="product-card-category"><?php echo htmlspecialchars($product['category']); ?></span>
                        <h3 class="product-card-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <?php echo generateStarRating(4); ?>
                        <div class="product-card-price"><?php echo formatPrice($product['price']); ?></div>
                        <?php if ($product['stock'] > 0): ?>
                            <span class="stock-badge in-stock">In Stock</span>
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
        <div style="text-align:center; margin-top:40px;">
            <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-secondary">View All Products</a>
        </div>
    </div>
</section>

<!-- Why Campus Mart Section -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Why Campus Mart?</h2>
            <p class="section-subtitle">Everything you need for college life in one place</p>
        </div>
        <div class="categories-grid" style="grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));">
            <div class="category-card">
                <div class="category-icon">🚀</div>
                <div class="category-name">Fast Delivery</div>
                <p style="color:var(--muted);font-size:0.85rem;margin-top:8px;">Get your orders delivered right to your campus</p>
            </div>
            <div class="category-card">
                <div class="category-icon">💰</div>
                <div class="category-name">Student Prices</div>
                <p style="color:var(--muted);font-size:0.85rem;margin-top:8px;">Affordable prices made for student budgets</p>
            </div>
            <div class="category-card">
                <div class="category-icon">✅</div>
                <div class="category-name">Quality Products</div>
                <p style="color:var(--muted);font-size:0.85rem;margin-top:8px;">Curated selection of premium college essentials</p>
            </div>
            <div class="category-card">
                <div class="category-icon">🎓</div>
                <div class="category-name">Made for Students</div>
                <p style="color:var(--muted);font-size:0.85rem;margin-top:8px;">Designed with campus life in mind</p>
            </div>
        </div>
    </div>
</section>

<script src="<?php echo SITE_URL; ?>/js/cart.js"></script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
