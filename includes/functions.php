<?php
// ============================================
// Campus Mart - Utility Functions
// ============================================

require_once __DIR__ . '/db.php';

/**
 * Sanitize user input
 * @param string $data Input string
 * @return string Sanitized string
 */
function sanitize($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Get all products with optional filters
 * @param string $category Filter by category
 * @param string $search Search term
 * @param string $sort Sort order
 * @return array Products array
 */
function getProducts($category = '', $search = '', $sort = 'newest') {
    global $conn;

    $sql = "SELECT * FROM products WHERE 1=1";
    $params = [];
    $types = "";

    // Category filter
    if (!empty($category)) {
        $sql .= " AND category = ?";
        $params[] = $category;
        $types .= "s";
    }

    // Search filter
    if (!empty($search)) {
        $sql .= " AND (name LIKE ? OR description LIKE ? OR category LIKE ?)";
        $searchTerm = "%$search%";
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $types .= "sss";
    }

    // Sort order
    switch ($sort) {
        case 'price_low':
            $sql .= " ORDER BY price ASC";
            break;
        case 'price_high':
            $sql .= " ORDER BY price DESC";
            break;
        case 'name':
            $sql .= " ORDER BY name ASC";
            break;
        default:
            $sql .= " ORDER BY created_at DESC";
    }

    $stmt = $conn->prepare($sql);

    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $products = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    return $products;
}

/**
 * Get a single product by ID
 * @param int $id Product ID
 * @return array|null Product data or null
 */
function getProductById($id) {
    global $conn;

    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    $stmt->close();

    return $product;
}

/**
 * Get related products (same category, exclude current)
 * @param string $category Category name
 * @param int $excludeId Product ID to exclude
 * @param int $limit Number of products
 * @return array Products array
 */
function getRelatedProducts($category, $excludeId, $limit = 4) {
    global $conn;

    $stmt = $conn->prepare("SELECT * FROM products WHERE category = ? AND id != ? LIMIT ?");
    $stmt->bind_param("sii", $category, $excludeId, $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    $products = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    return $products;
}

/**
 * Get all unique categories
 * @return array Categories array
 */
function getCategories() {
    global $conn;

    $result = $conn->query("SELECT DISTINCT category FROM products ORDER BY category ASC");
    $categories = [];

    while ($row = $result->fetch_assoc()) {
        $categories[] = $row['category'];
    }

    return $categories;
}

/**
 * Get cart items for a user
 * @param int $userId User ID
 * @return array Cart items with product details
 */
function getCartItems($userId) {
    global $conn;

    $stmt = $conn->prepare("SELECT c.*, p.name, p.price, p.image, p.stock, p.category 
                            FROM cart c 
                            JOIN products p ON c.product_id = p.id 
                            WHERE c.user_id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $items = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    return $items;
}

/**
 * Get cart item count for a user
 * @param int $userId User ID
 * @return int Number of items in cart
 */
function getCartCount($userId) {
    global $conn;

    $stmt = $conn->prepare("SELECT SUM(quantity) as count FROM cart WHERE user_id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();

    return $row['count'] ?? 0;
}

/**
 * Add item to cart
 * @param int $userId User ID
 * @param int $productId Product ID
 * @param int $quantity Quantity
 * @return bool Success status
 */
function addToCart($userId, $productId, $quantity = 1) {
    global $conn;

    // Check if item already exists in cart
    $stmt = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
    $stmt->bind_param("ii", $userId, $productId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Update quantity
        $row = $result->fetch_assoc();
        $newQty = $row['quantity'] + $quantity;
        $stmt->close();

        $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
        $stmt->bind_param("ii", $newQty, $row['id']);
    } else {
        $stmt->close();
        $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
        $stmt->bind_param("iii", $userId, $productId, $quantity);
    }

    $success = $stmt->execute();
    $stmt->close();

    return $success;
}

/**
 * Update cart item quantity
 * @param int $cartId Cart item ID
 * @param int $userId User ID (for security)
 * @param int $quantity New quantity
 * @return bool Success status
 */
function updateCartQuantity($cartId, $userId, $quantity) {
    global $conn;

    if ($quantity <= 0) {
        return removeFromCart($cartId, $userId);
    }

    $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param("iii", $quantity, $cartId, $userId);
    $success = $stmt->execute();
    $stmt->close();

    return $success;
}

/**
 * Remove item from cart
 * @param int $cartId Cart item ID
 * @param int $userId User ID (for security)
 * @return bool Success status
 */
function removeFromCart($cartId, $userId) {
    global $conn;

    $stmt = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $cartId, $userId);
    $success = $stmt->execute();
    $stmt->close();

    return $success;
}

/**
 * Place an order
 * @param int $userId User ID
 * @param array $orderData Order details
 * @return array ['success' => bool, 'order_id' => int|null, 'message' => string]
 */
function placeOrder($userId, $orderData) {
    global $conn;

    // Get cart items
    $cartItems = getCartItems($userId);

    if (empty($cartItems)) {
        return ['success' => false, 'order_id' => null, 'message' => 'Cart is empty'];
    }

    // Calculate total
    $total = 0;
    foreach ($cartItems as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    // Start transaction
    $conn->begin_transaction();

    try {
        // Create order
        $stmt = $conn->prepare("INSERT INTO orders (user_id, total_price, address, city, state, pincode, phone, payment_method) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("idssssss", $userId, $total, $orderData['address'], $orderData['city'], $orderData['state'], $orderData['pincode'], $orderData['phone'], $orderData['payment_method']);
        $stmt->execute();
        $orderId = $conn->insert_id;
        $stmt->close();

        // Insert order items and update stock
        foreach ($cartItems as $item) {
            // Insert order item
            $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("iiid", $orderId, $item['product_id'], $item['quantity'], $item['price']);
            $stmt->execute();
            $stmt->close();

            // Update product stock
            $stmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
            $stmt->bind_param("ii", $item['quantity'], $item['product_id']);
            $stmt->execute();
            $stmt->close();
        }

        // Clear cart
        $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $stmt->close();

        // Commit transaction
        $conn->commit();

        return ['success' => true, 'order_id' => $orderId, 'message' => 'Order placed successfully'];
    } catch (Exception $e) {
        $conn->rollback();
        return ['success' => false, 'order_id' => null, 'message' => 'Order failed. Please try again.'];
    }
}

/**
 * Get orders for a user
 * @param int $userId User ID
 * @return array Orders array
 */
function getUserOrders($userId) {
    global $conn;

    $stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $orders = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    return $orders;
}

/**
 * Get order items for an order
 * @param int $orderId Order ID
 * @return array Order items with product details
 */
function getOrderItems($orderId) {
    global $conn;

    $stmt = $conn->prepare("SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
    $stmt->bind_param("i", $orderId);
    $stmt->execute();
    $result = $stmt->get_result();
    $items = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    return $items;
}

/**
 * Get user profile data
 * @param int $userId User ID
 * @return array|null User data
 */
function getUserProfile($userId) {
    global $conn;

    $stmt = $conn->prepare("SELECT id, name, registration_number, email, phone, created_at FROM users WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    return $user;
}

/**
 * Update user profile
 * @param int $userId User ID
 * @param array $data Profile data
 * @return bool Success status
 */
function updateUserProfile($userId, $data) {
    global $conn;

    $stmt = $conn->prepare("UPDATE users SET name = ?, phone = ? WHERE id = ?");
    $stmt->bind_param("ssi", $data['name'], $data['phone'], $userId);
    $success = $stmt->execute();
    $stmt->close();

    return $success;
}

/**
 * Format price with currency symbol
 * @param float $price Price value
 * @return string Formatted price
 */
function formatPrice($price) {
    return '₹' . number_format($price, 2);
}

/**
 * Generate star rating HTML
 * @param float $rating Rating value (1-5)
 * @return string HTML string
 */
function generateStarRating($rating = 4) {
    $html = '<div class="star-rating">';
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= $rating) {
            $html .= '<span class="star filled">★</span>';
        } else {
            $html .= '<span class="star">★</span>';
        }
    }
    $html .= '</div>';
    return $html;
}

/**
 * Upload product image
 * @param array $file $_FILES array element
 * @return array ['success' => bool, 'filename' => string|null, 'message' => string]
 */
function uploadProductImage($file) {
    // Check if file was uploaded
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'filename' => null, 'message' => 'File upload failed'];
    }

    // Check file size
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'filename' => null, 'message' => 'File too large. Max 5MB allowed.'];
    }

    // Check file type
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);

    if (!in_array($mimeType, ALLOWED_TYPES)) {
        return ['success' => false, 'filename' => null, 'message' => 'Invalid file type. Only JPG, PNG, WebP, and GIF allowed.'];
    }

    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('product_') . '.' . $extension;

    // Create upload directory if it doesn't exist
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }

    // Move file
    $destination = UPLOAD_DIR . $filename;
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => true, 'filename' => $filename, 'message' => 'Upload successful'];
    }

    return ['success' => false, 'filename' => null, 'message' => 'Failed to save file'];
}

/**
 * Get product image URL (local file if exists, otherwise fallback to premium Unsplash images)
 * @param string $imageName Image filename
 * @param string $category Product category
 * @return string Image URL
 */
function getProductImageUrl($imageName, $category = '') {
    // Check if local file exists
    $localPath = __DIR__ . '/../uploads/products/' . $imageName;
    if (!empty($imageName) && file_exists($localPath)) {
        return SITE_URL . '/uploads/products/' . $imageName;
    }

    // Fallback matching based on category
    $cat = strtolower(trim($category));
    switch ($cat) {
        case 'hoodies':
            return 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=400&h=400&q=80';
        case 't-shirts':
            return 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=400&h=400&q=80';
        case 'water bottles':
            return 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&w=400&h=400&q=80';
        case 'laptop sleeves':
            return 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?auto=format&fit=crop&w=400&h=400&q=80';
        case 'pendrives':
            return 'https://images.unsplash.com/photo-1590157143187-df5d2b781177?auto=format&fit=crop&w=400&h=400&q=80';
        case 'calculators':
            return 'https://images.unsplash.com/photo-1574607383476-f517f220d398?auto=format&fit=crop&w=400&h=400&q=80';
        case 'notebooks':
            return 'https://images.unsplash.com/photo-1531346878377-a5be20888e57?auto=format&fit=crop&w=400&h=400&q=80';
        case 'stationery':
            return 'https://images.unsplash.com/photo-1513542789411-b6a5d4f31634?auto=format&fit=crop&w=400&h=400&q=80';
        case 'id card holders':
            return 'https://images.unsplash.com/photo-1622737133809-d95047b9e673?auto=format&fit=crop&w=400&h=400&q=80';
        case 'backpacks':
            return 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=400&h=400&q=80';
        default:
            return 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=400&h=400&q=80';
    }
}
?>
