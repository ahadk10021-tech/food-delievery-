<?php
/**
 * ============================================================
 * USER DASHBOARD
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 * User account dashboard with order history and profile
 * ============================================================
 */

require_once __DIR__ . '/../config/config.php';

// Require login
requireLogin();

$page_title = 'Dashboard';
$page_description = 'Manage your account and view order history.';

// Get user data
$user = getCurrentUser();
$user_id = $user['id'];

// Fetch user statistics
try {
    $db = getDB();
    
    // Total orders
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM orders WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $total_orders = $stmt->fetch()['total'];
    
    // Completed orders
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM orders WHERE user_id = ? AND status = 'delivered'");
    $stmt->execute([$user_id]);
    $completed_orders = $stmt->fetch()['total'];
    
    // Pending orders
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM orders WHERE user_id = ? AND status IN ('pending', 'confirmed', 'preparing', 'out_for_delivery')");
    $stmt->execute([$user_id]);
    $pending_orders = $stmt->fetch()['total'];
    
    // Total spent
    $stmt = $db->prepare("SELECT SUM(grand_total) as total FROM orders WHERE user_id = ? AND status = 'delivered'");
    $stmt->execute([$user_id]);
    $total_spent = $stmt->fetch()['total'] ?? 0;
    
    // Recent orders (last 5)
    $stmt = $db->prepare("
        SELECT o.*, COUNT(oi.id) as item_count 
        FROM orders o 
        LEFT JOIN order_items oi ON o.id = oi.order_id 
        WHERE o.user_id = ? 
        GROUP BY o.id 
        ORDER BY o.created_at DESC 
        LIMIT 5
    ");
    $stmt->execute([$user_id]);
    $recent_orders = $stmt->fetchAll();
    
    // Favorite foods count
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM favorites WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $favorites_count = $stmt->fetch()['total'];
    
} catch (Exception $e) {
    error_log("Dashboard error: " . $e->getMessage());
    $total_orders = 0;
    $completed_orders = 0;
    $pending_orders = 0;
    $total_spent = 0;
    $recent_orders = [];
    $favorites_count = 0;
}

include __DIR__ . '/../includes/header.php';
?>

<div class="dashboard-page">
    <div class="dashboard-layout">
        <!-- Sidebar -->
        <?php include __DIR__ . '/sidebar.php'; ?>
        
        <!-- Main Content -->
        <div class="dashboard-content">
            <div class="dashboard-header">
                <div>
                    <h1 class="dashboard-title">Welcome back, <?php echo sanitize($user['first_name']); ?>!</h1>
                    <p class="dashboard-subtitle">Here's what's happening with your account</p>
                </div>
                <a href="<?php echo url('menu.php'); ?>" class="btn btn-primary">
                    <i class="fas fa-plus"></i> New Order
                </a>
            </div>
            
            <!-- Stats Cards -->
            <div class="dashboard-stats">
                <div class="dashboard-stat-card" data-aos="fade-up">
                    <div class="stat-icon primary">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-value"><?php echo $total_orders; ?></div>
                        <p class="stat-label">Total Orders</p>
                    </div>
                </div>
                
                <div class="dashboard-stat-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-icon success">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-value"><?php echo $completed_orders; ?></div>
                        <p class="stat-label">Completed Orders</p>
                    </div>
                </div>
                
                <div class="dashboard-stat-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-icon warning">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-value"><?php echo $pending_orders; ?></div>
                        <p class="stat-label">Pending Orders</p>
                    </div>
                </div>
                
                <div class="dashboard-stat-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-icon info">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-value"><?php echo formatPrice($total_spent); ?></div>
                        <p class="stat-label">Total Spent</p>
                    </div>
                </div>
            </div>
            
            <!-- Recent Orders -->
            <div class="dashboard-card" data-aos="fade-up">
                <div class="dashboard-card-header">
                    <h3 class="dashboard-card-title">
                        <i class="fas fa-history"></i> Recent Orders
                    </h3>
                    <a href="<?php echo url('dashboard/orders.php'); ?>" class="btn btn-sm btn-secondary">
                        View All
                    </a>
                </div>
                <div class="dashboard-card-body">
                    <?php if (!empty($recent_orders)): ?>
                        <div class="orders-table-wrapper">
                            <table class="orders-table">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Date</th>
                                        <th>Items</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_orders as $order): ?>
                                        <tr>
                                            <td>
                                                <span class="order-number">#<?php echo $order['order_number']; ?></span>
                                            </td>
                                            <td>
                                                <span class="order-date">
                                                    <?php echo formatDate($order['created_at']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php echo $order['item_count']; ?> items
                                            </td>
                                            <td>
                                                <span class="order-total">
                                                    <?php echo formatPrice($order['grand_total']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="order-status <?php echo $order['status']; ?>">
                                                    <i class="fas fa-circle"></i>
                                                    <?php echo ucfirst(str_replace('_', ' ', $order['status'])); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="order-actions">
                                                    <a href="<?php echo url('order-tracking.php?id=' . $order['id']); ?>" 
                                                       class="order-action-btn" title="Track Order">
                                                        <i class="fas fa-map-marker-alt"></i>
                                                    </a>
                                                    <a href="<?php echo url('dashboard/order-details.php?id=' . $order['id']); ?>" 
                                                       class="order-action-btn" title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-shopping-bag empty-state-icon"></i>
                            <h4>No orders yet</h4>
                            <p>Start ordering delicious food from our menu!</p>
                            <a href="<?php echo url('menu.php'); ?>" class="btn btn-primary">
                                Browse Menu
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="row">
                <div class="col-md-6" data-aos="fade-up">
                    <div class="dashboard-card">
                        <div class="dashboard-card-header">
                            <h3 class="dashboard-card-title">
                                <i class="fas fa-heart"></i> Favorites
                            </h3>
                        </div>
                        <div class="dashboard-card-body text-center">
                            <div class="stat-icon primary mx-auto mb-3">
                                <i class="fas fa-heart"></i>
                            </div>
                            <h4><?php echo $favorites_count; ?> Favorite Items</h4>
                            <p class="text-muted">Your saved favorite foods</p>
                            <a href="<?php echo url('dashboard/favorites.php'); ?>" class="btn btn-secondary">
                                View Favorites
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="dashboard-card">
                        <div class="dashboard-card-header">
                            <h3 class="dashboard-card-title">
                                <i class="fas fa-map-marker-alt"></i> Addresses
                            </h3>
                        </div>
                        <div class="dashboard-card-body text-center">
                            <div class="stat-icon success mx-auto mb-3">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <h4>Delivery Addresses</h4>
                            <p class="text-muted">Manage your saved addresses</p>
                            <a href="<?php echo url('dashboard/addresses.php'); ?>" class="btn btn-secondary">
                                Manage Addresses
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Mobile Sidebar Toggle -->
<button class="dashboard-sidebar-toggle">
    <i class="fas fa-bars"></i>
</button>

<?php include __DIR__ . '/../includes/footer.php'; ?>
