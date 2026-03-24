@include('layouts.app')
@include('layouts.header')

<style>
/* Restaurant page: mobile-first responsive – same content on all devices */
.restaurant-page-wrap { overflow-x: hidden; max-width: 100%; }
@media (max-width: 767px) {
    .restaurant-page-wrap .restaurant-main { padding-left: 1rem; padding-right: 1rem; padding-top: 1rem; padding-bottom: 1.5rem; }
    .restaurant-page-wrap .restaurant-info-card { padding: 1.25rem 1rem 1.25rem 1rem; min-height: auto; }
    .restaurant-page-wrap .restaurant-fav-pos { top: 0.75rem; right: 0.75rem; }
    .restaurant-page-wrap #breadcrumb-nav { flex-wrap: wrap; gap: 0.25rem; font-size: 0.8125rem; padding: 0.5rem 0.75rem; }
    .restaurant-page-wrap .restaurant-info-row { flex-wrap: wrap; gap: 0.5rem; }
    .restaurant-page-wrap .restaurant-deals-header { flex-wrap: wrap; gap: 0.75rem; }
    .restaurant-page-wrap .restaurant-menu-toolbar { flex-direction: column; align-items: stretch; gap: 0.75rem; }
    .restaurant-page-wrap .restaurant-menu-search { width: 100% !important; max-width: 100%; }
    .restaurant-page-wrap .restaurant-filters { flex-wrap: wrap; gap: 0.5rem; }
    .restaurant-page-wrap .menu-product-row { flex-wrap: wrap; gap: 0.75rem; }
    .restaurant-page-wrap .menu-product-row .flex-1 { min-width: 0; }
    .restaurant-page-wrap .menu-product-row .flex-shrink-0 { display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap; }
    .restaurant-page-wrap .cart-modal-box { margin: 0.5rem; max-height: calc(100vh - 1rem); padding: 1rem; width: calc(100% - 1rem); }
    .restaurant-page-wrap #view-cart-btn { bottom: max(1rem, env(safe-area-inset-bottom)); right: max(1rem, env(safe-area-inset-right)); padding: 0.75rem 1rem; font-size: 0.9375rem; }
}
@media (min-width: 768px) {
    .restaurant-page-wrap .restaurant-main { padding-left: 2rem; padding-right: 2rem; }
}
@media (min-width: 1024px) {
    .restaurant-page-wrap .restaurant-main { padding-left: 4rem; padding-right: 4rem; }
}
/* Deals horizontal scroll – no horizontal page overflow */
.restaurant-page-wrap #dynamic-coupons { -webkit-overflow-scrolling: touch; }
.restaurant-page-wrap .menu-product-row img { max-width: 100%; height: auto; }
/* Touch-friendly tap targets on mobile */
@media (max-width: 767px) {
    .restaurant-page-wrap .menu-product-row .btn { min-height: 44px; padding-left: 1rem; padding-right: 1rem; }
    .restaurant-page-wrap .restaurant-fav-pos button { min-width: 44px; min-height: 44px; }
}
</style>

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script src="{{ asset('js/restaurant-status.js') }}"></script>

@php
    /** @var \App\Models\Vendor|null $vendor */
    $vendor = $vendor ?? null;
    $categories = $categories ?? collect();
    $products = $products ?? collect();

    $rating = null;
    $reviewsCount = null;
    if ($vendor && $vendor->reviewsCount && $vendor->reviewsSum) {
        $rating = round($vendor->reviewsSum / max(1, $vendor->reviewsCount), 1);
        $reviewsCount = $vendor->reviewsCount;
    }
@endphp

<!-- Main Content Container (do NOT wrap header) – same content on mobile and desktop -->
<div class="restaurant-page-wrap max-w-4xl mx-auto bg-white text-gray-800 font-sans">
    <div class="restaurant-main px-4 md:px-8 lg:px-16 py-6">
    <!-- Bread crumbs -->
     <div class="max-w-4xl mx-auto px-2">
    <nav class="flex w-fit items-center flex-wrap gap-x-2 gap-y-1 text-sm font-medium text-gray-500 mb-6 bg-gray-50 rounded-lg px-4 py-3 shadow-sm border border-gray-100" id="breadcrumb-nav" aria-label="Breadcrumb">
        <a href="/" class="hover:text-green-600 transition-colors flex items-center gap-1">
            <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6"/></svg>
            Home
        </a>
        <span class="text-gray-400">/</span>
        <span id="zone-name" class="hover:text-green-600 transition-colors">
            {{ $vendor->zone_slug ?? $vendor->location ?? '' }}
        </span>
        <span class="text-gray-400">/</span>
        <span class="text-black font-semibold" id="restaurant-title">
            {{ $vendor->title ?? 'Restaurant' }}
        </span>
    </nav>
     </div>
    <!-- Content Container -->
    <div class="max-w-4xl mx-auto">
        <!-- Title -->
        <h1 class="text-xl sm:text-2xl font-semibold mb-4" id="restaurant-title-heading">
            {{ $vendor->title ?? 'Restaurant' }}
        </h1>
        <!-- Info Card -->
        <div class="restaurant-info-card relative bg-white rounded-2xl md:rounded-[2.5rem] shadow-xl border-0 mb-10 p-6 md:p-8 flex flex-col min-h-[160px] md:min-h-[180px] justify-center" style="box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.10);">
            <!-- Favorite Heart Button -->
            <div class="restaurant-fav-pos absolute top-4 right-4 md:top-6 md:right-8 z-10">
                <?php if (Auth::check()) : ?>
                <button id="restaurant-favorite-btn" class="restaurant-favorite-btn p-1.5 bg-white rounded-full shadow hover:shadow-lg transition-all duration-300 hover:scale-110 focus:outline-none">
                    <!-- Outlined Heart (not favorite) -->
                    <svg id="favorite-heart-outline" class="w-4 h-4 text-gray-400 transition-colors duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M12 21C12 21 4 13.5 4 8.5C4 5.42 6.42 3 9.5 3C11.24 3 12.91 3.81 14 5.08C15.09 3.81 16.76 3 18.5 3C21.58 3 24 5.42 24 8.5C24 13.5 16 21 16 21H12Z"/>
                    </svg>
                    <!-- Solid Heart (favorite) -->
                    <svg id="favorite-heart-solid" class="w-4 h-4 text-red-500 transition-colors duration-200 hidden" fill="currentColor" viewBox="0 0 24 24">
                      <path d="M12 21C12 21 4 13.5 4 8.5C4 5.42 6.42 3 9.5 3C11.24 3 12.91 3.81 14 5.08C15.09 3.81 16.76 3 18.5 3C21.58 3 24 5.42 24 8.5C24 13.5 16 21 16 21H12Z"/>
                    </svg>
                </button>
                <?php else : ?>
                <button id="restaurant-favorite-login" class="restaurant-favorite-btn p-2 bg-white rounded-full shadow hover:shadow-lg transition-all duration-300 hover:scale-110 focus:outline-none">
                    <svg class="w-7 h-7 text-gray-400 transition-colors duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M12 21C12 21 4 13.5 4 8.5C4 5.42 6.42 3 9.5 3C11.24 3 12.91 3.81 14 5.08C15.09 3.81 16.76 3 18.5 3C21.58 3 24 5.42 24 8.5C24 13.5 16 21 16 21H12Z"/>
                    </svg>
                </button>
                <?php endif; ?>
            </div>
            <div class="flex flex-col gap-2">
                <div class="restaurant-info-row flex items-center flex-wrap gap-2 md:gap-3 mb-1">
                    <span class="flex items-center gap-1 text-green-600 font-bold text-lg">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.967a1 1 0 00.95.69h4.18c.969 0 1.371 1.24.588 1.81l-3.388 2.46a1 1 0 00-.364 1.118l1.287 3.966c.3.922-.755 1.688-1.54 1.118l-3.388-2.46a1 1 0 00-1.175 0l-3.388 2.46c-.784.57-1.838-.196-1.54-1.118l1.287-3.966a1 1 0 00-.364-1.118L2.045 9.394c-.783-.57-.38-1.81.588-1.81h4.18a1 1 0 00.95-.69l1.286-3.967z"/></svg>
                        <span id="restaurant-rating">
                            {{ $rating !== null ? number_format($rating, 1) : '--' }}
                        </span>
                    </span>
                    <span class="font-semibold text-lg text-gray-900" id="restaurant-ratings-count">
                        ({{ $reviewsCount !== null ? $reviewsCount : 0 }} ratings)
                    </span>
                    <!-- <span class="mx-2 text-gray-300 text-xl">•</span> -->
                    <!-- <span class="font-semibold text-lg text-gray-900" id="restaurant-price-for-two">
                        @if($vendor && $vendor->restaurantCost)
                            ₹{{ $vendor->restaurantCost }} for two
                        @else
                            ₹-- for two
                        @endif
                    </span> -->
                </div>
                <!-- Cuisines and Categories Row -->
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    @php
                        $cuisineTitle = $vendor->cuisineTitle ?? '';
                        $categoryTitle = $vendor->categoryTitle ?? '';
                    @endphp
                    <span id="restaurant-cuisine" class="text-green-700 font-semibold">
                        {{ $cuisineTitle }}
                    </span>
                    <span id="restaurant-cuisine-sep" class="text-gray-400">
                        {{ $cuisineTitle && $categoryTitle ? ', ' : '' }}
                    </span>
                    <span id="restaurant-category" class="text-orange-600 font-semibold">
                        {{ $categoryTitle }}
                    </span>
                </div>
                <div class="flex flex-col gap-2 mt-2">
                    <div class="flex items-center gap-2 text-gray-700 text-base">
                        <span class="inline-block w-3 h-3 bg-gray-300 rounded-full"></span>
                        <span class="font-bold">Outlet</span>
                        <span class="text-gray-400 ml-1" id="restaurant-location">
                            {{ $vendor->location ?? '-' }}
                        </span>
                    </div>
                    <div class="flex items-center gap-2 text-gray-700 text-base">
                        <span class="inline-block w-3 h-3 bg-gray-300 rounded-full"></span>
                        <span class="font-bold">20–25 mins</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Deals Section -->
        @if(isset($coupons) && $coupons->count())
            <div class="mb-10"
                 x-data="{
                    scrollDeals() {
                        const el = this.$refs.scrollDeals;
                        if (!el) return;
                        el.scrollBy({ left: 320, behavior: 'smooth' });
                    },
                    scrollDealsLeft() {
                        const el = this.$refs.scrollDeals;
                        if (!el) return;
                        el.scrollBy({ left: -320, behavior: 'smooth' });
                    }
                 }">
                <div class="restaurant-deals-header flex items-center justify-between flex-wrap gap-2 mb-4">
                    <h2 class="text-lg sm:text-xl md:text-2xl font-semibold flex items-center gap-2">
                        <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3"/><circle cx="12" cy="12" r="10"/></svg>
                        <span>Deals for you</span>
                    </h2>
                    <span class="space-x-2 flex items-center">
                        <button @click="scrollDealsLeft" class="w-9 h-9 flex items-center justify-center rounded-full bg-gray-200 hover:bg-gray-300 shadow transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                        </button>
                        <button @click="scrollDeals" class="w-9 h-9 flex items-center justify-center rounded-full bg-gray-200 hover:bg-gray-300 shadow transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </span>
                </div>
                <!-- Coupons -->
                <div x-ref="scrollDeals" class="flex overflow-x-auto space-x-6 pb-2 scroll-smooth" id="dynamic-coupons">
                    @foreach($coupons as $coupon)
                        @php
                            $expiresAt = $coupon->expiresAt ? (\Carbon\Carbon::parse($coupon->expiresAt)) : null;
                            $date = $expiresAt ? $expiresAt->toFormattedDateString() : 'No expiry';
                            $time = $expiresAt ? $expiresAt->format('h:i A') : '';
                            $dt = strtolower($coupon->discountType ?? 'percent');
                            $priceVal = ($dt === 'percent' || $dt === 'percentage')
                                ? ($coupon->discount . '% OFF')
                                : ('₹' . $coupon->discount . ' OFF');
                        @endphp
                        <div class="min-w-[240px] sm:min-w-[260px] max-w-[calc(100vw-2rem)] sm:max-w-xs bg-white rounded-xl sm:rounded-2xl shadow-md border border-gray-100 flex-shrink-0">
                            <div class="px-4 py-3 border-b border-dashed border-gray-200 flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center text-orange-500">
                                    <i class="fa fa-tags"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-xs text-gray-500">Expires {{ $date }} {{ $time }}</p>
                                    <p class="text-sm font-semibold text-gray-900 truncate">{{ $coupon->code }}</p>
                                </div>
                            </div>
                            <div class="px-4 py-3 space-y-2">
                                <p class="text-sm text-gray-700 line-clamp-2">{{ $coupon->description }}</p>
                                <p class="text-lg font-bold text-orange-500">{{ $priceVal }}</p>
                                <button type="button"
                                        onclick="copyToClipboard('{{ $coupon->code }}')"
                                        class="mt-1 inline-flex items-center justify-center px-3 py-1.5 text-xs font-semibold text-white bg-orange-500 rounded-full hover:bg-orange-600 transition">
                                    Copy code
                                    <i class="fa fa-copy ml-1 text-xs"></i>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Menu Heading -->
        <div class="mb-6 sm:mb-8">
            <h2 class="text-center text-xl sm:text-2xl md:text-3xl font-semibold mb-4 sm:mb-6 flex items-center justify-center gap-2 sm:gap-3 tracking-wider text-gray-800 flex-wrap">
                <span class="inline-block text-2xl">🍽️</span>
                <span>MENU</span>
                <span class="inline-block text-2xl">🍽️</span>
            </h2>

            <div class="restaurant-menu-toolbar flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">

            <!-- Filters -->
            <div class="restaurant-filters flex flex-wrap gap-3 sm:gap-4 items-center justify-start py-3 sm:py-4 mb-0 sm:mb-2">
                <div class="inline-flex items-center gap-x-2">
                    <span class="text-xs text-gray-700 font-semibold">Veg</span>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" id="veg-toggle" class="sr-only peer">
                        <div class="w-12 h-7 bg-gray-200 rounded-full peer peer-checked:after:translate-x-5 after:absolute after:top-0.5 after:left-1 after:bg-green-500 after:border after:border-green-700 after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-green-100"></div>
                    </label>
                </div>
                <div class="inline-flex items-center gap-x-2">
                    <span class="text-xs text-gray-700 font-semibold">Non veg</span>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" id="nonveg-toggle" class="sr-only peer">
                        <div class="w-12 h-7 bg-gray-200 rounded-full peer peer-checked:after:translate-x-5 after:absolute after:top-0.5 after:left-1 after:bg-red-500 after:border after:border-red-700 after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-red-100"></div>
                    </label>
                </div>
                <button type="button" id="bestseller-btn" class="bg-white border border-green-500 rounded-full px-5 py-1 font-semibold shadow-sm text-sm text-green-700 hover:bg-green-50 transition-colors">
                    <svg class="w-4 h-4 inline-block mr-1 text-green-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 17.75l-6.172 3.245 1.179-6.873L2 9.755l6.908-1.004L12 2.5l3.092 6.251L22 9.755l-5.007 4.367 1.179 6.873z"/></svg>
                    Bestseller
                </button>
            </div>

            <!-- Search Bar -->
            <div class="restaurant-menu-search w-full sm:w-1/2 flex items-center bg-white border border-gray-200 rounded-2xl shadow px-4 sm:px-6 py-3 sm:py-4 mb-4 sm:mb-6">
                <input type="text" id="menu-search" placeholder="Search for dishes" class="flex-grow bg-transparent focus:outline-none text-gray-700 font-medium text-lg placeholder:text-gray-400"/>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-gray-400 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M16.65 16.65A7.5 7.5 0 1116.65 2a7.5 7.5 0 010 14.65z"/>
                </svg>
            </div>

            </div>
        </div>
        <!-- Accordion Group -->
        <div class="space-y-4" id="dynamic-menu-accordion">
            @php
                $groupedProducts = $products->groupBy('categoryID');
            @endphp

            @forelse($groupedProducts as $categoryId => $categoryProducts)
                @php
                    $category = $categories->firstWhere('id', $categoryId);
                    $categoryTitle = $category->title ?? ($categoryProducts->first()->categoryTitle ?? 'Menu');
                @endphp
                <div class="menu-category-section rounded-xl sm:rounded-2xl bg-white shadow-lg overflow-hidden border border-gray-100"
                     x-data="{ open: true }">
                    <button type="button"
                            class="w-full flex items-center justify-between px-3 sm:px-4 py-3 bg-[#fff8f1] hover:bg-[#fff2e6] transition"
                            @click="open = !open"
                            :aria-expanded="open.toString()"
                            aria-controls="cat-{{ $categoryId }}">
                        <div class="flex items-center gap-2 min-w-0">
                            <svg class="w-5 h-5 text-green-600 transition-transform duration-200 flex-shrink-0"
                                 :class="open ? 'rotate-180' : 'rotate-0'"
                                 fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                            <span class="font-semibold text-gray-900 text-base sm:text-lg truncate">
                                {{ $categoryTitle }}
                            </span>
                            <span class="text-gray-500 text-sm flex-shrink-0">
                                ({{ $categoryProducts->count() }})
                            </span>
                        </div>
                    </button>
                    <div class="p-3 sm:p-4 space-y-4 bg-white"
                         id="cat-{{ $categoryId }}"
                         x-show="open"
                         x-collapse>
                        @foreach($categoryProducts as $product)
                            <div class="menu-product-row bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-5 flex items-start justify-between gap-4"
                                 data-product-id="{{ $product->id }}"
                                 data-product-name="{{ $product->name }}"
                                 data-veg="{{ $product->veg ? '1' : '0' }}"
                                 data-nonveg="{{ $product->nonveg ? '1' : '0' }}">
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-2 mb-1">
                                                <span class="font-semibold text-gray-900 text-base sm:text-lg truncate">
                                                    {{ $product->name }}
                                                </span>
                                                @if($product->veg)
                                                    <span class="inline-flex items-center justify-center px-2 py-0.5 text-xs font-semibold bg-green-50 text-green-700 border border-green-600 rounded">
                                                        Veg
                                                    </span>
                                                @elseif($product->nonveg)
                                                    <span class="inline-flex items-center justify-center px-2 py-0.5 text-xs font-semibold bg-red-50 text-red-700 border border-red-600 rounded">
                                                        Non‑Veg
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="flex items-center gap-3 mb-2">
                                                <span class="text-lg font-extrabold text-gray-900">₹{{ $product->disPrice ?: $product->price }}</span>
                                                @if($product->disPrice && $product->disPrice !== '0')
                                                    <span class="text-sm text-gray-400 line-through">₹{{ $product->price }}</span>
                                                @endif
                                            </div>
                                            @if($product->description)
                                                <p class="text-sm text-gray-600 leading-relaxed">
                                                    {{ $product->description }}
                                                </p>
                                            @endif
                                            @php
                                                $reviewsSum = $product->reviewsSum ?? 0;
                                                $reviewsCount = $product->reviewsCount ?? 0;
                                                if ($reviewsCount > 0 && $reviewsSum > 0) {
                                                    $rating = round($reviewsSum / $reviewsCount, 1);
                                                    $rating = min(5, max(0, $rating));
                                                } else {
                                                    $rating = 4.1 + (abs(crc32($product->id ?? '')) % 9) / 10;
                                                    $rating = round($rating, 1);
                                                }
                                                $fullStars = (int) floor($rating);
                                                $frac = $rating - $fullStars;
                                            @endphp
                                            <div class="flex items-center gap-1.5 mt-2">
                                                @for ($s = 1; $s <= 5; $s++)
                                                    @if ($s <= $fullStars)
                                                        <svg class="w-4 h-4 text-yellow-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.967a1 1 0 00.95.69h4.18c.969 0 1.371 1.24.588 1.81l-3.388 2.46a1 1 0 00-.364 1.118l1.287 3.966c.3.922-.755 1.688-1.54 1.118l-3.388-2.46a1 1 0 00-1.175 0l-3.388 2.46c-.784.57-1.838-.196-1.54-1.118l1.287-3.966a1 1 0 00-.364-1.118L2.045 9.394c-.783-.57-.38-1.81.588-1.81h4.18a1 1 0 00.95-.69l1.286-3.967z"/></svg>
                                                    @elseif ($s === $fullStars + 1 && $frac > 0)
                                                        <span class="relative inline-block w-4 h-4 flex-shrink-0">
                                                            <svg class="w-4 h-4 text-gray-200" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.967a1 1 0 00.95.69h4.18c.969 0 1.371 1.24.588 1.81l-3.388 2.46a1 1 0 00-.364 1.118l1.287 3.966c.3.922-.755 1.688-1.54 1.118l-3.388-2.46a1 1 0 00-1.175 0l-3.388 2.46c-.784.57-1.838-.196-1.54-1.118l1.287-3.966a1 1 0 00-.364-1.118L2.045 9.394c-.783-.57-.38-1.81.588-1.81h4.18a1 1 0 00.95-.69l1.286-3.967z"/></svg>
                                                            <span class="absolute left-0 top-0 h-full overflow-hidden block" style="width: {{ round($frac * 100) }}%;">
                                                                <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.967a1 1 0 00.95.69h4.18c.969 0 1.371 1.24.588 1.81l-3.388 2.46a1 1 0 00-.364 1.118l1.287 3.966c.3.922-.755 1.688-1.54 1.118l-3.388-2.46a1 1 0 00-1.175 0l-3.388 2.46c-.784.57-1.838-.196-1.54-1.118l1.287-3.966a1 1 0 00-.364-1.118L2.045 9.394c-.783-.57-.38-1.81.588-1.81h4.18a1 1 0 00.95-.69l1.286-3.967z"/></svg>
                                                            </span>
                                                        </span>
                                                    @else
                                                        <svg class="w-4 h-4 text-gray-200 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.967a1 1 0 00.95.69h4.18c.969 0 1.371 1.24.588 1.81l-3.388 2.46a1 1 0 00-.364 1.118l1.287 3.966c.3.922-.755 1.688-1.54 1.118l-3.388-2.46a1 1 0 00-1.175 0l-3.388 2.46c-.784.57-1.838-.196-1.54-1.118l1.287-3.966a1 1 0 00-.364-1.118L2.045 9.394c-.783-.57-.38-1.81.588-1.81h4.18a1 1 0 00.95-.69l1.286-3.967z"/></svg>
                                                    @endif
                                                @endfor
                                                <span class="text-sm font-semibold text-gray-800 ml-0.5">{{ number_format($rating, 1) }}</span>
                                                <span class="text-xs text-gray-500">(New)</span>
                                            </div>
                                        </div>
                                        @php
                                            $productImage = $product->photo ?: ($placeHolderImageSrc ?? '');
                                        @endphp
                                        @if($productImage)
                                            <div class="w-40 h-40 sm:w-44 sm:h-44 rounded-2xl overflow-hidden border border-gray-100 flex-shrink-0">
                                                <img src="{{ $productImage }}"
                                                     alt="{{ $product->name }}"
                                                     class="w-full h-full object-cover block">
                                            </div>
                                        @endif
                                    </div>

                                    <div class="mt-4 flex items-center justify-between gap-3">
                                        <button type="button"
                                                class="product-favorite-btn p-2 rounded-full bg-white shadow border border-gray-200 text-gray-300 hover:text-red-500"
                                                data-product-id="{{ $product->id }}">
                                            <svg class="w-4 h-4 favorite-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M12 21C12 21 4 13.5 4 8.5C4 5.42 6.42 3 9.5 3C11.24 3 12.91 3.81 14 5.08C15.09 3.81 16.76 3 18.5 3C21.58 3 24 5.42 24 8.5C24 13.5 16 21 16 21H12Z"/>
                                            </svg>
                                        </button>
                                        @if($vendor)
{{--                                            add-to-cart-btn--}}
                                            <a href="{{ route('qrcode') }}"
                                               class="bg-gradient-to-r from-green-500 to-green-600 text-white text-sm font-bold px-6 py-2.5 rounded-full shadow hover:from-green-600 hover:to-green-700 transition-colors"
                                               data-product-id="{{ $product->id }}"
                                               data-vendor-id="{{ $vendor->id }}"
                                               data-category-id="{{ $product->categoryID ?? '' }}"
                                               data-product-name="{{ $product->name }}"
                                               data-product-disprice="{{ $product->disPrice ?? $product->price }}"
                                               data-product-price="{{ $product->price }}"
                                               data-product-photo="{{ $product->photo ?: ($placeHolderImageSrc ?? '') }}">
                                                <span class="inline-flex items-center gap-1">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                              d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-1.35 2.7A2 2 0 008.48 19h7.04a2 2 0 001.83-1.3L17 13M7 13V6h13"/>
                                                    </svg>
                                                    ADD
                                                </span>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <p class="text-center text-gray-500 py-6">
                    No menu items found for this restaurant.
                </p>
            @endforelse
        </div>
    </div>
    </div>
</div>

<div>
    <!-- View Cart Button -->
    <button id="view-cart-btn" class="fixed bottom-4 right-4 bg-gradient-to-r from-orange-500 to-red-600 text-white px-4 py-2.5 sm:px-3 sm:py-2 rounded-full shadow-xl z-50 font-extrabold text-base sm:text-lg flex items-center gap-2 hover:from-red-600 hover:to-orange-700 transition-all duration-200 border-2 sm:border-4 border-white">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-1.35 2.7A2 2 0 008.48 19h7.04a2 2 0 001.83-1.3L17 13M7 13V6h13"/></svg>
        View Cart
    </button>
    <!-- Cart Modal -->
    <div id="cart-modal" class="fixed inset-0 bg-black bg-opacity-40 flex items-end sm:items-center justify-center z-50 hidden p-0 sm:p-4">
        <div class="cart-modal-box bg-white rounded-t-2xl sm:rounded-2xl shadow-2xl w-full max-w-md p-6 sm:p-8 relative flex flex-col border border-gray-100 max-h-[90vh] sm:max-h-[85vh] overflow-hidden">
            <button id="close-cart-modal" class="absolute top-3 right-3 sm:top-4 sm:right-4 text-gray-400 hover:text-red-500 text-2xl sm:text-3xl font-bold rounded-full bg-white shadow-md w-9 h-9 sm:w-10 sm:h-10 flex items-center justify-center transition-all duration-200 focus:outline-none touch-manipulation" aria-label="Close">
                &times;
            </button>
            <h2 class="text-xl sm:text-2xl font-extrabold mb-4 sm:mb-6 text-gray-800 text-center tracking-wide">Cart Items</h2>
            <div id="cart-modal-content" class="flex-1 min-h-0 overflow-y-auto mb-4 divide-y divide-gray-100">
                <!-- Cart items will be injected here -->
            </div>
            <div id="cart-modal-totals" class="border-t pt-4 pb-2 mb-2 text-right font-semibold text-lg text-gray-700">
                <!-- Totals will be injected here -->
            </div>
            <div class="flex justify-end gap-2 mt-4">
                <button id="clear-cart-btn" class="bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-5 py-2 rounded-full shadow font-bold text-base transition-all duration-200 border-2 border-white">Clear Cart</button>
                <a href="/checkout" id="modal-go-to-cart" class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white px-6 py-2 rounded-full shadow font-bold text-base transition-all duration-200 border-2 border-white flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    Go to Cart
                </a>
            </div>
        </div>
    </div>
</div>

<input type="hidden" name="restaurant_id" id="restaurant_id" value="{{ $restaurantId ?? '' }}">
<input type="hidden" name="restaurant_name_url" id="restaurant_name_url" value="{{ $restaurantSlug ?? '' }}">
<input type="hidden" name="zone_name_url" id="zone_name_url" value="{{ $zoneSlug ?? '' }}">
<input type="hidden" name="restaurant_name" id="restaurant_name" value="{{ $vendor->title ?? '' }}">
<input type="hidden" name="restaurant_location" id="restaurant_location" value="{{ $vendor->location ?? '' }}">
<input type="hidden" name="restaurant_latitude" id="restaurant_latitude" value="{{ $vendor->latitude ?? '' }}">
<input type="hidden" name="restaurant_longitude" id="restaurant_longitude" value="{{ $vendor->longitude ?? '' }}">
<input type="hidden" name="restaurant_image" id="restaurant_image" value="{{ $vendor->photo ?? '' }}">
@include('layouts.footer')
@include('layouts.nav')
<script type="text/javascript">
    // Restaurant page - MySQL only (no Firebase)
    var vendorId = "{{ $restaurantId ?? '' }}";
    var restaurantSlug = "{{ $restaurantSlug ?? '' }}";
    var zoneSlug = "{{ $zoneSlug ?? '' }}";
    var restaurantWorkingHours = @json(optional($vendor)->workingHours ?? []);
    var restaurantIsOpen = @json(optional($vendor)->isOpen ?? true);

    var vegFilter = false;
    var nonVegFilter = false;
    var bestsellerFilter = false;

    function applyMenuFilters() {
        var query = (document.getElementById('menu-search') && document.getElementById('menu-search').value || '').toLowerCase().trim();
        var rows = document.querySelectorAll('#dynamic-menu-accordion .menu-product-row');
        rows.forEach(function(row) {
            var name = (row.getAttribute('data-product-name') || '').toLowerCase();
            var isVeg = row.getAttribute('data-veg') === '1';
            var isNonveg = row.getAttribute('data-nonveg') === '1';
            var showVeg = !vegFilter || isVeg;
            var showNonveg = !nonVegFilter || isNonveg;
            var showByType = showVeg && showNonveg;
            var showSearch = !query || name.indexOf(query) !== -1;
            row.style.display = (showByType && showSearch) ? '' : 'none';
        });
        // Hide empty category sections
        document.querySelectorAll('#dynamic-menu-accordion .menu-category-section').forEach(function(section) {
            var visible = section.querySelectorAll('.menu-product-row:not([style*="display: none"])').length;
            section.style.display = visible ? '' : 'none';
        });
    }

    $(document).ready(function() {
        syncRestaurantCart();
        setCurrentRestaurant(vendorId, document.getElementById('restaurant_name') && document.getElementById('restaurant_name').value || 'Restaurant');

        $('#menu-search').on('input', function() { applyMenuFilters(); });
        $('#veg-toggle').on('change', function() {
            vegFilter = this.checked;
            if (vegFilter) { nonVegFilter = false; $('#nonveg-toggle').prop('checked', false); }
            applyMenuFilters();
        });
        $('#nonveg-toggle').on('change', function() {
            nonVegFilter = this.checked;
            if (nonVegFilter) { vegFilter = false; $('#veg-toggle').prop('checked', false); }
            applyMenuFilters();
        });
        $('#bestseller-btn').on('click', function() {
            bestsellerFilter = !bestsellerFilter;
            $(this).toggleClass('bg-green-600 text-white', bestsellerFilter).toggleClass('bg-white', !bestsellerFilter);
            applyMenuFilters();
        });
    });

    // Cart utility functions
    function getCart() {
        let cart = localStorage.getItem('cart');
        try {
            cart = JSON.parse(cart);
            if (!Array.isArray(cart)) return [];
            console.log('getCart:', cart);
            return cart;
        } catch {
            console.log('getCart: failed to parse, returning []');
            return [];
        }
    }
    function setCart(cart) {
        localStorage.setItem('cart', JSON.stringify(cart));
        console.log('setCart:', cart);
    }

    // Sync restaurant cart from product detail page
    function syncRestaurantCart() {
        let restaurantCart = localStorage.getItem('restaurant_cart');
        if (restaurantCart) {
            try {
                let cart = JSON.parse(restaurantCart);
                if (Array.isArray(cart) && cart.length > 0) {
                    // Check if items are from the same restaurant
                    const firstItem = cart[0];
                    if (firstItem.vendor_id === vendorId) {
                        // Merge with existing cart
                        let existingCart = getCart();
                        cart.forEach(item => {
                            const idx = existingCart.findIndex(i => i.product_id === item.product_id);
                            if (idx > -1) {
                                existingCart[idx].quantity += item.quantity;
                            } else {
                                existingCart.push(item);
                            }
                        });
                        setCart(existingCart);
                        console.log('Synced restaurant cart items:', cart);

                        // Clear the restaurant cart after syncing
                        localStorage.removeItem('restaurant_cart');

                        // Show success message
                        Swal.fire({
                            title: 'Cart Synced!',
                            text: 'Items from product page have been added to your cart.',
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    }
                }
            } catch (error) {
                console.error('Error syncing restaurant cart:', error);
            }
        }
    }
    function addToCart(item) {
        let cart = getCart();

        // Check if cart already has items from a different restaurant
        if (cart.length > 0) {
            const existingRestaurantId = cart[0].vendor_id;
            if (existingRestaurantId !== item.vendor_id) {
                // Show restaurant restriction error
                Swal.fire({
                    title: 'Restaurant Restriction',
                    text: 'Your cart contains items from another restaurant. Please clear the cart to add items from a new restaurant.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Clear Cart & Continue',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Clear cart and add the new item
                        setCart([item]);
                        console.log('Cleared cart and added new item:', item);
                        alert('Cart cleared and item added!');
                    }
                });
                return; // Don't add the item
            }
        }

        // If we reach here, either cart is empty or same restaurant
        const idx = cart.findIndex(i => i.product_id === item.product_id);
        if (idx > -1) {
            cart[idx].quantity += 1;
        } else {
            cart.push(item);
        }
        setCart(cart);
        console.log('Added to cart:', item);
        alert('Added to cart!');
    }

    // Event delegation for add-to-cart buttons
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('add-to-cart-btn')) {
            if (!window.restaurantStatusManager || !window.restaurantStatusManager.isRestaurantOpenNow(restaurantWorkingHours, restaurantIsOpen)) {
                const status = getRestaurantStatus(restaurantWorkingHours, restaurantIsOpen);
                Swal.fire({
                    title: 'Restaurant Closed',
                    text: status.reason,
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            const btn = e.target;
            const disPrice = btn.getAttribute('data-product-disprice') || btn.getAttribute('data-product-disPrice');
            const regularPrice = btn.getAttribute('data-product-price');
            // Use discounted price if available, otherwise use regular price
            const finalPrice = disPrice && disPrice !== '0' && disPrice !== 'null' ? disPrice : regularPrice;

            const item = {
                product_id: btn.getAttribute('data-product-id'),
                vendor_id: btn.getAttribute('data-vendor-id'),
                category_id: btn.getAttribute('data-category-id'),
                name: btn.getAttribute('data-product-name'),
                price: finalPrice,
                disPrice: disPrice,
                photo: btn.getAttribute('data-product-photo'),
                quantity: 1,
                restaurant_name: document.getElementById('restaurant_name').value // <-- add this
            };
            addToCart(item);
        }
    });

    // View Cart Modal Logic
    function renderCartModal() {
        const cart = getCart();
        const content = document.getElementById('cart-modal-content');
        const totals = document.getElementById('cart-modal-totals');
        if (cart.length === 0) {
            content.innerHTML = '<p>Your cart is empty.</p>';
            totals.innerHTML = '';
            return;
        }
        let html = '<ul class="divide-y divide-gray-200">';
        let totalQty = 0;
        let totalAmount = 0;
        cart.forEach((item, idx) => {
            const itemTotal = parseFloat(item.price) * item.quantity;
            totalQty += item.quantity;
            totalAmount += itemTotal;

            // Show price information with discount if available
            let priceDisplay = `₹${(itemTotal).toFixed(2)}`;
            if (item.disPrice && item.disPrice !== '0' && item.disPrice !== 'null' && parseFloat(item.disPrice) < parseFloat(item.price)) {
                const originalTotal = parseFloat(item.disprice) * item.quantity;
                priceDisplay = `₹${(itemTotal).toFixed(2)} <span class="text-gray-400 line-through text-xs">₹${originalTotal.toFixed(2)}</span>`;
            }

            html += `<li class="py-2 flex items-center group">
                    <img src="${item.photo}" alt="${item.name}" class="w-12 h-12 object-cover rounded mr-3 border">
                    <div class="flex-1">
                        <div class="font-semibold">${item.name}</div>
                        <div class="text-sm text-gray-600 flex items-center gap-2 mt-1">
                            <button class="cart-qty-btn bg-gray-200 px-2 rounded text-lg font-bold" data-action="decrease" data-idx="${idx}">-</button>
                            <span class="mx-2">${item.quantity}</span>
                            <button class="cart-qty-btn bg-gray-200 px-2 rounded text-lg font-bold" data-action="increase" data-idx="${idx}">+</button>
                            <span class="ml-4">${priceDisplay}</span>
                        </div>
                    </div>
                    <button class="cart-remove-btn ml-4 text-gray-400 hover:text-red-600 text-xl" data-idx="${idx}" title="Remove">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </li>`;
        });
        html += '</ul>';
        content.innerHTML = html;
        totals.innerHTML = `<div class="font-semibold">Total Qty: <span id='cart-total-qty'>${totalQty}</span> &nbsp; | &nbsp; Total: <span id='cart-total-amount'>₹${totalAmount.toFixed(2)}</span></div>`;
        console.log('Cart modal rendered:', cart);
    }

    document.getElementById('view-cart-btn').addEventListener('click', function() {
        console.log('View Cart button clicked');
        renderCartModal();
        document.getElementById('cart-modal').classList.remove('hidden');
        console.log('Cart modal opened');
    });
    document.getElementById('close-cart-modal').addEventListener('click', function() {
        document.getElementById('cart-modal').classList.add('hidden');
        console.log('Cart modal closed');
    });
    document.getElementById('cart-modal').addEventListener('click', function(e) {
        if (e.target === this) {
            this.classList.add('hidden');
            console.log('Cart modal closed by clicking backdrop');
        }
    });

    // Cart modal actions (qty, remove, clear)
    document.getElementById('cart-modal-content').addEventListener('click', function(e) {
        if (e.target.classList.contains('cart-qty-btn')) {
            const idx = parseInt(e.target.getAttribute('data-idx'));
            const action = e.target.getAttribute('data-action');
            let cart = getCart();
            if (action === 'increase') {
                cart[idx].quantity += 1;
                console.log('Increased qty for', cart[idx]);
            } else if (action === 'decrease') {
                if (cart[idx].quantity > 1) {
                    cart[idx].quantity -= 1;
                    console.log('Decreased qty for', cart[idx]);
                } else {
                    // Optionally remove if qty goes to 0
                    // cart.splice(idx, 1);
                    // console.log('Removed item (qty 0):', idx);
                }
            }
            setCart(cart);
            renderCartModal();

            // --- SYNC WITH BACKEND/SIDEBAR ---
            const item = cart[idx];
            if (item) {
                $.ajax({
                    type: 'POST',
                    url: '/change-quantity-cart',
                    data: {
                        id: item.product_id,
                        restaurant_id: item.vendor_id,
                        quantity: item.quantity,
                        _token: document.querySelector('meta[name=csrf-token]').content
                    },
                    success: function(data) {
                        if (data && data.html) {
                            if ($('#cart_list').length) {
                                $('#cart_list').html(data.html);
                            }
                        }
                    }
                });
            }
        } else if (e.target.closest('.cart-remove-btn')) {
            const btn = e.target.closest('.cart-remove-btn');
            const idx = parseInt(btn.getAttribute('data-idx'));
            let cart = getCart();
            const removed = cart.splice(idx, 1);
            setCart(cart);
            renderCartModal();
            console.log('Removed item:', removed[0]);

            // If cart is now empty, also clear session cart
            if (cart.length === 0) {
                fetch('/clear-cart', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        console.log('Session cart cleared (empty):', data);
                    })
                    .catch(error => {
                        console.error('Error clearing session cart:', error);
                    });
            }
        }
    });
    document.getElementById('clear-cart-btn').addEventListener('click', function() {
        // Clear localStorage cart
        setCart([]);
        renderCartModal();
        console.log('Cleared localStorage cart');

        // Also clear session cart via AJAX
        fetch('/clear-cart', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
            }
        })
            .then(response => response.json())
            .then(data => {
                console.log('Session cart cleared:', data);
            })
            .catch(error => {
                console.error('Error clearing session cart:', error);
            });
    });

    // --- Cart Modal: Send to Backend and Redirect ---
    function sendCartToBackendAndRedirect() {
        const cart = getCart();
        if (!cart.length) {
            alert('Cart is empty!');
            return;
        }
        // Group by vendor_id as backend expects
        const grouped = {};
        cart.forEach(item => {
            if (!grouped[item.vendor_id]) grouped[item.vendor_id] = {};
            const id = item.product_id;
            grouped[item.vendor_id][id] = {
                name: item.name,
                quantity: item.quantity,
                stock_quantity: item.stock_quantity || '',
                item_price: item.price, // using the final price (discounted if available)
                price: item.price,
                dis_price: item.disPrice || '',
                extra_price: item.extra_price || 0,
                extra: item.extra || [],
                size: item.size || '',
                image: item.photo,
                veg: item.veg || '',
                iteam_extra_price: item.iteam_extra_price || 0,
                variant_info: item.variant_info || '',
                category_id: item.category_id
            };
        });
        // Prepare restaurant info (if available)
        const restaurant = {
            id: cart[0].vendor_id,
            name: cart[0].vendor_name || '',
            location: cart[0].vendor_location || '',
            image: cart[0].vendor_image || ''
        };
        const payload = {
            item: grouped,
            restaurant: restaurant
        };
        console.log('Sending cart to backend:', payload);
        fetch('/cart/sync', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
            },
            body: JSON.stringify(payload)
        })
            .then(res => res.json())
            .then(data => {
                console.log('Backend /cart/sync response:', data);
                if (data.status) {
                    window.location.href = '/checkout';
                } else {
                    alert('Failed to sync cart!');
                }
            })
            .catch(err => {
                console.error('Error sending cart to backend:', err);
            });
    }
    // Wire up Go to Cart button in modal
    document.getElementById('modal-go-to-cart').addEventListener('click', function(e) {
        e.preventDefault();
        console.log('Go to Cart button clicked');
        sendCartToBackendAndRedirect();
    });

    const FAVORITES_VENDOR_TOGGLE_URL = '{{ route("favorites.vendors.toggle") }}';
    const FAVORITES_PRODUCT_TOGGLE_URL = '{{ route("favorites.products.toggle") }}';

    // Restaurant Favorite - MySQL/Laravel
    let currentRestaurantId = null;
    let currentRestaurantName = null;

    function checkRestaurantFavorite(restaurantId) {
        // Optional future: call Laravel API to get favorite status on initial load
        // Currently we rely on local toggle state after first click.
    }

    function toggleRestaurantFavorite(restaurantId, restaurantName) {
        if (!restaurantId) return;
        const outline = document.getElementById('favorite-heart-outline');
        const solid = document.getElementById('favorite-heart-solid');
        if (!outline || !solid) return;

        $.post(FAVORITES_VENDOR_TOGGLE_URL, {
            _token: '{{ csrf_token() }}',
            vendor_id: restaurantId
        }).done(function (resp) {
            if (resp && resp.success) {
                const isFav = resp.is_favorite;
                if (isFav) {
                    outline.classList.add('hidden');
                    solid.classList.remove('hidden');
                    // Show success alert when added to favorites
                    Swal.fire({
                        text: "Restaurant added to favorite",
                        icon: "success",
                        timer: 1500,
                        showConfirmButton: false
                    });
                } else {
                    outline.classList.remove('hidden');
                    solid.classList.add('hidden');
                }
            }
        }).fail(function (xhr) {
            if (xhr && xhr.status === 401) {
                Swal.fire({
                    text: "{{ trans('lang.login_to_favorite') }}",
                    icon: "error"
                });
            }
        });
    }

    // Event listener for favorite button (authenticated users)
    document.addEventListener('click', function(e) {
        if (e.target.closest('#restaurant-favorite-btn')) {
            e.preventDefault();
            if (currentRestaurantId && currentRestaurantName) {
                toggleRestaurantFavorite(currentRestaurantId, currentRestaurantName);
            }
        }
    });

    // Product favorites toggle (per menu item)
    $(document).on('click', '.product-favorite-btn', function (e) {
        e.preventDefault();
        const btn = $(this);
        const productId = btn.data('product-id');
        if (!productId) return;

        $.post(FAVORITES_PRODUCT_TOGGLE_URL, {
            _token: $('meta[name="csrf-token"]').attr('content'),
            product_id: productId
        }).done(function (resp) {
            if (resp && resp.success) {
                const svg = btn.find('svg.favorite-icon');
                if (resp.is_favorite) {
                    svg.removeClass('text-gray-300').addClass('text-red-500');
                    Swal.fire({
                        text: "product added to favorite",
                        icon: "success",
                        timer: 1500,
                        showConfirmButton: false
                    });
                } else {
                    svg.removeClass('text-red-500').addClass('text-gray-300');
                }
            }
        }).fail(function (xhr) {
            if (xhr && xhr.status === 401) {
                Swal.fire({
                    text: "{{ trans('lang.login_to_favorite') }}",
                    icon: "error"
                });
            }
        });
    });

    // Event listener for login alert (non-authenticated users)
    document.addEventListener('click', function(e) {
        if (e.target.closest('#restaurant-favorite-login')) {
            e.preventDefault();
            Swal.fire({
                text: "{{ trans('lang.login_to_favorite') }}",
                icon: "error"
            });
        }
    });

    // Function to set current restaurant info (call this when restaurant data is loaded)
    function setCurrentRestaurant(id, name) {
        currentRestaurantId = id;
        currentRestaurantName = name;
        checkRestaurantFavorite(id);
    }

    // Initialize favorite status when page loads
    if (vendorId) {
        setCurrentRestaurant(vendorId, 'Restaurant');
    }

    // Use global restaurantStatusManager instead of local function

    // Enhanced function to get restaurant status with detailed information
    function getRestaurantStatus(workingHours, isOpen = null) {
        if (window.restaurantStatusManager) {
            return window.restaurantStatusManager.getRestaurantStatus(workingHours, isOpen);
        }

        // Fallback if restaurantStatusManager is not available
        const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        const now = new Date();
        const currentDay = days[now.getDay()];
        let hour = now.getHours();
        let minute = now.getMinutes();
        if (hour < 10) hour = '0' + hour;
        if (minute < 10) minute = '0' + minute;
        const currentTime = hour + ':' + minute;

        let withinWorkingHours = false;
        let workingHoursInfo = {
            day: currentDay,
            currentTime: currentTime,
            slots: []
        };

        if (Array.isArray(workingHours)) {
            for (let i = 0; i < workingHours.length; i++) {
                if (workingHours[i]['day'] === currentDay) {
                    const slots = workingHours[i]['timeslot'] || [];
                    workingHoursInfo.slots = slots;
                    for (let j = 0; j < slots.length; j++) {
                        const from = slots[j]['from'];
                        const to = slots[j]['to'];
                        if (currentTime >= from && currentTime <= to) {
                            withinWorkingHours = true;
                            break;
                        }
                    }
                }
            }
        }

        const isOpenNow = false; // Default to closed if manager not available

        return {
            isOpen: isOpenNow,
            withinWorkingHours: withinWorkingHours,
            manualToggle: isOpen,
            workingHoursInfo: workingHoursInfo,
            reason: getStatusReason(isOpen, withinWorkingHours, isOpenNow)
        };
    }

    // Helper function to get human-readable reason for status
    function getStatusReason(isOpen, withinWorkingHours, finalStatus) {
        if (finalStatus) {
            return "Restaurant is open - within working hours and manual toggle is ON";
        }

        if (isOpen === false) {
            return "Restaurant is manually closed by owner";
        }

        if (isOpen === true && !withinWorkingHours) {
            return "Restaurant is outside working hours (manual toggle ignored)";
        }

        if (isOpen === null && !withinWorkingHours) {
            return "Restaurant is outside working hours";
        }

        return "Restaurant is closed";
    }

    // Function to update UI based on restaurant status
    function updateRestaurantStatusUI(status) {
        if (window.restaurantStatusManager) {
            window.restaurantStatusManager.updateRestaurantStatusUI(status);
        } else {
            // Fallback UI update
            const statusElement = document.getElementById('vendor_shop_status');
            const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');

            if (statusElement) {
                if (status.isOpen) {
                    statusElement.innerHTML = "{{ trans('lang.open') }}";
                    statusElement.className = 'open';
                } else {
                    statusElement.innerHTML = "{{ trans('lang.closed') }}";
                    statusElement.className = 'close';
                }
            }

            // Update add-to-cart buttons
            addToCartButtons.forEach(button => {
                if (status.isOpen) {
                    button.disabled = false;
                    button.classList.remove('opacity-50', 'cursor-not-allowed');
                    button.innerHTML = '<span class="inline-flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-1.35 2.7A2 2 0 008.48 19h7.04a2 2 0 001.83-1.3L17 13M7 13V6h13"/></svg> ADD</span>';
                } else {
                    button.disabled = true;
                    button.classList.add('opacity-50', 'cursor-not-allowed');
                    button.innerHTML = '<span class="text-xs font-semibold">Closed</span>';
                }
            });

            // Log status for debugging
            console.log('Restaurant Status:', status);
        }
    }

    // Function to check restaurant status periodically (every 15 minutes - reduced frequency)
    function startStatusMonitoring() {
        if (window.restaurantStatusManager) {
            window.restaurantStatusManager.startStatusMonitoring(15); // Increased from 5 to 15 minutes
        } else {
            // Fallback monitoring - reduced frequency to prevent server overload
            checkAndUpdateStatus();
            setInterval(checkAndUpdateStatus, 15 * 60 * 1000); // Changed from 5 to 15 minutes
        }
    }

    function checkAndUpdateStatus() {
        if (restaurantWorkingHours && typeof restaurantIsOpen !== 'undefined') {
            const status = getRestaurantStatus(restaurantWorkingHours, restaurantIsOpen);
            updateRestaurantStatusUI(status);
        }
    }
</script>

<!-- Google Fonts: Outfit -->
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;700;900&display=swap" rel="stylesheet">
<style>
  html, body, .font-sans, * {
    font-family: 'Outfit', 'Inter', 'ui-sans-serif', 'system-ui', 'sans-serif' !important;
  }
</style>

<script>
// Show location prompt if address_name cookie is missing
function getCookie(name) {
    let matches = document.cookie.match(new RegExp(
        "(?:^|; )" + name.replace(/([\.$?*|{}()\[\]\\\/\+^])/g, '\\$1') + "=([^;]*)"
    ));
    return matches ? decodeURIComponent(matches[1]) : undefined;
}
document.addEventListener('DOMContentLoaded', function() {
    if (!getCookie('address_name')) {
        var banner = document.createElement('div');
        banner.innerHTML = `
            <div style="background: #fffbe6; color: #856404; border: 1px solid #ffeeba; padding: 16px; text-align: center; font-weight: 500; font-size: 1rem;">
                <span>Set your location for accurate delivery and offers.</span>
                <a href="/set-location" style="margin-left: 16px; background: #ffc107; color: #212529; padding: 6px 16px; border-radius: 4px; text-decoration: none; font-weight: bold;">Set Location</a>
            </div>
        `;
        document.body.insertBefore(banner, document.body.firstChild);
    }
});
</script>
