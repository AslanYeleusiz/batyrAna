<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/Public/AppLayout.vue';

const props = defineProps({
    trainings: {
        type: Array,
        default: () => [],
    },
});

defineOptions({ layout: AppLayout });
</script>

<template>
    <div class="bg-background text-on-background font-body-md flex flex-col min-h-screen">
        <Head title="Batyr Ana - Календарь Мероприятий" />
<!-- Main Content -->
<main class="flex-grow w-full max-w-7xl mx-auto px-container-margin py-8 md:py-12">
<!-- Header Section -->
<div class="mb-12">
<h1 class="text-display-lg font-display-lg text-primary mb-4 hidden md:block">Календарь мероприятий</h1>
<h1 class="text-headline-lg-mobile font-headline-lg-mobile text-primary mb-4 md:hidden">Календарь мероприятий</h1>
<p class="text-body-lg font-body-lg text-on-surface-variant max-w-2xl">Присоединяйтесь к нашим вебинарам, тренингам и офлайн-встречам. Развивайтесь, находите поддержку и новые знакомства в сообществе Batyr Ana.</p>
</div>
<!-- Bento Grid Layout -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
<!-- Left Column: Calendar Widget (Sticky on Desktop) -->
<div class="lg:col-span-4 lg:sticky lg:top-24">
<div class="bg-surface-container-lowest rounded-xl p-card-padding shadow-[0px_4px_20px_rgba(0,0,0,0.05)] border border-surface-container-high">
<!-- Calendar Header -->
<div class="flex justify-between items-center mb-6">
<h2 class="text-headline-md font-headline-md text-on-surface">Июнь 2024</h2>
<div class="flex gap-2">
<button class="p-2 rounded-full hover:bg-surface-container-high text-on-surface-variant transition-colors"><span class="material-symbols-outlined">chevron_left</span></button>
<button class="p-2 rounded-full hover:bg-surface-container-high text-on-surface-variant transition-colors"><span class="material-symbols-outlined">chevron_right</span></button>
</div>
</div>
<!-- Days of Week -->
<div class="grid grid-cols-7 gap-1 text-center mb-2">
<span class="text-label-md font-label-md text-outline">Пн</span>
<span class="text-label-md font-label-md text-outline">Вт</span>
<span class="text-label-md font-label-md text-outline">Ср</span>
<span class="text-label-md font-label-md text-outline">Чт</span>
<span class="text-label-md font-label-md text-outline">Пт</span>
<span class="text-label-md font-label-md text-outline">Сб</span>
<span class="text-label-md font-label-md text-outline">Вс</span>
</div>
<!-- Dates Grid (Simplified Example) -->
<div class="grid grid-cols-7 gap-1 text-center">
<div class="p-2 text-outline-variant text-body-md font-body-md">27</div>
<div class="p-2 text-outline-variant text-body-md font-body-md">28</div>
<div class="p-2 text-outline-variant text-body-md font-body-md">29</div>
<div class="p-2 text-outline-variant text-body-md font-body-md">30</div>
<div class="p-2 text-outline-variant text-body-md font-body-md">31</div>
<div class="p-2 text-on-surface text-body-md font-body-md hover:bg-surface-container-high rounded-full cursor-pointer">1</div>
<div class="p-2 text-on-surface text-body-md font-body-md hover:bg-surface-container-high rounded-full cursor-pointer">2</div>
<!-- Row 2 -->
<div class="p-2 text-on-surface text-body-md font-body-md hover:bg-surface-container-high rounded-full cursor-pointer">3</div>
<div class="p-2 text-on-surface text-body-md font-body-md hover:bg-surface-container-high rounded-full cursor-pointer">4</div>
<div class="p-2 text-on-surface text-body-md font-body-md hover:bg-surface-container-high rounded-full cursor-pointer">5</div>
<div class="p-2 text-on-surface text-body-md font-body-md hover:bg-surface-container-high rounded-full cursor-pointer">6</div>
<div class="p-2 text-on-surface text-body-md font-body-md hover:bg-surface-container-high rounded-full cursor-pointer">7</div>
<div class="p-2 text-on-surface text-body-md font-body-md hover:bg-surface-container-high rounded-full cursor-pointer">8</div>
<div class="p-2 text-on-surface text-body-md font-body-md hover:bg-surface-container-high rounded-full cursor-pointer">9</div>
<!-- Row 3 with Events -->
<div class="p-2 text-on-surface text-body-md font-body-md hover:bg-surface-container-high rounded-full cursor-pointer relative">10</div>
<div class="p-2 text-on-surface text-body-md font-body-md hover:bg-surface-container-high rounded-full cursor-pointer relative">11</div>
<div class="p-2 text-on-surface text-body-md font-body-md hover:bg-surface-container-high rounded-full cursor-pointer relative">12</div>
<div class="p-2 text-on-surface text-body-md font-body-md hover:bg-surface-container-high rounded-full cursor-pointer relative">13</div>
<div class="p-2 text-on-surface text-body-md font-body-md hover:bg-surface-container-high rounded-full cursor-pointer relative">14</div>
<div class="p-2 bg-primary text-on-primary font-bold rounded-full shadow-md cursor-pointer relative">15<span class="absolute bottom-1 left-1/2 -translate-x-1/2 w-1 h-1 bg-white rounded-full"></span></div>
<div class="p-2 text-on-surface text-body-md font-body-md hover:bg-surface-container-high rounded-full cursor-pointer relative">16</div>
<!-- Row 4 -->
<div class="p-2 text-on-surface text-body-md font-body-md hover:bg-surface-container-high rounded-full cursor-pointer relative">17</div>
<div class="p-2 text-on-surface text-body-md font-body-md font-bold rounded-full cursor-pointer relative">18<span class="absolute bottom-1 left-1/2 -translate-x-1/2 w-1 h-1 bg-batyr-ana-rose rounded-full"></span></div>
<div class="p-2 text-on-surface text-body-md font-body-md hover:bg-surface-container-high rounded-full cursor-pointer">19</div>
<div class="p-2 text-on-surface text-body-md font-body-md hover:bg-surface-container-high rounded-full cursor-pointer">20</div>
<div class="p-2 text-on-surface text-body-md font-body-md hover:bg-surface-container-high rounded-full cursor-pointer">21</div>
<div class="p-2 text-on-surface text-body-md font-body-md font-bold rounded-full cursor-pointer relative">22<span class="absolute bottom-1 left-1/2 -translate-x-1/2 w-1 h-1 bg-batyr-ana-rose rounded-full"></span></div>
<div class="p-2 text-on-surface text-body-md font-body-md hover:bg-surface-container-high rounded-full cursor-pointer">23</div>
</div>
</div>
<!-- Filters -->
<div class="mt-6 flex flex-wrap gap-2">
<button class="px-4 py-2 rounded-full border border-primary text-primary bg-primary-fixed text-label-md font-label-md">Все</button>
<button class="px-4 py-2 rounded-full border border-surface-variant text-on-surface-variant hover:bg-surface-container-high text-label-md font-label-md">Онлайн</button>
<button class="px-4 py-2 rounded-full border border-surface-variant text-on-surface-variant hover:bg-surface-container-high text-label-md font-label-md">Офлайн</button>
</div>
</div>
<!-- Right Column: Events List -->
<div class="lg:col-span-8 flex flex-col gap-6">
<div
    v-for="training in props.trainings"
    :key="training.id"
    class="bg-surface-container-lowest rounded-xl p-card-padding shadow-[0px_4px_20px_rgba(0,0,0,0.05)] hover:-translate-y-0.5 hover:shadow-md transition-all duration-300 flex flex-col sm:flex-row gap-6 border border-surface-container-high relative overflow-hidden group"
>
<div class="absolute left-0 top-0 bottom-0 w-1 bg-primary"></div>
<div class="flex flex-col items-center justify-center bg-surface-container-low rounded-lg p-4 min-w-[100px] border border-surface-variant">
<span class="text-headline-lg font-headline-lg text-primary">{{ new Date(training.starts_at).getDate() }}</span>
<span class="text-label-md font-label-md text-on-surface-variant uppercase tracking-widest">{{ new Date(training.starts_at).toLocaleString('ru-RU', { month: 'short' }) }}</span>
</div>
<div class="flex-1 flex flex-col justify-center">
<div class="flex flex-wrap items-center gap-3 mb-3">
<span class="px-3 py-1 bg-primary-fixed text-on-primary-fixed rounded-full text-label-md font-label-md">Встреча</span>
<span class="text-label-md font-label-md text-outline flex items-center gap-1"><span class="material-symbols-outlined text-[18px]">schedule</span> {{ new Date(training.starts_at).toLocaleTimeString('ru-RU', { hour: '2-digit', minute: '2-digit' }) }}</span>
<span class="text-label-md font-label-md text-outline flex items-center gap-1"><span class="material-symbols-outlined text-[18px]">location_on</span> {{ training.location }}</span>
</div>
<h3 class="text-headline-md font-headline-md text-on-surface mb-2 group-hover:text-primary transition-colors">{{ training.title }}</h3>
<p class="text-body-md font-body-md text-on-surface-variant line-clamp-2">{{ training.description }}</p>
</div>
<div class="flex flex-col justify-end sm:justify-center mt-4 sm:mt-0 border-t border-surface-variant sm:border-t-0 pt-4 sm:pt-0 sm:pl-4 sm:border-l">
<Link :href="route('batyr-ana.events.show', training.id)" class="bg-primary text-on-primary font-button text-button px-6 py-3 rounded-full hover:bg-surface-tint transition-colors w-full sm:w-auto shadow-sm text-center">Подробнее</Link>
</div>
</div>
</div>
</div>
</main>
    </div>
</template>

<style>
.glass-panel {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }
</style>



