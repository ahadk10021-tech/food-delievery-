<?php
/**
 * ============================================================
 * REMOVE FROM CART API
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 */

require_once __DIR__ . '/../config/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $cart_key = $input['cart_key'] ?? null;
    
    if (!$cart_key) {
        echo json_encode(['success' => false, 'message' => 'Cart key is required']);
        exit;
    }
    
    removeFromCart($cart_key);
    
    $cart_totals = getCartTotals();
    $cart_count = getCartCount();
    
    echo json_encode([
        'success' => true,
        'message' => 'Item removed from cart',
        'cart_count' => $cart_count,
        'cart_total' => $cart_totals['grand_total'],
        'subtotal' => $cart_totals['subtotal'],
        'tax' => $cart_totals['tax_amount'],
        'delivery_fee' => $cart_totals['delivery_fee'],
        'discount' => $cart_totals['discount']
    ]);
    
} catch (Exception $e) {
    error_log("Cart remove error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred']);
}
