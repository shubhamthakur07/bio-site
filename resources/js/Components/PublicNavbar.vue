<script setup>
import { Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import axios from 'axios';

// =============================================================================
// Constants
// =============================================================================
const CONFIG = {
    MIN_SEARCH_LENGTH: 2,
    SEARCH_DEBOUNCE: 300,
    ROUTES: {
        HOME: '/',
        LOGIN: '/login',
        ABOUT: '/about',
        BIOGRAPHY: '/biography/'
    },
    API: {
        SEARCH: '/api/search-suggestions'
    }
};

// =============================================================================
// Props
// =============================================================================
defineProps({
    categories: {
        type: Array,
        default: () => []
    },
    logo: {
        type: String,
        default: '/storage/logo/Gemini_Generated_Image_1gnxnw1gnxnw1gnx.png'
    }
});

// =============================================================================
// Reactive State
// =============================================================================
const isDropdownOpen = ref(false);
const searchQuery = ref('');
const suggestions = ref([]);
const showSuggestions = ref(false);
const isMobileMenuOpen = ref(false);
const isSearching = ref(false);

// =============================================================================
// Watchers
// =============================================================================
watch(searchQuery, async (newQuery) => {
    if (newQuery.length > CONFIG.MIN_SEARCH_LENGTH) {
        isSearching.value = true;
        try {
            const response = await axios.get(`${CONFIG.API.SEARCH}?query=${newQuery}`);
            suggestions.value = response.data ?? [];
            showSuggestions.value = suggestions.value.length > 0;
        } catch (error) {
            console.error('Search error:', error);
            suggestions.value = [];
            showSuggestions.value = false;
        } finally {
            isSearching.value = false;
        }
    } else {
        suggestions.value = [];
        showSuggestions.value = false;
    }
});

// =============================================================================
// Methods
// =============================================================================
/**
 * Handle search submission
 */
const handleSearch = () => {
    showSuggestions.value = false;
    router.get(CONFIG.ROUTES.HOME, { search: searchQuery.value });
};

/**
 * Close dropdown with delay for click handling
 */
const closeDropdown = () => {
    setTimeout(() => { isDropdownOpen.value = false; }, 200);
};

/**
 * Close suggestions with delay for click handling
 */
const closeSuggestions = () => {
    setTimeout(() => { showSuggestions.value = false; }, 200);
};

/**
 * Get biography URL for a suggestion
 * @param {string} slug - Celebrity slug
 */
const getBiographyUrl = (slug) => {
    return `${CONFIG.ROUTES.BIOGRAPHY}${slug}`;
};

/**
 * Toggle mobile menu
 */
const toggleMobileMenu = () => {
    isMobileMenuOpen.value = !isMobileMenuOpen.value;
};

/**
 * Close mobile menu
 */
const closeMobileMenu = () => {
    isMobileMenuOpen.value = false;
};
</script>

<template>
    <nav class="bg-white/95 backdrop-blur-md border-b border-gray-100 sticky top-0 z-50 px-4 py-3 shadow-sm" role="navigation" aria-label="Main navigation">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <!-- Logo Section -->
            <Link :href="CONFIG.ROUTES.HOME" class="flex items-center shrink-0 group">
                <img
                    :src="logo"
                    alt="CelebBio Logo"
                    class="h-12 w-auto transition-transform group-hover:scale-105"
                    @error="$event.target.style.display = 'none'"
                />
                <span class="text-2xl font-black text-blue-600 tracking-tighter hidden lg:block ml-2">
                    CelebBio
                </span>
            </Link>

            <!-- Search Bar -->
            <div class="relative hidden md:block mx-4 flex-1 max-w-xl">
                <div class="relative">
                    <input
                        v-model="searchQuery"
                        @keyup.enter="handleSearch"
                        @blur="closeSuggestions"
                        type="search"
                        placeholder="Search celebrities..."
                        aria-label="Search celebrities"
                        class="bg-gray-50 border border-gray-200 rounded-full text-sm px-12 py-2.5 w-full focus:ring-2 focus:ring-blue-500 focus:bg-white focus:border-transparent transition-all outline-none shadow-sm"
                    />
                    <svg
                        class="w-5 h-5 text-gray-400 absolute left-4 top-1/2 -translate-y-1/2"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                        aria-hidden="true"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>

                    <!-- Loading Spinner -->
                    <svg v-if="isSearching" class="w-5 h-5 text-blue-500 absolute right-4 top-1/2 -translate-y-1/2 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </div>

                <!-- Search Suggestions Dropdown -->
                <div
                    v-if="showSuggestions && suggestions.length > 0"
                    class="absolute left-0 mt-2 w-full bg-white border border-gray-100 rounded-xl shadow-2xl py-2 z-[60] max-h-80 overflow-y-auto"
                    role="listbox"
                >
                    <Link
                        v-for="item in suggestions"
                        :key="item.id"
                        :href="getBiographyUrl(item.slug)"
                        class="flex items-center px-4 py-3 hover:bg-blue-50 transition border-b border-gray-50 last:border-0"
                        role="option"
                    >
                        <img
                            v-if="item.profile_image"
                            :src="`/storage/${item.profile_image}`"
                            :alt="item.name"
                            class="w-10 h-10 rounded-full object-cover mr-3"
                        />
                        <div class="flex-1 min-w-0">
                            <div class="font-semibold text-gray-900 text-sm truncate">{{ item.name }}</div>
                            <div class="text-xs text-gray-500 truncate">{{ item.category?.name || item.profession }}</div>
                        </div>
                        <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </Link>
                </div>
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center space-x-6">
                <Link
                    :href="CONFIG.ROUTES.HOME"
                    class="text-gray-600 font-medium hover:text-blue-600 transition-colors duration-200"
                    :class="{ 'text-blue-600': $page.url === '/' }"
                >
                    Home
                </Link>

                <!-- Categories Dropdown -->
                <div class="relative">
                    <button
                        @click="isDropdownOpen = !isDropdownOpen"
                        @blur="closeDropdown"
                        class="flex items-center text-gray-600 font-medium hover:text-blue-600 transition-colors duration-200 outline-none"
                        :aria-expanded="isDropdownOpen"
                        aria-haspopup="true"
                    >
                        Categories
                        <svg
                            class="w-4 h-4 ml-1 transition-transform duration-200"
                            :class="{ 'rotate-180': isDropdownOpen }"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                            aria-hidden="true"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <Transition
                        enter-active-class="transition ease-out duration-200"
                        enter-from-class="opacity-0 translate-y-1"
                        enter-to-class="opacity-100 translate-y-0"
                        leave-active-class="transition ease-in duration-150"
                        leave-from-class="opacity-100 translate-y-0"
                        leave-to-class="opacity-0 translate-y-1"
                    >
                        <div
                            v-if="isDropdownOpen"
                            class="absolute left-0 mt-3 w-56 bg-white border border-gray-100 rounded-xl shadow-2xl py-2 z-50"
                            role="menu"
                        >
                            <Link
                                v-for="cat in categories"
                                :key="cat.id"
                                :href="`/category/${cat.slug}`"
                                class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition font-medium"
                                role="menuitem"
                                @click="isDropdownOpen = false"
                            >
                                {{ cat.name }}
                            </Link>
                        </div>
                    </Transition>
                </div>

                <Link
                    :href="CONFIG.ROUTES.ABOUT"
                    class="text-gray-600 font-medium hover:text-blue-600 transition-colors duration-200"
                >
                    About
                </Link>

                <Link
                    :href="CONFIG.ROUTES.LOGIN"
                    class="text-sm font-bold text-gray-400 uppercase tracking-widest hover:text-blue-600 transition-colors duration-200"
                >
                    Login
                </Link>
            </div>

            <!-- Mobile Menu Button -->
            <button
                class="md:hidden p-2 rounded-lg hover:bg-gray-100 transition"
                @click="toggleMobileMenu"
                :aria-expanded="isMobileMenuOpen"
                aria-label="Toggle menu"
            >
                <svg v-if="!isMobileMenuOpen" class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg v-else class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Mobile Search (visible on small screens) -->
        <div class="md:hidden mt-3">
            <div class="relative">
                <input
                    v-model="searchQuery"
                    @keyup.enter="handleSearch"
                    type="search"
                    placeholder="Search celebrities..."
                    class="bg-gray-50 border border-gray-200 rounded-full text-sm px-10 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all outline-none"
                />
                <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
        </div>

        <!-- Mobile Menu Dropdown -->
        <Transition
            enter-active-class="transition ease-out duration-200"
            enter-from-class="opacity-0 -translate-y-2"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition ease-in duration-150"
            leave-from-class="opacity-100 translate-y-0"
            leave-to-class="opacity-0 -translate-y-2"
        >
            <div v-if="isMobileMenuOpen" class="md:hidden mt-3 bg-white border border-gray-100 rounded-xl shadow-lg py-2">
                <Link
                    :href="CONFIG.ROUTES.HOME"
                    class="block px-4 py-2.5 text-gray-700 font-medium hover:bg-blue-50 hover:text-blue-600 transition"
                    @click="closeMobileMenu"
                >
                    Home
                </Link>
                <div class="border-t border-gray-100 my-1"></div>
                <div class="px-4 py-2">
                    <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Categories</span>
                </div>
                <Link
                    v-for="cat in categories"
                    :key="cat.id"
                    :href="`/category/${cat.slug}`"
                    class="block px-6 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition"
                    @click="closeMobileMenu"
                >
                    {{ cat.name }}
                </Link>
                <div class="border-t border-gray-100 my-1"></div>
                <Link
                    :href="CONFIG.ROUTES.ABOUT"
                    class="block px-4 py-2.5 text-gray-700 font-medium hover:bg-blue-50 hover:text-blue-600 transition"
                    @click="closeMobileMenu"
                >
                    About
                </Link>
                <Link
                    :href="CONFIG.ROUTES.LOGIN"
                    class="block px-4 py-2.5 text-gray-700 font-medium hover:bg-blue-50 hover:text-blue-600 transition"
                    @click="closeMobileMenu"
                >
                    Login
                </Link>
            </div>
        </Transition>
    </nav>
</template>
