<?php
/**
 * ============================================================
 * LOGIN PAGE
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 * User authentication login form
 * ============================================================
 */

require_once __DIR__ . '/config/config.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('dashboard/index.php');
}

$page_title = 'Login';
$page_description = 'Login to your Foodie3D account.';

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
                <h2 class="auth-title">Welcome Back!</h2>
                <p class="auth-subtitle">Login to your account to continue</p>
            </div>
            
            <!-- Body -->
            <div class="auth-card-body">
                <form id="loginForm" class="auth-form">
                    <?php echo csrfField(); ?>
                    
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
                    
                    <!-- Password -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-lock"></i> Password
                        </label>
                        <div class="input-wrapper">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" name="password" class="form-control" 
                                   placeholder="Enter your password" required>
                            <button type="button" class="password-toggle">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Options -->
                    <div class="auth-form-options">
                        <label class="custom-checkbox">
                            <input type="checkbox" name="remember">
                            <span class="checkbox-custom"></span>
                            <span class="checkbox-label">Remember me</span>
                        </label>
                        <a href="<?php echo url('forgot-password.php'); ?>" class="forgot-password-link">
                            Forgot Password?
                        </a>
                    </div>
                    
                    <!-- Submit Button -->
                    <button type="submit" class="btn-auth">
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Login</span>
                    </button>
                </form>
                
                <!-- Divider -->
                <div class="auth-divider">
                    <span>Or continue with</span>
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
                    Don't have an account? 
                    <a href="<?php echo url('register.php'); ?>">Sign up now</a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
