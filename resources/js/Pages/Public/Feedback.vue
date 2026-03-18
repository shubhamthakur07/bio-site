<script setup>
import { computed } from 'vue';

// =============================================================================
// Components
// =============================================================================
import PublicNavbar from '@/Components/PublicNavbar.vue';
import PublicFooter from '@/Components/PublicFooter.vue';
import { useForm } from '@inertiajs/vue3';

// =============================================================================
// Constants
// =============================================================================
const CONFIG = {
    ROUTES: {
        FEEDBACK: '/feedback'
    },
    PLACEHOLDERS: {
        NAME: 'Your Name',
        EMAIL: 'your@email.com',
        MESSAGE: 'Tell us what you think...'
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
    flash: {
        type: Object,
        default: () => ({})
    }
});

// =============================================================================
// Form
// =============================================================================
const form = useForm({
    name: '',
    email: '',
    message: ''
});

// =============================================================================
// Methods
// =============================================================================
const submit = () => {
    form.post(CONFIG.ROUTES.FEEDBACK, {
        onSuccess: () => {
            form.reset();
        }
    });
};

// Check if form has errors
const hasErrors = computed(() => {
    return form.errors && Object.keys(form.errors).length > 0;
});
</script>

<template>
    <div class="bg-gray-50 min-h-screen">
        <PublicNavbar :categories="categories" />

        <main class="max-w-xl mx-auto px-4 sm:px-6 py-16">
            <!-- Header -->
            <div class="text-center mb-8">
                <span class="inline-flex items-center text-blue-600 font-bold uppercase tracking-widest text-sm bg-blue-50 px-3 py-1.5 rounded-lg mb-4">
                    Get in Touch
                </span>
                <h1 class="text-3xl md:text-4xl font-black text-gray-900 mb-3">
                    Send us Feedback
                </h1>
                <p class="text-gray-500">
                    We value your opinion. Let us know how we can improve.
                </p>
            </div>

            <!-- Success Message -->
            <Transition
                enter-active-class="transition ease-out duration-300"
                enter-from-class="opacity-0 -translate-y-2"
                enter-to-class="opacity-100 translate-y-0"
                leave-active-class="transition ease-in duration-200"
                leave-from-class="opacity-100 translate-y-0"
                leave-to-class="opacity-0 -translate-y-2"
            >
                <div
                    v-if="flash?.message"
                    class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 flex items-center"
                >
                    <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ flash.message }}</span>
                </div>
            </Transition>

            <!-- Form -->
            <form
                @submit.prevent="submit"
                class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100"
            >
                <!-- Name Field -->
                <div class="mb-5">
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                        Name
                        <span class="text-red-500">*</span>
                    </label>
                    <input
                        id="name"
                        v-model="form.name"
                        type="text"
                        :placeholder="CONFIG.PLACEHOLDERS.NAME"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none"
                        :class="{ 'border-red-300': form.errors.name }"
                        required
                        aria-required="true"
                    />
                    <p v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</p>
                </div>

                <!-- Email Field -->
                <div class="mb-5">
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                        Email
                        <span class="text-red-500">*</span>
                    </label>
                    <input
                        id="email"
                        v-model="form.email"
                        type="email"
                        :placeholder="CONFIG.PLACEHOLDERS.EMAIL"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none"
                        :class="{ 'border-red-300': form.errors.email }"
                        required
                        aria-required="true"
                    />
                    <p v-if="form.errors.email" class="text-red-500 text-xs mt-1">{{ form.errors.email }}</p>
                </div>

                <!-- Message Field -->
                <div class="mb-6">
                    <label for="message" class="block text-sm font-semibold text-gray-700 mb-2">
                        Message
                        <span class="text-red-500">*</span>
                    </label>
                    <textarea
                        id="message"
                        v-model="form.message"
                        rows="5"
                        :placeholder="CONFIG.PLACEHOLDERS.MESSAGE"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none resize-none"
                        :class="{ 'border-red-300': form.errors.message }"
                        required
                        aria-required="true"
                    ></textarea>
                    <p v-if="form.errors.message" class="text-red-500 text-xs mt-1">{{ form.errors.message }}</p>
                </div>

                <!-- Submit Button -->
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full bg-blue-600 text-white py-3.5 px-6 rounded-xl font-bold hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200 flex items-center justify-center"
                >
                    <svg v-if="form.processing" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    {{ form.processing ? 'Sending...' : 'Submit Feedback' }}
                </button>

                <!-- Privacy Note -->
                <p class="text-xs text-gray-400 text-center mt-4">
                    By submitting, you agree to our Privacy Policy. We'll never share your information.
                </p>
            </form>

            <!-- Alternative Contact -->
            <div class="mt-8 text-center">
                <p class="text-gray-500 text-sm mb-2">Prefer email?</p>
                <a
                    href="mailto:feedback@celebbio.com"
                    class="text-blue-600 font-semibold hover:text-blue-700 transition-colors"
                >
                    feedback@celebbio.com
                </a>
            </div>
        </main>

        <PublicFooter />
    </div>
</template>
