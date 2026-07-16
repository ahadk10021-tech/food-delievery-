# 🍔 Foodie3D - Premium 3D Food Ordering Website

A complete, production-quality, responsive 3D food ordering website with an elegant premium design. Built with PHP 8, MySQL, JavaScript ES6, Three.js, and GSAP animations.

![Foodie3D](https://img.shields.io/badge/PHP-8.0+-blue.svg)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-orange.svg)
![License](https://img.shields.io/badge/License-MIT-green.svg)

## ✨ Features

### 🎨 Design & UI
- **Premium Dark Theme** with glassmorphism effects
- **3D Interactive Hero** with Three.js (rotating burger, pizza, fries, drinks)
- **Smooth Animations** using GSAP and AOS
- **Fully Responsive** design (Desktop, Tablet, Mobile)
- **Modern Typography** with Google Fonts
- **Floating Animations** and parallax effects
- **Beautiful Gradients** and soft shadows

### 🛒 E-Commerce Features
- **Complete Shopping Cart** with add/remove/update functionality
- **Coupon System** with percentage and fixed discounts
- **Multiple Payment Methods** (Cash on Delivery, Credit Card ready)
- **Order Tracking** with real-time status updates
- **User Reviews & Ratings** system
- **Favorites/Wishlist** functionality
- **Address Management** for users

### 👤 User Features
- **User Registration & Login** with secure password hashing
- **User Dashboard** with order history
- **Profile Management** with avatar upload
- **Order Tracking** with animated progress bar
- **Saved Addresses** for quick checkout
- **Notifications** system
- **Dark Mode Toggle**

### 🔐 Admin Panel
- **Beautiful Admin Dashboard** with statistics
- **Manage Foods** (CRUD operations)
- **Manage Categories** (CRUD operations)
- **Manage Orders** with status updates
- **Manage Users** and view details
- **Coupon Management**
- **Sales Analytics** with Chart.js
- **Revenue Charts** and reports
- **Top Selling Foods** tracking
- **Review Management**

### 🔒 Security Features
- **Prepared Statements** (SQL Injection protection)
- **CSRF Protection** on all forms
- **XSS Protection** with input sanitization
- **Password Hashing** using `password_hash()`
- **Session Security** with regeneration
- **File Upload Validation**
- **Input Validation** on both client and server

## 🚀 Installation

### Requirements
- PHP 8.0 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- mod_rewrite enabled (Apache)

### Step 1: Clone/Download the Project

```bash
# Download or clone the repository
cd /path/to/your/web/root
# Place all files in your web directory (e.g., htdocs/foodie3d or www/foodie3d)
```

### Step 2: Create Database

1. Login to phpMyAdmin or MySQL command line
2. Create a new database:
```sql
CREATE DATABASE food_ordering CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```
3. Import the SQL file:
```bash
mysql -u root -p food_ordering < database/food_ordering.sql
```

Or in phpMyAdmin:
- Select the `food_ordering` database
- Click "Import"
- Choose `database/food_ordering.sql`
- Click "Go"

### Step 3: Configure Database Connection

Edit `config/database.php` if needed:

```php
private $host     = 'localhost';
private $dbname   = 'food_ordering';
private $username = 'root';
private $password = '';
```

### Step 4: Configure Site Settings

Edit `config/config.php`:

```php
define('SITE_URL', 'http://localhost/foodie3d'); // Change to your URL
define('SITE_NAME', 'Foodie3D');
define('SITE_EMAIL', 'hello@foodie3d.com');
```

### Step 5: Set Permissions

```bash
# Make uploads directory writable
chmod -R 755 uploads/
```

### Step 6: Access the Website

- **Frontend**: `http://localhost/foodie3d/`
- **Admin Panel**: `http://localhost/foodie3d/admin/login.php`

## 🔑 Default Login Credentials

### Admin Account
- **Email**: admin@foodie3d.com
- **Password**: admin123

### Test User Account
- **Email**: ahmed@example.com
- **Password**: user123

> ⚠️ **Important**: Change these passwords immediately after installation!

## 📁 Project Structure

```
foodie3d/
├── admin/                  # Admin panel files
│   ├── index.php          # Admin dashboard
│   ├── login.php          # Admin login
│   ├── sidebar.php        # Admin sidebar
│   ├── header.php         # Admin header
│   └── footer.php         # Admin footer
├── api/                    # API endpoints
│   ├── cart-add.php       # Add to cart
│   ├── cart-get.php       # Get cart
│   ├── cart-update.php    # Update cart
│   ├── cart-remove.php    # Remove from cart
│   └── order-create.php   # Create order
├── assets/                 # Static assets
│   ├── css/               # Stylesheets
│   │   ├── variables.css  # CSS variables
│   │   ├── base.css       # Base styles
│   │   ├── components.css # Components
│   │   ├── header.css     # Header styles
│   │   ├── animations.css # Animations
│   │   ├── home.css       # Home page
│   │   ├── menu.css       # Menu page
│   │   ├── cart.css       # Cart & checkout
│   │   ├── auth.css       # Auth pages
│   │   └── dashboard.css  # Dashboard
│   ├── js/                # JavaScript files
│   │   ├── config.js      # Configuration
│   │   ├── utils.js       # Utilities
│   │   ├── header.js      # Header functionality
│   │   ├── cart.js        # Cart management
│   │   ├── animations.js  # GSAP animations
│   │   ├── three-scene.js # Three.js 3D scene
│   │   ├── home.js        # Home page logic
│   │   ├── menu.js        # Menu page logic
│   │   ├── auth.js        # Authentication
│   │   └── checkout.js    # Checkout logic
│   ├── images/            # Image assets
│   └── fonts/             # Custom fonts
├── config/                 # Configuration files
│   ├── config.php         # Main configuration
│   └── database.php       # Database connection
├── dashboard/              # User dashboard
│   ├── index.php          # Dashboard home
│   └── sidebar.php        # Dashboard sidebar
├── database/               # Database files
│   └── food_ordering.sql  # Database schema
├── includes/               # Reusable components
│   ├── header.php         # Site header
│   └── footer.php         # Site footer
├── uploads/                # User uploads
│   ├── foods/             # Food images
│   ├── avatars/           # User avatars
│   └── categories/        # Category images
├── index.php               # Home page
├── menu.php                # Menu page
├── cart.php                # Shopping cart
├── checkout.php            # Checkout page
├── login.php               # User login
├── register.php            # User registration
├── logout.php              # User logout
├── about.php               # About page
├── contact.php             # Contact page
├── order-tracking.php      # Order tracking
├── order-confirmation.php  # Order confirmation
├── 404.php                 # Error page
├── .htaccess               # URL rewriting
└── README.md               # This file
```

## 🎨 Customization

### Change Colors

Edit `assets/css/variables.css`:

```css
:root {
    --primary-color: #ff6b35;
    --secondary-color: #f7931e;
    --accent-pink: #e91e63;
    /* ... more variables */
}
```

### Add New Categories

1. Login to Admin Panel
2. Go to Categories
3. Click "Add Category"
4. Fill in the details and upload an image

### Add New Food Items

1. Login to Admin Panel
2. Go to Foods
3. Click "Add Food"
4. Select category, add details, price, and upload image

### Customize 3D Scene

Edit `assets/js/three-scene.js` to modify:
- Food models
- Lighting
- Camera position
- Animation speeds

## 🔧 Configuration

### Site Settings

Edit `config/config.php`:

```php
// Pricing
define('TAX_RATE', 8);              // Tax percentage
define('DELIVERY_FEE', 150);        // Delivery fee
define('FREE_DELIVERY_MIN', 2000);  // Free delivery threshold
define('MIN_ORDER_AMOUNT', 300);    // Minimum order

// Upload settings
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
```

### Email Configuration

To enable email notifications, add to `config/config.php`:

```php
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-password');
```

## 📊 Database Schema

The database includes 14 tables:
- `users` - User accounts
- `admins` - Admin accounts
- `categories` - Food categories
- `foods` - Food items
- `orders` - Orders
- `order_items` - Order line items
- `payments` - Payment records
- `reviews` - Customer reviews
- `favorites` - User favorites
- `addresses` - User addresses
- `coupons` - Discount coupons
- `notifications` - User notifications
- `contact_messages` - Contact form submissions
- `settings` - Site settings

## 🌐 Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Opera (latest)

## 📱 Responsive Breakpoints

- Mobile: < 576px
- Tablet: 576px - 768px
- Laptop: 768px - 992px
- Desktop: 992px - 1200px
- Large Desktop: > 1200px

## 🔐 Security Best Practices

1. **Change default passwords** immediately after installation
2. **Use HTTPS** in production
3. **Keep PHP and MySQL updated**
4. **Regular database backups**
5. **Validate all user inputs**
6. **Use prepared statements** (already implemented)
7. **Enable CSRF protection** (already implemented)
8. **Sanitize outputs** (already implemented)

## 🚀 Deployment

### For Production:

1. Set `DEBUG_MODE` to `false` in `config/config.php`
2. Enable HTTPS in `.htaccess`
3. Change database credentials
4. Set proper file permissions
5. Enable caching
6. Minify CSS and JavaScript
7. Optimize images

### Recommended Hosting:
- PHP 8.0+ support
- MySQL 5.7+
- SSL Certificate
- At least 1GB RAM
- SSD Storage

## 🐛 Troubleshooting

### Database Connection Error
- Check database credentials in `config/database.php`
- Ensure database exists
- Check MySQL service is running

### 404 Errors
- Ensure `.htaccess` is working
- Check `mod_rewrite` is enabled
- Verify file permissions

### Images Not Showing
- Check `uploads/` directory permissions (755)
- Verify image paths in database
- Check file upload settings in PHP

### 3D Scene Not Loading
- Check browser console for errors
- Ensure Three.js is loaded
- Verify WebGL is supported

## 📝 License

This project is open source and available under the MIT License.

## 🤝 Support

For support, issues, or feature requests:
- Create an issue on GitHub
- Email: support@foodie3d.com

## 🎉 Credits

Built with:
- [Bootstrap 5](https://getbootstrap.com/)
- [Font Awesome](https://fontawesome.com/)
- [GSAP](https://greensock.com/gsap/)
- [Three.js](https://threejs.org/)
- [AOS](https://michalsnik.github.io/aos/)
- [SweetAlert2](https://sweetalert2.github.io/)
- [Chart.js](https://www.chartjs.org/)

## 📈 Future Enhancements

- [ ] Real-time order tracking with WebSockets
- [ ] Mobile app (React Native)
- [ ] Multi-language support
- [ ] Advanced analytics dashboard
- [ ] Restaurant partner portal
- [ ] Delivery driver app
- [ ] AI-powered recommendations
- [ ] Voice ordering
- [ ] AR menu preview

---

**Made with ❤️ for food lovers everywhere**

© 2024 Foodie3D. All rights reserved.
