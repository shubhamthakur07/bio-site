<script setup>
import { Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

// =============================================================================
// Components
// =============================================================================
import PublicNavbar from '@/Components/PublicNavbar.vue';
import PublicSidebar from '@/Components/PublicSidebar.vue';
import PublicFooter from '@/Components/PublicFooter.vue';
import Pagination from '@/Components/Pagination.vue';

// =============================================================================
// Constants
// =============================================================================
const CONFIG = {
    ROUTES: {
        BIOGRAPHY: '/biography/'
    },
    GRID_COLS: {
        DEFAULT: 1,
        MD: 2,
        LG: 3
    }
};

// =============================================================================
// Props
// =============================================================================
const props = defineProps({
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
// Get the actual celebrities array from paginated response
const celebritiesList = computed(() => {
    return props.celebrities?.data || props.celebrities || [];
});

const sortedCelebrities = computed(() => {
    const celebrities = celebritiesList.value;
    return [...celebrities].sort((a, b) => {
        // Sort by featured first, then by creation date
        if (b.is_featured === a.is_featured) {
            return new Date(b.created_at) - new Date(a.created_at);
        }
        return b.is_featured - a.is_featured;
    });
});

// Pagination links from Laravel paginator
const paginationLinks = computed(() => props.celebrities?.links || []);

const hasCelebrities = computed(() => sortedCelebrities.value.length > 0);

// =============================================================================
// Methods
// =============================================================================
/**
 * Get biography URL for a celebrity
 * @param {string} slug - Celebrity slug
 */
const getBiographyUrl = (slug) => {
    return `${CONFIG.ROUTES.BIOGRAPHY}${slug}`;
};

/**
 * Get author initials
 * @param {string|null} name - Author name
 */
const getAuthorInitials = (name) => {
    return name?.charAt(0).toUpperCase() ?? 'A';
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
                <h1 class="text-4xl md:text-5xl font-black text-gray-900 mb-3">
                    Global Icons
                </h1>
                <p class="text-gray-500 text-lg max-w-2xl mx-auto">
                    Discover the true stories behind the world's most famous people.
                </p>
            </div>

            <!-- Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <!-- Main Content -->
                <div class="lg:col-span-8">
                    <!-- Empty State -->
                    <div v-if="!hasCelebrities" class="text-center py-16">
                        <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <p class="text-gray-500 text-lg">No celebrities found.</p>
                        <p class="text-gray-400 text-sm mt-1">Check back later for updates.</p>
                    </div>

                    <!-- Celebrity Grid -->
                    <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 xl:grid-cols-3 gap-6">
                        <article
                            v-for="(celeb, index) in sortedCelebrities"
                            :key="celeb.id"
                            class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group"
                        >
                            <!-- Image Section -->
                            <div class="relative h-64 overflow-hidden bg-gray-200">
                                <img
                                    :src="getProfileImage(celeb)"
                                    :alt="`${celeb.name} profile`"
                                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                    loading="lazy"
                                    @error="handleImageError(celeb.id)"
                                />
                                <!-- Gradient Overlay -->
                                <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

                                <!-- Featured Badge -->
                                <span
                                    v-if="celeb.is_featured"
                                    class="absolute top-4 left-4 bg-amber-400 text-amber-900 text-[10px] font-bold px-2.5 py-1 rounded-md uppercase tracking-wide flex items-center gap-1"
                                >
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                    Featured
                                </span>

                                <!-- Quick View Button -->
                                <Link
                                    :href="getBiographyUrl(celeb.slug)"
                                    class="absolute bottom-4 right-4 w-10 h-10 bg-white/90 hover:bg-white rounded-full flex items-center justify-center shadow-lg opacity-0 group-hover:opacity-100 transition-all duration-300 translate-y-2 group-hover:translate-y-0"
                                    :aria-label="`Read ${celeb.name}'s biography`"
                                >
                                    <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </Link>
                            </div>

                            <!-- Content Section -->
                            <div class="p-5">
                                <!-- Category -->
                                <div class="flex justify-between items-start mb-2">
                                    <span class="text-xs font-bold text-blue-600 uppercase tracking-widest bg-blue-50 px-2 py-1 rounded-md">
                                        {{ celeb.category?.name ?? 'Uncategorized' }}
                                    </span>
                                </div>

                                <!-- Name & Profession -->
                                <h2 class="text-xl font-bold text-gray-900 leading-tight group-hover:text-blue-600 transition-colors duration-200">
                                    {{ celeb.name }}
                                </h2>
                                <p class="text-gray-500 text-sm mt-1 mb-4">{{ celeb.profession }}</p>

                                <!-- Author Info -->
                                <div class="flex items-center space-x-2 mb-4 border-t border-gray-50 pt-4">
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white text-xs font-bold">
                                        {{ getAuthorInitials(celeb.user?.name) }}
                                    </div>
                                    <span class="text-xs text-gray-400">
                                        By <span class="font-semibold text-gray-600">{{ celeb.user?.name ?? 'Anonymous' }}</span>
                                    </span>
                                </div>

                                <!-- Read Button -->
                                <Link
                                    :href="getBiographyUrl(celeb.slug)"
                                    class="w-full block text-center bg-gray-900 text-white py-2.5 rounded-xl font-semibold hover:bg-blue-600 transition-colors duration-200 shadow-md hover:shadow-lg"
                                >
                                    Read Biography
                                </Link>
                            </div>
                        </article>
                    </div>

                    <!-- Pagination -->
                    <Pagination :links="paginationLinks" />
                </div>

                <!-- Sidebar -->
                <aside class="lg:col-span-4">
                    <div class="sticky top-28">
                        <PublicSidebar :celebrities="celebrities" :categories="categories" />
                    </div>
                </aside>
            </div>
        </main>

        <PublicFooter />
    </div>
</template>
