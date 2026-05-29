<template>
  <div>
    <label v-if="label" :for="id" class="block text-sm font-medium text-gray-700 mb-2">
      {{ label }}
      <span v-if="required" class="text-red-500">*</span>
    </label>
    <input
      :id="id"
      :value="modelValue"
      type="tel"
      class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-sky-500 focus:border-sky-500"
      :class="[
        { 'border-red-300 focus:border-red-500 focus:ring-red-500': error },
        inputClass
      ]"
      :placeholder="placeholder"
      :disabled="disabled"
      @input="handleInput"
      @keydown="handleKeydown"
      @focus="$emit('focus', $event)"
      @blur="$emit('blur', $event)"
    />
    <div v-if="error" class="mt-2 text-sm text-red-600">
      {{ error }}
    </div>
  </div>
</template>

<script>
export default {
  name: 'PhoneInput',
  emits: ['update:modelValue', 'focus', 'blur'],
  props: {
    modelValue: {
      type: String,
      default: ''
    },
    label: {
      type: String,
      default: ''
    },
    id: {
      type: String,
      default: () => `phone-input-${Date.now()}`
    },
    placeholder: {
      type: String,
      default: '+7 (999) 123-45-67'
    },
    required: {
      type: Boolean,
      default: false
    },
    disabled: {
      type: Boolean,
      default: false
    },
    error: {
      type: String,
      default: ''
    },
    inputClass: {
      type: String,
      default: ''
    }
  },
  methods: {
    formatPhone(value) {
      // Убираем все символы кроме цифр
      const numbers = value.replace(/\D/g, '')
      
      // Если начинается с 8, заменяем на 7
      let phoneNumbers = numbers
      if (phoneNumbers.startsWith('8')) {
        phoneNumbers = '7' + phoneNumbers.slice(1)
      }
      
      // Ограничиваем до 11 цифр
      phoneNumbers = phoneNumbers.slice(0, 11)
      
      // Форматируем номер
      if (phoneNumbers.length === 0) return ''
      if (phoneNumbers.length <= 1) return `+${phoneNumbers}`
      if (phoneNumbers.length <= 4) return `+${phoneNumbers.slice(0, 1)} (${phoneNumbers.slice(1)}`
      if (phoneNumbers.length <= 7) return `+${phoneNumbers.slice(0, 1)} (${phoneNumbers.slice(1, 4)}) ${phoneNumbers.slice(4)}`
      if (phoneNumbers.length <= 9) return `+${phoneNumbers.slice(0, 1)} (${phoneNumbers.slice(1, 4)}) ${phoneNumbers.slice(4, 7)}-${phoneNumbers.slice(7)}`
      return `+${phoneNumbers.slice(0, 1)} (${phoneNumbers.slice(1, 4)}) ${phoneNumbers.slice(4, 7)}-${phoneNumbers.slice(7, 9)}-${phoneNumbers.slice(9, 11)}`
    },
    handleInput(event) {
      const formatted = this.formatPhone(event.target.value)
      this.$emit('update:modelValue', formatted)
      
      // Устанавливаем курсор в конец
      this.$nextTick(() => {
        event.target.value = formatted
      })
    },
    handleKeydown(event) {
      // Разрешаем служебные клавиши
      const allowedKeys = ['Backspace', 'Delete', 'Tab', 'Escape', 'Enter', 'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown']
      if (allowedKeys.includes(event.key)) return

      // Разрешаем Ctrl+A, Ctrl+C, Ctrl+V, Ctrl+X
      if (event.ctrlKey && ['a', 'c', 'v', 'x'].includes(event.key.toLowerCase())) return

      // Разрешаем только цифры
      if (!/^\d$/.test(event.key)) {
        event.preventDefault()
      }
    }
  }
}
</script>