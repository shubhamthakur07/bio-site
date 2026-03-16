<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useForm, Link } from '@inertiajs/vue3';

const props = defineProps({
    celebrity: Object,
    categories: Array
});

const form = useForm({
    _method: 'post', // Changed to 'post' because we are using form.post below
    name: props.celebrity.name,
    category_id: props.celebrity.category_id,
    profession: props.celebrity.profession,
    biography: props.celebrity.biography,
    birth_date: props.celebrity.birth_date,
    birth_place: props.celebrity.birth_place,
    is_featured: props.celebrity.is_featured == 1, // Handle 1/0 or true/false
    profile_image: null,
});

const submit = () => {
    // We send as a POST but Laravel will use the _method to understand it's an update
    // This is the most stable way to handle file uploads in Laravel + Inertia
    form.post(route('celebrities.update', props.celebrity.id), {
        forceFormData: true,
    });
};
</script>

<template>
    <AuthenticatedLayout>
        <div class="max-w-4xl mx-auto p-8 bg-white shadow-lg rounded-xl mt-10">
            <div class="flex justify-between items-center mb-8 border-b pb-4">
                <h2 class="text-3xl font-bold text-gray-800">Edit Biography: {{ celebrity.name }}</h2>
                <Link :href="route('celebrities.index')" class="text-gray-500 hover:text-gray-700">Cancel</Link>
            </div>

            <form @submit.prevent="submit">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div>
                            <label class="block font-medium text-gray-700">Full Name</label>
                            <input v-model="form.name" type="text" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div>
                            <label class="block font-medium text-gray-700">Category</label>
                            <select v-model="form.category_id" class="w-full border-gray-300 rounded-lg shadow-sm">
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
                            <input v-model="form.birth_place" type="text" class="w-full border-gray-300 rounded-lg shadow-sm">
                        </div>

                        <div>
                            <label class="block font-medium text-gray-700">Change Profile Image</label>
                            <div v-if="celebrity.profile_image" class="mb-2">
                                <img :src="'/storage/' + celebrity.profile_image" class="h-20 w-20 rounded object-cover border" />
                            </div>
                            <input type="file" @input="form.profile_image = $event.target.files[0]" class="w-full text-sm text-gray-500" />
                        </div>
                    </div>
                </div>

                <div class="mt-6">
                    <label class="block font-medium text-gray-700">Detailed Biography</label>
                    <textarea v-model="form.biography" rows="8" class="w-full border-gray-300 rounded-lg shadow-sm mt-1"></textarea>
                </div>

                <div class="mt-6 flex items-center">
                    <input v-model="form.is_featured" type="checkbox" id="featured" class="h-4 w-4 text-blue-600 border-gray-300 rounded">
                    <label for="featured" class="ml-2 block text-sm text-gray-900 font-bold">Mark as Featured</label>
                </div>

                <div class="mt-8 flex justify-end gap-4">
                    <button type="submit" :disabled="form.processing" class="bg-blue-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-blue-700 shadow-lg">
                        {{ form.processing ? 'Updating...' : 'Update Biography' }}
                    </button>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
