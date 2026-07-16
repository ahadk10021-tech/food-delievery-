<?php
/**
 * ============================================================
 * CREATE ORDER API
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

// Require login
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login to place an order', 'redirect' => url('login.php')]);
    exit;
}

try {
    $input = json_decode(file_get_contents('php://input'), true);
    $user = getCurrentUser();
    $cart = getCart();
    
    // Validate cart is not empty
    if (empty($cart)) {
        echo json_encode(['success' => false, 'message' => 'Your cart is empty']);
        exit;
    }
    
    // Validate required fields
    $required = ['delivery_name', 'delivery_email', 'delivery_phone', 'delivery_address', 'payment_method'];
    foreach ($required as $field) {
        if (empty($input[$field])) {
            echo json_encode(['success' => false, 'message' => ucfirst($field) . ' is required']);
            exit;
        }
    }
    
    // Get cart totals
    $cart_totals = getCartTotals();
    
    // Generate order number
    $order_number = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
    
    $db = getDB();
    $db->beginTransaction();
    
    try {
        // Create order
        $stmt = $db->prepare("
            INSERT INTO orders (
                order_number, user_id, delivery_name, delivery_email, delivery_phone,
                delivery_address, delivery_city, delivery_state, delivery_zip, delivery_instructions,
                subtotal, tax_amount, tax_rate, delivery_fee, discount_amount, grand_total,
                payment_method, payment_status, status, estimated_delivery_time
            ) VALUES (
                ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', 'pending', 45
            )
        ");
        
        $stmt->execute([
            $order_number,
            $user['id'],
            sanitize($input['delivery_name']),
            sanitize($input['delivery_email']),
            sanitize($input['delivery_phone']),
            sanitize($input['delivery_address']),
            sanitize($input['delivery_city'] ?? ''),
            sanitize($input['delivery_state'] ?? ''),
            sanitize($input['delivery_zip'] ?? ''),
            sanitize($input['delivery_instructions'] ?? ''),
            $cart_totals['subtotal'],
            $cart_totals['tax_amount'],
            $cart_totals['tax_rate'],
            $cart_totals['delivery_fee'],
            $cart_totals['discount'],
            $cart_totals['grand_total'],
            $input['payment_method']
        ]);
        
        $order_id = $db->lastInsertId();
        
        // Add order items
        $stmt = $db->prepare("
            INSERT INTO order_items (order_id, food_id, quantity, price, subtotal, size, addons, special_instructions)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        foreach ($cart as $item) {
            $stmt->execute([
                $order_id,
                $item['food_id'],
                $item['quantity'],
                $item['unit_price'],
                $item['unit_price'] * $item['quantity'],
                json_encode($item['size'] ?? null),
                json_encode($item['addons'] ?? []),
                $item['special_instructions'] ?? ''
            ]);
            
            // Update food stock and order count
            $db->prepare("UPDATE foods SET stock_quantity = stock_quantity - ?, total_orders = total_orders + ? WHERE id = ?")
               ->execute([$item['quantity'], $item['quantity'], $item['food_id']]);
        }
        
        // Create payment record
        $stmt = $db->prepare("
            INSERT INTO payments (order_id, amount, payment_method, status, transaction_id)
            VALUES (?, ?, ?, 'pending', ?)
        ");
        $stmt->execute([
            $order_id,
            $cart_totals['grand_total'],
            $input['payment_method'],
            $order_number
        ]);
        
        // Create notification for user
        createNotification(
            $user['id'],
            'order_placed',
            'Order Placed Successfully',
            "Your order #{$order_number} has been placed successfully. We'll notify you when it's being prepared.",
            url('order-tracking.php?id=' . $order_id),
            'fa-shopping-bag'
        );
        
        // Clear cart
        clearCart();
        
        $db->commit();
        
        echo json_encode([
            'success' => true,
            'message' => 'Order placed successfully!',
            'order_id' => $order_id,
            'order_number' => $order_number,
            'redirect' => url('order-confirmation.php?order=' . $order_number)
        ]);
        
    } catch (Exception $e) {
        $db->rollBack();
        throw $e;
    }
    
} catch (Exception $e) {
    error_log("Order create error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Failed to create order. Please try again.']);
}
