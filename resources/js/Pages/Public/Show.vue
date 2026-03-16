<script setup>
import { Link } from '@inertiajs/vue3';
import PublicNavbar from '@/Components/PublicNavbar.vue';


// Define categories in props
defineProps({
    celebrity: Object,
    categories: Array
});

</script>

<template>
    <div class="bg-white min-h-screen">
        <PublicNavbar :categories="categories" />

        <article class="max-w-3xl mx-auto px-4 py-8">
            <header class="text-center mb-10">
                <span class="text-blue-600 font-bold uppercase tracking-widest text-sm">{{ celebrity.category.name }}</span>
                <h1 class="text-5xl font-black text-gray-900 mt-2">{{ celebrity.name }}</h1>
                <p class="text-xl text-gray-500 mt-4">{{ celebrity.profession }}</p>
            </header>

            <div v-if="celebrity.profile_image" class="mb-12">
                <img
                    :src="'/storage/' + celebrity.profile_image"
                    :alt="celebrity.name"
                    class="w-full h-[500px] object-cover rounded-2xl shadow-2xl mx-auto"
                />
                <p class="text-center text-sm text-gray-400 mt-3 italic">The life and legacy of {{ celebrity.name }}</p>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-10 p-6 bg-gray-50 rounded-xl border border-gray-100">
                <div v-if="celebrity.birth_date">
                    <span class="block text-xs font-bold text-gray-400 uppercase tracking-tighter">Born</span>
                    <span class="text-gray-900 font-medium">{{ celebrity.birth_date }}</span>
                </div>
                <div v-if="celebrity.birth_place">
                    <span class="block text-xs font-bold text-gray-400 uppercase tracking-tighter">Birth Place</span>
                    <span class="text-gray-900 font-medium">{{ celebrity.birth_place }}</span>
                </div>
            </div>

            <div class="prose prose-lg max-w-none text-gray-800 leading-relaxed whitespace-pre-line first-letter:text-5xl first-letter:font-bold first-letter:mr-3 first-letter:float-left">
                {{ celebrity.biography }}
            </div>

            <div class="mt-16 pt-8 border-t border-gray-100 text-center">
                <p class="text-gray-500 italic">This biography was curated by the CelebBio editorial team.</p>
            </div>
        </article>
    </div>
</template>
