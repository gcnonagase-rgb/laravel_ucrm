<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
  links: Array
});
</script>

<template>
  <div class="flex justify-center mt-4 space-x-2">
    <template v-for="(link, key) in links" :key="key">
      <div v-if="link.url === null" class="px-3 py-1 text-gray-500" v-html="link.label" />
      <Link
        v-else
        class="px-3 py-1 border rounded hover:bg-gray-200"
        :class="{ 'bg-gray-300 font-bold': link.active }"
        :href="link.url"
        v-html="link.label"
      />
    </template>
  </div>
</template>
