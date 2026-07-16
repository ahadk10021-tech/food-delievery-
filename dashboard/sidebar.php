<?php
/**
 * ============================================================
 * DASHBOARD SIDEBAR
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 */

if (!defined('FOODIE_ACCESS')) {
    require_once __DIR__ . '/../config/config.php';
}

$user = getCurrentUser();
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>

<aside class="dashboard-sidebar">
    <!-- Profile Section -->
    <div class="sidebar-profile">
        <img src="<?php echo getAvatar($user['profile_picture']); ?>" 
             alt="<?php echo sanitize($user['first_name']); ?>" 
             class="sidebar-avatar">
        <h4 class="sidebar-name">
            <?php echo sanitize($user['first_name'] . ' ' . $user['last_name']); ?>
        </h4>
        <p class="sidebar-email"><?php echo sanitize($user['email']); ?></p>
    </div>
    
    <!-- Navigation -->
    <nav class="sidebar-nav">
        <ul>
            <li class="sidebar-nav-item">
                <a href="<?php echo url('dashboard/index.php'); ?>" 
                   class="sidebar-nav-link <?php echo $current_page === 'index' ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            
            <li class="sidebar-nav-item">
                <a href="<?php echo url('dashboard/orders.php'); ?>" 
                   class="sidebar-nav-link <?php echo $current_page === 'orders' ? 'active' : ''; ?>">
                    <i class="fas fa-shopping-bag"></i>
                    <span>My Orders</span>
                    <span class="badge badge-primary"><?php echo $pending_orders ?? 0; ?></span>
                </a>
            </li>
            
            <li class="sidebar-nav-item">
                <a href="<?php echo url('dashboard/favorites.php'); ?>" 
                   class="sidebar-nav-link <?php echo $current_page === 'favorites' ? 'active' : ''; ?>">
                    <i class="fas fa-heart"></i>
                    <span>Favorites</span>
                </a>
            </li>
            
            <li class="sidebar-nav-item">
                <a href="<?php echo url('dashboard/addresses.php'); ?>" 
                   class="sidebar-nav-link <?php echo $current_page === 'addresses' ? 'active' : ''; ?>">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Addresses</span>
                </a>
            </li>
            
            <li class="sidebar-nav-item">
                <a href="<?php echo url('dashboard/profile.php'); ?>" 
                   class="sidebar-nav-link <?php echo $current_page === 'profile' ? 'active' : ''; ?>">
                    <i class="fas fa-user"></i>
                    <span>Profile</span>
                </a>
            </li>
            
            <li class="sidebar-divider"></li>
            
            <li class="sidebar-nav-item">
                <a href="<?php echo url('dashboard/notifications.php'); ?>" 
                   class="sidebar-nav-link <?php echo $current_page === 'notifications' ? 'active' : ''; ?>">
                    <i class="fas fa-bell"></i>
                    <span>Notifications</span>
                </a>
            </li>
            
            <li class="sidebar-nav-item">
                <a href="<?php echo url('dashboard/settings.php'); ?>" 
                   class="sidebar-nav-link <?php echo $current_page === 'settings' ? 'active' : ''; ?>">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
            </li>
            
            <li class="sidebar-divider"></li>
            
            <li class="sidebar-nav-item">
                <a href="<?php echo url('logout.php'); ?>" class="sidebar-nav-link text-danger">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </nav>
</aside>

<!-- Sidebar Overlay (Mobile) -->
<div class="sidebar-overlay"></div>
