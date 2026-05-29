<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/Public/AppLayout.vue';

const props = defineProps({
    posts: {
        type: Array,
        default: () => [],
    },
    questions: {
        type: Array,
        default: () => [],
    },
    trainings: {
        type: Array,
        default: () => [],
    },
});

defineOptions({ layout: AppLayout });
</script>

<template>
    <div class="bg-background text-on-background font-body-md min-h-screen flex flex-col">

        <Head title="Batyr Ana - Поддержка и сообщество" />
        <!-- Main Content -->
        <main class="flex-grow flex flex-col">
            <!-- Hero Section -->
            <section class="relative w-full py-section-gap rose-gradient px-container-margin overflow-hidden">
                <div class="max-w-7xl mx-auto relative z-10 flex flex-col md:flex-row items-center gap-12">
                    <div class="w-full md:w-1/2 flex flex-col gap-6">
                        <span class="text-batyr-ana-rose font-label-md text-label-md uppercase tracking-wider">Модуль
                            Batyr Ana</span>
                        <h1 class="font-display-lg text-display-lg text-on-background">Поддержка и сообщество для мам
                            особенных детей</h1>
                        <p class="font-body-lg text-body-lg text-on-surface-variant">Безопасное пространство для обмена
                            опытом, получения анонимной помощи и поиска квалифицированных специалистов.</p>
                        <!-- Safety Note -->
                        <div
                            class="mt-4 p-4 bg-surface-container-highest border-l-4 border-batyr-ana-rose rounded-r-lg flex gap-3 items-start">
                            <span class="material-symbols-outlined text-batyr-ana-rose">info</span>
                            <p class="font-body-md text-body-md text-on-surface-variant text-sm">Информация на платформе
                                носит рекомендательный характер и не заменяет профессиональную медицинскую консультацию.
                            </p>
                        </div>
                        <div class="flex flex-wrap gap-4 mt-4">
                            <Link :href="route('batyr-ana.community')"
                                class="bg-batyr-ana-rose text-white px-6 py-3 rounded-full font-button text-button hover:opacity-90 transition-opacity flex items-center gap-2">
                                <span class="material-symbols-outlined">forum</span>
                                Присоединиться к сообществу
                            </Link>
                            <Link :href="route('batyr-ana.community')"
                                class="border-2 border-outline text-on-surface px-6 py-3 rounded-full font-button text-button hover:bg-surface-variant transition-colors flex items-center gap-2">
                                <span class="material-symbols-outlined">help</span>
                                Задать анонимный вопрос
                            </Link>
                        </div>
                    </div>
                    <div class="w-full md:w-1/2">
                        <div class="relative w-full aspect-[4/3] rounded-2xl overflow-hidden soft-shadow"
                            data-alt="A serene, soft-lit portrait of a mother gently holding the hand of her child in a calm, neutral-toned room. The atmosphere is warm, empathetic, and reassuring, using soft natural light pouring through a window. The color palette features gentle lavenders, warm beiges, and soft roses, reflecting the Empathetic Modernism style. The mood is one of quiet strength and mutual support."
                            style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuB3IHDEQ4Hmfmtbs7OZ-D5XNwRNg9CXi6zM2pL_-FUvzG7Ht3saVpoULDLT7mIoIusaL-ZVLkhpWTg0IhvY4UbjjnPSPCW_rMa0CmtE4UrvpsxGuo0IF2ASmYuffeFNai1E9aSaoeDDYGPmA1PJdJUEBZub4A24djtv9QBaqY3i4rSC835vWp_0fZ_gFubRiP7H3RCTxPyw6BwYWZPFBCyO9drzrucIOF14dm7E2BpIrE6lvv3zzG_uuYDTCEUeK2sDOzlvmXhZoyT_'); background-size: cover; background-position: center;">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Features Bento Grid -->
            <section class="max-w-7xl mx-auto px-container-margin py-section-gap w-full">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 auto-rows-[250px]">
                    <!-- Community Feed Card (Spans 2 columns) -->
                    <div
                        class="md:col-span-2 bg-surface rounded-2xl p-card-padding soft-shadow hover-lift flex flex-col justify-between relative overflow-hidden group border border-surface-variant">
                        <div class="relative z-10 flex flex-col gap-2">
                            <div
                                class="w-10 h-10 rounded-full bg-batyr-ana-rose/20 flex items-center justify-center text-batyr-ana-rose mb-2">
                                <span class="material-symbols-outlined">group</span>
                            </div>
                            <h3 class="font-headline-md text-headline-md text-on-surface">Лента сообщества</h3>
                            <p class="font-body-md text-body-md text-on-surface-variant max-w-md">Делитесь историями,
                                находите поддержку и общайтесь с теми, кто понимает ваш путь.</p>
                        </div>
                        <div class="relative z-10 mt-auto">
                            <Link
                                class="text-batyr-ana-rose font-button text-button flex items-center gap-1 hover:underline"
                                :href="route('batyr-ana.community')">
                                Перейти в ленту <span class="material-symbols-outlined text-sm">arrow_forward</span>
                            </Link>
                        </div>
                        <div class="absolute right-0 bottom-0 opacity-10 group-hover:opacity-20 transition-opacity">
                            <span class="material-symbols-outlined" style="font-size: 150px;">diversity_1</span>
                        </div>
                    </div>
                    <!-- Anonymous Question Card -->
                    <div
                        class="bg-primary rounded-2xl p-card-padding soft-shadow hover-lift flex flex-col justify-between text-on-primary">
                        <div class="flex flex-col gap-2">
                            <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center mb-2">
                                <span class="material-symbols-outlined">incognito</span>
                            </div>
                            <h3 class="font-headline-md text-headline-md">Анонимный вопрос</h3>
                            <p class="font-body-md text-body-md opacity-90 text-sm">Безопасное пространство для сложных
                                вопросов. Ваша личность скрыта.</p>
                        </div>
                        <Link :href="route('batyr-ana.community')"
                            class="bg-white text-primary px-4 py-2 rounded-full font-button text-button mt-4 w-full text-center hover:bg-surface transition-colors">
                            Спросить сейчас
                        </Link>
                    </div>
                    <!-- Directory Card -->
                    <Link :href="route('batyr-ana.specialists')"
                        class="bg-surface rounded-2xl p-card-padding soft-shadow hover-lift flex flex-col gap-3 border border-surface-variant">
                        <div
                            class="w-10 h-10 rounded-full bg-tourism-sky/10 flex items-center justify-center text-tourism-sky mb-1">
                            <span class="material-symbols-outlined">medical_information</span>
                        </div>
                        <h3 class="font-headline-md text-headline-md text-on-surface text-lg">Каталог специалистов</h3>
                        <p class="font-body-md text-body-md text-on-surface-variant text-sm">Проверенные врачи,
                            психологи и терапевты.</p>
                    </Link>
                    <!-- Training Calendar Card -->
                    <Link :href="route('batyr-ana.events')"
                        class="md:col-span-2 bg-surface rounded-2xl p-card-padding soft-shadow hover-lift flex flex-row items-center justify-between border border-surface-variant overflow-hidden relative">
                        <div class="flex flex-col gap-3 z-10">
                            <div
                                class="w-10 h-10 rounded-full bg-secondary-container/20 flex items-center justify-center text-secondary mb-1">
                                <span class="material-symbols-outlined">calendar_month</span>
                            </div>
                            <h3 class="font-headline-md text-headline-md text-on-surface text-lg">Календарь мероприятий
                            </h3>
                            <p class="font-body-md text-body-md text-on-surface-variant text-sm">Вебинары, тренинги и
                                очные встречи.</p>
                        </div>
                        <div class="hidden sm:flex items-center justify-center z-10 mr-8">
                            <div
                                class="w-32 h-32 rounded-full border-4 border-surface-variant flex items-center justify-center relative">
                                <div class="absolute inset-0 border-4 border-batyr-ana-rose rounded-full"
                                    style="clip-path: polygon(0 0, 100% 0, 100% 100%, 0 50%);"></div>
                                <div class="text-center">
                                    <span class="block font-headline-md text-headline-md text-on-surface">{{
                                        props.trainings.length || 12 }}</span>
                                    <span
                                        class="block font-label-md text-label-md text-on-surface-variant text-xs">событий</span>
                                </div>
                            </div>
                        </div>
                    </Link>
                </div>
            </section>
        </main>
        <!-- Footer -->
        <section class="w-full py-section-gap px-container-margin bg-surface-container-lowest">
            <div class="max-w-7xl mx-auto">
                <div class="flex flex-col md:flex-row justify-between items-end gap-4 mb-12">
                    <div>
                        <h2 class="font-display-lg text-headline-lg text-on-background mb-2">Статьи экспертов</h2>
                        <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl">Полезные материалы от
                            квалифицированных психологов и специалистов.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                    <div v-for="post in props.posts" :key="post.id" class="flex flex-col gap-4 group cursor-pointer">
                        <div class="aspect-video rounded-xl overflow-hidden soft-shadow relative">
                            <img v-if="post.image" :src="post.image" :alt="post.title"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" />
                            <div v-else
                                class="absolute inset-0 bg-surface-variant/20 group-hover:bg-surface-variant/10 transition-colors">
                            </div>
                            <span
                                class="absolute top-3 left-3 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-xs font-label-md text-batyr-ana-rose">{{
                                post.category }}</span>
                        </div>
                        <div class="flex flex-col gap-2">
                            <div class="flex items-center gap-2 text-xs text-on-surface-variant">
                                <span class="material-symbols-outlined text-sm">schedule</span>
                                <span>8 мин чтение</span>
                            </div>
                            <h3
                                class="font-headline-md text-headline-md text-lg text-on-surface group-hover:text-primary transition-colors">
                                {{ post.title }}</h3>
                            <p class="text-body-md font-body-md text-on-surface-variant line-clamp-2">{{ post.excerpt }}
                            </p>
                            <Link :href="route('batyr-ana.community.show', post.slug)"
                                class="text-batyr-ana-rose font-button text-button flex items-center gap-1 hover:underline mt-2">
                                Читать далее <span class="material-symbols-outlined text-sm">arrow_forward</span>
                            </Link>
                        </div>
                    </div>
                </div>

                <div class="flex justify-center">
                    <Link :href="route('batyr-ana.specialists.blog')"
                        class="border-2 border-batyr-ana-rose text-batyr-ana-rose px-8 py-3 rounded-full font-button text-button hover:bg-batyr-ana-rose hover:text-white transition-all">
                        Посмотреть все статьи
                    </Link>
                </div>
            </div>
        </section>
    </div>
</template>

<style>
.glass-effect {
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
}

.soft-shadow {
    box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.05);
}

.hover-lift {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.hover-lift:hover {
    transform: translateY(-2px);
    box-shadow: 0px 8px 24px rgba(0, 0, 0, 0.08);
}

.rose-gradient {
    background: linear-gradient(135deg, rgba(226, 149, 120, 0.1) 0%, rgba(226, 149, 120, 0.05) 100%);
}
</style>
