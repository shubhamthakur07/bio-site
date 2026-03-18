<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useForm } from '@inertiajs/vue3';

const form = useForm({
    subject: '',
    content: ''
});

const submit = () => {
    if(confirm('Are you sure? This will send an email to ALL subscribers.')) {
        form.post(route('admin.subscribers.send.process'));
    }
};
</script>

<template>
    <AuthenticatedLayout>
        <div class="max-w-3xl mx-auto p-6 mt-10">
            <h2 class="text-3xl font-bold mb-6">Draft Newsletter</h2>

            <form @submit.prevent="submit" class="bg-white p-8 rounded-xl shadow-sm space-y-6">
                <div>
                    <label class="block font-bold mb-2">Subject Line</label>
                    <input v-model="form.subject" type="text" class="w-full border-gray-300 rounded-lg" placeholder="e.g. New Biography: The life of..." required>
                </div>
                <div>
                    <label class="block font-bold mb-2">Email Content</label>
                    <textarea v-model="form.content" rows="10" class="w-full border-gray-300 rounded-lg" placeholder="Write your message here..." required></textarea>
                </div>
                <button type="submit" :disabled="form.processing" class="w-full bg-blue-600 text-white py-4 rounded-lg font-bold">
                    {{ form.processing ? 'Sending Emails...' : 'Broadcast to Subscribers' }}
                </button>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
