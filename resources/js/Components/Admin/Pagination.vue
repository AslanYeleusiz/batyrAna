<template>
  <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
    <div class="text-sm text-gray-600">
      Показано
      <span class="font-semibold">{{ from || 0 }}</span>
      до
      <span class="font-semibold">{{ to || 0 }}</span>
      из
      <span class="font-semibold">{{ total }}</span>
      записей
    </div>

    <div class="flex flex-wrap gap-2">
      <Link
        v-for="link in links"
        :key="`${link.label}-${link.url}`"
        :href="link.url || ''"
        class="px-3 py-2 rounded-lg text-sm font-medium transition-colors"
        :class="[
          link.active
            ? 'bg-blue-600 text-white'
            : 'border border-gray-300 text-gray-700 hover:bg-gray-100',
          !link.url ? 'opacity-50 pointer-events-none' : ''
        ]"
        v-html="link.label"
      />
    </div>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'

defineProps({
  from: {
    type: Number,
    default: 0,
  },
  to: {
    type: Number,
    default: 0,
  },
  total: {
    type: Number,
    default: 0,
  },
  links: {
    type: Array,
    default: () => [],
  },
})
</script>
