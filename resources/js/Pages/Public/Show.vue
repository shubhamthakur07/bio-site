<script setup>
import { Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

// =============================================================================
// Components
// =============================================================================
import PublicNavbar from '@/Components/PublicNavbar.vue';

// =============================================================================
// Constants
// =============================================================================
const CONFIG = {
    ROUTES: {
        HOME: '/',
        CATEGORY: '/category/'
    }
};

// =============================================================================
// Props
// =============================================================================
const props = defineProps({
    celebrity: {
        type: Object,
        required: true
    },
    categories: {
        type: Array,
        default: () => []
    }
});

// =============================================================================
// Reactive State
// =============================================================================
const imageError = ref(false);

// =============================================================================
// Computed Properties
// =============================================================================
const profileImageUrl = computed(() => {
    if (imageError.value) {
        return '/images/default-avatar.png';
    }
    return props.celebrity.profile_image
        ? `/storage/${props.celebrity.profile_image}`
        : '/images/default-avatar.png';
});

const biographyContent = computed(() => {
    return props.celebrity.biography ?? 'No biography available.';
});

const hasPersonalInfo = computed(() => {
    return props.celebrity.birth_date || props.celebrity.birth_place;
});

// =============================================================================
// Methods
// =============================================================================
/**
 * Handle image load error
 */
const handleImageError = () => {
    imageError.value = true;
};

/**
 * Get category URL
 * @param {string} slug - Category slug
 */
const getCategoryUrl = (slug) => {
    return `${CONFIG.ROUTES.CATEGORY}${slug}`;
};

/**
 * Format date for display
 * @param {string|null} date - Date string
 */
const formatDate = (date) => {
    if (!date) return '';
    return date;
};

/**
 * Copy current page URL to clipboard
 */
const copyLink = async () => {
    try {
        await navigator.clipboard.writeText(window.location.href);
        alert('Link copied to clipboard!');
    } catch (err) {
        console.error('Failed to copy:', err);
    }
};
</script>

<template>
    <div class="bg-gray-50 min-h-screen">
        <PublicNavbar :categories="categories" />

        <main class="max-w-4xl mx-auto px-4 sm:px-6 py-8">
            <!-- Breadcrumb -->
            <nav class="mb-8" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2 text-sm">
                    <li>
                        <Link :href="CONFIG.ROUTES.HOME" class="text-gray-500 hover:text-blue-600 transition-colors">
                            Home
                        </Link>
                    </li>
                    <li class="text-gray-400">/</li>
                    <li>
                        <Link
                            :href="getCategoryUrl(celebrity.category?.slug)"
                            class="text-gray-500 hover:text-blue-600 transition-colors"
                        >
                            {{ celebrity.category?.name ?? 'Uncategorized' }}
                        </Link>
                    </li>
                    <li class="text-gray-400">/</li>
                    <li class="text-gray-900 font-medium truncate" aria-current="page">
                        {{ celebrity.name }}
                    </li>
                </ol>
            </nav>

            <!-- Article -->
            <article class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <!-- Header -->
                <header class="text-center px-6 pt-8 pb-4">
                    <Link
                        :href="getCategoryUrl(celebrity.category?.slug)"
                        class="inline-flex items-center text-blue-600 font-bold uppercase tracking-widest text-sm hover:text-blue-700 transition-colors bg-blue-50 px-3 py-1.5 rounded-lg"
                    >
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        {{ celebrity.category?.name ?? 'Uncategorized' }}
                    </Link>

                    <h1 class="text-4xl md:text-5xl font-black text-gray-900 mt-4 mb-2 leading-tight">
                        {{ celebrity.name }}
                    </h1>
                    <p class="text-xl text-gray-500 font-medium">{{ celebrity.profession }}</p>
                </header>

                <!-- Featured Image -->
                <div v-if="celebrity.profile_image || !imageError" class="px-6 pb-6">
                    <div class="relative rounded-2xl overflow-hidden shadow-2xl">
                        <img
                            :src="profileImageUrl"
                            :alt="`${celebrity.name} - ${celebrity.profession}`"
                            class="w-full h-[400px] md:h-[500px] object-cover"
                            @error="handleImageError"
                        />
                        <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent pointer-events-none"></div>
                    </div>
                    <p class="text-center text-sm text-gray-400 mt-3 italic flex items-center justify-center">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        The life and legacy of {{ celebrity.name }}
                    </p>
                </div>

                <!-- Personal Info Cards -->
                <div v-if="hasPersonalInfo" class="px-6 pb-6">
                    <div class="grid grid-cols-2 gap-4 p-5 bg-gray-50 rounded-xl border border-gray-100">
                        <div v-if="celebrity.birth_date" class="flex items-start">
                            <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center mr-3 flex-shrink-0">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider">Born</span>
                                <span class="text-gray-900 font-semibold">{{ formatDate(celebrity.birth_date) }}</span>
                            </div>
                        </div>
                        <div v-if="celebrity.birth_place" class="flex items-start">
                            <div class="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center mr-3 flex-shrink-0">
                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div>
                                <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider">Birth Place</span>
                                <span class="text-gray-900 font-semibold">{{ celebrity.birth_place }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Biography Content -->
                <div class="px-6 pb-8">
                    <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed
                        first-letter:text-5xl first-letter:font-bold first-letter:mr-3 first-letter:float-left
                        first-letter:text-blue-600 first-letter:font-black
                        prose-headings:text-gray-900 prose-headings:font-bold
                        prose-p:mb-4 prose-p:leading-relaxed
                        prose-a:text-blue-600 prose-a:no-underline hover:prose-a:underline
                        prose-strong:text-gray-900">
                        {{ biographyContent }}
                    </div>
                </div>

                <!-- Share & Tags -->
                <div class="px-6 pb-6">
                    <div class="flex flex-wrap items-center justify-between gap-4 pt-6 border-t border-gray-100">
                        <!-- Share Buttons -->
                        <div class="flex items-center gap-2">
                            <span class="text-sm text-gray-500 font-medium">Share:</span>
                            <button class="w-9 h-9 bg-gray-100 hover:bg-blue-600 hover:text-white rounded-full flex items-center justify-center transition-colors duration-200" aria-label="Share on Facebook">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
                            </button>
                            <button class="w-9 h-9 bg-gray-100 hover:bg-sky-500 hover:text-white rounded-full flex items-center justify-center transition-colors duration-200" aria-label="Share on Twitter">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"/></svg>
                            </button>
                            <button @click="copyLink" class="w-9 h-9 bg-gray-100 hover:bg-green-600 hover:text-white rounded-full flex items-center justify-center transition-colors duration-200" aria-label="Copy link">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            </button>
                        </div>

                        <!-- Tags -->
                        <div class="flex flex-wrap gap-2">
                            <span class="text-sm text-gray-500 font-medium">Tags:</span>
                            <Link
                                v-if="celebrity.category"
                                :href="getCategoryUrl(celebrity.category.slug)"
                                class="px-3 py-1 bg-gray-100 hover:bg-blue-50 text-gray-600 hover:text-blue-600 text-xs font-medium rounded-full transition-colors duration-200"
                            >
                                {{ celebrity.category.name }}
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="px-6 pb-8">
                    <div class="p-5 bg-blue-50 rounded-xl border border-blue-100">
                        <div class="flex items-center">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white font-bold text-lg mr-4">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">This biography was curated by the</p>
                                <p class="text-gray-900 font-semibold">CelebBio Editorial Team</p>
                            </div>
                        </div>
                    </div>
                </div>
            </article>

            <!-- Related Section (Placeholder) -->
            <div class="mt-12">
                <h3 class="text-2xl font-bold text-gray-900 mb-6">More Biographies</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <Link
                        v-for="cat in categories.slice(0, 3)"
                        :key="cat.id"
                        :href="getCategoryUrl(cat.slug)"
                        class="group bg-white rounded-xl p-6 border border-gray-100 hover:shadow-lg hover:border-blue-200 transition-all duration-300"
                    >
                        <h4 class="font-bold text-gray-900 group-hover:text-blue-600 transition-colors">
                            {{ cat.name }}
                        </h4>
                        <p class="text-sm text-gray-500 mt-1">Explore {{ cat.name }} biographies</p>
                    </Link>
                </div>
            </div>
        </main>

        <!-- Back to Top -->
        <div class="fixed bottom-8 right-8">
            <button
                @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
                class="w-12 h-12 bg-blue-600 hover:bg-blue-700 text-white rounded-full shadow-lg flex items-center justify-center transition-all duration-300 hover:scale-110"
                aria-label="Back to top"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
                </svg>
            </button>
        </div>
    </div>
</template>
