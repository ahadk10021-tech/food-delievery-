/**
 * ============================================================
 * UTILITY FUNCTIONS
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 * Helper functions for common operations
 * ============================================================
 */

/**
 * ============================================================
 * AJAX HELPERS
 * ============================================================
 */

/**
 * Make an AJAX request
 * @param {string} url - Request URL
 * @param {Object} options - Request options
 * @returns {Promise} Promise resolving to response data
 */
async function ajax(url, options = {}) {
    const defaults = {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-Token': getCsrfToken()
        },
        credentials: 'same-origin'
    };

    const config = { ...defaults, ...options };
    
    // Merge headers
    if (options.headers) {
        config.headers = { ...defaults.headers, ...options.headers };
    }

    try {
        const response = await fetch(url, config);
        
        // Check if response is OK
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        // Parse response based on content type
        const contentType = response.headers.get('content-type');
        let data;
        
        if (contentType && contentType.includes('application/json')) {
            data = await response.json();
        } else {
            data = await response.text();
        }

        return data;
    } catch (error) {
        console.error('AJAX Error:', error);
        throw error;
    }
}

/**
 * Make a GET request
 * @param {string} url - Request URL
 * @param {Object} params - Query parameters
 * @returns {Promise} Promise resolving to response data
 */
async function ajaxGet(url, params = {}) {
    const queryString = new URLSearchParams(params).toString();
    const fullUrl = queryString ? `${url}?${queryString}` : url;
    return ajax(fullUrl, { method: 'GET' });
}

/**
 * Make a POST request
 * @param {string} url - Request URL
 * @param {Object} data - Request body data
 * @returns {Promise} Promise resolving to response data
 */
async function ajaxPost(url, data = {}) {
    return ajax(url, {
        method: 'POST',
        body: JSON.stringify(data)
    });
}

/**
 * Make a POST request with FormData
 * @param {string} url - Request URL
 * @param {FormData} formData - Form data
 * @returns {Promise} Promise resolving to response data
 */
async function ajaxFormData(url, formData) {
    const headers = {
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-Token': getCsrfToken()
    };

    return ajax(url, {
        method: 'POST',
        headers: headers,
        body: formData
    });
}

/**
 * ============================================================
 * FORM HELPERS
 * ============================================================
 */

/**
 * Serialize form data to object
 * @param {HTMLFormElement} form - Form element
 * @returns {Object} Serialized form data
 */
function serializeForm(form) {
    const formData = new FormData(form);
    const data = {};
    
    formData.forEach((value, key) => {
        // Handle multiple values with same name (e.g., checkboxes)
        if (data[key]) {
            if (Array.isArray(data[key])) {
                data[key].push(value);
            } else {
                data[key] = [data[key], value];
            }
        } else {
            data[key] = value;
        }
    });
    
    return data;
}

/**
 * Validate form fields
 * @param {HTMLFormElement} form - Form element
 * @param {Object} rules - Validation rules
 * @returns {Object} Validation result { valid: boolean, errors: Object }
 */
function validateForm(form, rules) {
    const errors = {};
    let isValid = true;

    Object.keys(rules).forEach(fieldName => {
        const field = form.querySelector(`[name="${fieldName}"]`);
        if (!field) return;

        const value = field.value.trim();
        const fieldRules = rules[fieldName];

        // Required validation
        if (fieldRules.required && !value) {
            errors[fieldName] = fieldRules.requiredMessage || `${fieldName} is required`;
            isValid = false;
            showFieldError(field, errors[fieldName]);
            return;
        }

        // Skip other validations if field is empty and not required
        if (!value) return;

        // Min length validation
        if (fieldRules.minLength && value.length < fieldRules.minLength) {
            errors[fieldName] = fieldRules.minLengthMessage || `${fieldName} must be at least ${fieldRules.minLength} characters`;
            isValid = false;
            showFieldError(field, errors[fieldName]);
            return;
        }

        // Max length validation
        if (fieldRules.maxLength && value.length > fieldRules.maxLength) {
            errors[fieldName] = fieldRules.maxLengthMessage || `${fieldName} must be less than ${fieldRules.maxLength} characters`;
            isValid = false;
            showFieldError(field, errors[fieldName]);
            return;
        }

        // Pattern validation
        if (fieldRules.pattern && !fieldRules.pattern.test(value)) {
            errors[fieldName] = fieldRules.patternMessage || `${fieldName} is invalid`;
            isValid = false;
            showFieldError(field, errors[fieldName]);
            return;
        }

        // Email validation
        if (fieldRules.email && !FoodieConfig.validation.email.test(value)) {
            errors[fieldName] = fieldRules.emailMessage || 'Please enter a valid email address';
            isValid = false;
            showFieldError(field, errors[fieldName]);
            return;
        }

        // Phone validation
        if (fieldRules.phone && !FoodieConfig.validation.phone.test(value)) {
            errors[fieldName] = fieldRules.phoneMessage || 'Please enter a valid phone number';
            isValid = false;
            showFieldError(field, errors[fieldName]);
            return;
        }

        // Match validation (e.g., password confirmation)
        if (fieldRules.match) {
            const matchField = form.querySelector(`[name="${fieldRules.match}"]`);
            if (matchField && value !== matchField.value) {
                errors[fieldName] = fieldRules.matchMessage || `${fieldName} does not match`;
                isValid = false;
                showFieldError(field, errors[fieldName]);
                return;
            }
        }

        // Custom validation function
        if (fieldRules.custom && typeof fieldRules.custom === 'function') {
            const customError = fieldRules.custom(value, form);
            if (customError) {
                errors[fieldName] = customError;
                isValid = false;
                showFieldError(field, customError);
                return;
            }
        }

        // If all validations pass, clear error
        clearFieldError(field);
    });

    return { valid: isValid, errors };
}

/**
 * Show field error
 * @param {HTMLElement} field - Form field
 * @param {string} message - Error message
 */
function showFieldError(field, message) {
    field.classList.add('is-invalid');
    field.classList.remove('is-valid');
    
    let feedback = field.parentElement.querySelector('.invalid-feedback');
    if (!feedback) {
        feedback = document.createElement('div');
        feedback.className = 'invalid-feedback';
        field.parentElement.appendChild(feedback);
    }
    feedback.textContent = message;
}

/**
 * Clear field error
 * @param {HTMLElement} field - Form field
 */
function clearFieldError(field) {
    field.classList.remove('is-invalid');
    field.classList.add('is-valid');
    
    const feedback = field.parentElement.querySelector('.invalid-feedback');
    if (feedback) {
        feedback.remove();
    }
}

/**
 * Clear all form errors
 * @param {HTMLFormElement} form - Form element
 */
function clearFormErrors(form) {
    form.querySelectorAll('.is-invalid').forEach(field => {
        field.classList.remove('is-invalid');
        field.classList.remove('is-valid');
    });
    
    form.querySelectorAll('.invalid-feedback').forEach(feedback => {
        feedback.remove();
    });
}

/**
 * ============================================================
 * NOTIFICATION HELPERS
 * ============================================================
 */

/**
 * Show success toast notification
 * @param {string} message - Success message
 * @param {string} title - Toast title
 */
function showSuccessToast(message, title = 'Success') {
    const Toast = Swal.mixin({
        ...FoodieConfig.toastDefaults,
        icon: 'success',
        iconColor: '#4caf50'
    });
    
    Toast.fire({
        title: title,
        text: message
    });
}

/**
 * Show error toast notification
 * @param {string} message - Error message
 * @param {string} title - Toast title
 */
function showErrorToast(message, title = 'Error') {
    const Toast = Swal.mixin({
        ...FoodieConfig.toastDefaults,
        icon: 'error',
        iconColor: '#f44336'
    });
    
    Toast.fire({
        title: title,
        text: message
    });
}

/**
 * Show info toast notification
 * @param {string} message - Info message
 * @param {string} title - Toast title
 */
function showInfoToast(message, title = 'Info') {
    const Toast = Swal.mixin({
        ...FoodieConfig.toastDefaults,
        icon: 'info',
        iconColor: '#2196f3'
    });
    
    Toast.fire({
        title: title,
        text: message
    });
}

/**
 * Show warning toast notification
 * @param {string} message - Warning message
 * @param {string} title - Toast title
 */
function showWarningToast(message, title = 'Warning') {
    const Toast = Swal.mixin({
        ...FoodieConfig.toastDefaults,
        icon: 'warning',
        iconColor: '#ff9800'
    });
    
    Toast.fire({
        title: title,
        text: message
    });
}

/**
 * Show confirmation dialog
 * @param {string} title - Dialog title
 * @param {string} text - Dialog text
 * @param {string} confirmButtonText - Confirm button text
 * @returns {Promise<boolean>} Promise resolving to user's choice
 */
async function showConfirmation(title, text, confirmButtonText = 'Yes, confirm') {
    const result = await Swal.fire({
        ...FoodieConfig.swalDefaults,
        title: title,
        text: text,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: confirmButtonText,
        cancelButtonText: 'Cancel'
    });
    
    return result.isConfirmed;
}

/**
 * Show loading overlay
 * @param {string} message - Loading message
 */
function showLoading(message = 'Loading...') {
    Swal.fire({
        ...FoodieConfig.swalDefaults,
        title: message,
        allowOutsideClick: false,
        allowEscapeKey: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
}

/**
 * Hide loading overlay
 */
function hideLoading() {
    Swal.close();
}

/**
 * ============================================================
 * DOM HELPERS
 * ============================================================
 */

/**
 * Query selector shortcut
 * @param {string} selector - CSS selector
 * @param {HTMLElement} parent - Parent element
 * @returns {HTMLElement|null}
 */
function $(selector, parent = document) {
    return parent.querySelector(selector);
}

/**
 * Query selector all shortcut
 * @param {string} selector - CSS selector
 * @param {HTMLElement} parent - Parent element
 * @returns {NodeList}
 */
function $$(selector, parent = document) {
    return parent.querySelectorAll(selector);
}

/**
 * Create element with attributes
 * @param {string} tag - HTML tag name
 * @param {Object} attributes - Element attributes
 * @param {string|HTMLElement} content - Element content
 * @returns {HTMLElement}
 */
function createElement(tag, attributes = {}, content = '') {
    const element = document.createElement(tag);
    
    Object.keys(attributes).forEach(key => {
        if (key === 'className') {
            element.className = attributes[key];
        } else if (key === 'dataset') {
            Object.keys(attributes[key]).forEach(dataKey => {
                element.dataset[dataKey] = attributes[key][dataKey];
            });
        } else {
            element.setAttribute(key, attributes[key]);
        }
    });
    
    if (typeof content === 'string') {
        element.innerHTML = content;
    } else if (content instanceof HTMLElement) {
        element.appendChild(content);
    }
    
    return element;
}

/**
 * Add event listener with automatic cleanup
 * @param {HTMLElement} element - Target element
 * @param {string} event - Event name
 * @param {Function} handler - Event handler
 * @param {Object} options - Event listener options
 * @returns {Function} Cleanup function
 */
function addEvent(element, event, handler, options = {}) {
    element.addEventListener(event, handler, options);
    
    return () => {
        element.removeEventListener(event, handler, options);
    };
}

/**
 * Wait for element to exist in DOM
 * @param {string} selector - CSS selector
 * @param {number} timeout - Timeout in milliseconds
 * @returns {Promise<HTMLElement>}
 */
function waitForElement(selector, timeout = 5000) {
    return new Promise((resolve, reject) => {
        const element = document.querySelector(selector);
        if (element) {
            resolve(element);
            return;
        }

        const observer = new MutationObserver((mutations, obs) => {
            const element = document.querySelector(selector);
            if (element) {
                obs.disconnect();
                resolve(element);
            }
        });

        observer.observe(document.body, {
            childList: true,
            subtree: true
        });

        setTimeout(() => {
            observer.disconnect();
            reject(new Error(`Element ${selector} not found within ${timeout}ms`));
        }, timeout);
    });
}

/**
 * ============================================================
 * STORAGE HELPERS
 * ============================================================
 */

/**
 * Set item in localStorage with expiration
 * @param {string} key - Storage key
 * @param {any} value - Value to store
 * @param {number} expirationMinutes - Expiration time in minutes
 */
function setStorage(key, value, expirationMinutes = null) {
    const item = {
        value: value,
        timestamp: Date.now(),
        expiration: expirationMinutes ? Date.now() + (expirationMinutes * 60 * 1000) : null
    };
    
    localStorage.setItem(key, JSON.stringify(item));
}

/**
 * Get item from localStorage
 * @param {string} key - Storage key
 * @returns {any} Stored value or null
 */
function getStorage(key) {
    const item = localStorage.getItem(key);
    if (!item) return null;
    
    try {
        const parsed = JSON.parse(item);
        
        // Check if expired
        if (parsed.expiration && Date.now() > parsed.expiration) {
            localStorage.removeItem(key);
            return null;
        }
        
        return parsed.value;
    } catch (e) {
        return item;
    }
}

/**
 * Remove item from localStorage
 * @param {string} key - Storage key
 */
function removeStorage(key) {
    localStorage.removeItem(key);
}

/**
 * Clear all items from localStorage
 */
function clearStorage() {
    localStorage.clear();
}

/**
 * ============================================================
 * UTILITY FUNCTIONS
 * ============================================================
 */

/**
 * Debounce function
 * @param {Function} func - Function to debounce
 * @param {number} wait - Wait time in milliseconds
 * @returns {Function} Debounced function
 */
function debounce(func, wait = 300) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

/**
 * Throttle function
 * @param {Function} func - Function to throttle
 * @param {number} limit - Time limit in milliseconds
 * @returns {Function} Throttled function
 */
function throttle(func, limit = 300) {
    let inThrottle;
    return function(...args) {
        if (!inThrottle) {
            func.apply(this, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    };
}

/**
 * Format date
 * @param {string|Date} date - Date to format
 * @param {string} format - Format string
 * @returns {string} Formatted date
 */
function formatDate(date, format = 'MMM DD, YYYY') {
    const d = new Date(date);
    
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    const fullMonths = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
    
    const replacements = {
        'YYYY': d.getFullYear(),
        'YY': String(d.getFullYear()).slice(-2),
        'MMMM': fullMonths[d.getMonth()],
        'MMM': months[d.getMonth()],
        'MM': String(d.getMonth() + 1).padStart(2, '0'),
        'M': d.getMonth() + 1,
        'DD': String(d.getDate()).padStart(2, '0'),
        'D': d.getDate(),
        'HH': String(d.getHours()).padStart(2, '0'),
        'H': d.getHours(),
        'hh': String(d.getHours() % 12 || 12).padStart(2, '0'),
        'h': d.getHours() % 12 || 12,
        'mm': String(d.getMinutes()).padStart(2, '0'),
        'm': d.getMinutes(),
        'ss': String(d.getSeconds()).padStart(2, '0'),
        's': d.getSeconds(),
        'A': d.getHours() >= 12 ? 'PM' : 'AM',
        'a': d.getHours() >= 12 ? 'pm' : 'am'
    };
    
    return format.replace(/YYYY|YY|MMMM|MMM|MM|M|DD|D|HH|H|hh|h|mm|m|ss|s|A|a/g, match => replacements[match]);
}

/**
 * Get relative time (e.g., "2 hours ago")
 * @param {string|Date} date - Date to compare
 * @returns {string} Relative time string
 */
function getRelativeTime(date) {
    const now = new Date();
    const then = new Date(date);
    const diffMs = now - then;
    const diffSec = Math.floor(diffMs / 1000);
    const diffMin = Math.floor(diffSec / 60);
    const diffHour = Math.floor(diffMin / 60);
    const diffDay = Math.floor(diffHour / 24);
    const diffWeek = Math.floor(diffDay / 7);
    const diffMonth = Math.floor(diffDay / 30);
    const diffYear = Math.floor(diffDay / 365);

    if (diffSec < 60) return 'Just now';
    if (diffMin < 60) return `${diffMin} minute${diffMin > 1 ? 's' : ''} ago`;
    if (diffHour < 24) return `${diffHour} hour${diffHour > 1 ? 's' : ''} ago`;
    if (diffDay < 7) return `${diffDay} day${diffDay > 1 ? 's' : ''} ago`;
    if (diffWeek < 4) return `${diffWeek} week${diffWeek > 1 ? 's' : ''} ago`;
    if (diffMonth < 12) return `${diffMonth} month${diffMonth > 1 ? 's' : ''} ago`;
    return `${diffYear} year${diffYear > 1 ? 's' : ''} ago`;
}

/**
 * Generate random ID
 * @param {number} length - ID length
 * @returns {string} Random ID
 */
function generateId(length = 8) {
    return Math.random().toString(36).substring(2, 2 + length);
}

/**
 * Copy text to clipboard
 * @param {string} text - Text to copy
 * @returns {Promise<boolean>}
 */
async function copyToClipboard(text) {
    try {
        await navigator.clipboard.writeText(text);
        return true;
    } catch (err) {
        // Fallback for older browsers
        const textArea = document.createElement('textarea');
        textArea.value = text;
        textArea.style.position = 'fixed';
        textArea.style.left = '-999999px';
        document.body.appendChild(textArea);
        textArea.select();
        
        try {
            document.execCommand('copy');
            return true;
        } catch (err) {
            return false;
        } finally {
            document.body.removeChild(textArea);
        }
    }
}

/**
 * Scroll to element smoothly
 * @param {HTMLElement|string} target - Target element or selector
 * @param {number} offset - Scroll offset
 */
function scrollToElement(target, offset = 100) {
    const element = typeof target === 'string' ? document.querySelector(target) : target;
    if (!element) return;
    
    const elementPosition = element.getBoundingClientRect().top + window.pageYOffset;
    const offsetPosition = elementPosition - offset;
    
    window.scrollTo({
        top: offsetPosition,
        behavior: 'smooth'
    });
}

/**
 * Check if element is in viewport
 * @param {HTMLElement} element - Element to check
 * @param {number} offset - Viewport offset
 * @returns {boolean}
 */
function isInViewport(element, offset = 0) {
    const rect = element.getBoundingClientRect();
    return (
        rect.top >= 0 - offset &&
        rect.left >= 0 - offset &&
        rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) + offset &&
        rect.right <= (window.innerWidth || document.documentElement.clientWidth) + offset
    );
}

/**
 * Get URL parameters
 * @returns {Object} URL parameters
 */
function getUrlParams() {
    const params = new URLSearchParams(window.location.search);
    const result = {};
    
    for (const [key, value] of params) {
        result[key] = value;
    }
    
    return result;
}

/**
 * Update URL parameters without reload
 * @param {Object} params - Parameters to update
 */
function updateUrlParams(params) {
    const url = new URL(window.location);
    
    Object.keys(params).forEach(key => {
        if (params[key] === null || params[key] === undefined) {
            url.searchParams.delete(key);
        } else {
            url.searchParams.set(key, params[key]);
        }
    });
    
    window.history.pushState({}, '', url);
}

// Export utilities
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        ajax, ajaxGet, ajaxPost, ajaxFormData,
        serializeForm, validateForm, showFieldError, clearFieldError, clearFormErrors,
        showSuccessToast, showErrorToast, showInfoToast, showWarningToast, showConfirmation, showLoading, hideLoading,
        $, $$, createElement, addEvent, waitForElement,
        setStorage, getStorage, removeStorage, clearStorage,
        debounce, throttle, formatDate, getRelativeTime, generateId, copyToClipboard, scrollToElement, isInViewport,
        getUrlParams, updateUrlParams
    };
}
