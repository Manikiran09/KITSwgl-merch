<?php
// ============================================
// Campus Mart - Shopping Cart Page
// ============================================

$pageTitle = 'Shopping Cart';
$extraCSS = ['cards.css'];
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/session.php';

// Handle AJAX cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');

    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Please login first']);
        exit();
    }

    $action = $_POST['action'] ?? '';
    $userId = getCurrentUserId();

    switch ($action) {
        case 'add':
            $productId = (int)($_POST['product_id'] ?? 0);
            $quantity = (int)($_POST['quantity'] ?? 1);

            if ($productId > 0 && $quantity > 0) {
                $success = addToCart($userId, $productId, $quantity);
                $cartCount = getCartCount($userId);
                echo json_encode(['success' => $success, 'cart_count' => $cartCount, 'message' => $success ? 'Added to cart' : 'Failed to add']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid product']);
            }
            break;

        case 'update':
            $cartId = (int)($_POST['cart_id'] ?? 0);
            $quantity = (int)($_POST['quantity'] ?? 1);

            if ($cartId > 0) {
                $success = updateCartQuantity($cartId, $userId, $quantity);
                echo json_encode(['success' => $success]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid item']);
            }
            break;

        case 'remove':
            $cartId = (int)($_POST['cart_id'] ?? 0);

            if ($cartId > 0) {
                $success = removeFromCart($cartId, $userId);
                echo json_encode(['success' => $success]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid item']);
            }
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
    exit();
}

// Require login for viewing cart
requireLogin();

// Get cart items
$cartItems = getCartItems(getCurrentUserId());
$cartTotal = 0;
foreach ($cartItems as $item) {
    $cartTotal += $item['price'] * $item['quantity'];
}

$extraJS = ['cart.js'];
require_once __DIR__ . '/includes/header.php';
?>

<div class="cart-page">
    <h1>Shopping Cart</h1>

    <?php if (empty($cartItems)): ?>
        <div class="empty-state">
            <div class="empty-state-icon">🛒</div>
            <h3 class="empty-state-title">Your cart is empty</h3>
            <p class="empty-state-text">Looks like you haven't added anything yet</p>
            <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-primary">Continue Shopping</a>
        </div>
    <?php else: ?>
        <div class="cart-layout">
            <!-- Cart Items -->
            <div class="cart-items">
                <?php foreach ($cartItems as $item): ?>
                    <div class="cart-item">
                        <div class="cart-item-image">
                            <img src="<?php echo getProductImageUrl($item['image'], $item['category']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" style="width:80px;height:80px;object-fit:cover;border-radius:8px;">
                        </div>
                        <div class="cart-item-info">
                            <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                            <p><?php echo formatPrice($item['price']); ?> each</p>
                        </div>
                        <div class="quantity-controls">
                            <button class="qty-btn" data-cart-id="<?php echo $item['id']; ?>" data-action="decrease">−</button>
                            <span class="qty-value"><?php echo $item['quantity']; ?></span>
                            <button class="qty-btn" data-cart-id="<?php echo $item['id']; ?>" data-action="increase">+</button>
                        </div>
                        <div class="cart-item-price"><?php echo formatPrice($item['price'] * $item['quantity']); ?></div>
                        <button class="cart-remove-btn" data-cart-id="<?php echo $item['id']; ?>">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="3 6 5 6 21 6"></polyline>
                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                            </svg>
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Cart Summary -->
            <div class="cart-summary">
                <h2>Order Summary</h2>
                <div class="cart-summary-row">
                    <span>Subtotal (<?php echo count($cartItems); ?> items)</span>
                    <span><?php echo formatPrice($cartTotal); ?></span>
                </div>
                <div class="cart-summary-row">
                    <span>Delivery</span>
                    <span style="color:var(--success);">Free</span>
                </div>
                <div class="cart-summary-total">
                    <span>Total</span>
                    <span><?php echo formatPrice($cartTotal); ?></span>
                </div>
                <a href="<?php echo SITE_URL; ?>/checkout.php" class="btn btn-primary btn-block btn-lg">Proceed to Checkout</a>
                <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-outline btn-block" style="margin-top:10px;">Continue Shopping</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
