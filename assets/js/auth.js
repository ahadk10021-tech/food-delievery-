/**
 * ============================================================
 * AUTHENTICATION FORMS
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 * Login, Register, and Password Reset form handling
 * ============================================================
 */

class AuthForms {
    constructor() {
        this.init();
    }

    init() {
        this.setupLoginForm();
        this.setupRegisterForm();
        this.setupForgotPasswordForm();
        this.setupResetPasswordForm();
        this.setupPasswordToggle();
        this.setupPasswordStrengthMeter();
        this.setupSocialLogin();
    }

    /**
     * Setup login form
     */
    setupLoginForm() {
        const loginForm = document.getElementById('loginForm');
        if (!loginForm) return;

        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            // Clear previous errors
            clearFormErrors(loginForm);

            // Validate form
            const validationRules = {
                email: {
                    required: true,
                    email: true,
                    requiredMessage: 'Email is required',
                    emailMessage: 'Please enter a valid email address'
                },
                password: {
                    required: true,
                    minLength: 6,
                    requiredMessage: 'Password is required',
                    minLengthMessage: 'Password must be at least 6 characters'
                }
            };

            const validation = validateForm(loginForm, validationRules);
            if (!validation.valid) return;

            // Get form data
            const formData = serializeForm(loginForm);
            const submitBtn = loginForm.querySelector('button[type="submit"]');

            // Show loading state
            const originalContent = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Logging in...';

            try {
                const response = await ajaxPost(getApiUrl(FoodieConfig.endpoints.auth.login), formData);

                if (response.success) {
                    showSuccessToast('Login successful! Redirecting...');
                    
                    // Redirect after short delay
                    setTimeout(() => {
                        const redirectUrl = response.redirect || FoodieConfig.siteUrl + '/dashboard/index.php';
                        window.location.href = redirectUrl;
                    }, 1000);
                } else {
                    showErrorToast(response.message || 'Login failed');
                    
                    // Show field-specific errors if available
                    if (response.errors) {
                        Object.keys(response.errors).forEach(field => {
                            const input = loginForm.querySelector(`[name="${field}"]`);
                            if (input) {
                                showFieldError(input, response.errors[field]);
                            }
                        });
                    }
                }
            } catch (error) {
                console.error('Login error:', error);
                showErrorToast('Login failed. Please try again.');
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalContent;
            }
        });

        // Real-time validation
        const emailInput = loginForm.querySelector('input[name="email"]');
        const passwordInput = loginForm.querySelector('input[name="password"]');

        if (emailInput) {
            emailInput.addEventListener('blur', () => {
                if (emailInput.value && !FoodieConfig.validation.email.test(emailInput.value)) {
                    showFieldError(emailInput, 'Please enter a valid email address');
                } else {
                    clearFieldError(emailInput);
                }
            });
        }

        if (passwordInput) {
            passwordInput.addEventListener('blur', () => {
                if (passwordInput.value && passwordInput.value.length < 6) {
                    showFieldError(passwordInput, 'Password must be at least 6 characters');
                } else {
                    clearFieldError(passwordInput);
                }
            });
        }
    }

    /**
     * Setup register form
     */
    setupRegisterForm() {
        const registerForm = document.getElementById('registerForm');
        if (!registerForm) return;

        registerForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            // Clear previous errors
            clearFormErrors(registerForm);

            // Validate form
            const validationRules = {
                first_name: {
                    required: true,
                    minLength: 2,
                    maxLength: 50,
                    requiredMessage: 'First name is required',
                    minLengthMessage: 'First name must be at least 2 characters'
                },
                last_name: {
                    required: true,
                    minLength: 2,
                    maxLength: 50,
                    requiredMessage: 'Last name is required',
                    minLengthMessage: 'Last name must be at least 2 characters'
                },
                email: {
                    required: true,
                    email: true,
                    requiredMessage: 'Email is required',
                    emailMessage: 'Please enter a valid email address'
                },
                phone: {
                    required: true,
                    phone: true,
                    requiredMessage: 'Phone number is required',
                    phoneMessage: 'Please enter a valid phone number'
                },
                password: {
                    required: true,
                    minLength: 8,
                    requiredMessage: 'Password is required',
                    minLengthMessage: 'Password must be at least 8 characters',
                    custom: (value) => {
                        if (!/(?=.*[a-z])/.test(value)) return 'Password must contain at least one lowercase letter';
                        if (!/(?=.*[A-Z])/.test(value)) return 'Password must contain at least one uppercase letter';
                        if (!/(?=.*\d)/.test(value)) return 'Password must contain at least one number';
                        return null;
                    }
                },
                password_confirmation: {
                    required: true,
                    match: 'password',
                    requiredMessage: 'Please confirm your password',
                    matchMessage: 'Passwords do not match'
                },
                terms: {
                    required: true,
                    requiredMessage: 'You must accept the terms and conditions',
                    custom: (value, form) => {
                        const checkbox = form.querySelector('input[name="terms"]');
                        return checkbox && !checkbox.checked ? 'You must accept the terms and conditions' : null;
                    }
                }
            };

            const validation = validateForm(registerForm, validationRules);
            if (!validation.valid) return;

            // Get form data
            const formData = serializeForm(registerForm);
            delete formData.terms; // Don't send checkbox value
            delete formData.password_confirmation; // Don't send confirmation

            const submitBtn = registerForm.querySelector('button[type="submit"]');

            // Show loading state
            const originalContent = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating account...';

            try {
                const response = await ajaxPost(getApiUrl(FoodieConfig.endpoints.auth.register), formData);

                if (response.success) {
                    showSuccessToast('Account created successfully! Please check your email to verify your account.');
                    
                    // Redirect to login after delay
                    setTimeout(() => {
                        window.location.href = FoodieConfig.siteUrl + '/login.php';
                    }, 2000);
                } else {
                    showErrorToast(response.message || 'Registration failed');
                    
                    // Show field-specific errors
                    if (response.errors) {
                        Object.keys(response.errors).forEach(field => {
                            const input = registerForm.querySelector(`[name="${field}"]`);
                            if (input) {
                                showFieldError(input, response.errors[field]);
                            }
                        });
                    }
                }
            } catch (error) {
                console.error('Registration error:', error);
                showErrorToast('Registration failed. Please try again.');
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalContent;
            }
        });

        // Real-time validation for email availability
        const emailInput = registerForm.querySelector('input[name="email"]');
        if (emailInput) {
            const checkEmailAvailability = debounce(async (email) => {
                if (!FoodieConfig.validation.email.test(email)) return;

                try {
                    const response = await ajaxPost(getApiUrl(FoodieConfig.endpoints.auth.checkEmail), { email });
                    
                    if (!response.available) {
                        showFieldError(emailInput, 'This email is already registered');
                    } else {
                        clearFieldError(emailInput);
                        emailInput.classList.add('is-valid');
                    }
                } catch (error) {
                    console.error('Email check error:', error);
                }
            }, 500);

            emailInput.addEventListener('blur', () => {
                if (emailInput.value) {
                    checkEmailAvailability(emailInput.value);
                }
            });
        }
    }

    /**
     * Setup forgot password form
     */
    setupForgotPasswordForm() {
        const forgotForm = document.getElementById('forgotPasswordForm');
        if (!forgotForm) return;

        forgotForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            clearFormErrors(forgotForm);

            const validationRules = {
                email: {
                    required: true,
                    email: true,
                    requiredMessage: 'Email is required',
                    emailMessage: 'Please enter a valid email address'
                }
            };

            const validation = validateForm(forgotForm, validationRules);
            if (!validation.valid) return;

            const formData = serializeForm(forgotForm);
            const submitBtn = forgotForm.querySelector('button[type="submit"]');

            const originalContent = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';

            try {
                const response = await ajaxPost(getApiUrl(FoodieConfig.endpoints.auth.forgotPassword), formData);

                if (response.success) {
                    // Show success message
                    forgotForm.innerHTML = `
                        <div class="text-center">
                            <div class="reset-success-icon">
                                <i class="fas fa-check"></i>
                            </div>
                            <h3 class="auth-title">Check Your Email</h3>
                            <p class="auth-subtitle">
                                We've sent a password reset link to <strong>${formData.email}</strong>. 
                                Please check your inbox and follow the instructions.
                            </p>
                            <a href="${FoodieConfig.siteUrl}/login.php" class="back-to-login">
                                <i class="fas fa-arrow-left"></i> Back to Login
                            </a>
                        </div>
                    `;
                } else {
                    showErrorToast(response.message || 'Failed to send reset link');
                }
            } catch (error) {
                console.error('Forgot password error:', error);
                showErrorToast('Failed to send reset link. Please try again.');
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalContent;
                }
            }
        });
    }

    /**
     * Setup reset password form
     */
    setupResetPasswordForm() {
        const resetForm = document.getElementById('resetPasswordForm');
        if (!resetForm) return;

        resetForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            clearFormErrors(resetForm);

            const validationRules = {
                password: {
                    required: true,
                    minLength: 8,
                    requiredMessage: 'Password is required',
                    minLengthMessage: 'Password must be at least 8 characters'
                },
                password_confirmation: {
                    required: true,
                    match: 'password',
                    requiredMessage: 'Please confirm your password',
                    matchMessage: 'Passwords do not match'
                }
            };

            const validation = validateForm(resetForm, validationRules);
            if (!validation.valid) return;

            const formData = serializeForm(resetForm);
            delete formData.password_confirmation;

            // Get token from URL
            const urlParams = getUrlParams();
            formData.token = urlParams.token;

            const submitBtn = resetForm.querySelector('button[type="submit"]');
            const originalContent = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Resetting...';

            try {
                const response = await ajaxPost(getApiUrl(FoodieConfig.endpoints.auth.resetPassword), formData);

                if (response.success) {
                    showSuccessToast('Password reset successful! You can now login with your new password.');
                    
                    setTimeout(() => {
                        window.location.href = FoodieConfig.siteUrl + '/login.php';
                    }, 2000);
                } else {
                    showErrorToast(response.message || 'Password reset failed');
                }
            } catch (error) {
                console.error('Reset password error:', error);
                showErrorToast('Password reset failed. Please try again.');
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalContent;
            }
        });
    }

    /**
     * Setup password visibility toggle
     */
    setupPasswordToggle() {
        const toggleButtons = document.querySelectorAll('.password-toggle');
        
        toggleButtons.forEach(button => {
            button.addEventListener('click', () => {
                const input = button.parentElement.querySelector('input');
                if (!input) return;

                const icon = button.querySelector('i');
                
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            });
        });
    }

    /**
     * Setup password strength meter
     */
    setupPasswordStrengthMeter() {
        const passwordInput = document.querySelector('input[name="password"]');
        const strengthMeter = document.querySelector('.strength-meter-fill');
        const strengthText = document.querySelector('.strength-text');
        const requirements = document.querySelectorAll('.requirement-item');

        if (!passwordInput || !strengthMeter) return;

        passwordInput.addEventListener('input', () => {
            const password = passwordInput.value;
            const strength = this.calculatePasswordStrength(password);

            // Update meter
            strengthMeter.className = 'strength-meter-fill ' + strength.level;
            
            // Update text
            if (strengthText) {
                strengthText.textContent = strength.label;
                strengthText.className = 'strength-text ' + strength.level;
            }

            // Update requirements
            requirements.forEach(req => {
                const requirement = req.dataset.requirement;
                let met = false;

                switch (requirement) {
                    case 'length':
                        met = password.length >= 8;
                        break;
                    case 'lowercase':
                        met = /[a-z]/.test(password);
                        break;
                    case 'uppercase':
                        met = /[A-Z]/.test(password);
                        break;
                    case 'number':
                        met = /\d/.test(password);
                        break;
                    case 'special':
                        met = /[!@#$%^&*(),.?":{}|<>]/.test(password);
                        break;
                }

                req.classList.toggle('met', met);
            });
        });
    }

    /**
     * Calculate password strength
     * @param {string} password - Password to check
     * @returns {Object} Strength information
     */
    calculatePasswordStrength(password) {
        let score = 0;

        if (password.length >= 8) score++;
        if (password.length >= 12) score++;
        if (/[a-z]/.test(password)) score++;
        if (/[A-Z]/.test(password)) score++;
        if (/\d/.test(password)) score++;
        if (/[!@#$%^&*(),.?":{}|<>]/.test(password)) score++;

        if (score <= 2) return { level: 'weak', label: 'Weak' };
        if (score <= 3) return { level: 'fair', label: 'Fair' };
        if (score <= 4) return { level: 'good', label: 'Good' };
        return { level: 'strong', label: 'Strong' };
    }

    /**
     * Setup social login buttons
     */
    setupSocialLogin() {
        const socialButtons = document.querySelectorAll('.btn-social');
        
        socialButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                
                const provider = button.dataset.provider;
                showInfoToast(`${provider} login coming soon!`);
                
                // In a real implementation, this would redirect to OAuth provider
                // window.location.href = `${FoodieConfig.siteUrl}/auth/${provider}`;
            });
        });
    }
}

// Initialize auth forms when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    if (document.querySelector('.auth-page')) {
        window.authForms = new AuthForms();
    }
});

// Export for module usage
if (typeof module !== 'undefined' && module.exports) {
    module.exports = AuthForms;
}
