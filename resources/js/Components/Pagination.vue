<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    links: Array,
});
</script>

<template>
    <div v-if="links.length > 3" class="flex flex-wrap justify-center mt-8 gap-2">
        <template v-for="(link, key) in links" :key="key">
            <div v-if="link.url === null"
                 class="px-4 py-2 text-gray-400 text-sm border rounded-lg cursor-not-allowed"
                 v-html="link.label" />

            <Link v-else
                  :href="link.url"
                  class="px-4 py-2 text-sm border rounded-lg transition-all duration-200"
                  :class="{ 'bg-indigo-600 text-white border-indigo-600': link.active, 'bg-white text-gray-700 hover:bg-gray-50': !link.active }"
                  v-html="link.label" />
        </template>
    </div>
</template>
