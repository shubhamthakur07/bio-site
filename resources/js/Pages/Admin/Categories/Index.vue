<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useForm, router, Link } from '@inertiajs/vue3';

defineProps({ categories: Array });

const form = useForm({ name: '' });

const submit = () => {
    form.post(route('categories.store'), {
        onSuccess: () => form.reset(),
    });
};

const deleteCategory = (id) => {
    if (confirm("Are you sure? This will delete all biographies linked to this category!")) {
        router.delete(route('categories.destroy', id));
    }
};
</script>

<template>
    <AuthenticatedLayout>
        <div class="max-w-7xl mx-auto p-6 mt-10">

            <div class="flex justify-between items-center mb-8">
                <h2 class="text-3xl font-extrabold text-gray-900">Manage Categories</h2>
                <div class="text-sm text-gray-500">Total: {{ categories.length }}</div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <div class="lg:col-span-1">
                    <div class="bg-white p-6 shadow-lg rounded-xl border border-gray-100">
                        <h3 class="text-lg font-bold mb-4 text-gray-800">Add New Category</h3>
                        <form @submit.prevent="submit">
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Category Name</label>
                                <input v-model="form.name" type="text" placeholder="e.g. Musicians"
                                       class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                            </div>
                            <button class="w-full bg-blue-600 text-white px-4 py-2.5 rounded-lg font-bold shadow hover:bg-blue-700 transition" :disabled="form.processing">
                                {{ form.processing ? 'Saving...' : 'Save Category' }}
                            </button>
                        </form>
                    </div>
                </div>

                <div class="lg:col-span-2">
                    <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-100">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Category Name</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Slug</th>
                                    <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="category in categories" :key="category.id" class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-bold text-gray-900">{{ category.name }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs font-mono bg-gray-100 text-gray-600 rounded">
                                            {{ category.slug }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <button @click="deleteCategory(category.id)" class="text-red-600 hover:text-red-900 bg-red-50 px-3 py-1 rounded-md transition">
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                                <tr v-if="categories.length === 0">
                                    <td colspan="3" class="px-6 py-10 text-center text-gray-500 italic">
                                        No categories found. Start by adding one on the left.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
