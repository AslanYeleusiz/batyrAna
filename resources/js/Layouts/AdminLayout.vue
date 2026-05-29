<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Sidebar -->
    <Sidebar :isOpen="sidebarOpen" @toggle="toggleSidebar" />
    
    <!-- Main Content -->
    <div class="lg:ml-64">
      <!-- Navbar -->
      <Navbar :current-page="currentPage" :sidebar-open="sidebarOpen" @toggle-sidebar="toggleSidebar" />
      
      <!-- Page Content -->
      <main class="p-6 min-h-[calc(100vh-128px)]">
        <div class="shadow-md">
          <slot />
        </div>
      </main>
      
      <!-- Footer -->
      <Footer />
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, watch } from 'vue'
import { router } from '@inertiajs/vue3'
import Sidebar from '@/Components/Admin/Sidebar.vue'
import Navbar from '@/Components/Admin/Navbar.vue'
import Footer from '@/Components/Admin/Footer.vue'

defineProps({
  currentPage: {
    type: String,
    default: 'Dashboard'
  }
})

const sidebarOpen = ref(false)

const toggleSidebar = () => {
  console.log('Toggling sidebar. Current state:', sidebarOpen.value)
  sidebarOpen.value = !sidebarOpen.value
}

const closeSidebarOnResize = () => {
  if (window.innerWidth >= 1024) {
    sidebarOpen.value = false
  }
}

const handleEscape = (event) => {
  if (event.key === 'Escape' && sidebarOpen.value) {
    sidebarOpen.value = false
  }
}

onMounted(() => {
  window.addEventListener('resize', closeSidebarOnResize)
  document.addEventListener('keydown', handleEscape)
  
  // Закрываем сайдбар при переходе по роутам (только в мобильной версии)
  router.on('navigate', () => {
    if (window.innerWidth < 1024 && sidebarOpen.value) {
      sidebarOpen.value = false
    }
  })
})

onUnmounted(() => {
  window.removeEventListener('resize', closeSidebarOnResize)
  document.removeEventListener('keydown', handleEscape)
})
</script>

<style scoped>
/* Дополнительные стили для плавных переходов */
.sidebar-transition {
  transition: transform 0.3s ease-in-out;
}
</style>