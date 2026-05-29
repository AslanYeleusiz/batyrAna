<template>
  <AdminLayout current-page="Users">
    <div class="space-y-6">
      <div>
        <h1 class="text-2xl font-bold text-gray-900 flex items-center">
          <i class="fas fa-user-plus mr-3 text-blue-600"></i>
          Создать пользователя
        </h1>
      </div>

      <UserForm
        :form="form"
        :roles="roles"
        title="Новый пользователь"
        submit-label="Создать"
        @submit="submit"
      />
    </div>
  </AdminLayout>
</template>

<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import UserForm from '@/Pages/Admin/Users/Partials/UserForm.vue'
import { useForm } from '@inertiajs/vue3'

defineProps({
  roles: {
    type: Array,
    default: () => [],
  },
})

const form = useForm({
  name: '',
  email: '',
  role_id: null,
  password: '',
  password_confirmation: '',
})

const submit = () => {
  form.post(route('admin.users.store'))
}
</script>
