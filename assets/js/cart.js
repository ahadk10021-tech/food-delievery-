/**
 * ============================================================
 * CART MANAGEMENT
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 * AJAX cart operations - add, remove, update, clear
 * ============================================================
 */

class CartManager {
    constructor() {
        this.cart = [];
        this.init();
    }

    init() {
        this.loadCart();
        this.setupEventListeners();
    }

    /**
     * Setup global event listeners for cart operations
     */
    setupEventListeners() {
        // Delegate click events for add to cart buttons
        document.addEventListener('click', (e) => {
            const addToCartBtn = e.target.closest('.btn-add-to-cart, [data-add-to-cart]');
            if (addToCartBtn) {
                e.preventDefault();
                this.handleAddToCart(addToCartBtn);
            }

            // Remove from cart
            const removeBtn = e.target.closest('.cart-item-remove, [data-remove-from-cart]');
            if (removeBtn) {
                e.preventDefault();
                this.handleRemoveFromCart(removeBtn);
            }

            // Update quantity
            const quantityBtn = e.target.closest('.cart-quantity-btn');
            if (quantityBtn) {
                e.preventDefault();
                this.handleQuantityUpdate(quantityBtn);
            }

            // Apply coupon
            const couponBtn = e.target.closest('.btn-apply-coupon');
            if (couponBtn) {
                e.preventDefault();
                this.handleApplyCoupon();
            }

            // Remove coupon
            const removeCouponBtn = e.target.closest('.coupon-remove');
            if (removeCouponBtn) {
                e.preventDefault();
                this.handleRemoveCoupon();
            }

            // Toggle favorite
            const favoriteBtn = e.target.closest('.food-card-favorite, [data-toggle-favorite]');
            if (favoriteBtn) {
                e.preventDefault();
                this.handleToggleFavorite(favoriteBtn);
            }
        });

        // Listen for cart updates from other components
        window.addEventListener('cartUpdated', () => {
            this.loadCart();
        });
    }

    /**
     * Load cart from server
     */
    async loadCart() {
        try {
            const response = await ajaxGet(getApiUrl(FoodieConfig.endpoints.cart.get));
            
            if (response.success) {
                this.cart = response.cart || [];
                this.updateCartUI();
                
                // Update header cart count
                if (window.headerManager) {
                    window.headerManager.setCartCount(response.count || 0);
                }
            }
        } catch (error) {
            console.error('Error loading cart:', error);
        }
    }

    /**
     * Handle add to cart button click
     * @param {HTMLElement} button - Add to cart button
     */
    async handleAddToCart(button) {
        const foodId = button.dataset.foodId;
        const quantity = parseInt(button.dataset.quantity || '1');
        const sizeId = button.dataset.sizeId || null;
        const addons = button.dataset.addons ? JSON.parse(button.dataset.addons) : [];

        if (!foodId) {
            showErrorToast('Invalid food item');
            return;
        }

        // Show loading state
        const originalContent = button.innerHTML;
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';

        try {
            const response = await ajaxPost(getApiUrl(FoodieConfig.endpoints.cart.add), {
                food_id: foodId,
                quantity: quantity,
                size_id: sizeId,
                addons: addons
            });

            if (response.success) {
                showSuccessToast(response.message || 'Item added to cart');
                await this.loadCart();
                
                // Animate cart icon
                this.animateCartIcon();
            } else {
                showErrorToast(response.message || 'Failed to add item');
            }
        } catch (error) {
            console.error('Error adding to cart:', error);
            showErrorToast('Failed to add item to cart');
        } finally {
            button.disabled = false;
            button.innerHTML = originalContent;
        }
    }

    /**
     * Handle remove from cart
     * @param {HTMLElement} button - Remove button
     */
    async handleRemoveFromCart(button) {
        const cartKey = button.dataset.cartKey;
        
        if (!cartKey) return;

        const confirmed = await showConfirmation(
            'Remove Item',
            'Are you sure you want to remove this item from your cart?',
            'Yes, remove'
        );

        if (!confirmed) return;

        try {
            const response = await ajaxPost(getApiUrl(FoodieConfig.endpoints.cart.remove), {
                cart_key: cartKey
            });

            if (response.success) {
                showSuccessToast('Item removed from cart');
                await this.loadCart();
                
                // Remove item from DOM with animation
                const cartItem = button.closest('.cart-item');
                if (cartItem) {
                    cartItem.style.transition = 'all 0.3s ease';
                    cartItem.style.opacity = '0';
                    cartItem.style.transform = 'translateX(-100%)';
                    setTimeout(() => cartItem.remove(), 300);
                }
            } else {
                showErrorToast(response.message || 'Failed to remove item');
            }
        } catch (error) {
            console.error('Error removing from cart:', error);
            showErrorToast('Failed to remove item');
        }
    }

    /**
     * Handle quantity update
     * @param {HTMLElement} button - Quantity button
     */
    async handleQuantityUpdate(button) {
        const cartKey = button.dataset.cartKey;
        const action = button.dataset.action; // 'increase' or 'decrease'
        const input = button.parentElement.querySelector('.cart-quantity-input');
        
        if (!cartKey || !input) return;

        let quantity = parseInt(input.value);
        
        if (action === 'increase') {
            quantity++;
        } else if (action === 'decrease') {
            quantity--;
        }

        if (quantity < 1) {
            // Remove item if quantity is 0
            const removeBtn = button.closest('.cart-item').querySelector('.cart-item-remove');
            if (removeBtn) {
                this.handleRemoveFromCart(removeBtn);
            }
            return;
        }

        // Disable buttons during update
        const buttons = button.parentElement.querySelectorAll('.cart-quantity-btn');
        buttons.forEach(btn => btn.disabled = true);

        try {
            const response = await ajaxPost(getApiUrl(FoodieConfig.endpoints.cart.update), {
                cart_key: cartKey,
                quantity: quantity
            });

            if (response.success) {
                input.value = quantity;
                await this.loadCart();
            } else {
                showErrorToast(response.message || 'Failed to update quantity');
            }
        } catch (error) {
            console.error('Error updating quantity:', error);
            showErrorToast('Failed to update quantity');
        } finally {
            buttons.forEach(btn => btn.disabled = false);
        }
    }

    /**
     * Handle apply coupon
     */
    async handleApplyCoupon() {
        const couponInput = document.querySelector('input[name="coupon_code"]');
        if (!couponInput) return;

        const couponCode = couponInput.value.trim();
        
        if (!couponCode) {
            showErrorToast('Please enter a coupon code');
            return;
        }

        const applyBtn = document.querySelector('.btn-apply-coupon');
        const originalContent = applyBtn.innerHTML;
        applyBtn.disabled = true;
        applyBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

        try {
            const response = await ajaxPost(getApiUrl(FoodieConfig.endpoints.cart.coupon), {
                action: 'apply',
                coupon_code: couponCode
            });

            if (response.success) {
                showSuccessToast(response.message || 'Coupon applied successfully');
                await this.loadCart();
                
                // Update coupon section UI
                this.updateCouponUI(response.coupon);
            } else {
                showErrorToast(response.message || 'Invalid coupon code');
            }
        } catch (error) {
            console.error('Error applying coupon:', error);
            showErrorToast('Failed to apply coupon');
        } finally {
            applyBtn.disabled = false;
            applyBtn.innerHTML = originalContent;
        }
    }

    /**
     * Handle remove coupon
     */
    async handleRemoveCoupon() {
        try {
            const response = await ajaxPost(getApiUrl(FoodieConfig.endpoints.cart.coupon), {
                action: 'remove'
            });

            if (response.success) {
                showSuccessToast('Coupon removed');
                await this.loadCart();
                
                // Reset coupon section UI
                this.resetCouponUI();
            } else {
                showErrorToast(response.message || 'Failed to remove coupon');
            }
        } catch (error) {
            console.error('Error removing coupon:', error);
            showErrorToast('Failed to remove coupon');
        }
    }

    /**
     * Handle toggle favorite
     * @param {HTMLElement} button - Favorite button
     */
    async handleToggleFavorite(button) {
        if (!isLoggedIn()) {
            showErrorToast('Please login to add favorites');
            setTimeout(() => {
                window.location.href = FoodieConfig.siteUrl + '/login.php';
            }, 1500);
            return;
        }

        const foodId = button.dataset.foodId;
        if (!foodId) return;

        try {
            const response = await ajaxPost(getApiUrl(FoodieConfig.endpoints.favorites.toggle), {
                food_id: foodId
            });

            if (response.success) {
                const isFavorite = response.is_favorite;
                
                // Update button state
                if (isFavorite) {
                    button.classList.add('active');
                    button.querySelector('i').classList.remove('far');
                    button.querySelector('i').classList.add('fas');
                    showSuccessToast('Added to favorites');
                } else {
                    button.classList.remove('active');
                    button.querySelector('i').classList.remove('fas');
                    button.querySelector('i').classList.add('far');
                    showInfoToast('Removed from favorites');
                }

                // Animate heart
                button.classList.add('animate__animated', 'animate__heartBeat');
                setTimeout(() => {
                    button.classList.remove('animate__animated', 'animate__heartBeat');
                }, 1000);
            } else {
                showErrorToast(response.message || 'Failed to update favorites');
            }
        } catch (error) {
            console.error('Error toggling favorite:', error);
            showErrorToast('Failed to update favorites');
        }
    }

    /**
     * Update cart UI
     */
    updateCartUI() {
        // Update cart items if on cart page
        const cartItemsContainer = document.querySelector('.cart-items-wrapper');
        if (cartItemsContainer && this.cart.length === 0) {
            this.showEmptyCart();
        }

        // Update order summary
        this.updateOrderSummary();
        
        // Update free delivery progress
        this.updateFreeDeliveryProgress();
    }

    /**
     * Update order summary
     */
    updateOrderSummary() {
        const summaryElement = document.querySelector('.order-summary');
        if (!summaryElement) return;

        // This would typically be updated by the server response
        // For now, we'll trigger a page reload or AJAX update
        window.dispatchEvent(new CustomEvent('cartSummaryUpdated'));
    }

    /**
     * Update free delivery progress bar
     */
    updateFreeDeliveryProgress() {
        const progressBar = document.querySelector('.progress-bar-fill');
        const progressText = document.querySelector('.free-delivery-text');
        
        if (!progressBar) return;

        const subtotal = this.getCartSubtotal();
        const freeDeliveryMin = FoodieConfig.freeDeliveryMin || 2000;
        const progress = Math.min((subtotal / freeDeliveryMin) * 100, 100);
        
        progressBar.style.width = progress + '%';

        if (progressText) {
            if (subtotal >= freeDeliveryMin) {
                progressText.innerHTML = '<i class="fas fa-check-circle text-success"></i> You qualify for free delivery!';
            } else {
                const remaining = freeDeliveryMin - subtotal;
                progressText.innerHTML = `Add <strong>${formatPrice(remaining)}</strong> more for free delivery`;
            }
        }
    }

    /**
     * Get cart subtotal
     * @returns {number} Cart subtotal
     */
    getCartSubtotal() {
        return this.cart.reduce((total, item) => {
            return total + (item.unit_price * item.quantity);
        }, 0);
    }

    /**
     * Show empty cart state
     */
    showEmptyCart() {
        const cartContainer = document.querySelector('.cart-section .container');
        if (!cartContainer) return;

        cartContainer.innerHTML = `
            <div class="empty-cart">
                <div class="empty-cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h2 class="empty-cart-title">Your cart is empty</h2>
                <p class="empty-cart-text">Looks like you haven't added any items to your cart yet. Browse our menu to find something delicious!</p>
                <a href="${FoodieConfig.siteUrl}/menu.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-utensils"></i> Browse Menu
                </a>
            </div>
        `;
    }

    /**
     * Update coupon UI
     * @param {Object} coupon - Coupon data
     */
    updateCouponUI(coupon) {
        const couponSection = document.querySelector('.cart-coupon-section');
        if (!couponSection) return;

        couponSection.innerHTML = `
            <div class="coupon-applied">
                <i class="fas fa-check-circle"></i>
                <span class="coupon-code">${coupon.code}</span>
                <span class="coupon-discount">-${formatPrice(coupon.discount)}</span>
                <button class="coupon-remove" data-remove-coupon>
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;
    }

    /**
     * Reset coupon UI
     */
    resetCouponUI() {
        const couponSection = document.querySelector('.cart-coupon-section');
        if (!couponSection) return;

        couponSection.innerHTML = `
            <form class="coupon-form">
                <input type="text" name="coupon_code" placeholder="Enter coupon code" class="form-control">
                <button type="submit" class="btn btn-primary btn-apply-coupon">
                    <i class="fas fa-tag"></i> Apply
                </button>
            </form>
        `;
    }

    /**
     * Animate cart icon when item is added
     */
    animateCartIcon() {
        const cartBtn = document.querySelector('.cart-btn');
        if (!cartBtn) return;

        cartBtn.classList.add('animate__animated', 'animate__tada');
        setTimeout(() => {
            cartBtn.classList.remove('animate__animated', 'animate__tada');
        }, 1000);
    }

    /**
     * Clear entire cart
     */
    async clearCart() {
        const confirmed = await showConfirmation(
            'Clear Cart',
            'Are you sure you want to remove all items from your cart?',
            'Yes, clear cart'
        );

        if (!confirmed) return;

        try {
            const response = await ajaxPost(getApiUrl(FoodieConfig.endpoints.cart.clear));

            if (response.success) {
                showSuccessToast('Cart cleared');
                await this.loadCart();
            } else {
                showErrorToast(response.message || 'Failed to clear cart');
            }
        } catch (error) {
            console.error('Error clearing cart:', error);
            showErrorToast('Failed to clear cart');
        }
    }
}

// Initialize cart manager when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    window.cartManager = new CartManager();
});

// Export for module usage
if (typeof module !== 'undefined' && module.exports) {
    module.exports = CartManager;
}
