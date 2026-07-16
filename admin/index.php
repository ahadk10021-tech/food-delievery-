<?php
/**
 * ============================================================
 * ADMIN DASHBOARD
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 * Admin panel main dashboard with statistics and management
 * ============================================================
 */

require_once __DIR__ . '/../config/config.php';

// Require admin login
if (!isset($_SESSION['admin_id'])) {
    redirect('admin/login.php');
}

$page_title = 'Admin Dashboard';
$admin = $_SESSION['admin_data'];

// Fetch dashboard statistics
try {
    $db = getDB();
    
    // Today's date
    $today = date('Y-m-d');
    $this_month = date('Y-m');
    
    // Total statistics
    $stats = [
        'total_orders' => getTableCount('orders'),
        'total_users' => getTableCount('users', 'is_active = ?', [1]),
        'total_foods' => getTableCount('foods', 'is_available = ?', [1]),
        'total_revenue' => 0,
        'today_orders' => 0,
        'today_revenue' => 0,
        'pending_orders' => getTableCount('orders', 'status = ?', ['pending']),
        'completed_orders' => getTableCount('orders', 'status = ?', ['delivered']),
    ];
    
    // Total revenue
    $stmt = $db->prepare("SELECT SUM(grand_total) as total FROM orders WHERE status = 'delivered'");
    $stmt->execute();
    $stats['total_revenue'] = $stmt->fetch()['total'] ?? 0;
    
    // Today's orders
    $stmt = $db->prepare("SELECT COUNT(*) as count, SUM(grand_total) as revenue FROM orders WHERE DATE(created_at) = ?");
    $stmt->execute([$today]);
    $today_data = $stmt->fetch();
    $stats['today_orders'] = $today_data['count'];
    $stats['today_revenue'] = $today_data['revenue'] ?? 0;
    
    // Recent orders (last 10)
    $stmt = $db->prepare("
        SELECT o.*, u.first_name, u.last_name 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        ORDER BY o.created_at DESC 
        LIMIT 10
    ");
    $stmt->execute();
    $recent_orders = $stmt->fetchAll();
    
    // Top selling foods (last 30 days)
    $stmt = $db->prepare("
        SELECT f.name, f.image, SUM(oi.quantity) as total_sold, SUM(oi.total_price) as revenue
        FROM order_items oi
        JOIN foods f ON oi.food_id = f.id
        JOIN orders o ON oi.order_id = o.id
        WHERE o.status = 'delivered' AND o.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
        GROUP BY f.id
        ORDER BY total_sold DESC
        LIMIT 5
    ");
    $stmt->execute();
    $top_foods = $stmt->fetchAll();
    
    // Revenue chart data (last 7 days)
    $stmt = $db->prepare("
        SELECT DATE(created_at) as date, 
               COUNT(*) as orders, 
               SUM(grand_total) as revenue
        FROM orders 
        WHERE status = 'delivered' AND created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
        GROUP BY DATE(created_at)
        ORDER BY date ASC
    ");
    $stmt->execute();
    $revenue_chart = $stmt->fetchAll();
    
} catch (Exception $e) {
    error_log("Admin dashboard error: " . $e->getMessage());
    $stats = array_fill_keys(['total_orders', 'total_users', 'total_foods', 'total_revenue', 
                              'today_orders', 'today_revenue', 'pending_orders', 'completed_orders'], 0);
    $recent_orders = [];
    $top_foods = [];
    $revenue_chart = [];
}

include __DIR__ . '/header.php';
?>

<div class="admin-dashboard">
    <!-- Sidebar -->
    <?php include __DIR__ . '/sidebar.php'; ?>
    
    <!-- Main Content -->
    <main class="admin-main">
        <div class="admin-header">
            <div>
                <h1 class="admin-title">Dashboard</h1>
                <p class="admin-subtitle">Welcome back, <?php echo sanitize($admin['full_name']); ?>!</p>
            </div>
            <div class="admin-header-actions">
                <a href="<?php echo url('admin/foods/add.php'); ?>" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Food
                </a>
            </div>
        </div>
        
        <!-- Statistics Cards -->
        <div class="admin-stats-grid">
            <div class="admin-stat-card" data-aos="fade-up">
                <div class="admin-stat-icon bg-primary">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <div class="admin-stat-info">
                    <h3 class="admin-stat-value"><?php echo number_format($stats['total_orders']); ?></h3>
                    <p class="admin-stat-label">Total Orders</p>
                    <span class="admin-stat-change positive">
                        <i class="fas fa-arrow-up"></i> <?php echo $stats['today_orders']; ?> today
                    </span>
                </div>
            </div>
            
            <div class="admin-stat-card" data-aos="fade-up" data-aos-delay="100">
                <div class="admin-stat-icon bg-success">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <div class="admin-stat-info">
                    <h3 class="admin-stat-value"><?php echo formatPrice($stats['total_revenue']); ?></h3>
                    <p class="admin-stat-label">Total Revenue</p>
                    <span class="admin-stat-change positive">
                        <i class="fas fa-arrow-up"></i> <?php echo formatPrice($stats['today_revenue']); ?> today
                    </span>
                </div>
            </div>
            
            <div class="admin-stat-card" data-aos="fade-up" data-aos-delay="200">
                <div class="admin-stat-icon bg-info">
                    <i class="fas fa-users"></i>
                </div>
                <div class="admin-stat-info">
                    <h3 class="admin-stat-value"><?php echo number_format($stats['total_users']); ?></h3>
                    <p class="admin-stat-label">Total Users</p>
                    <span class="admin-stat-change">Active customers</span>
                </div>
            </div>
            
            <div class="admin-stat-card" data-aos="fade-up" data-aos-delay="300">
                <div class="admin-stat-icon bg-warning">
                    <i class="fas fa-utensils"></i>
                </div>
                <div class="admin-stat-info">
                    <h3 class="admin-stat-value"><?php echo number_format($stats['total_foods']); ?></h3>
                    <p class="admin-stat-label">Food Items</p>
                    <span class="admin-stat-change">Available items</span>
                </div>
            </div>
        </div>
        
        <!-- Charts Row -->
        <div class="row">
            <!-- Revenue Chart -->
            <div class="col-lg-8" data-aos="fade-up">
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3 class="admin-card-title">
                            <i class="fas fa-chart-line"></i> Revenue Overview
                        </h3>
                        <select class="form-select form-select-sm" style="width: auto;">
                            <option>Last 7 Days</option>
                            <option>Last 30 Days</option>
                            <option>Last 3 Months</option>
                        </select>
                    </div>
                    <div class="admin-card-body">
                        <canvas id="revenueChart" height="300"></canvas>
                    </div>
                </div>
            </div>
            
            <!-- Order Status -->
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3 class="admin-card-title">
                            <i class="fas fa-tasks"></i> Order Status
                        </h3>
                    </div>
                    <div class="admin-card-body">
                        <canvas id="orderStatusChart" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Orders & Top Foods -->
        <div class="row">
            <!-- Recent Orders -->
            <div class="col-lg-8" data-aos="fade-up">
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3 class="admin-card-title">
                            <i class="fas fa-history"></i> Recent Orders
                        </h3>
                        <a href="<?php echo url('admin/orders.php'); ?>" class="btn btn-sm btn-secondary">
                            View All
                        </a>
                    </div>
                    <div class="admin-card-body">
                        <div class="table-responsive">
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Customer</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_orders as $order): ?>
                                        <tr>
                                            <td>
                                                <strong>#<?php echo $order['order_number']; ?></strong>
                                            </td>
                                            <td>
                                                <?php echo sanitize($order['first_name'] . ' ' . $order['last_name']); ?>
                                            </td>
                                            <td>
                                                <strong><?php echo formatPrice($order['grand_total']); ?></strong>
                                            </td>
                                            <td>
                                                <span class="status-badge status-<?php echo $order['status']; ?>">
                                                    <?php echo ucfirst(str_replace('_', ' ', $order['status'])); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php echo timeAgo($order['created_at']); ?>
                                            </td>
                                            <td>
                                                <a href="<?php echo url('admin/orders/view.php?id=' . $order['id']); ?>" 
                                                   class="btn btn-sm btn-icon btn-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Top Selling Foods -->
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3 class="admin-card-title">
                            <i class="fas fa-fire"></i> Top Selling Foods
                        </h3>
                    </div>
                    <div class="admin-card-body">
                        <div class="top-foods-list">
                            <?php foreach ($top_foods as $index => $food): ?>
                                <div class="top-food-item">
                                    <div class="top-food-rank">#<?php echo $index + 1; ?></div>
                                    <img src="<?php echo getFoodImage($food['image']); ?>" 
                                         alt="<?php echo sanitize($food['name']); ?>" 
                                         class="top-food-image">
                                    <div class="top-food-info">
                                        <h4 class="top-food-name"><?php echo sanitize($food['name']); ?></h4>
                                        <p class="top-food-stats">
                                            <?php echo $food['total_sold']; ?> sold • 
                                            <?php echo formatPrice($food['revenue']); ?>
                                        </p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="admin-card" data-aos="fade-up">
            <div class="admin-card-header">
                <h3 class="admin-card-title">
                    <i class="fas fa-bolt"></i> Quick Actions
                </h3>
            </div>
            <div class="admin-card-body">
                <div class="quick-actions-grid">
                    <a href="<?php echo url('admin/foods.php'); ?>" class="quick-action-btn">
                        <i class="fas fa-utensils"></i>
                        <span>Manage Foods</span>
                    </a>
                    <a href="<?php echo url('admin/orders.php'); ?>" class="quick-action-btn">
                        <i class="fas fa-shopping-bag"></i>
                        <span>View Orders</span>
                    </a>
                    <a href="<?php echo url('admin/users.php'); ?>" class="quick-action-btn">
                        <i class="fas fa-users"></i>
                        <span>Manage Users</span>
                    </a>
                    <a href="<?php echo url('admin/categories.php'); ?>" class="quick-action-btn">
                        <i class="fas fa-tags"></i>
                        <span>Categories</span>
                    </a>
                    <a href="<?php echo url('admin/coupons.php'); ?>" class="quick-action-btn">
                        <i class="fas fa-ticket-alt"></i>
                        <span>Coupons</span>
                    </a>
                    <a href="<?php echo url('admin/reports.php'); ?>" class="quick-action-btn">
                        <i class="fas fa-chart-bar"></i>
                        <span>Reports</span>
                    </a>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Chart.js Scripts -->
<script>
// Revenue Chart
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
const revenueData = {
    labels: <?php echo json_encode(array_map(function($item) {
        return date('M d', strtotime($item['date']));
    }, $revenue_chart)); ?>,
    datasets: [{
        label: 'Revenue',
        data: <?php echo json_encode(array_column($revenue_chart, 'revenue')); ?>,
        borderColor: '#ff6b35',
        backgroundColor: 'rgba(255, 107, 53, 0.1)',
        tension: 0.4,
        fill: true
    }]
};

new Chart(revenueCtx, {
    type: 'line',
    data: revenueData,
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return '₨' + value.toLocaleString();
                    }
                }
            }
        }
    }
});

// Order Status Chart
const statusCtx = document.getElementById('orderStatusChart').getContext('2d');
const statusData = {
    labels: ['Pending', 'Completed', 'Cancelled'],
    datasets: [{
        data: [
            <?php echo $stats['pending_orders']; ?>,
            <?php echo $stats['completed_orders']; ?>,
            <?php echo $stats['total_orders'] - $stats['pending_orders'] - $stats['completed_orders']; ?>
        ],
        backgroundColor: [
            '#ffc107',
            '#28a745',
            '#dc3545'
        ],
        borderWidth: 0
    }]
};

new Chart(statusCtx, {
    type: 'doughnut',
    data: statusData,
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
</script>

<?php include __DIR__ . '/footer.php'; ?>
