<script setup>
import { Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

// =============================================================================
// Components
// =============================================================================
import PublicNavbar from '@/Components/PublicNavbar.vue';
import PublicFooter from '@/Components/PublicFooter.vue';

// =============================================================================
// Constants
// =============================================================================
const CONFIG = {
    ROUTES: {
        HOME: '/',
        BIOGRAPHY: '/biography/'
    }
};

// =============================================================================
// Props
// =============================================================================
const props = defineProps({
    category: {
        type: Object,
        required: true
    },
    celebrities: {
        type: Array,
        default: () => []
    },
    categories: {
        type: Array,
        default: () => []
    }
});

// =============================================================================
// Reactive State
// =============================================================================
const imageErrors = ref(new Set());

// =============================================================================
// Computed Properties
// =============================================================================
const hasCelebrities = computed(() => props.celebrities?.length > 0);

// =============================================================================
// Methods
// =============================================================================
/**
 * Get biography URL
 * @param {string} slug - Celebrity slug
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
 * Get profile image or fallback
 * @param {Object} celebrity - Celebrity object
 */
const getProfileImage = (celebrity) => {
    if (imageErrors.value.has(celebrity.id)) {
        return '/images/default-avatar.png';
    }
    return celebrity.profile_image
        ? `/storage/${celebrity.profile_image}`
        : '/images/default-avatar.png';
};
</script>

<template>
    <div class="bg-gray-50 min-h-screen">
        <PublicNavbar :categories="categories" />

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <!-- Hero Section -->
            <div class="text-center mb-12">
                <span class="inline-flex items-center text-blue-600 font-bold uppercase tracking-widest text-sm bg-blue-50 px-3 py-1.5 rounded-lg">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                    Category
                </span>
                <h1 class="text-4xl md:text-5xl font-black text-gray-900 mt-4 mb-3">
                    {{ category.name }}
                </h1>
                <p class="text-gray-500 text-lg max-w-xl mx-auto">
                    Discover the best biographies in {{ category.name }}
                </p>
            </div>

            <!-- Celebrity Grid -->
            <div v-if="hasCelebrities" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <article
                    v-for="celeb in celebrities"
                    :key="celeb.id"
                    class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group"
                >
                    <!-- Image -->
                    <div class="relative h-64 overflow-hidden bg-gray-200">
                        <img
                            :src="getProfileImage(celeb)"
                            :alt="`${celeb.name} profile`"
                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                            loading="lazy"
                            @error="handleImageError(celeb.id)"
                        />
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>

                    <!-- Content -->
                    <div class="p-6">
                        <h2 class="text-2xl font-bold text-gray-900 group-hover:text-blue-600 transition-colors duration-200">
                            {{ celeb.name }}
                        </h2>
                        <p class="text-gray-500 text-sm mt-1 mb-6">{{ celeb.profession }}</p>

                        <Link
                            :href="getBiographyUrl(celeb.slug)"
                            class="w-full block text-center bg-blue-600 text-white py-2.5 rounded-xl font-semibold hover:bg-blue-700 transition-colors duration-200"
                        >
                            Read Full Story
                        </Link>
                    </div>
                </article>
            </div>

            <!-- Empty State -->
            <div v-else class="text-center py-20 bg-white rounded-2xl shadow-sm border border-gray-100">
                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
                <p class="text-gray-500 text-lg mb-2">No biographies found in this category yet.</p>
                <p class="text-gray-400 text-sm mb-4">Check back later for new content.</p>
                <Link
                    :href="CONFIG.ROUTES.HOME"
                    class="inline-flex items-center text-blue-600 font-bold hover:text-blue-700 transition-colors"
                >
                    Explore all categories
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </Link>
            </div>
        </main>

        <PublicFooter />
    </div>
</template>
