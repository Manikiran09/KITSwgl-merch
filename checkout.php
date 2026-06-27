<?php
// ============================================
// Campus Mart - Checkout Page
// ============================================

$pageTitle = 'Checkout';
$extraCSS = ['forms.css', 'cards.css'];
$extraJS = ['validation.js'];
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/session.php';

// Require login
requireLogin();

$userId = getCurrentUserId();
$cartItems = getCartItems($userId);

// Redirect if cart is empty
if (empty($cartItems)) {
    header('Location: ' . SITE_URL . '/cart.php');
    exit();
}

// Calculate total
$cartTotal = 0;
foreach ($cartItems as $item) {
    $cartTotal += $item['price'] * $item['quantity'];
}

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderData = [
        'address' => sanitize($_POST['address'] ?? ''),
        'city' => sanitize($_POST['city'] ?? ''),
        'state' => sanitize($_POST['state'] ?? ''),
        'pincode' => sanitize($_POST['pincode'] ?? ''),
        'phone' => sanitize($_POST['phone'] ?? ''),
        'payment_method' => 'Cash On Delivery'
    ];

    // Validate
    if (empty($orderData['address']) || empty($orderData['city']) || empty($orderData['state']) || empty($orderData['pincode']) || empty($orderData['phone'])) {
        $error = 'All fields are required';
    } elseif (!preg_match('/^\d{6}$/', $orderData['pincode'])) {
        $error = 'Enter a valid 6-digit pincode';
    } elseif (!preg_match('/^\d{10}$/', preg_replace('/\D/', '', $orderData['phone']))) {
        $error = 'Enter a valid 10-digit phone number';
    } else {
        $result = placeOrder($userId, $orderData);
        if ($result['success']) {
            // Redirect to success page
            header('Location: ' . SITE_URL . '/orders.php?success=1&order_id=' . $result['order_id']);
            exit();
        } else {
            $error = $result['message'];
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="checkout-page">
    <div class="section-header">
        <h2 class="section-title">Checkout</h2>
        <p class="section-subtitle">Complete your order</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error" style="max-width:1000px;margin:0 auto 20px;"><?php echo $error; ?></div>
    <?php endif; ?>

    <div class="checkout-container">
        <!-- Delivery Form -->
        <div class="checkout-form-section">
            <h2>Delivery Details</h2>
            <form id="checkoutForm" method="POST" action="">
                <div class="form-group">
                    <label for="address">Delivery Address</label>
                    <textarea id="address" name="address" class="form-control" placeholder="Enter your full address" rows="3" required><?php echo isset($orderData) ? htmlspecialchars($orderData['address']) : ''; ?></textarea>
                    <span class="form-error"></span>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="city">City</label>
                        <input type="text" id="city" name="city" class="form-control" placeholder="Enter city" value="<?php echo isset($orderData) ? htmlspecialchars($orderData['city']) : ''; ?>" required>
                        <span class="form-error"></span>
                    </div>
                    <div class="form-group">
                        <label for="state">State</label>
                        <input type="text" id="state" name="state" class="form-control" placeholder="Enter state" value="<?php echo isset($orderData) ? htmlspecialchars($orderData['state']) : ''; ?>" required>
                        <span class="form-error"></span>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="pincode">Pincode</label>
                        <input type="text" id="pincode" name="pincode" class="form-control" placeholder="6-digit pincode" value="<?php echo isset($orderData) ? htmlspecialchars($orderData['pincode']) : ''; ?>" required>
                        <span class="form-error"></span>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" class="form-control" placeholder="10-digit number" value="<?php echo isset($orderData) ? htmlspecialchars($orderData['phone']) : ''; ?>" required>
                        <span class="form-error"></span>
                    </div>
                </div>

                <div class="form-group">
                    <label>Payment Method</label>
                    <div style="padding:12px 16px;background:var(--background);border-radius:var(--radius-md);border:1.5px solid var(--border);">
                        <label style="display:flex;align-items:center;gap:10px;cursor:pointer;">
                            <input type="radio" name="payment_method" value="Cash On Delivery" checked>
                            <span style="font-weight:500;">💵 Cash On Delivery</span>
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-lg">Place Order</button>
            </form>
        </div>

        <!-- Order Summary -->
        <div class="order-summary-card">
            <h2>Order Summary</h2>
            <?php foreach ($cartItems as $item): ?>
                <div class="summary-item">
                    <span><?php echo htmlspecialchars($item['name']); ?> × <?php echo $item['quantity']; ?></span>
                    <span><?php echo formatPrice($item['price'] * $item['quantity']); ?></span>
                </div>
            <?php endforeach; ?>
            <div class="summary-item">
                <span>Delivery</span>
                <span style="color:var(--success);">Free</span>
            </div>
            <div class="summary-item total">
                <span>Total</span>
                <span><?php echo formatPrice($cartTotal); ?></span>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
