<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/Public/AppLayout.vue';

const props = defineProps({
    events: {
        type: Array,
        default: () => [],
    },
});

defineOptions({ layout: AppLayout });
</script>

<template>
    <div class="bg-background text-on-background antialiased selection:bg-primary-container selection:text-on-primary-container">
        <Head title="Voluntour - Волонтерство и Эко" />
<main class="max-w-7xl mx-auto px-container-margin py-section-gap grid grid-cols-1 lg:grid-cols-12 gap-8">
<!-- Left Column: Profile & Map (Bento Grid Style) -->
<div class="lg:col-span-4 flex flex-col gap-8">
<!-- Volunteer Profile Preview -->
<section class="glass-card rounded-xl p-card-padding shadow-[0px_4px_20px_rgba(0,0,0,0.05)]">
<div class="flex items-center gap-4 mb-6">
<div class="w-16 h-16 rounded-full bg-surface-variant flex items-center justify-center overflow-hidden border-2 border-primary-container">
<span class="material-symbols-outlined text-primary text-3xl" style="font-variation-settings: 'FILL' 1;">person</span>
</div>
<div>
<h2 class="font-headline-md text-headline-md text-primary">Айнур Т.</h2>
<p class="font-body-md text-body-md text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-sm text-secondary-container" style="font-variation-settings: 'FILL' 1;">star</span>
                            Эко-активист
                        </p>
</div>
</div>
<div class="grid grid-cols-2 gap-4 mb-6">
<div class="bg-surface-container-low rounded-lg p-3 text-center">
<span class="font-display-lg text-headline-lg text-primary block">124</span>
<span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Часа</span>
</div>
<div class="bg-surface-container-low rounded-lg p-3 text-center">
<span class="font-display-lg text-headline-lg text-secondary-container block">12</span>
<span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Ивентов</span>
</div>
</div>
<div class="space-y-2">
<div class="flex justify-between items-center font-label-md text-label-md text-on-surface-variant">
<span>Уровень: Мастер</span>
<span>80% до Легенды</span>
</div>
<div class="w-full bg-surface-variant rounded-full h-2.5">
<div class="bg-secondary-container h-2.5 rounded-full" style="width: 80%"></div>
</div>
</div>
<div class="mt-6">
<h3 class="font-body-md text-body-md font-semibold text-primary mb-3">Сертификаты</h3>
<div class="flex gap-2">
<div class="bg-eco-leaf/20 text-primary-container font-label-md text-label-md px-3 py-1 rounded-full flex items-center gap-1 border border-eco-leaf/30">
<span class="material-symbols-outlined text-sm">eco</span> Защитник
                        </div>
<div class="bg-surface-gray text-on-surface-variant font-label-md text-label-md px-3 py-1 rounded-full flex items-center gap-1 border border-outline-variant">
<span class="material-symbols-outlined text-sm">volunteer_activism</span> Добряк
                        </div>
</div>
</div>
</section>
<!-- Map View (Dirty Spots) -->
<section class="glass-card rounded-xl shadow-[0px_4px_20px_rgba(0,0,0,0.05)] overflow-hidden flex flex-col h-[400px]">
<div class="p-card-padding border-b border-surface-variant bg-surface/50">
<h2 class="font-headline-md text-headline-md text-primary flex items-center gap-2">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">map</span>
                        Карта загрязнений
                    </h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-1">Отметки пользователей и предстоящие уборки</p>
</div>
<div class="flex-1 bg-surface-variant relative overflow-hidden group">
<img alt="Карта эко-проблем" class="w-full h-full object-cover opacity-80 mix-blend-multiply group-hover:scale-105 transition-transform duration-700 ease-in-out" data-alt="A detailed, high-contrast digital map interface showing a topographic view of a city landscape with scattered vibrant amber and deep teal markers indicating ecological hotspots. The lighting is clean and bright, characteristic of a modern minimalist UI dashboard. The aesthetic emphasizes a clear, professional visual hierarchy with subtle shadows for depth." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDRuDx-LBRjnNfHITFBHhwbFMxHvGSV3q2ZAkTmhGcsZK4v3_QGdxw4N0G67-TrqDDHF7-r5ymhta9WgFWlUbpfIardf_EvCfURYa_d6esA5JJ7xlc6pXf7I_oLWqyUtwb7UxAEjfH1slHiVaJFsmcx9ao79AKvib8ypWwVrgyIAvEOCouT2QnKwTCvUUgEMuvuocAxMCyjDgaMIYdQAvzaK2XzxzCTktyFeym8nt7B-vWlCdG2JFJOPdjzDvuuVnSXqN2DpeodEK6q"/>
<!-- Map Markers -->
<div class="absolute top-1/4 left-1/3 flex flex-col items-center">
<div class="w-4 h-4 bg-error rounded-full animate-pulse shadow-[0_0_10px_rgba(186,26,26,0.8)] border-2 border-white"></div>
<span class="mt-1 bg-surface/90 backdrop-blur text-error font-label-md text-[10px] px-2 py-0.5 rounded shadow-sm">Свалка</span>
</div>
<div class="absolute top-1/2 right-1/4 flex flex-col items-center">
<div class="w-6 h-6 bg-secondary-container rounded-full flex items-center justify-center shadow-[0_0_15px_rgba(255,183,2,0.6)] border-2 border-white z-10">
<span class="material-symbols-outlined text-[14px] text-on-secondary-fixed">cleaning_services</span>
</div>
<span class="mt-1 bg-surface/90 backdrop-blur text-secondary font-label-md text-[10px] px-2 py-0.5 rounded shadow-sm">Сбор завтра</span>
</div>
</div>
<div class="p-4 bg-surface/80 flex justify-between items-center">
<button class="font-button text-button text-primary hover:text-primary-container transition-colors flex items-center gap-1">
                        Полная карта <span class="material-symbols-outlined text-sm">arrow_forward</span>
</button>
<button class="bg-error text-on-error font-button text-[14px] px-4 py-1.5 rounded-full hover:bg-on-error-container transition-colors shadow-sm">
                        Сообщить о мусоре
                    </button>
</div>
</section>
</div>
<!-- Right Column: Events List -->
<div class="lg:col-span-8 flex flex-col gap-6">
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
<h1 class="font-display-lg text-headline-lg text-primary">Активности</h1>
<!-- Filters -->
<div class="flex gap-2 overflow-x-auto pb-2 w-full sm:w-auto">
<button class="bg-primary-container text-on-primary-container font-label-md text-label-md px-4 py-2 rounded-full whitespace-nowrap">Все</button>
<button class="bg-surface-gray text-on-surface-variant font-label-md text-label-md px-4 py-2 rounded-full whitespace-nowrap hover:bg-surface-variant transition-colors border border-outline-variant">Эко-акции</button>
<button class="bg-surface-gray text-on-surface-variant font-label-md text-label-md px-4 py-2 rounded-full whitespace-nowrap hover:bg-surface-variant transition-colors border border-outline-variant">Волонтерство</button>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<Link
    v-for="event in props.events"
    :key="event.id"
    :href="route('volunteer.show', event.slug)"
    class="bg-surface rounded-xl shadow-[0px_4px_20px_rgba(0,0,0,0.05)] hover:shadow-[0px_8px_30px_rgba(0,0,0,0.08)] hover:-translate-y-1 transition-all duration-300 overflow-hidden border border-surface-variant flex flex-col group"
>
<div class="h-48 overflow-hidden relative">
<img v-if="event.image" :alt="event.title" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" :src="event.image" />
<div class="absolute top-3 left-3 bg-eco-leaf text-on-primary-fixed-variant font-label-md text-[12px] px-2 py-1 rounded-md shadow-sm uppercase font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">volunteer_activism</span> {{ event.direction }}
</div>
</div>
<div class="p-card-padding flex flex-col flex-grow">
<h2 class="font-headline-md text-headline-md text-on-surface mb-2 group-hover:text-primary transition-colors">{{ event.title }}</h2>
<p class="font-body-md text-body-md text-on-surface-variant mb-4 flex-grow line-clamp-3">{{ event.excerpt }}</p>
<div class="flex items-center justify-between text-label-md font-label-md text-outline">
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">schedule</span>{{ event.hours }} ч.</span>
<span>{{ event.registered_count }}/{{ event.capacity }}</span>
</div>
</div>
</Link>
<!-- Event Card 1 -->
<article class="bg-surface rounded-xl shadow-[0px_4px_20px_rgba(0,0,0,0.05)] hover:shadow-[0px_8px_30px_rgba(0,0,0,0.08)] hover:-translate-y-1 transition-all duration-300 overflow-hidden border border-surface-variant flex flex-col group">
<div class="h-48 overflow-hidden relative">
<img alt="Уборка берега реки" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="A group of volunteers cleaning up a scenic park area near a river on a bright sunny day. The image features lush green foliage and clear water, conveying a sense of environmental stewardship and community action. The aesthetic is bright, hopeful, and aligns with a modern clean UI style, utilizing subtle teal and natural green tones." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDbJ0Qg-wkz3X3lbnzSVbdxEufC6WxwKkyKtGaYx6DH4gptZZa0-0TxLWrD_7hsHAP8ExDvxEl9cO7B1Q4B1IRefIzUbCMT_ho9GMh1mXk_0hKwRTZaErLmoVpCrIj95EGVHWpGLhAuLw04cZuMf6lhmXBOtT9lAVhptl-pCT86bpJgCdEXwqwM6Tq73yZkc9lZdWTlfHiVMzXnPQkvSDQ2T3azqE1PG6kiCDS_fKSiSFsEW7f321WtNbOTlJfR4etMBOQwRzooK5LN"/>
<div class="absolute top-3 left-3 bg-eco-leaf text-on-primary-fixed-variant font-label-md text-[12px] px-2 py-1 rounded-md shadow-sm uppercase font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">eco</span> Эко-акция
                        </div>
</div>
<div class="p-card-padding flex-1 flex flex-col">
<h3 class="font-headline-md text-[20px] leading-tight text-text-main mb-2">Уборка берега реки Есиль</h3>
<div class="space-y-2 mb-4 mt-auto">
<div class="flex items-center gap-2 text-on-surface-variant font-body-md text-[14px]">
<span class="material-symbols-outlined text-[18px]">calendar_today</span>
                                15 Мая, 09:00 - 13:00
                            </div>
<div class="flex items-center gap-2 text-on-surface-variant font-body-md text-[14px]">
<span class="material-symbols-outlined text-[18px]">location_on</span>
                                Центральный парк
                            </div>
</div>
<button class="w-full bg-secondary-container text-on-secondary-fixed font-button text-button py-2.5 rounded-lg hover:bg-secondary-fixed-dim transition-colors shadow-sm hover:shadow-md flex justify-center items-center gap-2">
                            Присоединиться <span class="material-symbols-outlined text-[18px]">volunteer_activism</span>
</button>
</div>
</article>
<!-- Event Card 2 -->
<article class="bg-surface rounded-xl shadow-[0px_4px_20px_rgba(0,0,0,0.05)] hover:shadow-[0px_8px_30px_rgba(0,0,0,0.08)] hover:-translate-y-1 transition-all duration-300 overflow-hidden border border-surface-variant flex flex-col group">
<div class="h-48 overflow-hidden relative">
<img alt="Помощь центру" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="A warm, inviting scene of a community center where volunteers are organizing food and supplies. Soft natural light filters through large windows, highlighting individuals working together with smiles. The color palette emphasizes warm ambers and soft neutrals, reinforcing an atmosphere of empathy and support within a clean, modern spatial design." src="https://lh3.googleusercontent.com/aida-public/AB6AXuD8ZzF384qFM9e36ohTQXfXw39-b1FlIDQzrjwUO3F-vzovfAcucFHlkeFI4tUPx2gHvnskLkCJkeYyQs6enlRtXFzyxOWI29SsACp8OYK2jl_hOv1oGY7JPEoL1Ax9Ci_pu0SXcsyBSZ6V-FBysvLE8UGeEblo2RCr7AbYRt0KBGlA8kV4YHfuYv8aJ_-iPc4txANcXExueH6H_Kpz_HrKqznRWQz4L3tm0ug1Oys4Teq-RxpOqyUgjnY4-3h5Xhl5mx_oP3mQy9a-"/>
<div class="absolute top-3 left-3 bg-batyr-ana-rose text-on-primary text-[12px] px-2 py-1 rounded-md shadow-sm uppercase font-bold flex items-center gap-1 font-label-md">
<span class="material-symbols-outlined text-[14px]">groups</span> Социальная
                        </div>
</div>
<div class="p-card-padding flex-1 flex flex-col">
<h3 class="font-headline-md text-[20px] leading-tight text-text-main mb-2">Организация склада помощи</h3>
<div class="space-y-2 mb-4 mt-auto">
<div class="flex items-center gap-2 text-on-surface-variant font-body-md text-[14px]">
<span class="material-symbols-outlined text-[18px]">calendar_today</span>
                                18 Мая, 14:00 - 18:00
                            </div>
<div class="flex items-center gap-2 text-on-surface-variant font-body-md text-[14px]">
<span class="material-symbols-outlined text-[18px]">location_on</span>
                                ул. Мира 42, Склад №3
                            </div>
</div>
<button class="w-full bg-secondary-container text-on-secondary-fixed font-button text-button py-2.5 rounded-lg hover:bg-secondary-fixed-dim transition-colors shadow-sm hover:shadow-md flex justify-center items-center gap-2">
                            Присоединиться <span class="material-symbols-outlined text-[18px]">volunteer_activism</span>
</button>
</div>
</article>
</div>
<button class="mt-4 font-button text-button text-primary border border-outline-variant rounded-lg py-3 hover:bg-surface-variant transition-colors flex justify-center items-center gap-2 w-full md:w-auto self-center px-8">
                Загрузить еще <span class="material-symbols-outlined text-[18px]">refresh</span>
</button>
</div>
</main>
    </div>
</template>

<style>
body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; color: #191c1d; }
        .glass-card { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.3); }
</style>



