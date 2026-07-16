<?php
/**
 * ============================================================
 * CHECKOUT PAGE
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 * Complete order checkout process
 * ============================================================
 */

require_once __DIR__ . '/config/config.php';

// Require login
requireLogin();

$page_title = 'Checkout';
$page_description = 'Complete your order.';

// Get cart data
$cart = getCart();
$cart_totals = getCartTotals();

// Redirect if cart is empty
if (empty($cart)) {
    setFlash('warning', 'Your cart is empty. Please add items before checkout.');
    redirect('menu.php');
}

// Get user data
$user = getCurrentUser();

// Get user addresses
try {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM addresses WHERE user_id = ? ORDER BY is_default DESC, created_at DESC");
    $stmt->execute([$user['id']]);
    $addresses = $stmt->fetchAll();
} catch (Exception $e) {
    error_log("Checkout error: " . $e->getMessage());
    $addresses = [];
}

include __DIR__ . '/includes/header.php';
?>

<!-- ============================================================
     CHECKOUT HERO
     ============================================================ -->
<section class="cart-hero">
    <div class="container">
        <h1 class="cart-hero-title" data-aos="fade-up">Checkout</h1>
        <p class="cart-hero-subtitle" data-aos="fade-up" data-aos-delay="100">
            Complete your order details
        </p>
    </div>
</section>

<!-- ============================================================
     CHECKOUT SECTION
     ============================================================ -->
<section class="cart-section section">
    <div class="container">
        <form id="checkoutForm" class="checkout-layout">
            <?php echo csrfField(); ?>
            
            <!-- Checkout Form -->
            <div class="checkout-form-section">
                <!-- Customer Information -->
                <div class="checkout-card" data-aos="fade-up">
                    <div class="checkout-card-header">
                        <div class="checkout-card-number">1</div>
                        <h3 class="checkout-card-title">Customer Information</h3>
                    </div>
                    <div class="checkout-card-body">
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="delivery_name" class="form-control" 
                                       value="<?php echo sanitize($user['first_name'] . ' ' . $user['last_name']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Email</label>
                                <input type="email" name="delivery_email" class="form-control" 
                                       value="<?php echo sanitize($user['email']); ?>" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" name="delivery_phone" class="form-control" 
                                   value="<?php echo sanitize($user['phone']); ?>" required>
                        </div>
                    </div>
                </div>
                
                <!-- Delivery Address -->
                <div class="checkout-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="checkout-card-header">
                        <div class="checkout-card-number">2</div>
                        <h3 class="checkout-card-title">Delivery Address</h3>
                    </div>
                    <div class="checkout-card-body">
                        <?php if (!empty($addresses)): ?>
                            <div class="addresses-grid">
                                <?php foreach ($addresses as $address): ?>
                                    <div class="address-card <?php echo $address['is_default'] ? 'default selected' : ''; ?>" 
                                         data-address-id="<?php echo $address['id']; ?>">
                                        <?php if ($address['is_default']): ?>
                                            <span class="address-default-badge">Default</span>
                                        <?php endif; ?>
                                        <div class="address-label">
                                            <i class="fas fa-home"></i>
                                            <span><?php echo sanitize($address['label']); ?></span>
                                        </div>
                                        <p class="address-text">
                                            <?php echo sanitize($address['address_line1']); ?><br>
                                            <?php if ($address['address_line2']): ?>
                                                <?php echo sanitize($address['address_line2']); ?><br>
                                            <?php endif; ?>
                                            <?php echo sanitize($address['city']); ?>, 
                                            <?php echo sanitize($address['state']); ?> 
                                            <?php echo sanitize($address['zip_code']); ?>
                                        </p>
                                    </div>
                                <?php endforeach; ?>
                                
                                <div class="add-address-card btn-new-address">
                                    <div class="add-address-icon">
                                        <i class="fas fa-plus"></i>
                                    </div>
                                    <p class="add-address-text">Add New Address</p>
                                </div>
                            </div>
                            <input type="hidden" name="address_id" value="<?php echo $addresses[0]['id']; ?>">
                        <?php else: ?>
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
                        <?php endif; ?>
                        
                        <div class="form-group mt-3">
                            <label class="form-label">Delivery Instructions (Optional)</label>
                            <textarea name="delivery_instructions" class="form-control" rows="3" 
                                      placeholder="Any special delivery instructions..."></textarea>
                        </div>
                    </div>
                </div>
                
                <!-- Payment Method -->
                <div class="checkout-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="checkout-card-header">
                        <div class="checkout-card-number">3</div>
                        <h3 class="checkout-card-title">Payment Method</h3>
                    </div>
                    <div class="checkout-card-body">
                        <div class="payment-methods">
                            <label class="payment-method selected" data-payment-method="cod">
                                <input type="radio" name="payment_method" value="cod" checked>
                                <div class="payment-method-radio"></div>
                                <div class="payment-method-icon">
                                    <i class="fas fa-money-bill-wave"></i>
                                </div>
                                <div class="payment-method-info">
                                    <div class="payment-method-name">Cash on Delivery</div>
                                    <p class="payment-method-description">Pay when you receive your order</p>
                                </div>
                            </label>
                            
                            <label class="payment-method" data-payment-method="card">
                                <input type="radio" name="payment_method" value="card">
                                <div class="payment-method-radio"></div>
                                <div class="payment-method-icon">
                                    <i class="fas fa-credit-card"></i>
                                </div>
                                <div class="payment-method-info">
                                    <div class="payment-method-name">Credit/Debit Card</div>
                                    <p class="payment-method-description">Secure payment with your card</p>
                                </div>
                            </label>
                        </div>
                        
                        <!-- Card Form (Hidden by default) -->
                        <div class="card-form">
                            <div class="card-preview">
                                <div class="card-chip"></div>
                                <div class="card-number-preview">•••• •••• •••• ••••</div>
                                <div class="card-details-preview">
                                    <div class="card-holder-preview">
                                        <small>Card Holder</small>
                                        <span>CARD HOLDER</span>
                                    </div>
                                    <div class="card-expiry-preview">
                                        <small>Expires</small>
                                        <span>MM/YY</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Card Number</label>
                                <input type="text" name="card_number" class="form-control" 
                                       placeholder="1234 5678 9012 3456" maxlength="19">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Card Holder Name</label>
                                <input type="text" name="card_holder" class="form-control" 
                                       placeholder="John Doe">
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Expiry Date</label>
                                    <input type="text" name="card_expiry" class="form-control" 
                                           placeholder="MM/YY" maxlength="5">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">CVV</label>
                                    <input type="text" name="card_cvv" class="form-control" 
                                           placeholder="123" maxlength="3">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Terms & Conditions -->
                <div class="terms-checkbox">
                    <input type="checkbox" name="terms" id="terms" required>
                    <label for="terms">
                        I agree to the <a href="<?php echo url('terms.php'); ?>" target="_blank">Terms & Conditions</a> 
                        and <a href="<?php echo url('privacy-policy.php'); ?>" target="_blank">Privacy Policy</a>
                    </label>
                </div>
            </div>
            
            <!-- Order Summary Sidebar -->
            <div class="order-summary" data-aos="fade-left">
                <div class="order-summary-header">
                    <h3 class="order-summary-title">
                        <i class="fas fa-receipt"></i> Order Summary
                    </h3>
                </div>
                
                <div class="order-summary-body">
                    <!-- Cart Items -->
                    <?php foreach ($cart as $item): ?>
                        <div class="summary-item">
                            <div class="summary-item-info">
                                <span class="summary-item-name"><?php echo sanitize($item['name']); ?></span>
                                <span class="summary-item-qty">x<?php echo $item['quantity']; ?></span>
                            </div>
                            <span class="summary-item-price">
                                <?php echo formatPrice($item['unit_price'] * $item['quantity']); ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                    
                    <div class="summary-divider"></div>
                    
                    <!-- Totals -->
                    <div class="summary-row">
                        <span class="label">Subtotal</span>
                        <span class="value"><?php echo formatPrice($cart_totals['subtotal']); ?></span>
                    </div>
                    <div class="summary-row">
                        <span class="label">Tax (<?php echo TAX_RATE; ?>%)</span>
                        <span class="value"><?php echo formatPrice($cart_totals['tax_amount']); ?></span>
                    </div>
                    <div class="summary-row">
                        <span class="label">Delivery Fee</span>
                        <span class="value">
                            <?php echo $cart_totals['delivery_fee'] == 0 ? 'FREE' : formatPrice($cart_totals['delivery_fee']); ?>
                        </span>
                    </div>
                    <?php if ($cart_totals['discount'] > 0): ?>
                        <div class="summary-row discount">
                            <span class="label">Discount</span>
                            <span class="value">-<?php echo formatPrice($cart_totals['discount']); ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <div class="summary-divider"></div>
                    
                    <div class="summary-total">
                        <span class="label">Total</span>
                        <span class="value"><?php echo formatPrice($cart_totals['grand_total']); ?></span>
                    </div>
                </div>
                
                <div class="order-summary-footer">
                    <button type="submit" class="btn-place-order">
                        <i class="fas fa-check-circle"></i>
                        <span>Place Order</span>
                    </button>
                    
                    <div class="security-badges">
                        <div class="security-badge">
                            <i class="fas fa-shield-alt"></i>
                            <span>Secure Payment</span>
                        </div>
                        <div class="security-badge">
                            <i class="fas fa-lock"></i>
                            <span>SSL Encrypted</span>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
