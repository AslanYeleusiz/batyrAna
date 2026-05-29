<template>
  <aside
    class="fixed inset-y-0 left-0 z-50 w-64 bg-gradient-to-b from-gray-900 to-gray-800 shadow-2xl transform transition-transform duration-300 ease-in-out lg:translate-x-0 flex flex-col"
    :class="{ '-translate-x-full': !props.isOpen, 'translate-x-0': props.isOpen }">
    <!-- Header Section with Avatar and User Info -->
    <div class="flex items-center gap-3 px-4 py-5 bg-gray-900 border-b border-gray-700">
      <!-- Avatar -->
      <div class="relative">
        <div
          class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white font-bold text-lg shadow-lg">
          {{ userInitials }}
        </div>
        <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-gray-900"></div>
      </div>

      <!-- User Info -->
      <div class="flex-1 min-w-0">
        <h2 class="text-sm font-semibold text-white truncate">{{ userName }}</h2>
        <p class="text-xs text-gray-400 truncate">{{ userRole }}</p>
      </div>
    </div>

    <!-- Navigation Menu - Scrollable -->
    <nav class="flex-1 overflow-y-auto px-4 py-6">
      <div class="space-y-2">
        <!-- Main Navigation Items -->
        <div v-for="item in mainNavItems" :key="item.routeName">
          <!-- Item with children (accordion) -->
          <button v-if="item.children && item.children.length" @click="toggleItem(item.routeName)" :class="[
            'w-full flex items-center justify-between px-4 py-3 rounded-lg transition-all duration-200 group',
            isOpen(item.routeName) || hasActiveChild(item)
              ? 'bg-gray-700 text-white'
              : 'text-gray-300 hover:bg-gray-700 hover:text-white'
          ]">
            <div class="flex items-center">
              <i :class="[
                item.icon,
                'w-5 h-5 mr-3 transition-colors duration-200',
                isOpen(item.routeName) || hasActiveChild(item)
                  ? 'text-white'
                  : 'text-gray-400 group-hover:text-white'
              ]"></i>
              <span>{{ item.name }}</span>
            </div>
            <i :class="[
              'fas fa-chevron-down w-4 h-4 transition-transform duration-200',
              isOpen(item.routeName) ? 'rotate-180' : ''
            ]"></i>
          </button>

          <!-- Item without children (direct link) -->
          <Link v-else :href="item.routeName" :class="[
            'flex items-center px-4 py-3 rounded-lg transition-all duration-200 group',
            isActive(item.routeName)
              ? 'bg-blue-600 text-white'
              : 'text-gray-300 hover:bg-gray-700 hover:text-white'
          ]">
            <i :class="[
              item.icon,
              'w-5 h-5 mr-3 transition-colors duration-200',
              isActive(item.routeName)
                ? 'text-white'
                : 'text-gray-400 group-hover:text-white'
            ]"></i>
            {{ item.name }}
          </Link>

          <!-- Children submenu (accordion content) -->
          <transition enter-active-class="transition-all duration-200 ease-out" enter-from-class="opacity-0 max-h-0"
            enter-to-class="opacity-100 max-h-96" leave-active-class="transition-all duration-200 ease-in"
            leave-from-class="opacity-100 max-h-96" leave-to-class="opacity-0 max-h-0">
            <div v-if="item.children && item.children.length && isOpen(item.routeName)"
              class="mt-2 ml-4 space-y-1 overflow-hidden">
              <Link v-for="child in item.children" :key="child.routeName" :href="child.routeName" :class="[
                'flex items-center px-4 py-2 rounded-lg transition-all duration-200 group text-sm',
                isActive(child.routeName)
                  ? 'bg-blue-600 text-white'
                  : 'text-gray-400 hover:bg-gray-700 hover:text-white'
              ]">
                <i :class="[
                  child.icon,
                  'w-4 h-4 mr-3 transition-colors duration-200',
                  isActive(child.routeName)
                    ? 'text-white'
                    : 'text-gray-500 group-hover:text-white'
                ]"></i>
                {{ child.name }}
              </Link>
            </div>
          </transition>
        </div>
      </div>
    </nav>

    <!-- Bottom User Section - Fixed at bottom -->
    <div class="border-t border-gray-700 bg-gray-900 px-4 py-4">
      <div class="space-y-2">
        <Link v-for="item in userNavItems" :key="item.routeName" :href="item.routeName" :class="[
          'flex items-center px-4 py-2.5 rounded-lg transition-all duration-200 group',
          isActive(item.routeName)
            ? 'bg-blue-600 text-white'
            : 'text-gray-300 hover:bg-gray-700 hover:text-white'
        ]">
          <i :class="[
            item.icon,
            'w-5 h-5 mr-3 transition-colors duration-200',
            isActive(item.routeName)
              ? 'text-white'
              : 'text-gray-400 group-hover:text-white'
          ]"></i>
          <span class="text-sm">{{ item.name }}</span>
        </Link>

        <button @click="logout"
          class="w-full flex items-center px-4 py-2.5 text-gray-300 rounded-lg hover:bg-red-600 hover:text-white transition-all duration-200 group">
          <i class="fas fa-sign-out-alt w-5 h-5 mr-3 text-gray-400 group-hover:text-white"></i>
          <span class="text-sm font-medium">Выйти</span>
        </button>
      </div>
    </div>
  </aside>

  <!-- Mobile menu backdrop -->
  <div v-if="props.isOpen" @click="$emit('toggle')" class="fixed inset-0 z-40 bg-black bg-opacity-50 lg:hidden"></div>
</template>

<script setup>
import { Link, usePage, router } from '@inertiajs/vue3'
import { computed, ref, onMounted } from 'vue'

const props = defineProps({
  isOpen: {
    type: Boolean,
    default: false
  }
})

defineEmits(['toggle'])

const page = usePage()
const openItems = ref([])

// User info (можно получить из props или page.props.auth.user)
const userName = computed(() => page.props.auth?.user?.name || 'Пользователь админ')
const userRole = computed(() => page.props.auth?.user?.role || 'Администратор')
const userInitials = computed(() => {
  const name = userName.value
  const parts = name.split(' ')
  if (parts.length >= 2) {
    return (parts[0][0] + parts[1][0]).toUpperCase()
  }
  return name.substring(0, 2).toUpperCase()
})

// Массив основных навигационных элементов
const mainNavItems = [
  {
    routeName: '/admin/dashboard',
    name: 'Панель управления',
    icon: 'fas fa-tachometer-alt'
  },
  {
    routeName: '/admin/users',
    name: 'Пользователи',
    icon: 'fas fa-users'
  },
  {
    name: 'Настройки',
    icon: 'fas fa-cog',
    children: [
      {
        routeName: '/admin/roles',
        name: 'Роли',
        icon: 'fas fa-user-tag'
      },
    ]
  },
]

// Массив пользовательских навигационных элементов
const userNavItems = [
  {
    routeName: '/admin/fontawesome-test',
    name: 'FA Тест',
    icon: 'fas fa-vial'
  }
]

// Функция проверки активной страницы
const isActive = (routeName) => {
  const currentUrl = page.url

  // Точное совпадение
  if (currentUrl === routeName) {
    return true
  }

  // Проверка для дашборда (главная страница админки)
  if (routeName === '/admin/dashboard' && (currentUrl === '/admin' || currentUrl === '/admin/')) {
    return true
  }

  // Проверка вложенных маршрутов (например, /admin/users/create тоже считается активным для /admin/users)
  if (routeName !== '/admin/dashboard' && currentUrl.startsWith(routeName)) {
    return true
  }

  return false
}
// Проверка, есть ли активный дочерний элемент
const hasActiveChild = (item) => {
  if (!item.children || !item.children.length) return false
  return item.children.some(child => isActive(child.routeName))
}

// Проверка, открыт ли элемент
const isOpen = (routeName) => {
  return openItems.value.includes(routeName)
}

// Переключение открытия/закрытия элемента
const toggleItem = (routeName) => {
  const index = openItems.value.indexOf(routeName)
  if (index > -1) {
    openItems.value.splice(index, 1)
  } else {
    openItems.value.push(routeName)
  }
}

// При монтировании компонента открываем родительские элементы с активными детьми
onMounted(() => {
  mainNavItems.forEach(item => {
    if (hasActiveChild(item)) {
      if (!isOpen(item.routeName)) {
        openItems.value.push(item.routeName)
      }
    }
  })
})


const logout = () => {
  router.post('/logout')
  console.log('Нажата кнопка выхода')
}
</script>

<style scoped>
/* Custom Scrollbar */
nav::-webkit-scrollbar {
  width: 6px;
}

nav::-webkit-scrollbar-track {
  background: rgba(0, 0, 0, 0.1);
  border-radius: 10px;
}

nav::-webkit-scrollbar-thumb {
  background: rgba(255, 255, 255, 0.2);
  border-radius: 10px;
  transition: background 0.2s;
}

nav::-webkit-scrollbar-thumb:hover {
  background: rgba(255, 255, 255, 0.3);
}
</style>