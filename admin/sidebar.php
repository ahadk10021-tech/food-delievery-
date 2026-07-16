<?php
/**
 * ============================================================
 * ADMIN SIDEBAR
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 */

if (!defined('FOODIE_ACCESS')) {
    require_once __DIR__ . '/../config/config.php';
}

$current_page = basename($_SERVER['PHP_SELF'], '.php');
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
?>

<aside class="admin-sidebar">
    <!-- Brand -->
    <div class="admin-sidebar-brand">
        <div class="logo-icon">
            <i class="fas fa-utensils"></i>
        </div>
        <div class="logo-text">
            Foodie<span class="logo-accent">3D</span>
        </div>
    </div>
    
    <!-- Navigation -->
    <nav class="admin-sidebar-nav">
        <div class="admin-sidebar-section">Main</div>
        
        <a href="<?php echo url('admin/index.php'); ?>" 
           class="admin-sidebar-link <?php echo $current_page === 'index' && $current_dir === 'admin' ? 'active' : ''; ?>">
            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
        
        <div class="admin-sidebar-section">Management</div>
        
        <a href="<?php echo url('admin/orders.php'); ?>" 
           class="admin-sidebar-link <?php echo $current_page === 'orders' || $current_page === 'view' ? 'active' : ''; ?>">
            <i class="fas fa-shopping-bag"></i>
            <span>Orders</span>
            <?php if ($pending_orders > 0): ?>
                <span class="badge"><?php echo $pending_orders; ?></span>
            <?php endif; ?>
        </a>
        
        <a href="<?php echo url('admin/foods.php'); ?>" 
           class="admin-sidebar-link <?php echo $current_page === 'foods' || $current_page === 'add' || $current_page === 'edit' ? 'active' : ''; ?>">
            <i class="fas fa-utensils"></i>
            <span>Foods</span>
        </a>
        
        <a href="<?php echo url('admin/categories.php'); ?>" 
           class="admin-sidebar-link <?php echo $current_page === 'categories' ? 'active' : ''; ?>">
            <i class="fas fa-tags"></i>
            <span>Categories</span>
        </a>
        
        <a href="<?php echo url('admin/users.php'); ?>" 
           class="admin-sidebar-link <?php echo $current_page === 'users' ? 'active' : ''; ?>">
            <i class="fas fa-users"></i>
            <span>Users</span>
        </a>
        
        <div class="admin-sidebar-section">Marketing</div>
        
        <a href="<?php echo url('admin/coupons.php'); ?>" 
           class="admin-sidebar-link <?php echo $current_page === 'coupons' ? 'active' : ''; ?>">
            <i class="fas fa-ticket-alt"></i>
            <span>Coupons</span>
        </a>
        
        <a href="<?php echo url('admin/reviews.php'); ?>" 
           class="admin-sidebar-link <?php echo $current_page === 'reviews' ? 'active' : ''; ?>">
            <i class="fas fa-star"></i>
            <span>Reviews</span>
        </a>
        
        <div class="admin-sidebar-section">Communication</div>
        
        <a href="<?php echo url('admin/messages.php'); ?>" 
           class="admin-sidebar-link <?php echo $current_page === 'messages' ? 'active' : ''; ?>">
            <i class="fas fa-envelope"></i>
            <span>Messages</span>
            <?php if ($unread_messages > 0): ?>
                <span class="badge"><?php echo $unread_messages; ?></span>
            <?php endif; ?>
        </a>
        
        <a href="<?php echo url('admin/newsletter.php'); ?>" 
           class="admin-sidebar-link <?php echo $current_page === 'newsletter' ? 'active' : ''; ?>">
            <i class="fas fa-paper-plane"></i>
            <span>Newsletter</span>
        </a>
        
        <div class="admin-sidebar-section">Analytics</div>
        
        <a href="<?php echo url('admin/reports.php'); ?>" 
           class="admin-sidebar-link <?php echo $current_page === 'reports' ? 'active' : ''; ?>">
            <i class="fas fa-chart-bar"></i>
            <span>Reports</span>
        </a>
        
        <a href="<?php echo url('admin/analytics.php'); ?>" 
           class="admin-sidebar-link <?php echo $current_page === 'analytics' ? 'active' : ''; ?>">
            <i class="fas fa-chart-line"></i>
            <span>Analytics</span>
        </a>
        
        <div class="admin-sidebar-section">Settings</div>
        
        <a href="<?php echo url('admin/settings.php'); ?>" 
           class="admin-sidebar-link <?php echo $current_page === 'settings' ? 'active' : ''; ?>">
            <i class="fas fa-cog"></i>
            <span>Settings</span>
        </a>
        
        <a href="<?php echo url('admin/profile.php'); ?>" 
           class="admin-sidebar-link <?php echo $current_page === 'profile' ? 'active' : ''; ?>">
            <i class="fas fa-user-circle"></i>
            <span>Profile</span>
        </a>
        
        <div class="admin-sidebar-section">Account</div>
        
        <a href="<?php echo url('index.php'); ?>" class="admin-sidebar-link" target="_blank">
            <i class="fas fa-external-link-alt"></i>
            <span>View Site</span>
        </a>
        
        <a href="<?php echo url('admin/logout.php'); ?>" class="admin-sidebar-link" style="color: #dc3545;">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </nav>
</aside>

<!-- Mobile Toggle Button -->
<button class="admin-sidebar-toggle d-lg-none" onclick="toggleSidebar()">
    <i class="fas fa-bars"></i>
</button>

<style>
.admin-sidebar-toggle {
    position: fixed;
    top: 1rem;
    left: 1rem;
    z-index: 1001;
    width: 45px;
    height: 45px;
    background: var(--admin-primary);
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 1.25rem;
    cursor: pointer;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

@media (max-width: 991px) {
    .admin-sidebar {
        transform: translateX(-100%);
        transition: transform 0.3s ease;
    }
    
    .admin-sidebar.show {
        transform: translateX(0);
    }
}
</style>

<script>
function toggleSidebar() {
    const sidebar = document.querySelector('.admin-sidebar');
    sidebar.classList.toggle('show');
}

// Close sidebar when clicking outside on mobile
document.addEventListener('click', function(e) {
    if (window.innerWidth <= 991) {
        const sidebar = document.querySelector('.admin-sidebar');
        const toggle = document.querySelector('.admin-sidebar-toggle');
        
        if (!sidebar.contains(e.target) && !toggle.contains(e.target)) {
            sidebar.classList.remove('show');
        }
    }
});
</script>
