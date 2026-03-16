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
</style>
<div class="st-brands-page pt-5 category-listing-page category">
    <div class="container">
        <div class="d-flex align-items-center mb-3 page-title">
            <h3 class="font-weight-bold text-dark">
                {{ $category->title ?? '' }} {{ trans('lang.stores') }}
            </h3>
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
                                        <i class="fas fa-search text-muted"></i>
                                    </span>
                                </div>
                                <input type="text" class="form-control border-left-0" id="searchInput" placeholder="Search restaurants...">
                            </div>
                        </div>

                        <!-- Sort -->
                        <div class="col-lg-3 col-md-6 mb-2 mb-md-0">
                            <select class="form-control" id="sortSelect">
                                <option value="default">Sort by</option>
                                <option value="rating">Rating (High to Low)</option>
                                <option value="rating_asc">Rating (Low to High)</option>
                                <option value="name">Name (A-Z)</option>
                                <option value="name_desc">Name (Z-A)</option>
                                <option value="reviews">Most Reviews</option>
                            </select>
                        </div>

                        <!-- Quick Filters -->
                        <div class="col-lg-5 col-md-12">
                            <div class="d-flex flex-wrap align-items-center">
                                <div class="form-check form-check-inline mr-3">
                                    <input class="form-check-input" type="checkbox" id="openNowFilter">
                                    <label class="form-check-label small" for="openNowFilter">
                                        <i class="fas fa-clock mr-1"></i>Open Now
                                    </label>
                                </div>
                                <div class="form-check form-check-inline mr-3">
                                    <input class="form-check-input" type="checkbox" id="freeDeliveryFilter">
                                    <label class="form-check-label small" for="freeDeliveryFilter">
                                        <i class="fas fa-truck mr-1"></i>Free Delivery
                                    </label>
                                </div>
                                <div class="form-check form-check-inline mr-3">
                                    <input class="form-check-input" type="checkbox" id="hasDiscountFilter">
                                    <label class="form-check-label small" for="hasDiscountFilter">
                                        <i class="fas fa-percent mr-1"></i>Has Discount
                                    </label>
                                </div>
                                <!-- Hidden for cleaner UI -->
                                <!-- <button class="btn btn-sm btn-outline-primary" id="moreFiltersBtn">
                                    <i class="fa fa-filter mr-1"></i>More Filters
                                </button> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Advanced Filters (Hidden by default for cleaner UI) -->
        <div class="row mb-2" id="advancedFiltersSection" style="display: none;">
            <div class="col-12">
                <div class="bg-white rounded shadow-sm p-1">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-dark small font-weight-bold">
                            <i class="fas fa-sliders-h mr-1"></i>Advanced Filters
                        </span>
                        <button class="btn btn-sm btn-outline-secondary py-0 px-2" id="clearFiltersBtn">
                            <i class="fas fa-times mr-1"></i>Clear All
                        </button>
                    </div>

                    <div class="row">
                        <!-- Rating Filter -->
                        <div class="col-md-3 mb-1">
                            <label class="small text-muted mb-0">Rating Range</label>
                            <div class="d-flex align-items-center mt-1">
                                <input type="number" class="form-control form-control-sm py-0" id="minRating" placeholder="Min" min="0" max="5" step="0.1" style="width: 70px;">
                                <span class="mx-1 text-muted">-</span>
                                <input type="number" class="form-control form-control-sm py-0" id="maxRating" placeholder="Max" min="0" max="5" step="0.1" style="width: 70px;">
                            </div>
                        </div>

                        <!-- Price Range Filter -->
                        <div class="col-md-3 mb-1">
                            <label class="small text-muted mb-0">Price Range</label>
                            <div class="d-flex align-items-center mt-1">
                                <input type="number" class="form-control form-control-sm py-0" id="minPrice" placeholder="Min" min="0" style="width: 80px;">
                                <span class="mx-1 text-muted">-</span>
                                <input type="number" class="form-control form-control-sm py-0" id="maxPrice" placeholder="Max" min="0" style="width: 80px;">
                            </div>
                        </div>

                        <!-- Delivery Time Filter -->
                        <div class="col-md-3 mb-1">
                            <label class="small text-muted mb-0">Delivery Time</label>
                            <select class="form-control form-control-sm py-0 mt-1" id="deliveryTimeFilter">
                                <option value="any">Any Time</option>
                                <option value="fast">Fast (Under 30 min)</option>
                                <option value="medium">Medium (30-60 min)</option>
                                <option value="slow">Slow (Over 60 min)</option>
                            </select>
                        </div>

                        <!-- Active Filters Display -->
                        <div class="col-md-3 mb-1 d-flex align-items-end">
                            <div id="activeFiltersSummary" style="display: none;">
                                <small class="text-info">
                                    <i class="fa fa-info-circle mr-1"></i>
                                    <span id="activeFiltersText"></span>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-3">
                <div id="brand-list"></div>
                <!-- Category Search -->
                <div class="mb-2">
                    <input type="text" class="form-control form-control-sm" id="categorySearch" placeholder="Search categories..." style="font-size: 14px;">
                </div>
                <div id="category-list">
                    <div class="vandor-sidebar">
                        <h3>{{ trans('lang.categories') }}</h3>
                        <ul class="vandorcat-list">
                            <li class="category-item active" data-category-id="{{ $category->id ?? $id }}">
                                <a href="javascript:void(0)">
                                    <div class="category-content">
                                        <span>
                                            <img src="{{ $placeholderImageSrc }}"
                                                 onerror="this.onerror=null;this.src='{{ $placeholderImageSrc }}'">
                                        </span>
                                        {{ $category->title ?? trans('lang.category') }}
                                    </div>
                                </a>
                            </li>
                        </ul>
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
                <div id="store-list"></div>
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
                            <span class="ml-2 text-muted" id="resultsInfo">Showing 0 of 0 restaurants</span>
                        </div>
                        <!-- Load More Button (Mobile friendly) -->
                        <div class="mt-2 d-md-none">
                            <button class="btn btn-outline-primary btn-sm" id="loadMoreBtn" style="display: none;">
                                Load More Restaurants
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <nav aria-label="Restaurant pagination">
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
    // Category and API config from backend
    var categoryId = '{{ $category->id ?? $id }}';
    var apiVendorsUrl = '{{ route('all-restaurants.vendors') }}';
    var placeholderImageSrc = '{{ $placeholderImageSrc }}';

    // Search / filter / pagination state
    var currentVendors = [];
    var searchTerm = '';
    var sortBy = 'default';
    var currentPage = 1;
    var itemsPerPage = 12;
    var totalPages = 1;
    var isOpenNow = false;
    var hasFreeDelivery = false;

    $(document).ready(function () {
        // Initial vendors load for this category
        loadVendorsForCategory(categoryId);

        // Search on Enter
        $('#searchInput').on('keypress', function (e) {
            if (e.which === 13) {
                searchTerm = $(this).val().toLowerCase().trim();
                currentPage = 1;
                renderVendors();
            }
        });

        // Sort
        $('#sortSelect').on('change', function () {
            sortBy = $(this).val();
            currentPage = 1;
            renderVendors();
        });

        // Open now / free delivery filters
        $('#openNowFilter').on('change', function () {
            isOpenNow = $(this).is(':checked');
            currentPage = 1;
            renderVendors();
        });

        $('#freeDeliveryFilter').on('change', function () {
            hasFreeDelivery = $(this).is(':checked');
            currentPage = 1;
            renderVendors();
        });

        // Items per page
        $('#itemsPerPageSelect').on('change', function () {
            itemsPerPage = parseInt($(this).val(), 10) || 12;
            currentPage = 1;
            renderVendors();
        });

        // Pagination click
        $(document).on('click', '.page-link[data-page]', function (e) {
            e.preventDefault();
            var page = parseInt($(this).data('page'), 10);
            if (page && page !== currentPage) {
                currentPage = page;
                renderVendors();
            }
        });
    });

    function loadVendorsForCategory(categoryId) {
        if (typeof user_zone_id === 'undefined' || !user_zone_id) {
            console.log('Zone ID not available, cannot load vendors');
            return;
        }

        $('#store-list').html(
            "<div class='text-center py-3'><div class='spinner-border text-primary' role='status'></div></div>"
        );

        $.get(apiVendorsUrl, {zone_id: user_zone_id, category_id: categoryId})
            .done(function (data) {
                currentVendors = Array.isArray(data) ? data : [];
                currentPage = 1;
                renderVendors();
            })
            .fail(function () {
                $('#store-list').html(
                    "<h5 class='text-center font-weight-bold mt-3'>Error loading restaurants</h5>"
                );
            });
    }

    function renderVendors() {
        var storeList = $('#store-list');
        if (!currentVendors.length) {
            storeList.html("<h5 class='text-center font-weight-bold mt-3'>{{ trans('lang.no_results') }}</h5>");
            $('#resultsInfo').text('Showing 0 of 0 restaurants');
            $('#paginationControls').html('');
            return;
        }

        // Filter by search term
        var filtered = currentVendors.filter(function (v) {
            if (searchTerm) {
                var text = ((v.title || '') + ' ' + (v.location || '') + ' ' + (v.description || '')).toLowerCase();
                if (text.indexOf(searchTerm) === -1) {
                    return false;
                }
            }

            // Open now filter using restaurant-status.js helper if available
            if (isOpenNow && window.restaurantStatusManager) {
                var workingHours = v.workingHours || [];
                var isOpen = typeof v.isOpen !== 'undefined' ? v.isOpen : null;
                if (!window.restaurantStatusManager.isRestaurantOpenNow(workingHours, isOpen)) {
                    return false;
                }
            }

            // Free delivery filter (isSelfDelivery flag when present)
            if (hasFreeDelivery && !v.isSelfDelivery) {
                return false;
            }

            return true;
        });

        // Compute rating from reviews when available
        filtered.forEach(function (v) {
            var rating = 0;
            var reviewsCount = 0;
            if (v.reviewsSum && v.reviewsCount) {
                rating = v.reviewsSum / v.reviewsCount;
                rating = Math.round(rating * 10) / 10;
                reviewsCount = v.reviewsCount;
            } else {
                // Fallback random rating/count similar to old behaviour
                rating = (Math.random() * (5.0 - 4.1) + 4.1).toFixed(1);
                reviewsCount = Math.floor(Math.random() * (25 - 11 + 1)) + 11;
            }
            v._rating = rating;
            v._reviewsCount = reviewsCount;
        });

        // Sort
        filtered.sort(function (a, b) {
            switch (sortBy) {
                case 'rating':
                    return (b._rating || 0) - (a._rating || 0);
                case 'rating_asc':
                    return (a._rating || 0) - (b._rating || 0);
                case 'name':
                    return (a.title || '').localeCompare(b.title || '');
                case 'name_desc':
                    return (b.title || '').localeCompare(a.title || '');
                case 'reviews':
                    return (b._reviewsCount || 0) - (a._reviewsCount || 0);
                default:
                    return 0;
            }
        });

        // Pagination
        totalPages = Math.max(1, Math.ceil(filtered.length / itemsPerPage));
        if (currentPage > totalPages) {
            currentPage = totalPages;
        }

        var startIndex = (currentPage - 1) * itemsPerPage;
        var endIndex = startIndex + itemsPerPage;
        var pageItems = filtered.slice(startIndex, endIndex);

        // Build HTML
        var html = '';
        if (!pageItems.length) {
            html = "<h5 class='text-center font-weight-bold mt-3'>{{ trans('lang.no_results') }}</h5>";
        } else {
            html += "<div class='row'>";
            pageItems.forEach(function (v) {
                var status = 'Closed';
                var statusClass = 'closed';

                if (window.restaurantStatusManager) {
                    var workingHours = v.workingHours || [];
                    var isOpen = typeof v.isOpen !== 'undefined' ? v.isOpen : null;
                    if (window.restaurantStatusManager.isRestaurantOpenNow(workingHours, isOpen)) {
                        status = 'Open';
                        statusClass = 'open';
                    }
                }

                var photo = v.photo || placeholderImageSrc;
                var viewUrl = '/restaurant/' + (v.zone_slug || 'zone') + '/' + (v.restaurant_slug || '');

                html += "<div class='col-md-4 pb-3 product-list'><div class='list-card position-relative'>";
                html += "<div class='list-card-image'>";
                html += "<div class='member-plan position-absolute'><span class='badge badge-dark " + statusClass + "'>" + status + "</span></div>";
                html += "<div class='offer-icon position-absolute free-delivery-" + v.id + "'></div>";
                html += "<a href='" + viewUrl + "'>";
                html += "<img onerror=\"this.onerror=null;this.src='" + placeholderImageSrc + "'\" alt='#' src='" + photo + "' class='img-fluid item-img w-100'>";
                html += "</a></div>";
                html += "<div class='py-2 position-relative'><div class='list-card-body'>";
                html += "<h6 class='mb-1'><a href='" + viewUrl + "' class='text-black'>" + (v.title || '') + "</a></h6>";
                if (v.location) {
                    html += "<h6>" + v.location + "</h6>";
                }
                html += "<div class='star position-relative mt-3'><span class='badge badge-success'><i class='feather-star'></i>" +
                    (v._rating || 0) + " (" + (v._reviewsCount || 0) + ")</span></div>";
                html += "</div></div></div></div>";
            });
            html += "</div>";
        }

        storeList.html(html);

        // Results info
        if (!filtered.length) {
            $('#resultsInfo').text('Showing 0 of 0 restaurants');
        } else {
            $('#resultsInfo').text(
                'Showing ' + (startIndex + 1) + '-' + Math.min(endIndex, filtered.length) +
                ' of ' + filtered.length + ' restaurants'
            );
        }

        // Pagination controls
        updatePaginationControls();
    }

    function updatePaginationControls() {
        var paginationHtml = '';

        if (totalPages <= 1) {
            $('#paginationControls').html('');
            return;
        }

        // Previous
        if (currentPage > 1) {
            paginationHtml += '<li class="page-item">' +
                '<a class="page-link" href="#" data-page="' + (currentPage - 1) + '" aria-label="Previous">' +
                '<span aria-hidden="true">&laquo;</span></a></li>';
        } else {
            paginationHtml += '<li class="page-item disabled">' +
                '<span class="page-link" aria-label="Previous">' +
                '<span aria-hidden="true">&laquo;</span></span></li>';
        }

        var startPage = Math.max(1, currentPage - 2);
        var endPage = Math.min(totalPages, currentPage + 2);

        if (startPage > 1) {
            paginationHtml += '<li class="page-item">' +
                '<a class="page-link" href="#" data-page="1">1</a></li>';
            if (startPage > 2) {
                paginationHtml += '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
        }

        for (var i = startPage; i <= endPage; i++) {
            if (i === currentPage) {
                paginationHtml += '<li class="page-item active"><span class="page-link">' + i + '</span></li>';
            } else {
                paginationHtml += '<li class="page-item">' +
                    '<a class="page-link" href="#" data-page="' + i + '">' + i + '</a></li>';
            }
        }

        if (endPage < totalPages) {
            if (endPage < totalPages - 1) {
                paginationHtml += '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
            paginationHtml += '<li class="page-item">' +
                '<a class="page-link" href="#" data-page="' + totalPages + '">' + totalPages + '</a></li>';
        }

        // Next
        if (currentPage < totalPages) {
            paginationHtml += '<li class="page-item">' +
                '<a class="page-link" href="#" data-page="' + (currentPage + 1) + '" aria-label="Next">' +
                '<span aria-hidden="true">&raquo;</span></a></li>';
        } else {
            paginationHtml += '<li class="page-item disabled">' +
                '<span class="page-link" aria-label="Next">' +
                '<span aria-hidden="true">&raquo;</span></span></li>';
        }

        $('#paginationControls').html(paginationHtml);
    }
</script>
<script src="{{ asset('js/restaurant-status.js') }}"></script>
@include('layouts.nav')
