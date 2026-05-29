<template>
  <AdminLayout current-page="Users">
    <div class="space-y-6">
      <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-indigo-50">
          <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <h2 class="text-lg font-semibold text-gray-900 flex items-center">
              <i class="fas fa-users mr-3 text-blue-600"></i>
              Пользователи
            </h2>

            <div class="flex flex-col sm:flex-row gap-3">
              <form @submit.prevent="searchUsers" class="flex items-center gap-2">
                <div class="relative">
                  <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                  <input
                    v-model="search"
                    type="text"
                    placeholder="Поиск по имени или email"
                    class="pl-9 pr-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                  />
                </div>
                <button
                  type="submit"
                  class="px-3 py-2 bg-gray-800 text-white rounded-lg text-sm hover:bg-gray-900 transition-colors"
                >
                  Найти
                </button>
              </form>

              <Link
                :href="route('admin.users.create')"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors flex items-center text-sm font-medium"
              >
                <i class="fas fa-plus mr-2"></i>
                Добавить пользователя
              </Link>
            </div>
          </div>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full">
            <thead>
              <tr class="bg-gray-100 border-b-2 border-gray-200">
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">ID</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Имя</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Email</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Роль</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Создан</th>
                <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Действия</th>
              </tr>
            </thead>
            <tbody v-if="users.data.length">
              <tr
                v-for="(user, index) in users.data"
                :key="user.id"
                :class="[
                  'border-b border-gray-100 hover:bg-blue-50 transition-colors',
                  index % 2 === 0 ? 'bg-white' : 'bg-gray-50'
                ]"
              >
                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ user.id }}</td>
                <td class="px-6 py-4 text-sm text-gray-700">
                  <div class="flex items-center">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white text-xs font-bold mr-3">
                      {{ initials(user.name) }}
                    </div>
                    <span class="font-medium">{{ user.name }}</span>
                  </div>
                </td>
                <td class="px-6 py-4 text-sm text-gray-600">{{ user.email }}</td>
                <td class="px-6 py-4 text-sm">
                  <span
                    class="px-3 py-1 rounded-full text-xs font-semibold"
                    :class="user.role ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-700'"
                  >
                    {{ user.role?.name || 'Без роли' }}
                  </span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-600">{{ formatDate(user.created_at) }}</td>
                <td class="px-6 py-4 text-sm">
                  <div class="flex items-center justify-center gap-2">
                    <Link
                      :href="route('admin.users.show', user.id)"
                      class="p-2 text-blue-600 hover:bg-blue-100 rounded-lg transition-colors"
                      title="Просмотр"
                    >
                      <i class="fas fa-eye"></i>
                    </Link>
                    <Link
                      :href="route('admin.users.edit', user.id)"
                      class="p-2 text-amber-600 hover:bg-amber-100 rounded-lg transition-colors"
                      title="Редактировать"
                    >
                      <i class="fas fa-edit"></i>
                    </Link>
                    <button
                      type="button"
                      class="p-2 text-red-600 hover:bg-red-100 rounded-lg transition-colors"
                      title="Удалить"
                      @click="openDeleteModal(user)"
                    >
                      <i class="fas fa-trash"></i>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
            <tbody v-else>
              <tr>
                <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                  <i class="fas fa-inbox mr-2"></i>
                  Пользователи не найдены.
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <Pagination
          :from="users.from"
          :to="users.to"
          :total="users.total"
          :links="users.links"
        />
      </div>
    </div>

    <Modal :show="showDeleteModal" @close="closeDeleteModal" maxWidth="lg" bgTitleColor="bg-red-600">
      <template #title>Удалить пользователя</template>
      <div class="space-y-4">
        <p class="text-sm text-gray-700">
          Вы уверены, что хотите удалить
          <span class="font-semibold">{{ userToDelete?.name }}</span>?
        </p>
        <div class="flex justify-end gap-3">
          <button
            type="button"
            class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100"
            @click="closeDeleteModal"
          >
            Отмена
          </button>
          <button
            type="button"
            class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-medium hover:bg-red-700"
            @click="deleteUser"
          >
            Удалить
          </button>
        </div>
      </div>
    </Modal>
  </AdminLayout>
</template>

<script setup>
import Modal from '@/Components/Modal.vue'
import Pagination from '@/Components/Admin/Pagination.vue'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { Link, router } from '@inertiajs/vue3'
import { ref } from 'vue'

const props = defineProps({
  users: {
    type: Object,
    required: true,
  },
  filters: {
    type: Object,
    default: () => ({ search: '' }),
  },
})

const search = ref(props.filters.search || '')
const showDeleteModal = ref(false)
const userToDelete = ref(null)

const initials = (name) => {
  if (!name) return '--'
  return name
    .split(' ')
    .filter(Boolean)
    .slice(0, 2)
    .map((part) => part[0]?.toUpperCase())
    .join('')
}

const formatDate = (value) => {
  if (!value) return '-'
  return new Date(value).toLocaleDateString('ru-RU')
}

const searchUsers = () => {
  router.get(
    route('admin.users.index'),
    { search: search.value || undefined },
    {
      preserveState: true,
      replace: true,
    },
  )
}

const openDeleteModal = (user) => {
  userToDelete.value = user
  showDeleteModal.value = true
}

const closeDeleteModal = () => {
  showDeleteModal.value = false
  userToDelete.value = null
}

const deleteUser = () => {
  if (!userToDelete.value) return

  router.delete(route('admin.users.destroy', userToDelete.value.id), {
    preserveScroll: true,
    onFinish: closeDeleteModal,
  })
}
</script>
