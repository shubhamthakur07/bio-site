<script setup>
import { Link } from '@inertiajs/vue3';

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
        CONTACT: '/feedback'
    },
    FEATURES: [
        {
            title: 'Accurate Biographies',
            description: 'Every detail is researched and verified to ensure accuracy.',
            icon: 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'
        },
        {
            title: 'In-Depth Stories',
            description: 'We go beyond the surface to tell the complete story.',
            icon: 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'
        },
        {
            title: 'Regular Updates',
            description: 'New stories added daily to keep you informed.',
            icon: 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'
        }
    ],
    TEAM: [
        { role: 'Editor in Chief', name: 'Sarah Johnson' },
        { role: 'Senior Writer', name: 'Michael Chen' },
        { role: 'Research Lead', name: 'Emily Rodriguez' }
    ]
};

// =============================================================================
// Props
// =============================================================================
defineProps({
    categories: {
        type: Array,
        default: () => []
    }
});
</script>

<template>
    <div class="bg-gray-50 min-h-screen">
        <PublicNavbar :categories="categories" />

        <main class="max-w-4xl mx-auto px-4 sm:px-6 py-16">
            <!-- Hero Section -->
            <div class="text-center mb-16">
                <span class="inline-flex items-center text-blue-600 font-bold uppercase tracking-widest text-sm bg-blue-50 px-3 py-1.5 rounded-lg mb-4">
                    About Us
                </span>
                <h1 class="text-4xl md:text-5xl font-black text-gray-900 mb-6">
                    About CelebBio
                </h1>
                <p class="text-xl text-gray-500 leading-relaxed max-w-2xl mx-auto">
                    Your premier source for accurate, in-depth, and inspiring biographies of global icons.
                </p>
            </div>

            <!-- Main Content -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 md:p-12 mb-12">
                <div class="prose prose-lg max-w-none text-gray-700">
                    <p class="text-lg leading-relaxed mb-6">
                        CelebBio is your premier source for accurate, in-depth, and inspiring biographies of global icons.
                        From Hollywood legends to tech visionaries, we tell the stories that shaped history.
                    </p>
                    <p class="text-lg leading-relaxed mb-6">
                        Our team of dedicated writers researches every detail to ensure you get the true story behind the fame.
                        We believe in the power of storytelling and the importance of understanding the journeys that made these figures who they are today.
                    </p>
                    <p class="text-lg leading-relaxed">
                        Whether you're looking for in-depth profiles of your favorite celebrities, exploring new figures,
                        or learning about the untold stories behind the headlines, CelebBio has you covered.
                    </p>
                </div>
            </div>

            <!-- Features Grid -->
            <div class="mb-16">
                <h2 class="text-2xl font-bold text-gray-900 text-center mb-8">Why Choose CelebBio?</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div
                        v-for="feature in CONFIG.FEATURES"
                        :key="feature.title"
                        class="bg-white rounded-xl p-6 border border-gray-100 hover:shadow-lg transition-shadow duration-300"
                    >
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="feature.icon" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">{{ feature.title }}</h3>
                        <p class="text-gray-500">{{ feature.description }}</p>
                    </div>
                </div>
            </div>

            <!-- Stats Section -->
            <div class="bg-gradient-to-br from-blue-600 to-purple-700 rounded-2xl p-8 md:p-12 mb-12">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                    <div>
                        <div class="text-4xl font-black text-white mb-2">500+</div>
                        <div class="text-blue-100 text-sm font-medium">Biographies</div>
                    </div>
                    <div>
                        <div class="text-4xl font-black text-white mb-2">50+</div>
                        <div class="text-blue-100 text-sm font-medium">Categories</div>
                    </div>
                    <div>
                        <div class="text-4xl font-black text-white mb-2">100K+</div>
                        <div class="text-blue-100 text-sm font-medium">Monthly Readers</div>
                    </div>
                    <div>
                        <div class="text-4xl font-black text-white mb-2">24/7</div>
                        <div class="text-blue-100 text-sm font-medium">Updates</div>
                    </div>
                </div>
            </div>

            <!-- CTA -->
            <div class="text-center">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Have feedback or suggestions?</h3>
                <Link
                    :href="CONFIG.ROUTES.CONTACT"
                    class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition-colors duration-200"
                >
                    Contact Us
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </Link>
            </div>
        </main>

        <PublicFooter />
    </div>
</template>
