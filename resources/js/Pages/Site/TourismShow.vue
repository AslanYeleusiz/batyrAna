<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/Public/AppLayout.vue';

defineOptions({ layout: AppLayout });
</script>

<template>
    <div class="bg-background text-on-background min-h-screen font-body-md text-body-md flex flex-col">

        <Head title="Тайны древнего Отырара - Voluntour" />
        <!-- Top Navigation (Desktop) -->
        <!-- Main Content -->
        <main class="flex-grow w-full max-w-7xl mx-auto px-gutter md:px-container-margin pt-6 md:pt-12 pb-32">
            <!-- Back Button -->
            <a class="inline-flex items-center gap-2 text-primary hover:text-primary-container transition-colors mb-6 font-label-md text-label-md group"
                href="/tourism">
                <span class="material-symbols-outlined group-hover:-translate-x-1 transition-transform"
                    data-icon="arrow_back">arrow_back</span>
                Back to Tours
            </a>
            <!-- Hero / Gallery Section -->
            <section class="mb-section-gap">
                <div
                    class="grid grid-cols-1 md:grid-cols-4 gap-4 h-[400px] md:h-[500px] rounded-2xl overflow-hidden shadow-lg">
                    <div class="md:col-span-3 h-full relative group cursor-pointer">
                        <img alt="Ancient ruins of Otyrar"
                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                            data-alt="A sweeping, majestic wide shot of ancient adobe ruins in a desert landscape under a clear, bright blue sky. The scene is bathed in warm, golden hour sunlight, casting soft shadows that highlight the textured, crumbling walls of the historical site. The aesthetic is organic and tactile, reflecting a high-trust, empathetic modernism with rich earth tones and a sense of historical depth. High-quality nature photography style, clear and focused."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuAwBc6zoNFH90srQq8eqJEguFiV8jq9gVLtr4-CnKSFHUt0x6kbJEUJaH0vC7Xz7Dy-viXPKYXQNA_7qnWl4qcyFeUsdWmUjQtLoP4wFrYDfRf6IdYCcjcuAYQw0c8jc35yiOYmBfEhhwtjPXQFz37gAYRRFKki7juu2Uk4c-ABltcJr7kLYkjOaxuvagQjVdyb7PR91ECLQ9Bs-p9Ro9FGPOYPetg40BqcstGrwStlNodJBVhmkk71klRjNxOjbnvosayacg9rzwYA" />
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent flex items-end p-6 md:p-8">
                            <div>
                                <div class="flex gap-2 mb-3">
                                    <span
                                        class="bg-tourism-sky/20 backdrop-blur-md text-white font-label-md text-label-md px-3 py-1 rounded-full flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[16px]"
                                            data-icon="history">history</span> History
                                    </span>
                                    <span
                                        class="bg-eco-leaf/20 backdrop-blur-md text-white font-label-md text-label-md px-3 py-1 rounded-full flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[16px]"
                                            data-icon="hiking">hiking</span> 1 Day
                                    </span>
                                </div>
                                <h1
                                    class="font-headline-lg-mobile md:font-headline-lg text-headline-lg-mobile md:text-headline-lg text-white mb-2">
                                    Тайны древнего Отырара</h1>
                                <p class="font-body-lg text-body-lg text-white/90 max-w-2xl">Однодневное путешествие в
                                    один из древнейших городов Великого Шелкового пути</p>
                            </div>
                        </div>
                    </div>
                    <div class="hidden md:flex flex-col gap-4 h-full">
                        <div class="h-1/2 rounded-2xl overflow-hidden relative group cursor-pointer">
                            <img alt="Details of ancient architecture"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                data-alt="A close-up shot of intricate, ancient brickwork and terracotta details on a historical mausoleum in Central Asia. The sunlight catches the geometric patterns, creating a tactile, organic feel. The image is warm, inviting, and highly detailed, conveying a sense of heritage and careful preservation. Bright, clear lighting aligns with a modern, high-trust visual language."
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuBJI3k3DbDy-4juB0FNXZynm0FV_ZOs23GGKyK2nhmo1-db1xYEQxiHE1hYFYB2OkPalQM1NwYLGuf3Sqa5594NZ4ipMLb_uiMK5QsunRjoMPQXzy6-MDWBPTrsQz-bWeueoCIW1gOintg4MK2rI1FrxcZgY-am_YIB3p6ObnLfckJ-G-N-LpFaZCsGcwGnwky-vUIuUTlp4fg0-Mo8UU1bMHQ6Dec3yvoK7xwo1yjCzanuZCYAB3h-FBUmwlyLNqaMBdhvFTmHBmDp" />
                        </div>
                        <div class="h-1/2 rounded-2xl overflow-hidden relative group cursor-pointer">
                            <img alt="Desert landscape near Otyrar"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                data-alt="A scenic view of a vast, golden steppe landscape leading up to ancient archaeological mounds in the distance. The sky is a brilliant, clear blue with a few wispy clouds. The lighting is soft and atmospheric, creating a sense of peaceful exploration and ecological respect. The composition is balanced, utilizing high-quality whitespace and organic depth."
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuALZR5MeTZdZ0f52pNj2EoG2yaXE8nKMUKeio8ntkzYve3DRg-SGf0UErBuyCyS78KxWFj7QvXWFN6aXxamCWNBgc7_d-CcfR5Pt8IeFw3U238UEZqh6h2tVXd21-Lvi7Tkj0kst3nZMtNB9JO-pISEFv1BodDeJWNJDtwnofMVrwxXtVdYvtIPbf29EOqJJc2LfQ-csVPnsYv6J3QeqtjQx-T31MXdBC5RBkmz3wWrpiF4UY7tB_Q05qBbz2kIHAEwIQFHWsX7uPqB" />
                            <div
                                class="absolute inset-0 bg-black/30 flex items-center justify-center hover:bg-black/40 transition-colors">
                                <span class="text-white font-button text-button flex items-center gap-2">
                                    <span class="material-symbols-outlined"
                                        data-icon="photo_library">photo_library</span>
                                    View All (12)
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Content Split Layout -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 md:gap-12 relative">
                <!-- Left Column (Details) -->
                <div class="lg:col-span-2 flex flex-col gap-section-gap">
                    <!-- Overview -->
                    <section>
                        <h2 class="font-headline-md text-headline-md text-on-surface mb-4">Обзор маршрута</h2>
                        <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                            Погрузитесь в историю Великого Шелкового пути. Отырар — это не просто руины, это место, где
                            пересекались культуры, торговля и наука. Вы пройдете по улицам, где когда-то гулял
                            Аль-Фараби, увидите остатки древних бань, мечетей и жилых кварталов. Наш гид расскажет вам о
                            героической обороне города от войск Чингисхана и его последующем возрождении.
                        </p>
                    </section>
                    <!-- Itinerary (Bento Grid approach) -->
                    <section>
                        <h2 class="font-headline-md text-headline-md text-on-surface mb-6">Программа тура</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div
                                class="bg-surface-container-low rounded-xl p-card-padding border border-surface-variant hover:shadow-[0_4px_20px_rgba(0,0,0,0.05)] hover:-translate-y-0.5 transition-all duration-300">
                                <div class="flex items-center gap-3 mb-3 text-primary">
                                    <span class="material-symbols-outlined" data-icon="schedule">schedule</span>
                                    <span class="font-label-md text-label-md font-bold">08:00 - 08:30</span>
                                </div>
                                <h3 class="font-button text-button text-on-surface mb-2">Сбор и выезд</h3>
                                <p class="font-body-md text-body-md text-on-surface-variant text-sm">Встреча у
                                    центрального стадиона. Инструктаж по технике безопасности и знакомство с группой.
                                </p>
                            </div>
                            <div
                                class="bg-surface-container-low rounded-xl p-card-padding border border-surface-variant hover:shadow-[0_4px_20px_rgba(0,0,0,0.05)] hover:-translate-y-0.5 transition-all duration-300">
                                <div class="flex items-center gap-3 mb-3 text-primary">
                                    <span class="material-symbols-outlined"
                                        data-icon="directions_bus">directions_bus</span>
                                    <span class="font-label-md text-label-md font-bold">08:30 - 10:30</span>
                                </div>
                                <h3 class="font-button text-button text-on-surface mb-2">Дорога в Отырар</h3>
                                <p class="font-body-md text-body-md text-on-surface-variant text-sm">Комфортабельный
                                    автобус. По пути гид расскажет вводную лекцию о регионе.</p>
                            </div>
                            <div
                                class="bg-surface-container-low rounded-xl p-card-padding border border-surface-variant hover:shadow-[0_4px_20px_rgba(0,0,0,0.05)] hover:-translate-y-0.5 transition-all duration-300">
                                <div class="flex items-center gap-3 mb-3 text-primary">
                                    <span class="material-symbols-outlined" data-icon="explore">explore</span>
                                    <span class="font-label-md text-label-md font-bold">10:30 - 13:30</span>
                                </div>
                                <h3 class="font-button text-button text-on-surface mb-2">Экскурсия по городищу</h3>
                                <p class="font-body-md text-body-md text-on-surface-variant text-sm">Осмотр раскопок,
                                    древних стен, ворот и ремесленных кварталов.</p>
                            </div>
                            <div
                                class="bg-surface-container-low rounded-xl p-card-padding border border-surface-variant hover:shadow-[0_4px_20px_rgba(0,0,0,0.05)] hover:-translate-y-0.5 transition-all duration-300">
                                <div class="flex items-center gap-3 mb-3 text-primary">
                                    <span class="material-symbols-outlined" data-icon="restaurant">restaurant</span>
                                    <span class="font-label-md text-label-md font-bold">13:30 - 14:30</span>
                                </div>
                                <h3 class="font-button text-button text-on-surface mb-2">Обед</h3>
                                <p class="font-body-md text-body-md text-on-surface-variant text-sm">Традиционный обед в
                                    местном кафе (включен в стоимость).</p>
                            </div>
                        </div>
                    </section>
                    <!-- Inclusivity / Accessibility -->
                    <section class="bg-surface-container-lowest rounded-2xl p-6 border-l-4 border-eco-leaf shadow-sm">
                        <div class="flex items-start gap-4">
                            <div class="bg-eco-leaf/10 p-3 rounded-full text-eco-leaf shrink-0">
                                <span class="material-symbols-outlined"
                                    data-icon="accessible_forward">accessible_forward</span>
                            </div>
                            <div>
                                <h2 class="font-headline-md text-headline-md text-on-surface mb-2 text-lg">Инклюзивность
                                    и доступность</h2>
                                <p class="font-body-md text-body-md text-on-surface-variant mb-4">
                                    Мы стремимся сделать историю доступной для всех. Данный маршрут имеет следующие
                                    особенности:
                                </p>
                                <ul class="space-y-3">
                                    <li
                                        class="flex items-center gap-3 text-on-surface-variant font-body-md text-body-md">
                                        <span class="material-symbols-outlined text-primary text-[20px]"
                                            data-icon="check_circle" data-weight="fill">check_circle</span>
                                        Доступно для инвалидных колясок (основные дорожки вымощены).
                                    </li>
                                    <li
                                        class="flex items-center gap-3 text-on-surface-variant font-body-md text-body-md">
                                        <span class="material-symbols-outlined text-primary text-[20px]"
                                            data-icon="check_circle" data-weight="fill">check_circle</span>
                                        Аудиогиды с субтитрами для слабослышащих.
                                    </li>
                                    <li
                                        class="flex items-center gap-3 text-on-surface-variant font-body-md text-body-md">
                                        <span class="material-symbols-outlined text-primary text-[20px]"
                                            data-icon="check_circle" data-weight="fill">check_circle</span>
                                        Специальные зоны отдыха каждые 500 метров.
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </section>
                </div>
                <!-- Right Column (Sticky Booking Card & Guide) -->
                <div class="lg:col-span-1">
                    <div class="sticky top-24 flex flex-col gap-6">
                        <!-- Booking Card -->
                        <div
                            class="bg-surface-container-lowest rounded-2xl p-6 shadow-[0_4px_24px_rgba(0,0,0,0.06)] border border-surface-variant">
                            <div class="flex justify-between items-end mb-6">
                                <div>
                                    <p class="font-label-md text-label-md text-on-surface-variant mb-1">Стоимость</p>
                                    <div class="flex items-baseline gap-1">
                                        <span class="font-display-lg text-display-lg text-primary">15 000</span>
                                        <span class="font-headline-md text-headline-md text-primary">₸</span>
                                    </div>
                                </div>
                                <span class="font-label-md text-label-md text-on-surface-variant">за человека</span>
                            </div>
                            <div class="space-y-4 mb-6">
                                <div class="flex justify-between items-center py-3 border-b border-surface-variant">
                                    <span
                                        class="font-body-md text-body-md text-on-surface-variant flex items-center gap-2">
                                        <span class="material-symbols-outlined text-outline"
                                            data-icon="calendar_month">calendar_month</span> Дата
                                    </span>
                                    <span
                                        class="font-button text-button text-on-surface cursor-pointer text-primary hover:underline">Выбрать</span>
                                </div>
                                <div class="flex justify-between items-center py-3 border-b border-surface-variant">
                                    <span
                                        class="font-body-md text-body-md text-on-surface-variant flex items-center gap-2">
                                        <span class="material-symbols-outlined text-outline"
                                            data-icon="group">group</span> Участники
                                    </span>
                                    <div class="flex items-center gap-3 bg-surface-container-low rounded-lg px-2 py-1">
                                        <button class="text-outline hover:text-primary"><span
                                                class="material-symbols-outlined text-[20px]"
                                                data-icon="remove">remove</span></button>
                                        <span class="font-button text-button w-4 text-center">1</span>
                                        <button class="text-outline hover:text-primary"><span
                                                class="material-symbols-outlined text-[20px]"
                                                data-icon="add">add</span></button>
                                    </div>
                                </div>
                            </div>
                            <button
                                class="w-full bg-primary text-on-primary font-button text-button py-4 rounded-xl hover:bg-on-primary-fixed-variant transition-colors shadow-sm active:scale-[0.98]">
                                Забронировать
                            </button>
                            <p class="text-center font-label-md text-label-md text-on-surface-variant mt-4 text-sm">
                                Бесплатная отмена за 24 часа
                            </p>
                        </div>
                        <!-- Guide Profile Card -->
                        <div
                            class="bg-surface-container-low rounded-2xl p-5 border border-surface-variant flex items-center gap-4">
                            <img alt="Guide portrait" class="w-16 h-16 rounded-full object-cover shadow-sm"
                                data-alt="A warm, professional headshot of a young Central Asian male tour guide. He is smiling invitingly, set against a soft, out-of-focus natural background. The lighting is bright and natural, emphasizing a friendly, high-trust, and empathetic modernism aesthetic consistent with a community-driven tourism platform."
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuDBSP64Sp3bSr4quL02VPPj9p0tdExiZA_khYh4lXkWLzQ4ONEqyvoM1TXF5tO6DUy3N95n4Hp72vj_PFKpp_kebHYN5lQZZWuJ7QrAVQVxuPGq1S0NEOm5DUQ8LyTmt1EBjrAkt0b3MTk650hd8FFI1MgtzW2PbzjawOkEzLCqpinZEWsQQGkbSQ_4lfinjHW-xdXVGGuJa4Lb3MAgWIvTFN0STxHVOoKYUtthXIE2ZXKY6RLqfxxJ-afx2Gbw6BltAUYEZizIVujy" />
                            <div>
                                <p class="font-label-md text-label-md text-on-surface-variant mb-1">Ваш гид</p>
                                <h3 class="font-button text-button text-on-surface">Айбек</h3>
                                <p class="font-body-md text-body-md text-primary text-sm flex items-center gap-1 mt-1">
                                    <span class="material-symbols-outlined text-[16px]"
                                        data-icon="military_tech">military_tech</span> Стаж 5 лет
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        <!-- Bottom Navigation (Mobile) -->
    </div>
</template>

<style>
.material-symbols-outlined {
    font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
}

.material-symbols-outlined[data-weight="fill"] {
    font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24;
}
</style>
