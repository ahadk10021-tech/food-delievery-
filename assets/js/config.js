/**
 * ============================================================
 * CONFIGURATION & CONSTANTS
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 * Global configuration settings and constants
 * ============================================================
 */

// Global Configuration Object
const FoodieConfig = window.FoodieConfig || {
    // Site URLs
    siteUrl: '',
    apiUrl: '',
    
    // Currency
    currencySymbol: '₨',
    currencyCode: 'PKR',
    
    // Pricing
    taxRate: 8,
    deliveryFee: 150,
    freeDeliveryMin: 2000,
    
    // Authentication
    isLoggedIn: false,
    csrfToken: '',
    
    // API Endpoints
    endpoints: {
        cart: {
            add: '/api/cart-add.php',
            remove: '/api/cart-remove.php',
            update: '/api/cart-update.php',
            clear: '/api/cart-clear.php',
            get: '/api/cart-get.php',
            coupon: '/api/cart-coupon.php'
        },
        auth: {
            login: '/api/auth-login.php',
            register: '/api/auth-register.php',
            logout: '/api/auth-logout.php',
            forgotPassword: '/api/auth-forgot-password.php',
            resetPassword: '/api/auth-reset-password.php'
        },
        orders: {
            create: '/api/order-create.php',
            get: '/api/order-get.php',
            list: '/api/order-list.php',
            track: '/api/order-track.php',
            cancel: '/api/order-cancel.php'
        },
        user: {
            profile: '/api/user-profile.php',
            updateProfile: '/api/user-update-profile.php',
            changePassword: '/api/user-change-password.php',
            addresses: '/api/user-addresses.php',
            addAddress: '/api/user-add-address.php',
            updateAddress: '/api/user-update-address.php',
            deleteAddress: '/api/user-delete-address.php'
        },
        favorites: {
            toggle: '/api/favorite-toggle.php',
            list: '/api/favorite-list.php',
            remove: '/api/favorite-remove.php'
        },
        reviews: {
            create: '/api/review-create.php',
            list: '/api/review-list.php'
        },
        notifications: '/api/notifications.php',
        newsletter: '/api/newsletter.php',
        contact: '/api/contact.php',
        search: '/api/search.php'
    },
    
    // Animation Settings
    animation: {
        duration: 300,
        easing: 'ease-in-out',
        scrollOffset: 100
    },
    
    // Pagination
    pagination: {
        itemsPerPage: 12,
        maxPages: 10
    },
    
    // Validation
    validation: {
        email: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
        phone: /^[\+]?[(]?[0-9]{3}[)]?[-\s\.]?[0-9]{3}[-\s\.]?[0-9]{4,6}$/,
        password: /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/,
        name: /^[a-zA-Z\s]{2,50}$/,
        postalCode: /^\d{5}(-\d{4})?$/
    },
    
    // SweetAlert2 Defaults
    swalDefaults: {
        background: '#1a1a2e',
        color: '#ffffff',
        confirmButtonColor: '#ff6b35',
        cancelButtonColor: '#6c757d',
        backdrop: 'rgba(0, 0, 0, 0.7)',
        customClass: {
            popup: 'glass-modal',
            confirmButton: 'btn btn-primary',
            cancelButton: 'btn btn-secondary'
        }
    },
    
    // Toast Notification Defaults
    toastDefaults: {
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        toast: true,
        background: '#1a1a2e',
        color: '#ffffff'
    }
};

// Make config globally accessible
window.FoodieConfig = FoodieConfig;

// Freeze config to prevent accidental modifications
Object.freeze(FoodieConfig.endpoints);
Object.freeze(FoodieConfig.animation);
Object.freeze(FoodieConfig.pagination);
Object.freeze(FoodieConfig.validation);
Object.freeze(FoodieConfig.swalDefaults);
Object.freeze(FoodieConfig.toastDefaults);

/**
 * Get full API URL
 * @param {string} endpoint - API endpoint path
 * @returns {string} Full URL
 */
function getApiUrl(endpoint) {
    const baseUrl = FoodieConfig.siteUrl || window.location.origin;
    return baseUrl + endpoint;
}

/**
 * Get CSRF token
 * @returns {string} CSRF token
 */
function getCsrfToken() {
    return FoodieConfig.csrfToken || 
           document.querySelector('meta[name="csrf-token"]')?.content || 
           document.querySelector('input[name="csrf_token"]')?.value || '';
}

/**
 * Format price with currency symbol
 * @param {number} amount - Price amount
 * @param {boolean} showDecimals - Whether to show decimals
 * @returns {string} Formatted price
 */
function formatPrice(amount, showDecimals = false) {
    const symbol = FoodieConfig.currencySymbol || '₨';
    const decimals = showDecimals ? 2 : 0;
    return symbol + parseFloat(amount).toFixed(decimals).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
}

/**
 * Check if user is logged in
 * @returns {boolean}
 */
function isLoggedIn() {
    return FoodieConfig.isLoggedIn === true;
}

/**
 * Get current theme (dark/light)
 * @returns {string} Theme name
 */
function getCurrentTheme() {
    return document.documentElement.getAttribute('data-theme') || 'dark';
}

/**
 * Check if dark mode is active
 * @returns {boolean}
 */
function isDarkMode() {
    return getCurrentTheme() === 'dark';
}

// Export for module usage
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { FoodieConfig, getApiUrl, getCsrfToken, formatPrice, isLoggedIn, getCurrentTheme, isDarkMode };
}
