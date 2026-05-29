<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';

defineProps({
    stats: {
        type: Object,
        default: () => ({}),
    },
    moderationQueue: {
        type: Array,
        default: () => [],
    },
});

const cards = [
    { key: 'users', label: 'Пользователи', icon: 'fas fa-users', color: 'bg-blue-100 text-blue-700' },
    { key: 'volunteers', label: 'Волонтеры', icon: 'fas fa-hands-helping', color: 'bg-amber-100 text-amber-700' },
    { key: 'destinations', label: 'Туризм', icon: 'fas fa-route', color: 'bg-sky-100 text-sky-700' },
    { key: 'events', label: 'Мероприятия', icon: 'far fa-calendar', color: 'bg-emerald-100 text-emerald-700' },
    { key: 'ecoLocations', label: 'Eco-точки', icon: 'fas fa-leaf', color: 'bg-teal-100 text-teal-700' },
    { key: 'certificates', label: 'Сертификаты', icon: 'fas fa-certificate', color: 'bg-yellow-100 text-yellow-700' },
    { key: 'batyrPosts', label: 'Batyr Ana', icon: 'fas fa-heart', color: 'bg-rose-100 text-rose-700' },
    { key: 'partners', label: 'Партнеры', icon: 'fas fa-handshake', color: 'bg-stone-100 text-stone-700' },
];
</script>

<template>
    <AdminLayout current-page="Dashboard">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Voluntour Dashboard</h1>
            <p class="mt-1 text-gray-600">Базовая статистика MVP и очередь модерации.</p>
        </div>

        <div class="mb-8 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
            <div v-for="card in cards" :key="card.key" class="rounded-lg border border-gray-200 bg-white p-6 shadow-md">
                <div class="flex items-center">
                    <div class="rounded-lg p-3" :class="card.color">
                        <i :class="card.icon"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">{{ card.label }}</p>
                        <p class="text-2xl font-bold text-gray-900">{{ stats[card.key] ?? 0 }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div class="rounded-lg border border-gray-200 bg-white shadow-md">
                <div class="border-b border-gray-200 p-6">
                    <h2 class="text-lg font-semibold text-gray-900">Очередь модерации</h2>
                </div>
                <div class="space-y-4 p-6">
                    <div v-for="item in moderationQueue" :key="item.label" class="flex items-center justify-between rounded-lg bg-gray-50 p-4">
                        <span class="font-medium text-gray-900">{{ item.label }}</span>
                        <span class="rounded-full bg-yellow-100 px-3 py-1 text-sm font-bold text-yellow-800">{{ item.count }}</span>
                    </div>
                </div>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-md">
                <h2 class="text-lg font-semibold text-gray-900">Что уже подключено</h2>
                <div class="mt-5 space-y-3 text-sm text-gray-700">
                    <p><i class="fas fa-check mr-2 text-green-600"></i>Основные роли пользователей.</p>
                    <p><i class="fas fa-check mr-2 text-green-600"></i>Сущности Batyr Ana, Tourism, Volunteer и Eco.</p>
                    <p><i class="fas fa-check mr-2 text-green-600"></i>Демо-данные, сертификаты, eco-отчеты и уведомления.</p>
                    <p><i class="fas fa-check mr-2 text-green-600"></i>Публичные страницы на Inertia/Vue.</p>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
