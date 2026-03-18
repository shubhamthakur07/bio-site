<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link, router } from '@inertiajs/vue3';

defineProps({ subscribers: Array });
</script>

<template>
    <AuthenticatedLayout>
        <div class="max-w-5xl mx-auto p-6 mt-10">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-3xl font-bold">Email Subscribers ({{ subscribers.length }})</h2>
                <Link :href="route('admin.subscribers.send')" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-bold">
                    Send Newsletter
                </Link>
            </div>

            <div class="bg-white rounded-xl shadow overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-6 py-4">Email Address</th>
                            <th class="px-6 py-4">Joined Date</th>
                            <th class="px-6 py-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="sub in subscribers" :key="sub.id" class="border-b last:border-0">
                            <td class="px-6 py-4 font-medium">{{ sub.email }}</td>
                            <td class="px-6 py-4 text-gray-500">{{ new Date(sub.created_at).toLocaleDateString() }}</td>
                            <td class="px-6 py-4 text-right">
                                <button @click="router.delete(route('admin.subscribers.destroy', sub.id))" class="text-red-500 hover:underline">Remove</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
