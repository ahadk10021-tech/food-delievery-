<?php
/**
 * ============================================================
 * SHOPPING CART PAGE
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 * Display and manage shopping cart items
 * ============================================================
 */

require_once __DIR__ . '/config/config.php';

$page_title = 'Shopping Cart';
$page_description = 'Review your cart and proceed to checkout.';

// Get cart items
$cart = getCart();
$cart_totals = getCartTotals();

include __DIR__ . '/includes/header.php';
?>

<!-- ============================================================
     CART HERO
     ============================================================ -->
<section class="cart-hero">
    <div class="container">
        <h1 class="cart-hero-title" data-aos="fade-up">Shopping Cart</h1>
        <p class="cart-hero-subtitle" data-aos="fade-up" data-aos-delay="100">
            Review your items before checkout
        </p>
    </div>
</section>

<!-- ============================================================
     CART SECTION
     ============================================================ -->
<section class="cart-section section">
    <div class="container">
        <?php if (empty($cart)): ?>
            <!-- Empty Cart -->
            <div class="empty-cart" data-aos="fade-up">
                <div class="empty-cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h2 class="empty-cart-title">Your cart is empty</h2>
                <p class="empty-cart-text">
                    Looks like you haven't added any items to your cart yet. 
                    Browse our menu to find something delicious!
                </p>
                <a href="<?php echo url('menu.php'); ?>" class="btn btn-primary btn-lg">
                    <i class="fas fa-utensils"></i> Browse Menu
                </a>
            </div>
        <?php else: ?>
            <!-- Cart Layout -->
            <div class="cart-layout">
                <!-- Cart Items -->
                <div class="cart-items-wrapper" data-aos="fade-right">
                    <div class="cart-items-header">
                        <div>Product</div>
                        <div>Price</div>
                        <div>Quantity</div>
                        <div>Total</div>
                        <div></div>
                    </div>
                    
                    <?php foreach ($cart as $cart_key => $item): ?>
                        <div class="cart-item" data-cart-key="<?php echo $cart_key; ?>">
                            <!-- Product Info -->
                            <div class="cart-item-info">
                                <div class="cart-item-image">
                                    <img src="<?php echo getFoodImage($item['image']); ?>" 
                                         alt="<?php echo sanitize($item['name']); ?>">
                                </div>
                                <div class="cart-item-details">
                                    <h4 class="cart-item-name">
                                        <a href="<?php echo url('food/' . $item['slug']); ?>">
                                            <?php echo sanitize($item['name']); ?>
                                        </a>
                                    </h4>
                                    <div class="cart-item-meta">
                                        <?php if (!empty($item['size'])): ?>
                                            <span><i class="fas fa-ruler"></i> <?php echo sanitize($item['size']); ?></span>
                                        <?php endif; ?>
                                        <?php if (!empty($item['addons'])): ?>
                                            <span><i class="fas fa-plus"></i> <?php echo count($item['addons']); ?> addons</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Price -->
                            <div class="cart-item-price">
                                <?php if ($item['base_price'] != $item['unit_price']): ?>
                                    <span class="original-price"><?php echo formatPrice($item['base_price']); ?></span>
                                <?php endif; ?>
                                <?php echo formatPrice($item['unit_price']); ?>
                            </div>
                            
                            <!-- Quantity -->
                            <div class="cart-item-quantity">
                                <div class="cart-quantity-selector">
                                    <button class="cart-quantity-btn" 
                                            data-cart-key="<?php echo $cart_key; ?>" 
                                            data-action="decrease">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input type="number" class="cart-quantity-input" 
                                           value="<?php echo $item['quantity']; ?>" 
                                           min="1" max="10" readonly>
                                    <button class="cart-quantity-btn" 
                                            data-cart-key="<?php echo $cart_key; ?>" 
                                            data-action="increase">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Total -->
                            <div class="cart-item-total">
                                <?php echo formatPrice($item['unit_price'] * $item['quantity']); ?>
                            </div>
                            
                            <!-- Remove -->
                            <button class="cart-item-remove" data-cart-key="<?php echo $cart_key; ?>">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    <?php endforeach; ?>
                    
                    <!-- Coupon Section -->
                    <div class="cart-coupon-section">
                        <?php if (isset($_SESSION['applied_coupon'])): 
                            $coupon = $_SESSION['applied_coupon'];
                        ?>
                            <div class="coupon-applied">
                                <i class="fas fa-check-circle"></i>
                                <span class="coupon-code"><?php echo sanitize($coupon['code']); ?></span>
                                <span class="coupon-discount">
                                    -<?php echo formatPrice($cart_totals['discount']); ?>
                                </span>
                                <button class="coupon-remove" data-remove-coupon>
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        <?php else: ?>
                            <form class="coupon-form">
                                <input type="text" name="coupon_code" placeholder="Enter coupon code" 
                                       class="form-control">
                                <button type="submit" class="btn btn-primary btn-apply-coupon">
                                    <i class="fas fa-tag"></i> Apply
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div class="order-summary" data-aos="fade-left">
                    <div class="order-summary-header">
                        <h3 class="order-summary-title">
                            <i class="fas fa-receipt"></i> Order Summary
                        </h3>
                    </div>
                    
                    <div class="order-summary-body">
                        <!-- Free Delivery Progress -->
                        <?php 
                        $free_delivery_min = FREE_DELIVERY_MIN;
                        $subtotal = $cart_totals['subtotal'];
                        $progress = min(($subtotal / $free_delivery_min) * 100, 100);
                        ?>
                        
                        <?php if ($subtotal < $free_delivery_min): ?>
                            <div class="free-delivery-progress">
                                <p class="free-delivery-text">
                                    Add <strong><?php echo formatPrice($free_delivery_min - $subtotal); ?></strong> 
                                    more for free delivery
                                </p>
                                <div class="progress-bar-wrapper">
                                    <div class="progress-bar-fill" style="width: <?php echo $progress; ?>%"></div>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="free-delivery-achieved">
                                <i class="fas fa-check-circle"></i>
                                <span>You qualify for free delivery!</span>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Summary Rows -->
                        <div class="summary-row">
                            <span class="label">
                                <i class="fas fa-shopping-bag"></i> Subtotal
                            </span>
                            <span class="value"><?php echo formatPrice($cart_totals['subtotal']); ?></span>
                        </div>
                        
                        <div class="summary-row">
                            <span class="label">
                                <i class="fas fa-percent"></i> Tax (<?php echo TAX_RATE; ?>%)
                            </span>
                            <span class="value"><?php echo formatPrice($cart_totals['tax_amount']); ?></span>
                        </div>
                        
                        <div class="summary-row <?php echo $cart_totals['delivery_fee'] == 0 ? 'delivery-free' : ''; ?>">
                            <span class="label">
                                <i class="fas fa-truck"></i> Delivery Fee
                            </span>
                            <span class="value">
                                <?php echo $cart_totals['delivery_fee'] == 0 ? 'FREE' : formatPrice($cart_totals['delivery_fee']); ?>
                            </span>
                        </div>
                        
                        <?php if ($cart_totals['discount'] > 0): ?>
                            <div class="summary-row discount">
                                <span class="label">
                                    <i class="fas fa-tag"></i> Discount
                                </span>
                                <span class="value">-<?php echo formatPrice($cart_totals['discount']); ?></span>
                            </div>
                        <?php endif; ?>
                        
                        <div class="summary-divider"></div>
                        
                        <!-- Savings Badge -->
                        <?php 
                        $savings = 0;
                        foreach ($cart as $item) {
                            if (isset($item['original_price']) && $item['original_price'] > $item['base_price']) {
                                $savings += ($item['original_price'] - $item['base_price']) * $item['quantity'];
                            }
                        }
                        if ($savings > 0): 
                        ?>
                            <div class="savings-badge">
                                <i class="fas fa-piggy-bank"></i>
                                <span>You're saving <strong><?php echo formatPrice($savings); ?></strong> on this order!</span>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Grand Total -->
                        <div class="summary-total">
                            <span class="label">Total</span>
                            <span class="value"><?php echo formatPrice($cart_totals['grand_total']); ?></span>
                        </div>
                    </div>
                    
                    <div class="order-summary-footer">
                        <a href="<?php echo url('checkout.php'); ?>" class="btn-checkout">
                            <i class="fas fa-lock"></i>
                            <span>Proceed to Checkout</span>
                        </a>
                        <a href="<?php echo url('menu.php'); ?>" class="btn-continue-shopping">
                            <i class="fas fa-arrow-left"></i> Continue Shopping
                        </a>
                        
                        <!-- Security Badges -->
                        <div class="security-badges">
                            <div class="security-badge">
                                <i class="fas fa-shield-alt"></i>
                                <span>Secure Checkout</span>
                            </div>
                            <div class="security-badge">
                                <i class="fas fa-lock"></i>
                                <span>SSL Encrypted</span>
                            </div>
                            <div class="security-badge">
                                <i class="fas fa-undo"></i>
                                <span>Easy Returns</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
