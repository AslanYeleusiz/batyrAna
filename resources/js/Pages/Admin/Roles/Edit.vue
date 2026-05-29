<template>
  <AdminLayout current-page="Роли">
    <div class="space-y-6">
      <div>
        <h1 class="text-2xl font-bold text-gray-900 flex items-center">
          <i class="fas fa-edit mr-3 text-amber-600"></i>
          Редактировать роль
        </h1>
      </div>

      <RoleForm
        :form="form"
        title="Редактировать роль"
        submit-label="Сохранить"
        @submit="submit"
      />
    </div>
  </AdminLayout>
</template>

<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import RoleForm from '@/Pages/Admin/Roles/Partials/RoleForm.vue'
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
  role: {
    type: Object,
    required: true,
  },
})

const form = useForm({
  name: props.role.name || '',
})

const submit = () => {
  form.put(route('admin.roles.update', props.role.id))
}
</script>
