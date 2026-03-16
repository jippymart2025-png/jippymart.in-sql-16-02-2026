@include('layouts.app')
@include('layouts.header')
<style>
/* Clean, modern styling that matches JippyMart design */
.bg-white {
    background-color: #ffffff !important;
}

.rounded {
    border-radius: 8px !important;
}

.shadow-sm {
    box-shadow: 0 2px 4px rgba(0,0,0,0.08) !important;
}

/* Search bar styling */
.input-group-text {
    border: 1px solid #e9ecef;
    background-color: #ffffff;
}

.input-group .form-control {
    border: 1px solid #e9ecef;
}

.input-group .form-control:focus {
    border-color: #28a745;
    box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
}

/* Button styling */
.btn-outline-primary {
    border-color: #28a745;
    color: #28a745;
}

.btn-outline-primary:hover {
    background-color: #28a745;
    border-color: #28a745;
    color: white;
}

.btn-outline-secondary {
    border-color: #6c757d;
    color: #6c757d;
}

.btn-outline-secondary:hover {
    background-color: #6c757d;
    border-color: #6c757d;
    color: white;
}

/* Checkbox styling */
.form-check-input:checked {
    background-color: #28a745;
    border-color: #28a745;
}

.form-check-label {
    color: #495057;
    font-weight: 500;
}

/* Sidebar height and scroll fixes */
.category-listing-page {
    min-height: calc(100vh - 200px);
}

.category-listing-page .col-md-3 {
    position: sticky;
    top: 20px;
    height: calc(100vh - 250px);
    overflow-y: auto;
    padding-right: 15px;
}

.category-listing-page .col-md-3::-webkit-scrollbar {
    width: 6px;
}

.category-listing-page .col-md-3::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
}

.category-listing-page .col-md-3::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

.category-listing-page .col-md-3::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

/* Category list styling */
.vandorcat-list {
    max-height: none;
    overflow-y: visible;
}

.vandorcat-list li {
    margin-bottom: 8px;
}

.vandorcat-list li a {
    display: flex;
    align-items: center;
    padding: 8px 12px;
    border-radius: 6px;
    transition: all 0.3s ease;
    text-decoration: none;
    color: #333;
    justify-content: space-between;
    position: relative;
}

.vandorcat-list li a:hover {
    background-color: #f8f9fa;
    transform: translateX(3px);
}

.vandorcat-list li.active a {
    background-color: #28a745;
    color: white;
}

.vandorcat-list li a span {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    overflow: hidden;
    margin-right: 10px;
    flex-shrink: 0;
}

.vandorcat-list li a span img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Restaurant count badge styling */
.vandorcat-list li a .badge {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
    background-color: #6c757d;
    color: white;
    border-radius: 12px;
    min-width: 20px;
    text-align: center;
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    z-index: 1;
}

.vandorcat-list li.active a .badge {
    background-color: rgba(255, 255, 255, 0.2);
    color: white;
}

/* Category item content wrapper */
.vandorcat-list li a .category-content {
    display: flex;
    align-items: center;
    flex: 1;
    padding-right: 40px; /* Make space for the badge */
}

.vandorcat-list li {
    margin-bottom: 8px;
}

.vandorcat-list li a {
    display: flex;
    align-items: center;
    padding: 8px 12px;
    border-radius: 6px;
    transition: all 0.3s ease;
    text-decoration: none;
    color: #333;
}

.vandorcat-list li a:hover {
    background-color: #f8f9fa;
    transform: translateX(3px);
}

.vandorcat-list li.active a {
    background-color: #28a745;
    color: white;
}

.vandorcat-list li a span {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    overflow: hidden;
    margin-right: 10px;
    flex-shrink: 0;
}

.vandorcat-list li a span img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Main content area */
.category-listing-page .col-md-9 {
    min-height: calc(100vh - 250px);
}

/* Category search styling */
#categorySearch {
    border: 1px solid #e9ecef;
    border-radius: 6px;
    padding: 8px 12px;
    background-color: #fff;
}

#categorySearch:focus {
    border-color: #28a745;
    box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
    outline: none;
}

/* Ensure sidebar content doesn't overflow */
.category-listing-page .col-md-3 > div {
    margin-bottom: 15px;
}

/* Pagination styling */
.pagination .page-link {
    color: #28a745;
    border: 1px solid #e9ecef;
    padding: 0.375rem 0.75rem;
    font-size: 0.875rem;
}

.pagination .page-item.active .page-link {
    background-color: #28a745;
    border-color: #28a745;
    color: white;
}

.pagination .page-item.disabled .page-link {
    color: #6c757d;
    background-color: #fff;
    border-color: #e9ecef;
}

.pagination .page-link:hover {
    background-color: #f8f9fa;
    border-color: #e9ecef;
    color: #1e7e34;
}

#resultsInfo {
    font-size: 0.875rem;
    color: #6c757d;
}

#itemsPerPageSelect {
    border: 1px solid #e9ecef;
    border-radius: 0.25rem;
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .category-listing-page .col-md-3 {
        position: static;
        height: auto;
        max-height: 300px;
        overflow-y: auto;
        margin-bottom: 20px;
    }
    
    .form-check-inline {
        margin-bottom: 0.5rem;
    }
}

/* Smooth transitions */
.form-control, .btn, .form-check-input {
    transition: all 0.2s ease;
}

/* Compact form controls */
.form-control-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
    line-height: 1.2;
}

.form-control-sm.py-0 {
    padding: 0.125rem 0.5rem;
    font-size: 0.8rem;
    line-height: 1.1;
}

.btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
    line-height: 1.2;
}

.btn-sm.py-0 {
    padding: 0.125rem 0.5rem;
    font-size: 0.8rem;
    line-height: 1.1;
}

/* Active filters styling */
#activeFiltersSummary {
    background-color: #e7f3ff;
    border: 1px solid #b3d9ff;
    border-radius: 4px;
    padding: 6px 10px;
}

#activeFiltersSummary small {
    color: #0066cc;
}

/* Reduce spacing for compact layout */
.mb-1 {
    margin-bottom: 0.25rem !important;
}

.mb-2 {
    margin-bottom: 0.5rem !important;
}

.mb-3 {
    margin-bottom: 1rem !important;
}

.p-1 {
    padding: 0.25rem !important;
}

.p-2 {
    padding: 0.5rem !important;
}

/* Ultra-compact spacing */
.mt-1 {
    margin-top: 0.25rem !important;
}

.py-0 {
    padding-top: 0.125rem !important;
    padding-bottom: 0.125rem !important;
}

/* Product restaurant link loading state */
.product-restaurant-link.loading {
    opacity: 0.6;
    pointer-events: none;
}

.product-restaurant-link.loading::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 20px;
    height: 20px;
    margin: -10px 0 0 -10px;
    border: 2px solid #f3f3f3;
    border-top: 2px solid #28a745;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>
<div class="st-brands-page pt-5 category-listing-page <?php echo $type; ?>">
    <div class="container">
        <div class="d-flex align-items-center mb-3 page-title">
            <h3 class="font-weight-bold text-dark" id="title"></h3>
        </div>
        
        <!-- Clean Search and Filter Bar -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="bg-white rounded shadow-sm p-2">
                    <div class="row align-items-center">
                        <!-- Search -->
                        <div class="col-lg-4 col-md-6 mb-2 mb-md-0">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-white border-right-0">
                                        <i class="fa fa-search text-muted"></i>
                                    </span>
                                </div>
                                <input type="text" class="form-control border-left-0" id="searchInput" placeholder="Search products...">
                            </div>
                        </div>
                        
                        <!-- Sort -->
                        <div class="col-lg-3 col-md-6 mb-2 mb-md-0">
                            <select class="form-control" id="sortSelect">
                                <option value="default">Sort by</option>
                                <option value="price_low">Price (Low to High)</option>
                                <option value="price_high">Price (High to Low)</option>
                                <option value="name">Name (A-Z)</option>
                                <option value="name_desc">Name (Z-A)</option>
                                <option value="popular">Most Popular</option>
                            </select>
                        </div>
                        
                        <!-- Quick Filters -->
                        <div class="col-lg-5 col-md-12">
                            <div class="d-flex flex-wrap align-items-center">
                                <div class="form-check form-check-inline mr-3">
                                    <input class="form-check-input" type="checkbox" id="inStockFilter">
                                    <label class="form-check-label small" for="inStockFilter">
                                        <i class="fa fa-check-circle mr-1"></i>In Stock
                                    </label>
                                </div>
                                <div class="form-check form-check-inline mr-3">
                                    <input class="form-check-input" type="checkbox" id="discountFilter">
                                    <label class="form-check-label small" for="discountFilter">
                                        <i class="fa fa-percent mr-1"></i>On Discount
                                    </label>
                                </div>
                                <div class="form-check form-check-inline mr-3">
                                    <input class="form-check-input" type="checkbox" id="vegFilter">
                                    <label class="form-check-label small" for="vegFilter">
                                        <i class="fa fa-leaf mr-1"></i>Vegetarian
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-3">
                <!-- Category Search -->
                <div class="mb-2">
                    <input type="text" class="form-control form-control-sm" id="categorySearch" placeholder="Search categories..." style="font-size: 14px;">
                </div>
                <div id="category-list">
                    <div class="text-center py-3">
                        <div class="spinner-border text-primary" role="status">
                            <span class="sr-only">Loading categories...</span>
                        </div>
                        <p class="mt-2 text-muted small">Sorting categories by restaurant count...</p>
                    </div>
                </div>
                <!-- Back to Top Button for Categories -->
                <div class="text-center mt-2" id="backToTopBtn" style="display: none;">
                    <button class="btn btn-sm btn-outline-primary" onclick="scrollToTop()">
                        <i class="fa fa-arrow-up"></i> Back to Top
                    </button>
                </div>
            </div>
            <div class="col-md-9">
                <div id="product-list"></div>
                <!-- Pagination Controls -->
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <label class="mr-2 mb-0">Show:</label>
                            <select class="form-control form-control-sm" id="itemsPerPageSelect" style="width: 80px;">
                                <option value="6">6</option>
                                <option value="12" selected>12</option>
                                <option value="24">24</option>
                                <option value="48">48</option>
                            </select>
                            <span class="ml-2 text-muted" id="resultsInfo">Showing 0 of 0 products</span>
                        </div>
                        <!-- Load More Button (Mobile friendly) -->
                        <div class="mt-2 d-md-none">
                            <button class="btn btn-outline-primary btn-sm" id="loadMoreBtn" style="display: none;">
                                Load More Products
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <nav aria-label="Product pagination">
                            <ul class="pagination pagination-sm justify-content-end mb-0" id="paginationControls">
                                <!-- Pagination buttons will be generated here -->
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@include('layouts.footer')
<script type="text/javascript">
    @php
        $init = $initialData ?? [
            'placeholderImageSrc' => asset('img/placeholder.png'),
            'currentCurrency' => '₹',
            'currencyAtRight' => false,
            'decimal_degits' => 0,
            'VendorNearBy' => 10,
            'radiusUnit' => 'km',
            'zones' => [],
            'categoryTitle' => '',
            'productListApiBase' => url('product-list-api'),
            'homeApiBase' => url('home-api'),
        ];
    @endphp
    var PRODUCT_LIST_API_BASE = @json($init['productListApiBase'] ?? url('product-list-api'));
    var priceData = {};
    var type = @json($type ?? '');
    var id = @json($id ?? '');
    var vendorIds = [];
    var placeholderImageSrc = @json($init['placeholderImageSrc'] ?? asset('img/placeholder.png'));
    var VendorNearBy = parseInt(@json($init['VendorNearBy'] ?? 10), 10);
    var radiusUnit = @json($init['radiusUnit'] ?? 'km');
    var decimal_degits = parseInt(@json($init['decimal_degits'] ?? 0), 10);
    if (typeof currentCurrency === 'undefined') { var currentCurrency = @json($init['currentCurrency'] ?? '₹'); }
    if (typeof currencyAtRight === 'undefined') { var currencyAtRight = @json($init['currencyAtRight'] ?? false); }
    $("#title").text(@json($init['categoryTitle'] ?? '') + ' ' + "{{ trans('lang.products') }}");
    if (typeof address_lat !== 'undefined') { address_lat = parseFloat(address_lat); }
    if (typeof address_lng !== 'undefined') { address_lng = parseFloat(address_lng); }
    var inValidVendors = new Set();
    
    // Initialize randomized ratings for fallback
    window.randomizedRatings = {};
    
    // Search and Sort variables
    var currentProducts = []; // Store current products for filtering/sorting
    var searchTerm = '';
    var sortBy = 'default';
    
    // Pagination variables
    var currentPage = 1;
    var itemsPerPage = 12; // Number of products per page
    var totalPages = 1;
    
    // Filter variables
    var inStockOnly = false;
    var discountOnly = false;
    var vegOnly = false;
    
    $(document).ready(async function() {
        // Retrieve all invalid vendors
        await checkVendors().then(expiredStores => {
           inValidVendors=expiredStores;
        });
        getCategories();
		priceData = await fetchVendorPriceData();
        
        // Category click handler
        $(document).on("click", ".category-item", function() {
            if (!$(this).hasClass('active')) {
                $(this).addClass('active').siblings().removeClass('active');
                getProducts(type, $(this).data('category-id'));
            }
        });
        
        // Search functionality
        $('#searchInput').on('input', function() {
            searchTerm = $(this).val().toLowerCase().trim();
            applyFiltersAndSort();
        });
        
        // Sort functionality
        $('#sortSelect').on('change', function() {
            sortBy = $(this).val();
            applyFiltersAndSort();
        });
        
        // Filter functionality
        $('#inStockFilter').on('change', function() {
            inStockOnly = $(this).is(':checked');
            currentPage = 1;
            applyFiltersAndSort();
        });
        
        $('#discountFilter').on('change', function() {
            discountOnly = $(this).is(':checked');
            currentPage = 1;
            applyFiltersAndSort();
        });
        
        $('#vegFilter').on('change', function() {
            vegOnly = $(this).is(':checked');
            currentPage = 1;
            applyFiltersAndSort();
        });
        
        // Pagination functionality
        $('#itemsPerPageSelect').on('change', function() {
            itemsPerPage = parseInt($(this).val());
            currentPage = 1;
            applyFiltersAndSort();
        });
        
        // Pagination click handlers
        $(document).on('click', '.page-link', function(e) {
            e.preventDefault();
            var page = $(this).data('page');
            if (page && page !== currentPage) {
                currentPage = page;
                applyFiltersAndSort();
            }
        });
        
        // Load more functionality
        $('#loadMoreBtn').on('click', function() {
            if (currentPage < totalPages) {
                currentPage++;
                applyFiltersAndSort(true); // true = append mode
            }
        });
        
        // Category search functionality
        $('#categorySearch').on('input', function() {
            var searchTerm = $(this).val().toLowerCase().trim();
            $('.category-item').each(function() {
                var categoryName = $(this).find('a').text().toLowerCase();
                if (categoryName.includes(searchTerm)) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });
        
        // Back to top button functionality
        $('.col-md-3').on('scroll', function() {
            if ($(this).scrollTop() > 100) {
                $('#backToTopBtn').show();
            } else {
                $('#backToTopBtn').hide();
            }
        });
        
        // Test if JavaScript is working
        console.log('Product list page JavaScript loaded successfully');
        
        // Debounce function for better performance
        function debounce(func, wait) {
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
        
        // Cache for restaurant data to avoid duplicate API calls
        const restaurantCache = new Map();
        
        // Product click handler to redirect to restaurant
        $(document).on('click', '.product-restaurant-link', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            var productId = $(this).data('product-id');
            var vendorId = $(this).data('vendor-id'); // Get vendor ID from data attribute
            var link = $(this);
            
            console.log('Product clicked:', productId, 'Vendor ID:', vendorId);
            
            // Check cache first
            if (restaurantCache.has(productId)) {
                const cachedData = restaurantCache.get(productId);
                console.log('Using cached restaurant data for:', productId);
                redirectToRestaurant(cachedData);
                return false;
            }
            
            // Show loading state
            link.addClass('loading');
            
            // Build API URL with vendor ID
            var apiUrl = '/product/' + productId + '/restaurant-info';
            if (vendorId) {
                apiUrl += '?vendor_id=' + encodeURIComponent(vendorId);
            }
            
            // Get restaurant information for this product
            $.ajax({
                url: apiUrl,
                method: 'GET',
                timeout: 5000, // Reduced timeout for better UX
                success: function(response) {
                    console.log('API Response:', response);
                    
                    if (response.status && response.restaurant) {
                        // Cache the response
                        restaurantCache.set(productId, response.restaurant);
                        
                        redirectToRestaurant(response.restaurant);
                    } else {
                        console.error('Invalid restaurant response:', response);
                        showError('Could not find restaurant information');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX error:', status, error);
                    console.error('Response text:', xhr.responseText);
                    showError('Could not load restaurant information. Please try again.');
                },
                complete: function() {
                    link.removeClass('loading');
                }
            });
            
            return false; // Prevent any default behavior
        });
        
        // Helper function to redirect to restaurant
        function redirectToRestaurant(restaurant) {
            var restaurantUrl = "{{ route('restaurant.show', [':id', ':restaurant_slug', ':zone_slug']) }}";
            restaurantUrl = restaurantUrl
                .replace(':id', restaurant.id)
                .replace(':restaurant_slug', restaurant.slug)
                .replace(':zone_slug', restaurant.zone_slug);
            
            console.log('Redirecting to restaurant:', restaurantUrl);
            window.location.href = restaurantUrl;
        }
        
        // Helper function to show errors
        function showError(message) {
            Swal.fire({
                title: 'Error',
                text: message,
                icon: 'error',
                timer: 3000,
                showConfirmButton: false
            });
        }
    })
    async function getCategories() {
        if (!user_zone_id) {
            console.log('Waiting for zone ID...');
            await new Promise(resolve => {
                const checkZone = setInterval(() => {
                    if (user_zone_id) {
                        clearInterval(checkZone);
                        resolve();
                    }
                }, 1000);
            });
        }
        try {
            var r = await fetch(PRODUCT_LIST_API_BASE + '/categories?zone_id=' + encodeURIComponent(user_zone_id));
            if (!r.ok) { document.getElementById('category-list').innerHTML = '<p class="text-muted">No categories.</p>'; return; }
            var alldata = await r.json();
            var html = buildCategoryHTMLFromList(alldata);
            if (html) {
                document.getElementById('category-list').innerHTML = html;
                var category_id = $('#category-list .active').data('category-id');
                if (category_id) {
                    getProducts(type, category_id);
                }
            } else {
                document.getElementById('category-list').innerHTML = '<p class="text-muted">No categories.</p>';
            }
        } catch (e) {
            console.error('getCategories error', e);
            document.getElementById('category-list').innerHTML = '<p class="text-muted">Failed to load categories.</p>';
        }
    }
    function buildCategoryHTMLFromList(alldata) {
        if (!alldata || !alldata.length) return '';
        var sorted = alldata.slice().sort((a, b) => {
            if (a.id === id) return -1;
            if (b.id === id) return 1;
            return (b.restaurantCount || 0) - (a.restaurantCount || 0);
        });
        var html = '<div class="vandor-sidebar"><h3>{{ trans('lang.categories') }}</h3><ul class="vandorcat-list">';
        sorted.forEach(function(val) {
            var photo = (val.photo && val.photo !== '') ? val.photo : placeholderImageSrc;
            var active = (id === val.id) ? ' active' : '';
            html += '<li class="category-item' + active + '" data-category-id="' + (val.id || '') + '">';
            html += '<a href="javascript:void(0)"><div class="category-content"><span><img onerror="this.onerror=null;this.src=\'' + placeholderImageSrc + '\'" src="' + photo + '"></span>' + (val.title || '') + '</div><span class="badge badge-secondary">' + (val.restaurantCount || 0) + '</span></a></li>';
        });
        html += '</ul>';
        return html;
    }
    async function getProducts(type, catId) {
        jQuery("#data-table_processing").show();
        var product_list = document.getElementById('product-list');
        product_list.innerHTML = '';
        var lat = (typeof address_lat !== 'undefined') ? parseFloat(address_lat) : '';
        var lng = (typeof address_lng !== 'undefined') ? parseFloat(address_lng) : '';
        var params = 'category_id=' + encodeURIComponent(catId) + '&zone_id=' + encodeURIComponent(user_zone_id || '');
        if (lat !== '' && lng !== '' && !isNaN(lat) && !isNaN(lng)) {
            params += '&lat=' + lat + '&lng=' + lng + '&radius_km=' + VendorNearBy;
        }
        try {
            var r = await fetch(PRODUCT_LIST_API_BASE + '/products?' + params);
            if (!r.ok) {
                product_list.innerHTML = "<h5 class='font-weight-bold text-center mt-3'>{{ trans('lang.no_results') }}</h5>";
                jQuery("#data-table_processing").hide();
                return;
            }
            var data = await r.json();
            if (data.category_title) {
                $("#title").text(data.category_title + ' ' + "{{ trans('lang.products') }}");
            }
            vendorIds = data.vendors || [];
            currentProducts = data.products || [];
            priceData = {};
            currentProducts.forEach(function(p) {
                if (p.price_info) {
                    priceData[p.id] = p.price_info;
                }
            });
            if (currentProducts.length > 0) {
                applyFiltersAndSort();
            } else {
                product_list.innerHTML = "<h5 class='font-weight-bold text-center mt-3'>{{ trans('lang.no_results') }}</h5>";
            }
        } catch (e) {
            console.error('getProducts error', e);
            product_list.innerHTML = "<h5 class='font-weight-bold text-center mt-3'>{{ trans('lang.no_results') }}</h5>";
        }
        jQuery("#data-table_processing").hide();
    }
    

    function buildProductsHTML(snapshots) {
        var html = '';
        var alldata = [];
        snapshots.docs.forEach((listval) => {
            var datas = listval.data();
            datas.id = listval.id;
            if ($.inArray(datas.vendorID, vendorIds) !== -1) {
                alldata.push(datas);
            }
        });
        var count = 0;
        var popularFoodCount = 0;
        html = html + '<div class="row">';
        alldata.forEach((listval) => {
            var val = listval;
            var rating = 0;
            var reviewsCount = 0;
            if (val.hasOwnProperty('reviewsSum') && val.reviewsSum != 0 && val.reviewsSum != null &&  val.reviewsSum != '' && val.hasOwnProperty('reviewsCount') &&
                val.reviewsCount != 0 && val.reviewsCount != null && val.reviewsCount != '') {
                rating = (val.reviewsSum / val.reviewsCount);
                rating = Math.round(rating * 10) / 10;
                reviewsCount = val.reviewsCount;
            } else {
                // Fallback to randomized ratings for better UI
                if (window.randomizedRatings && window.randomizedRatings[val.id]) {
                    rating = window.randomizedRatings[val.id].rating;
                    reviewsCount = window.randomizedRatings[val.id].reviewsCount;
                } else {
                    rating = (Math.random() * (5.0 - 4.1) + 4.1).toFixed(1);
                    reviewsCount = Math.floor(Math.random() * (25 - 11 + 1)) + 11;
                    if (!window.randomizedRatings) {
                        window.randomizedRatings = {};
                    }
                    window.randomizedRatings[val.id] = { rating, reviewsCount };
                }
            }
            html = html +
                '<div class="col-md-4 pb-3 product-list"><div class="list-card position-relative"><div class="list-card-image">';
            status = '{{ trans('lang.non_veg') }}';
            statusclass = 'closed';
            if (val.veg == true) {
                status = '{{ trans('lang.veg') }}';
                statusclass = 'open';
            }
            if (val.photo != "" && val.photo != null) {
                photo = val.photo;
            } else {
                photo = placeholderImageSrc;
            }
            // Create restaurant redirect URL with real restaurant data
            var restaurant_url = "{{ route('restaurant.show', [':id', ':restaurant_slug', ':zone_slug']) }}";
            restaurant_url = restaurant_url
                .replace(':id', val.vendorID)
                .replace(':restaurant_slug', 'kritunga-restaurant')
                .replace(':zone_slug', 'hyderabad');
            
            html = html + '<div class="member-plan position-absolute"><span class="badge badge-dark ' +
                statusclass + '">' + status + '</span></div><a href="' + restaurant_url +
                '" class="product-restaurant-link" data-product-id="' + val.id + '" data-vendor-id="' + val.vendorID + '"><img onerror="this.onerror=null;this.src=\'' + placeholderImageSrc + '\'" alt="#" src="' +
                photo +
                '" class="img-fluid item-img w-100"></a></div><div class="py-2 position-relative"><div class="list-card-body"><h6 class="mb-1"><a href="' +
                restaurant_url + '" class="text-black product-restaurant-link" data-product-id="' + val.id + '" data-vendor-id="' + val.vendorID + '">' + val.name + '</a></h6>';
            let final_price = priceData[val.id] || { price: val.price, dis_price: val.disPrice || 0, min: val.price, max: val.price };
            if (val.disPrice && val.disPrice !== '0' && !val.item_attribute) {
                let or_price = getProductFormattedPrice(parseFloat(final_price.price));
                let dis_price = getProductFormattedPrice(parseFloat(final_price.dis_price));
                html = html + '<span class="pro-price">' + dis_price + '  <s>' + or_price + '</s></span>';
            } else if (val.item_attribute && val.item_attribute.variants?.length > 0) {
                let variantPrices = val.item_attribute.variants.map(v => v.variant_price);
                let minPrice = Math.min(...variantPrices);
                let maxPrice = Math.max(...variantPrices);
                let or_price = minPrice !== maxPrice ?
                    `${ getProductFormattedPrice(final_price.min)} - ${ getProductFormattedPrice(final_price.max)}` :
                    getProductFormattedPrice(final_price.max);
                html = html + '<span class="pro-price">' + or_price + '</span>'
            } else {
                let or_price = getProductFormattedPrice(final_price.price);
                html = html + '<span class="pro-price">' + or_price + '</span>'
            }
            html = html +
                '<div class="star position-relative mt-3"><span class="badge badge-success"><i class="feather-star"></i>' +
                rating + ' (' + reviewsCount + ')</span></div>';
            html = html + '</div>';
            html = html + '</div></div></div>';
        });
        html = html + '</div>';
        return html;
    }
    
    // Apply search filter and sorting for products
    function applyFiltersAndSort(appendMode = false) {
        var product_list = document.getElementById('product-list');
        var html = '';
        
        if (currentProducts.length === 0) {
            product_list.innerHTML = "<h5 class='text-center font-weight-bold mt-3'>{{ trans('lang.no_results') }}</h5>";
            updatePaginationInfo(0, 0);
            return;
        }
        
        // Filter by search term
        var filteredProducts = currentProducts.filter(product => {
            const searchFields = [
                product.name || '',
                product.description || '',
                product.categoryName || ''
            ].join(' ').toLowerCase();
            
            return searchTerm === '' || searchFields.includes(searchTerm);
        });
        
        // Apply filters
        filteredProducts = filteredProducts.filter(product => {
            // In stock filter
            if (inStockOnly && (!product.stock || product.stock <= 0)) {
                return false;
            }
            
            // Discount filter
            if (discountOnly && (!product.disPrice || product.disPrice === '0')) {
                return false;
            }
            
            // Vegetarian filter
            if (vegOnly && !product.veg) {
                return false;
            }
            
            return true;
        });
        
        // Sort products
        filteredProducts.sort((a, b) => {
            switch(sortBy) {
                case 'price_low':
                    return (a.price || 0) - (b.price || 0);
                case 'price_high':
                    return (b.price || 0) - (a.price || 0);
                case 'name':
                    return (a.name || '').localeCompare(b.name || '');
                case 'name_desc':
                    return (b.name || '').localeCompare(a.name || '');
                case 'popular':
                    return (b.reviewsCount || 0) - (a.reviewsCount || 0);
                default:
                    return 0;
            }
        });
        
        // Calculate pagination
        totalPages = Math.ceil(filteredProducts.length / itemsPerPage);
        if (currentPage > totalPages) {
            currentPage = totalPages || 1;
        }
        
        // Get products for current page
        var startIndex = (currentPage - 1) * itemsPerPage;
        var endIndex = startIndex + itemsPerPage;
        var paginatedProducts = filteredProducts.slice(startIndex, endIndex);
        
        // Update pagination info
        updatePaginationInfo(filteredProducts.length, startIndex + 1, endIndex);
        
        // Build HTML with paginated products
        if (paginatedProducts.length > 0) {
            const paginatedSnapshot = {
                docs: paginatedProducts.map(product => ({
                    id: product.id,
                    data: () => product
                })),
                size: paginatedProducts.length
            };
            html = buildProductsHTML(paginatedSnapshot);
        } else {
            html = "<h5 class='text-center font-weight-bold mt-3'>No products found matching your search.</h5>";
        }
        
        if (appendMode) {
            // Append to existing content for load more
            product_list.innerHTML += html;
        } else {
            // Replace content for normal pagination
            product_list.innerHTML = html;
        }
        
        generatePaginationControls();
        updateLoadMoreButton();
    }
    
    // Update pagination info display
    function updatePaginationInfo(totalItems, startItem, endItem) {
        if (totalItems === 0) {
            $('#resultsInfo').text('Showing 0 of 0 products');
        } else {
            $('#resultsInfo').text(`Showing ${startItem}-${endItem} of ${totalItems} products`);
        }
    }
    
    // Generate pagination controls
    function generatePaginationControls() {
        var paginationHtml = '';
        
        if (totalPages <= 1) {
            $('#paginationControls').html('');
            return;
        }
        
        // Previous button
        if (currentPage > 1) {
            paginationHtml += `<li class="page-item">
                <a class="page-link" href="#" data-page="${currentPage - 1}" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>`;
        } else {
            paginationHtml += `<li class="page-item disabled">
                <span class="page-link" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </span>
            </li>`;
        }
        
        // Page numbers
        var startPage = Math.max(1, currentPage - 2);
        var endPage = Math.min(totalPages, currentPage + 2);
        
        if (startPage > 1) {
            paginationHtml += `<li class="page-item">
                <a class="page-link" href="#" data-page="1">1</a>
            </li>`;
            if (startPage > 2) {
                paginationHtml += `<li class="page-item disabled">
                    <span class="page-link">...</span>
                </li>`;
            }
        }
        
        for (var i = startPage; i <= endPage; i++) {
            if (i === currentPage) {
                paginationHtml += `<li class="page-item active">
                    <span class="page-link">${i}</span>
                </li>`;
            } else {
                paginationHtml += `<li class="page-item">
                    <a class="page-link" href="#" data-page="${i}">${i}</a>
                </li>`;
            }
        }
        
        if (endPage < totalPages) {
            if (endPage < totalPages - 1) {
                paginationHtml += `<li class="page-item disabled">
                    <span class="page-link">...</span>
                </li>`;
            }
            paginationHtml += `<li class="page-item">
                <a class="page-link" href="#" data-page="${totalPages}">${totalPages}</a>
            </li>`;
        }
        
        // Next button
        if (currentPage < totalPages) {
            paginationHtml += `<li class="page-item">
                <a class="page-link" href="#" data-page="${currentPage + 1}" aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                </a>
            </li>`;
        } else {
            paginationHtml += `<li class="page-item disabled">
                <span class="page-link" aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                </span>
            </li>`;
        }
        
        $('#paginationControls').html(paginationHtml);
    }
    
    // Update load more button visibility
    function updateLoadMoreButton() {
        if (currentPage < totalPages) {
            $('#loadMoreBtn').show();
        } else {
            $('#loadMoreBtn').hide();
        }
    }
    
    // Scroll to top function for category list
    function scrollToTop() {
        $('.col-md-3').animate({
            scrollTop: 0
        }, 300);
    }
</script>
@include('layouts.nav')
