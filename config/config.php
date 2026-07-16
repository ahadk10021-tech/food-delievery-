<?php
/**
 * ============================================================
 * MAIN CONFIGURATION FILE
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 * This file must be included at the top of every PHP page.
 * It sets up sessions, constants, security, and helper functions.
 * ============================================================
 */

// Define access constant to prevent direct file access
define('FOODIE_ACCESS', true);

// ============================================================
// ERROR REPORTING (Disable in production)
// ============================================================
define('DEBUG_MODE', true);

if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// ============================================================
// TIMEZONE
// ============================================================
date_default_timezone_set('Asia/Karachi');

// ============================================================
// SITE CONSTANTS
// ============================================================
define('SITE_NAME', 'Foodie3D');
define('SITE_TAGLINE', 'Premium Food Ordering Experience');
define('SITE_URL', 'http://localhost/foodie3d');
define('SITE_EMAIL', 'hello@foodie3d.com');

// Path constants
define('ROOT_PATH', realpath(dirname(__FILE__) . '/..'));
define('INCLUDES_PATH', ROOT_PATH . '/includes');
define('UPLOADS_PATH', ROOT_PATH . '/uploads');
define('ASSETS_URL', SITE_URL . '/assets');
define('UPLOADS_URL', SITE_URL . '/uploads');

// Pagination
define('ITEMS_PER_PAGE', 12);
define('ADMIN_ITEMS_PER_PAGE', 20);

// Pricing
define('TAX_RATE', 8); // 8% tax
define('DELIVERY_FEE', 150); // PKR
define('FREE_DELIVERY_MIN', 2000); // Free delivery above this amount
define('MIN_ORDER_AMOUNT', 300); // Minimum order amount
define('CURRENCY_SYMBOL', '₨');
define('CURRENCY_CODE', 'PKR');

// Upload settings
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
define('ALLOWED_IMAGE_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);

// ============================================================
// INCLUDE DATABASE
// ============================================================
require_once __DIR__ . '/database.php';

// ============================================================
// SESSION CONFIGURATION
// ============================================================
// Configure secure session settings
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_samesite', 'Strict');

if (!DEBUG_MODE) {
    ini_set('session.cookie_secure', 1);
}

// Set session lifetime (24 hours)
ini_set('session.gc_maxlifetime', 86400);

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ============================================================
// CSRF PROTECTION
// ============================================================

/**
 * Generate a CSRF token
 * 
 * @return string
 */
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify a CSRF token
 * 
 * @param string $token
 * @return bool
 */
function verifyCSRFToken($token) {
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Get CSRF hidden input field
 * 
 * @return string
 */
function csrfField() {
    $token = generateCSRFToken();
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token) . '">';
}

// ============================================================
// SECURITY HELPER FUNCTIONS
// ============================================================

/**
 * Sanitize input to prevent XSS
 * 
 * @param string $input
 * @return string
 */
function sanitize($input) {
    if (is_array($input)) {
        return array_map('sanitize', $input);
    }
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate and sanitize email
 * 
 * @param string $email
 * @return string|false
 */
function sanitizeEmail($email) {
    $email = filter_var(trim($email), FILTER_SANITIZE_EMAIL);
    return filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : false;
}

/**
 * Validate integer input
 * 
 * @param mixed $input
 * @param int $min
 * @param int $max
 * @return int|false
 */
function sanitizeInt($input, $min = 0, $max = PHP_INT_MAX) {
    $int = filter_var($input, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => $min, 'max_range' => $max]
    ]);
    return $int !== false ? $int : false;
}

/**
 * Generate a random string
 * 
 * @param int $length
 * @return string
 */
function generateRandomString($length = 32) {
    return bin2hex(random_bytes($length / 2));
}

/**
 * Generate a unique order number
 * 
 * @return string
 */
function generateOrderNumber() {
    return 'FD' . date('Ymd') . strtoupper(substr(generateRandomString(6), 0, 6));
}

// ============================================================
// AUTHENTICATION HELPERS
// ============================================================

/**
 * Check if user is logged in
 * 
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Check if admin is logged in
 * 
 * @return bool
 */
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

/**
 * Get current user ID
 * 
 * @return int|null
 */
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current admin ID
 * 
 * @return int|null
 */
function getCurrentAdminId() {
    return $_SESSION['admin_id'] ?? null;
}

/**
 * Get current user data from database
 * 
 * @return array|null
 */
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    // Cache user data in session
    if (!isset($_SESSION['user_data']) || isset($_SESSION['user_data_expired'])) {
        try {
            $db = getDB();
            $stmt = $db->prepare("SELECT id, first_name, last_name, email, phone, profile_picture, is_active FROM users WHERE id = ?");
            $stmt->execute([getCurrentUserId()]);
            $user = $stmt->fetch();
            
            if ($user && $user['is_active']) {
                $_SESSION['user_data'] = $user;
                unset($_SESSION['user_data_expired']);
            } else {
                // User not found or inactive, log out
                logoutUser();
                return null;
            }
        } catch (Exception $e) {
            error_log("Error fetching user data: " . $e->getMessage());
            return null;
        }
    }
    
    return $_SESSION['user_data'];
}

/**
 * Require user login - redirect to login if not authenticated
 * 
 * @param string $redirect_url
 */
function requireLogin($redirect_url = null) {
    if (!isLoggedIn()) {
        $redirect = $redirect_url ?? $_SERVER['REQUEST_URI'];
        $_SESSION['redirect_after_login'] = $redirect;
        $_SESSION['flash_error'] = 'Please login to continue.';
        header('Location: ' . SITE_URL . '/login.php');
        exit;
    }
}

/**
 * Require admin login - redirect to admin login if not authenticated
 */
function requireAdmin() {
    if (!isAdminLoggedIn()) {
        $_SESSION['flash_error'] = 'Please login to access admin panel.';
        header('Location: ' . SITE_URL . '/admin/login.php');
        exit;
    }
}

/**
 * Log in a user
 * 
 * @param int $user_id
 * @param array $user_data
 */
function loginUser($user_id, $user_data) {
    // Regenerate session ID to prevent session fixation
    session_regenerate_id(true);
    
    $_SESSION['user_id'] = $user_id;
    $_SESSION['user_data'] = $user_data;
    $_SESSION['login_time'] = time();
    $_SESSION['user_ip'] = $_SERVER['REMOTE_ADDR'] ?? '';
    $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? '';
    
    // Update last login in database
    try {
        $db = getDB();
        $stmt = $db->prepare("UPDATE users SET last_login = NOW(), login_count = login_count + 1 WHERE id = ?");
        $stmt->execute([$user_id]);
    } catch (Exception $e) {
        error_log("Error updating login: " . $e->getMessage());
    }
}

/**
 * Log out a user
 */
function logoutUser() {
    $_SESSION = [];
    
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    session_destroy();
    session_start();
}

/**
 * Log in an admin
 * 
 * @param int $admin_id
 * @param array $admin_data
 */
function loginAdmin($admin_id, $admin_data) {
    session_regenerate_id(true);
    
    $_SESSION['admin_id'] = $admin_id;
    $_SESSION['admin_data'] = $admin_data;
    $_SESSION['admin_login_time'] = time();
    
    try {
        $db = getDB();
        $stmt = $db->prepare("UPDATE admins SET last_login = NOW(), login_count = login_count + 1 WHERE id = ?");
        $stmt->execute([$admin_id]);
    } catch (Exception $e) {
        error_log("Error updating admin login: " . $e->getMessage());
    }
}

/**
 * Log out an admin
 */
function logoutAdmin() {
    unset($_SESSION['admin_id'], $_SESSION['admin_data'], $_SESSION['admin_login_time']);
    session_regenerate_id(true);
}

// ============================================================
// FLASH MESSAGES
// ============================================================

/**
 * Set a flash message
 * 
 * @param string $type (success, error, warning, info)
 * @param string $message
 */
function setFlash($type, $message) {
    $_SESSION['flash_' . $type] = $message;
}

/**
 * Get and clear a flash message
 * 
 * @param string $type
 * @return string|null
 */
function getFlash($type) {
    $key = 'flash_' . $type;
    if (isset($_SESSION[$key])) {
        $message = $_SESSION[$key];
        unset($_SESSION[$key]);
        return $message;
    }
    return null;
}

/**
 * Display all flash messages
 * 
 * @return string
 */
function displayFlashMessages() {
    $html = '';
    $types = ['success', 'error', 'warning', 'info'];
    
    foreach ($types as $type) {
        $message = getFlash($type);
        if ($message) {
            $icon = [
                'success' => 'fa-check-circle',
                'error'   => 'fa-exclamation-circle',
                'warning' => 'fa-exclamation-triangle',
                'info'    => 'fa-info-circle'
            ][$type];
            
            $html .= '<div class="alert alert-' . $type . ' alert-dismissible fade show" role="alert">';
            $html .= '<i class="fas ' . $icon . ' me-2"></i>';
            $html .= sanitize($message);
            $html .= '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
            $html .= '</div>';
        }
    }
    
    return $html;
}

// ============================================================
// CART FUNCTIONS
// ============================================================

/**
 * Get the shopping cart from session
 * 
 * @return array
 */
function getCart() {
    return $_SESSION['cart'] ?? [];
}

/**
 * Add item to cart
 * 
 * @param int $food_id
 * @param int $quantity
 * @param int|null $size_id
 * @param array $addons
 * @return bool
 */
function addToCart($food_id, $quantity = 1, $size_id = null, $addons = []) {
    $cart = getCart();
    
    // Create unique key for this cart item
    $cart_key = $food_id . '_' . ($size_id ?? '0') . '_' . md5(serialize($addons));
    
    if (isset($cart[$cart_key])) {
        $cart[$cart_key]['quantity'] += $quantity;
    } else {
        // Fetch food details from database
        $db = getDB();
        $stmt = $db->prepare("SELECT f.*, c.name as category_name FROM foods f JOIN categories c ON f.category_id = c.id WHERE f.id = ? AND f.is_available = 1");
        $stmt->execute([$food_id]);
        $food = $stmt->fetch();
        
        if (!$food) {
            return false;
        }
        
        // Calculate price with size adjustment
        $unit_price = $food['sale_price'] ?? $food['price'];
        
        if ($size_id) {
            $stmt = $db->prepare("SELECT price_adjustment FROM food_sizes WHERE id = ? AND food_id = ?");
            $stmt->execute([$size_id, $food_id]);
            $size = $stmt->fetch();
            if ($size) {
                $unit_price += $size['price_adjustment'];
            }
        }
        
        // Add addons price
        $addons_price = 0;
        $addons_names = [];
        if (!empty($addons)) {
            $placeholders = implode(',', array_fill(0, count($addons), '?'));
            $stmt = $db->prepare("SELECT id, name, price FROM food_addons WHERE id IN ($placeholders) AND food_id = ?");
            $params = array_merge($addons, [$food_id]);
            $stmt->execute($params);
            $addon_items = $stmt->fetchAll();
            foreach ($addon_items as $addon) {
                $addons_price += $addon['price'];
                $addons_names[] = ['id' => $addon['id'], 'name' => $addon['name'], 'price' => $addon['price']];
            }
        }
        
        $cart[$cart_key] = [
            'food_id'    => $food_id,
            'name'       => $food['name'],
            'image'      => $food['image'],
            'slug'       => $food['slug'],
            'category'   => $food['category_name'],
            'base_price' => (float)($food['sale_price'] ?? $food['price']),
            'size_id'    => $size_id,
            'addons'     => $addons_names,
            'addons_price' => $addons_price,
            'unit_price' => $unit_price + $addons_price,
            'quantity'   => $quantity,
        ];
    }
    
    $_SESSION['cart'] = $cart;
    return true;
}

/**
 * Remove item from cart
 * 
 * @param string $cart_key
 */
function removeFromCart($cart_key) {
    $cart = getCart();
    unset($cart[$cart_key]);
    $_SESSION['cart'] = $cart;
}

/**
 * Update cart item quantity
 * 
 * @param string $cart_key
 * @param int $quantity
 */
function updateCartQuantity($cart_key, $quantity) {
    $cart = getCart();
    if (isset($cart[$cart_key])) {
        if ($quantity <= 0) {
            unset($cart[$cart_key]);
        } else {
            $cart[$cart_key]['quantity'] = $quantity;
        }
        $_SESSION['cart'] = $cart;
    }
}

/**
 * Clear the entire cart
 */
function clearCart() {
    $_SESSION['cart'] = [];
}

/**
 * Get cart total count
 * 
 * @return int
 */
function getCartCount() {
    $cart = getCart();
    $count = 0;
    foreach ($cart as $item) {
        $count += $item['quantity'];
    }
    return $count;
}

/**
 * Calculate cart totals
 * 
 * @return array
 */
function getCartTotals() {
    $cart = getCart();
    $subtotal = 0;
    
    foreach ($cart as $item) {
        $subtotal += $item['unit_price'] * $item['quantity'];
    }
    
    $tax_amount = round($subtotal * (TAX_RATE / 100), 2);
    $delivery_fee = $subtotal >= FREE_DELIVERY_MIN ? 0 : DELIVERY_FEE;
    $discount = 0;
    
    // Apply coupon if set
    if (isset($_SESSION['applied_coupon'])) {
        $coupon = $_SESSION['applied_coupon'];
        if ($coupon['type'] === 'percentage') {
            $discount = round($subtotal * ($coupon['value'] / 100), 2);
            if ($coupon['max_discount'] && $discount > $coupon['max_discount']) {
                $discount = $coupon['max_discount'];
            }
        } else {
            $discount = $coupon['value'];
        }
    }
    
    $grand_total = $subtotal + $tax_amount + $delivery_fee - $discount;
    
    return [
        'subtotal'      => $subtotal,
        'tax_amount'    => $tax_amount,
        'tax_rate'      => TAX_RATE,
        'delivery_fee'  => $delivery_fee,
        'discount'      => $discount,
        'grand_total'   => max(0, $grand_total),
        'item_count'    => getCartCount(),
    ];
}

/**
 * Format price with currency symbol
 * 
 * @param float $amount
 * @return string
 */
function formatPrice($amount) {
    return CURRENCY_SYMBOL . number_format($amount, 0);
}

// ============================================================
// UTILITY FUNCTIONS
// ============================================================

/**
 * Redirect to a URL
 * 
 * @param string $url
 */
function redirect($url) {
    if (strpos($url, 'http') !== 0) {
        $url = SITE_URL . '/' . ltrim($url, '/');
    }
    header('Location: ' . $url);
    exit;
}

/**
 * Get the current page URL
 * 
 * @return string
 */
function currentUrl() {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    return $protocol . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
}

/**
 * Generate a URL
 * 
 * @param string $path
 * @return string
 */
function url($path = '') {
    return SITE_URL . '/' . ltrim($path, '/');
}

/**
 * Get asset URL
 * 
 * @param string $path
 * @return string
 */
function asset($path) {
    return ASSETS_URL . '/' . ltrim($path, '/');
}

/**
 * Get upload URL
 * 
 * @param string $path
 * @return string
 */
function uploadUrl($path) {
    return UPLOADS_URL . '/' . ltrim($path, '/');
}

/**
 * Get the count of items in a specific table
 * 
 * @param string $table
 * @param string $where
 * @param array $params
 * @return int
 */
function getTableCount($table, $where = '1', $params = []) {
    $db = getDB();
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM {$table} WHERE {$where}");
    $stmt->execute($params);
    $result = $stmt->fetch();
    return (int)$result['total'];
}

/**
 * Truncate text to a specified length
 * 
 * @param string $text
 * @param int $length
 * @param string $suffix
 * @return string
 */
function truncate($text, $length = 100, $suffix = '...') {
    if (mb_strlen($text) <= $length) {
        return $text;
    }
    return mb_substr($text, 0, $length) . $suffix;
}

/**
 * Format date
 * 
 * @param string $date
 * @param string $format
 * @return string
 */
function formatDate($date, $format = 'M d, Y') {
    return date($format, strtotime($date));
}

/**
 * Format datetime
 * 
 * @param string $datetime
 * @param string $format
 * @return string
 */
function formatDateTime($datetime, $format = 'M d, Y h:i A') {
    return date($format, strtotime($datetime));
}

/**
 * Get time ago string
 * 
 * @param string $datetime
 * @return string
 */
function timeAgo($datetime) {
    $now = new DateTime();
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);
    
    if ($diff->y > 0) return $diff->y . ' year' . ($diff->y > 1 ? 's' : '') . ' ago';
    if ($diff->m > 0) return $diff->m . ' month' . ($diff->m > 1 ? 's' : '') . ' ago';
    if ($diff->d > 0) return $diff->d . ' day' . ($diff->d > 1 ? 's' : '') . ' ago';
    if ($diff->h > 0) return $diff->h . ' hour' . ($diff->h > 1 ? 's' : '') . ' ago';
    if ($diff->i > 0) return $diff->i . ' minute' . ($diff->i > 1 ? 's' : '') . ' ago';
    return 'Just now';
}

/**
 * Generate star rating HTML
 * 
 * @param float $rating
 * @param int $max
 * @param bool $show_number
 * @return string
 */
function starRating($rating, $max = 5, $show_number = true) {
    $html = '<div class="star-rating">';
    for ($i = 1; $i <= $max; $i++) {
        if ($i <= floor($rating)) {
            $html .= '<i class="fas fa-star"></i>';
        } elseif ($i - 0.5 <= $rating) {
            $html .= '<i class="fas fa-star-half-alt"></i>';
        } else {
            $html .= '<i class="far fa-star"></i>';
        }
    }
    if ($show_number) {
        $html .= '<span class="rating-number">(' . number_format($rating, 1) . ')</span>';
    }
    $html .= '</div>';
    return $html;
}

/**
 * Handle file upload
 * 
 * @param array $file $_FILES element
 * @param string $upload_dir
 * @return string|false Filename on success, false on failure
 */
function handleFileUpload($file, $upload_dir = 'foods') {
    // Check for errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    
    // Check file size
    if ($file['size'] > MAX_FILE_SIZE) {
        return false;
    }
    
    // Check MIME type
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime_type = $finfo->file($file['tmp_name']);
    
    if (!in_array($mime_type, ALLOWED_IMAGE_TYPES)) {
        return false;
    }
    
    // Check extension
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, ALLOWED_IMAGE_EXTENSIONS)) {
        return false;
    }
    
    // Generate unique filename
    $filename = uniqid('foodie_') . '_' . time() . '.' . $extension;
    
    // Create upload directory if it doesn't exist
    $target_dir = UPLOADS_PATH . '/' . $upload_dir;
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }
    
    $target_path = $target_dir . '/' . $filename;
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $target_path)) {
        return $upload_dir . '/' . $filename;
    }
    
    return false;
}

/**
 * Delete uploaded file
 * 
 * @param string $filepath
 * @return bool
 */
function deleteUploadedFile($filepath) {
    $full_path = UPLOADS_PATH . '/' . $filepath;
    if (file_exists($full_path)) {
        return unlink($full_path);
    }
    return false;
}

/**
 * Get notification count for user
 * 
 * @param int $user_id
 * @return int
 */
function getUnreadNotificationCount($user_id = null) {
    try {
        $db = getDB();
        if ($user_id) {
            $stmt = $db->prepare("SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0");
            $stmt->execute([$user_id]);
        } else {
            $stmt = $db->prepare("SELECT COUNT(*) as count FROM notifications WHERE user_id IS NULL AND is_read = 0");
            $stmt->execute();
        }
        $result = $stmt->fetch();
        return (int)$result['count'];
    } catch (Exception $e) {
        return 0;
    }
}

/**
 * Create a notification
 * 
 * @param int|null $user_id
 * @param string $type
 * @param string $title
 * @param string $message
 * @param string $link
 * @param string $icon
 */
function createNotification($user_id, $type, $title, $message, $link = null, $icon = 'fa-bell') {
    try {
        $db = getDB();
        $stmt = $db->prepare("INSERT INTO notifications (user_id, type, title, message, link, icon) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $type, $title, $message, $link, $icon]);
    } catch (Exception $e) {
        error_log("Error creating notification: " . $e->getMessage());
    }
}

/**
 * Get default food image if none exists
 * 
 * @param string|null $image
 * @return string
 */
function getFoodImage($image = null) {
    if ($image && file_exists(UPLOADS_PATH . '/' . $image)) {
        return uploadUrl($image);
    }
    return asset('images/placeholder-food.jpg');
}

/**
 * Get default avatar if none exists
 * 
 * @param string|null $avatar
 * @return string
 */
function getAvatar($avatar = null) {
    if ($avatar && file_exists(UPLOADS_PATH . '/' . $avatar)) {
        return uploadUrl($avatar);
    }
    return asset('images/default-avatar.png');
}

/**
 * Generate pagination HTML
 * 
 * @param int $total_items
 * @param int $per_page
 * @param int $current_page
 * @param string $base_url
 * @return string
 */
function generatePagination($total_items, $per_page, $current_page, $base_url) {
    $total_pages = ceil($total_items / $per_page);
    
    if ($total_pages <= 1) {
        return '';
    }
    
    $html = '<nav class="pagination-nav"><ul class="pagination">';
    
    // Previous button
    if ($current_page > 1) {
        $html .= '<li class="page-item"><a class="page-link" href="' . $base_url . '?page=' . ($current_page - 1) . '"><i class="fas fa-chevron-left"></i></a></li>';
    }
    
    // Page numbers
    $start = max(1, $current_page - 2);
    $end = min($total_pages, $current_page + 2);
    
    if ($start > 1) {
        $html .= '<li class="page-item"><a class="page-link" href="' . $base_url . '?page=1">1</a></li>';
        if ($start > 2) {
            $html .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
    }
    
    for ($i = $start; $i <= $end; $i++) {
        $active = $i === $current_page ? 'active' : '';
        $html .= '<li class="page-item ' . $active . '"><a class="page-link" href="' . $base_url . '?page=' . $i . '">' . $i . '</a></li>';
    }
    
    if ($end < $total_pages) {
        if ($end < $total_pages - 1) {
            $html .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
        $html .= '<li class="page-item"><a class="page-link" href="' . $base_url . '?page=' . $total_pages . '">' . $total_pages . '</a></li>';
    }
    
    // Next button
    if ($current_page < $total_pages) {
        $html .= '<li class="page-item"><a class="page-link" href="' . $base_url . '?page=' . ($current_page + 1) . '"><i class="fas fa-chevron-right"></i></a></li>';
    }
    
    $html .= '</ul></nav>';
    return $html;
}
