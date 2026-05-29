<template>
  <AdminLayout current-page="Роли">
    <div class="space-y-6">
      <div>
        <h1 class="text-2xl font-bold text-gray-900 flex items-center">
          <i class="fas fa-plus-circle mr-3 text-blue-600"></i>
          Создать роль
        </h1>
      </div>

      <RoleForm
        :form="form"
        title="Новая роль"
        submit-label="Создать"
        @submit="submit"
      />
    </div>
  </AdminLayout>
</template>

<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import RoleForm from '@/Pages/Admin/Roles/Partials/RoleForm.vue'
import { useForm } from '@inertiajs/vue3'

const form = useForm({
  name: '',
})

const submit = () => {
  form.post(route('admin.roles.store'))
}
</script>
