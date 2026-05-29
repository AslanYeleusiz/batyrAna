<template>
  <AdminLayout current-page="Users">
    <div class="space-y-6">
      <div>
        <h1 class="text-2xl font-bold text-gray-900 flex items-center">
          <i class="fas fa-user-edit mr-3 text-amber-600"></i>
          Редактировать пользователя
        </h1>
      </div>

      <UserForm
        :form="form"
        :roles="roles"
        title="Редактировать пользователя"
        submit-label="Сохранить"
        :is-edit="true"
        @submit="submit"
      />
    </div>
  </AdminLayout>
</template>

<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import UserForm from '@/Pages/Admin/Users/Partials/UserForm.vue'
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
  user: {
    type: Object,
    required: true,
  },
  roles: {
    type: Array,
    default: () => [],
  },
})

const form = useForm({
  name: props.user.name || '',
  email: props.user.email || '',
  role_id: props.user.role_id ?? null,
  password: '',
  password_confirmation: '',
})

const submit = () => {
  form.put(route('admin.users.update', props.user.id))
}
</script>
