<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/Public/AppLayout.vue';

defineOptions({ layout: AppLayout });
</script>

<template>
    <div class="bg-background text-on-background font-body-md min-h-screen flex flex-col antialiased">

        <Head title="Voluntour - Превращаем туризм и волонтерство в инструмент социальной пользы" />
        <!-- TopAppBar -->
        <!-- Main Content -->
        <main class="flex-grow">
            <!-- Hero Section -->
            <section class="relative w-full h-[80vh] min-h-[600px] flex items-center justify-center overflow-hidden">
                <!-- Background Image -->
                <div class="absolute inset-0 z-0">
                    <img alt="A powerful group of young volunteers standing together at sunrise, ready to change the world."
                        class="w-full h-full object-cover object-center"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCMt_hpwKRwEKwgM1tsd9RABglCgPQn-lhm-MrxhfQp2dS4qhhuQKJhYxegtAiLueTMAO-DHfD6q3lB9kRouexlWpQBl0eyCNegEmyQ6qlV7taTipv1WGqV26A84GePBFVPezq-G239IvRvsS4cO6xc3iIixTIyZLNYQcrWPjnEsPMhQ3bUINxgKg4VK3lu-gQswcHXEbpLOLiTZ-2MngdN2oGILpIIhWDoj82kcLe4p9SrTw1YkbjXUOH7Q_x9n-HLEL0ffrE7Bk_z" />
                    <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/30 to-surface/95"></div>
                </div>
                <!-- Hero Content -->
                <div
                    class="relative z-10 w-full max-w-7xl mx-auto px-container-margin text-center md:text-left flex flex-col items-center md:items-start pt-20">
                    <span
                        class="inline-block px-4 py-1 mb-6 rounded-full bg-surface-variant/80 backdrop-blur-sm text-primary font-label-md text-label-md">
                        Социальный Импакт
                    </span>
                    <h1
                        class="font-display-lg text-display-lg text-surface max-w-4xl mb-6 drop-shadow-lg leading-tight">
                        Вместе мы — сила, меняющая мир к лучшему</h1>
                    <p class="font-body-lg text-body-lg text-white/80 max-w-2xl mb-10 drop-shadow-md">
                        Объединяем заботу о природе, поддержку матерей и развитие экологичного туризма в единую
                        экосистему взаимной помощи.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 w-full sm:w-auto">
                        <button
                            class="bg-primary text-on-primary font-button text-button px-8 py-4 rounded-full hover:bg-surface-tint transition-all shadow-lg active:scale-95">
                            Стать волонтером
                        </button>
                        <button
                            class="bg-surface/90 backdrop-blur-sm text-primary font-button text-button px-8 py-4 rounded-full hover:bg-surface transition-all shadow-lg active:scale-95">
                            Узнать больше
                        </button>
                    </div>
                </div>
            </section>
            <!-- Modules Section (Bento Grid) -->
            <section class="py-section-gap px-container-margin w-full max-w-7xl mx-auto -mt-20 relative z-20">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter">
                    <!-- Tourism Card -->
                    <div
                        class="group relative overflow-hidden rounded-xl bg-surface shadow-[0px_4px_20px_rgba(0,0,0,0.05)] hover:shadow-[0px_8px_30px_rgba(0,129,167,0.15)] transition-all duration-300 hover:-translate-y-1 h-full flex flex-col border border-outline-variant/30">
                        <div class="h-32 bg-tourism-sky/10 flex items-center justify-center relative overflow-hidden">
                            <span
                                class="material-symbols-outlined text-[64px] text-tourism-sky/20 absolute -right-4 -bottom-4 group-hover:scale-110 transition-transform">explore</span>
                            <div
                                class="w-16 h-16 rounded-full bg-tourism-sky flex items-center justify-center shadow-lg relative z-10">
                                <span class="material-symbols-outlined text-on-primary text-3xl">explore</span>
                            </div>
                        </div>
                        <div class="p-card-padding flex-grow flex flex-col">
                            <h3 class="font-headline-md text-headline-md text-text-main mb-2">Tourism</h3>
                            <p class="font-body-md text-body-md text-on-surface-variant mb-6 flex-grow">Открывайте
                                уникальные маршруты, поддерживая местное сообщество и экологию.</p>
                            <a class="inline-flex items-center font-button text-button text-tourism-sky group-hover:gap-2 transition-all"
                                href="/tourism">
                                Подробнее <span class="material-symbols-outlined text-sm ml-1">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                    <!-- Volunteer Card -->
                    <div
                        class="group relative overflow-hidden rounded-xl bg-surface shadow-[0px_4px_20px_rgba(0,0,0,0.05)] hover:shadow-[0px_8px_30px_rgba(255,183,2,0.15)] transition-all duration-300 hover:-translate-y-1 h-full flex flex-col border border-outline-variant/30">
                        <div
                            class="h-32 bg-secondary-container/10 flex items-center justify-center relative overflow-hidden">
                            <span
                                class="material-symbols-outlined text-[64px] text-secondary-container/20 absolute -right-4 -bottom-4 group-hover:scale-110 transition-transform">volunteer_activism</span>
                            <div
                                class="w-16 h-16 rounded-full bg-secondary-container flex items-center justify-center shadow-lg relative z-10">
                                <span
                                    class="material-symbols-outlined text-on-secondary-fixed text-3xl">volunteer_activism</span>
                            </div>
                        </div>
                        <div class="p-card-padding flex-grow flex flex-col">
                            <h3 class="font-headline-md text-headline-md text-text-main mb-2">Volunteer</h3>
                            <p class="font-body-md text-body-md text-on-surface-variant mb-6 flex-grow">Присоединяйтесь
                                к инициативам, меняющим жизнь людей к лучшему.</p>
                            <a class="inline-flex items-center font-button text-button text-secondary-container group-hover:gap-2 transition-all"
                                href="/volunteer">
                                Присоединиться <span class="material-symbols-outlined text-sm ml-1">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                    <!-- Eco Card -->
                    <div
                        class="group relative overflow-hidden rounded-xl bg-surface shadow-[0px_4px_20px_rgba(0,0,0,0.05)] hover:shadow-[0px_8px_30px_rgba(131,197,190,0.15)] transition-all duration-300 hover:-translate-y-1 h-full flex flex-col border border-outline-variant/30">
                        <div class="h-32 bg-eco-leaf/10 flex items-center justify-center relative overflow-hidden">
                            <span
                                class="material-symbols-outlined text-[64px] text-eco-leaf/20 absolute -right-4 -bottom-4 group-hover:scale-110 transition-transform">eco</span>
                            <div
                                class="w-16 h-16 rounded-full bg-eco-leaf flex items-center justify-center shadow-lg relative z-10">
                                <span class="material-symbols-outlined text-on-primary text-3xl">eco</span>
                            </div>
                        </div>
                        <div class="p-card-padding flex-grow flex flex-col">
                            <h3 class="font-headline-md text-headline-md text-text-main mb-2">Eco</h3>
                            <p class="font-body-md text-body-md text-on-surface-variant mb-6 flex-grow">Участвуйте в
                                очистке территорий и сохранении природного наследия.</p>
                            <a class="inline-flex items-center font-button text-button text-eco-leaf group-hover:gap-2 transition-all"
                                href="/eco">
                                Начать <span class="material-symbols-outlined text-sm ml-1">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                    <!-- Batyr Ana Card -->
                    <div
                        class="group relative overflow-hidden rounded-xl bg-surface shadow-[0px_4px_20px_rgba(0,0,0,0.05)] hover:shadow-[0px_8px_30px_rgba(226,149,120,0.15)] transition-all duration-300 hover:-translate-y-1 h-full flex flex-col border border-outline-variant/30">
                        <div
                            class="h-32 bg-batyr-ana-rose/10 flex items-center justify-center relative overflow-hidden">
                            <span
                                class="material-symbols-outlined text-[64px] text-batyr-ana-rose/20 absolute -right-4 -bottom-4 group-hover:scale-110 transition-transform">favorite</span>
                            <div
                                class="w-16 h-16 rounded-full bg-batyr-ana-rose flex items-center justify-center shadow-lg relative z-10">
                                <span class="material-symbols-outlined text-on-primary text-3xl">favorite</span>
                            </div>
                        </div>
                        <div class="p-card-padding flex-grow flex flex-col">
                            <h3 class="font-headline-md text-headline-md text-text-main mb-2">Batyr Ana</h3>
                            <p class="font-body-md text-body-md text-on-surface-variant mb-6 flex-grow">Поддержка
                                многодетных матерей и создание безопасного сообщества.</p>
                            <a class="inline-flex items-center font-button text-button text-batyr-ana-rose group-hover:gap-2 transition-all"
                                href="/batyr-ana">
                                Помочь <span class="material-symbols-outlined text-sm ml-1">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </div>
            </section>
            <!-- About & Impact Section -->
            <section class="py-section-gap px-container-margin w-full max-w-7xl mx-auto">
                <div class="flex flex-col lg:flex-row gap-16 items-center">
                    <!-- Text Content -->
                    <div class="w-full lg:w-1/2">
                        <h2 class="font-headline-lg text-headline-lg text-text-main mb-6">Наша миссия: Взаимная забота
                        </h2>
                        <p class="font-body-lg text-body-lg text-on-surface-variant mb-8">
                            Мы верим, что забота о природе и забота о людях неразделимы. Voluntour создает пространство,
                            где экологичный туризм становится двигателем социальных изменений, а волонтерство — способом
                            глубоко познать культуру и природу региона.
                        </p>
                        <!-- Stats Bento -->
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-surface-container-low p-6 rounded-xl border border-surface-variant">
                                <div class="text-primary font-headline-lg text-headline-lg mb-1">100+</div>
                                <div class="font-label-md text-label-md text-on-surface-variant">Очищенных мест</div>
                            </div>
                            <div class="bg-surface-container-low p-6 rounded-xl border border-surface-variant">
                                <div class="text-secondary-container font-headline-lg text-headline-lg mb-1">500+</div>
                                <div class="font-label-md text-label-md text-on-surface-variant">Активных волонтеров
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Image Collage -->
                    <div class="w-full lg:w-1/2 relative h-[500px]">
                        <div
                            class="absolute top-0 right-0 w-3/4 h-3/4 rounded-2xl overflow-hidden shadow-[0px_10px_30px_rgba(0,0,0,0.1)]">
                            <img alt="Volunteers working" class="w-full h-full object-cover"
                                data-alt="A group of diverse, smiling volunteers planting native saplings in a sun-dappled green landscape. The volunteers are wearing comfortable outdoor clothing and are actively engaged in the task, using small trowels and gently pressing the soil around the young plants. The lighting is bright and cheerful, reflecting a light-mode aesthetic with vibrant greens and earthy browns. The mood is collaborative, optimistic, and deeply connected to nature, perfectly illustrating community-driven ecological restoration."
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuBc8jBHGtPQQhro3TpdMP7dc6q-oy-q97DFZTeNdUyTli2KOWdZjMnUuSX6t68y4IwJrKbyG1hxwZ2SW_4_LUAriSp9U6PBdLH7xfKnVz2Vlf_7gBDf2Vbrc5Rgzkrl-6Z4RFz5koOYIJOWDdE-1xFyMf-v493GXfPVB9LNB0yvQDij5241XPRNZAmE6Nr00PHpQe7tCfVMHH394ICVkCI6tWYxDND183vdMHgyZU9gsMRYntI1Lt2_4lo_W7jFRaGy_iHzsMiouacJ" />
                        </div>
                        <div
                            class="absolute bottom-0 left-0 w-2/3 h-2/3 rounded-2xl overflow-hidden shadow-[0px_10px_30px_rgba(0,0,0,0.15)] border-4 border-surface">
                            <img alt="Community support" class="w-full h-full object-cover"
                                data-alt="A heartwarming, candid photograph of a smiling mother interacting gently with her child outdoors in a serene, natural setting. The background is softly blurred (bokeh effect) featuring lush greenery, emphasizing the emotional connection between the figures in the foreground. The lighting is soft and warm, typical of late afternoon, aligning with the Empathetic Modernism design system. The scene conveys a strong sense of safety, care, and mutual stewardship, reflecting the core values of the Batyr Ana pillar."
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuAjoVyCuY8ToTE18p5ysvkQJ1ztxvQrrJSmJHS0jdaCVOBthb5HP98OwCTGKAbx8EBUFNRGVC3eg6H65vLPamHyqThX_LOP625FU78qY5_pBWAHl8RvvfZJYyGpVgVnXfFvprcNxEMwgDYelvu4rkLRS8E4r-pg0HDQETJ3tu3ycVMAMKVh5cWIowefLs6IWjX_Fn04lL9wAQZs_F2uvTLQKBbkFHjazw7_raORsTBXLym9T8jwjuDI6VqMPpPJMzsprBd2V32ikiR6" />
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
</template>

<style>
.glass-panel {
    background: rgba(248, 249, 250, 0.85);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.3);
}

.text-gradient {
    background: linear-gradient(135deg, #00535b 0%, #0081A7 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}
</style>
