<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/Public/AppLayout.vue';

const props = defineProps({
    destinations: {
        type: Array,
        default: () => [],
    },
    routes: {
        type: Array,
        default: () => [],
    },
});

defineOptions({ layout: AppLayout });
</script>

<template>
    <div class="bg-background text-on-background font-body-md antialiased min-h-screen flex flex-col">

        <Head title="Turkestan Tourism - Voluntour" />
        <!-- Main Content -->
        <main class="flex-grow w-full max-w-7xl mx-auto px-container-margin pt-12 pb-section-gap">
            <!-- Hero Search Section -->
            <section
                class="relative rounded-2xl overflow-hidden mb-section-gap h-[480px] flex items-center justify-center bg-surface-variant shadow-lg">
                <img class="absolute inset-0 w-full h-full object-cover"
                    data-alt="A breathtaking landscape view of Turkestan region in Kazakhstan. Majestic mountains in the background with golden hour lighting casting long soft shadows. A winding trail leads into the distance. The scene uses a sophisticated palette of warm golds, deep earthy browns, and crisp clear blue skies, establishing a light-mode, inspiring, and organic aesthetic."
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuA9dsHo-kDOOMO08ysCGgpO6mN7qbtY9B3vENsC4Kh2EIwXc9xGoWoRKgRGmNUoQflvEvcA3TwpZ1EKCTxocpXFeEWkPVdKUdizISniaiOfncfSpA3jOy4ekC0nNRbmU7o6W1tnN0676jW5Wp8tNBg_gQaiXCc7T83CZ6yU3J2y-raeg_qpYBV7S_DWTwkdsFW0bqjeJE69xdGf0doPgnpiz5iqVoKI5HcC269zJPYigApnHWww28ZpLnwlFr56BZfnFmv8RfF0bBFs" />
                <div class="absolute inset-0 bg-black/40"></div>
                <div class="relative z-10 w-full max-w-4xl px-4 text-center flex flex-col items-center">
                    <h1
                        class="font-display-lg text-display-lg text-white mb-10 drop-shadow-xl font-bold tracking-tight">
                        Открой для себя Туркестан</h1>
                    <div
                        class="glass-card rounded-full p-2 flex items-center shadow-2xl w-full max-w-2xl mx-auto transition-transform focus-within:scale-[1.02] duration-300">
                        <span class="material-symbols-outlined text-outline ml-5 mr-3" data-icon="search">search</span>
                        <input
                            class="w-full bg-transparent border-none focus:ring-0 text-body-lg font-body-lg text-text-main placeholder:text-outline py-4 px-2"
                            placeholder="Найти маршруты, места или гидов..." type="text" />
                        <button
                            class="bg-primary text-on-primary rounded-full px-8 py-4 font-button text-button hover:bg-surface-tint shadow-md transition-colors whitespace-nowrap ml-2">Поиск</button>
                    </div>
                </div>
            </section>
            
            <section class="mb-section-gap">
                <h2 class="font-headline-lg text-headline-lg text-on-background mb-10 text-center md:text-left">
                    Популярные места</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <Link v-for="destination in props.destinations" :key="destination.id"
                        :href="route('tourism.show', destination.slug)"
                        class="group bg-surface rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-outline-variant/30">
                        <div class="h-56 bg-surface-variant overflow-hidden">
                            <img v-if="destination.image" :src="destination.image" :alt="destination.title"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                        </div>
                        <div class="p-card-padding">
                            <div class="flex items-center justify-between mb-3">
                                <span class="font-label-md text-label-md text-tourism-sky">{{ destination.category
                                    }}</span>
                                <span class="font-label-md text-label-md text-outline flex items-center gap-1"><span
                                        class="material-symbols-outlined text-[16px]">star</span>{{ destination.rating
                                    }}</span>
                            </div>
                            <h3 class="font-headline-md text-headline-md text-on-surface mb-2">{{ destination.title }}
                            </h3>
                            <p class="font-body-md text-body-md text-on-surface-variant line-clamp-2">{{
                                destination.excerpt }}</p>
                        </div>
                    </Link>
                </div>
            </section>
        </main>
    </div>
</template>

<style>
.glass-card {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255, 255, 255, 0.4);
}
</style>
