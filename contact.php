<?php
/**
 * ============================================================
 * CONTACT PAGE
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 * Contact form and information
 * ============================================================
 */

require_once __DIR__ . '/config/config.php';

$page_title = 'Contact Us';
$page_description = 'Get in touch with Foodie3D. We\'re here to help!';

include __DIR__ . '/includes/header.php';
?>

<!-- ============================================================
     CONTACT HERO
     ============================================================ -->
<section class="page-hero">
    <div class="container">
        <h1 class="page-hero-title" data-aos="fade-up">Contact Us</h1>
        <p class="page-hero-subtitle" data-aos="fade-up" data-aos-delay="100">
            Have questions? We'd love to hear from you!
        </p>
        <div class="page-breadcrumb" data-aos="fade-up" data-aos-delay="200">
            <a href="<?php echo url('index.php'); ?>">Home</a>
            <span class="separator">/</span>
            <span class="current">Contact</span>
        </div>
    </div>
</section>

<!-- ============================================================
     CONTACT SECTION
     ============================================================ -->
<section class="contact-section section">
    <div class="container">
        <div class="row">
            <!-- Contact Info -->
            <div class="col-lg-5" data-aos="fade-right">
                <div class="contact-info-wrapper">
                    <h2 class="contact-info-title">Get in Touch</h2>
                    <p class="contact-info-text">
                        We're here to help and answer any questions you might have. 
                        We look forward to hearing from you!
                    </p>
                    
                    <div class="contact-info-items">
                        <div class="contact-info-item">
                            <div class="contact-info-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="contact-info-content">
                                <h4>Our Location</h4>
                                <p>123 Food Street, Gulberg III<br>Lahore, Pakistan</p>
                            </div>
                        </div>
                        
                        <div class="contact-info-item">
                            <div class="contact-info-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="contact-info-content">
                                <h4>Phone Number</h4>
                                <p><a href="tel:+923001234567">+92 300 1234567</a></p>
                                <p><a href="tel:+924235761234">+92 42 35761234</a></p>
                            </div>
                        </div>
                        
                        <div class="contact-info-item">
                            <div class="contact-info-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="contact-info-content">
                                <h4>Email Address</h4>
                                <p><a href="mailto:info@foodie3d.com">info@foodie3d.com</a></p>
                                <p><a href="mailto:support@foodie3d.com">support@foodie3d.com</a></p>
                            </div>
                        </div>
                        
                        <div class="contact-info-item">
                            <div class="contact-info-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="contact-info-content">
                                <h4>Working Hours</h4>
                                <p>Monday - Sunday: 10:00 AM - 11:00 PM</p>
                                <p>24/7 Online Support</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Social Links -->
                    <div class="contact-social">
                        <h4>Follow Us</h4>
                        <div class="social-links">
                            <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="col-lg-7" data-aos="fade-left">
                <div class="contact-form-wrapper">
                    <h2 class="contact-form-title">Send us a Message</h2>
                    <p class="contact-form-text">
                        Fill out the form below and we'll get back to you as soon as possible.
                    </p>
                    
                    <form id="contactForm" class="contact-form">
                        <?php echo csrfField(); ?>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">First Name</label>
                                <input type="text" name="first_name" class="form-control" 
                                       placeholder="John" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Last Name</label>
                                <input type="text" name="last_name" class="form-control" 
                                       placeholder="Doe" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control" 
                                       placeholder="john@example.com" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Phone Number</label>
                                <input type="tel" name="phone" class="form-control" 
                                       placeholder="+92 300 1234567">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Subject</label>
                            <select name="subject" class="form-control" required>
                                <option value="">Select a subject</option>
                                <option value="general">General Inquiry</option>
                                <option value="order">Order Issue</option>
                                <option value="feedback">Feedback</option>
                                <option value="partnership">Partnership</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Message</label>
                            <textarea name="message" class="form-control" rows="6" 
                                      placeholder="Tell us how we can help you..." required></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-lg btn-submit-contact">
                            <i class="fas fa-paper-plane"></i>
                            <span>Send Message</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     MAP SECTION
     ============================================================ -->
<section class="map-section">
    <div class="map-container">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3401.8453767891!2d74.3587!3d31.5204!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzHCsDMxJzEzLjQiTiA3NMKwMjEnMzEuMyJF!5e0!3m2!1sen!2s!4v1234567890"
            width="100%" 
            height="450" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy">
        </iframe>
    </div>
</section>

<!-- ============================================================
     FAQ SECTION
     ============================================================ -->
<section class="faq-section section bg-secondary">
    <div class="container">
        <div class="section-heading text-center" data-aos="fade-up">
            <span class="section-subtitle">FAQ</span>
            <h2 class="section-title">Frequently Asked Questions</h2>
            <p class="section-description">
                Find answers to common questions about our service.
            </p>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion" id="faqAccordion">
                    <?php 
                    $faqs = [
                        [
                            'q' => 'How long does delivery take?',
                            'a' => 'Delivery typically takes 30-45 minutes depending on your location and order volume. You can track your order in real-time through our app.'
                        ],
                        [
                            'q' => 'What payment methods do you accept?',
                            'a' => 'We accept cash on delivery, credit/debit cards (Visa, MasterCard), and mobile wallets like JazzCash and EasyPaisa.'
                        ],
                        [
                            'q' => 'Is there a minimum order amount?',
                            'a' => 'Yes, the minimum order amount is PKR 500. Orders above PKR 2000 qualify for free delivery.'
                        ],
                        [
                            'q' => 'Can I cancel my order?',
                            'a' => 'You can cancel your order within 5 minutes of placing it. After that, the restaurant begins preparation and cancellation may not be possible.'
                        ],
                        [
                            'q' => 'What if my order is wrong or missing items?',
                            'a' => 'Please contact our support team immediately. We\'ll work with the restaurant to resolve the issue and provide a refund or replacement as appropriate.'
                        ],
                        [
                            'q' => 'Do you deliver to my area?',
                            'a' => 'We deliver to most areas in Lahore, Karachi, and Islamabad. Enter your address during checkout to confirm delivery availability.'
                        ]
                    ];
                    
                    foreach ($faqs as $index => $faq): 
                    ?>
                        <div class="accordion-item" data-aos="fade-up" data-aos-delay="<?php echo $index * 50; ?>">
                            <h3 class="accordion-header">
                                <button class="accordion-button <?php echo $index > 0 ? 'collapsed' : ''; ?>" 
                                        type="button" 
                                        data-bs-toggle="collapse" 
                                        data-bs-target="#faq<?php echo $index; ?>">
                                    <?php echo $faq['q']; ?>
                                </button>
                            </h3>
                            <div id="faq<?php echo $index; ?>" 
                                 class="accordion-collapse collapse <?php echo $index === 0 ? 'show' : ''; ?>" 
                                 data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <?php echo $faq['a']; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
