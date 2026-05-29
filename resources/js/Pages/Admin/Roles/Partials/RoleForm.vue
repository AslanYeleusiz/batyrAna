<template>
  <form @submit.prevent="submit" class="space-y-6">
    <div class="bg-white rounded-lg shadow overflow-hidden">
      <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-indigo-50">
        <h2 class="text-lg font-semibold text-gray-900 flex items-center">
          <i class="fas fa-user-tag mr-3 text-blue-600"></i>
          {{ title }}
        </h2>
      </div>

      <div class="p-6">
        <div>
          <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
            <i class="fas fa-tag text-blue-500 mr-1"></i>
            Название роли
          </label>
          <input
            id="name"
            v-model="form.name"
            type="text"
            placeholder="Введите название роли"
            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
          />
          <InputError class="mt-2" :message="form.errors.name" />
        </div>
      </div>

      <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex items-center justify-end gap-3">
        <Link
          :href="route('admin.roles.index')"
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
  title: {
    type: String,
    required: true,
  },
  submitLabel: {
    type: String,
    required: true,
  },
})

const emit = defineEmits(['submit'])

const submit = () => {
  emit('submit')
}
</script>
