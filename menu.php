<?php
/**
 * ============================================================
 * MENU PAGE
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 * Browse and filter food items
 * ============================================================
 */

require_once __DIR__ . '/config/config.php';

$page_title = 'Menu';
$page_description = 'Browse our complete menu of delicious food items.';

// Get filter parameters
$category_slug = isset($_GET['category']) ? sanitize($_GET['category']) : null;
$search_query = isset($_GET['search']) ? sanitize($_GET['search']) : null;
$sort_by = isset($_GET['sort']) ? sanitize($_GET['sort']) : 'popular';
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$items_per_page = ITEMS_PER_PAGE;

try {
    $db = getDB();
    
    // Fetch all categories for sidebar
    $stmt = $db->prepare("
        SELECT c.*, COUNT(f.id) as food_count 
        FROM categories c 
        LEFT JOIN foods f ON c.id = f.category_id AND f.is_available = 1 
        WHERE c.is_active = 1 
        GROUP BY c.id 
        ORDER BY c.sort_order ASC
    ");
    $stmt->execute();
    $categories = $stmt->fetchAll();
    
    // Build query for foods
    $where = ['f.is_available = 1'];
    $params = [];
    
    // Category filter
    if ($category_slug) {
        $where[] = 'c.slug = ?';
        $params[] = $category_slug;
    }
    
    // Search filter
    if ($search_query) {
        $where[] = '(f.name LIKE ? OR f.description LIKE ? OR f.tags LIKE ?)';
        $search_param = '%' . $search_query . '%';
        $params[] = $search_param;
        $params[] = $search_param;
        $params[] = $search_param;
    }
    
    $where_clause = implode(' AND ', $where);
    
    // Sort options
    $order_by = 'f.created_at DESC';
    switch ($sort_by) {
        case 'price_low':
            $order_by = 'f.price ASC';
            break;
        case 'price_high':
            $order_by = 'f.price DESC';
            break;
        case 'rating':
            $order_by = 'f.avg_rating DESC';
            break;
        case 'popular':
            $order_by = 'f.total_orders DESC';
            break;
        case 'newest':
            $order_by = 'f.created_at DESC';
            break;
    }
    
    // Count total items
    $count_sql = "
        SELECT COUNT(*) as total 
        FROM foods f 
        JOIN categories c ON f.category_id = c.id 
        WHERE {$where_clause}
    ";
    $stmt = $db->prepare($count_sql);
    $stmt->execute($params);
    $total_items = $stmt->fetch()['total'];
    $total_pages = ceil($total_items / $items_per_page);
    
    // Fetch foods with pagination
    $offset = ($current_page - 1) * $items_per_page;
    $sql = "
        SELECT f.*, c.name as category_name, c.slug as category_slug
        FROM foods f 
        JOIN categories c ON f.category_id = c.id 
        WHERE {$where_clause}
        ORDER BY {$order_by}
        LIMIT {$items_per_page} OFFSET {$offset}
    ";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $foods = $stmt->fetchAll();
    
} catch (Exception $e) {
    error_log("Menu page error: " . $e->getMessage());
    $categories = [];
    $foods = [];
    $total_items = 0;
    $total_pages = 0;
}

include __DIR__ . '/includes/header.php';
?>

<!-- ============================================================
     MENU HERO
     ============================================================ -->
<section class="menu-hero">
    <div class="container">
        <h1 class="menu-hero-title" data-aos="fade-up">Our Menu</h1>
        <p class="menu-hero-subtitle" data-aos="fade-up" data-aos-delay="100">
            Discover our delicious selection of food items
        </p>
        <div class="menu-breadcrumb" data-aos="fade-up" data-aos-delay="200">
            <a href="<?php echo url('index.php'); ?>">Home</a>
            <span class="separator">/</span>
            <span class="current">Menu</span>
        </div>
    </div>
</section>

<!-- ============================================================
     MENU SECTION
     ============================================================ -->
<section class="menu-section section">
    <div class="container">
        <!-- Mobile Filter Toggle -->
        <button class="mobile-filter-toggle">
            <i class="fas fa-filter"></i> Filters
        </button>
        
        <div class="menu-layout">
            <!-- Sidebar Filters -->
            <aside class="menu-sidebar">
                <button class="sidebar-close">
                    <i class="fas fa-times"></i>
                </button>
                
                <!-- Search Filter -->
                <div class="filter-card">
                    <h3 class="filter-card-title">
                        <i class="fas fa-search"></i> Search
                    </h3>
                    <div class="search-filter">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" class="form-control" placeholder="Search foods..." 
                               value="<?php echo $search_query; ?>">
                    </div>
                </div>
                
                <!-- Category Filter -->
                <div class="filter-card">
                    <h3 class="filter-card-title">
                        <i class="fas fa-th-large"></i> Categories
                    </h3>
                    <ul class="category-list">
                        <li class="category-item">
                            <a href="<?php echo url('menu.php'); ?>" 
                               class="category-link <?php echo !$category_slug ? 'active' : ''; ?>">
                                <span class="category-name">
                                    <i class="fas fa-utensils"></i> All Items
                                </span>
                                <span class="category-count"><?php echo $total_items; ?></span>
                            </a>
                        </li>
                        <?php foreach ($categories as $cat): ?>
                            <li class="category-item">
                                <a href="<?php echo url('menu.php?category=' . $cat['slug']); ?>" 
                                   class="category-link <?php echo $category_slug === $cat['slug'] ? 'active' : ''; ?>">
                                    <span class="category-name">
                                        <i class="fas <?php echo $cat['icon'] ?: 'fa-utensils'; ?>"></i>
                                        <?php echo sanitize($cat['name']); ?>
                                    </span>
                                    <span class="category-count"><?php echo $cat['food_count']; ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <!-- Price Range Filter -->
                <div class="filter-card">
                    <h3 class="filter-card-title">
                        <i class="fas fa-tag"></i> Price Range
                    </h3>
                    <div class="price-range-filter">
                        <div class="price-range-slider">
                            <input type="range" id="minPrice" min="0" max="5000" value="0" step="100">
                            <input type="range" id="maxPrice" min="0" max="5000" value="5000" step="100">
                        </div>
                        <div class="price-range-values">
                            <span class="price-value" id="minPriceValue"><?php echo formatPrice(0); ?></span>
                            <span class="price-value" id="maxPriceValue"><?php echo formatPrice(5000); ?></span>
                        </div>
                    </div>
                </div>
                
                <!-- Rating Filter -->
                <div class="filter-card">
                    <h3 class="filter-card-title">
                        <i class="fas fa-star"></i> Rating
                    </h3>
                    <div class="rating-filter-list">
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                            <label class="rating-filter-item">
                                <input type="radio" name="rating" value="<?php echo $i; ?>">
                                <div class="rating-stars">
                                    <?php for ($j = 1; $j <= $i; $j++): ?>
                                        <i class="fas fa-star"></i>
                                    <?php endfor; ?>
                                    <?php for ($j = $i + 1; $j <= 5; $j++): ?>
                                        <i class="far fa-star"></i>
                                    <?php endfor; ?>
                                </div>
                                <span class="rating-text"><?php echo $i; ?>+ Stars</span>
                            </label>
                        <?php endfor; ?>
                    </div>
                </div>
                
                <!-- Dietary Filters -->
                <div class="filter-card">
                    <h3 class="filter-card-title">
                        <i class="fas fa-leaf"></i> Dietary
                    </h3>
                    <div class="dietary-filters">
                        <label class="dietary-chip" data-dietary="vegetarian">
                            <input type="checkbox">
                            <i class="fas fa-leaf"></i>
                            <span>Vegetarian</span>
                        </label>
                        <label class="dietary-chip" data-dietary="vegan">
                            <input type="checkbox">
                            <i class="fas fa-seedling"></i>
                            <span>Vegan</span>
                        </label>
                        <label class="dietary-chip" data-dietary="gluten-free">
                            <input type="checkbox">
                            <i class="fas fa-bread-slice"></i>
                            <span>Gluten Free</span>
                        </label>
                        <label class="dietary-chip" data-dietary="spicy">
                            <input type="checkbox">
                            <i class="fas fa-pepper-hot"></i>
                            <span>Spicy</span>
                        </label>
                    </div>
                </div>
                
                <!-- Clear Filters -->
                <button class="btn-clear-filters">
                    <i class="fas fa-times"></i> Clear All Filters
                </button>
            </aside>
            
            <!-- Menu Content -->
            <div class="menu-content">
                <!-- Toolbar -->
                <div class="menu-toolbar">
                    <div class="menu-results-info">
                        Showing <strong><?php echo count($foods); ?></strong> of <strong><?php echo $total_items; ?></strong> items
                    </div>
                    
                    <div class="menu-toolbar-actions">
                        <!-- Sort Dropdown -->
                        <div class="sort-dropdown">
                            <button class="sort-btn">
                                <i class="fas fa-sort"></i> Sort by: 
                                <?php 
                                $sort_labels = [
                                    'popular' => 'Popular',
                                    'newest' => 'Newest',
                                    'price_low' => 'Price: Low to High',
                                    'price_high' => 'Price: High to Low',
                                    'rating' => 'Rating'
                                ];
                                echo $sort_labels[$sort_by] ?? 'Popular';
                                ?>
                            </button>
                            <div class="sort-menu">
                                <a href="?sort=popular<?php echo $category_slug ? '&category=' . $category_slug : ''; ?>" 
                                   class="sort-option <?php echo $sort_by === 'popular' ? 'active' : ''; ?>">
                                    Popular
                                </a>
                                <a href="?sort=newest<?php echo $category_slug ? '&category=' . $category_slug : ''; ?>" 
                                   class="sort-option <?php echo $sort_by === 'newest' ? 'active' : ''; ?>">
                                    Newest
                                </a>
                                <a href="?sort=price_low<?php echo $category_slug ? '&category=' . $category_slug : ''; ?>" 
                                   class="sort-option <?php echo $sort_by === 'price_low' ? 'active' : ''; ?>">
                                    Price: Low to High
                                </a>
                                <a href="?sort=price_high<?php echo $category_slug ? '&category=' . $category_slug : ''; ?>" 
                                   class="sort-option <?php echo $sort_by === 'price_high' ? 'active' : ''; ?>">
                                    Price: High to Low
                                </a>
                                <a href="?sort=rating<?php echo $category_slug ? '&category=' . $category_slug : ''; ?>" 
                                   class="sort-option <?php echo $sort_by === 'rating' ? 'active' : ''; ?>">
                                    Rating
                                </a>
                            </div>
                        </div>
                        
                        <!-- View Toggle -->
                        <div class="view-toggle">
                            <button class="view-toggle-btn active" data-view="grid">
                                <i class="fas fa-th"></i>
                            </button>
                            <button class="view-toggle-btn" data-view="list">
                                <i class="fas fa-list"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Active Filters -->
                <div class="active-filters"></div>
                
                <!-- Food Grid -->
                <?php if (!empty($foods)): ?>
                    <div class="food-grid-view active">
                        <?php foreach ($foods as $food): 
                            $has_sale = $food['sale_price'] && $food['sale_price'] < $food['price'];
                            $display_price = $has_sale ? $food['sale_price'] : $food['price'];
                            $discount = $has_sale ? round((1 - $food['sale_price'] / $food['price']) * 100) : 0;
                        ?>
                            <div class="food-card" data-food-id="<?php echo $food['id']; ?>">
                                <div class="food-card-image">
                                    <img src="<?php echo getFoodImage($food['image']); ?>" 
                                         alt="<?php echo sanitize($food['name']); ?>" 
                                         loading="lazy">
                                    <div class="food-card-badges">
                                        <?php if ($food['is_featured']): ?>
                                            <span class="food-badge badge-featured">Featured</span>
                                        <?php endif; ?>
                                        <?php if ($food['is_popular']): ?>
                                            <span class="food-badge badge-popular">Popular</span>
                                        <?php endif; ?>
                                        <?php if ($has_sale): ?>
                                            <span class="food-badge badge-sale">-<?php echo $discount; ?>%</span>
                                        <?php endif; ?>
                                    </div>
                                    <button class="food-card-favorite" data-food-id="<?php echo $food['id']; ?>" data-toggle-favorite>
                                        <i class="far fa-heart"></i>
                                    </button>
                                </div>
                                <div class="food-card-content">
                                    <div class="food-card-category"><?php echo sanitize($food['category_name']); ?></div>
                                    <h3 class="food-card-title">
                                        <a href="<?php echo url('food/' . $food['slug']); ?>">
                                            <?php echo sanitize($food['name']); ?>
                                        </a>
                                    </h3>
                                    <p class="food-card-description">
                                        <?php echo sanitize(truncate($food['short_description'] ?: $food['description'], 80)); ?>
                                    </p>
                                    <div class="food-card-rating">
                                        <?php echo starRating($food['avg_rating'], 5, true); ?>
                                    </div>
                                    <div class="food-card-price">
                                        <span class="price-current"><?php echo formatPrice($display_price); ?></span>
                                        <?php if ($has_sale): ?>
                                            <span class="price-original"><?php echo formatPrice($food['price']); ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="food-card-footer">
                                        <button class="btn-add-to-cart" data-food-id="<?php echo $food['id']; ?>" data-quantity="1">
                                            <i class="fas fa-shopping-cart"></i> Add to Cart
                                        </button>
                                        <button class="btn-quick-view" data-food-id="<?php echo $food['id']; ?>">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- List View (Hidden by default) -->
                    <div class="food-list-view">
                        <?php foreach ($foods as $food): 
                            $has_sale = $food['sale_price'] && $food['sale_price'] < $food['price'];
                            $display_price = $has_sale ? $food['sale_price'] : $food['price'];
                        ?>
                            <div class="food-card-list" data-food-id="<?php echo $food['id']; ?>">
                                <div class="food-card-list-image">
                                    <img src="<?php echo getFoodImage($food['image']); ?>" 
                                         alt="<?php echo sanitize($food['name']); ?>" 
                                         loading="lazy">
                                </div>
                                <div class="food-card-list-content">
                                    <div class="food-card-list-header">
                                        <h3 class="food-card-list-title"><?php echo sanitize($food['name']); ?></h3>
                                        <div class="food-card-list-badges">
                                            <?php if ($food['is_featured']): ?>
                                                <span class="food-badge badge-featured">Featured</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <p class="food-card-list-description">
                                        <?php echo sanitize($food['description']); ?>
                                    </p>
                                    <div class="food-card-list-footer">
                                        <div class="food-card-list-meta">
                                            <div class="meta-item">
                                                <i class="fas fa-star"></i>
                                                <span><?php echo $food['avg_rating']; ?> (<?php echo $food['rating_count']; ?>)</span>
                                            </div>
                                            <div class="meta-item">
                                                <i class="fas fa-clock"></i>
                                                <span><?php echo $food['preparation_time']; ?> min</span>
                                            </div>
                                        </div>
                                        <div class="food-card-list-actions">
                                            <span class="price-current"><?php echo formatPrice($display_price); ?></span>
                                            <button class="btn btn-primary btn-add-to-cart" data-food-id="<?php echo $food['id']; ?>">
                                                <i class="fas fa-shopping-cart"></i> Add to Cart
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                        <nav class="pagination-nav">
                            <ul class="pagination">
                                <?php if ($current_page > 1): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?php echo $current_page - 1; ?><?php echo $category_slug ? '&category=' . $category_slug : ''; ?><?php echo $search_query ? '&search=' . urlencode($search_query) : ''; ?>">
                                            <i class="fas fa-chevron-left"></i>
                                        </a>
                                    </li>
                                <?php endif; ?>
                                
                                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                    <li class="page-item <?php echo $i === $current_page ? 'active' : ''; ?>">
                                        <a class="page-link" href="?page=<?php echo $i; ?><?php echo $category_slug ? '&category=' . $category_slug : ''; ?><?php echo $search_query ? '&search=' . urlencode($search_query) : ''; ?>">
                                            <?php echo $i; ?>
                                        </a>
                                    </li>
                                <?php endfor; ?>
                                
                                <?php if ($current_page < $total_pages): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?php echo $current_page + 1; ?><?php echo $category_slug ? '&category=' . $category_slug : ''; ?><?php echo $search_query ? '&search=' . urlencode($search_query) : ''; ?>">
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>
                <?php else: ?>
                    <!-- No Results -->
                    <div class="no-results">
                        <div class="no-results-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h3 class="no-results-title">No items found</h3>
                        <p class="no-results-text">
                            Try adjusting your filters or search terms to find what you're looking for.
                        </p>
                        <a href="<?php echo url('menu.php'); ?>" class="btn btn-primary">
                            <i class="fas fa-times"></i> Clear All Filters
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Sidebar Overlay (Mobile) -->
<div class="sidebar-overlay"></div>

<?php include __DIR__ . '/includes/footer.php'; ?>
