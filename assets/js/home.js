/**
 * ============================================================
 * HOME PAGE FUNCTIONALITY
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 * Home page specific interactions and animations
 * ============================================================
 */

class HomePage {
    constructor() {
        this.init();
    }

    init() {
        this.setupHeroAnimations();
        this.setupCategoryCards();
        this.setupFoodCards();
        this.setupTestimonialsSlider();
        this.setupNewsletterForm();
        this.setupCounters();
    }

    /**
     * Setup hero section animations
     */
    setupHeroAnimations() {
        const heroSection = document.querySelector('.hero-section');
        if (!heroSection) return;

        // Animate hero content on load
        if (window.gsap) {
            const tl = gsap.timeline();
            
            tl.from('.hero-badge', {
                y: 30,
                opacity: 0,
                duration: 0.6,
                ease: 'power2.out'
            })
            .from('.hero-title', {
                y: 50,
                opacity: 0,
                duration: 0.8,
                ease: 'power2.out'
            }, '-=0.3')
            .from('.hero-description', {
                y: 30,
                opacity: 0,
                duration: 0.6,
                ease: 'power2.out'
            }, '-=0.4')
            .from('.hero-buttons', {
                y: 30,
                opacity: 0,
                duration: 0.6,
                ease: 'power2.out'
            }, '-=0.3')
            .from('.hero-stats', {
                y: 30,
                opacity: 0,
                duration: 0.6,
                ease: 'power2.out'
            }, '-=0.2');
        }

        // Parallax effect on scroll
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const heroContent = document.querySelector('.hero-content');
            if (heroContent) {
                heroContent.style.transform = `translateY(${scrolled * 0.3}px)`;
                heroContent.style.opacity = 1 - (scrolled / 600);
            }
        });
    }

    /**
     * Setup category cards interactions
     */
    setupCategoryCards() {
        const categoryCards = document.querySelectorAll('.category-card');
        
        categoryCards.forEach(card => {
            card.addEventListener('click', (e) => {
                const categorySlug = card.dataset.category;
                if (categorySlug) {
                    window.location.href = `${FoodieConfig.siteUrl}/menu.php?category=${categorySlug}`;
                }
            });

            // Add hover sound effect (optional)
            card.addEventListener('mouseenter', () => {
                // Could add a subtle sound effect here
            });
        });
    }

    /**
     * Setup food cards interactions
     */
    setupFoodCards() {
        const foodCards = document.querySelectorAll('.food-card');
        
        foodCards.forEach(card => {
            // Quick view button
            const quickViewBtn = card.querySelector('.btn-quick-view');
            if (quickViewBtn) {
                quickViewBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    const foodId = quickViewBtn.dataset.foodId;
                    this.showQuickView(foodId);
                });
            }

            // Add to cart animation
            const addToCartBtn = card.querySelector('.btn-add-to-cart');
            if (addToCartBtn) {
                addToCartBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    this.animateAddToCart(addToCartBtn, card);
                });
            }
        });
    }

    /**
     * Show quick view modal
     * @param {string} foodId - Food item ID
     */
    async showQuickView(foodId) {
        try {
            showLoading('Loading...');
            
            const response = await ajaxGet(`${FoodieConfig.siteUrl}/api/food-detail.php`, { id: foodId });
            
            hideLoading();
            
            if (response.success) {
                this.renderQuickViewModal(response.food);
            } else {
                showErrorToast('Failed to load food details');
            }
        } catch (error) {
            hideLoading();
            console.error('Error loading food details:', error);
            showErrorToast('Failed to load food details');
        }
    }

    /**
     * Render quick view modal
     * @param {Object} food - Food data
     */
    renderQuickViewModal(food) {
        const modalHtml = `
            <div class="modal fade" id="quickViewModal" tabindex="-1">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content glass-modal">
                        <div class="modal-header border-0">
                            <h5 class="modal-title">${food.name}</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <img src="${food.image}" alt="${food.name}" class="img-fluid rounded">
                                </div>
                                <div class="col-md-6">
                                    <h4 class="text-primary mb-3">${formatPrice(food.price)}</h4>
                                    <p class="text-muted">${food.description}</p>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Quantity</label>
                                        <div class="quantity-selector">
                                            <button class="quantity-btn" data-action="decrease">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <input type="number" class="quantity-input" value="1" min="1" max="10">
                                            <button class="quantity-btn" data-action="increase">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <button class="btn btn-primary w-100 btn-add-to-cart" 
                                            data-food-id="${food.id}" 
                                            data-quantity="1">
                                        <i class="fas fa-shopping-cart"></i> Add to Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;

        // Remove existing modal if any
        const existingModal = document.getElementById('quickViewModal');
        if (existingModal) {
            existingModal.remove();
        }

        // Add modal to DOM
        document.body.insertAdjacentHTML('beforeend', modalHtml);

        // Show modal
        const modal = new bootstrap.Modal(document.getElementById('quickViewModal'));
        modal.show();

        // Setup quantity controls
        this.setupQuickViewQuantityControls();
    }

    /**
     * Setup quick view quantity controls
     */
    setupQuickViewQuantityControls() {
        const modal = document.getElementById('quickViewModal');
        if (!modal) return;

        const quantityInput = modal.querySelector('.quantity-input');
        const decreaseBtn = modal.querySelector('[data-action="decrease"]');
        const increaseBtn = modal.querySelector('[data-action="increase"]');
        const addToCartBtn = modal.querySelector('.btn-add-to-cart');

        decreaseBtn.addEventListener('click', () => {
            let value = parseInt(quantityInput.value);
            if (value > 1) {
                quantityInput.value = value - 1;
                addToCartBtn.dataset.quantity = value - 1;
            }
        });

        increaseBtn.addEventListener('click', () => {
            let value = parseInt(quantityInput.value);
            if (value < 10) {
                quantityInput.value = value + 1;
                addToCartBtn.dataset.quantity = value + 1;
            }
        });
    }

    /**
     * Animate add to cart
     * @param {HTMLElement} button - Add to cart button
     * @param {HTMLElement} card - Food card
     */
    animateAddToCart(button, card) {
        // Create flying element
        const cardImage = card.querySelector('.food-card-image img');
        const cartIcon = document.querySelector('.cart-btn');
        
        if (!cardImage || !cartIcon) return;

        const imageRect = cardImage.getBoundingClientRect();
        const cartRect = cartIcon.getBoundingClientRect();

        const flyingImage = cardImage.cloneNode(true);
        flyingImage.style.position = 'fixed';
        flyingImage.style.left = imageRect.left + 'px';
        flyingImage.style.top = imageRect.top + 'px';
        flyingImage.style.width = imageRect.width + 'px';
        flyingImage.style.height = imageRect.height + 'px';
        flyingImage.style.zIndex = '9999';
        flyingImage.style.borderRadius = '50%';
        flyingImage.style.transition = 'all 0.8s cubic-bezier(0.5, -0.5, 1, 1)';
        flyingImage.style.pointerEvents = 'none';
        
        document.body.appendChild(flyingImage);

        // Animate to cart
        setTimeout(() => {
            flyingImage.style.left = cartRect.left + cartRect.width / 2 + 'px';
            flyingImage.style.top = cartRect.top + cartRect.height / 2 + 'px';
            flyingImage.style.width = '20px';
            flyingImage.style.height = '20px';
            flyingImage.style.opacity = '0';
        }, 10);

        // Remove after animation
        setTimeout(() => {
            flyingImage.remove();
            
            // Trigger cart animation
            if (window.headerManager) {
                window.headerManager.animateCartIcon();
            }
        }, 800);
    }

    /**
     * Setup testimonials slider
     */
    setupTestimonialsSlider() {
        const slider = document.querySelector('.testimonials-slider');
        if (!slider) return;

        // Initialize Bootstrap carousel if not already
        const carousel = new bootstrap.Carousel(slider, {
            interval: 5000,
            wrap: true
        });

        // Add custom indicators animation
        slider.addEventListener('slide.bs.carousel', (e) => {
            const activeIndicator = slider.querySelectorAll('.carousel-indicators button')[e.to];
            if (activeIndicator) {
                activeIndicator.classList.add('active');
            }
        });
    }

    /**
     * Setup newsletter form
     */
    setupNewsletterForm() {
        const newsletterForm = document.getElementById('newsletterForm');
        if (!newsletterForm) return;

        newsletterForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const email = newsletterForm.querySelector('input[name="email"]').value;
            const submitBtn = newsletterForm.querySelector('button[type="submit"]');
            
            // Validate email
            if (!FoodieConfig.validation.email.test(email)) {
                showErrorToast('Please enter a valid email address');
                return;
            }

            // Show loading state
            const originalContent = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Subscribing...';

            try {
                const formData = new FormData(newsletterForm);
                const response = await ajaxFormData(getApiUrl(FoodieConfig.endpoints.newsletter), formData);

                if (response.success) {
                    showSuccessToast('Successfully subscribed to newsletter!');
                    newsletterForm.reset();
                } else {
                    showErrorToast(response.message || 'Failed to subscribe');
                }
            } catch (error) {
                console.error('Newsletter subscription error:', error);
                showErrorToast('Failed to subscribe. Please try again.');
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalContent;
            }
        });
    }

    /**
     * Setup animated counters
     */
    setupCounters() {
        const counters = document.querySelectorAll('.counter');
        
        const observerOptions = {
            threshold: 0.5
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    this.animateCounter(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        counters.forEach(counter => {
            observer.observe(counter);
        });
    }

    /**
     * Animate counter
     * @param {HTMLElement} counter - Counter element
     */
    animateCounter(counter) {
        const target = parseInt(counter.dataset.target);
        const duration = 2000; // 2 seconds
        const step = target / (duration / 16); // 60 FPS
        let current = 0;

        const updateCounter = () => {
            current += step;
            if (current < target) {
                counter.textContent = Math.floor(current).toLocaleString();
                requestAnimationFrame(updateCounter);
            } else {
                counter.textContent = target.toLocaleString();
            }
        };

        updateCounter();
    }

    /**
     * Setup special offers countdown
     */
    setupCountdown() {
        const countdownElements = document.querySelectorAll('.countdown');
        
        countdownElements.forEach(element => {
            const endDate = new Date(element.dataset.endDate).getTime();
            
            const updateCountdown = () => {
                const now = new Date().getTime();
                const distance = endDate - now;

                if (distance < 0) {
                    element.innerHTML = '<span class="text-danger">Offer Expired</span>';
                    return;
                }

                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                element.innerHTML = `
                    <div class="timer-block">
                        <span class="timer-number">${days}</span>
                        <span class="timer-label">Days</span>
                    </div>
                    <div class="timer-block">
                        <span class="timer-number">${hours}</span>
                        <span class="timer-label">Hours</span>
                    </div>
                    <div class="timer-block">
                        <span class="timer-number">${minutes}</span>
                        <span class="timer-label">Mins</span>
                    </div>
                    <div class="timer-block">
                        <span class="timer-number">${seconds}</span>
                        <span class="timer-label">Secs</span>
                    </div>
                `;
            };

            updateCountdown();
            setInterval(updateCountdown, 1000);
        });
    }
}

// Initialize home page when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    if (document.querySelector('.home-page')) {
        window.homePage = new HomePage();
    }
});

// Export for module usage
if (typeof module !== 'undefined' && module.exports) {
    module.exports = HomePage;
}
