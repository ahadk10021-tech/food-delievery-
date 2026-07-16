<?php
/**
 * ============================================================
 * HEADER INCLUDE FILE
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 * This file contains the HTML head, navigation, and header
 * Include this at the top of every page
 * ============================================================
 */

// Ensure config is loaded
if (!defined('FOODIE_ACCESS')) {
    require_once __DIR__ . '/../config/config.php';
}

// Get current page for active menu highlighting
$current_page = basename($_SERVER['PHP_SELF'], '.php');
$cart_count = getCartCount();
$user = isLoggedIn() ? getCurrentUser() : null;
$notification_count = $user ? getUnreadNotificationCount($user['id']) : 0;

// Page-specific metadata
$page_meta = [
    'index' => [
        'title' => 'Home - ' . SITE_NAME,
        'description' => 'Order delicious food online with ' . SITE_NAME . '. Premium burgers, pizza, and more delivered to your doorstep.',
        'keywords' => 'food delivery, online ordering, burgers, pizza, restaurant'
    ],
    'menu' => [
        'title' => 'Menu - ' . SITE_NAME,
        'description' => 'Explore our extensive menu of delicious food items. From burgers to desserts, we have it all.',
        'keywords' => 'food menu, restaurant menu, online menu'
    ],
    'about' => [
        'title' => 'About Us - ' . SITE_NAME,
        'description' => 'Learn about ' . SITE_NAME . ' and our commitment to quality food and exceptional service.',
        'keywords' => 'about us, restaurant story, food quality'
    ],
    'contact' => [
        'title' => 'Contact Us - ' . SITE_NAME,
        'description' => 'Get in touch with ' . SITE_NAME . '. We\'re here to help with your orders and questions.',
        'keywords' => 'contact, customer service, support'
    ],
    'cart' => [
        'title' => 'Shopping Cart - ' . SITE_NAME,
        'description' => 'Review your cart and proceed to checkout.',
        'keywords' => 'cart, checkout, order'
    ],
    'login' => [
        'title' => 'Login - ' . SITE_NAME,
        'description' => 'Login to your ' . SITE_NAME . ' account to order food online.',
        'keywords' => 'login, sign in, account'
    ],
    'register' => [
        'title' => 'Register - ' . SITE_NAME,
        'description' => 'Create a new account at ' . SITE_NAME . ' and start ordering delicious food.',
        'keywords' => 'register, sign up, create account'
    ],
];

$meta = $page_meta[$current_page] ?? [
    'title' => SITE_NAME . ' - ' . SITE_TAGLINE,
    'description' => 'Premium food ordering experience with ' . SITE_NAME,
    'keywords' => 'food, delivery, restaurant'
];
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <!-- ============================================================
         META TAGS & SEO
         ============================================================ -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <!-- Primary Meta Tags -->
    <title><?php echo sanitize($meta['title']); ?></title>
    <meta name="title" content="<?php echo sanitize($meta['title']); ?>">
    <meta name="description" content="<?php echo sanitize($meta['description']); ?>">
    <meta name="keywords" content="<?php echo sanitize($meta['keywords']); ?>">
    <meta name="author" content="<?php echo SITE_NAME; ?>">
    <meta name="robots" content="index, follow">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo currentUrl(); ?>">
    <meta property="og:title" content="<?php echo sanitize($meta['title']); ?>">
    <meta property="og:description" content="<?php echo sanitize($meta['description']); ?>">
    <meta property="og:image" content="<?php echo asset('images/og-image.jpg'); ?>">
    <meta property="og:site_name" content="<?php echo SITE_NAME; ?>">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="<?php echo currentUrl(); ?>">
    <meta property="twitter:title" content="<?php echo sanitize($meta['title']); ?>">
    <meta property="twitter:description" content="<?php echo sanitize($meta['description']); ?>">
    <meta property="twitter:image" content="<?php echo asset('images/og-image.jpg'); ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo asset('images/favicon.png'); ?>">
    <link rel="apple-touch-icon" href="<?php echo asset('images/apple-touch-icon.png'); ?>">
    
    <!-- ============================================================
         EXTERNAL CSS LIBRARIES
         ============================================================ -->
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700;800;900&display=swap" rel="stylesheet">
    
    <!-- ============================================================
         CUSTOM CSS
         ============================================================ -->
    <link rel="stylesheet" href="<?php echo asset('css/variables.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset('css/base.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset('css/components.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset('css/header.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset('css/animations.css'); ?>">
    
    <?php if ($current_page === 'index'): ?>
    <link rel="stylesheet" href="<?php echo asset('css/home.css'); ?>">
    <?php endif; ?>
    
    <?php if ($current_page === 'menu'): ?>
    <link rel="stylesheet" href="<?php echo asset('css/menu.css'); ?>">
    <?php endif; ?>
    
    <?php if (in_array($current_page, ['cart', 'checkout'])): ?>
    <link rel="stylesheet" href="<?php echo asset('css/cart.css'); ?>">
    <?php endif; ?>
    
    <?php if (in_array($current_page, ['login', 'register', 'forgot-password'])): ?>
    <link rel="stylesheet" href="<?php echo asset('css/auth.css'); ?>">
    <?php endif; ?>
    
    <?php if ($current_page === 'dashboard' || strpos($_SERVER['PHP_SELF'], '/dashboard/') !== false): ?>
    <link rel="stylesheet" href="<?php echo asset('css/dashboard.css'); ?>">
    <?php endif; ?>
    
    <!-- ============================================================
         CUSTOM INLINE STYLES (Critical CSS)
         ============================================================ -->
    <style>
        /* Prevent FOUC (Flash of Unstyled Content) */
        body {
            opacity: 0;
            transition: opacity 0.3s ease-in;
        }
        body.loaded {
            opacity: 1;
        }
        
        /* Loading screen */
        #preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 99999;
            transition: opacity 0.5s ease-out;
        }
        
        #preloader.hidden {
            opacity: 0;
            pointer-events: none;
        }
        
        .loader {
            width: 60px;
            height: 60px;
            border: 3px solid rgba(255, 107, 53, 0.1);
            border-top-color: #ff6b35;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>

<body class="<?php echo $current_page; ?>-page">
    <!-- ============================================================
         PRELOADER
         ============================================================ -->
    <div id="preloader">
        <div class="loader"></div>
    </div>
    
    <!-- ============================================================
         HEADER & NAVIGATION
         ============================================================ -->
    <header class="site-header" id="siteHeader">
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <!-- Logo -->
                <a class="navbar-brand" href="<?php echo url('index.php'); ?>">
                    <div class="logo-wrapper">
                        <div class="logo-icon">
                            <i class="fas fa-utensils"></i>
                        </div>
                        <span class="logo-text">Foodie<span class="logo-accent">3D</span></span>
                    </div>
                </a>
                
                <!-- Mobile Toggle Button -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" 
                        aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="toggler-icon">
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                </button>
                
                <!-- Navigation Menu -->
                <div class="collapse navbar-collapse" id="mainNav">
                    <ul class="navbar-nav mx-auto">
                        <li class="nav-item">
                            <a class="nav-link <?php echo $current_page === 'index' ? 'active' : ''; ?>" 
                               href="<?php echo url('index.php'); ?>">
                                <i class="fas fa-home"></i> Home
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $current_page === 'menu' ? 'active' : ''; ?>" 
                               href="<?php echo url('menu.php'); ?>">
                                <i class="fas fa-book-open"></i> Menu
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle <?php echo in_array($current_page, ['categories', 'special-offers']) ? 'active' : ''; ?>" 
                               href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-th-large"></i> Categories
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?php echo url('categories.php'); ?>">All Categories</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <?php
                                // Fetch top categories for dropdown
                                try {
                                    $db = getDB();
                                    $stmt = $db->prepare("SELECT name, slug FROM categories WHERE is_active = 1 ORDER BY sort_order ASC LIMIT 6");
                                    $stmt->execute();
                                    $categories = $stmt->fetchAll();
                                    foreach ($categories as $cat):
                                ?>
                                    <li>
                                        <a class="dropdown-item" href="<?php echo url('menu.php?category=' . $cat['slug']); ?>">
                                            <?php echo sanitize($cat['name']); ?>
                                        </a>
                                    </li>
                                <?php 
                                    endforeach;
                                } catch (Exception $e) {
                                    // Silently fail
                                }
                                ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?php echo url('special-offers.php'); ?>">
                                    <i class="fas fa-fire text-warning"></i> Special Offers
                                </a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $current_page === 'special-offers' ? 'active' : ''; ?>" 
                               href="<?php echo url('special-offers.php'); ?>">
                                <i class="fas fa-fire"></i> Offers
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $current_page === 'about' ? 'active' : ''; ?>" 
                               href="<?php echo url('about.php'); ?>">
                                <i class="fas fa-info-circle"></i> About
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $current_page === 'contact' ? 'active' : ''; ?>" 
                               href="<?php echo url('contact.php'); ?>">
                                <i class="fas fa-envelope"></i> Contact
                            </a>
                        </li>
                    </ul>
                    
                    <!-- Right Side Actions -->
                    <div class="navbar-actions">
                        <!-- Dark Mode Toggle -->
                        <button class="theme-toggle" id="themeToggle" aria-label="Toggle dark mode">
                            <i class="fas fa-moon"></i>
                            <i class="fas fa-sun"></i>
                        </button>
                        
                        <!-- Search Button -->
                        <button class="search-toggle" data-bs-toggle="modal" data-bs-target="#searchModal" aria-label="Search">
                            <i class="fas fa-search"></i>
                        </button>
                        
                        <?php if (isLoggedIn()): ?>
                            <!-- Notifications -->
                            <div class="notifications-dropdown">
                                <button class="notification-btn" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-bell"></i>
                                    <?php if ($notification_count > 0): ?>
                                        <span class="badge"><?php echo $notification_count; ?></span>
                                    <?php endif; ?>
                                </button>
                                <div class="dropdown-menu dropdown-menu-end notifications-menu">
                                    <div class="notifications-header">
                                        <h6>Notifications</h6>
                                        <a href="<?php echo url('dashboard/notifications.php'); ?>" class="view-all">View All</a>
                                    </div>
                                    <div class="notifications-list" id="notificationsList">
                                        <div class="loading-notifications">
                                            <div class="spinner-border spinner-border-sm"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Cart -->
                            <a href="<?php echo url('cart.php'); ?>" class="cart-btn" aria-label="Shopping Cart">
                                <i class="fas fa-shopping-cart"></i>
                                <?php if ($cart_count > 0): ?>
                                    <span class="cart-count"><?php echo $cart_count; ?></span>
                                <?php endif; ?>
                            </a>
                            
                            <!-- User Menu -->
                            <div class="user-dropdown">
                                <button class="user-btn" data-bs-toggle="dropdown" aria-expanded="false">
                                    <img src="<?php echo getAvatar($user['profile_picture'] ?? null); ?>" 
                                         alt="<?php echo sanitize($user['first_name']); ?>" 
                                         class="user-avatar">
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end user-menu">
                                    <li class="user-info">
                                        <div class="d-flex align-items-center">
                                            <img src="<?php echo getAvatar($user['profile_picture'] ?? null); ?>" 
                                                 alt="<?php echo sanitize($user['first_name']); ?>" 
                                                 class="user-avatar-lg">
                                            <div class="ms-2">
                                                <h6 class="mb-0"><?php echo sanitize($user['first_name'] . ' ' . $user['last_name']); ?></h6>
                                                <small class="text-muted"><?php echo sanitize($user['email']); ?></small>
                                            </div>
                                        </div>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item" href="<?php echo url('dashboard/index.php'); ?>">
                                            <i class="fas fa-tachometer-alt"></i> Dashboard
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="<?php echo url('dashboard/orders.php'); ?>">
                                            <i class="fas fa-box"></i> My Orders
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="<?php echo url('dashboard/favorites.php'); ?>">
                                            <i class="fas fa-heart"></i> Favorites
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="<?php echo url('dashboard/profile.php'); ?>">
                                            <i class="fas fa-user"></i> Profile
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item text-danger" href="<?php echo url('logout.php'); ?>">
                                            <i class="fas fa-sign-out-alt"></i> Logout
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        <?php else: ?>
                            <!-- Cart -->
                            <a href="<?php echo url('cart.php'); ?>" class="cart-btn" aria-label="Shopping Cart">
                                <i class="fas fa-shopping-cart"></i>
                                <?php if ($cart_count > 0): ?>
                                    <span class="cart-count"><?php echo $cart_count; ?></span>
                                <?php endif; ?>
                            </a>
                            
                            <!-- Login/Register Buttons -->
                            <div class="auth-buttons">
                                <a href="<?php echo url('login.php'); ?>" class="btn btn-outline-light btn-sm">
                                    <i class="fas fa-sign-in-alt"></i> Login
                                </a>
                                <a href="<?php echo url('register.php'); ?>" class="btn btn-primary btn-sm">
                                    <i class="fas fa-user-plus"></i> Register
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </nav>
    </header>
    
    <!-- ============================================================
         SEARCH MODAL
         ============================================================ -->
    <div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="searchModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content glass-modal">
                <div class="modal-header border-0">
                    <h5 class="modal-title" id="searchModalLabel">
                        <i class="fas fa-search me-2"></i>Search Food
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="<?php echo url('menu.php'); ?>" method="GET" class="search-form">
                        <div class="input-group input-group-lg">
                            <input type="text" class="form-control search-input" name="search" 
                                   placeholder="Search for burgers, pizza, drinks..." 
                                   autocomplete="off" autofocus>
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-search"></i> Search
                            </button>
                        </div>
                        <div class="search-suggestions mt-3">
                            <p class="text-muted small mb-2">Popular Searches:</p>
                            <div class="suggestion-tags">
                                <a href="<?php echo url('menu.php?search=burger'); ?>" class="suggestion-tag">Burger</a>
                                <a href="<?php echo url('menu.php?search=pizza'); ?>" class="suggestion-tag">Pizza</a>
                                <a href="<?php echo url('menu.php?search=fries'); ?>" class="suggestion-tag">Fries</a>
                                <a href="<?php echo url('menu.php?search=coffee'); ?>" class="suggestion-tag">Coffee</a>
                                <a href="<?php echo url('menu.php?search=dessert'); ?>" class="suggestion-tag">Dessert</a>
                            </div>
                        </div>
                    </form>
                    <div id="searchResults" class="search-results mt-4" style="display: none;"></div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- ============================================================
         FLASH MESSAGES
         ============================================================ -->
    <?php 
    $flash_html = displayFlashMessages();
    if ($flash_html):
    ?>
    <div class="container mt-4">
        <?php echo $flash_html; ?>
    </div>
    <?php endif; ?>
    
    <!-- ============================================================
         MAIN CONTENT WRAPPER
         ============================================================ -->
    <main class="main-content">
