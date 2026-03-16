<script setup>
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps({ categories: Array });

const isDropdownOpen = ref(false);
const closeDropdown = () => {
    setTimeout(() => { isDropdownOpen.value = false; }, 200);
};
</script>

<template>
    <nav class="bg-white border-b sticky top-0 z-50 px-4 py-3 shadow-sm">
        <div class="max-w-6xl mx-auto flex justify-between items-center h-10">
            <div class="flex items-center space-x-8">
                <Link href="/" class="flex items-center">
                    <img src="/images/logo.png" alt="CelebBio Logo" class="h-8 w-auto mr-2" />
                    <span class="text-2xl font-black text-blue-600 tracking-tighter hidden sm:block">CelebBio</span>
                </Link>

                <div class="hidden md:flex items-center space-x-6">
                    <Link href="/" class="text-gray-700 font-medium hover:text-blue-600 transition">Home</Link>

                    <div class="relative">
                        <button @click="isDropdownOpen = !isDropdownOpen" @blur="closeDropdown" class="flex items-center text-gray-700 font-medium hover:text-blue-600 transition outline-none">
                            Categories
                            <svg class="w-4 h-4 ml-1" :class="{'rotate-180': isDropdownOpen}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                        </button>
                        <div v-if="isDropdownOpen" class="absolute left-0 mt-3 w-56 bg-white border border-gray-100 rounded-xl shadow-2xl py-2 z-50">
                            <Link v-for="cat in categories" :key="cat.id" :href="'/category/' + cat.slug" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition">{{ cat.name }}</Link>
                        </div>
                    </div>

                    <Link href="/about" class="text-gray-700 font-medium hover:text-blue-600 transition">About</Link>
                    <Link href="/feedback" class="text-gray-700 font-medium hover:text-blue-600 transition">Feedback</Link>
                </div>
            </div>

            <div class="flex items-center">
                <Link href="/login" class="text-xs font-bold text-gray-400 uppercase tracking-widest hover:text-blue-600 transition">Writer Access</Link>
            </div>
        </div>
    </nav>
</template>
