<template>
  <footer class="bg-white border-t border-gray-200 py-4 px-6">
    <div class="flex flex-col md:flex-row justify-between items-center">
      <div class="flex items-center space-x-4 mb-2 md:mb-0">
        <p class="text-sm text-gray-600">
          © {{ currentYear }} Админ-панель. Все права защищены.
        </p>
      </div>
      
      <div class="flex items-center space-x-6">
        <a href="/" class="text-sm text-gray-500 hover:text-gray-700 transition-colors">
          Политика конфиденциальности
        </a>
        <a href="/" class="text-sm text-gray-500 hover:text-gray-700 transition-colors">
          Условия использования
        </a>
        <a href="/batyr-ana/specialists/chat" class="text-sm text-gray-500 hover:text-gray-700 transition-colors">
          Поддержка
        </a>
        <div class="flex items-center space-x-2">
          <span class="text-sm text-gray-500">Версия</span>
          <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-medium bg-blue-100 text-blue-800">
            v1.0.0
          </span>
        </div>
      </div>
    </div>
  </footer>
</template>

<script setup>
import { computed } from 'vue'

const currentYear = computed(() => new Date().getFullYear())
</script>
