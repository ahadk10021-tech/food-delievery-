-- ============================================================
-- FOOD ORDERING WEBSITE - COMPLETE DATABASE SCHEMA
-- Premium 3D Food Ordering Platform
-- Database: food_ordering
-- Engine: InnoDB (for transaction support)
-- Charset: utf8mb4 (for full Unicode support)
-- ============================================================

-- Create Database
CREATE DATABASE IF NOT EXISTS food_ordering
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE food_ordering;

-- ============================================================
-- TABLE: users
-- Stores all registered customer accounts
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) DEFAULT NULL,
    password VARCHAR(255) NOT NULL,
    profile_picture VARCHAR(255) DEFAULT NULL,
    date_of_birth DATE DEFAULT NULL,
    gender ENUM('male', 'female', 'other') DEFAULT NULL,
    email_verified TINYINT(1) DEFAULT 0,
    verification_token VARCHAR(255) DEFAULT NULL,
    reset_token VARCHAR(255) DEFAULT NULL,
    reset_token_expiry DATETIME DEFAULT NULL,
    is_active TINYINT(1) DEFAULT 1,
    last_login DATETIME DEFAULT NULL,
    login_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_phone (phone),
    INDEX idx_is_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: admins
-- Stores administrator accounts with role-based access
-- ============================================================
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('super_admin', 'admin', 'manager', 'staff') DEFAULT 'admin',
    avatar VARCHAR(255) DEFAULT NULL,
    is_active TINYINT(1) DEFAULT 1,
    last_login DATETIME DEFAULT NULL,
    login_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: addresses
-- Stores user delivery addresses
-- ============================================================
CREATE TABLE IF NOT EXISTS addresses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    label VARCHAR(50) DEFAULT 'Home',
    address_line1 VARCHAR(255) NOT NULL,
    address_line2 VARCHAR(255) DEFAULT NULL,
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) NOT NULL,
    zip_code VARCHAR(20) NOT NULL,
    country VARCHAR(100) DEFAULT 'Pakistan',
    latitude DECIMAL(10, 8) DEFAULT NULL,
    longitude DECIMAL(11, 8) DEFAULT NULL,
    is_default TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: categories
-- Food categories (Burgers, Pizza, Drinks, etc.)
-- ============================================================
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT DEFAULT NULL,
    image VARCHAR(255) DEFAULT NULL,
    icon VARCHAR(50) DEFAULT NULL,
    color VARCHAR(7) DEFAULT '#ff6b35',
    parent_id INT DEFAULT NULL,
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    item_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE SET NULL,
    INDEX idx_slug (slug),
    INDEX idx_is_active (is_active),
    INDEX idx_sort_order (sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: foods
-- Main food/menu items table
-- ============================================================
CREATE TABLE IF NOT EXISTS foods (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    slug VARCHAR(150) NOT NULL UNIQUE,
    description TEXT DEFAULT NULL,
    short_description VARCHAR(255) DEFAULT NULL,
    price DECIMAL(10, 2) NOT NULL,
    sale_price DECIMAL(10, 2) DEFAULT NULL,
    image VARCHAR(255) DEFAULT NULL,
    gallery TEXT DEFAULT NULL COMMENT 'JSON array of image paths',
    ingredients TEXT DEFAULT NULL,
    nutrition_info TEXT DEFAULT NULL COMMENT 'JSON object with calories, protein, etc.',
    preparation_time INT DEFAULT NULL COMMENT 'In minutes',
    servings INT DEFAULT 1,
    is_vegetarian TINYINT(1) DEFAULT 0,
    is_vegan TINYINT(1) DEFAULT 0,
    is_gluten_free TINYINT(1) DEFAULT 0,
    is_spicy TINYINT(1) DEFAULT 0,
    spice_level TINYINT DEFAULT 0 COMMENT '0-5 scale',
    is_featured TINYINT(1) DEFAULT 0,
    is_popular TINYINT(1) DEFAULT 0,
    is_chef_recommendation TINYINT(1) DEFAULT 0,
    is_available TINYINT(1) DEFAULT 1,
    stock_quantity INT DEFAULT 100,
    total_orders INT DEFAULT 0,
    total_views INT DEFAULT 0,
    avg_rating DECIMAL(2, 1) DEFAULT 0.0,
    rating_count INT DEFAULT 0,
    tags VARCHAR(255) DEFAULT NULL,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT,
    INDEX idx_slug (slug),
    INDEX idx_category_id (category_id),
    INDEX idx_price (price),
    INDEX idx_is_featured (is_featured),
    INDEX idx_is_popular (is_popular),
    INDEX idx_is_available (is_available),
    INDEX idx_avg_rating (avg_rating),
    INDEX idx_sort_order (sort_order),
    FULLTEXT idx_search (name, description, tags)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: food_sizes
-- Different sizes for food items (Small, Medium, Large)
-- ============================================================
CREATE TABLE IF NOT EXISTS food_sizes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    food_id INT NOT NULL,
    name VARCHAR(50) NOT NULL,
    price_adjustment DECIMAL(10, 2) DEFAULT 0.00,
    is_available TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (food_id) REFERENCES foods(id) ON DELETE CASCADE,
    INDEX idx_food_id (food_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: food_addons
-- Add-on options for food items (Extra cheese, bacon, etc.)
-- ============================================================
CREATE TABLE IF NOT EXISTS food_addons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    food_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    is_available TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (food_id) REFERENCES foods(id) ON DELETE CASCADE,
    INDEX idx_food_id (food_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: orders
-- Main orders table
-- ============================================================
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(20) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    address_id INT DEFAULT NULL,
    
    -- Delivery details (snapshot at order time)
    delivery_name VARCHAR(100) NOT NULL,
    delivery_email VARCHAR(100) NOT NULL,
    delivery_phone VARCHAR(20) NOT NULL,
    delivery_address TEXT NOT NULL,
    delivery_city VARCHAR(100) NOT NULL,
    delivery_state VARCHAR(100) NOT NULL,
    delivery_zip VARCHAR(20) NOT NULL,
    delivery_instructions TEXT DEFAULT NULL,
    
    -- Pricing
    subtotal DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    tax_amount DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    tax_rate DECIMAL(5, 2) DEFAULT 8.00,
    delivery_fee DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    discount_amount DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    coupon_id INT DEFAULT NULL,
    coupon_code VARCHAR(50) DEFAULT NULL,
    grand_total DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    
    -- Order status
    status ENUM(
        'pending', 'confirmed', 'preparing', 'cooking',
        'ready', 'out_for_delivery', 'delivered',
        'cancelled', 'refunded'
    ) DEFAULT 'pending',
    
    -- Payment
    payment_method ENUM('cod', 'credit_card', 'debit_card', 'stripe', 'paypal') DEFAULT 'cod',
    payment_status ENUM('pending', 'paid', 'failed', 'refunded') DEFAULT 'pending',
    payment_id VARCHAR(255) DEFAULT NULL,
    
    -- Timing
    estimated_delivery_time INT DEFAULT NULL COMMENT 'In minutes',
    actual_delivery_time DATETIME DEFAULT NULL,
    order_notes TEXT DEFAULT NULL,
    
    -- Tracking
    driver_name VARCHAR(100) DEFAULT NULL,
    driver_phone VARCHAR(20) DEFAULT NULL,
    
    cancelled_reason TEXT DEFAULT NULL,
    cancelled_at DATETIME DEFAULT NULL,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT,
    FOREIGN KEY (address_id) REFERENCES addresses(id) ON DELETE SET NULL,
    
    INDEX idx_order_number (order_number),
    INDEX idx_user_id (user_id),
    INDEX idx_status (status),
    INDEX idx_payment_status (payment_status),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: order_items
-- Individual items within each order
-- ============================================================
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    food_id INT NOT NULL,
    food_name VARCHAR(150) NOT NULL,
    food_image VARCHAR(255) DEFAULT NULL,
    size VARCHAR(50) DEFAULT NULL,
    addons TEXT DEFAULT NULL COMMENT 'JSON array of addon names',
    quantity INT NOT NULL DEFAULT 1,
    unit_price DECIMAL(10, 2) NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    special_instructions TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (food_id) REFERENCES foods(id) ON DELETE RESTRICT,
    INDEX idx_order_id (order_id),
    INDEX idx_food_id (food_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: order_status_history
-- Tracks all status changes for an order
-- ============================================================
CREATE TABLE IF NOT EXISTS order_status_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    status VARCHAR(50) NOT NULL,
    note TEXT DEFAULT NULL,
    changed_by INT DEFAULT NULL,
    changed_by_type ENUM('user', 'admin', 'system') DEFAULT 'system',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    INDEX idx_order_id (order_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: payments
-- Payment transaction records
-- ============================================================
CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    user_id INT NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    currency VARCHAR(3) DEFAULT 'PKR',
    payment_method VARCHAR(50) NOT NULL,
    transaction_id VARCHAR(255) DEFAULT NULL,
    status ENUM('pending', 'completed', 'failed', 'refunded', 'cancelled') DEFAULT 'pending',
    gateway_response TEXT DEFAULT NULL,
    metadata TEXT DEFAULT NULL COMMENT 'JSON additional data',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT,
    INDEX idx_order_id (order_id),
    INDEX idx_transaction_id (transaction_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: reviews
-- Customer reviews and ratings for food items
-- ============================================================
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    food_id INT NOT NULL,
    order_id INT DEFAULT NULL,
    rating TINYINT NOT NULL DEFAULT 5 CHECK (rating >= 1 AND rating <= 5),
    title VARCHAR(150) DEFAULT NULL,
    comment TEXT DEFAULT NULL,
    images TEXT DEFAULT NULL COMMENT 'JSON array of image paths',
    is_approved TINYINT(1) DEFAULT 0,
    is_featured TINYINT(1) DEFAULT 0,
    helpful_count INT DEFAULT 0,
    admin_reply TEXT DEFAULT NULL,
    admin_reply_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (food_id) REFERENCES foods(id) ON DELETE CASCADE,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE SET NULL,
    UNIQUE KEY unique_user_food (user_id, food_id),
    INDEX idx_food_id (food_id),
    INDEX idx_rating (rating),
    INDEX idx_is_approved (is_approved)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: favorites
-- User's favorite food items (wishlist)
-- ============================================================
CREATE TABLE IF NOT EXISTS favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    food_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (food_id) REFERENCES foods(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_food (user_id, food_id),
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: cart
-- Shopping cart items for logged-in users
-- ============================================================
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    food_id INT NOT NULL,
    size_id INT DEFAULT NULL,
    addons TEXT DEFAULT NULL COMMENT 'JSON array of addon IDs',
    quantity INT NOT NULL DEFAULT 1,
    special_instructions TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (food_id) REFERENCES foods(id) ON DELETE CASCADE,
    FOREIGN KEY (size_id) REFERENCES food_sizes(id) ON DELETE SET NULL,
    UNIQUE KEY unique_user_food_size (user_id, food_id, size_id),
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: coupons
-- Discount coupons and promo codes
-- ============================================================
CREATE TABLE IF NOT EXISTS coupons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    description TEXT DEFAULT NULL,
    type ENUM('percentage', 'fixed') NOT NULL DEFAULT 'percentage',
    value DECIMAL(10, 2) NOT NULL,
    min_order_amount DECIMAL(10, 2) DEFAULT 0.00,
    max_discount DECIMAL(10, 2) DEFAULT NULL,
    usage_limit INT DEFAULT NULL,
    usage_count INT DEFAULT 0,
    per_user_limit INT DEFAULT 1,
    applicable_categories TEXT DEFAULT NULL COMMENT 'JSON array of category IDs, null = all',
    applicable_foods TEXT DEFAULT NULL COMMENT 'JSON array of food IDs, null = all',
    is_active TINYINT(1) DEFAULT 1,
    valid_from DATETIME NOT NULL,
    valid_until DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_code (code),
    INDEX idx_is_active (is_active),
    INDEX idx_valid_dates (valid_from, valid_until)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: notifications
-- User and admin notifications
-- ============================================================
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL COMMENT 'NULL for admin notifications',
    type ENUM(
        'order_placed', 'order_confirmed', 'order_preparing',
        'order_out_for_delivery', 'order_delivered', 'order_cancelled',
        'new_review', 'new_user', 'promotion', 'system',
        'password_reset', 'welcome'
    ) NOT NULL,
    title VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    icon VARCHAR(50) DEFAULT 'fa-bell',
    link VARCHAR(255) DEFAULT NULL,
    data TEXT DEFAULT NULL COMMENT 'JSON additional data',
    is_read TINYINT(1) DEFAULT 0,
    read_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_is_read (is_read),
    INDEX idx_type (type),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: settings
-- Site-wide configuration settings (key-value store)
-- ============================================================
CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT DEFAULT NULL,
    setting_type ENUM('text', 'number', 'boolean', 'json', 'image') DEFAULT 'text',
    setting_group VARCHAR(50) DEFAULT 'general',
    description VARCHAR(255) DEFAULT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_key (setting_key),
    INDEX idx_group (setting_group)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: contact_messages
-- Stores messages from contact form
-- ============================================================
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    is_replied TINYINT(1) DEFAULT 0,
    admin_notes TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_is_read (is_read)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: page_views
-- Basic analytics tracking
-- ============================================================
CREATE TABLE IF NOT EXISTS page_views (
    id INT AUTO_INCREMENT PRIMARY KEY,
    page VARCHAR(255) NOT NULL,
    user_id INT DEFAULT NULL,
    ip_address VARCHAR(45) DEFAULT NULL,
    user_agent TEXT DEFAULT NULL,
    referrer VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_page (page),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- SEED DATA: Default Admin Account
-- Password: admin123 (hashed with password_hash)
-- ============================================================
INSERT INTO admins (username, email, password, full_name, role) VALUES
('admin', 'admin@foodie3d.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Super Admin', 'super_admin');

-- ============================================================
-- SEED DATA: Default Categories
-- ============================================================
INSERT INTO categories (name, slug, description, icon, color, sort_order) VALUES
('Burgers', 'burgers', 'Juicy handcrafted burgers made with premium beef and fresh ingredients', 'fa-burger', '#ff6b35', 1),
('Pizza', 'pizza', 'Wood-fired artisan pizzas with authentic Italian flavors', 'fa-pizza-slice', '#e74c3c', 2),
('Fries & Sides', 'fries-sides', 'Crispy golden fries and delicious side dishes', 'fa-french-fries', '#f39c12', 3),
('Drinks', 'drinks', 'Refreshing beverages, smoothies, and specialty coffees', 'fa-mug-hot', '#3498db', 4),
('Desserts', 'desserts', 'Sweet indulgences and handcrafted desserts', 'fa-ice-cream', '#e91e63', 5),
('Salads', 'salads', 'Fresh and healthy salad bowls with premium dressings', 'fa-leaf', '#27ae60', 6),
('Chicken', 'chicken', 'Perfectly seasoned and grilled chicken dishes', 'fa-drumstick-bite', '#ff9800', 7),
('Pasta', 'pasta', 'Authentic Italian pasta with rich, homemade sauces', 'fa-bowl-food', '#9b59b6', 8);

-- ============================================================
-- SEED DATA: Sample Food Items
-- ============================================================
INSERT INTO foods (category_id, name, slug, description, short_description, price, sale_price, image, preparation_time, is_featured, is_popular, is_chef_recommendation, stock_quantity, avg_rating, rating_count, tags) VALUES
-- Burgers
(1, 'Classic Smash Burger', 'classic-smash-burger', 'Double smashed patties with American cheese, pickles, onions, and our signature sauce on a brioche bun.', 'Double patty with cheese & signature sauce', 899, 749, 'burger-1.jpg', 15, 1, 1, 1, 50, 4.8, 245, 'burger,beef,cheese,classic'),
(1, 'BBQ Bacon Burger', 'bbq-bacon-burger', 'Angus beef patty topped with crispy bacon, cheddar cheese, onion rings, and smoky BBQ sauce.', 'Bacon, cheddar & smoky BBQ sauce', 1099, NULL, 'burger-2.jpg', 18, 1, 1, 0, 40, 4.7, 189, 'burger,bacon,bbq,beef'),
(1, 'Mushroom Swiss Burger', 'mushroom-swiss-burger', 'Juicy beef patty with sautéed mushrooms, melted Swiss cheese, and truffle aioli.', 'Mushrooms, Swiss cheese & truffle aioli', 1199, NULL, 'burger-3.jpg', 20, 0, 0, 1, 35, 4.6, 98, 'burger,mushroom,swiss,gourmet'),
(1, 'Spicy Jalapeño Burger', 'spicy-jalapeno-burger', 'Beef patty with pepper jack cheese, fresh jalapeños, chipotle mayo, and crispy onion straws.', 'Pepper jack, jalapeños & chipotle mayo', 999, 849, 'burger-4.jpg', 15, 0, 1, 0, 45, 4.5, 156, 'burger,spicy,jalapeno'),

-- Pizza
(2, 'Margherita Classica', 'margherita-classica', 'San Marzano tomato sauce, fresh mozzarella di bufala, basil leaves, and extra virgin olive oil on hand-stretched dough.', 'Fresh mozzarella, basil & tomato sauce', 1299, NULL, 'pizza-1.jpg', 20, 1, 1, 1, 30, 4.9, 312, 'pizza,classic,italian,vegetarian'),
(2, 'Pepperoni Supreme', 'pepperoni-supreme', 'Loaded with premium pepperoni, mozzarella, and our house-made marinara sauce.', 'Premium pepperoni & mozzarella', 1499, 1299, 'pizza-2.jpg', 22, 1, 1, 0, 35, 4.8, 267, 'pizza,pepperoni,meat'),
(2, 'Truffle Mushroom Pizza', 'truffle-mushroom-pizza', 'Wild mushroom medley, fontina cheese, truffle oil, and fresh thyme on white base.', 'Wild mushrooms & truffle oil', 1699, NULL, 'pizza-3.jpg', 25, 0, 0, 1, 25, 4.7, 87, 'pizza,mushroom,truffle,gourmet'),
(2, 'BBQ Chicken Pizza', 'bbq-chicken-pizza', 'Grilled chicken, red onions, cilantro, smoked gouda, and tangy BBQ sauce.', 'Grilled chicken & smoked gouda', 1399, NULL, 'pizza-4.jpg', 22, 0, 1, 0, 30, 4.6, 198, 'pizza,chicken,bbq'),

-- Fries & Sides
(3, 'Truffle Parmesan Fries', 'truffle-parmesan-fries', 'Hand-cut fries tossed with truffle oil, parmesan cheese, and fresh herbs.', 'Truffle oil & parmesan', 549, NULL, 'fries-1.jpg', 10, 1, 1, 1, 60, 4.7, 234, 'fries,truffle,parmesan'),
(3, 'Loaded Cheese Fries', 'loaded-cheese-fries', 'Crispy fries smothered in nacho cheese, bacon bits, sour cream, and chives.', 'Cheese, bacon & sour cream', 649, 549, 'fries-2.jpg', 12, 0, 1, 0, 50, 4.6, 178, 'fries,cheese,loaded'),
(3, 'Onion Rings', 'onion-rings', 'Beer-battered thick-cut onion rings served with chipotle dipping sauce.', 'Beer-battered with chipotle dip', 449, NULL, 'fries-3.jpg', 10, 0, 0, 0, 55, 4.4, 123, 'sides,onion-rings'),

-- Drinks
(4, 'Mango Smoothie Bowl', 'mango-smoothie-bowl', 'Fresh mango blended with yogurt, topped with granola, chia seeds, and fresh fruits.', 'Fresh mango & yogurt blend', 599, NULL, 'drink-1.jpg', 5, 1, 0, 1, 40, 4.8, 145, 'drink,smoothie,mango,healthy'),
(4, 'Iced Caramel Latte', 'iced-caramel-latte', 'Double shot espresso with cold milk, caramel drizzle, and whipped cream over ice.', 'Espresso with caramel & cream', 499, 399, 'drink-2.jpg', 5, 1, 1, 0, 50, 4.7, 201, 'drink,coffee,caramel,cold'),
(4, 'Fresh Lemonade', 'fresh-lemonade', 'House-made lemonade with fresh-squeezed lemons, mint, and a hint of honey.', 'Fresh-squeezed with mint & honey', 349, NULL, 'drink-3.jpg', 3, 0, 0, 0, 70, 4.5, 167, 'drink,lemonade,fresh'),

-- Desserts
(5, 'Molten Lava Cake', 'molten-lava-cake', 'Rich chocolate cake with a warm molten center, served with vanilla ice cream and berry coulis.', 'Warm chocolate with ice cream', 799, NULL, 'dessert-1.jpg', 15, 1, 1, 1, 30, 4.9, 289, 'dessert,chocolate,cake'),
(5, 'New York Cheesecake', 'new-york-cheesecake', 'Creamy classic cheesecake with graham cracker crust and fresh strawberry topping.', 'Classic creamy cheesecake', 699, 599, 'dessert-2.jpg', 5, 0, 1, 0, 35, 4.8, 198, 'dessert,cheesecake,strawberry'),
(5, 'Tiramisu', 'tiramisu', 'Layers of espresso-soaked ladyfingers, mascarpone cream, and cocoa powder.', 'Espresso & mascarpone layers', 749, NULL, 'dessert-3.jpg', 5, 0, 0, 1, 25, 4.7, 156, 'dessert,italian,coffee'),

-- Salads
(6, 'Caesar Supreme Salad', 'caesar-supreme-salad', 'Crisp romaine, grilled chicken, parmesan crisps, croutons, and house-made Caesar dressing.', 'Grilled chicken & parmesan', 849, NULL, 'salad-1.jpg', 8, 0, 0, 0, 40, 4.5, 112, 'salad,caesar,chicken,healthy'),
(6, 'Quinoa Power Bowl', 'quinoa-power-bowl', 'Organic quinoa, roasted vegetables, avocado, chickpeas, and tahini dressing.', 'Quinoa, avocado & tahini', 899, 799, 'salad-2.jpg', 10, 0, 1, 1, 35, 4.6, 89, 'salad,quinoa,vegan,healthy'),

-- Chicken
(7, 'Grilled Peri Peri Chicken', 'grilled-peri-peri-chicken', 'Half chicken marinated in peri peri sauce, grilled to perfection, served with coleslaw and rice.', 'Peri peri marinated & grilled', 1299, NULL, 'chicken-1.jpg', 25, 1, 1, 0, 30, 4.7, 178, 'chicken,grilled,peri-peri,spicy'),
(7, 'Crispy Fried Chicken Bucket', 'crispy-fried-chicken-bucket', '8 pieces of our signature crispy fried chicken with secret spice blend, served with dips.', '8pc crispy with secret spices', 1599, 1399, 'chicken-2.jpg', 20, 1, 1, 1, 25, 4.8, 234, 'chicken,fried,crispy,bucket'),

-- Pasta
(8, 'Truffle Cream Pasta', 'truffle-cream-pasta', 'Fettuccine in rich truffle cream sauce with mushrooms, parmesan, and fresh herbs.', 'Truffle cream & mushrooms', 1199, NULL, 'pasta-1.jpg', 18, 0, 0, 1, 30, 4.7, 145, 'pasta,truffle,cream,italian'),
(8, 'Spicy Arrabbiata Penne', 'spicy-arrabbiata-penne', 'Penne in spicy tomato sauce with garlic, chili flakes, and fresh basil.', 'Spicy tomato & chili', 999, 849, 'pasta-2.jpg', 15, 0, 1, 0, 35, 4.5, 123, 'pasta,spicy,tomato,italian');

-- ============================================================
-- SEED DATA: Food Sizes
-- ============================================================
INSERT INTO food_sizes (food_id, name, price_adjustment) VALUES
-- Burger sizes
(1, 'Regular', 0.00), (1, 'Large', 200.00), (1, 'XL', 400.00),
(2, 'Regular', 0.00), (2, 'Large', 200.00),
(3, 'Regular', 0.00), (3, 'Large', 200.00),
-- Pizza sizes
(5, 'Small (8")', -300.00), (5, 'Medium (12")', 0.00), (5, 'Large (16")', 400.00),
(6, 'Small (8")', -300.00), (6, 'Medium (12")', 0.00), (6, 'Large (16")', 400.00),
(7, 'Small (8")', -300.00), (7, 'Medium (12")', 0.00), (7, 'Large (16")', 400.00),
-- Drink sizes
(12, 'Regular', 0.00), (12, 'Large', 100.00),
(13, 'Regular', 0.00), (13, 'Large', 100.00);

-- ============================================================
-- SEED DATA: Food Addons
-- ============================================================
INSERT INTO food_addons (food_id, name, price) VALUES
(1, 'Extra Cheese', 100.00), (1, 'Bacon', 150.00), (1, 'Avocado', 120.00), (1, 'Fried Egg', 80.00),
(2, 'Extra Cheese', 100.00), (2, 'Jalapeños', 50.00), (2, 'Avocado', 120.00),
(5, 'Extra Mozzarella', 200.00), (5, 'Olives', 80.00), (5, 'Mushrooms', 100.00),
(6, 'Extra Pepperoni', 200.00), (6, 'Extra Cheese', 150.00);

-- ============================================================
-- SEED DATA: Coupons
-- ============================================================
INSERT INTO coupons (code, description, type, value, min_order_amount, max_discount, usage_limit, valid_from, valid_until) VALUES
('WELCOME20', '20% off your first order', 'percentage', 20.00, 500.00, 500.00, 1000, '2025-01-01 00:00:00', '2026-12-31 23:59:59'),
('FLAT100', '₨100 off on orders above ₨1000', 'fixed', 100.00, 1000.00, NULL, 500, '2025-01-01 00:00:00', '2026-12-31 23:59:59'),
('FOODIE50', '50% off up to ₨500', 'percentage', 50.00, 800.00, 500.00, 100, '2025-06-01 00:00:00', '2026-06-30 23:59:59'),
('FREESHIP', 'Free delivery on orders above ₨1500', 'fixed', 0.00, 1500.00, NULL, 200, '2025-01-01 00:00:00', '2026-12-31 23:59:59'),
('BURGER25', '25% off on all burgers', 'percentage', 25.00, 600.00, 300.00, 300, '2025-01-01 00:00:00', '2026-12-31 23:59:59');

-- ============================================================
-- SEED DATA: Site Settings
-- ============================================================
INSERT INTO settings (setting_key, setting_value, setting_type, setting_group, description) VALUES
('site_name', 'Foodie3D', 'text', 'general', 'Website name'),
('site_tagline', 'Premium Food Ordering Experience', 'text', 'general', 'Website tagline'),
('site_email', 'hello@foodie3d.com', 'text', 'general', 'Contact email'),
('site_phone', '+92 300 1234567', 'text', 'general', 'Contact phone'),
('site_address', 'Jinnah Road, Quetta, Balochistan, Pakistan', 'text', 'general', 'Business address'),
('currency_symbol', '₨', 'text', 'general', 'Currency symbol'),
('currency_code', 'PKR', 'text', 'general', 'Currency code'),
('tax_rate', '8', 'number', 'pricing', 'Tax rate percentage'),
('delivery_fee', '150', 'number', 'pricing', 'Default delivery fee'),
('free_delivery_min', '2000', 'number', 'pricing', 'Minimum order for free delivery'),
('min_order_amount', '300', 'number', 'pricing', 'Minimum order amount'),
('estimated_delivery_time', '30-45', 'text', 'delivery', 'Estimated delivery time range'),
('delivery_radius_km', '15', 'number', 'delivery', 'Delivery radius in kilometers'),
('dark_mode_default', '1', 'boolean', 'appearance', 'Default dark mode enabled'),
('maintenance_mode', '0', 'boolean', 'general', 'Enable maintenance mode'),
('social_facebook', 'https://facebook.com/foodie3d', 'text', 'social', 'Facebook page URL'),
('social_instagram', 'https://instagram.com/foodie3d', 'text', 'social', 'Instagram profile URL'),
('social_twitter', 'https://twitter.com/foodie3d', 'text', 'social', 'Twitter profile URL'),
('social_tiktok', 'https://tiktok.com/@foodie3d', 'text', 'social', 'TikTok profile URL');

-- ============================================================
-- SEED DATA: Sample User (for testing)
-- Password: user123
-- ============================================================
INSERT INTO users (first_name, last_name, email, phone, password, email_verified) VALUES
('Ahmed', 'Khan', 'ahmed@example.com', '+923001234567', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1),
('Fatima', 'Ali', 'fatima@example.com', '+923009876543', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1);

-- ============================================================
-- SEED DATA: Sample Address
-- ============================================================
INSERT INTO addresses (user_id, label, address_line1, city, state, zip_code, country, is_default) VALUES
(1, 'Home', 'House 42, Street 7, Sector G-10', 'Quetta', 'Balochistan', '87300', 'Pakistan', 1),
(1, 'Office', '3rd Floor, Tech Tower, Jinnah Road', 'Quetta', 'Balochistan', '87300', 'Pakistan', 0);

-- ============================================================
-- SEED DATA: Sample Reviews
-- ============================================================
INSERT INTO reviews (user_id, food_id, rating, title, comment, is_approved) VALUES
(1, 1, 5, 'Best burger in town!', 'Absolutely amazing smash burger. The patty was perfectly cooked and the sauce was incredible.', 1),
(1, 5, 5, 'Authentic Italian experience', 'Tastes just like the pizza I had in Naples. Fresh ingredients and perfect crust.', 1),
(2, 2, 4, 'Great BBQ flavor', 'The bacon was crispy and the BBQ sauce had a nice smoky flavor. Would order again.', 1),
(2, 16, 5, 'Chocolate heaven!', 'The lava cake was perfectly warm with a gooey center. The ice cream pairing was perfect.', 1),
(1, 9, 5, 'Truffle paradise', 'These fries are addictive! The truffle oil and parmesan combination is divine.', 1);

-- ============================================================
-- END OF SCHEMA
-- ============================================================
