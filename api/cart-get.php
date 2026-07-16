<?php
/**
 * ============================================================
 * GET CART API
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 */

require_once __DIR__ . '/../config/config.php';

header('Content-Type: application/json');

try {
    $cart = getCart();
    $cart_totals = getCartTotals();
    $cart_count = getCartCount();
    
    // Format cart items
    $formatted_cart = [];
    foreach ($cart as $key => $item) {
        $formatted_cart[] = [
            'cart_key' => $key,
            'food_id' => $item['food_id'],
            'name' => $item['name'],
            'image' => getFoodImage($item['image']),
            'slug' => $item['slug'],
            'category' => $item['category'],
            'base_price' => $item['base_price'],
            'unit_price' => $item['unit_price'],
            'quantity' => $item['quantity'],
            'total' => $item['unit_price'] * $item['quantity'],
            'size' => $item['size'] ?? null,
            'addons' => $item['addons'] ?? []
        ];
    }
    
    echo json_encode([
        'success' => true,
        'cart' => $formatted_cart,
        'count' => $cart_count,
        'subtotal' => $cart_totals['subtotal'],
        'tax' => $cart_totals['tax_amount'],
        'tax_rate' => $cart_totals['tax_rate'],
        'delivery_fee' => $cart_totals['delivery_fee'],
        'discount' => $cart_totals['discount'],
        'grand_total' => $cart_totals['grand_total'],
        'item_count' => $cart_totals['item_count']
    ]);
    
} catch (Exception $e) {
    error_log("Cart get error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred']);
}
