<!-- Global Search Component -->
<div class="relative w-full">
    <label for="global-search" class="sr-only">Global Search</label>
    <div class="relative w-full">
        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
            <i class="fas fa-search text-muted-foreground hover:text-foreground/70 transition-colors"></i>
        </div>
        <input
            type="text"
            id="global-search"
            placeholder="Search products, orders, users, categories..."
            class="peer block w-full rounded-md border border-input bg-background px-4 py-2 pl-10 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
            autocomplete="off">
    </div>

    <!-- Search Results Dropdown -->
    <div id="search-results" class="absolute z-50 mt-1 w-full max-h-96 rounded-md border border-input bg-background px-2 py-1 text-sm shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none hidden">
        <!-- Loading State -->
        <div id="search-loading" class="flex items-center justify-center py-4 text-sm text-muted-foreground hidden">
            Searching...
        </div>

        <!-- Results Content -->
        <div id="search-content" class="space-y-4">
            <!-- Recent Searches -->
            <div id="recent-searches" class="border-b pb-2">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-sm font-medium text-muted-foreground">Recent searches</h3>
                    <button id="clear-recent" class="text-xs font-medium text-muted-foreground hover:text-foreground/70 transition-colors">Clear</button>
                </div>
                <div id="recent-list" class="flex flex-wrap gap-2"></div>
            </div>

            <!-- Products Section -->
            <div id="products-section" class="border-b pb-2">
                <h3 class="text-sm font-medium text-muted-foreground">Products</h3>
                <div id="products-list" class="space-y-2"></div>
            </div>

            <!-- Orders Section -->
            <div id="orders-section" class="border-b pb-2">
                <h3 class="text-sm font-medium text-muted-foreground">Orders</h3>
                <div id="orders-list" class="space-y-2"></div>
            </div>

            <!-- Users Section -->
            <div id="users-section" class="border-b pb-2">
                <h3 class="text-sm font-medium text-muted-foreground">Users</h3>
                <div id="users-list" class="space-y-2"></div>
            </div>

            <!-- Categories Section -->
            <div id="categories-section">
                <h3 class="text-sm font-medium text-muted-foreground">Categories</h3>
                <div id="categories-list" class="space-y-2"></div>
            </div>
        </div>

        <!-- No Results -->
        <div id="no-results" class="px-4 py-4 text-sm text-muted-foreground text-center hidden">
            No results found. Try a different search.
        </div>
    </div>
</div>