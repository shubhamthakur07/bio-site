<script setup>
import PublicNavbar from '@/Components/PublicNavbar.vue';
import { useForm } from '@inertiajs/vue3';

defineProps({ categories: Array });

const form = useForm({ name: '', email: '', message: '' });

const submit = () => {
    form.post('/feedback', { onSuccess: () => form.reset() });
};
</script>

<template>
    <div class="bg-gray-50 min-h-screen">
        <PublicNavbar :categories="categories" />
        <main class="max-w-xl mx-auto px-4 py-16">
            <h1 class="text-3xl font-bold mb-8">Send us Feedback</h1>
            <div v-if="$page.props.flash.message" class="bg-green-100 text-green-700 p-4 rounded-lg mb-6">
                {{ $page.props.flash.message }}
            </div>
            <form @submit.prevent="submit" class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                <div class="mb-4">
                    <label class="block text-sm font-bold mb-2">Name</label>
                    <input v-model="form.name" type="text" class="w-full border-gray-300 rounded-lg shadow-sm" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-bold mb-2">Email</label>
                    <input v-model="form.email" type="email" class="w-full border-gray-300 rounded-lg shadow-sm" required>
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-bold mb-2">Message</label>
                    <textarea v-model="form.message" rows="5" class="w-full border-gray-300 rounded-lg shadow-sm" required></textarea>
                </div>
                <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-bold hover:bg-blue-700 transition">
                    Submit Feedback
                </button>
            </form>
        </main>
    </div>
</template>
