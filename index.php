<?php
/**
 * ============================================================
 * HOME PAGE
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 * Main landing page with hero section, featured foods, and more
 * ============================================================
 */

// Include configuration
require_once __DIR__ . '/config/config.php';

// Page metadata
$page_title = 'Home';
$page_description = 'Order delicious food online with Foodie3D. Premium burgers, pizza, and more delivered to your doorstep.';

// Fetch featured foods
try {
    $db = getDB();
    
    // Featured foods (limit 8)
    $stmt = $db->prepare("
        SELECT f.*, c.name as category_name 
        FROM foods f 
        JOIN categories c ON f.category_id = c.id 
        WHERE f.is_featured = 1 AND f.is_available = 1 
        ORDER BY f.created_at DESC 
        LIMIT 8
    ");
    $stmt->execute();
    $featured_foods = $stmt->fetchAll();
    
    // Popular foods (limit 8)
    $stmt = $db->prepare("
        SELECT f.*, c.name as category_name 
        FROM foods f 
        JOIN categories c ON f.category_id = c.id 
        WHERE f.is_popular = 1 AND f.is_available = 1 
        ORDER BY f.total_orders DESC 
        LIMIT 8
    ");
    $stmt->execute();
    $popular_foods = $stmt->fetchAll();
    
    // Categories (limit 6)
    $stmt = $db->prepare("
        SELECT c.*, COUNT(f.id) as food_count 
        FROM categories c 
        LEFT JOIN foods f ON c.id = f.category_id AND f.is_available = 1 
        WHERE c.is_active = 1 
        GROUP BY c.id 
        ORDER BY c.sort_order ASC 
        LIMIT 6
    ");
    $stmt->execute();
    $categories = $stmt->fetchAll();
    
    // Chef's recommendations (limit 4)
    $stmt = $db->prepare("
        SELECT f.*, c.name as category_name 
        FROM foods f 
        JOIN categories c ON f.category_id = c.id 
        WHERE f.is_chef_recommendation = 1 AND f.is_available = 1 
        ORDER BY f.avg_rating DESC 
        LIMIT 4
    ");
    $stmt->execute();
    $chef_recommendations = $stmt->fetchAll();
    
    // Recent reviews (limit 3)
    $stmt = $db->prepare("
        SELECT r.*, u.first_name, u.last_name, u.profile_picture, f.name as food_name 
        FROM reviews r 
        JOIN users u ON r.user_id = u.id 
        JOIN foods f ON r.food_id = f.id 
        WHERE r.is_approved = 1 
        ORDER BY r.created_at DESC 
        LIMIT 3
    ");
    $stmt->execute();
    $recent_reviews = $stmt->fetchAll();
    
    // Statistics
    $stats = [
        'total_orders' => getTableCount('orders', 'status = ?', ['delivered']),
        'happy_customers' => getTableCount('users', 'is_active = ?', [1]),
        'food_items' => getTableCount('foods', 'is_available = ?', [1]),
        'expert_chefs' => 15 // Static for now
    ];
    
} catch (Exception $e) {
    error_log("Home page error: " . $e->getMessage());
    $featured_foods = [];
    $popular_foods = [];
    $categories = [];
    $chef_recommendations = [];
    $recent_reviews = [];
    $stats = ['total_orders' => 0, 'happy_customers' => 0, 'food_items' => 0, 'expert_chefs' => 0];
}

// Include header
include __DIR__ . '/includes/header.php';
?>

<!-- ============================================================
     HERO SECTION
     ============================================================ -->
<section class="hero-section">
    <!-- Particle Background -->
    <div class="hero-particles">
        <?php for ($i = 0; $i < 20; $i++): ?>
            <div class="particle-dot"></div>
        <?php endfor; ?>
    </div>
    
    <!-- 3D Scene Container -->
    <div class="hero-3d-scene" id="hero-3d-scene"></div>
    
    <div class="container">
        <div class="row align-items-center">
            <!-- Hero Content -->
            <div class="col-lg-6 hero-content">
                <div class="hero-badge">
                    <i class="fas fa-fire"></i>
                    <span>#1 Food Delivery in Pakistan</span>
                </div>
                
                <h1 class="hero-title">
                    Delicious Food,
                    <br>
                    <span class="highlight">Delivered Fast</span>
                </h1>
                
                <p class="hero-description">
                    Experience premium food delivery with our 3D interactive platform. 
                    Fresh ingredients, authentic flavors, and exceptional service delivered to your doorstep.
                </p>
                
                <div class="hero-buttons">
                    <a href="<?php echo url('menu.php'); ?>" class="hero-btn-primary">
                        <i class="fas fa-utensils"></i>
                        <span>Order Now</span>
                    </a>
                    <a href="<?php echo url('about.php'); ?>" class="hero-btn-secondary">
                        <i class="fas fa-play-circle"></i>
                        <span>Learn More</span>
                    </a>
                </div>
                
                <div class="hero-stats">
                    <div class="hero-stat-item">
                        <div class="hero-stat-number counter" data-target="<?php echo $stats['total_orders']; ?>">0</div>
                        <div class="hero-stat-label">Orders Delivered</div>
                    </div>
                    <div class="hero-stat-item">
                        <div class="hero-stat-number counter" data-target="<?php echo $stats['happy_customers']; ?>">0</div>
                        <div class="hero-stat-label">Happy Customers</div>
                    </div>
                    <div class="hero-stat-item">
                        <div class="hero-stat-number">4.9<i class="fas fa-star"></i></div>
                        <div class="hero-stat-label">Average Rating</div>
                    </div>
                </div>
            </div>
            
            <!-- Hero Visual -->
            <div class="col-lg-6 hero-visual">
                <div class="hero-food-showcase">
                    <div class="hero-glow-ring"></div>
                    
                    <!-- Main Food Image -->
                    <div class="hero-food-main">
                        <img src="<?php echo asset('images/hero-burger.png'); ?>" alt="Delicious Burger">
                    </div>
                    
                    <!-- Floating Food Items -->
                    <div class="hero-food-item">
                        <img src="<?php echo asset('images/pizza-thumb.jpg'); ?>" alt="Pizza">
                    </div>
                    <div class="hero-food-item">
                        <img src="<?php echo asset('images/fries-thumb.jpg'); ?>" alt="Fries">
                    </div>
                    <div class="hero-food-item">
                        <img src="<?php echo asset('images/drink-thumb.jpg'); ?>" alt="Drink">
                    </div>
                    <div class="hero-food-item">
                        <img src="<?php echo asset('images/dessert-thumb.jpg'); ?>" alt="Dessert">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     CATEGORIES SECTION
     ============================================================ -->
<section class="categories-section section">
    <div class="container">
        <div class="section-heading" data-aos="fade-up">
            <span class="subtitle">Explore</span>
            <h2>Popular Categories</h2>
            <p>Choose from our wide variety of delicious food categories</p>
        </div>
        
        <div class="categories-grid stagger-grid">
            <?php foreach ($categories as $category): ?>
                <div class="category-card stagger-item" data-category="<?php echo $category['slug']; ?>" data-aos="fade-up">
                    <div class="category-icon">
                        <i class="fas <?php echo $category['icon'] ?: 'fa-utensils'; ?>"></i>
                    </div>
                    <h3 class="category-name"><?php echo sanitize($category['name']); ?></h3>
                    <p class="category-count"><?php echo $category['food_count']; ?> Items</p>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="view-all-wrapper" data-aos="fade-up">
            <a href="<?php echo url('categories.php'); ?>" class="btn-view-all">
                View All Categories
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- ============================================================
     FEATURED FOODS SECTION
     ============================================================ -->
<?php if (!empty($featured_foods)): ?>
<section class="popular-section section">
    <div class="container">
        <div class="section-heading" data-aos="fade-up">
            <span class="subtitle">Featured</span>
            <h2>Our Special Dishes</h2>
            <p>Handpicked favorites that our customers love</p>
        </div>
        
        <div class="food-grid stagger-grid">
            <?php foreach ($featured_foods as $food): 
                $has_sale = $food['sale_price'] && $food['sale_price'] < $food['price'];
                $display_price = $has_sale ? $food['sale_price'] : $food['price'];
                $discount = $has_sale ? round((1 - $food['sale_price'] / $food['price']) * 100) : 0;
            ?>
                <div class="food-card stagger-item" data-aos="fade-up">
                    <div class="food-card-image">
                        <img src="<?php echo getFoodImage($food['image']); ?>" 
                             alt="<?php echo sanitize($food['name']); ?>" 
                             loading="lazy">
                        <div class="food-card-badges">
                            <?php if ($food['is_featured']): ?>
                                <span class="food-badge badge-featured">Featured</span>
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
                            <a href="<?php echo url('food/' . $food['slug']); ?>"><?php echo sanitize($food['name']); ?></a>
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
        
        <div class="view-all-wrapper" data-aos="fade-up">
            <a href="<?php echo url('menu.php'); ?>" class="btn-view-all">
                View Full Menu
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============================================================
     HOW IT WORKS SECTION
     ============================================================ -->
<section class="how-it-works-section section">
    <div class="container">
        <div class="section-heading" data-aos="fade-up">
            <span class="subtitle">Simple Process</span>
            <h2>How It Works</h2>
            <p>Order your favorite food in just 3 easy steps</p>
        </div>
        
        <div class="steps-grid">
            <div class="step-card" data-aos="fade-up" data-aos-delay="100">
                <div class="step-number">1</div>
                <div class="step-icon">
                    <i class="fas fa-search"></i>
                </div>
                <h3 class="step-title">Browse Menu</h3>
                <p class="step-text">Explore our wide variety of delicious food items and choose your favorites</p>
            </div>
            
            <div class="step-card" data-aos="fade-up" data-aos-delay="200">
                <div class="step-number">2</div>
                <div class="step-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h3 class="step-title">Place Order</h3>
                <p class="step-text">Add items to cart, apply coupons, and checkout with your preferred payment method</p>
            </div>
            
            <div class="step-card" data-aos="fade-up" data-aos-delay="300">
                <div class="step-number">3</div>
                <div class="step-icon">
                    <i class="fas fa-truck"></i>
                </div>
                <h3 class="step-title">Fast Delivery</h3>
                <p class="step-text">Track your order in real-time and enjoy fast delivery to your doorstep</p>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     POPULAR FOODS SECTION
     ============================================================ -->
<?php if (!empty($popular_foods)): ?>
<section class="popular-section section">
    <div class="container">
        <div class="section-heading" data-aos="fade-up">
            <span class="subtitle">Most Ordered</span>
            <h2>Popular Right Now</h2>
            <p>See what everyone is ordering these days</p>
        </div>
        
        <div class="food-grid stagger-grid">
            <?php foreach ($popular_foods as $food): 
                $has_sale = $food['sale_price'] && $food['sale_price'] < $food['price'];
                $display_price = $has_sale ? $food['sale_price'] : $food['price'];
            ?>
                <div class="food-card stagger-item" data-aos="fade-up">
                    <div class="food-card-image">
                        <img src="<?php echo getFoodImage($food['image']); ?>" 
                             alt="<?php echo sanitize($food['name']); ?>" 
                             loading="lazy">
                        <div class="food-card-badges">
                            <span class="food-badge badge-popular">Popular</span>
                            <?php if ($has_sale): ?>
                                <span class="food-badge badge-sale">Sale</span>
                            <?php endif; ?>
                        </div>
                        <button class="food-card-favorite" data-food-id="<?php echo $food['id']; ?>" data-toggle-favorite>
                            <i class="far fa-heart"></i>
                        </button>
                    </div>
                    <div class="food-card-content">
                        <div class="food-card-category"><?php echo sanitize($food['category_name']); ?></div>
                        <h3 class="food-card-title">
                            <a href="<?php echo url('food/' . $food['slug']); ?>"><?php echo sanitize($food['name']); ?></a>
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
    </div>
</section>
<?php endif; ?>

<!-- ============================================================
     CHEF RECOMMENDATIONS SECTION
     ============================================================ -->
<?php if (!empty($chef_recommendations)): ?>
<section class="chef-section section">
    <div class="container">
        <div class="section-heading" data-aos="fade-up">
            <span class="subtitle">Chef's Choice</span>
            <h2>Recommended by Our Chefs</h2>
            <p>Special dishes handpicked by our expert chefs</p>
        </div>
        
        <div class="row">
            <?php foreach ($chef_recommendations as $food): 
                $has_sale = $food['sale_price'] && $food['sale_price'] < $food['price'];
                $display_price = $has_sale ? $food['sale_price'] : $food['price'];
            ?>
                <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up">
                    <div class="chef-card">
                        <div class="chef-card-image">
                            <img src="<?php echo getFoodImage($food['image']); ?>" 
                                 alt="<?php echo sanitize($food['name']); ?>" 
                                 loading="lazy">
                            <span class="chef-card-badge">Chef's Pick</span>
                        </div>
                        <div class="chef-card-content">
                            <h3 class="chef-card-title"><?php echo sanitize($food['name']); ?></h3>
                            <p class="chef-card-text">
                                <?php echo sanitize(truncate($food['description'], 100)); ?>
                            </p>
                            <div class="chef-card-meta">
                                <span class="chef-card-price"><?php echo formatPrice($display_price); ?></span>
                                <button class="btn btn-primary btn-sm btn-add-to-cart" 
                                        data-food-id="<?php echo $food['id']; ?>">
                                    <i class="fas fa-plus"></i> Add
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============================================================
     STATISTICS SECTION
     ============================================================ -->
<section class="stats-section section">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-icon">
                    <i class="fas fa-box"></i>
                </div>
                <div class="stat-number counter" data-target="<?php echo $stats['total_orders']; ?>">0</div>
                <div class="stat-label">Orders Delivered</div>
            </div>
            
            <div class="stat-card" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-icon">
                    <i class="fas fa-smile"></i>
                </div>
                <div class="stat-number counter" data-target="<?php echo $stats['happy_customers']; ?>">0</div>
                <div class="stat-label">Happy Customers</div>
            </div>
            
            <div class="stat-card" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-icon">
                    <i class="fas fa-utensils"></i>
                </div>
                <div class="stat-number counter" data-target="<?php echo $stats['food_items']; ?>">0</div>
                <div class="stat-label">Food Items</div>
            </div>
            
            <div class="stat-card" data-aos="fade-up" data-aos-delay="400">
                <div class="stat-icon">
                    <i class="fas fa-hat-chef"></i>
                </div>
                <div class="stat-number counter" data-target="<?php echo $stats['expert_chefs']; ?>">0</div>
                <div class="stat-label">Expert Chefs</div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     TESTIMONIALS SECTION
     ============================================================ -->
<?php if (!empty($recent_reviews)): ?>
<section class="testimonials-section section">
    <div class="container">
        <div class="section-heading" data-aos="fade-up">
            <span class="subtitle">Testimonials</span>
            <h2>What Our Customers Say</h2>
            <p>Real reviews from real customers</p>
        </div>
        
        <div class="testimonials-grid">
            <?php foreach ($recent_reviews as $review): ?>
                <div class="testimonial-card" data-aos="fade-up">
                    <p class="testimonial-text">
                        "<?php echo sanitize($review['comment']); ?>"
                    </p>
                    <div class="testimonial-author">
                        <img src="<?php echo getAvatar($review['profile_picture']); ?>" 
                             alt="<?php echo sanitize($review['first_name']); ?>" 
                             class="testimonial-avatar">
                        <div class="testimonial-info">
                            <h6><?php echo sanitize($review['first_name'] . ' ' . $review['last_name']); ?></h6>
                            <p>Ordered: <?php echo sanitize($review['food_name']); ?></p>
                        </div>
                    </div>
                    <div class="testimonial-rating">
                        <?php echo starRating($review['rating'], 5, false); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============================================================
     NEWSLETTER SECTION
     ============================================================ -->
<section class="newsletter-section section">
    <div class="container">
        <div class="newsletter-card" data-aos="fade-up">
            <div class="newsletter-icon">
                <i class="fas fa-paper-plane"></i>
            </div>
            <h2 class="newsletter-title">Subscribe to Our Newsletter</h2>
            <p class="newsletter-text">
                Get exclusive offers, new menu updates, and delicious recipes delivered to your inbox!
            </p>
            <form class="newsletter-form-inline" id="newsletterForm">
                <?php echo csrfField(); ?>
                <div class="input-group">
                    <input type="email" name="email" class="form-control" 
                           placeholder="Enter your email address" required>
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-paper-plane"></i> Subscribe
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<?php
// Include footer
include __DIR__ . '/includes/footer.php';
?>
