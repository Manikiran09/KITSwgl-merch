<?php
// ============================================
// Campus Mart - Order History Page
// ============================================

$pageTitle = 'My Orders';
$extraCSS = ['cards.css'];
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/session.php';

// Require login
requireLogin();

$userId = getCurrentUserId();
$orders = getUserOrders($userId);

// Check for success message
$orderSuccess = isset($_GET['success']) && $_GET['success'] == 1;
$newOrderId = $_GET['order_id'] ?? '';

require_once __DIR__ . '/includes/header.php';
?>

<div class="orders-page">
    <h1>My Orders</h1>

    <?php if ($orderSuccess): ?>
        <div class="alert alert-success">
            🎉 Order #<?php echo htmlspecialchars($newOrderId); ?> placed successfully! Your order is being processed.
        </div>
    <?php endif; ?>

    <?php if (empty($orders)): ?>
        <div class="empty-state">
            <div class="empty-state-icon">📦</div>
            <h3 class="empty-state-title">No orders yet</h3>
            <p class="empty-state-text">Start shopping to see your orders here</p>
            <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-primary">Shop Now</a>
        </div>
    <?php else: ?>
        <?php foreach ($orders as $order): ?>
            <?php $orderItems = getOrderItems($order['id']); ?>
            <div class="order-card">
                <div class="order-card-header">
                    <div>
                        <span class="order-id">Order #<?php echo $order['id']; ?></span>
                        <span class="order-date"> • <?php echo date('d M Y', strtotime($order['created_at'])); ?></span>
                    </div>
                    <span class="order-status <?php echo strtolower($order['status']); ?>">
                        <?php echo $order['status']; ?>
                    </span>
                </div>
                <div class="order-card-body">
                    <?php foreach ($orderItems as $item): ?>
                        <div class="order-item-row">
                            <span><?php echo htmlspecialchars($item['name']); ?> × <?php echo $item['quantity']; ?></span>
                            <span><?php echo formatPrice($item['price'] * $item['quantity']); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="order-card-footer">
                    <span style="font-size:0.85rem;color:var(--muted);">
                        <?php echo $order['payment_method']; ?> • <?php echo $order['city']; ?>, <?php echo $order['state']; ?>
                    </span>
                    <span class="order-total"><?php echo formatPrice($order['total_price']); ?></span>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
