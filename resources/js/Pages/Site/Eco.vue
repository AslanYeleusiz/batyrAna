<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/Public/AppLayout.vue';

const props = defineProps({
    locations: {
        type: Array,
        default: () => [],
    },
    events: {
        type: Array,
        default: () => [],
    },
    reports: {
        type: Array,
        default: () => [],
    },
});

defineOptions({ layout: AppLayout });
</script>

<template>
    <div class="bg-background text-on-background font-body-md min-h-screen flex flex-col">
        <Head title="Voluntour - Экология" />
<main class="flex-grow">
<!-- Hero Section -->
<section class="relative w-full h-[614px] min-h-[500px] flex items-center justify-center overflow-hidden">
<div class="absolute inset-0 z-0">
<img alt="Hero Eco Image" class="w-full h-full object-cover" data-alt="A sweeping, breathtaking drone shot of a lush, vibrant green mountain valley with a crystal clear river winding through it. The lighting is soft morning sunlight, casting a hopeful and refreshing glow over the pristine landscape. The visual style is high-end editorial photography, emphasizing the deep teal and eco-green color palette of the design system. The mood is inspiring, serene, and deeply connected to nature, representing the ultimate goal of environmental stewardship." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDn_MRl6qJa2akdhhdzPf5OYyL9sVNbIl6bOAxFNk3mW4rxPJDtT_YzkODKwlwlkq8YJqzV6l8LOKARmEdMz1fr2QcaM83mxrACTrd8WppO1AND2fBoOY7esPGfafK4MN815xQFfCJoCCSg9TgDQKbYrbcOEvUFmh7i4VRiIRoc52zLj5WdPu1qCmS-qNjJqk5FjXUmfsonvfwXioHpoPEWStAUTMWFVsh2NYYr5pQbGsL3EOTX956Mo021Q9VCN_spAg7m3Dgk6lw-"/>
<div class="absolute inset-0 bg-black/30"></div>
</div>
<div class="relative z-10 text-center px-container-margin max-w-4xl mx-auto glass-panel p-8 rounded-xl shadow-lg border border-white/20">
<span class="inline-block px-4 py-1 bg-eco-leaf/20 text-primary font-label-md text-label-md rounded-full mb-4 backdrop-blur-sm">Mutual Stewardship</span>
<h1 class="font-display-lg text-display-lg text-primary mb-6">Защитим природу вместе</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant mb-8 max-w-2xl mx-auto">
                    Каждое действие имеет значение. Сообщайте о загрязнениях, участвуйте в эко-акциях и помогайте нам сохранять чистоту нашей земли для будущих поколений.
                </p>
<div class="flex flex-col sm:flex-row gap-4 justify-center">
<button class="bg-primary text-on-primary font-button text-button px-8 py-3 rounded-full hover:bg-primary-container transition-all active:scale-95 shadow-md flex items-center justify-center gap-2">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">add_location</span>
                        Сообщить о загрязнении
                    </button>
<button class="bg-surface text-primary border border-primary font-button text-button px-8 py-3 rounded-full hover:bg-surface-variant transition-all active:scale-95 flex items-center justify-center gap-2">
<span class="material-symbols-outlined">event</span>
                        Ближайшие акции
                    </button>
</div>
</div>
</section>
<!-- Stats Section -->
<section class="py-12 bg-surface-container-low border-b border-surface-container-high">
<div class="max-w-7xl mx-auto px-container-margin">
<div class="grid grid-cols-1 md:grid-cols-3 gap-8">
<div class="bg-surface p-6 rounded-xl shadow-sm text-center transform transition-transform hover:-translate-y-1 hover:shadow-md">
<div class="text-eco-leaf mb-2 flex justify-center">
<span class="material-symbols-outlined text-4xl" style="font-variation-settings: 'FILL' 1;">delete_sweep</span>
</div>
<div class="font-headline-lg text-headline-lg text-primary mb-1">12,500</div>
<div class="font-label-md text-label-md text-on-surface-variant uppercase">Тонн мусора собрано</div>
</div>
<div class="bg-surface p-6 rounded-xl shadow-sm text-center transform transition-transform hover:-translate-y-1 hover:shadow-md">
<div class="text-eco-leaf mb-2 flex justify-center">
<span class="material-symbols-outlined text-4xl" style="font-variation-settings: 'FILL' 1;">landscape</span>
</div>
<div class="font-headline-lg text-headline-lg text-primary mb-1">450,000</div>
<div class="font-label-md text-label-md text-on-surface-variant uppercase">Кв. метров очищено</div>
</div>
<div class="bg-surface p-6 rounded-xl shadow-sm text-center transform transition-transform hover:-translate-y-1 hover:shadow-md">
<div class="text-eco-leaf mb-2 flex justify-center">
<span class="material-symbols-outlined text-4xl" style="font-variation-settings: 'FILL' 1;">group</span>
</div>
<div class="font-headline-lg text-headline-lg text-primary mb-1">8,240</div>
<div class="font-label-md text-label-md text-on-surface-variant uppercase">Волонтеров участвовало</div>
</div>
</div>
</div>
</section>
<section class="py-section-gap max-w-7xl mx-auto px-container-margin">
<div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-10">
<div>
<h2 class="font-headline-lg text-headline-lg text-primary mb-3">Эко-точки и акции</h2>
<p class="font-body-md text-body-md text-on-surface-variant max-w-2xl">Данные берутся из моделей EcoLocation и EcoEvent: проблемные зоны, статусы и ближайшие уборки.</p>
</div>
<Link :href="route('volunteer.index')" class="text-primary font-button text-button hover:underline flex items-center gap-1">
Стать волонтером <span class="material-symbols-outlined text-sm">arrow_forward</span>
</Link>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-8">
<article
    v-for="location in props.locations"
    :key="location.id"
    class="bg-surface rounded-xl overflow-hidden shadow-[0px_4px_20px_rgba(0,0,0,0.05)] border border-surface-container-high"
>
<div class="h-48 bg-surface-variant">
<img v-if="location.image" :src="location.image" :alt="location.title" class="w-full h-full object-cover" />
</div>
<div class="p-card-padding">
<div class="flex items-center justify-between mb-3">
<span class="font-label-md text-label-md text-eco-leaf">{{ location.pollution_type }}</span>
<span class="font-label-md text-label-md text-outline">{{ location.status }}</span>
</div>
<h3 class="font-headline-md text-headline-md text-on-surface mb-2">{{ location.title }}</h3>
<p class="font-body-md text-body-md text-on-surface-variant line-clamp-2">{{ location.description }}</p>
</div>
</article>
</div>
</section>
<!-- How it Works -->
<section class="py-section-gap max-w-7xl mx-auto px-container-margin">
<div class="text-center mb-12">
<h2 class="font-headline-lg text-headline-lg text-primary mb-4">Как это работает</h2>
<p class="font-body-md text-body-md text-on-surface-variant max-w-2xl mx-auto">Простой алгоритм действий, который помогает нам эффективно очищать территории.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-4 gap-gutter relative">
<!-- Decorative Line for Desktop -->
<div class="hidden md:block absolute top-1/2 left-0 w-full h-0.5 bg-surface-container-high -z-10 transform -translate-y-1/2"></div>
<!-- Step 1 -->
<div class="bg-surface rounded-xl p-card-padding shadow-[0px_4px_20px_rgba(0,0,0,0.05)] text-center relative">
<div class="w-16 h-16 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center mx-auto mb-4 border-4 border-surface shadow-sm">
<span class="material-symbols-outlined text-2xl">report</span>
</div>
<h3 class="font-headline-md text-headline-md text-on-background mb-2 text-lg">1. Сообщите</h3>
<p class="font-body-md text-body-md text-on-surface-variant text-sm">Найдите загрязненный участок и добавьте его на карту с фото.</p>
</div>
<!-- Step 2 -->
<div class="bg-surface rounded-xl p-card-padding shadow-[0px_4px_20px_rgba(0,0,0,0.05)] text-center relative">
<div class="w-16 h-16 rounded-full bg-surface-container-high text-primary flex items-center justify-center mx-auto mb-4 border-4 border-surface shadow-sm">
<span class="material-symbols-outlined text-2xl">fact_check</span>
</div>
<h3 class="font-headline-md text-headline-md text-on-background mb-2 text-lg">2. Верификация</h3>
<p class="font-body-md text-body-md text-on-surface-variant text-sm">Модераторы проверяют заявку и планируют выезд.</p>
</div>
<!-- Step 3 -->
<div class="bg-surface rounded-xl p-card-padding shadow-[0px_4px_20px_rgba(0,0,0,0.05)] text-center relative">
<div class="w-16 h-16 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center mx-auto mb-4 border-4 border-surface shadow-sm">
<span class="material-symbols-outlined text-2xl">volunteer_activism</span>
</div>
<h3 class="font-headline-md text-headline-md text-on-background mb-2 text-lg">3. Уборка</h3>
<p class="font-body-md text-body-md text-on-surface-variant text-sm">Волонтеры собираются на локации для очистки территории.</p>
</div>
<!-- Step 4 -->
<div class="bg-surface rounded-xl p-card-padding shadow-[0px_4px_20px_rgba(0,0,0,0.05)] text-center relative">
<div class="w-16 h-16 rounded-full bg-eco-leaf text-on-primary-fixed flex items-center justify-center mx-auto mb-4 border-4 border-surface shadow-sm">
<span class="material-symbols-outlined text-2xl">published_with_changes</span>
</div>
<h3 class="font-headline-md text-headline-md text-on-background mb-2 text-lg">4. Отчет До/После</h3>
<p class="font-body-md text-body-md text-on-surface-variant text-sm">Публикация результатов и начисление эко-баллов участникам.</p>
</div>
</div>
</section>
<!-- Interactive Map Section -->
<section class="bg-surface-container-low py-section-gap">
<div class="max-w-7xl mx-auto px-container-margin">
<div class="flex flex-col md:flex-row justify-between items-end mb-8 gap-4">
<div>
<h2 class="font-headline-lg text-headline-lg text-primary mb-2">Карта загрязнений</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Актуальные горячие точки, требующие внимания.</p>
</div>
<button class="bg-primary text-on-primary font-button text-button px-6 py-3 rounded-full hover:bg-primary-container transition-all active:scale-95 shadow-sm flex items-center gap-2 whitespace-nowrap">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">add</span>
                        Сообщить о точке
                    </button>
</div>
<div class="bg-surface rounded-xl p-4 shadow-[0px_4px_20px_rgba(0,0,0,0.05)] h-[500px] relative overflow-hidden flex flex-col md:flex-row gap-4">
<!-- Map Placeholder -->
<div class="flex-grow rounded-lg bg-surface-dim relative overflow-hidden h-full">
<img alt="Map view" class="w-full h-full object-cover opacity-80 mix-blend-multiply" data-alt="A clean, modern top-down map interface showing a stylized city layout. The map uses a light mode aesthetic with soft whites, grays, and subtle teal waterways. Several glowing orange and red circular markers indicate areas of interest. The style is minimalist and highly functional, typical of a premium dashboard or app interface." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDNQjcEKaekN1HMMezhmYy1s9dk5Gc1QfWVuDgTme0dTxbHZh1OGws5cztsRDCoOq5sGPQ8Q2vzyW0gfdYZovry40NBTIxcA-yvM2eWe4Bs2Gbwr4Gll2M_5KfUXLVF9vVEbopge1Bl6ZMsFfT8oKf66yOk03kwS-jN1gZT_jpacVczBg9SuYcC5QcBtcupD4Fe_4cfs5pilvZjTNCtalH5zkbHVtzcMlhX7Z37tpq01R_IbVuFkcOiKoMBXm8l2Sx1gb24qvWJkDWX"/>
<!-- Map Pins -->
<div class="absolute top-1/4 left-1/3 transform -translate-x-1/2 -translate-y-1/2 flex flex-col items-center cursor-pointer group">
<div class="bg-error text-on-error rounded-full p-2 shadow-lg mb-1 group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-sm">warning</span>
</div>
<div class="bg-surface text-on-surface text-xs px-2 py-1 rounded shadow-md opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">Высокий приоритет</div>
</div>
<div class="absolute top-1/2 left-2/3 transform -translate-x-1/2 -translate-y-1/2 flex flex-col items-center cursor-pointer group">
<div class="bg-secondary-container text-on-secondary-container rounded-full p-2 shadow-lg mb-1 group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-sm">recycling</span>
</div>
<div class="bg-surface text-on-surface text-xs px-2 py-1 rounded shadow-md opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">В процессе</div>
</div>
</div>
<!-- Map Sidebar -->
<div class="w-full md:w-80 flex flex-col gap-4 overflow-y-auto pr-2">
<h3 class="font-headline-md text-headline-md text-on-background text-lg">Недавние отчеты</h3>
<div class="bg-surface-bright border border-surface-container-high rounded-lg p-4 cursor-pointer hover:border-primary transition-colors">
<div class="flex justify-between items-start mb-2">
<span class="bg-error-container text-on-error-container text-xs px-2 py-1 rounded font-medium">Критично</span>
<span class="text-xs text-outline">2 ч. назад</span>
</div>
<h4 class="font-label-md text-label-md text-on-background mb-1">Стихийная свалка у реки</h4>
<p class="font-body-md text-body-md text-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-sm">location_on</span>
                                Северный берег
                            </p>
</div>
<div class="bg-surface-bright border border-surface-container-high rounded-lg p-4 cursor-pointer hover:border-primary transition-colors">
<div class="flex justify-between items-start mb-2">
<span class="bg-secondary-fixed text-on-secondary-fixed text-xs px-2 py-1 rounded font-medium">Средне</span>
<span class="text-xs text-outline">Вчера</span>
</div>
<h4 class="font-label-md text-label-md text-on-background mb-1">Пластик в парковой зоне</h4>
<p class="font-body-md text-body-md text-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-sm">location_on</span>
                                Центральный парк
                            </p>
</div>
</div>
</div>
</div>
</section>
<!-- Upcoming Events Section -->
<section class="py-section-gap max-w-7xl mx-auto px-container-margin">
<div class="flex flex-col md:flex-row justify-between items-end mb-8 gap-4">
<div>
<h2 class="font-headline-lg text-headline-lg text-primary mb-2">Ближайшие эко-акции</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Присоединяйтесь к команде волонтеров в вашем районе.</p>
</div>
<a class="text-primary font-button text-button hover:underline flex items-center gap-1" href="/eco">
                    Смотреть все <span class="material-symbols-outlined text-sm">arrow_forward</span>
</a>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
<!-- Event Card 1 -->
<div class="bg-surface rounded-xl shadow-[0px_4px_20px_rgba(0,0,0,0.05)] overflow-hidden group hover:-translate-y-1 transition-transform duration-300">
<div class="h-48 overflow-hidden relative">
<img alt="Beach cleanup" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="A group of diverse volunteers actively cleaning up a sandy beach on a bright sunny day. They are wearing casual clothes and bright yellow gloves, picking up plastic debris and placing it into large reusable bags. The ocean is visible in the background. The mood is positive, active, and community-focused. The lighting is natural and bright, emphasizing a clean, modern aesthetic with subtle teal and golden amber tones." src="https://lh3.googleusercontent.com/aida-public/AB6AXuC2sKVVKuEUTZJGYJTyj5EfCSf-h9TtKN9WCOKq__b-n8XS_EUuhCiXfh9zGRn6uuwqQ0FDEATm4QrCWnlN_wQDuU-AWAg366gCfPfbv8RdIi3Ulxk97HRuM-tjsHu6SIbfnE2R-BRVv55A4x1Wve9ih2qL-vn7hGm9XNNH8G7qTpCo8NV8ukez8DhlWmFp6LGGU-6W4_kY1vNZwbSzPw-R09_VKesWV32ldu6E2NqAo9X6baZCgoElVorKV1L13K4zQx5Llgi1HzBJ"/>
<div class="absolute top-4 left-4 bg-surface text-primary px-3 py-1 rounded-full text-sm font-medium flex items-center gap-1 shadow-sm">
<span class="material-symbols-outlined text-sm">calendar_today</span>
                            15 Авг
                        </div>
</div>
<div class="p-card-padding">
<div class="flex items-center gap-2 mb-2 text-sm text-on-surface-variant">
<span class="bg-eco-leaf/20 text-primary-fixed-variant px-2 py-0.5 rounded text-xs font-medium">Очистка берега</span>
</div>
<h3 class="font-headline-md text-headline-md text-on-background text-xl mb-2">Большая уборка на озере</h3>
<div class="flex items-center gap-4 text-sm text-on-surface-variant mb-6">
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm">schedule</span> 09:00 - 14:00</span>
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm">group</span> 24/50</span>
</div>
<button class="w-full bg-secondary-container text-on-secondary-container font-button text-button py-2 rounded-lg hover:bg-secondary-fixed-dim transition-colors">
                            Присоединиться
                        </button>
</div>
</div>
<!-- Event Card 2 -->
<div class="bg-surface rounded-xl shadow-[0px_4px_20px_rgba(0,0,0,0.05)] overflow-hidden group hover:-translate-y-1 transition-transform duration-300">
<div class="h-48 overflow-hidden relative">
<img alt="Forest cleanup" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="A lush, dense pine forest with dappled sunlight filtering through the canopy. In the foreground, hands wearing protective gloves are lifting a piece of discarded plastic from the forest floor, restoring the natural beauty. The color palette features deep greens, earthy browns, and the bright contrast of the gloves. The style is high-quality, realistic photography with a focus on environmental care and mutual stewardship." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCFJXRvK503pXKjgf3FT0L_fQhmKljaitXYeK_Oe953ZibgKUKNRJUXncPznHwKZuMCZSG0qN80MbHvu54mOmdpTg9w3Gcpcurzkmnj0-JBUVpdFJR5zUN2p32NPDi25LfjR2Ic4c3R8D0Fe1hTg4fAdmAmbEwk-83KxuxeYdCellebwUa0V9GUTUs-KTwFVV00WZsOLOXfsDZKvPOO7JgCbvNQWejFNIxPbstQqc3BPaZzWfgW6oOyc9zJtfiuUleeJmhxh6rVxVak"/>
<div class="absolute top-4 left-4 bg-surface text-primary px-3 py-1 rounded-full text-sm font-medium flex items-center gap-1 shadow-sm">
<span class="material-symbols-outlined text-sm">calendar_today</span>
                            22 Авг
                        </div>
</div>
<div class="p-card-padding">
<div class="flex items-center gap-2 mb-2 text-sm text-on-surface-variant">
<span class="bg-eco-leaf/20 text-primary-fixed-variant px-2 py-0.5 rounded text-xs font-medium">Лесополоса</span>
</div>
<h3 class="font-headline-md text-headline-md text-on-background text-xl mb-2">Субботник в Сосновом бору</h3>
<div class="flex items-center gap-4 text-sm text-on-surface-variant mb-6">
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm">schedule</span> 10:00 - 13:00</span>
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm">group</span> 12/30</span>
</div>
<button class="w-full bg-secondary-container text-on-secondary-container font-button text-button py-2 rounded-lg hover:bg-secondary-fixed-dim transition-colors">
                            Присоединиться
                        </button>
</div>
</div>
<!-- Event Card 3 -->
<div class="bg-surface rounded-xl shadow-[0px_4px_20px_rgba(0,0,0,0.05)] overflow-hidden group hover:-translate-y-1 transition-transform duration-300">
<div class="h-48 overflow-hidden relative">
<img alt="Urban recycling" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="A modern urban park setting where a community recycling event is taking place. Colorful recycling bins are lined up on a paved pathway, surrounded by green trees. Volunteers are helping citizens sort their recyclables. The scene is vibrant, organized, and community-driven. The lighting is clear and bright, emphasizing a clean, modern aesthetic that aligns with the deep teal and eco-friendly design system." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCllf2OxkyDD5WT37Jk8kSBlHglv3oYpAoFl45CHIUflxW0GF9fVK8BN5jPQfv5_X0YtFiXE1bQ9xfrIrx5Jf6sBhx7moSQWQKF4NtpzjeDfYui7c8E8hyz0lVw54WgQIxMKVEqjqtRCjVDPCNOfIqi1aIh8b15qKbNDHv6jJw3b3bjofHGh4OQkwwqSVQ25RZhnHpDeztapERUIEtFXsUO9CQbUVCI6FOV5cLugemdSQ6KMYnfx0YnNuNz8AV7wD5V8W34yhSBCb5T"/>
<div class="absolute top-4 left-4 bg-surface text-primary px-3 py-1 rounded-full text-sm font-medium flex items-center gap-1 shadow-sm">
<span class="material-symbols-outlined text-sm">calendar_today</span>
                            28 Авг
                        </div>
</div>
<div class="p-card-padding">
<div class="flex items-center gap-2 mb-2 text-sm text-on-surface-variant">
<span class="bg-secondary-fixed text-secondary-container px-2 py-0.5 rounded text-xs font-medium text-on-secondary-fixed-variant">Сортировка</span>
</div>
<h3 class="font-headline-md text-headline-md text-on-background text-xl mb-2">Городской сбор пластика</h3>
<div class="flex items-center gap-4 text-sm text-on-surface-variant mb-6">
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm">schedule</span> 12:00 - 18:00</span>
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm">group</span> Открыто</span>
</div>
<button class="w-full bg-surface border-2 border-secondary-container text-on-surface font-button text-button py-2 rounded-lg hover:bg-surface-variant transition-colors">
                            Подробнее
                        </button>
</div>
</div>
</div>
</section>
</main>
    </div>
</template>

<style>
.material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .glass-panel {
            background: rgba(248, 249, 250, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
        .eco-gradient {
            background: linear-gradient(135deg, #00535b 0%, #83C5BE 100%);
        }
</style>



