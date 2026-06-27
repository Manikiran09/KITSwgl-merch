<?php
// ============================================
// Campus Mart - Product Detail Page
// ============================================

$extraCSS = ['cards.css'];
$extraJS = ['cart.js'];
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

// Get product ID
$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($productId <= 0) {
    header('Location: ' . SITE_URL . '/products.php');
    exit();
}

// Get product details
$product = getProductById($productId);

if (!$product) {
    header('Location: ' . SITE_URL . '/products.php');
    exit();
}

$pageTitle = $product['name'];

// Get related products
$relatedProducts = getRelatedProducts($product['category'], $product['id'], 4);

require_once __DIR__ . '/includes/header.php';
?>

<div class="product-detail-page">
    <!-- Product Detail -->
    <div class="product-detail">
        <div class="product-detail-image">
            <img src="<?php echo getProductImageUrl($product['image'], $product['category']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
        </div>

        <div class="product-detail-info">
            <span class="product-detail-category"><?php echo htmlspecialchars($product['category']); ?></span>
            <h1><?php echo htmlspecialchars($product['name']); ?></h1>
            <?php echo generateStarRating(4); ?>
            <div class="product-detail-price"><?php echo formatPrice($product['price']); ?></div>
            <p class="product-detail-description"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>

            <div class="product-detail-stock">
                <?php if ($product['stock'] > 10): ?>
                    <span class="stock-badge in-stock">✓ In Stock (<?php echo $product['stock']; ?> available)</span>
                <?php elseif ($product['stock'] > 0): ?>
                    <span class="stock-badge low-stock">⚠ Only <?php echo $product['stock']; ?> left!</span>
                <?php else: ?>
                    <span class="stock-badge out-of-stock">✕ Out of Stock</span>
                <?php endif; ?>
            </div>

            <?php if ($product['stock'] > 0): ?>
                <div class="product-detail-actions">
                    <div class="quantity-controls">
                        <button class="qty-btn" id="qtyMinus">−</button>
                        <input type="number" id="productQuantity" value="1" min="1" max="<?php echo $product['stock']; ?>" class="qty-value" style="width:50px;text-align:center;border:1.5px solid var(--border);border-radius:8px;padding:6px;">
                        <button class="qty-btn" id="qtyPlus">+</button>
                    </div>
                    <button class="btn btn-primary btn-lg add-to-cart-btn" data-product-id="<?php echo $product['id']; ?>">Add to Cart</button>
                </div>
            <?php else: ?>
                <button class="btn btn-lg" disabled style="background:#e5e7eb;color:#6b7280;">Out of Stock</button>
            <?php endif; ?>
        </div>
    </div>

    <!-- Related Products -->
    <?php if (!empty($relatedProducts)): ?>
        <section class="section" style="padding-top:0;">
            <div class="section-header" style="text-align:left;">
                <h2 class="section-title" style="font-size:1.4rem;">Related Products</h2>
            </div>
            <div class="products-grid">
                <?php foreach ($relatedProducts as $rProduct): ?>
                    <div class="product-card">
                        <div class="product-card-image">
                            <img src="<?php echo getProductImageUrl($rProduct['image'], $rProduct['category']); ?>" alt="<?php echo htmlspecialchars($rProduct['name']); ?>">
                        </div>
                        <div class="product-card-body">
                            <span class="product-card-category"><?php echo htmlspecialchars($rProduct['category']); ?></span>
                            <h3 class="product-card-name"><?php echo htmlspecialchars($rProduct['name']); ?></h3>
                            <div class="product-card-price"><?php echo formatPrice($rProduct['price']); ?></div>
                            <div class="product-card-footer">
                                <a href="<?php echo SITE_URL; ?>/product.php?id=<?php echo $rProduct['id']; ?>" class="btn btn-outline btn-sm">View</a>
                                <button class="btn btn-primary btn-sm add-to-cart-btn" data-product-id="<?php echo $rProduct['id']; ?>">Add to Cart</button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
