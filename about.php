<?php
/**
 * ============================================================
 * ABOUT PAGE
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 * Company information and story
 * ============================================================
 */

require_once __DIR__ . '/config/config.php';

$page_title = 'About Us';
$page_description = 'Learn about Foodie3D and our mission to deliver delicious food.';

include __DIR__ . '/includes/header.php';
?>

<!-- ============================================================
     ABOUT HERO
     ============================================================ -->
<section class="page-hero">
    <div class="container">
        <h1 class="page-hero-title" data-aos="fade-up">About Foodie3D</h1>
        <p class="page-hero-subtitle" data-aos="fade-up" data-aos-delay="100">
            Our story, mission, and the team behind your favorite food delivery platform
        </p>
        <div class="page-breadcrumb" data-aos="fade-up" data-aos-delay="200">
            <a href="<?php echo url('index.php'); ?>">Home</a>
            <span class="separator">/</span>
            <span class="current">About Us</span>
        </div>
    </div>
</section>

<!-- ============================================================
     OUR STORY SECTION
     ============================================================ -->
<section class="about-story section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="about-image-wrapper">
                    <img src="<?php echo asset('images/about-story.jpg'); ?>" alt="Our Story" class="about-image">
                    <div class="about-image-badge">
                        <span class="badge-number">10+</span>
                        <span class="badge-text">Years of Excellence</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="about-content">
                    <span class="section-subtitle">Our Story</span>
                    <h2 class="section-title">Bringing Delicious Food to Your Doorstep</h2>
                    <p class="about-text">
                        Founded in 2015, Foodie3D started with a simple mission: to make delicious, 
                        high-quality food accessible to everyone. What began as a small local delivery 
                        service has grown into Pakistan's premier food delivery platform.
                    </p>
                    <p class="about-text">
                        We partner with the best restaurants and chefs to bring you a wide variety of 
                        cuisines, from classic burgers and pizzas to authentic Pakistani dishes and 
                        international flavors. Every meal is prepared with fresh ingredients and 
                        delivered with care.
                    </p>
                    <div class="about-features">
                        <div class="about-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Fresh Ingredients</span>
                        </div>
                        <div class="about-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Fast Delivery</span>
                        </div>
                        <div class="about-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Quality Guaranteed</span>
                        </div>
                        <div class="about-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>24/7 Support</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     MISSION & VISION SECTION
     ============================================================ -->
<section class="mission-section section bg-secondary">
    <div class="container">
        <div class="row">
            <div class="col-md-6" data-aos="fade-up">
                <div class="mission-card">
                    <div class="mission-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3 class="mission-title">Our Mission</h3>
                    <p class="mission-text">
                        To revolutionize food delivery by combining cutting-edge technology with 
                        exceptional culinary experiences. We strive to make ordering food as enjoyable 
                        as eating it, providing a seamless 3D interactive platform that brings menus to life.
                    </p>
                </div>
            </div>
            <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="mission-card">
                    <div class="mission-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h3 class="mission-title">Our Vision</h3>
                    <p class="mission-text">
                        To become the most trusted and loved food delivery platform in Pakistan, 
                        known for our innovation, quality, and customer satisfaction. We envision a 
                        future where everyone can enjoy restaurant-quality meals at home with just a few clicks.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     WHY CHOOSE US SECTION
     ============================================================ -->
<section class="why-choose-section section">
    <div class="container">
        <div class="section-heading text-center" data-aos="fade-up">
            <span class="section-subtitle">Why Choose Us</span>
            <h2 class="section-title">What Makes Us Different</h2>
            <p class="section-description">
                We're not just another food delivery service. Here's why thousands of customers trust us.
            </p>
        </div>
        
        <div class="row">
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h4 class="feature-title">Premium Quality</h4>
                    <p class="feature-text">
                        We partner only with top-rated restaurants that meet our strict quality standards.
                    </p>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h4 class="feature-title">Fast Delivery</h4>
                    <p class="feature-text">
                        Our optimized delivery network ensures your food arrives hot and fresh, every time.
                    </p>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-cube"></i>
                    </div>
                    <h4 class="feature-title">3D Experience</h4>
                    <p class="feature-text">
                        Our innovative 3D platform lets you see your food before you order it.
                    </p>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h4 class="feature-title">24/7 Support</h4>
                    <p class="feature-text">
                        Our dedicated support team is always here to help with any questions or issues.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     TEAM SECTION
     ============================================================ -->
<section class="team-section section bg-secondary">
    <div class="container">
        <div class="section-heading text-center" data-aos="fade-up">
            <span class="section-subtitle">Our Team</span>
            <h2 class="section-title">Meet the Experts</h2>
            <p class="section-description">
                The passionate people behind Foodie3D who make it all happen.
            </p>
        </div>
        
        <div class="row">
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                <div class="team-card">
                    <div class="team-image">
                        <img src="<?php echo asset('images/team-1.jpg'); ?>" alt="Team Member">
                    </div>
                    <div class="team-info">
                        <h4 class="team-name">Ahmed Khan</h4>
                        <p class="team-role">CEO & Founder</p>
                        <div class="team-social">
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                <div class="team-card">
                    <div class="team-image">
                        <img src="<?php echo asset('images/team-2.jpg'); ?>" alt="Team Member">
                    </div>
                    <div class="team-info">
                        <h4 class="team-name">Fatima Ali</h4>
                        <p class="team-role">Head Chef</p>
                        <div class="team-social">
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                <div class="team-card">
                    <div class="team-image">
                        <img src="<?php echo asset('images/team-3.jpg'); ?>" alt="Team Member">
                    </div>
                    <div class="team-info">
                        <h4 class="team-name">Muhammad Hassan</h4>
                        <p class="team-role">CTO</p>
                        <div class="team-social">
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                            <a href="#"><i class="fab fa-github"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
                <div class="team-card">
                    <div class="team-image">
                        <img src="<?php echo asset('images/team-4.jpg'); ?>" alt="Team Member">
                    </div>
                    <div class="team-info">
                        <h4 class="team-name">Ayesha Malik</h4>
                        <p class="team-role">Marketing Director</p>
                        <div class="team-social">
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     CTA SECTION
     ============================================================ -->
<section class="cta-section section">
    <div class="container">
        <div class="cta-card" data-aos="fade-up">
            <div class="cta-content">
                <h2 class="cta-title">Ready to Order?</h2>
                <p class="cta-text">
                    Join thousands of satisfied customers and experience the best food delivery in Pakistan.
                </p>
                <a href="<?php echo url('menu.php'); ?>" class="btn btn-primary btn-lg">
                    <i class="fas fa-utensils"></i> Browse Menu
                </a>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
