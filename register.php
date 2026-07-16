<?php
/**
 * ============================================================
 * REGISTRATION PAGE
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 * New user registration form
 * ============================================================
 */

require_once __DIR__ . '/config/config.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('dashboard/index.php');
}

$page_title = 'Register';
$page_description = 'Create a new Foodie3D account.';

include __DIR__ . '/includes/header.php';
?>

<div class="auth-page">
    <!-- Floating Decorations -->
    <div class="auth-decoration auth-decoration-1">
        <i class="fas fa-burger"></i>
    </div>
    <div class="auth-decoration auth-decoration-2">
        <i class="fas fa-pizza-slice"></i>
    </div>
    <div class="auth-decoration auth-decoration-3">
        <i class="fas fa-mug-hot"></i>
    </div>
    <div class="auth-decoration auth-decoration-4">
        <i class="fas fa-ice-cream"></i>
    </div>
    
    <div class="auth-container">
        <div class="auth-card" data-aos="fade-up">
            <!-- Header -->
            <div class="auth-card-header">
                <a href="<?php echo url('index.php'); ?>" class="auth-logo">
                    <div class="logo-icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <span class="logo-text">Foodie<span class="logo-accent">3D</span></span>
                </a>
                <h2 class="auth-title">Create Account</h2>
                <p class="auth-subtitle">Join Foodie3D and start ordering delicious food</p>
            </div>
            
            <!-- Body -->
            <div class="auth-card-body">
                <form id="registerForm" class="auth-form register-form">
                    <?php echo csrfField(); ?>
                    
                    <!-- Name Fields -->
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-user"></i> First Name
                            </label>
                            <div class="input-wrapper">
                                <i class="fas fa-user input-icon"></i>
                                <input type="text" name="first_name" class="form-control" 
                                       placeholder="First name" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-user"></i> Last Name
                            </label>
                            <div class="input-wrapper">
                                <i class="fas fa-user input-icon"></i>
                                <input type="text" name="last_name" class="form-control" 
                                       placeholder="Last name" required>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Email -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-envelope"></i> Email Address
                        </label>
                        <div class="input-wrapper">
                            <i class="fas fa-envelope input-icon"></i>
                            <input type="email" name="email" class="form-control" 
                                   placeholder="Enter your email" required>
                        </div>
                    </div>
                    
                    <!-- Phone -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-phone"></i> Phone Number
                        </label>
                        <div class="input-wrapper">
                            <i class="fas fa-phone input-icon"></i>
                            <input type="tel" name="phone" class="form-control" 
                                   placeholder="+92 300 1234567" required>
                        </div>
                    </div>
                    
                    <!-- Password -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-lock"></i> Password
                        </label>
                        <div class="input-wrapper">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" name="password" class="form-control" 
                                   placeholder="Create a password" required>
                            <button type="button" class="password-toggle">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        
                        <!-- Password Strength Meter -->
                        <div class="password-strength">
                            <div class="strength-meter">
                                <div class="strength-meter-fill"></div>
                            </div>
                            <span class="strength-text">Password strength</span>
                        </div>
                        
                        <!-- Password Requirements -->
                        <div class="password-requirements">
                            <p class="password-requirements-title">Password must contain:</p>
                            <ul class="requirement-list">
                                <li class="requirement-item" data-requirement="length">
                                    <i class="fas fa-circle"></i>
                                    <span>At least 8 characters</span>
                                </li>
                                <li class="requirement-item" data-requirement="lowercase">
                                    <i class="fas fa-circle"></i>
                                    <span>One lowercase letter</span>
                                </li>
                                <li class="requirement-item" data-requirement="uppercase">
                                    <i class="fas fa-circle"></i>
                                    <span>One uppercase letter</span>
                                </li>
                                <li class="requirement-item" data-requirement="number">
                                    <i class="fas fa-circle"></i>
                                    <span>One number</span>
                                </li>
                                <li class="requirement-item" data-requirement="special">
                                    <i class="fas fa-circle"></i>
                                    <span>One special character</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- Confirm Password -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-lock"></i> Confirm Password
                        </label>
                        <div class="input-wrapper">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" name="password_confirmation" class="form-control" 
                                   placeholder="Confirm your password" required>
                            <button type="button" class="password-toggle">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Terms -->
                    <div class="form-group">
                        <label class="custom-checkbox">
                            <input type="checkbox" name="terms" required>
                            <span class="checkbox-custom"></span>
                            <span class="checkbox-label terms-text">
                                I agree to the <a href="<?php echo url('terms.php'); ?>">Terms of Service</a> 
                                and <a href="<?php echo url('privacy-policy.php'); ?>">Privacy Policy</a>
                            </span>
                        </label>
                    </div>
                    
                    <!-- Submit Button -->
                    <button type="submit" class="btn-auth">
                        <i class="fas fa-user-plus"></i>
                        <span>Create Account</span>
                    </button>
                </form>
                
                <!-- Divider -->
                <div class="auth-divider">
                    <span>Or sign up with</span>
                </div>
                
                <!-- Social Login -->
                <div class="social-login-buttons">
                    <button class="btn-social google" data-provider="Google">
                        <i class="fab fa-google"></i>
                        <span>Google</span>
                    </button>
                    <button class="btn-social facebook" data-provider="Facebook">
                        <i class="fab fa-facebook-f"></i>
                        <span>Facebook</span>
                    </button>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="auth-card-footer">
                <p class="auth-footer-text">
                    Already have an account? 
                    <a href="<?php echo url('login.php'); ?>">Login here</a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
