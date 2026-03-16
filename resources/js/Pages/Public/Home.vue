<script setup>
import { Link } from '@inertiajs/vue3';

import PublicNavbar from '@/Components/PublicNavbar.vue';

// Add categories to the props
defineProps({
    celebrities: Array,
    categories: Array
});
</script>

<template>
    <div class="bg-white min-h-screen">
<PublicNavbar :categories="categories" />

        <main class="max-w-6xl mx-auto px-4 mt-12">
            <h2 class="text-4xl font-black text-gray-900 mb-2 text-center">Global Icons</h2>
            <p class="text-center text-gray-500 mb-12">Discover the true stories behind the world's most famous people.</p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div v-for="celeb in celebrities" :key="celeb.id" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-2xl hover:-translate-y-2 transition-all duration-300">
                    <div class="relative h-64 overflow-hidden bg-gray-200">
                        <img
                            v-if="celeb.profile_image"
                            :src="'/storage/' + celeb.profile_image"
                            class="w-full h-full object-cover"
                        />
                        <span v-if="celeb.is_featured" class="absolute top-4 left-4 bg-yellow-400 text-yellow-900 text-[10px] font-bold px-2 py-1 rounded-md uppercase">
                            Trending
                        </span>
                    </div>

                    <div class="p-6">
                        <div class="flex justify-between items-start mb-2">
                            <span class="text-[10px] font-bold text-blue-600 uppercase tracking-widest">{{ celeb.category.name }}</span>
                        </div>

                        <h3 class="text-2xl font-bold text-gray-900 leading-tight">{{ celeb.name }}</h3>
                        <p class="text-gray-500 text-sm mt-1 mb-4">{{ celeb.profession }}</p>

                        <div class="flex items-center space-x-2 mb-6 border-t pt-4 border-gray-50">
                            <div class="w-6 h-6 rounded-full bg-blue-100 flex items-center justify-center text-[10px] font-bold text-blue-600">
                                {{ celeb.user?.name.charAt(0) }}
                            </div>
                            <span class="text-xs text-gray-400">Written by <span class="font-semibold text-gray-700">{{ celeb.user?.name }}</span></span>
                        </div>

                         <Link
                                v-for="cat in categories"
                                :key="cat.id"
                                :href="'/category/' + cat.slug"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600"
                            >
                                {{ cat.name }}
                            </Link>

                        <Link :href="'/biography/' + celeb.slug" class="w-full block text-center bg-gray-900 text-white py-3 rounded-xl font-bold hover:bg-blue-600 transition shadow-lg shadow-gray-200">
                            Read Biography
                        </Link>
                    </div>
                </div>
            </div>
        </main>

        <footer class="mt-20 py-12 bg-white border-t border-gray-100">
            <div class="max-w-6xl mx-auto px-4 text-center">
                <p class="text-gray-400 text-sm">&copy; 2026 CelebBio. All Rights Reserved.</p>
            </div>
        </footer>
    </div>
</template>
