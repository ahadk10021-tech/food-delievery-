/**
 * ============================================================
 * GSAP & SCROLL ANIMATIONS
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 * Advanced animations using GSAP and ScrollTrigger
 * ============================================================
 */

class AnimationManager {
    constructor() {
        this.gsap = window.gsap;
        this.ScrollTrigger = window.ScrollTrigger;
        
        if (this.gsap && this.ScrollTrigger) {
            this.gsap.registerPlugin(this.ScrollTrigger);
        }
        
        this.init();
    }

    init() {
        if (!this.gsap) {
            console.warn('GSAP not loaded, animations disabled');
            return;
        }

        this.setupScrollAnimations();
        this.setupHoverAnimations();
        this.setupParallaxEffects();
        this.setupTextAnimations();
        this.setupCardAnimations();
        this.setupCounterAnimations();
        this.setupMouseFollowEffects();
    }

    /**
     * Setup scroll-triggered animations
     */
    setupScrollAnimations() {
        // Fade in up animations
        this.gsap.utils.toArray('.fade-in-up').forEach(element => {
            this.gsap.from(element, {
                scrollTrigger: {
                    trigger: element,
                    start: 'top 85%',
                    end: 'top 50%',
                    toggleActions: 'play none none reverse'
                },
                y: 50,
                opacity: 0,
                duration: 0.8,
                ease: 'power2.out'
            });
        });

        // Fade in down animations
        this.gsap.utils.toArray('.fade-in-down').forEach(element => {
            this.gsap.from(element, {
                scrollTrigger: {
                    trigger: element,
                    start: 'top 85%',
                    toggleActions: 'play none none reverse'
                },
                y: -50,
                opacity: 0,
                duration: 0.8,
                ease: 'power2.out'
            });
        });

        // Fade in left animations
        this.gsap.utils.toArray('.fade-in-left').forEach(element => {
            this.gsap.from(element, {
                scrollTrigger: {
                    trigger: element,
                    start: 'top 85%',
                    toggleActions: 'play none none reverse'
                },
                x: -50,
                opacity: 0,
                duration: 0.8,
                ease: 'power2.out'
            });
        });

        // Fade in right animations
        this.gsap.utils.toArray('.fade-in-right').forEach(element => {
            this.gsap.from(element, {
                scrollTrigger: {
                    trigger: element,
                    start: 'top 85%',
                    toggleActions: 'play none none reverse'
                },
                x: 50,
                opacity: 0,
                duration: 0.8,
                ease: 'power2.out'
            });
        });

        // Scale in animations
        this.gsap.utils.toArray('.scale-in').forEach(element => {
            this.gsap.from(element, {
                scrollTrigger: {
                    trigger: element,
                    start: 'top 85%',
                    toggleActions: 'play none none reverse'
                },
                scale: 0.8,
                opacity: 0,
                duration: 0.8,
                ease: 'back.out(1.7)'
            });
        });

        // Stagger animations for grids
        this.gsap.utils.toArray('.stagger-grid').forEach(grid => {
            const items = grid.querySelectorAll('.stagger-item');
            
            this.gsap.from(items, {
                scrollTrigger: {
                    trigger: grid,
                    start: 'top 80%',
                    toggleActions: 'play none none reverse'
                },
                y: 50,
                opacity: 0,
                duration: 0.6,
                stagger: 0.1,
                ease: 'power2.out'
            });
        });
    }

    /**
     * Setup hover animations
     */
    setupHoverAnimations() {
        // 3D card hover effect
        this.gsap.utils.toArray('.food-card, .glass-card').forEach(card => {
            card.addEventListener('mouseenter', () => {
                this.gsap.to(card, {
                    rotationY: 5,
                    rotationX: -5,
                    transformPerspective: 1000,
                    duration: 0.3,
                    ease: 'power2.out'
                });
            });

            card.addEventListener('mouseleave', () => {
                this.gsap.to(card, {
                    rotationY: 0,
                    rotationX: 0,
                    duration: 0.3,
                    ease: 'power2.out'
                });
            });

            // Mouse move effect for 3D tilt
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateY = ((x - centerX) / centerX) * 5;
                const rotateX = ((centerY - y) / centerY) * 5;
                
                this.gsap.to(card, {
                    rotationY: rotateY,
                    rotationX: rotateX,
                    transformPerspective: 1000,
                    duration: 0.3,
                    ease: 'power2.out'
                });
            });
        });

        // Button hover animations
        this.gsap.utils.toArray('.btn').forEach(button => {
            button.addEventListener('mouseenter', () => {
                this.gsap.to(button, {
                    scale: 1.05,
                    duration: 0.2,
                    ease: 'power2.out'
                });
            });

            button.addEventListener('mouseleave', () => {
                this.gsap.to(button, {
                    scale: 1,
                    duration: 0.2,
                    ease: 'power2.out'
                });
            });
        });
    }

    /**
     * Setup parallax effects
     */
    setupParallaxEffects() {
        // Parallax background elements
        this.gsap.utils.toArray('.parallax').forEach(element => {
            const speed = element.dataset.parallaxSpeed || 0.5;
            
            this.gsap.to(element, {
                scrollTrigger: {
                    trigger: element,
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: 1
                },
                y: (i, target) => -this.ScrollTrigger.maxScroll(window) * speed,
                ease: 'none'
            });
        });

        // Hero section parallax
        const heroSection = document.querySelector('.hero-section');
        if (heroSection) {
            this.gsap.to('.hero-content', {
                scrollTrigger: {
                    trigger: heroSection,
                    start: 'top top',
                    end: 'bottom top',
                    scrub: 1
                },
                y: 100,
                opacity: 0,
                ease: 'none'
            });
        }
    }

    /**
     * Setup text animations
     */
    setupTextAnimations() {
        // Split text animation for headings
        this.gsap.utils.toArray('.animate-text').forEach(element => {
            const text = element.textContent;
            element.innerHTML = ''; // Clear original text
            
            const chars = text.split('').map(char => {
                return `<span class="char" style="display: inline-block;">${char === ' ' ? '&nbsp;' : char}</span>`;
            }).join('');
            
            element.innerHTML = chars;
            
            this.gsap.from(element.querySelectorAll('.char'), {
                scrollTrigger: {
                    trigger: element,
                    start: 'top 80%',
                    toggleActions: 'play none none reverse'
                },
                opacity: 0,
                y: 50,
                rotationX: -90,
                stagger: 0.02,
                duration: 0.8,
                ease: 'back.out(1.7)'
            });
        });

        // Typewriter effect
        this.gsap.utils.toArray('.typewriter').forEach(element => {
            const text = element.textContent;
            element.textContent = '';
            
            this.gsap.to(element, {
                scrollTrigger: {
                    trigger: element,
                    start: 'top 80%',
                    toggleActions: 'play none none reverse'
                },
                text: text,
                duration: text.length * 0.05,
                ease: 'none'
            });
        });
    }

    /**
     * Setup card animations
     */
    setupCardAnimations() {
        // Floating cards animation
        this.gsap.utils.toArray('.float').forEach((element, index) => {
            this.gsap.to(element, {
                y: -20,
                duration: 2 + (index * 0.2),
                repeat: -1,
                yoyo: true,
                ease: 'power1.inOut'
            });
        });

        // Card entrance animations
        this.gsap.utils.toArray('.card-entrance').forEach((card, index) => {
            this.gsap.from(card, {
                scrollTrigger: {
                    trigger: card,
                    start: 'top 85%',
                    toggleActions: 'play none none reverse'
                },
                y: 100,
                opacity: 0,
                rotation: -5,
                duration: 0.8,
                delay: index * 0.1,
                ease: 'power3.out'
            });
        });
    }

    /**
     * Setup counter animations
     */
    setupCounterAnimations() {
        this.gsap.utils.toArray('.counter').forEach(counter => {
            const target = parseInt(counter.dataset.target || counter.textContent);
            const duration = parseFloat(counter.dataset.duration || '2');
            
            this.gsap.from(counter, {
                scrollTrigger: {
                    trigger: counter,
                    start: 'top 80%',
                    toggleActions: 'play none none reverse'
                },
                textContent: 0,
                duration: duration,
                ease: 'power2.out',
                snap: { textContent: 1 },
                onUpdate: function() {
                    counter.textContent = Math.ceil(parseFloat(counter.textContent)).toLocaleString();
                }
            });
        });
    }

    /**
     * Setup mouse follow effects
     */
    setupMouseFollowEffects() {
        const mouseFollowElements = document.querySelectorAll('.mouse-follow');
        
        if (mouseFollowElements.length === 0) return;

        let mouseX = 0;
        let mouseY = 0;

        document.addEventListener('mousemove', (e) => {
            mouseX = e.clientX;
            mouseY = e.clientY;
        });

        mouseFollowElements.forEach(element => {
            const speed = parseFloat(element.dataset.followSpeed || '0.1');
            
            this.gsap.ticker.add(() => {
                const rect = element.getBoundingClientRect();
                const elementX = rect.left + rect.width / 2;
                const elementY = rect.top + rect.height / 2;
                
                const deltaX = (mouseX - elementX) * speed;
                const deltaY = (mouseY - elementY) * speed;
                
                this.gsap.to(element, {
                    x: deltaX,
                    y: deltaY,
                    duration: 0.5,
                    ease: 'power2.out'
                });
            });
        });
    }

    /**
     * Create custom timeline animation
     * @param {HTMLElement} element - Target element
     * @param {Object} options - Animation options
     * @returns {gsap.core.Timeline} GSAP timeline
     */
    createTimeline(element, options = {}) {
        const defaults = {
            duration: 1,
            ease: 'power2.out',
            y: 50,
            opacity: 0
        };

        const config = { ...defaults, ...options };

        const tl = this.gsap.timeline({
            scrollTrigger: {
                trigger: element,
                start: 'top 80%',
                toggleActions: 'play none none reverse'
            }
        });

        tl.from(element, config);

        return tl;
    }

    /**
     * Animate element on scroll into view
     * @param {HTMLElement} element - Target element
     * @param {Object} options - Animation options
     */
    animateOnScroll(element, options = {}) {
        if (!element) return;

        const defaults = {
            y: 50,
            opacity: 0,
            duration: 0.8,
            ease: 'power2.out'
        };

        const config = { ...defaults, ...options };

        this.gsap.from(element, {
            scrollTrigger: {
                trigger: element,
                start: 'top 85%',
                toggleActions: 'play none none reverse'
            },
            ...config
        });
    }

    /**
     * Create stagger animation for multiple elements
     * @param {string} selector - CSS selector
     * @param {Object} options - Animation options
     */
    staggerAnimation(selector, options = {}) {
        const elements = this.gsap.utils.toArray(selector);
        
        if (elements.length === 0) return;

        const defaults = {
            y: 50,
            opacity: 0,
            duration: 0.6,
            stagger: 0.1,
            ease: 'power2.out'
        };

        const config = { ...defaults, ...options };

        this.gsap.from(elements, {
            scrollTrigger: {
                trigger: elements[0],
                start: 'top 80%',
                toggleActions: 'play none none reverse'
            },
            ...config
        });
    }

    /**
     * Refresh all ScrollTrigger instances
     */
    refresh() {
        if (this.ScrollTrigger) {
            this.ScrollTrigger.refresh();
        }
    }

    /**
     * Kill all animations
     */
    killAll() {
        if (this.gsap) {
            this.gsap.globalTimeline.clear();
        }
        if (this.ScrollTrigger) {
            this.ScrollTrigger.getAll().forEach(trigger => trigger.kill());
        }
    }
}

// Initialize animation manager when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    window.animationManager = new AnimationManager();
});

// Export for module usage
if (typeof module !== 'undefined' && module.exports) {
    module.exports = AnimationManager;
}
