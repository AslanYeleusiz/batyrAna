<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/Public/AppLayout.vue';

defineOptions({ layout: AppLayout });
</script>

<template>
    <div class="bg-surface text-on-surface antialiased min-h-screen flex flex-col">
        <Head title="Батыр Ана - Каталог Специалистов" />
<!-- Main Content Canvas -->
<main class="flex-grow w-full max-w-7xl mx-auto px-container-margin py-section-gap pb-32 md:pb-section-gap">
<!-- Hero & Search Module -->
<section class="mb-section-gap text-center md:text-left flex flex-col md:flex-row items-center justify-between gap-8">
<div class="max-w-2xl">
<h1 class="text-display-lg font-display-lg text-primary mb-4">Найдите специалиста, которому можно доверять</h1>
<p class="text-body-lg font-body-lg text-on-surface-variant mb-8">
                    Проверенные психологи, педиатры и юристы, готовые оказать профессиональную помощь и поддержку матерям.
                </p>
<!-- Search Form -->
<div class="relative w-full max-w-lg mx-auto md:mx-0">
<span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline">search</span>
<input class="w-full bg-surface-gray border-2 border-transparent focus:border-primary text-body-md font-body-md text-text-main rounded-xl py-4 pl-12 pr-4 outline-none transition-colors" placeholder="Поиск по имени, специальности или проблеме..." type="text">
</div>
</div>
<!-- Decorative/Atmospheric Element (Optional visual balance) -->
<div class="hidden md:block w-64 h-64 bg-tertiary-fixed rounded-full blur-3xl opacity-50 relative -z-10 -ml-32"></div>
</section>
<!-- Filters Section -->
<section class="mb-8 flex flex-wrap gap-3 items-center">
<span class="text-label-md font-label-md text-on-surface-variant mr-2">Фильтры:</span>
<button class="px-4 py-2 rounded-full bg-batyr-ana-rose text-white text-label-md font-label-md hover:bg-opacity-90 transition-colors">Все специалисты</button>
<button class="px-4 py-2 rounded-full bg-surface-container-high text-on-surface-variant hover:bg-surface-variant text-label-md font-label-md transition-colors">Психологи</button>
<button class="px-4 py-2 rounded-full bg-surface-container-high text-on-surface-variant hover:bg-surface-variant text-label-md font-label-md transition-colors">Педиатры</button>
<button class="px-4 py-2 rounded-full bg-surface-container-high text-on-surface-variant hover:bg-surface-variant text-label-md font-label-md transition-colors">Юристы</button>
<button class="px-4 py-2 rounded-full border border-outline-variant text-on-surface-variant hover:bg-surface-variant text-label-md font-label-md transition-colors flex items-center gap-1">
<span class="material-symbols-outlined text-[18px]">tune</span> Больше фильтров
            </button>
</section>
<!-- Catalog Grid -->
<section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
<!-- Specialist Card 1 -->
<article class="bg-surface-container-lowest rounded-xl soft-shadow hover-lift overflow-hidden flex flex-col relative border-t-4 border-batyr-ana-rose">
<!-- Anonymous Protection Badge Context -->
<div class="absolute top-4 right-4 z-10 bg-surface-container-lowest/90 backdrop-blur-sm rounded-full px-3 py-1 flex items-center gap-1 soft-shadow">
<span class="material-symbols-outlined text-secondary-container text-[16px] icon-fill">verified</span>
<span class="text-label-md font-label-md text-primary">Проверен</span>
</div>
<div class="p-card-padding flex-grow flex flex-col items-center text-center">
<div class="w-24 h-24 rounded-full overflow-hidden mb-4 border-2 border-surface-container-high">
<img alt="Portrait of Dr. Anna Smirnova" class="w-full h-full object-cover" data-alt="A professional headshot of a middle-aged female therapist with a warm, empathetic smile. She is wearing a soft cream-colored blouse and sitting in a brightly lit, modern office with subtle green plants in the blurred background. The lighting is soft and diffused, aligning with a light-mode, high-trust visual aesthetic. The color palette emphasizes neutral tones and professional warmth." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCHc9Wry3ku3LoQL-T3i-F9zRPKmBxL_k9z0SJccG8kaeZyVuMhF6RoyQ0tlE4GQ-87Uza0ySnB_6qdNrbk69Y87afESQAD-DCWRZv7jNMFGUCtGnDNJNdjdQeOtG9ZFZ-c6PGmQPKAN3bk6mhFwBwk5F57rLRAyXiUnLxEnTS-zMn6J-clpEkimqP3hCDqCecG-U-s8bQHn4MnlKsF__FTq3fv7v7tx6rSrSm0ZJy7U6TSo2iYXwcfWrmhd6Y_83Unv_5qzlw6Oy_P">
</div>
<h3 class="text-headline-md font-headline-md text-primary mb-1">Др. Анна Смирнова</h3>
<p class="text-label-md font-label-md text-batyr-ana-rose mb-3">Семейный Психолог</p>
<div class="flex items-center gap-1 mb-4 text-secondary-container">
<span class="material-symbols-outlined icon-fill text-[20px]">star</span>
<span class="text-body-md font-body-md text-on-surface-variant font-medium">4.9 <span class="text-outline">(124 отзыва)</span></span>
</div>
<p class="text-body-md font-body-md text-on-surface-variant line-clamp-3 mb-6">
                        Помогаю справляться с послеродовой депрессией, выстраивать гармоничные отношения в семье и находить внутренний ресурс.
                    </p>
</div>
<div class="p-card-padding pt-0 mt-auto flex flex-col gap-2">
<button class="w-full bg-primary text-white text-button font-button py-3 rounded-full hover:bg-surface-tint transition-colors">Открыть чат</button>
<button class="w-full border border-primary text-primary text-button font-button py-3 rounded-full hover:bg-primary-container hover:text-on-primary-container transition-colors">Профиль</button>
</div>
</article>
<!-- Specialist Card 2 -->
<article class="bg-surface-container-lowest rounded-xl soft-shadow hover-lift overflow-hidden flex flex-col relative border-t-4 border-eco-leaf">
<div class="absolute top-4 right-4 z-10 bg-surface-container-lowest/90 backdrop-blur-sm rounded-full px-3 py-1 flex items-center gap-1 soft-shadow">
<span class="material-symbols-outlined text-secondary-container text-[16px] icon-fill">verified</span>
<span class="text-label-md font-label-md text-primary">Проверен</span>
</div>
<div class="p-card-padding flex-grow flex flex-col items-center text-center">
<div class="w-24 h-24 rounded-full overflow-hidden mb-4 border-2 border-surface-container-high">
<img alt="Portrait of Dr. Elena Ivanova" class="w-full h-full object-cover" data-alt="A portrait of a confident, compassionate young female pediatrician wearing a white lab coat over a light blue scrub top. She is looking directly at the camera with a reassuring smile. The background is a very light, clinical yet welcoming pediatric office setting with soft, ambient daylight. The aesthetic is clean, professional, and highly trustworthy, fitting a modern medical directory." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDnzqDIoEc50aZVP3rcMe5Mn20Am_HQnDOrdRJXS0te2PGIetC8WQISpfC1XEvE9XXSV8LlNPURiJ8XbpJS1CwzWRE53w2DhabHy4sh5TlegD9VHU2bjXxsU4tA-YL56zRN6wPK0Xy2V7-B8TOvxEssHxmIP8Zpzj5EEfVBu5wXBwLus2HVPtDhHB9UNNVGN2GatdH1M5D4GhCEfSgDI5jUyLKzbhGz-HRWd1FAPExhVZHxoUVf-W1aTb8DVDz8cNI82qi6soaihiLq">
</div>
<h3 class="text-headline-md font-headline-md text-primary mb-1">Др. Елена Иванова</h3>
<p class="text-label-md font-label-md text-eco-leaf mb-3">Врач-Педиатр</p>
<div class="flex items-center gap-1 mb-4 text-secondary-container">
<span class="material-symbols-outlined icon-fill text-[20px]">star</span>
<span class="text-body-md font-body-md text-on-surface-variant font-medium">5.0 <span class="text-outline">(89 отзывов)</span></span>
</div>
<p class="text-body-md font-body-md text-on-surface-variant line-clamp-3 mb-6">
                        Специалист по грудному вскармливанию и раннему развитию. Индивидуальный подход к каждому малышу и поддержка тревожных мам.
                    </p>
</div>
<div class="p-card-padding pt-0 mt-auto flex flex-col gap-2">
<button class="w-full bg-primary text-white text-button font-button py-3 rounded-full hover:bg-surface-tint transition-colors">Открыть чат</button>
<button class="w-full border border-primary text-primary text-button font-button py-3 rounded-full hover:bg-primary-container hover:text-on-primary-container transition-colors">Профиль</button>
</div>
</article>
<!-- Specialist Card 3 -->
<article class="bg-surface-container-lowest rounded-xl soft-shadow hover-lift overflow-hidden flex flex-col relative border-t-4 border-tourism-sky">
<div class="absolute top-4 right-4 z-10 bg-surface-container-lowest/90 backdrop-blur-sm rounded-full px-3 py-1 flex items-center gap-1 soft-shadow">
<span class="material-symbols-outlined text-secondary-container text-[16px] icon-fill">verified</span>
<span class="text-label-md font-label-md text-primary">Проверен</span>
</div>
<div class="p-card-padding flex-grow flex flex-col items-center text-center">
<div class="w-24 h-24 rounded-full overflow-hidden mb-4 border-2 border-surface-container-high">
<img alt="Portrait of Dr. Timur Kasymov" class="w-full h-full object-cover" data-alt="A professional portrait of a male legal consultant in his late 30s, dressed in a sharp navy blue suit and light gray tie. He has a calm, attentive expression. The setting is a bright, modern corporate office with glass partitions blurred softly in the background. The lighting is bright and even, conveying transparency, professionalism, and reliability in a light-mode interface." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAE0-m3i5bL0EBqr0Tqipzv5rM1WmZg3z8cznEHKRdA6HZnwT1BpBVqTmWG_YDSUefDWdE0dmm3lz7Ay3HXEcEveLHiIgt7_uAxysyDTLs7I5swREUvDiNzKV8HBAPQzX3faPfkIrOMSMHXiKhhfA1Jp258WUr5zHUqiQvUBL8Y7ULifQ9EPl02_Ivmc63-baO9SN6dqH2-U0RhImFmAas8B0urKPl8l-NCnPLT_tFENeaovikzALWhbVQlhUj6LNBOmlHwOrzDi84W">
</div>
<h3 class="text-headline-md font-headline-md text-primary mb-1">Тимур Касымов</h3>
<p class="text-label-md font-label-md text-tourism-sky mb-3">Юрист по семейному праву</p>
<div class="flex items-center gap-1 mb-4 text-secondary-container">
<span class="material-symbols-outlined icon-fill text-[20px]">star</span>
<span class="text-body-md font-body-md text-on-surface-variant font-medium">4.8 <span class="text-outline">(56 отзывов)</span></span>
</div>
<p class="text-body-md font-body-md text-on-surface-variant line-clamp-3 mb-6">
                        Защита прав матерей, консультации по алиментам и трудовым спорам. Конфиденциально и с полным погружением в вашу ситуацию.
                    </p>
</div>
<div class="p-card-padding pt-0 mt-auto flex flex-col gap-2">
<button class="w-full bg-primary text-white text-button font-button py-3 rounded-full hover:bg-surface-tint transition-colors">Открыть чат</button>
<button class="w-full border border-primary text-primary text-button font-button py-3 rounded-full hover:bg-primary-container hover:text-on-primary-container transition-colors">Профиль</button>
</div>
</article>
</section>
<!-- Pagination / Load More (Conceptual) -->
<div class="mt-12 flex justify-center">
<button class="border border-outline text-on-surface-variant px-6 py-2 rounded-full text-button font-button hover:bg-surface-container-high transition-colors">Загрузить еще</button>
</div>
</main>
    </div>
</template>

<style>
.material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .icon-fill { font-variation-settings: 'FILL' 1; }
        .glass-panel { background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.3); }
        .soft-shadow { box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.05); }
        .hover-lift { transition: transform 0.2s ease, box-shadow 0.2s ease; }
        .hover-lift:hover { transform: translateY(-2px); box-shadow: 0px 8px 24px rgba(0, 0, 0, 0.08); }
</style>



