<template>
  <form @submit.prevent="submit" class="space-y-6">
    <div class="bg-white rounded-lg shadow overflow-hidden">
      <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-indigo-50">
        <h2 class="text-lg font-semibold text-gray-900 flex items-center">
          <i class="fas fa-user-edit mr-3 text-blue-600"></i>
          {{ title }}
        </h2>
      </div>

      <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
            <i class="fas fa-user text-blue-500 mr-1"></i>
            Имя
          </label>
          <input
            id="name"
            v-model="form.name"
            type="text"
            placeholder="Введите имя пользователя"
            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
          />
          <InputError class="mt-2" :message="form.errors.name" />
        </div>

        <div>
          <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
            <i class="fas fa-envelope text-red-500 mr-1"></i>
            Email
          </label>
          <input
            id="email"
            v-model="form.email"
            type="email"
            placeholder="name@example.com"
            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500"
          />
          <InputError class="mt-2" :message="form.errors.email" />
        </div>

        <div>
          <label for="role" class="block text-sm font-medium text-gray-700 mb-2">
            <i class="fas fa-user-tag text-purple-500 mr-1"></i>
            Роль
          </label>
          <select
            id="role"
            v-model="form.role_id"
            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
          >
            <option :value="null">Без роли</option>
            <option v-for="role in roles" :key="role.id" :value="role.id">{{ role.name }}</option>
          </select>
          <InputError class="mt-2" :message="form.errors.role_id" />
        </div>

        <div>
          <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
            <i class="fas fa-lock text-green-500 mr-1"></i>
            Пароль {{ isEdit ? '(оставьте пустым для сохранения текущего)' : '' }}
          </label>
          <input
            id="password"
            v-model="form.password"
            type="password"
            placeholder="Введите пароль"
            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500"
          />
          <InputError class="mt-2" :message="form.errors.password" />
        </div>

        <div>
          <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
            <i class="fas fa-shield-alt text-emerald-500 mr-1"></i>
            Подтвердите пароль
          </label>
          <input
            id="password_confirmation"
            v-model="form.password_confirmation"
            type="password"
            placeholder="Подтвердите пароль"
            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
          />
          <InputError class="mt-2" :message="form.errors.password_confirmation" />
        </div>
      </div>

      <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex items-center justify-end gap-3">
        <Link
          :href="route('admin.users.index')"
          class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100 transition-colors"
        >
          <i class="fas fa-arrow-left mr-2"></i>
          Назад
        </Link>

        <button
          type="submit"
          :disabled="form.processing"
          class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors flex items-center text-sm font-medium disabled:opacity-70 disabled:cursor-not-allowed"
        >
          <i class="fas fa-save mr-2"></i>
          {{ submitLabel }}
        </button>
      </div>
    </div>
  </form>
</template>

<script setup>
import InputError from '@/Components/InputError.vue'
import { Link } from '@inertiajs/vue3'

defineProps({
  form: {
    type: Object,
    required: true,
  },
  roles: {
    type: Array,
    default: () => [],
  },
  title: {
    type: String,
    required: true,
  },
  submitLabel: {
    type: String,
    required: true,
  },
  isEdit: {
    type: Boolean,
    default: false,
  },
})

const emit = defineEmits(['submit'])

const submit = () => {
  emit('submit')
}
</script>
