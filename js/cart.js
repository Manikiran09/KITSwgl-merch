// ============================================
// Campus Mart - Cart JavaScript
// ============================================

document.addEventListener('DOMContentLoaded', function () {

    // ---- Add to Cart (from product listing/detail pages) ----
    document.querySelectorAll('.add-to-cart-btn').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();

            var productId = this.getAttribute('data-product-id');
            var quantity = 1;

            // Check if there's a quantity input on the page
            var qtyInput = document.getElementById('productQuantity');
            if (qtyInput) {
                quantity = parseInt(qtyInput.value) || 1;
            }

            // Send AJAX request
            addToCart(productId, quantity, this);
        });
    });

    // ---- Quantity Controls (Cart Page) ----
    document.querySelectorAll('.qty-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var cartId = this.getAttribute('data-cart-id');
            var action = this.getAttribute('data-action');
            var qtyDisplay = this.parentElement.querySelector('.qty-value');
            var currentQty = parseInt(qtyDisplay.textContent);

            var newQty = action === 'increase' ? currentQty + 1 : currentQty - 1;

            if (newQty < 1) {
                // Remove item if quantity is 0
                if (confirm('Remove this item from cart?')) {
                    removeFromCart(cartId);
                }
                return;
            }

            updateCartQuantity(cartId, newQty, qtyDisplay);
        });
    });

    // ---- Remove from Cart ----
    document.querySelectorAll('.cart-remove-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var cartId = this.getAttribute('data-cart-id');
            if (confirm('Remove this item from cart?')) {
                removeFromCart(cartId);
            }
        });
    });

    // ---- Quantity selector on product detail page ----
    var qtyMinus = document.getElementById('qtyMinus');
    var qtyPlus = document.getElementById('qtyPlus');
    var qtyInput = document.getElementById('productQuantity');

    if (qtyMinus && qtyPlus && qtyInput) {
        qtyMinus.addEventListener('click', function () {
            var val = parseInt(qtyInput.value) || 1;
            if (val > 1) {
                qtyInput.value = val - 1;
            }
        });

        qtyPlus.addEventListener('click', function () {
            var val = parseInt(qtyInput.value) || 1;
            var max = parseInt(qtyInput.getAttribute('max')) || 99;
            if (val < max) {
                qtyInput.value = val + 1;
            }
        });
    }
});

/**
 * Add item to cart via AJAX
 */
function addToCart(productId, quantity, buttonElement) {
    var formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', quantity);
    formData.append('action', 'add');

    // Show loading state
    var originalText = buttonElement.textContent;
    buttonElement.textContent = 'Adding...';
    buttonElement.disabled = true;

    fetch(SITE_URL + '/cart.php', {
        method: 'POST',
        body: formData
    })
    .then(function (response) {
        return response.json();
    })
    .then(function (data) {
        if (data.success) {
            buttonElement.textContent = 'Added ✓';
            buttonElement.style.background = '#10B981';

            // Update cart badge
            var badge = document.querySelector('.cart-badge');
            if (badge) {
                badge.textContent = data.cart_count;
            } else {
                // Create badge if it doesn't exist
                var cartIcon = document.querySelector('.nav-cart');
                if (cartIcon) {
                    var newBadge = document.createElement('span');
                    newBadge.className = 'cart-badge';
                    newBadge.textContent = data.cart_count;
                    cartIcon.appendChild(newBadge);
                }
            }

            setTimeout(function () {
                buttonElement.textContent = originalText;
                buttonElement.style.background = '';
                buttonElement.disabled = false;
            }, 2000);
        } else {
            buttonElement.textContent = data.message || 'Error';
            buttonElement.style.background = '#EF4444';
            setTimeout(function () {
                buttonElement.textContent = originalText;
                buttonElement.style.background = '';
                buttonElement.disabled = false;
            }, 2000);
        }
    })
    .catch(function (error) {
        buttonElement.textContent = 'Error';
        setTimeout(function () {
            buttonElement.textContent = originalText;
            buttonElement.disabled = false;
        }, 2000);
    });
}

/**
 * Update cart item quantity
 */
function updateCartQuantity(cartId, newQty, qtyDisplay) {
    var formData = new FormData();
    formData.append('cart_id', cartId);
    formData.append('quantity', newQty);
    formData.append('action', 'update');

    fetch(SITE_URL + '/cart.php', {
        method: 'POST',
        body: formData
    })
    .then(function (response) {
        return response.json();
    })
    .then(function (data) {
        if (data.success) {
            qtyDisplay.textContent = newQty;
            // Reload page to update totals
            window.location.reload();
        }
    })
    .catch(function (error) {
        console.error('Error updating cart:', error);
    });
}

/**
 * Remove item from cart
 */
function removeFromCart(cartId) {
    var formData = new FormData();
    formData.append('cart_id', cartId);
    formData.append('action', 'remove');

    fetch(SITE_URL + '/cart.php', {
        method: 'POST',
        body: formData
    })
    .then(function (response) {
        return response.json();
    })
    .then(function (data) {
        if (data.success) {
            window.location.reload();
        }
    })
    .catch(function (error) {
        console.error('Error removing from cart:', error);
    });
}
