/**
 * ============================================================
 * HEADER FUNCTIONALITY
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 * Header scroll effects, mobile menu, theme toggle, and more
 * ============================================================
 */

class HeaderManager {
    constructor() {
        this.header = document.querySelector('.site-header');
        this.lastScroll = 0;
        this.scrollThreshold = 100;
        this.isMenuOpen = false;
        
        this.init();
    }

    init() {
        this.setupScrollEffects();
        this.setupMobileMenu();
        this.setupThemeToggle();
        this.setupSearchModal();
        this.setupDropdowns();
        this.setupNotifications();
        this.updateCartCount();
    }

    /**
     * Setup scroll effects for header
     */
    setupScrollEffects() {
        let ticking = false;

        const updateHeader = () => {
            const currentScroll = window.pageYOffset;
            
            // Add scrolled class
            if (currentScroll > this.scrollThreshold) {
                this.header.classList.add('scrolled');
            } else {
                this.header.classList.remove('scrolled');
            }

            // Hide/show header on scroll (optional)
            if (currentScroll > this.lastScroll && currentScroll > 300) {
                // Scrolling down
                this.header.classList.add('header-hidden');
            } else {
                // Scrolling up
                this.header.classList.remove('header-hidden');
            }

            this.lastScroll = currentScroll;
            ticking = false;
        };

        window.addEventListener('scroll', () => {
            if (!ticking) {
                window.requestAnimationFrame(updateHeader);
                ticking = true;
            }
        });

        // Initial check
        updateHeader();
    }

    /**
     * Setup mobile menu toggle
     */
    setupMobileMenu() {
        const toggler = document.querySelector('.navbar-toggler');
        const collapse = document.querySelector('.navbar-collapse');
        
        if (!toggler || !collapse) return;

        toggler.addEventListener('click', () => {
            this.isMenuOpen = !this.isMenuOpen;
            toggler.setAttribute('aria-expanded', this.isMenuOpen);
            
            if (this.isMenuOpen) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = '';
            }
        });

        // Close menu when clicking outside
        document.addEventListener('click', (e) => {
            if (this.isMenuOpen && 
                !collapse.contains(e.target) && 
                !toggler.contains(e.target)) {
                const bsCollapse = bootstrap.Collapse.getInstance(collapse);
                if (bsCollapse) {
                    bsCollapse.hide();
                }
                this.isMenuOpen = false;
                document.body.style.overflow = '';
            }
        });

        // Close menu on link click
        collapse.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 992) {
                    const bsCollapse = bootstrap.Collapse.getInstance(collapse);
                    if (bsCollapse) {
                        bsCollapse.hide();
                    }
                    this.isMenuOpen = false;
                    document.body.style.overflow = '';
                }
            });
        });
    }

    /**
     * Setup theme toggle (dark/light mode)
     */
    setupThemeToggle() {
        const themeToggle = document.querySelector('.theme-toggle');
        if (!themeToggle) return;

        // Get saved theme or default to dark
        const savedTheme = getStorage('theme') || 'dark';
        this.setTheme(savedTheme);

        themeToggle.addEventListener('click', () => {
            const currentTheme = getCurrentTheme();
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            this.setTheme(newTheme);
            setStorage('theme', newTheme);
            
            // Dispatch custom event for other components
            window.dispatchEvent(new CustomEvent('themeChanged', { detail: { theme: newTheme } }));
        });
    }

    /**
     * Set theme
     * @param {string} theme - Theme name (dark/light)
     */
    setTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        
        // Update meta theme-color
        let metaThemeColor = document.querySelector('meta[name="theme-color"]');
        if (!metaThemeColor) {
            metaThemeColor = document.createElement('meta');
            metaThemeColor.name = 'theme-color';
            document.head.appendChild(metaThemeColor);
        }
        metaThemeColor.content = theme === 'dark' ? '#0a0a0a' : '#ffffff';
    }

    /**
     * Setup search modal
     */
    setupSearchModal() {
        const searchModal = document.getElementById('searchModal');
        if (!searchModal) return;

        const searchInput = searchModal.querySelector('.search-input');
        const searchResults = searchModal.querySelector('#searchResults');
        
        if (!searchInput) return;

        // Auto-focus search input when modal opens
        searchModal.addEventListener('shown.bs.modal', () => {
            searchInput.focus();
        });

        // Live search with debounce
        const performSearch = debounce(async (query) => {
            if (query.length < 2) {
                searchResults.style.display = 'none';
                return;
            }

            try {
                searchResults.style.display = 'block';
                searchResults.innerHTML = '<div class="text-center py-3"><div class="spinner"></div></div>';

                const response = await ajaxGet(getApiUrl(FoodieConfig.endpoints.search), { q: query });
                
                if (response.success && response.data.length > 0) {
                    this.renderSearchResults(response.data, searchResults);
                } else {
                    searchResults.innerHTML = '<div class="text-center py-3 text-muted">No results found</div>';
                }
            } catch (error) {
                console.error('Search error:', error);
                searchResults.innerHTML = '<div class="text-center py-3 text-danger">Search failed. Please try again.</div>';
            }
        }, 300);

        searchInput.addEventListener('input', (e) => {
            performSearch(e.target.value.trim());
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', (e) => {
            // Ctrl/Cmd + K to open search
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                const modal = bootstrap.Modal.getOrCreateInstance(searchModal);
                modal.show();
            }
            
            // Escape to close
            if (e.key === 'Escape') {
                const modal = bootstrap.Modal.getInstance(searchModal);
                if (modal) {
                    modal.hide();
                }
            }
        });
    }

    /**
     * Render search results
     * @param {Array} results - Search results
     * @param {HTMLElement} container - Results container
     */
    renderSearchResults(results, container) {
        const html = results.map(item => `
            <a href="${FoodieConfig.siteUrl}/food/${item.slug}" class="search-result-item">
                <img src="${item.image}" alt="${item.name}" class="search-result-image">
                <div class="search-result-info">
                    <h6 class="search-result-title">${item.name}</h6>
                    <p class="search-result-category">${item.category}</p>
                    <span class="search-result-price">${formatPrice(item.price)}</span>
                </div>
            </a>
        `).join('');

        container.innerHTML = html;
    }

    /**
     * Setup dropdown menus
     */
    setupDropdowns() {
        // Close dropdowns when clicking outside
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.dropdown')) {
                document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
                    menu.classList.remove('show');
                });
            }
        });
    }

    /**
     * Setup notifications
     */
    setupNotifications() {
        const notificationsBtn = document.querySelector('.notification-btn');
        if (!notificationsBtn) return;

        notificationsBtn.addEventListener('click', () => {
            this.loadNotifications();
        });
    }

    /**
     * Load notifications
     */
    async loadNotifications() {
        const notificationsList = document.getElementById('notificationsList');
        if (!notificationsList || notificationsList.dataset.loaded === 'true') return;

        try {
            const response = await ajaxGet(getApiUrl(FoodieConfig.endpoints.notifications));
            
            if (response.success && response.notifications.length > 0) {
                this.renderNotifications(response.notifications, notificationsList);
                notificationsList.dataset.loaded = 'true';
            } else {
                notificationsList.innerHTML = `
                    <div class="no-notifications">
                        <i class="fas fa-bell-slash"></i>
                        <p>No notifications</p>
                    </div>
                `;
            }
        } catch (error) {
            console.error('Error loading notifications:', error);
            notificationsList.innerHTML = '<div class="error-loading">Error loading notifications</div>';
        }
    }

    /**
     * Render notifications
     * @param {Array} notifications - Notifications array
     * @param {HTMLElement} container - Notifications container
     */
    renderNotifications(notifications, container) {
        const html = notifications.slice(0, 5).map(notif => `
            <a href="${notif.link || '#'}" class="notification-item ${notif.is_read ? '' : 'unread'}">
                <div class="notification-icon">
                    <i class="fas ${notif.icon || 'fa-bell'}"></i>
                </div>
                <div class="notification-content">
                    <h6>${notif.title}</h6>
                    <p>${notif.message}</p>
                    <small>${notif.time_ago}</small>
                </div>
            </a>
        `).join('');

        container.innerHTML = html;
    }

    /**
     * Update cart count badge
     */
    async updateCartCount() {
        try {
            const response = await ajaxGet(getApiUrl(FoodieConfig.endpoints.cart.get));
            
            if (response.success) {
                this.setCartCount(response.count || 0);
            }
        } catch (error) {
            console.error('Error updating cart count:', error);
        }
    }

    /**
     * Set cart count in UI
     * @param {number} count - Cart item count
     */
    setCartCount(count) {
        const cartCountElements = document.querySelectorAll('.cart-count');
        
        cartCountElements.forEach(element => {
            if (count > 0) {
                element.textContent = count;
                element.style.display = 'flex';
                
                // Animate the badge
                element.classList.add('animate__animated', 'animate__bounceIn');
                setTimeout(() => {
                    element.classList.remove('animate__animated', 'animate__bounceIn');
                }, 1000);
            } else {
                element.style.display = 'none';
            }
        });
    }
}

// Initialize header when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    window.headerManager = new HeaderManager();
});

// Export for module usage
if (typeof module !== 'undefined' && module.exports) {
    module.exports = HeaderManager;
}
