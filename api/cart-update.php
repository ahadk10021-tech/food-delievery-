<?php
/**
 * ============================================================
 * UPDATE CART API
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
    $quantity = $input['quantity'] ?? null;
    
    if (!$cart_key || $quantity === null) {
        echo json_encode(['success' => false, 'message' => 'Cart key and quantity are required']);
        exit;
    }
    
    $quantity = max(1, (int)$quantity);
    
    updateCartQuantity($cart_key, $quantity);
    
    $cart_totals = getCartTotals();
    $cart_count = getCartCount();
    
    echo json_encode([
        'success' => true,
        'message' => 'Cart updated successfully',
        'cart_count' => $cart_count,
        'cart_total' => $cart_totals['grand_total'],
        'subtotal' => $cart_totals['subtotal'],
        'tax' => $cart_totals['tax_amount'],
        'delivery_fee' => $cart_totals['delivery_fee'],
        'discount' => $cart_totals['discount']
    ]);
    
} catch (Exception $e) {
    error_log("Cart update error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred']);
}
