<script setup>
import { computed, ref } from 'vue';

// =============================================================================
// Components
// =============================================================================
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useForm, Link } from '@inertiajs/vue3';

// =============================================================================
// Constants
// =============================================================================
const CONFIG = {
    ROUTES: {
        INDEX: '/admin/celebrities'
    }
};

// =============================================================================
// Props
// =============================================================================
const props = defineProps({
    celebrity: {
        type: Object,
        required: true
    },
    categories: {
        type: Array,
        default: () => []
    }
});

// =============================================================================
// Form State
// =============================================================================
const form = useForm({
    _method: 'post',
    name: props.celebrity.name,
    category_id: props.celebrity.category_id,
    profession: props.celebrity.profession,
    biography: props.celebrity.biography,
    birth_date: props.celebrity.birth_date,
    birth_place: props.celebrity.birth_place,
    is_featured: props.celebrity.is_featured === 1 || props.celebrity.is_featured === true,
    profile_image: null,
});

// =============================================================================
// Reactive State
// =============================================================================
const imagePreview = ref(null);
const showNewImage = ref(false);

// =============================================================================
// Computed Properties
// =============================================================================
const isValid = computed(() => {
    return form.name && form.category_id && form.profession && form.biography;
});

const currentImageUrl = computed(() => {
    return props.celebrity.profile_image
        ? `/storage/${props.celebrity.profile_image}`
        : null;
});

// =============================================================================
// Methods
// =============================================================================
/**
 * Handle file selection and preview
 * @param {Event} event - File input event
 */
const handleFileChange = (event) => {
    const file = event.target.files[0];
    if (file) {
        form.profile_image = file;
        showNewImage.value = true;
        // Create preview
        const reader = new FileReader();
        reader.onload = (e) => {
            imagePreview.value = e.target.result;
        };
        reader.readAsDataURL(file);
    }
};

/**
 * Remove selected/new image
 */
const removeImage = () => {
    form.profile_image = null;
    imagePreview.value = null;
    showNewImage.value = false;
    // Reset file input
    const fileInput = document.querySelector('input[type="file"]');
    if (fileInput) fileInput.value = '';
};

/**
 * Submit form
 */
/**
 * Submit form
 */
const submit = () => {
    // Transform boolean to integer (1 or 0) for the backend
    form.transform((data) => ({
        ...data,
        is_featured: data.is_featured ? 1 : 0,
    })).post(route('celebrities.update', props.celebrity.id), {
        forceFormData: true,
        onSuccess: () => {
            // Optional: Show a success message
        },
        onError: (errors) => {
            console.error('Form errors:', errors);
        }
    });
};
</script>

<template>
    <AuthenticatedLayout>
        <div class="max-w-4xl mx-auto p-6 md:p-8">
            <!-- Header -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 px-8 py-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-bold text-white">Edit Biography</h2>
                            <p class="text-indigo-100 text-sm mt-1">Update celebrity information</p>
                        </div>
                        <Link
                            :href="CONFIG.ROUTES.INDEX"
                            class="inline-flex items-center px-4 py-2 bg-white/20 hover:bg-white/30 text-white text-sm font-medium rounded-lg transition-colors duration-200"
                        >
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            Back to List
                        </Link>
                    </div>
                </div>

                <!-- Celebrity Name Badge -->
                <div class="bg-indigo-50 px-8 py-3 border-b border-indigo-100">
                    <span class="text-sm font-medium text-indigo-700">Editing:</span>
                    <span class="text-lg font-bold text-indigo-900 ml-2">{{ celebrity.name }}</span>
                </div>

                <!-- Form -->
                <form @submit.prevent="submit" enctype="multipart/form-data" class="p-8">
                    <!-- Profile Image Section -->
                    <div class="mb-8">
                        <label class="block text-sm font-semibold text-gray-700 mb-3">Profile Image</label>
                        <div class="flex items-start gap-6">
                            <!-- Current Image Preview -->
                            <div class="flex-shrink-0">
                                <div class="relative w-32 h-32 rounded-2xl overflow-hidden bg-gray-100 border-2 border-dashed border-gray-300">
                                    <img
                                        v-if="imagePreview || (currentImageUrl && !showNewImage)"
                                        :src="imagePreview || currentImageUrl"
                                        :alt="celebrity.name"
                                        class="w-full h-full object-cover"
                                    />
                                    <div v-else class="w-full h-full flex items-center justify-center">
                                        <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <!-- Featured badge -->
                                    <span
                                        v-if="form.is_featured"
                                        class="absolute top-2 right-2 w-5 h-5 bg-amber-400 rounded-full flex items-center justify-center"
                                        title="Featured"
                                    >
                                        <svg class="w-3 h-3 text-amber-900" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                    </span>
                                </div>
                                <button
                                    v-if="imagePreview"
                                    @click="removeImage"
                                    type="button"
                                    class="mt-2 w-full text-center text-xs text-red-500 hover:text-red-700 font-medium"
                                >
                                    Remove New Image
                                </button>
                            </div>

                            <!-- File Input -->
                            <div class="flex-1">
                                <input
                                    type="file"
                                    @change="handleFileChange"
                                    accept="image/*"
                                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-3 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition-colors duration-200"
                                />
                                <p class="text-xs text-gray-400 mt-2">Recommended: Square image, at least 400x400px. Max size: 2MB.</p>
                                <p v-if="currentImageUrl && !showNewImage" class="text-xs text-green-600 mt-1">
                                    Current image will be kept unless you upload a new one.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Two Column Fields -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <!-- Name -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Full Name <span class="text-red-500">*</span>
                            </label>
                            <input
                                v-model="form.name"
                                type="text"
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all outline-none"
                                :class="{ 'border-red-300': form.errors.name }"
                                placeholder="Enter full name"
                            />
                            <p v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</p>
                        </div>

                        <!-- Category -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Category <span class="text-red-500">*</span>
                            </label>
                            <select
                                v-model="form.category_id"
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all outline-none"
                                :class="{ 'border-red-300': form.errors.category_id }"
                            >
                                <option value="">Select Category</option>
                                <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                            </select>
                            <p v-if="form.errors.category_id" class="text-red-500 text-xs mt-1">{{ form.errors.category_id }}</p>
                        </div>

                        <!-- Profession -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Profession <span class="text-red-500">*</span>
                            </label>
                            <input
                                v-model="form.profession"
                                type="text"
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all outline-none"
                                :class="{ 'border-red-300': form.errors.profession }"
                                placeholder="e.g., Actor, Singer, Athlete"
                            />
                            <p v-if="form.errors.profession" class="text-red-500 text-xs mt-1">{{ form.errors.profession }}</p>
                        </div>

                        <!-- Birth Date -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Birth Date</label>
                            <input
                                v-model="form.birth_date"
                                type="date"
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all outline-none"
                            />
                        </div>

                        <!-- Birth Place -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Birth Place</label>
                            <input
                                v-model="form.birth_place"
                                type="text"
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all outline-none"
                                placeholder="City, Country"
                            />
                        </div>
                    </div>

                    <!-- Biography -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Detailed Biography <span class="text-red-500">*</span>
                        </label>
                        <textarea
                            v-model="form.biography"
                            rows="10"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all outline-none resize-none"
                            :class="{ 'border-red-300': form.errors.biography }"
                            placeholder="Write their life story here..."
                        ></textarea>
                        <p v-if="form.errors.biography" class="text-red-500 text-xs mt-1">{{ form.errors.biography }}</p>
                        <p class="text-xs text-gray-400 mt-1">{{ form.biography?.length ?? 0 }} characters</p>
                    </div>

                    <!-- Featured Toggle -->
                    <div class="bg-gray-50 rounded-xl p-4 mb-8">
                        <div class="flex items-center">
                            <div class="flex items-center h-5">
                                <input
                                    v-model="form.is_featured"
                                    type="checkbox"
                                    id="featured"
                                    class="h-5 w-5 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500"
                                />
                            </div>
                            <div class="ml-3">
                                <label for="featured" class="text-sm font-semibold text-gray-700">Mark as Featured</label>
                                <p class="text-xs text-gray-500">Featured biographies appear on the homepage and sidebar</p>
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex items-center justify-end gap-4 pt-4 border-t border-gray-100">
                        <Link
                            :href="CONFIG.ROUTES.INDEX"
                            class="px-6 py-3 text-gray-600 font-medium hover:text-gray-800 transition-colors duration-200"
                        >
                            Cancel
                        </Link>
                        <button
                            type="submit"
                            :disabled="form.processing || !isValid"
                            class="px-8 py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-200 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200 flex items-center"
                        >
                            <svg v-if="form.processing" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            {{ form.processing ? 'Updating...' : 'Update Biography' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
