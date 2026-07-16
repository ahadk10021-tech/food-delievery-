<?php
/**
 * ============================================================
 * ORDER CONFIRMATION PAGE
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 */

require_once __DIR__ . '/config/config.php';

// Require login
requireLogin();

$order_number = isset($_GET['order']) ? sanitize($_GET['order']) : '';

if (!$order_number) {
    redirect('dashboard/orders.php');
}

try {
    $db = getDB();
    $user = getCurrentUser();
    
    // Fetch order
    $stmt = $db->prepare("
        SELECT * FROM orders 
        WHERE order_number = ? AND user_id = ?
    ");
    $stmt->execute([$order_number, $user['id']]);
    $order = $stmt->fetch();
    
    if (!$order) {
        setFlash('error', 'Order not found');
        redirect('dashboard/orders.php');
    }
    
} catch (Exception $e) {
    error_log("Order confirmation error: " . $e->getMessage());
    redirect('dashboard/orders.php');
}

$page_title = 'Order Confirmation';
include __DIR__ . '/includes/header.php';
?>

<section class="confirmation-section section">
    <div class="container">
        <div class="confirmation-card" data-aos="zoom-in">
            <div class="confirmation-icon">
                <i class="fas fa-check"></i>
            </div>
            
            <h1 class="confirmation-title">Order Confirmed!</h1>
            <p class="confirmation-text">
                Thank you for your order! Your order has been placed successfully and is being processed.
            </p>
            
            <div class="confirmation-details">
                <div class="confirmation-row">
                    <span class="label">Order Number:</span>
                    <span class="value">#<?php echo $order['order_number']; ?></span>
                </div>
                <div class="confirmation-row">
                    <span class="label">Order Date:</span>
                    <span class="value"><?php echo formatDateTime($order['created_at']); ?></span>
                </div>
                <div class="confirmation-row">
                    <span class="label">Payment Method:</span>
                    <span class="value">
                        <?php echo $order['payment_method'] === 'cod' ? 'Cash on Delivery' : 'Credit Card'; ?>
                    </span>
                </div>
                <div class="confirmation-row">
                    <span class="label">Total Amount:</span>
                    <span class="value"><?php echo formatPrice($order['grand_total']); ?></span>
                </div>
                <div class="confirmation-row">
                    <span class="label">Estimated Delivery:</span>
                    <span class="value"><?php echo $order['estimated_delivery_time']; ?> minutes</span>
                </div>
            </div>
            
            <div class="confirmation-message">
                <i class="fas fa-info-circle"></i>
                <p>
                    We've sent a confirmation email to <strong><?php echo sanitize($order['delivery_email']); ?></strong>. 
                    You can track your order status anytime from your dashboard.
                </p>
            </div>
            
            <div class="confirmation-actions">
                <a href="<?php echo url('order-tracking.php?id=' . $order['id']); ?>" class="btn btn-primary btn-lg">
                    <i class="fas fa-map-marker-alt"></i> Track Order
                </a>
                <a href="<?php echo url('dashboard/orders.php'); ?>" class="btn btn-secondary btn-lg">
                    <i class="fas fa-list"></i> View All Orders
                </a>
                <a href="<?php echo url('menu.php'); ?>" class="btn btn-outline btn-lg">
                    <i class="fas fa-utensils"></i> Continue Shopping
                </a>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
