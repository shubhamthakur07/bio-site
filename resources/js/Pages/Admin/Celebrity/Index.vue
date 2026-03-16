<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link, router } from '@inertiajs/vue3';

defineProps({ celebrities: Array });

const deleteCelebrity = (id) => {
    if (confirm("Are you sure you want to delete this biography?")) {
        router.delete(route('celebrities.destroy', id));
    }
};
</script>

<template>
    <AuthenticatedLayout>
        <div class="max-w-7xl mx-auto p-6 mt-10">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold">All Celebrity Biographies</h2>
                <Link :href="route('celebrities.create')" class="bg-blue-600 text-white px-4 py-2 rounded shadow">
                    + Add New
                </Link>
            </div>

            <div class="bg-white shadow overflow-hidden rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Image</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="celeb in celebrities" :key="celeb.id">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <img :src="'/storage/' + celeb.profile_image" class="h-10 w-10 rounded-full object-cover" v-if="celeb.profile_image" />
                                <div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center text-xs" v-else>N/A</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">{{ celeb.name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-500">{{ celeb.category.name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <Link :href="route('celebrities.edit', celeb.id)" class="text-indigo-600 hover:text-indigo-900 mr-4">Edit</Link>
                                <button @click="deleteCelebrity(celeb.id)" class="text-red-600 hover:text-red-900">Delete</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
