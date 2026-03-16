<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useForm } from '@inertiajs/vue3';

defineProps({ categories: Array });

const form = useForm({
    name: '',
    category_id: '',
    profession: '',
    biography: '',
    birth_date: '',
    birth_place: '',
    is_featured: false,
    profile_image: null,
});

const submit = () => {
    form.post(route('celebrities.store'), {
        forceFormData: true, // Required for file uploads
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <AuthenticatedLayout>
        <div class="max-w-4xl mx-auto p-8 bg-white shadow-lg rounded-xl mt-10">
            <h2 class="text-3xl font-bold mb-8 text-gray-800 border-b pb-4">Add Celebrity Biography</h2>

            <form @submit.prevent="submit" enctype="multipart/form-data">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div>
                            <label class="block font-medium text-gray-700">Full Name</label>
                            <input v-model="form.name" type="text" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div>
                            <label class="block font-medium text-gray-700">Category</label>
                            <select v-model="form.category_id" class="w-full border-gray-300 rounded-lg shadow-sm">
                                <option value="">Select Category</option>
                                <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-medium text-gray-700">Profession</label>
                            <input v-model="form.profession" type="text" class="w-full border-gray-300 rounded-lg shadow-sm">
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block font-medium text-gray-700">Birth Date</label>
                            <input v-model="form.birth_date" type="date" class="w-full border-gray-300 rounded-lg shadow-sm">
                        </div>

                        <div>
                            <label class="block font-medium text-gray-700">Birth Place</label>
                            <input v-model="form.birth_place" type="text" class="w-full border-gray-300 rounded-lg shadow-sm" placeholder="City, Country">
                        </div>

                        <div>
                            <label class="block font-medium text-gray-700">Profile Image</label>
                            <input type="file" @input="form.profile_image = $event.target.files[0]" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" />
                        </div>
                    </div>
                </div>

                <div class="mt-6">
                    <label class="block font-medium text-gray-700">Detailed Biography</label>
                    <textarea v-model="form.biography" rows="8" class="w-full border-gray-300 rounded-lg shadow-sm mt-1" placeholder="Write their life story here..."></textarea>
                </div>

                <div class="mt-6 flex items-center">
                    <input v-model="form.is_featured" type="checkbox" id="featured" class="h-4 w-4 text-blue-600 border-gray-300 rounded">
                    <label for="featured" class="ml-2 block text-sm text-gray-900 font-bold">Mark as Featured (Show on Homepage)</label>
                </div>

                <div class="mt-8 flex justify-end">
                    <button type="submit" :disabled="form.processing" class="bg-blue-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-blue-700 transition shadow-lg">
                        {{ form.processing ? 'Saving...' : 'Publish Biography' }}
                    </button>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
