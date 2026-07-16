/**
 * ============================================================
 * MENU PAGE FUNCTIONALITY
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 * Menu filtering, searching, sorting, and grid/list views
 * ============================================================
 */

class MenuPage {
    constructor() {
        this.filters = {
            category: null,
            search: '',
            priceMin: 0,
            priceMax: 5000,
            rating: 0,
            dietary: [],
            sort: 'popular'
        };
        
        this.currentPage = 1;
        this.itemsPerPage = 12;
        this.isLoading = false;
        
        this.init();
    }

    init() {
        this.loadFiltersFromURL();
        this.setupSearchFilter();
        this.setupCategoryFilter();
        this.setupPriceFilter();
        this.setupRatingFilter();
        this.setupDietaryFilters();
        this.setupSortFilter();
        this.setupViewToggle();
        this.setupMobileFilters();
        this.setupPagination();
        this.loadFoods();
    }

    /**
     * Load filters from URL parameters
     */
    loadFiltersFromURL() {
        const params = getUrlParams();
        
        if (params.category) this.filters.category = params.category;
        if (params.search) this.filters.search = params.search;
        if (params.min_price) this.filters.priceMin = parseInt(params.min_price);
        if (params.max_price) this.filters.priceMax = parseInt(params.max_price);
        if (params.rating) this.filters.rating = parseInt(params.rating);
        if (params.sort) this.filters.sort = params.sort;
        if (params.page) this.currentPage = parseInt(params.page);
        
        // Update UI to reflect loaded filters
        this.updateFilterUI();
    }

    /**
     * Update filter UI elements
     */
    updateFilterUI() {
        // Update category active state
        if (this.filters.category) {
            document.querySelectorAll('.category-link').forEach(link => {
                link.classList.remove('active');
                if (link.dataset.category === this.filters.category) {
                    link.classList.add('active');
                }
            });
        }

        // Update search input
        const searchInput = document.querySelector('.search-filter input');
        if (searchInput && this.filters.search) {
            searchInput.value = this.filters.search;
        }

        // Update price range
        const minPriceInput = document.querySelector('#minPrice');
        const maxPriceInput = document.querySelector('#maxPrice');
        if (minPriceInput) minPriceInput.value = this.filters.priceMin;
        if (maxPriceInput) maxPriceInput.value = this.filters.priceMax;

        // Update sort dropdown
        const sortBtn = document.querySelector('.sort-btn');
        if (sortBtn) {
            const sortOption = document.querySelector(`.sort-option[data-sort="${this.filters.sort}"]`);
            if (sortOption) {
                sortBtn.innerHTML = `<i class="fas fa-sort"></i> ${sortOption.textContent}`;
            }
        }
    }

    /**
     * Setup search filter
     */
    setupSearchFilter() {
        const searchInput = document.querySelector('.search-filter input');
        if (!searchInput) return;

        const debouncedSearch = debounce((value) => {
            this.filters.search = value;
            this.currentPage = 1;
            this.updateURL();
            this.loadFoods();
        }, 500);

        searchInput.addEventListener('input', (e) => {
            debouncedSearch(e.target.value.trim());
        });

        // Clear search button
        const clearBtn = document.querySelector('.search-clear');
        if (clearBtn) {
            clearBtn.addEventListener('click', () => {
                searchInput.value = '';
                this.filters.search = '';
                this.currentPage = 1;
                this.updateURL();
                this.loadFoods();
            });
        }
    }

    /**
     * Setup category filter
     */
    setupCategoryFilter() {
        const categoryLinks = document.querySelectorAll('.category-link');
        
        categoryLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                
                // Remove active from all
                categoryLinks.forEach(l => l.classList.remove('active'));
                
                // Add active to clicked
                link.classList.add('active');
                
                // Update filter
                const category = link.dataset.category;
                this.filters.category = category === 'all' ? null : category;
                this.currentPage = 1;
                
                this.updateURL();
                this.loadFoods();
            });
        });
    }

    /**
     * Setup price range filter
     */
    setupPriceFilter() {
        const minPriceInput = document.querySelector('#minPrice');
        const maxPriceInput = document.querySelector('#maxPrice');
        const minPriceValue = document.querySelector('#minPriceValue');
        const maxPriceValue = document.querySelector('#maxPriceValue');

        if (!minPriceInput || !maxPriceInput) return;

        const updatePriceFilter = debounce(() => {
            this.filters.priceMin = parseInt(minPriceInput.value);
            this.filters.priceMax = parseInt(maxPriceInput.value);
            this.currentPage = 1;
            
            this.updateURL();
            this.loadFoods();
        }, 500);

        minPriceInput.addEventListener('input', (e) => {
            const value = e.target.value;
            if (minPriceValue) minPriceValue.textContent = formatPrice(value);
            updatePriceFilter();
        });

        maxPriceInput.addEventListener('input', (e) => {
            const value = e.target.value;
            if (maxPriceValue) maxPriceValue.textContent = formatPrice(value);
            updatePriceFilter();
        });
    }

    /**
     * Setup rating filter
     */
    setupRatingFilter() {
        const ratingItems = document.querySelectorAll('.rating-filter-item');
        
        ratingItems.forEach(item => {
            item.addEventListener('click', () => {
                // Remove active from all
                ratingItems.forEach(i => i.classList.remove('active'));
                
                // Add active to clicked
                item.classList.add('active');
                
                // Update filter
                const rating = parseInt(item.dataset.rating);
                this.filters.rating = rating;
                this.currentPage = 1;
                
                this.updateURL();
                this.loadFoods();
            });
        });
    }

    /**
     * Setup dietary filters
     */
    setupDietaryFilters() {
        const dietaryChips = document.querySelectorAll('.dietary-chip');
        
        dietaryChips.forEach(chip => {
            chip.addEventListener('click', () => {
                chip.classList.toggle('active');
                
                const checkbox = chip.querySelector('input[type="checkbox"]');
                if (checkbox) {
                    checkbox.checked = !checkbox.checked;
                }
                
                // Update filters array
                this.filters.dietary = Array.from(document.querySelectorAll('.dietary-chip.active'))
                    .map(c => c.dataset.dietary);
                
                this.currentPage = 1;
                this.updateURL();
                this.loadFoods();
            });
        });
    }

    /**
     * Setup sort filter
     */
    setupSortFilter() {
        const sortBtn = document.querySelector('.sort-btn');
        const sortMenu = document.querySelector('.sort-menu');
        const sortOptions = document.querySelectorAll('.sort-option');

        if (!sortBtn || !sortMenu) return;

        // Toggle sort menu
        sortBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            sortMenu.classList.toggle('show');
        });

        // Close menu when clicking outside
        document.addEventListener('click', () => {
            sortMenu.classList.remove('show');
        });

        // Handle sort option selection
        sortOptions.forEach(option => {
            option.addEventListener('click', (e) => {
                e.preventDefault();
                
                // Remove active from all
                sortOptions.forEach(o => o.classList.remove('active'));
                
                // Add active to clicked
                option.classList.add('active');
                
                // Update button text
                sortBtn.innerHTML = `<i class="fas fa-sort"></i> ${option.textContent}`;
                
                // Update filter
                this.filters.sort = option.dataset.sort;
                this.currentPage = 1;
                
                sortMenu.classList.remove('show');
                this.updateURL();
                this.loadFoods();
            });
        });
    }

    /**
     * Setup view toggle (grid/list)
     */
    setupViewToggle() {
        const viewButtons = document.querySelectorAll('.view-toggle-btn');
        const gridView = document.querySelector('.food-grid-view');
        const listView = document.querySelector('.food-list-view');

        if (!viewButtons.length) return;

        // Load saved view preference
        const savedView = getStorage('menuView') || 'grid';
        this.setView(savedView);

        viewButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const view = btn.dataset.view;
                this.setView(view);
                setStorage('menuView', view);
            });
        });
    }

    /**
     * Set view mode
     * @param {string} view - View mode (grid/list)
     */
    setView(view) {
        const viewButtons = document.querySelectorAll('.view-toggle-btn');
        const gridView = document.querySelector('.food-grid-view');
        const listView = document.querySelector('.food-list-view');

        viewButtons.forEach(btn => {
            btn.classList.toggle('active', btn.dataset.view === view);
        });

        if (view === 'grid') {
            gridView.classList.add('active');
            listView.classList.remove('active');
        } else {
            gridView.classList.remove('active');
            listView.classList.add('active');
        }
    }

    /**
     * Setup mobile filters
     */
    setupMobileFilters() {
        const mobileToggle = document.querySelector('.mobile-filter-toggle');
        const sidebar = document.querySelector('.menu-sidebar');
        const overlay = document.querySelector('.sidebar-overlay');
        const closeBtn = document.querySelector('.sidebar-close');

        if (!mobileToggle || !sidebar) return;

        mobileToggle.addEventListener('click', () => {
            sidebar.classList.add('open');
            if (overlay) overlay.classList.add('show');
            document.body.style.overflow = 'hidden';
        });

        const closeSidebar = () => {
            sidebar.classList.remove('open');
            if (overlay) overlay.classList.remove('show');
            document.body.style.overflow = '';
        };

        if (overlay) overlay.addEventListener('click', closeSidebar);
        if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
    }

    /**
     * Setup pagination
     */
    setupPagination() {
        document.addEventListener('click', (e) => {
            const pageLink = e.target.closest('.page-link');
            if (pageLink && !pageLink.parentElement.classList.contains('disabled')) {
                e.preventDefault();
                
                const page = parseInt(pageLink.dataset.page || pageLink.textContent);
                if (page && page !== this.currentPage) {
                    this.currentPage = page;
                    this.updateURL();
                    this.loadFoods();
                    
                    // Scroll to top of results
                    scrollToElement('.menu-content', 100);
                }
            }
        });
    }

    /**
     * Load foods from server
     */
    async loadFoods() {
        if (this.isLoading) return;
        
        this.isLoading = true;
        this.showLoadingSkeleton();

        try {
            const params = {
                page: this.currentPage,
                per_page: this.itemsPerPage,
                ...this.filters
            };

            // Remove null/empty values
            Object.keys(params).forEach(key => {
                if (params[key] === null || params[key] === '' || params[key] === 0) {
                    delete params[key];
                }
            });

            const response = await ajaxGet(`${FoodieConfig.siteUrl}/api/menu-items.php`, params);

            if (response.success) {
                this.renderFoods(response.foods);
                this.updateResultsInfo(response.total);
                this.renderPagination(response.total);
                this.updateActiveFilters();
            } else {
                this.showNoResults();
            }
        } catch (error) {
            console.error('Error loading foods:', error);
            showErrorToast('Failed to load menu items');
            this.showNoResults();
        } finally {
            this.isLoading = false;
        }
    }

    /**
     * Render food items
     * @param {Array} foods - Food items array
     */
    renderFoods(foods) {
        const gridView = document.querySelector('.food-grid-view');
        const listView = document.querySelector('.food-list-view');

        if (!foods || foods.length === 0) {
            this.showNoResults();
            return;
        }

        // Render grid view
        if (gridView) {
            gridView.innerHTML = foods.map(food => this.renderFoodCard(food)).join('');
        }

        // Render list view
        if (listView) {
            listView.innerHTML = foods.map(food => this.renderFoodCardList(food)).join('');
        }

        // Animate cards
        if (window.gsap) {
            gsap.from('.food-card, .food-card-list', {
                y: 30,
                opacity: 0,
                duration: 0.5,
                stagger: 0.1,
                ease: 'power2.out'
            });
        }
    }

    /**
     * Render food card (grid view)
     * @param {Object} food - Food item
     * @returns {string} HTML string
     */
    renderFoodCard(food) {
        const hasSale = food.sale_price && food.sale_price < food.price;
        const displayPrice = hasSale ? food.sale_price : food.price;
        const discount = hasSale ? Math.round((1 - food.sale_price / food.price) * 100) : 0;

        return `
            <div class="food-card" data-food-id="${food.id}">
                <div class="food-card-image">
                    <img src="${food.image}" alt="${food.name}" loading="lazy">
                    <div class="food-card-badges">
                        ${food.is_featured ? '<span class="food-badge badge-featured">Featured</span>' : ''}
                        ${food.is_popular ? '<span class="food-badge badge-popular">Popular</span>' : ''}
                        ${hasSale ? `<span class="food-badge badge-sale">-${discount}%</span>` : ''}
                    </div>
                    <button class="food-card-favorite ${food.is_favorite ? 'active' : ''}" 
                            data-food-id="${food.id}" data-toggle-favorite>
                        <i class="${food.is_favorite ? 'fas' : 'far'} fa-heart"></i>
                    </button>
                </div>
                <div class="food-card-content">
                    <div class="food-card-category">${food.category_name}</div>
                    <h3 class="food-card-title">
                        <a href="${FoodieConfig.siteUrl}/food/${food.slug}">${food.name}</a>
                    </h3>
                    <p class="food-card-description">${food.short_description || food.description}</p>
                    <div class="food-card-rating">
                        ${this.renderStars(food.avg_rating)}
                        <span class="rating-number">(${food.rating_count})</span>
                    </div>
                    <div class="food-card-price">
                        <span class="price-current">${formatPrice(displayPrice)}</span>
                        ${hasSale ? `<span class="price-original">${formatPrice(food.price)}</span>` : ''}
                    </div>
                    <div class="food-card-footer">
                        <button class="btn-add-to-cart" data-food-id="${food.id}" data-quantity="1">
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                        <button class="btn-quick-view" data-food-id="${food.id}">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
    }

    /**
     * Render food card (list view)
     * @param {Object} food - Food item
     * @returns {string} HTML string
     */
    renderFoodCardList(food) {
        const hasSale = food.sale_price && food.sale_price < food.price;
        const displayPrice = hasSale ? food.sale_price : food.price;

        return `
            <div class="food-card-list" data-food-id="${food.id}">
                <div class="food-card-list-image">
                    <img src="${food.image}" alt="${food.name}" loading="lazy">
                </div>
                <div class="food-card-list-content">
                    <div class="food-card-list-header">
                        <h3 class="food-card-list-title">${food.name}</h3>
                        <div class="food-card-list-badges">
                            ${food.is_featured ? '<span class="food-badge badge-featured">Featured</span>' : ''}
                            ${food.is_popular ? '<span class="food-badge badge-popular">Popular</span>' : ''}
                        </div>
                    </div>
                    <p class="food-card-list-description">${food.description}</p>
                    <div class="food-card-list-footer">
                        <div class="food-card-list-meta">
                            <div class="meta-item">
                                <i class="fas fa-star"></i>
                                <span>${food.avg_rating} (${food.rating_count})</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-clock"></i>
                                <span>${food.preparation_time} min</span>
                            </div>
                        </div>
                        <div class="food-card-list-actions">
                            <span class="price-current">${formatPrice(displayPrice)}</span>
                            <button class="btn btn-primary btn-add-to-cart" data-food-id="${food.id}">
                                <i class="fas fa-shopping-cart"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    /**
     * Render star rating
     * @param {number} rating - Rating value
     * @returns {string} HTML string
     */
    renderStars(rating) {
        let stars = '';
        for (let i = 1; i <= 5; i++) {
            if (i <= Math.floor(rating)) {
                stars += '<i class="fas fa-star"></i>';
            } else if (i - 0.5 <= rating) {
                stars += '<i class="fas fa-star-half-alt"></i>';
            } else {
                stars += '<i class="far fa-star"></i>';
            }
        }
        return stars;
    }

    /**
     * Show loading skeleton
     */
    showLoadingSkeleton() {
        const gridView = document.querySelector('.food-grid-view');
        if (!gridView) return;

        const skeleton = `
            <div class="food-card-skeleton">
                <div class="skeleton-image"></div>
                <div class="skeleton-content">
                    <div class="skeleton-line short"></div>
                    <div class="skeleton-line"></div>
                    <div class="skeleton-line medium"></div>
                    <div class="skeleton-line short"></div>
                </div>
            </div>
        `;

        gridView.innerHTML = Array(6).fill(skeleton).join('');
    }

    /**
     * Show no results message
     */
    showNoResults() {
        const gridView = document.querySelector('.food-grid-view');
        if (!gridView) return;

        gridView.innerHTML = `
            <div class="no-results" style="grid-column: 1 / -1;">
                <div class="no-results-icon">
                    <i class="fas fa-search"></i>
                </div>
                <h3 class="no-results-title">No items found</h3>
                <p class="no-results-text">Try adjusting your filters or search terms to find what you're looking for.</p>
                <button class="btn btn-primary" onclick="window.menuPage.clearAllFilters()">
                    <i class="fas fa-times"></i> Clear All Filters
                </button>
            </div>
        `;
    }

    /**
     * Update results info
     * @param {number} total - Total items count
     */
    updateResultsInfo(total) {
        const resultsInfo = document.querySelector('.menu-results-info');
        if (!resultsInfo) return;

        const start = (this.currentPage - 1) * this.itemsPerPage + 1;
        const end = Math.min(this.currentPage * this.itemsPerPage, total);

        resultsInfo.innerHTML = `Showing <strong>${start}-${end}</strong> of <strong>${total}</strong> items`;
    }

    /**
     * Render pagination
     * @param {number} total - Total items count
     */
    renderPagination(total) {
        const paginationContainer = document.querySelector('.pagination-nav');
        if (!paginationContainer) return;

        const totalPages = Math.ceil(total / this.itemsPerPage);
        
        if (totalPages <= 1) {
            paginationContainer.innerHTML = '';
            return;
        }

        let html = '<ul class="pagination">';

        // Previous button
        html += `
            <li class="page-item ${this.currentPage === 1 ? 'disabled' : ''}">
                <a class="page-link" href="#" data-page="${this.currentPage - 1}">
                    <i class="fas fa-chevron-left"></i>
                </a>
            </li>
        `;

        // Page numbers
        const startPage = Math.max(1, this.currentPage - 2);
        const endPage = Math.min(totalPages, this.currentPage + 2);

        if (startPage > 1) {
            html += `<li class="page-item"><a class="page-link" href="#" data-page="1">1</a></li>`;
            if (startPage > 2) {
                html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
            }
        }

        for (let i = startPage; i <= endPage; i++) {
            html += `
                <li class="page-item ${i === this.currentPage ? 'active' : ''}">
                    <a class="page-link" href="#" data-page="${i}">${i}</a>
                </li>
            `;
        }

        if (endPage < totalPages) {
            if (endPage < totalPages - 1) {
                html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
            }
            html += `<li class="page-item"><a class="page-link" href="#" data-page="${totalPages}">${totalPages}</a></li>`;
        }

        // Next button
        html += `
            <li class="page-item ${this.currentPage === totalPages ? 'disabled' : ''}">
                <a class="page-link" href="#" data-page="${this.currentPage + 1}">
                    <i class="fas fa-chevron-right"></i>
                </a>
            </li>
        `;

        html += '</ul>';
        paginationContainer.innerHTML = html;
    }

    /**
     * Update active filters display
     */
    updateActiveFilters() {
        const activeFiltersContainer = document.querySelector('.active-filters');
        if (!activeFiltersContainer) return;

        let html = '';

        if (this.filters.category) {
            html += `
                <div class="active-filter-tag">
                    <span>Category: ${this.filters.category}</span>
                    <span class="remove-filter" data-filter="category">
                        <i class="fas fa-times"></i>
                    </span>
                </div>
            `;
        }

        if (this.filters.search) {
            html += `
                <div class="active-filter-tag">
                    <span>Search: ${this.filters.search}</span>
                    <span class="remove-filter" data-filter="search">
                        <i class="fas fa-times"></i>
                    </span>
                </div>
            `;
        }

        if (this.filters.rating > 0) {
            html += `
                <div class="active-filter-tag">
                    <span>Rating: ${this.filters.rating}+ stars</span>
                    <span class="remove-filter" data-filter="rating">
                        <i class="fas fa-times"></i>
                    </span>
                </div>
            `;
        }

        activeFiltersContainer.innerHTML = html;

        // Setup remove filter handlers
        activeFiltersContainer.querySelectorAll('.remove-filter').forEach(btn => {
            btn.addEventListener('click', () => {
                const filter = btn.dataset.filter;
                this.clearFilter(filter);
            });
        });
    }

    /**
     * Clear specific filter
     * @param {string} filter - Filter name
     */
    clearFilter(filter) {
        switch (filter) {
            case 'category':
                this.filters.category = null;
                document.querySelectorAll('.category-link').forEach(l => l.classList.remove('active'));
                break;
            case 'search':
                this.filters.search = '';
                const searchInput = document.querySelector('.search-filter input');
                if (searchInput) searchInput.value = '';
                break;
            case 'rating':
                this.filters.rating = 0;
                document.querySelectorAll('.rating-filter-item').forEach(i => i.classList.remove('active'));
                break;
        }

        this.currentPage = 1;
        this.updateURL();
        this.loadFoods();
    }

    /**
     * Clear all filters
     */
    clearAllFilters() {
        this.filters = {
            category: null,
            search: '',
            priceMin: 0,
            priceMax: 5000,
            rating: 0,
            dietary: [],
            sort: 'popular'
        };

        // Reset UI
        document.querySelectorAll('.category-link').forEach(l => l.classList.remove('active'));
        document.querySelector('.category-link[data-category="all"]')?.classList.add('active');
        
        const searchInput = document.querySelector('.search-filter input');
        if (searchInput) searchInput.value = '';

        document.querySelectorAll('.rating-filter-item, .dietary-chip').forEach(el => {
            el.classList.remove('active');
        });

        this.currentPage = 1;
        this.updateURL();
        this.loadFoods();
    }

    /**
     * Update URL with current filters
     */
    updateURL() {
        const params = {};
        
        if (this.filters.category) params.category = this.filters.category;
        if (this.filters.search) params.search = this.filters.search;
        if (this.filters.priceMin > 0) params.min_price = this.filters.priceMin;
        if (this.filters.priceMax < 5000) params.max_price = this.filters.priceMax;
        if (this.filters.rating > 0) params.rating = this.filters.rating;
        if (this.filters.sort !== 'popular') params.sort = this.filters.sort;
        if (this.currentPage > 1) params.page = this.currentPage;

        updateUrlParams(params);
    }
}

// Initialize menu page when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    if (document.querySelector('.menu-page')) {
        window.menuPage = new MenuPage();
    }
});

// Export for module usage
if (typeof module !== 'undefined' && module.exports) {
    module.exports = MenuPage;
}
