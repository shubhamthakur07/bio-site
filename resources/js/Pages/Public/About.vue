<script setup>
import PublicNavbar from '@/Components/PublicNavbar.vue';
defineProps({ categories: Array });
</script>

<template>
    <div class="bg-gray-50 min-h-screen text-gray-800">
        <PublicNavbar :categories="categories" />
        <main class="max-w-3xl mx-auto px-4 py-16">
            <h1 class="text-4xl font-black mb-6">About CelebBio</h1>
            <p class="text-lg leading-relaxed mb-4">
                CelebBio is your premier source for accurate, in-depth, and inspiring biographies of global icons.
                From Hollywood legends to tech visionaries, we tell the stories that shaped history.
            </p>
            <p class="text-lg leading-relaxed">
                Our team of dedicated writers researches every detail to ensure you get the true story behind the fame.
            </p>
        </main>
    </div>
</template>
