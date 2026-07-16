<?php
/**
 * ============================================================
 * FOOTER INCLUDE FILE
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 * This file contains the footer and JavaScript includes
 * Include this at the bottom of every page
 * ============================================================
 */

// Ensure config is loaded
if (!defined('FOODIE_ACCESS')) {
    require_once __DIR__ . '/../config/config.php';
}

$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
    </main><!-- End .main-content -->
    
    <!-- ============================================================
         FOOTER
         ============================================================ -->
    <footer class="site-footer">
        <!-- Footer Wave SVG -->
        <div class="footer-wave">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 120" preserveAspectRatio="none">
                <path fill="currentColor" d="M0,60 C360,120 1080,0 1440,60 L1440,120 L0,120 Z"></path>
            </svg>
        </div>
        
        <div class="container">
            <!-- Main Footer Content -->
            <div class="footer-main">
                <div class="row">
                    <!-- About Section -->
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="footer-brand">
                            <div class="footer-logo">
                                <div class="logo-icon">
                                    <i class="fas fa-utensils"></i>
                                </div>
                                <span class="logo-text">Foodie<span class="logo-accent">3D</span></span>
                            </div>
                            <p class="footer-description">
                                Experience premium food delivery with our 3D interactive platform. 
                                Fresh ingredients, authentic flavors, and exceptional service delivered to your doorstep.
                            </p>
                            <div class="footer-social">
                                <a href="https://facebook.com/foodie3d" target="_blank" rel="noopener" aria-label="Facebook">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="https://instagram.com/foodie3d" target="_blank" rel="noopener" aria-label="Instagram">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="https://twitter.com/foodie3d" target="_blank" rel="noopener" aria-label="Twitter">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="https://tiktok.com/@foodie3d" target="_blank" rel="noopener" aria-label="TikTok">
                                    <i class="fab fa-tiktok"></i>
                                </a>
                                <a href="https://youtube.com/foodie3d" target="_blank" rel="noopener" aria-label="YouTube">
                                    <i class="fab fa-youtube"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Links -->
                    <div class="col-lg-2 col-md-6 mb-4">
                        <h5 class="footer-title">Quick Links</h5>
                        <ul class="footer-links">
                            <li><a href="<?php echo url('index.php'); ?>"><i class="fas fa-chevron-right"></i> Home</a></li>
                            <li><a href="<?php echo url('menu.php'); ?>"><i class="fas fa-chevron-right"></i> Menu</a></li>
                            <li><a href="<?php echo url('about.php'); ?>"><i class="fas fa-chevron-right"></i> About Us</a></li>
                            <li><a href="<?php echo url('special-offers.php'); ?>"><i class="fas fa-chevron-right"></i> Special Offers</a></li>
                            <li><a href="<?php echo url('contact.php'); ?>"><i class="fas fa-chevron-right"></i> Contact</a></li>
                            <li><a href="<?php echo url('cart.php'); ?>"><i class="fas fa-chevron-right"></i> Cart</a></li>
                        </ul>
                    </div>
                    
                    <!-- Categories -->
                    <div class="col-lg-2 col-md-6 mb-4">
                        <h5 class="footer-title">Categories</h5>
                        <ul class="footer-links">
                            <li><a href="<?php echo url('menu.php?category=burgers'); ?>"><i class="fas fa-chevron-right"></i> Burgers</a></li>
                            <li><a href="<?php echo url('menu.php?category=pizza'); ?>"><i class="fas fa-chevron-right"></i> Pizza</a></li>
                            <li><a href="<?php echo url('menu.php?category=fries-sides'); ?>"><i class="fas fa-chevron-right"></i> Fries & Sides</a></li>
                            <li><a href="<?php echo url('menu.php?category=drinks'); ?>"><i class="fas fa-chevron-right"></i> Drinks</a></li>
                            <li><a href="<?php echo url('menu.php?category=desserts'); ?>"><i class="fas fa-chevron-right"></i> Desserts</a></li>
                            <li><a href="<?php echo url('menu.php?category=chicken'); ?>"><i class="fas fa-chevron-right"></i> Chicken</a></li>
                        </ul>
                    </div>
                    
                    <!-- Contact Info -->
                    <div class="col-lg-4 col-md-6 mb-4">
                        <h5 class="footer-title">Contact Info</h5>
                        <ul class="footer-contact">
                            <li>
                                <div class="contact-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="contact-text">
                                    <strong>Address</strong>
                                    <p>Jinnah Road, Quetta, Balochistan, Pakistan</p>
                                </div>
                            </li>
                            <li>
                                <div class="contact-icon">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="contact-text">
                                    <strong>Phone</strong>
                                    <p><a href="tel:+923001234567">+92 300 1234567</a></p>
                                </div>
                            </li>
                            <li>
                                <div class="contact-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="contact-text">
                                    <strong>Email</strong>
                                    <p><a href="mailto:hello@foodie3d.com">hello@foodie3d.com</a></p>
                                </div>
                            </li>
                            <li>
                                <div class="contact-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div class="contact-text">
                                    <strong>Hours</strong>
                                    <p>Mon - Sun: 10:00 AM - 11:00 PM</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Newsletter Section -->
            <div class="footer-newsletter">
                <div class="row align-items-center">
                    <div class="col-lg-6 mb-3 mb-lg-0">
                        <h5 class="newsletter-title">
                            <i class="fas fa-paper-plane me-2"></i>
                            Subscribe to Our Newsletter
                        </h5>
                        <p class="newsletter-text">Get exclusive offers and updates delivered to your inbox!</p>
                    </div>
                    <div class="col-lg-6">
                        <form class="newsletter-form" id="newsletterForm">
                            <?php echo csrfField(); ?>
                            <div class="input-group">
                                <input type="email" class="form-control" name="email" 
                                       placeholder="Enter your email address" required>
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-paper-plane"></i> Subscribe
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        <p class="copyright">
                            &copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.
                        </p>
                    </div>
                    <div class="col-md-6">
                        <ul class="footer-bottom-links">
                            <li><a href="<?php echo url('privacy-policy.php'); ?>">Privacy Policy</a></li>
                            <li><a href="<?php echo url('terms.php'); ?>">Terms of Service</a></li>
                            <li><a href="<?php echo url('faq.php'); ?>">FAQ</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- ============================================================
         BACK TO TOP BUTTON
         ============================================================ -->
    <button class="back-to-top" id="backToTop" aria-label="Back to top">
        <i class="fas fa-arrow-up"></i>
    </button>
    
    <!-- ============================================================
         EXTERNAL JAVASCRIPT LIBRARIES
         ============================================================ -->
    <!-- Bootstrap 5 Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- GSAP Animation Library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    
    <!-- Three.js for 3D Effects -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    
    <!-- AOS Animation Library -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Chart.js (for admin dashboard) -->
    <?php if (strpos($_SERVER['PHP_SELF'], '/admin/') !== false || $current_page === 'dashboard'): ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <?php endif; ?>
    
    <!-- ============================================================
         CUSTOM JAVASCRIPT
         ============================================================ -->
    <script src="<?php echo asset('js/config.js'); ?>"></script>
    <script src="<?php echo asset('js/utils.js'); ?>"></script>
    <script src="<?php echo asset('js/header.js'); ?>"></script>
    <script src="<?php echo asset('js/cart.js'); ?>"></script>
    <script src="<?php echo asset('js/animations.js'); ?>"></script>
    
    <?php if ($current_page === 'index'): ?>
    <script src="<?php echo asset('js/three-scene.js'); ?>"></script>
    <script src="<?php echo asset('js/home.js'); ?>"></script>
    <?php endif; ?>
    
    <?php if ($current_page === 'menu'): ?>
    <script src="<?php echo asset('js/menu.js'); ?>"></script>
    <?php endif; ?>
    
    <?php if ($current_page === 'cart'): ?>
    <script src="<?php echo asset('js/cart-page.js'); ?>"></script>
    <?php endif; ?>
    
    <?php if ($current_page === 'checkout'): ?>
    <script src="<?php echo asset('js/checkout.js'); ?>"></script>
    <?php endif; ?>
    
    <?php if (in_array($current_page, ['login', 'register', 'forgot-password'])): ?>
    <script src="<?php echo asset('js/auth.js'); ?>"></script>
    <?php endif; ?>
    
    <?php if ($current_page === 'contact'): ?>
    <script src="<?php echo asset('js/contact.js'); ?>"></script>
    <?php endif; ?>
    
    <!-- ============================================================
         INLINE SCRIPTS
         ============================================================ -->
    <script>
        // Initialize AOS (Animate On Scroll)
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true,
            offset: 100
        });
        
        // Preloader
        window.addEventListener('load', function() {
            const preloader = document.getElementById('preloader');
            document.body.classList.add('loaded');
            
            setTimeout(() => {
                preloader.classList.add('hidden');
                setTimeout(() => {
                    preloader.style.display = 'none';
                }, 500);
            }, 300);
        });
        
        // Newsletter Form Handler
        document.addEventListener('DOMContentLoaded', function() {
            const newsletterForm = document.getElementById('newsletterForm');
            if (newsletterForm) {
                newsletterForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const formData = new FormData(this);
                    const email = formData.get('email');
                    
                    // Show loading
                    const submitBtn = this.querySelector('button[type="submit"]');
                    const originalText = submitBtn.innerHTML;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Subscribing...';
                    submitBtn.disabled = true;
                    
                    // Simulate API call
                    fetch('<?php echo url('api/newsletter.php'); ?>', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Subscribed!',
                                text: 'Thank you for subscribing to our newsletter!',
                                confirmButtonColor: '#ff6b35'
                            });
                            newsletterForm.reset();
                        } else {
                            throw new Error(data.message || 'Subscription failed');
                        }
                    })
                    .catch(error => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops!',
                            text: error.message || 'Something went wrong. Please try again.',
                            confirmButtonColor: '#ff6b35'
                        });
                    })
                    .finally(() => {
                        submitBtn.innerHTML = originalText;
                        submitBtn.disabled = false;
                    });
                });
            }
        });
        
        // Load notifications for logged-in users
        <?php if (isLoggedIn()): ?>
        document.addEventListener('DOMContentLoaded', function() {
            const notificationsBtn = document.querySelector('.notification-btn');
            if (notificationsBtn) {
                notificationsBtn.addEventListener('click', function() {
                    loadNotifications();
                });
            }
            
            function loadNotifications() {
                const notificationsList = document.getElementById('notificationsList');
                if (!notificationsList || notificationsList.dataset.loaded === 'true') return;
                
                fetch('<?php echo url('api/notifications.php'); ?>')
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.notifications.length > 0) {
                            let html = '';
                            data.notifications.slice(0, 5).forEach(notif => {
                                html += `
                                    <a href="${notif.link || '#'}" class="notification-item ${notif.is_read ? '' : 'unread'}">
                                        <div class="notification-icon">
                                            <i class="fas ${notif.icon || 'fa-bell'}"></i>
                                        </div>
                                        <div class="notification-content">
                                            <h6>${notif.title}</h6>
                                            <p>${notif.message}</p>
                                            <small>${notif.time_ago}</small>
                                        </div>
                                    </a>
                                `;
                            });
                            notificationsList.innerHTML = html;
                            notificationsList.dataset.loaded = 'true';
                        } else {
                            notificationsList.innerHTML = '<div class="no-notifications"><i class="fas fa-bell-slash"></i><p>No notifications</p></div>';
                        }
                    })
                    .catch(error => {
                        console.error('Error loading notifications:', error);
                        notificationsList.innerHTML = '<div class="error-loading">Error loading notifications</div>';
                    });
            }
        });
        <?php endif; ?>
        
        // Global configuration
        window.FoodieConfig = {
            siteUrl: '<?php echo SITE_URL; ?>',
            currencySymbol: '<?php echo CURRENCY_SYMBOL; ?>',
            taxRate: <?php echo TAX_RATE; ?>,
            deliveryFee: <?php echo DELIVERY_FEE; ?>,
            freeDeliveryMin: <?php echo FREE_DELIVERY_MIN; ?>,
            isLoggedIn: <?php echo isLoggedIn() ? 'true' : 'false'; ?>,
            csrfToken: '<?php echo generateCSRFToken(); ?>'
        };
    </script>
</body>
</html>
