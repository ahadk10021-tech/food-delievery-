/**
 * ============================================================
 * CHECKOUT FORM HANDLING
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 * Checkout form validation, payment processing, and order placement
 * ============================================================
 */

class CheckoutPage {
    constructor() {
        this.selectedPaymentMethod = 'cod';
        this.init();
    }

    init() {
        this.setupCheckoutForm();
        this.setupPaymentMethods();
        this.setupAddressSelection();
        this.setupOrderSummary();
        this.setupPlaceOrderButton();
    }

    /**
     * Setup checkout form validation
     */
    setupCheckoutForm() {
        const checkoutForm = document.getElementById('checkoutForm');
        if (!checkoutForm) return;

        // Real-time validation on blur
        const inputs = checkoutForm.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            input.addEventListener('blur', () => {
                this.validateField(input);
            });

            input.addEventListener('input', () => {
                if (input.classList.contains('is-invalid')) {
                    this.validateField(input);
                }
            });
        });
    }

    /**
     * Validate individual field
     * @param {HTMLElement} field - Form field
     */
    validateField(field) {
        const value = field.value.trim();
        const name = field.name;
        let isValid = true;
        let errorMessage = '';

        // Required validation
        if (field.hasAttribute('required') && !value) {
            isValid = false;
            errorMessage = `${field.previousElementSibling?.textContent || name} is required`;
        }

        // Email validation
        if (name === 'email' && value && !FoodieConfig.validation.email.test(value)) {
            isValid = false;
            errorMessage = 'Please enter a valid email address';
        }

        // Phone validation
        if (name === 'phone' && value && !FoodieConfig.validation.phone.test(value)) {
            isValid = false;
            errorMessage = 'Please enter a valid phone number';
        }

        // Min length validation
        if (field.minLength > 0 && value.length < field.minLength) {
            isValid = false;
            errorMessage = `Must be at least ${field.minLength} characters`;
        }

        if (isValid) {
            clearFieldError(field);
            if (value) field.classList.add('is-valid');
        } else {
            showFieldError(field, errorMessage);
        }

        return isValid;
    }

    /**
     * Setup payment method selection
     */
    setupPaymentMethods() {
        const paymentMethods = document.querySelectorAll('.payment-method');
        const cardForm = document.querySelector('.card-form');

        paymentMethods.forEach(method => {
            method.addEventListener('click', () => {
                // Remove selected from all
                paymentMethods.forEach(m => m.classList.remove('selected'));
                
                // Add selected to clicked
                method.classList.add('selected');
                
                // Update radio button
                const radio = method.querySelector('input[type="radio"]');
                if (radio) radio.checked = true;

                // Update selected payment method
                this.selectedPaymentMethod = method.dataset.paymentMethod;

                // Show/hide card form
                if (this.selectedPaymentMethod === 'card' && cardForm) {
                    cardForm.classList.add('show');
                    this.setupCardForm();
                } else if (cardForm) {
                    cardForm.classList.remove('show');
                }
            });
        });
    }

    /**
     * Setup credit card form
     */
    setupCardForm() {
        const cardNumber = document.querySelector('input[name="card_number"]');
        const cardExpiry = document.querySelector('input[name="card_expiry"]');
        const cardCvv = document.querySelector('input[name="card_cvv"]');

        // Format card number
        if (cardNumber) {
            cardNumber.addEventListener('input', (e) => {
                let value = e.target.value.replace(/\s/g, '');
                let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
                e.target.value = formattedValue;

                // Update preview
                this.updateCardPreview();
            });
        }

        // Format expiry date
        if (cardExpiry) {
            cardExpiry.addEventListener('input', (e) => {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length >= 2) {
                    value = value.slice(0, 2) + '/' + value.slice(2, 4);
                }
                e.target.value = value;

                this.updateCardPreview();
            });
        }

        // Update preview on input
        const cardHolder = document.querySelector('input[name="card_holder"]');
        if (cardHolder) {
            cardHolder.addEventListener('input', () => {
                this.updateCardPreview();
            });
        }
    }

    /**
     * Update card preview
     */
    updateCardPreview() {
        const cardNumber = document.querySelector('input[name="card_number"]')?.value || '';
        const cardHolder = document.querySelector('input[name="card_holder"]')?.value || '';
        const cardExpiry = document.querySelector('input[name="card_expiry"]')?.value || '';

        const numberPreview = document.querySelector('.card-number-preview');
        const holderPreview = document.querySelector('.card-holder-preview span');
        const expiryPreview = document.querySelector('.card-expiry-preview span');

        if (numberPreview) {
            numberPreview.textContent = cardNumber || '•••• •••• •••• ••••';
        }

        if (holderPreview) {
            holderPreview.textContent = cardHolder || 'CARD HOLDER';
        }

        if (expiryPreview) {
            expiryPreview.textContent = cardExpiry || 'MM/YY';
        }
    }

    /**
     * Setup address selection
     */
    setupAddressSelection() {
        const addressCards = document.querySelectorAll('.address-card');
        const newAddressBtn = document.querySelector('.btn-new-address');

        addressCards.forEach(card => {
            card.addEventListener('click', () => {
                // Remove selected from all
                addressCards.forEach(c => c.classList.remove('selected'));
                
                // Add selected to clicked
                card.classList.add('selected');

                // Update hidden input
                const addressId = card.dataset.addressId;
                const addressInput = document.querySelector('input[name="address_id"]');
                if (addressInput) addressInput.value = addressId;
            });
        });

        if (newAddressBtn) {
            newAddressBtn.addEventListener('click', () => {
                this.showNewAddressModal();
            });
        }
    }

    /**
     * Show new address modal
     */
    showNewAddressModal() {
        const modalHtml = `
            <div class="modal fade" id="newAddressModal" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content glass-modal">
                        <div class="modal-header border-0">
                            <h5 class="modal-title">Add New Address</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <form id="newAddressForm">
                                <div class="form-group">
                                    <label class="form-label">Address Label</label>
                                    <select name="label" class="form-control" required>
                                        <option value="Home">Home</option>
                                        <option value="Work">Work</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Address Line 1</label>
                                    <input type="text" name="address_line1" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Address Line 2 (Optional)</label>
                                    <input type="text" name="address_line2" class="form-control">
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label class="form-label">City</label>
                                        <input type="text" name="city" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">State</label>
                                        <input type="text" name="state" class="form-control" required>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label class="form-label">ZIP Code</label>
                                        <input type="text" name="zip_code" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Country</label>
                                        <input type="text" name="country" class="form-control" value="Pakistan" required>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-plus"></i> Add Address
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        `;

        // Remove existing modal
        const existingModal = document.getElementById('newAddressModal');
        if (existingModal) existingModal.remove();

        // Add modal to DOM
        document.body.insertAdjacentHTML('beforeend', modalHtml);

        // Show modal
        const modal = new bootstrap.Modal(document.getElementById('newAddressModal'));
        modal.show();

        // Setup form submission
        this.setupNewAddressForm();
    }

    /**
     * Setup new address form
     */
    setupNewAddressForm() {
        const form = document.getElementById('newAddressForm');
        if (!form) return;

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const formData = serializeForm(form);
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalContent = submitBtn.innerHTML;

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';

            try {
                const response = await ajaxPost(getApiUrl(FoodieConfig.endpoints.user.addAddress), formData);

                if (response.success) {
                    showSuccessToast('Address added successfully');
                    
                    // Close modal and reload page
                    const modal = bootstrap.Modal.getInstance(document.getElementById('newAddressModal'));
                    modal.hide();
                    
                    setTimeout(() => {
                        window.location.reload();
                    }, 500);
                } else {
                    showErrorToast(response.message || 'Failed to add address');
                }
            } catch (error) {
                console.error('Add address error:', error);
                showErrorToast('Failed to add address');
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalContent;
            }
        });
    }

    /**
     * Setup order summary updates
     */
    setupOrderSummary() {
        // Listen for cart updates
        window.addEventListener('cartUpdated', () => {
            this.updateOrderSummary();
        });
    }

    /**
     * Update order summary
     */
    async updateOrderSummary() {
        try {
            const response = await ajaxGet(getApiUrl(FoodieConfig.endpoints.cart.get));
            
            if (response.success) {
                // Update summary values
                const subtotalEl = document.querySelector('.summary-subtotal');
                const taxEl = document.querySelector('.summary-tax');
                const deliveryEl = document.querySelector('.summary-delivery');
                const discountEl = document.querySelector('.summary-discount');
                const totalEl = document.querySelector('.summary-total .value');

                if (subtotalEl) subtotalEl.textContent = formatPrice(response.subtotal);
                if (taxEl) taxEl.textContent = formatPrice(response.tax);
                if (deliveryEl) {
                    deliveryEl.textContent = response.delivery_fee === 0 ? 'FREE' : formatPrice(response.delivery_fee);
                }
                if (discountEl && response.discount > 0) {
                    discountEl.textContent = '-' + formatPrice(response.discount);
                }
                if (totalEl) totalEl.textContent = formatPrice(response.grand_total);
            }
        } catch (error) {
            console.error('Error updating order summary:', error);
        }
    }

    /**
     * Setup place order button
     */
    setupPlaceOrderButton() {
        const placeOrderBtn = document.querySelector('.btn-place-order');
        if (!placeOrderBtn) return;

        placeOrderBtn.addEventListener('click', async (e) => {
            e.preventDefault();

            // Validate form
            const isValid = this.validateCheckoutForm();
            if (!isValid) {
                showErrorToast('Please fill in all required fields correctly');
                return;
            }

            // Check terms acceptance
            const termsCheckbox = document.querySelector('input[name="terms"]');
            if (termsCheckbox && !termsCheckbox.checked) {
                showErrorToast('Please accept the terms and conditions');
                return;
            }

            // Confirm order
            const confirmed = await showConfirmation(
                'Confirm Order',
                'Are you sure you want to place this order?',
                'Yes, place order'
            );

            if (!confirmed) return;

            // Place order
            await this.placeOrder();
        });
    }

    /**
     * Validate checkout form
     * @returns {boolean}
     */
    validateCheckoutForm() {
        const form = document.getElementById('checkoutForm');
        if (!form) return false;

        const requiredFields = form.querySelectorAll('[required]');
        let isValid = true;

        requiredFields.forEach(field => {
            if (!this.validateField(field)) {
                isValid = false;
            }
        });

        return isValid;
    }

    /**
     * Place order
     */
    async placeOrder() {
        const form = document.getElementById('checkoutForm');
        if (!form) return;

        const formData = serializeForm(form);
        formData.payment_method = this.selectedPaymentMethod;

        const placeOrderBtn = document.querySelector('.btn-place-order');
        const originalContent = placeOrderBtn.innerHTML;

        placeOrderBtn.disabled = true;
        placeOrderBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';

        try {
            const response = await ajaxPost(getApiUrl(FoodieConfig.endpoints.orders.create), formData);

            if (response.success) {
                showSuccessToast('Order placed successfully!');
                
                // Redirect to order confirmation
                setTimeout(() => {
                    window.location.href = `${FoodieConfig.siteUrl}/order-confirmation.php?order=${response.order_number}`;
                }, 1000);
            } else {
                showErrorToast(response.message || 'Failed to place order');
                placeOrderBtn.disabled = false;
                placeOrderBtn.innerHTML = originalContent;
            }
        } catch (error) {
            console.error('Place order error:', error);
            showErrorToast('Failed to place order. Please try again.');
            placeOrderBtn.disabled = false;
            placeOrderBtn.innerHTML = originalContent;
        }
    }
}

// Initialize checkout page when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    if (document.querySelector('.checkout-page')) {
        window.checkoutPage = new CheckoutPage();
    }
});

// Export for module usage
if (typeof module !== 'undefined' && module.exports) {
    module.exports = CheckoutPage;
}
