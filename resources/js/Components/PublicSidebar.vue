<script setup>
import { Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

// =============================================================================
// Constants
// =============================================================================
const CONFIG = {
    MAX_ITEMS: 5,
    DEFAULT_IMAGE: '/images/default-avatar.png',
    ROUTES: {
        BIOGRAPHY: '/biography/'
    }
};

// =============================================================================
// Props
// =============================================================================
const props = defineProps({
    celebrities: {
        type: Array,
        default: () => [],
        required: true
    },
    categories: {
        type: Array,
        default: () => [],
        required: false
    }
});

// =============================================================================
// Reactive State
// =============================================================================
const imageErrors = ref(new Set());

// =============================================================================
// Computed Properties
// =============================================================================
// Handle paginated data or plain array
const celebritiesList = computed(() => {
    return props.celebrities?.data || props.celebrities || [];
});

const featuredCelebrities = computed(() => {
    return celebritiesList.value
        ?.filter(celeb => celeb.is_featured === 1)
        ?.slice(0, CONFIG.MAX_ITEMS) ?? [];
});

const hasFeaturedCelebrities = computed(() => featuredCelebrities.value.length > 0);

// =============================================================================
// Methods
// =============================================================================
/**
 * Generate biography URL for a celebrity
 * @param {string} slug - Celebrity slug
 * @returns {string} Full URL path
 */
const getBiographyUrl = (slug) => {
    return `${CONFIG.ROUTES.BIOGRAPHY}${slug}`;
};

/**
 * Handle image load error
 * @param {number} id - Celebrity ID
 */
const handleImageError = (id) => {
    imageErrors.value.add(id);
};

/**
 * Get profile image URL or fallback
 * @param {Object} celebrity - Celebrity object
 * @returns {string} Image URL
 */
const getProfileImage = (celebrity) => {
    if (imageErrors.value.has(celebrity.id)) {
        return CONFIG.DEFAULT_IMAGE;
    }
    return celebrity.profile_image
        ? `/storage/${celebrity.profile_image}`
        : CONFIG.DEFAULT_IMAGE;
};

/**
 * Format category name for display
 * @param {Object|null} category - Category object
 * @returns {string} Formatted category name
 */
const getCategoryName = (category) => {
    return category?.name ?? 'Uncategorized';
};

/**
 * Get category URL
 * @param {string} slug - Category slug
 */
const getCategoryUrl = (slug) => {
    return `/category/${slug}`;
};

/**
 * Get display categories (from props or fallback)
 */
const displayCategories = computed(() => {
    return props.categories?.length > 0 ? props.categories : [];
});

const hasCategories = computed(() => displayCategories.value.length > 0);
</script>

<template>
    <aside class="space-y-8" aria-label="Trending Celebrities">
        <!-- Trending Section -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden sticky top-24">
            <!-- Section Header -->
            <div class="bg-gradient-to-r from-amber-500 to-orange-500 px-6 py-4">
                <h3 class="text-lg font-black text-white flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                    </svg>
                    Trending Now
                </h3>
            </div>

            <!-- Celebrity List -->
            <div class="p-4">
                <ul v-if="hasFeaturedCelebrities" class="space-y-3" role="list">
                    <li
                        v-for="(celeb, index) in featuredCelebrities"
                        :key="`trending-${celeb.id}`"
                        class="group"
                    >
                        <Link
                            :href="getBiographyUrl(celeb.slug)"
                            class="flex items-center p-3 rounded-xl hover:bg-gray-50 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        >
                            <!-- Rank Badge -->
                            <span
                                class="flex-shrink-0 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mr-3"
                                :class="index < 3 ? 'bg-amber-100 text-amber-700' : 'bg-gray-100 text-gray-500'"
                            >
                                {{ index + 1 }}
                            </span>

                            <!-- Profile Image -->
                            <div class="flex-shrink-0 relative">
                                <img
                                    :src="getProfileImage(celeb)"
                                    :alt="`${celeb.name} profile`"
                                    class="w-12 h-12 rounded-xl object-cover shadow-sm group-hover:ring-2 group-hover:ring-blue-500 transition-all duration-200"
                                    @error="handleImageError(celeb.id)"
                                    loading="lazy"
                                />
                                <!-- Online indicator -->
                                <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 bg-green-400 border-2 border-white rounded-full"></span>
                            </div>

                            <!-- Info -->
                            <div class="flex-1 min-w-0 ml-3">
                                <h4 class="font-semibold text-gray-900 text-sm truncate group-hover:text-blue-600 transition-colors duration-200">
                                    {{ celeb.name }}
                                </h4>
                                <p class="text-xs text-gray-500 mt-0.5 truncate">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-blue-50 text-blue-600 text-[10px] font-medium">
                                        {{ getCategoryName(celeb.category) }}
                                    </span>
                                </p>
                            </div>

                            <!-- Arrow Icon -->
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="w-4 h-4 text-gray-300 group-hover:text-blue-500 group-hover:translate-x-1 transition-all duration-200 flex-shrink-0 ml-2"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </Link>
                    </li>
                </ul>

                <!-- Empty State -->
                <div
                    v-else
                    class="text-center py-8 px-4"
                    role="status"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="text-sm text-gray-400 italic">
                        No trending stories today.
                    </p>
                    <p class="text-xs text-gray-300 mt-1">
                        Check back later for updates
                    </p>
                </div>
            </div>

            <!-- Footer CTA -->
            <div class="px-4 pb-4" v-if="hasFeaturedCelebrities">
                <Link
                    href="/"
                    class="block w-full text-center py-2.5 px-4 bg-gray-50 hover:bg-gray-100 text-gray-600 hover:text-gray-900 text-sm font-medium rounded-xl transition-colors duration-200"
                >
                    View All Celebrities
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 inline-block ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </Link>
            </div>
        </div>

        <!-- Categories Widget (Dynamic) -->
        <div v-if="hasCategories" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-md font-bold text-gray-900 mb-4 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-purple-500" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M7 14c-1.66 0-3 1.34-3 3 0 1.31-1.16 2-2 2 .92 1.22 2.49 2 4 2 2.21 0 4-1.79 4-4 0-1.66-1.34-3-3-3zm13.71-9.37l-1.34-1.34a.996.996 0 00-1.41 0L9 12.25 11.75 15l8.96-8.96a.996.996 0 000-1.41z"/>
                </svg>
                Explore Categories
            </h3>
            <div class="flex flex-wrap gap-2">
                <Link
                    v-for="category in displayCategories"
                    :key="category.id"
                    :href="getCategoryUrl(category.slug)"
                    class="px-3 py-1.5 text-xs font-medium text-gray-600 bg-gray-100 hover:bg-blue-100 hover:text-blue-700 rounded-lg transition-colors duration-200"
                >
                    {{ category.name }}
                </Link>
            </div>
        </div>
        <!-- Fallback: Show default categories if no data -->
        <div v-else class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-md font-bold text-gray-900 mb-4 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-purple-500" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M7 14c-1.66 0-3 1.34-3 3 0 1.31-1.16 2-2 2 .92 1.22 2.49 2 4 2 2.21 0 4-1.79 4-4 0-1.66-1.34-3-3-3zm13.71-9.37l-1.34-1.34a.996.996 0 00-1.41 0L9 12.25 11.75 15l8.96-8.96a.996.996 0 000-1.41z"/>
                </svg>
                Explore Categories
            </h3>
            <div class="flex flex-wrap gap-2">
                <Link
                    v-for="category in ['Actors', 'Musicians', 'Sports', 'Models', 'Influencers']"
                    :key="category"
                    :href="`/category/${category.toLowerCase()}`"
                    class="px-3 py-1.5 text-xs font-medium text-gray-600 bg-gray-100 hover:bg-blue-100 hover:text-blue-700 rounded-lg transition-colors duration-200"
                >
                    {{ category }}
                </Link>
            </div>
        </div>
    </aside>
</template>
