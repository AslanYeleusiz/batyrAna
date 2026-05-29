<template>
  <div ref="rootRef" class="w-full">
    <label v-if="label" class="mb-1 block text-sm text-left font-medium text-gray-600">{{ label }}</label>

    <div class="relative">
      <button
        type="button"
        class="flex min-h-[42px] w-full flex-wrap items-center gap-1 rounded-md border bg-white px-3 py-2 text-left text-sm shadow-sm transition focus:outline-none"
        :class="[
          disabled ? 'cursor-not-allowed border-gray-200 bg-gray-50 text-gray-400' : 'border-gray-300 text-gray-900 hover:border-gray-400',
          errorText ? 'border-red-400 focus-visible:border-red-500 focus-visible:ring-2 focus-visible:ring-red-100' : 'focus-visible:border-blue-500 focus-visible:ring-2 focus-visible:ring-blue-100'
        ]"
        @click="toggleDropdown"
        :disabled="disabled"
      >
        <template v-if="selectedOptions.length">
          <span class="inline-block max-w-[160px] truncate text-gray-900">
            {{ selectedOptions.map((option) => option.label).join(', ') }}
          </span>
        </template>

        <span v-else class="text-gray-400">
          {{ placeholderText }}
        </span>

        <svg
          class="ml-auto h-4 w-4 shrink-0 text-gray-400 transition"
          :class="{ 'rotate-180 text-blue-500': open }"
          viewBox="0 0 20 20"
          fill="none"
          xmlns="http://www.w3.org/2000/svg"
        >
          <path
            d="M5.25 7.5L10 12.25L14.75 7.5"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
        </svg>
      </button>

      <transition name="fade" appear>
        <ul
          v-if="open"
          class="absolute z-20 mt-1 max-h-60 w-full overflow-auto rounded-md border border-gray-200 bg-white py-1 text-sm shadow-lg"
        >
          <li
            v-for="option in options"
            :key="`option-${option.value}`"
            class="flex cursor-pointer items-center justify-between px-3 py-2 hover:bg-gray-50"
            :class="{ 'bg-blue-50 text-blue-700': isSelected(option.value) }"
            @click.stop="toggleOption(option)"
          >
            <span>{{ option.label }}</span>
            <span v-if="isSelected(option.value)" class="text-blue-600">&#10003;</span>
          </li>
          <li v-if="!options.length" class="px-3 py-2 text-gray-400">Нет данных</li>
        </ul>
      </transition>
    </div>

    <p v-if="errorText" class="mt-1 text-sm text-red-500">{{ errorText }}</p>
  </div>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';

const props = defineProps({
  modelValue: {
    type: Array,
    default: () => []
  },
  options: {
    type: Array,
    required: true
  },
  label: String,
  placeholder: String,
  disabled: Boolean,
  errorText: String
});

const emit = defineEmits(['update:modelValue', 'change']);

const toArray = (val) => (Array.isArray(val) ? [...val] : []);
const valueToKey = (value) => (value === null || value === undefined ? '' : String(value));

const selectedIds = ref(toArray(props.modelValue));
const open = ref(false);
const rootRef = ref(null);

watch(
  () => props.modelValue,
  (val) => {
    selectedIds.value = toArray(val);
  },
  { deep: true }
);

const placeholderText = computed(() => props.placeholder || 'Выберите значения');
const selectedKeys = computed(() => selectedIds.value.map(valueToKey));

const selectedOptions = computed(() =>
  props.options.filter((option) => selectedKeys.value.includes(valueToKey(option.value)))
);

const isSelected = (value) => selectedKeys.value.includes(valueToKey(value));

const normalizeValues = (values) =>
  values.map((val) => {
    if (typeof val === 'string' && val !== '' && !Number.isNaN(Number(val))) {
      return Number(val);
    }
    return val;
  });

const emitSelection = () => {
  const normalized = normalizeValues(selectedIds.value);
  emit('update:modelValue', normalized);
  emit('change', normalized);
};

const toggleOption = (option) => {
  if (props.disabled) return;

  const key = valueToKey(option.value);

  if (isSelected(option.value)) {
    selectedIds.value = selectedIds.value.filter((val) => valueToKey(val) !== key);
  } else {
    selectedIds.value = [...selectedIds.value, option.value];
  }

  emitSelection();
};

const toggleDropdown = () => {
  if (props.disabled) return;
  open.value = !open.value;
};

const handleClickOutside = (event) => {
  if (!rootRef.value) return;

  if (open.value && !rootRef.value.contains(event.target)) {
    open.value = false;
  }
};

onMounted(() => {
  document.addEventListener('click', handleClickOutside);
});

onBeforeUnmount(() => {
  document.removeEventListener('click', handleClickOutside);
});
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.15s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
