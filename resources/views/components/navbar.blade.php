<!-- Navbar -->
<header class="fixed z-40 w-full text-sm bg-gradient-to-b from-[#E8F8DB] to-white overflow-visible"
        x-data="{ mobileMenu: false, cartOpen: false }">

    <div class="sm:w-[90%] mx-auto w-full px-4 sm:px-6 lg:px-8 overflow-visible">
        <div class="flex justify-between items-center py-4 overflow-visible">

            <!-- Left section -->
            <div class="flex items-center space-x-4">
                <a href="/mart"
                   class="text-2xl font-extrabold text-[#007F73] hover:text-[#005f56] transition-colors">
                    Mart
                </a>

            <!-- Location display with in-place editing -->
            <div class="flex items-center space-x-2 text-sm text-gray-600" id="location-container">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 text-[#007F73]">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                </svg>
                <span id="current-location-text" class="text-gray-600 font-medium cursor-pointer hover:text-[#007F73]" onclick="editLocationInPlace()">Loading location...</span>
            </div>
            </div>


            <!-- Right section -->
            <div class="hidden md:flex items-center space-x-6 text-sm text-gray-600 font-semibold overflow-visible">

             <!-- Google-style search bar with autocomplete -->
             <div class="flex-1 max-w-xl mx-6 hidden md:block relative overflow-visible"
                 x-data="{
        suggestions: ['milk','bread','cheese slices','butter','biscuits','apples','oranges','sweets','beverages','chocolate','chips','cookies','candies','grains','juices','juice mix','juice concentrates','rice','pasta','sauces','seasonings','spices','syrups'],
        searchQuery: '',
        isSearching: false,
        showDropdown: false,
        highlightedIndex: -1,
        get filteredSuggestions() {
            const q = this.searchQuery.trim().toLowerCase();
            if (!q) return [];
            return this.suggestions.filter(s => s.toLowerCase().includes(q)).slice(0, 8);
        },
        performSearch(query) {
            const q = (typeof query === 'string' ? query : this.searchQuery).trim();
            if (q) {
                this.isSearching = true;
                this.showDropdown = false;
                window.location.href = '{{ route('mart.all.items') }}?search=' + encodeURIComponent(q);
            }
        },
        onInput() {
            this.showDropdown = this.searchQuery.trim().length > 0;
            this.highlightedIndex = -1;
        },
        onSuggestionClick(text) {
            this.searchQuery = text;
            this.performSearch(text);
        },
        onKeydown(e) {
            const list = this.filteredSuggestions;
            if (!this.showDropdown || list.length === 0) {
                if (e.key === 'Enter') this.performSearch();
                return;
            }
            if (e.key === 'ArrowDown') {
                e.preventDefault();
                this.highlightedIndex = Math.min(this.highlightedIndex + 1, list.length - 1);
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                this.highlightedIndex = Math.max(this.highlightedIndex - 1, -1);
            } else if (e.key === 'Enter' && this.highlightedIndex >= 0 && list[this.highlightedIndex]) {
                e.preventDefault();
                this.onSuggestionClick(list[this.highlightedIndex]);
            } else if (e.key === 'Escape') {
                this.showDropdown = false;
                this.highlightedIndex = -1;
            }
        },
        closeDropdown() {
            setTimeout(() => { this.showDropdown = false; this.highlightedIndex = -1; }, 150);
        }
     }"
                 @click.away="closeDropdown">

                <div class="relative">
                    <form @submit.prevent="performSearch()" class="relative">
                        <div class="flex items-center w-full bg-white rounded-full border border-gray-200 shadow-sm hover:shadow-md focus-within:shadow-lg focus-within:border-[#007F73]/40 transition-all duration-200">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 ml-4 text-gray-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1010.5 18.5a7.5 7.5 0 006.15-3.35z"/>
                            </svg>
                            <input type="text"
                                   x-model="searchQuery"
                                   x-ref="searchInput"
                                   @input="onInput()"
                                   @keydown="onKeydown($event)"
                                   @focus="searchQuery.trim() && (showDropdown = true)"
                                   class="flex-1 py-2.5 pl-3 pr-4 text-sm bg-transparent border-0 focus:ring-0 focus:outline-none placeholder-gray-400"
                                   placeholder="Search products..."
                                   autocomplete="off">
                        </div>
                    </form>

                    <!-- Autocomplete dropdown (Google-style) - high z-index so it appears above page content -->
                    <div x-show="showDropdown && filteredSuggestions.length > 0"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 -translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-100"
                         class="absolute left-0 right-0 top-full mt-1 bg-white rounded-xl border border-gray-200 shadow-lg overflow-hidden z-[9999] min-w-0">
                        <template x-for="(item, i) in filteredSuggestions" :key="i">
                            <button type="button"
                                    @click="onSuggestionClick(item)"
                                    :class="{ 'bg-gray-100': highlightedIndex === i }"
                                    class="w-full text-left px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 flex items-center gap-3 focus:outline-none focus:bg-gray-50">
                                <svg class="w-4 h-4 text-gray-400 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1010.5 18.5a7.5 7.5 0 006.15-3.35z"/>
                                </svg>
                                <span x-text="item"></span>
                            </button>
                        </template>
                    </div>
                </div>
            </div>


                 <a href="{{ route('mart.all.items') }}" class="flex flex-col items-center space-y-1.5 text-gray-800 hover:text-[#007F73] transition-colors">
                     <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                         <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z" />
                     </svg>
                     <span class="text-xs">All Items</span>
                 </a>
                <a href="{{ url('profile') }}" class="flex flex-col items-center space-y-1.5 text-gray-800">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                         stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                    </svg>

                    <span class="text-xs">Profile</span>
                </a>

       <!-- Cart Trigger -->
       <div x-data="martCartNavbar()" class="relative">
           <!-- Cart Button -->
           <button @click="openCart()" class="flex flex-col items-center text-gray-800 relative hover:text-[#007F73] transition-colors">
               <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke-width="1.5" stroke="currentColor" class="w-7 h-7">
                   <path stroke-linecap="round" stroke-linejoin="round"
                         d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/>
               </svg>
               <span class="text-xs">Cart</span>
           </button>

           <!-- Notification Badge -->
           <span x-show="cartCount > 0"
                 x-text="cartCount"
                 x-transition
                 class="absolute -top-1 -right-1 bg-[#007F73] text-white text-[10px] font-bold
                w-5 h-5 flex items-center justify-center rounded-full shadow-lg animate-pulse">
           </span>
       </div>

            </div>

            <!-- Hamburger for mobile -->
            <div class="md:hidden">
                <button @click="mobileMenu = !mobileMenu" class="text-gray-800 focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <x-mart.cart />
</header>

<!-- Include Shared Location Service -->
<script src="{{ asset('js/shared-location-service.js') }}"></script>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('martCartNavbar', () => ({
        cartCount: 0,
        showLocationInput: false,

        init() {
            this.updateCartCount();
            this.initializeLocation();

            // Listen for cart updates
            window.addEventListener('cart-updated', () => {
                this.updateCartCount();
            });

            // Listen for item added events
            window.addEventListener('item-added-to-cart', () => {
                this.updateCartCount();
            });

            // Listen for location updates
            window.addEventListener('location-updated', (event) => {
                this.updateLocationDisplay(event.detail);
            });
        },

        updateCartCount() {
            // Get cart count from local storage - count total quantities, not unique items
            const cartData = localStorage.getItem('mart_cart');
            if (cartData) {
                const cart = JSON.parse(cartData);
                this.cartCount = Object.values(cart).reduce((total, item) => total + (item.quantity || 0), 0);
            } else {
                this.cartCount = 0;
            }
        },

        openCart() {
            // Trigger cart drawer to open
            window.dispatchEvent(new CustomEvent('open-cart'));
        },

        initializeLocation() {
            // Initialize location display
            if (window.sharedLocationService) {
                const location = window.sharedLocationService.getLocation();
                this.updateLocationDisplay(location);

                // Listen for location updates from other sections
                window.sharedLocationService.addListener((locationData) => {
                    this.updateLocationDisplay(locationData);
                });
            }
        },

        updateLocationDisplay(locationData) {
            const locationText = locationData?.user_address || locationData?.address_name;
            const locationTextElement = document.getElementById('current-location-text');
            const locationInput = document.getElementById('mart-location-input');
            const pinBtn = document.getElementById('location-pin-btn');
            const cancelBtn = document.getElementById('location-cancel-btn');

            if (locationTextElement) {
                locationTextElement.textContent = locationText || 'Loading location...';
            }

            if (locationText && locationText !== 'Loading location...') {
                // Show location text, hide input and buttons
                if (locationTextElement) {
                    locationTextElement.classList.remove('hidden');
                }

                if (locationInput && pinBtn && cancelBtn) {
                    locationInput.classList.add('hidden');
                    pinBtn.classList.add('hidden');
                    cancelBtn.classList.add('hidden');
                }
            } else {
                // If no location is set, show the input
                if (locationTextElement) {
                    locationTextElement.textContent = 'Click to set location';
                    locationTextElement.classList.add('hidden');
                }

                if (locationInput && pinBtn && cancelBtn) {
                    locationInput.classList.remove('hidden');
                    pinBtn.classList.remove('hidden');
                    cancelBtn.classList.remove('hidden');
                }
            }
        },

        toggleLocationInput() {
            this.showLocationInput = !this.showLocationInput;
            const inputContainer = document.getElementById('location-input-container');
            if (inputContainer) {
                inputContainer.style.display = this.showLocationInput ? 'flex' : 'none';
            }
        }
    }));
});

// Global function for getting current location in Mart
async function getCurrentLocationForMart() {
    try {
        if (window.sharedLocationService) {
            const locationData = await window.sharedLocationService.getCurrentLocation();
            console.log('Mart: Current location obtained', locationData);

            // Update the location text and hide input/buttons
            const locationText = document.getElementById('current-location-text');
            const locationInput = document.getElementById('mart-location-input');
            const pinBtn = document.getElementById('location-pin-btn');
            const cancelBtn = document.getElementById('location-cancel-btn');

            if (locationText) {
                locationText.textContent = locationData.user_address || locationData.address_name;
            }

            // Hide input and buttons, show text
            if (locationText && locationInput && pinBtn && cancelBtn) {
                locationText.classList.remove('hidden');
                locationInput.classList.add('hidden');
                pinBtn.classList.add('hidden');
                cancelBtn.classList.add('hidden');
            }
        }
    } catch (error) {
        console.error('Error getting current location for Mart:', error);
        alert('Unable to get your current location. Please enter it manually.');
    }
}

// Function to edit location in place
function editLocationInPlace() {
    const locationText = document.getElementById('current-location-text');
    const locationInput = document.getElementById('mart-location-input');
    const pinBtn = document.getElementById('location-pin-btn');
    const cancelBtn = document.getElementById('location-cancel-btn');

    if (locationText && locationInput && pinBtn && cancelBtn) {
        // Hide text, show input and buttons
        locationText.classList.add('hidden');
        locationInput.classList.remove('hidden');
        pinBtn.classList.remove('hidden');
        cancelBtn.classList.remove('hidden');

        // Set current value and focus
        locationInput.value = locationText.textContent;
        locationInput.focus();
        locationInput.select();
    }
}

// Function to cancel location editing
function cancelLocationEdit() {
    const locationText = document.getElementById('current-location-text');
    const locationInput = document.getElementById('mart-location-input');
    const pinBtn = document.getElementById('location-pin-btn');
    const cancelBtn = document.getElementById('location-cancel-btn');

    if (locationText && locationInput && pinBtn && cancelBtn) {
        // Show text, hide input and buttons
        locationText.classList.remove('hidden');
        locationInput.classList.add('hidden');
        pinBtn.classList.add('hidden');
        cancelBtn.classList.add('hidden');

        // Reset input value
        locationInput.value = '';
    }
}

// Function to handle location input changes in Mart
function handleMartLocationChange() {
    const locationInput = document.getElementById('mart-location-input');
    const locationText = document.getElementById('current-location-text');
    const pinBtn = document.getElementById('location-pin-btn');
    const cancelBtn = document.getElementById('location-cancel-btn');

    if (locationInput && locationInput.value.trim()) {
        // For manual input, we'll need to geocode the address
        // This is a simplified version - in production you'd want proper geocoding
        const locationData = {
            address_name: locationInput.value.trim(),
            user_address: locationInput.value.trim(),
            address_lat: null, // Would need geocoding
            address_lng: null, // Would need geocoding
            timestamp: Date.now()
        };

        if (window.sharedLocationService) {
            window.sharedLocationService.setLocation(locationData);
        }

        // Update the text and hide input/buttons
        if (locationText) {
            locationText.textContent = locationInput.value.trim();
        }

        // Hide input and buttons, show text
        if (locationText && locationInput && pinBtn && cancelBtn) {
            locationText.classList.remove('hidden');
            locationInput.classList.add('hidden');
            pinBtn.classList.add('hidden');
            cancelBtn.classList.add('hidden');
        }
    } else {
        // If empty, cancel the edit
        cancelLocationEdit();
    }
}

// Initialize location sync when page loads
document.addEventListener('DOMContentLoaded', function() {
    // Load shared location service
    if (typeof SharedLocationService !== 'undefined') {
        window.sharedLocationService = new SharedLocationService();

        // Initialize location display
        setTimeout(() => {
            const location = window.sharedLocationService.getLocation();
            const locationText = location?.user_address || location?.address_name;
            const locationTextElement = document.getElementById('current-location-text');
            const locationInput = document.getElementById('mart-location-input');
            const pinBtn = document.getElementById('location-pin-btn');
            const cancelBtn = document.getElementById('location-cancel-btn');

            if (locationText && locationText !== 'Loading location...') {
                // Show location text, hide input and buttons
                if (locationTextElement) {
                    locationTextElement.textContent = locationText;
                    locationTextElement.classList.remove('hidden');
                }

                if (locationInput && pinBtn && cancelBtn) {
                    locationInput.classList.add('hidden');
                    pinBtn.classList.add('hidden');
                    cancelBtn.classList.add('hidden');
                }
            } else {
                // If no location is set, show the input
                if (locationTextElement) {
                    locationTextElement.textContent = 'Click to set location';
                    locationTextElement.classList.add('hidden');
                }

                if (locationInput && pinBtn && cancelBtn) {
                    locationInput.classList.remove('hidden');
                    pinBtn.classList.remove('hidden');
                    cancelBtn.classList.remove('hidden');
                }
            }
        }, 100);
    }
});
</script>
