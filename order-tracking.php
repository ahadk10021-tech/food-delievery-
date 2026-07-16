<?php
/**
 * ============================================================
 * ORDER TRACKING PAGE
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 */

require_once __DIR__ . '/config/config.php';

// Require login
requireLogin();

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$order_id) {
    redirect('dashboard/orders.php');
}

try {
    $db = getDB();
    $user = getCurrentUser();
    
    // Fetch order details
    $stmt = $db->prepare("
        SELECT o.*, a.address_line1, a.city, a.state, a.zip_code
        FROM orders o
        LEFT JOIN addresses a ON o.address_id = a.id
        WHERE o.id = ? AND o.user_id = ?
    ");
    $stmt->execute([$order_id, $user['id']]);
    $order = $stmt->fetch();
    
    if (!$order) {
        setFlash('error', 'Order not found');
        redirect('dashboard/orders.php');
    }
    
    // Fetch order items
    $stmt = $db->prepare("
        SELECT oi.*, f.name, f.image, f.slug
        FROM order_items oi
        JOIN foods f ON oi.food_id = f.id
        WHERE oi.order_id = ?
    ");
    $stmt->execute([$order_id]);
    $order_items = $stmt->fetchAll();
    
    // Fetch order status history
    $stmt = $db->prepare("
        SELECT * FROM order_status_history
        WHERE order_id = ?
        ORDER BY created_at ASC
    ");
    $stmt->execute([$order_id]);
    $status_history = $stmt->fetchAll();
    
} catch (Exception $e) {
    error_log("Order tracking error: " . $e->getMessage());
    setFlash('error', 'Failed to load order details');
    redirect('dashboard/orders.php');
}

$page_title = 'Track Order #' . $order['order_number'];
include __DIR__ . '/includes/header.php';

// Define status steps
$status_steps = [
    'pending' => ['label' => 'Order Placed', 'icon' => 'fa-shopping-bag'],
    'confirmed' => ['label' => 'Confirmed', 'icon' => 'fa-check-circle'],
    'preparing' => ['label' => 'Preparing', 'icon' => 'fa-utensils'],
    'out_for_delivery' => ['label' => 'Out for Delivery', 'icon' => 'fa-truck'],
    'delivered' => ['label' => 'Delivered', 'icon' => 'fa-check-double']
];

$current_status = $order['status'];
$status_keys = array_keys($status_steps);
$current_index = array_search($current_status, $status_keys);
?>

<!-- ============================================================
     ORDER TRACKING HERO
     ============================================================ -->
<section class="page-hero">
    <div class="container">
        <h1 class="page-hero-title" data-aos="fade-up">Track Your Order</h1>
        <p class="page-hero-subtitle" data-aos="fade-up" data-aos-delay="100">
            Order #<?php echo $order['order_number']; ?>
        </p>
    </div>
</section>

<!-- ============================================================
     ORDER TRACKING SECTION
     ============================================================ -->
<section class="tracking-section section">
    <div class="container">
        <div class="row">
            <!-- Order Status -->
            <div class="col-lg-8" data-aos="fade-right">
                <div class="tracking-card">
                    <div class="tracking-header">
                        <div class="tracking-order-number">Order #<?php echo $order['order_number']; ?></div>
                        <h2 class="tracking-status">
                            <?php echo ucfirst(str_replace('_', ' ', $order['status'])); ?>
                        </h2>
                        <div class="tracking-eta">
                            <i class="fas fa-clock"></i>
                            <?php if ($order['status'] === 'delivered'): ?>
                                Delivered on <?php echo formatDateTime($order['updated_at']); ?>
                            <?php elseif ($order['status'] === 'cancelled'): ?>
                                Order Cancelled
                            <?php else: ?>
                                Estimated delivery: <?php echo $order['estimated_delivery_time']; ?> minutes
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <?php if ($order['status'] !== 'cancelled'): ?>
                        <!-- Progress Bar -->
                        <div class="tracking-progress">
                            <div class="tracking-progress-fill" 
                                 style="width: <?php echo ($current_index / (count($status_keys) - 1)) * 100; ?>%"></div>
                            
                            <div class="tracking-steps">
                                <?php foreach ($status_steps as $status_key => $step): 
                                    $step_index = array_search($status_key, $status_keys);
                                    $is_completed = $step_index < $current_index;
                                    $is_active = $step_index === $current_index;
                                ?>
                                    <div class="tracking-step <?php echo $is_completed ? 'completed' : ''; ?> <?php echo $is_active ? 'active' : ''; ?>">
                                        <div class="tracking-step-icon">
                                            <i class="fas <?php echo $step['icon']; ?>"></i>
                                        </div>
                                        <div class="tracking-step-label"><?php echo $step['label']; ?></div>
                                        <?php 
                                        // Find timestamp for this status
                                        foreach ($status_history as $history) {
                                            if ($history['status'] === $status_key) {
                                                echo '<div class="tracking-step-time">' . formatTime($history['created_at']) . '</div>';
                                                break;
                                            }
                                        }
                                        ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Order Items -->
                    <div class="tracking-items">
                        <h3 class="tracking-items-title">Order Items</h3>
                        <div class="tracking-items-list">
                            <?php foreach ($order_items as $item): ?>
                                <div class="tracking-item">
                                    <img src="<?php echo getFoodImage($item['image']); ?>" 
                                         alt="<?php echo sanitize($item['name']); ?>" 
                                         class="tracking-item-image">
                                    <div class="tracking-item-info">
                                        <h4 class="tracking-item-name"><?php echo sanitize($item['name']); ?></h4>
                                        <p class="tracking-item-qty">Quantity: <?php echo $item['quantity']; ?></p>
                                    </div>
                                    <div class="tracking-item-price">
                                        <?php echo formatPrice($item['price'] * $item['quantity']); ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <!-- Order Summary -->
                    <div class="tracking-summary">
                        <h3 class="tracking-summary-title">Order Summary</h3>
                        <div class="tracking-summary-row">
                            <span>Subtotal</span>
                            <span><?php echo formatPrice($order['subtotal']); ?></span>
                        </div>
                        <div class="tracking-summary-row">
                            <span>Tax (<?php echo $order['tax_rate']; ?>%)</span>
                            <span><?php echo formatPrice($order['tax_amount']); ?></span>
                        </div>
                        <div class="tracking-summary-row">
                            <span>Delivery Fee</span>
                            <span><?php echo $order['delivery_fee'] == 0 ? 'FREE' : formatPrice($order['delivery_fee']); ?></span>
                        </div>
                        <?php if ($order['discount_amount'] > 0): ?>
                            <div class="tracking-summary-row discount">
                                <span>Discount</span>
                                <span>-<?php echo formatPrice($order['discount_amount']); ?></span>
                            </div>
                        <?php endif; ?>
                        <div class="tracking-summary-row total">
                            <span>Total</span>
                            <span><?php echo formatPrice($order['grand_total']); ?></span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Delivery Details -->
            <div class="col-lg-4" data-aos="fade-left">
                <div class="delivery-card">
                    <h3 class="delivery-card-title">
                        <i class="fas fa-map-marker-alt"></i> Delivery Details
                    </h3>
                    <div class="delivery-info">
                        <div class="delivery-info-item">
                            <strong>Name:</strong>
                            <span><?php echo sanitize($order['delivery_name']); ?></span>
                        </div>
                        <div class="delivery-info-item">
                            <strong>Phone:</strong>
                            <span><?php echo sanitize($order['delivery_phone']); ?></span>
                        </div>
                        <div class="delivery-info-item">
                            <strong>Email:</strong>
                            <span><?php echo sanitize($order['delivery_email']); ?></span>
                        </div>
                        <div class="delivery-info-item">
                            <strong>Address:</strong>
                            <span><?php echo sanitize($order['delivery_address']); ?></span>
                        </div>
                        <?php if ($order['delivery_instructions']): ?>
                            <div class="delivery-info-item">
                                <strong>Instructions:</strong>
                                <span><?php echo sanitize($order['delivery_instructions']); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="delivery-payment">
                        <h4>Payment Method</h4>
                        <p>
                            <i class="fas fa-<?php echo $order['payment_method'] === 'cod' ? 'money-bill-wave' : 'credit-card'; ?>"></i>
                            <?php echo $order['payment_method'] === 'cod' ? 'Cash on Delivery' : 'Credit Card'; ?>
                        </p>
                    </div>
                    
                    <div class="delivery-actions">
                        <?php if ($order['status'] === 'pending'): ?>
                            <button class="btn btn-danger btn-block" onclick="cancelOrder(<?php echo $order['id']; ?>)">
                                <i class="fas fa-times"></i> Cancel Order
                            </button>
                        <?php endif; ?>
                        <a href="<?php echo url('dashboard/orders.php'); ?>" class="btn btn-secondary btn-block">
                            <i class="fas fa-arrow-left"></i> Back to Orders
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function cancelOrder(orderId) {
    Swal.fire({
        title: 'Cancel Order?',
        text: 'Are you sure you want to cancel this order?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, cancel it!'
    }).then((result) => {
        if (result.isConfirmed) {
            // Send cancel request
            fetch('<?php echo url('api/order-cancel.php'); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ order_id: orderId })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire('Cancelled!', 'Your order has been cancelled.', 'success')
                        .then(() => {
                            window.location.reload();
                        });
                } else {
                    Swal.fire('Error!', data.message || 'Failed to cancel order', 'error');
                }
            })
            .catch(error => {
                Swal.fire('Error!', 'An error occurred', 'error');
            });
        }
    });
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
