<script setup>
import { Link, useForm } from '@inertiajs/vue3';

// =============================================================================
// Constants
// =============================================================================
const form = useForm({
    email: '',
});

const submitNewsletter = () => {
    form.post('/newsletter/subscribe', {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            alert('Thank you for subscribing!');
        },
    });
};

const CONFIG = {
    CURRENT_YEAR: new Date().getFullYear(),
    ROUTES: {
        HOME: '/',
        ABOUT: '/about',
        FEEDBACK: '/feedback',
        LOGIN: '/login'
    },
    SOCIAL: {
        FACEBOOK: '#',
        TWITTER: '#',
        INSTAGRAM: '#'
    }
};

defineProps({
    logo: {
        type: String,
        default: '/storage/logo/Gemini_Generated_Image_1gnxnw1gnxnw1gnx.png'
    }
});

// =============================================================================
// Social Icons (SVG Components inline for performance)
// =============================================================================
const socialLinks = [
    {
        name: 'Facebook',
        url: CONFIG.SOCIAL.FACEBOOK,
        icon: 'M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z',
        color: 'hover:bg-blue-600'
    },
    {
        name: 'Twitter',
        url: CONFIG.SOCIAL.TWITTER,
        icon: 'M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z',
        color: 'hover:bg-sky-400'
    },
    {
        name: 'Instagram',
        url: CONFIG.SOCIAL.INSTAGRAM,
        icon: 'M16 4H8a4 4 0 00-4 4v8a4 4 0 004 4h8a4 4 0 004-4V8a4 4 0 00-4-4zM12 15a3 3 0 110-6 3 3 0 010 6zM17.5 7.5a1 1 0 110-2 1 1 0 010 2z',
        color: 'hover:bg-gradient-to-tr hover:from-yellow-500 hover:to-purple-600'
    }
];

const navLinks = [
    { name: 'Home', href: CONFIG.ROUTES.HOME },
    { name: 'About Us', href: CONFIG.ROUTES.ABOUT },
    { name: 'Feedback', href: CONFIG.ROUTES.FEEDBACK }
];

const legalLinks = [
    { name: 'Admin Login', href: CONFIG.ROUTES.LOGIN },
    { name: 'Privacy Policy', href: '#' }
];
</script>

<template>
    <footer class="bg-gray-900 text-gray-300 mt-24" role="contentinfo">
        <!-- Main Footer Content -->
        <div class="max-w-7xl mx-auto px-4 py-16">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
                <!-- Brand Section -->
                <div class="col-span-1 md:col-span-2">
                    <Link :href="CONFIG.ROUTES.HOME" class="inline-flex items-center group mb-4">
                        <img
                            :src="logo"
                            alt="CelebBio Logo"
                            class="h-10 w-auto mr-2 transition-transform group-hover:scale-105"
                        />
                        <span class="text-2xl font-black text-white tracking-tight">CelebBio</span>
                    </Link>
                    <p class="text-gray-400 max-w-sm leading-relaxed">
                        The world's most trusted source for celebrity biographies, life stories, and deep-dive insights into global icons.
                    </p>

                    <!-- Newsletter Signup (Bonus) -->
                   <div class="mt-6">
        <p class="text-sm text-gray-500 mb-2">Subscribe to our newsletter</p>
        <form class="flex gap-2" @submit.prevent="submitNewsletter">
            <input
                v-model="form.email"
                type="email"
                required
                placeholder="Enter your email"
                class="flex-1 px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-sm text-white focus:ring-2 focus:ring-blue-500 transition"
                :class="{ 'border-red-500': form.errors.email }"
            />
            <button
                type="submit"
                :disabled="form.processing"
                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition disabled:opacity-50"
            >
                {{ form.processing ? '...' : 'Subscribe' }}
            </button>
        </form>
        <p v-if="form.errors.email" class="text-red-500 text-xs mt-1">{{ form.errors.email }}</p>
    </div>
                </div>

                <!-- Navigation Links -->
                <div>
                    <h4 class="text-white font-bold mb-4 uppercase text-xs tracking-widest flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        Navigation
                    </h4>
                    <ul class="space-y-3">
                        <li v-for="link in navLinks" :key="link.name">
                            <Link
                                :href="link.href"
                                class="text-sm text-gray-400 hover:text-blue-400 transition-colors duration-200 inline-flex items-center"
                            >
                                <svg class="w-3 h-3 mr-2 opacity-0 group-hover:opacity-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                                {{ link.name }}
                            </Link>
                        </li>
                    </ul>
                </div>

                <!-- Social Links -->
                <div>
                    <h4 class="text-white font-bold mb-4 uppercase text-xs tracking-widest flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z" />
                        </svg>
                        Follow Us
                    </h4>
                    <div class="flex justify-center md:justify-start space-x-3">
                        <a
                            v-for="social in socialLinks"
                            :key="social.name"
                            :href="social.url"
                            :aria-label="social.name"
                            class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center transition-all duration-200 hover:scale-110"
                            :class="social.color"
                        >
                            <svg
                                class="w-5 h-5 text-gray-400 hover:text-white transition-colors"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" :d="social.icon" />
                            </svg>
                        </a>
                    </div>

                    <!-- Contact Info -->
                    <div class="mt-6">
                        <p class="text-xs text-gray-500 mb-2">Contact us</p>
                        <a
                            href="mailto:hello@celebbio.com"
                            class="text-sm text-gray-400 hover:text-blue-400 transition-colors duration-200"
                        >
                            hello@celebbio.com
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="border-t border-gray-800">
            <div class="max-w-7xl mx-auto px-4 py-6 flex flex-col md:flex-row justify-between items-center">
                <p class="text-xs text-gray-500">
                    &copy; {{ CONFIG.CURRENT_YEAR }} CelebBio Portal. All rights reserved.
                </p>
                <div class="flex space-x-6 mt-4 md:mt-0">
                    <Link
                        v-for="link in legalLinks"
                        :key="link.name"
                        :href="link.href"
                        class="text-xs text-gray-500 hover:text-gray-300 transition-colors duration-200"
                    >
                        {{ link.name }}
                    </Link>
                </div>
            </div>
        </div>

        <!-- Back to Top Button -->
        <button
            @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
            class="fixed bottom-6 right-6 w-12 h-12 bg-blue-600 hover:bg-blue-700 text-white rounded-full shadow-lg flex items-center justify-center transition-all duration-300 hover:scale-110 z-50"
            aria-label="Back to top"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
            </svg>
        </button>
    </footer>
</template>
