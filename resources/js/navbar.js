class ElectroMartNavbar {
    constructor() {
        this.searchInput = document.getElementById('search-input');
        this.searchDropdown = document.getElementById('search-dropdown');
        this.cartBtn = document.getElementById('cart-btn');
        this.cartDropdown = document.getElementById('cart-dropdown');
        this.mobileBtn = document.getElementById('mobile-menu-btn');
        this.mobileDrawer = document.getElementById('mobile-drawer');
        this.mobileOverlay = document.getElementById('mobile-overlay');
        this.darkToggle = document.getElementById('dark-toggle');
        this.navbar = document.getElementById('main-navbar');
        this.mobileSearchModal = document.getElementById('mobile-search-modal');
        this.mobileSearchInput = document.getElementById('mobile-search-input');
        this.mobileSearchResults = document.getElementById('mobile-search-results');

        this.searchTimeout = null;
        this.mobileSearchTimeout = null;
        this.isSearchOpen = false;
        this.isCartOpen = false;

        this.init();
    }

    init() {
        this.loadDarkMode();
        this.bindEvents();
        this.updateCounts();
        this.startPolling();
        this.scrollListener();
    }

    bindEvents() {
        if (this.searchInput) {
            this.searchInput.addEventListener('input', this.debounce(this.handleSearch.bind(this), 250, 'search'));
        }

        const mobileSearchBtn = document.getElementById('mobile-search-btn');
        const closeMobileSearch = document.getElementById('close-mobile-search');

        if (mobileSearchBtn) {
            mobileSearchBtn.addEventListener('click', () => this.mobileSearchModal?.classList.remove('hidden'));
        }

        if (closeMobileSearch) {
            closeMobileSearch.addEventListener('click', () => this.mobileSearchModal?.classList.add('hidden'));
        }

        if (this.mobileSearchInput) {
            this.mobileSearchInput.addEventListener('input', this.debounce(this.handleMobileSearch.bind(this), 250, 'mobileSearch'));
        }

        if (this.mobileBtn) {
            this.mobileBtn.addEventListener('click', this.toggleMobileDrawer.bind(this));
        }

        if (this.mobileOverlay) {
            this.mobileOverlay.addEventListener('click', this.closeMobileDrawer.bind(this));
        }

        if (this.cartBtn) {
            this.cartBtn.addEventListener('click', this.toggleCartDropdown.bind(this));
        }

        const wishlistBtn = document.getElementById('wishlist-btn');
        if (wishlistBtn) {
            wishlistBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                window.location.href = '/wishlist';
            });
        }

        if (this.darkToggle) {
            this.darkToggle.addEventListener('click', this.toggleDarkMode.bind(this));
        }

        document.addEventListener('click', this.handleOutsideClick.bind(this));

        document.addEventListener('keydown', (e) => {
            if (e.key !== 'Escape') {
                return;
            }

            this.closeSearchDropdown();
            this.closeCartDropdown();
            this.closeMobileDrawer();
            this.mobileSearchModal?.classList.add('hidden');
        });
    }

    startPolling() {
        setInterval(() => {
            this.updateCounts();
        }, 30000);
    }

    async handleSearch(e) {
        const query = e.target.value.trim();
        if (!query || query.length < 2) {
            this.closeSearchDropdown();
            return;
        }

        this.searchDropdown.innerHTML = this.searchLoadingMarkup();
        this.searchDropdown.classList.remove('hidden');
        this.isSearchOpen = true;

        const data = await this.fetchJson(`/api/search?q=${encodeURIComponent(query)}`, { fallback: { products: [], categories: [], popular: [] } });
        const products = this.parseApiList(data.products);
        const categories = this.parseApiList(data.categories);
        const popular = this.parseApiList(data.popular);

        this.renderSearchDropdown({ products, categories, popular }, query);
    }

    async handleMobileSearch(e) {
        const query = e.target.value.trim();
        if (!this.mobileSearchResults) {
            return;
        }

        if (!query || query.length < 2) {
            this.mobileSearchResults.innerHTML = '';
            return;
        }

        this.mobileSearchResults.innerHTML = '<div class="p-4 text-center text-gray-500"><i class="fas fa-spinner fa-spin mr-2"></i>Searching...</div>';

        const data = await this.fetchJson(`/api/search?q=${encodeURIComponent(query)}`, { fallback: { products: [], categories: [] } });
        const products = this.parseApiList(data.products);
        const categories = this.parseApiList(data.categories);

        if (!products.length && !categories.length) {
            this.mobileSearchResults.innerHTML = '<div class="p-4 text-center text-gray-500">No results found</div>';
            return;
        }

        let html = '';

        if (categories.length) {
            html += '<div class="px-4 py-2 bg-gray-50 dark:bg-gray-800"><h4 class="font-semibold text-gray-800 dark:text-gray-200 text-sm">Categories</h4></div>';
            html += categories.slice(0, 3).map((category) => `
                <a href="${category.url}" class="block p-4 border-b border-gray-100 dark:border-gray-800 hover:bg-gray-50 dark:hover:bg-gray-800/40">
                    <div class="font-medium text-gray-900 dark:text-white"><i class="fas fa-folder text-secondary mr-2"></i>${this.escapeHtml(category.name)}</div>
                </a>
            `).join('');
        }

        if (products.length) {
            html += '<div class="px-4 py-2 bg-gray-50 dark:bg-gray-800"><h4 class="font-semibold text-gray-800 dark:text-gray-200 text-sm">Products</h4></div>';
            html += products.map((product) => {
                const price = this.formatCurrency(product.price || 0);
                return `
                    <a href="/product/${product.id}" class="block p-4 border-b border-gray-100 dark:border-gray-800 hover:bg-gray-50 dark:hover:bg-gray-800/40">
                        <div class="font-medium text-gray-900 dark:text-white">${this.escapeHtml(product.name)}</div>
                        <div class="text-sm text-gray-500">${price}</div>
                    </a>
                `;
            }).join('');
        }

        this.mobileSearchResults.innerHTML = html;
    }

    renderSearchDropdown(data, query) {
        if (!this.searchDropdown) {
            return;
        }

        const categorySection = data.categories.length ? `
            <div class="px-4 py-2 border-b border-gray-200 dark:border-gray-700">
                <h4 class="font-semibold text-gray-800 dark:text-gray-200 text-sm mb-1">Categories</h4>
                ${data.categories.slice(0, 3).map((category) => `
                    <a href="${category.url}" class="search-item text-sm w-full text-left">
                        <i class="fas fa-folder text-secondary text-xs"></i>
                        <span>${this.highlightText(category.name, query)}</span>
                    </a>
                `).join('')}
            </div>
        ` : '';

        const productSection = data.products.length ? `
            <div class="border-b border-gray-200 dark:border-gray-700">
                ${data.products.slice(0, 6).map((product) => {
            const productImage = product.image || '/images/default-product.jpg';
            const price = this.formatCurrency(product.price || 0);
            return `
                        <a href="/product/${product.id}" class="search-item">
                            <img src="${this.escapeAttribute(productImage)}" alt="${this.escapeAttribute(product.name)}" class="w-12 h-12 object-cover rounded-xl">
                            <div class="flex-1 min-w-0">
                                <div class="font-medium text-gray-900 dark:text-white line-clamp-1">${this.highlightText(product.name, query)}</div>
                                <div class="text-sm text-gray-500">${price}</div>
                            </div>
                            <i class="fas fa-chevron-right text-gray-400"></i>
                        </a>
                    `;
        }).join('')}
            </div>
        ` : '<div class="px-4 py-6 text-center text-sm text-gray-500">No matching products found.</div>';

        const popularSection = data.popular.length ? `
            <div class="px-4 py-2">
                <h4 class="font-semibold text-gray-800 dark:text-gray-200 text-sm mb-2">Popular Searches</h4>
                ${data.popular.slice(0, 5).map((product) => `
                    <a href="/product/${product.id}" class="search-item text-sm block">
                        <i class="fas fa-fire text-orange-500 text-xs mr-2"></i>
                        ${this.highlightText(product.name, query)}
                    </a>
                `).join('')}
            </div>
        ` : '';

        this.searchDropdown.innerHTML = `<div class="dropdown-glass py-2 max-h-96 overflow-y-auto">${categorySection}${productSection}${popularSection}</div>`;
        this.searchDropdown.classList.remove('hidden');
        this.searchDropdown.classList.add('fade-in-scale');
        this.isSearchOpen = true;
    }

    searchLoadingMarkup() {
        return `
            <div class="dropdown-glass p-4">
                <div class="space-y-3">
                    <div class="skeleton skeleton-line"></div>
                    <div class="skeleton skeleton-line"></div>
                    <div class="skeleton skeleton-line"></div>
                </div>
            </div>
        `;
    }

    async toggleCartDropdown() {
        if (!this.cartDropdown) {
            return;
        }

        if (this.isCartOpen) {
            this.closeCartDropdown();
            return;
        }

        this.cartDropdown.innerHTML = this.cartLoadingMarkup();
        this.cartDropdown.classList.remove('hidden');
        this.isCartOpen = true;

        const data = await this.fetchJson('/api/cart', { fallback: { items: [], total_items: 0, total: 0 } });
        const items = Array.isArray(data.items) ? data.items : [];
        const total = Number.parseFloat(data.total) || 0;

        const cartBody = items.length ? items.map((item) => {
            const unitPrice = this.formatCurrency(item.product?.price || 0);
            const subtotal = this.formatCurrency(item.subtotal || 0);
            return `
                <div class="cart-item-mini">
                    <img src="${this.escapeAttribute(item.product?.image || '/images/default-product.jpg')}" alt="${this.escapeAttribute(item.product?.name || 'Product')}" class="w-16 h-16 object-cover rounded-xl">
                    <div class="min-w-0">
                        <h4 class="font-medium text-gray-900 dark:text-white line-clamp-2">${this.escapeHtml(item.product?.name || 'Product')}</h4>
                        <p class="text-sm text-gray-500">${unitPrice} x ${item.quantity || 1}</p>
                    </div>
                    <div class="text-right">
                        <span class="font-bold text-lg text-primary">${subtotal}</span>
                    </div>
                </div>
            `;
        }).join('') : '<p class="text-gray-500 text-center py-8">Your cart is empty</p>';

        this.cartDropdown.innerHTML = `
            <div class="dropdown-glass w-96 max-w-[calc(100vw-2rem)] p-4 max-h-96 overflow-y-auto">
                <div class="flex items-center justify-between mb-4 pb-4 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Shopping Cart</h3>
                    <span class="text-sm font-semibold text-secondary">${data.total_items || 0} items</span>
                </div>
                ${cartBody}
                <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <div class="flex justify-between font-bold text-lg">
                        <span>Total:</span>
                        <span>${this.formatCurrency(total)}</span>
                    </div>
                    <div class="flex gap-2 mt-4">
                        <a href="/cart" class="flex-1 bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-white py-3 px-4 rounded-xl text-center font-medium hover:bg-gray-200 dark:hover:bg-gray-700 transition">
                            View Cart
                        </a>
                        <a href="/checkout" class="flex-1 bg-secondary text-white py-3 px-4 rounded-xl text-center font-medium hover:bg-blue-700 transition">
                            Checkout
                        </a>
                    </div>
                </div>
            </div>
        `;
    }

    cartLoadingMarkup() {
        return `
            <div class="dropdown-glass w-96 max-w-[calc(100vw-2rem)] p-4">
                <div class="space-y-3">
                    <div class="skeleton h-6 w-1/2"></div>
                    <div class="skeleton h-16"></div>
                    <div class="skeleton h-16"></div>
                    <div class="skeleton h-12"></div>
                </div>
            </div>
        `;
    }

    closeSearchDropdown() {
        if (!this.searchDropdown) {
            return;
        }

        this.searchDropdown.innerHTML = '';
        this.searchDropdown.classList.add('hidden');
        this.isSearchOpen = false;
    }

    closeCartDropdown() {
        if (!this.cartDropdown) {
            return;
        }

        this.cartDropdown.classList.add('hidden');
        this.cartDropdown.innerHTML = '';
        this.isCartOpen = false;
    }

    toggleMobileDrawer() {
        if (!this.mobileDrawer || !this.mobileOverlay) {
            return;
        }

        const isOpen = this.mobileDrawer.classList.contains('translate-x-0');
        if (isOpen) {
            this.closeMobileDrawer();
            return;
        }

        this.mobileDrawer.classList.remove('-translate-x-full');
        this.mobileDrawer.classList.add('translate-x-0');
        this.mobileOverlay.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    closeMobileDrawer() {
        if (!this.mobileDrawer || !this.mobileOverlay) {
            return;
        }

        this.mobileDrawer.classList.remove('translate-x-0');
        this.mobileDrawer.classList.add('-translate-x-full');
        this.mobileOverlay.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    toggleDarkMode() {
        document.documentElement.classList.toggle('dark');
        localStorage.setItem('darkMode', document.documentElement.classList.contains('dark'));
    }

    loadDarkMode() {
        const mode = localStorage.getItem('darkMode');
        if (mode === 'true' || (!mode && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    }

    scrollListener() {
        if (!this.navbar) {
            return;
        }

        let ticking = false;
        window.addEventListener('scroll', () => {
            if (ticking) {
                return;
            }

            requestAnimationFrame(() => {
                if (window.scrollY > 50) {
                    // Add subtle shadow on scroll for depth, but maintain fixed height
                    this.navbar.classList.add('shadow-lg');
                } else {
                    this.navbar.classList.remove('shadow-lg');
                }
                ticking = false;
            });
            ticking = true;
        });
    }

    handleOutsideClick(e) {
        if (this.isSearchOpen && this.searchInput && this.searchDropdown && !this.searchInput.contains(e.target) && !this.searchDropdown.contains(e.target)) {
            this.closeSearchDropdown();
        }

        if (this.isCartOpen && this.cartBtn && this.cartDropdown && !this.cartBtn.contains(e.target) && !this.cartDropdown.contains(e.target)) {
            this.closeCartDropdown();
        }
    }

    debounce(func, wait, timerKey = 'search') {
        return (...args) => {
            if (timerKey === 'mobileSearch') {
                clearTimeout(this.mobileSearchTimeout);
                this.mobileSearchTimeout = setTimeout(() => func.apply(this, args), wait);
                return;
            }

            clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => func.apply(this, args), wait);
        };
    }

    parseApiList(payload) {
        if (Array.isArray(payload)) {
            return payload;
        }

        if (payload && Array.isArray(payload.data)) {
            return payload.data;
        }

        return [];
    }

    getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    }

    async fetchJson(url, options = {}) {
        const fallback = options.fallback || {};

        try {
            const response = await fetch(url, {
                method: options.method || 'GET',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.getCsrfToken(),
                    ...(options.headers || {}),
                },
                credentials: 'same-origin',
                body: options.body ? JSON.stringify(options.body) : undefined,
            });

            if (response.status === 401 || response.status === 403) {
                return fallback;
            }

            if (!response.ok) {
                throw new Error(`Request failed: ${response.status}`);
            }

            return await response.json();
        } catch (error) {
            console.error(error);
            return fallback;
        }
    }

    async updateCounts() {
        const [wishlist, cart] = await Promise.all([
            this.fetchJson('/api/wishlist/count', { fallback: { count: 0 } }),
            this.fetchJson('/api/cart/count', { fallback: { count: 0 } }),
        ]);

        const wishlistCount = Number(wishlist.count) || 0;
        const cartCount = Number(cart.count) || 0;

        document.querySelectorAll('[data-wishlist-count]').forEach((el) => {
            el.textContent = wishlistCount;
        });

        document.querySelectorAll('[data-cart-count]').forEach((el) => {
            el.textContent = cartCount;
        });
    }

    formatCurrency(value) {
        const numericValue = Number(value) || 0;
        return new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR', maximumFractionDigits: 2 }).format(numericValue);
    }

    escapeHtml(value) {
        return String(value ?? '')
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#39;');
    }

    escapeAttribute(value) {
        return this.escapeHtml(value).replaceAll('`', '&#96;');
    }

    highlightText(text, query) {
        const source = this.escapeHtml(text);
        if (!query) {
            return source;
        }

        const escapedQuery = query.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        const regex = new RegExp(`(${escapedQuery})`, 'gi');
        return source.replace(regex, '<mark class="bg-yellow-200 dark:bg-yellow-800 px-1 rounded">$1</mark>');
    }
}

function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}

function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 ${type === 'success' ? 'bg-green-600' : 'bg-red-600'} text-white px-5 py-3 rounded-lg shadow-lg z-[100]`;
    notification.textContent = message;
    document.body.appendChild(notification);
    setTimeout(() => notification.remove(), 3000);
}

window.addToCart = async function addToCart(productId, quantity = 1) {
    const response = await fetch('/cart/add', {
        method: 'POST',
        headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken(),
        },
        credentials: 'same-origin',
        body: JSON.stringify({ product_id: productId, quantity }),
    });

    const data = await response.json();
    if (data.redirect) {
        window.location.href = data.redirect;
        return;
    }

    if (!response.ok || !data.success) {
        showNotification(data.message || 'Unable to add item to cart.', 'error');
        return;
    }

    showNotification(data.message || 'Added to cart');
    if (window.electroMartNavbar) {
        window.electroMartNavbar.updateCounts();
    }
};

window.toggleWishlist = async function toggleWishlist(productId) {
    const response = await fetch('/wishlist/toggle', {
        method: 'POST',
        headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken(),
        },
        credentials: 'same-origin',
        body: JSON.stringify({ product_id: productId }),
    });

    const data = await response.json();
    if (data.redirect) {
        window.location.href = data.redirect;
        return;
    }

    if (!response.ok || !data.success) {
        showNotification(data.message || 'Unable to update wishlist.', 'error');
        return;
    }

    showNotification(data.message || 'Wishlist updated');
    if (window.electroMartNavbar) {
        window.electroMartNavbar.updateCounts();
    }

    const wishlistBtn = document.querySelector(`[data-wishlist-btn-${productId}]`);
    if (wishlistBtn) {
        wishlistBtn.classList.toggle('text-red-500', Boolean(data.inWishlist));
    }
};

document.addEventListener('DOMContentLoaded', () => {
    window.electroMartNavbar = new ElectroMartNavbar();
});
