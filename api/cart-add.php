<?php
/**
 * ============================================================
 * ADD TO CART API
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 */

require_once __DIR__ . '/../config/config.php';

header('Content-Type: application/json');

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    
    $food_id = $input['food_id'] ?? null;
    $quantity = $input['quantity'] ?? 1;
    $size_id = $input['size_id'] ?? null;
    $addons = $input['addons'] ?? [];
    
    // Validate food_id
    if (!$food_id) {
        echo json_encode(['success' => false, 'message' => 'Food ID is required']);
        exit;
    }
    
    // Validate quantity
    $quantity = max(1, (int)$quantity);
    
    // Check if food exists and is available
    $db = getDB();
    $stmt = $db->prepare("
        SELECT f.*, c.name as category_name 
        FROM foods f 
        JOIN categories c ON f.category_id = c.id 
        WHERE f.id = ? AND f.is_available = 1
    ");
    $stmt->execute([$food_id]);
    $food = $stmt->fetch();
    
    if (!$food) {
        echo json_encode(['success' => false, 'message' => 'Food item not found or unavailable']);
        exit;
    }
    
    // Add to cart
    $result = addToCart($food_id, $quantity, $size_id, $addons);
    
    if ($result) {
        // Get updated cart count
        $cart_count = getCartCount();
        $cart_totals = getCartTotals();
        
        echo json_encode([
            'success' => true,
            'message' => 'Item added to cart successfully',
            'cart_count' => $cart_count,
            'cart_total' => $cart_totals['grand_total'],
            'item' => [
                'name' => $food['name'],
                'price' => $food['sale_price'] ?? $food['price'],
                'quantity' => $quantity
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to add item to cart']);
    }
    
} catch (Exception $e) {
    error_log("Cart add error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred']);
}
