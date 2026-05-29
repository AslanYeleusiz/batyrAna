<template>
  <AdminLayout current-page="Роли">
    <div class="space-y-6">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h1 class="text-2xl font-bold text-gray-900 flex items-center">
          <i class="fas fa-user-tag mr-3 text-blue-600"></i>
          Детали роли
        </h1>

        <div class="flex gap-2">
          <Link
            :href="route('admin.roles.edit', role.id)"
            class="px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700 transition-colors text-sm font-medium"
          >
            <i class="fas fa-edit mr-2"></i>
            Редактировать
          </Link>
          <Link
            :href="route('admin.roles.index')"
            class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100 transition-colors"
          >
            <i class="fas fa-arrow-left mr-2"></i>
            Назад
          </Link>
        </div>
      </div>

      <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-indigo-50">
          <h2 class="text-lg font-semibold text-gray-900 flex items-center">
            <i class="fas fa-info-circle mr-3 text-blue-600"></i>
            Информация
          </h2>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <p class="text-xs uppercase text-gray-500 mb-1">ID</p>
            <p class="text-base font-semibold text-gray-900">{{ role.id }}</p>
          </div>

          <div>
            <p class="text-xs uppercase text-gray-500 mb-1">Название</p>
            <p class="text-base font-semibold text-gray-900">{{ role.name }}</p>
          </div>

          <div>
            <p class="text-xs uppercase text-gray-500 mb-1">Пользователей</p>
            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
              {{ role.users_count }} {{ role.users_count === 1 ? 'пользователь' : 'пользователей' }}
            </span>
          </div>

          <div>
            <p class="text-xs uppercase text-gray-500 mb-1">Создан</p>
            <p class="text-base font-semibold text-gray-900">{{ formatDate(role.created_at) }}</p>
          </div>

          <div>
            <p class="text-xs uppercase text-gray-500 mb-1">Обновлен</p>
            <p class="text-base font-semibold text-gray-900">{{ formatDate(role.updated_at) }}</p>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { Link } from '@inertiajs/vue3'

defineProps({
  role: {
    type: Object,
    required: true,
  },
})

const formatDate = (value) => {
  if (!value) return '-'
  return new Date(value).toLocaleString('ru-RU')
}
</script>
