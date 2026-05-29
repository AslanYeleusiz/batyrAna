<script setup>
import AppLayout from '@/Layouts/Public/AppLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const user = computed(() => page.props.auth.user);

const quickLinks = [
    { title: 'Batyr Ana', text: 'Публикации, вопросы и встречи поддержки.', href: 'batyr-ana.index', icon: 'fa-heart', color: 'text-batyr-ana-rose' },
    { title: 'Volunteer', text: 'Мероприятия, часы и сертификаты.', href: 'volunteer.index', icon: 'fa-hands-helping', color: 'text-secondary-container' },
    { title: 'Eco', text: 'Заявки о загрязнениях и уборки.', href: 'eco.index', icon: 'fa-leaf', color: 'text-eco-leaf' },
    { title: 'Tourism', text: 'Маршруты и партнеры региона.', href: 'tourism.index', icon: 'fa-route', color: 'text-tourism-sky' },
];
</script>

<template>
    <Head title="Профиль" />

    <AppLayout>
        <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="rounded-3xl bg-white p-6 shadow-soft lg:p-8">
                <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                    <div class="flex items-center gap-4">
                        <div class="grid h-16 w-16 place-items-center rounded-full bg-primary text-2xl text-on-primary">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <h1 class="font-heading text-3xl font-bold text-primary">{{ user.name }}</h1>
                            <p class="mt-1 text-on-surface-variant">{{ user.email }}</p>
                        </div>
                    </div>
                    <Link :href="route('profile.edit')" class="vt-pill border border-primary bg-white text-primary hover:bg-surface-container-low">
                        <i class="fas fa-cog"></i>
                        Редактировать профиль
                    </Link>
                </div>
            </div>

            <div class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-4">
                <Link v-for="item in quickLinks" :key="item.title" :href="route(item.href)" class="vt-card p-5">
                    <i class="fas text-2xl" :class="[item.icon, item.color]"></i>
                    <h2 class="mt-4 font-heading text-xl font-semibold text-text-main">{{ item.title }}</h2>
                    <p class="mt-2 text-sm leading-6 text-on-surface-variant">{{ item.text }}</p>
                </Link>
            </div>
        </section>
    </AppLayout>
</template>
