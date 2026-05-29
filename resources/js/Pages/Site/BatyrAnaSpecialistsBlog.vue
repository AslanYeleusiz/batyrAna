<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/Public/AppLayout.vue';

const props = defineProps({
    posts: {
        type: Array,
        default: () => [],
    },
});

defineOptions({ layout: AppLayout });
</script>

<template>
    <div class="bg-background text-on-background font-body-md min-h-screen flex flex-col pt-[72px]">
        <Head title="Статьи психологов - Batyr Ana" />
<main class="flex-grow">
<!-- Hero & Search Section -->
<section class="relative bg-surface-container-low py-section-gap px-container-margin">
<div class="max-w-7xl mx-auto flex flex-col items-center text-center">
<h1 class="font-display-lg text-display-lg text-primary mb-6 max-w-3xl">Поддержка и знания для каждой мамы</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant mb-10 max-w-2xl">Статьи, советы и практики от профессиональных психологов для сохранения вашего ресурса и гармонии в семье.</p>
<div class="w-full max-w-2xl relative">
<input class="w-full bg-surface-container-lowest border-2 border-transparent focus:border-primary rounded-full py-4 pl-14 pr-6 text-body-md font-body-md shadow-sm outline-none transition-all placeholder:text-outline" placeholder="Поиск статей по темам, авторам или ключевым словам..." type="text"/>
<span class="material-symbols-outlined absolute left-5 top-1/2 -translate-y-1/2 text-outline">search</span>
</div>
</div>
</section>
<!-- Filters -->
<section class="py-8 px-container-margin border-b border-surface-container-high">
<div class="max-w-7xl mx-auto overflow-x-auto pb-2 scrollbar-hide">
<div class="flex gap-4 min-w-max">
<button class="bg-primary text-on-primary font-label-md text-label-md px-6 py-2 rounded-full shadow-sm">Все статьи</button>
<button class="bg-surface-container-highest text-on-surface-variant hover:bg-surface-container-high font-label-md text-label-md px-6 py-2 rounded-full transition-colors">Послеродовая депрессия</button>
<button class="bg-surface-container-highest text-on-surface-variant hover:bg-surface-container-high font-label-md text-label-md px-6 py-2 rounded-full transition-colors">Развитие ребенка</button>
<button class="bg-surface-container-highest text-on-surface-variant hover:bg-surface-container-high font-label-md text-label-md px-6 py-2 rounded-full transition-colors">Забота о себе</button>
<button class="bg-surface-container-highest text-on-surface-variant hover:bg-surface-container-high font-label-md text-label-md px-6 py-2 rounded-full transition-colors">Отношения в семье</button>
<button class="bg-surface-container-highest text-on-surface-variant hover:bg-surface-container-high font-label-md text-label-md px-6 py-2 rounded-full transition-colors">Кризисы</button>
</div>
</div>
</section>
<div class="max-w-7xl mx-auto px-container-margin py-section-gap">
<!-- Featured Article (Bento Style) -->
<div class="mb-16">
<h2 class="font-headline-md text-headline-md text-on-surface mb-8">Рекомендовано для вас</h2>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
<Link :href="props.posts[0] ? route('batyr-ana.community.show', props.posts[0].slug) : route('batyr-ana.community')" class="md:col-span-2 relative rounded-xl overflow-hidden min-h-[400px] flex items-end p-8 group">
    <img v-if="props.posts[0]?.image" :src="props.posts[0].image" :alt="props.posts[0].title" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />
    <div class="absolute inset-0 bg-gradient-to-t from-on-surface/80 via-on-surface/30 to-transparent"></div>
    <div class="relative z-10 w-full max-w-xl">
        <span class="inline-block bg-batyr-ana-rose text-white font-label-md text-label-md px-3 py-1 rounded-full mb-4">{{ props.posts[0]?.category || 'Забота о себе' }}</span>
        <h3 class="font-headline-lg text-headline-lg text-white mb-3">{{ props.posts[0]?.title || 'Как найти время на себя, когда кажется, что его нет' }}</h3>
        <p class="font-body-md text-body-md text-surface-container-low mb-6 line-clamp-2">{{ props.posts[0]?.excerpt || 'Практическое руководство для молодых мам по восстановлению внутренних ресурсов через микро-практики в течение дня.' }}</p>
        <span class="font-label-md text-label-md flex items-center gap-1 text-surface-container-highest"><span class="material-symbols-outlined text-[16px]">schedule</span> 8 мин чтение</span>
    </div>
</Link>
<div class="bg-surface-container-lowest rounded-xl p-card-padding soft-shadow flex flex-col justify-between border-t-4 border-batyr-ana-rose">
<div>
<span class="inline-flex items-center gap-1 text-batyr-ana-rose font-label-md text-label-md mb-4 bg-error-container px-2 py-1 rounded-full"><span class="material-symbols-outlined text-[14px]">local_fire_department</span> Горячая тема</span>
<h3 class="font-headline-md text-headline-md text-on-surface mb-3 line-clamp-3">Справляемся с детскими истериками: метод контейнирования эмоций</h3>
<p class="font-body-md text-body-md text-on-surface-variant mb-4 line-clamp-4">Контейнирование — это способность родителя выдерживать сильные эмоции ребенка, не разрушаясь самому и помогая малышу прожить их безопасно.</p>
</div>
<div class="flex items-center justify-between mt-4 pt-4 border-t border-surface-container-high">
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-full bg-gray-300 overflow-hidden">
<img alt="" class="w-full h-full object-cover" data-alt="A professional headshot of a male child psychologist with a friendly, reassuring expression. The lighting is bright and soft, fitting a modern light-mode design system. The background is clean and uncluttered. The image is framed as a circular avatar." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCBm7NlE0RLXb1SemIPu9tk4GG2M3Yh46S23Lk4FTwIob99J-uvQWjr9dlozc6tyV1zvyBwrWuYjOlgHW3kfRRtYYZ2MvIGhPy_tFFcbQfUyhRiswpO6s289WW_sZjx1BqazzXMmgEbMAJf4O56xK7bugpjXiespEjM_UnUnoFY0d2aisofkrsYEOaTOvYXWTTvcIxWPU4f7hO9eFKdWtxadbHZGFBafxCTrqK65Zlvs8uIqd7l8Mqh0VfcVn4ZFfJfPq-qGF-4BAgZ"/>
</div>
<span class="font-label-md text-label-md text-on-surface-variant">Игорь В.</span>
</div>
<span class="font-label-md text-label-md text-outline">5 мин</span>
</div>
</div>
</div>
</div>
<!-- Main Grid -->
<h2 class="font-headline-md text-headline-md text-on-surface mb-8">Свежие материалы</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
<Link
    v-for="post in props.posts.slice(1)"
    :key="post.id"
    :href="route('batyr-ana.community.show', post.slug)"
    class="bg-surface-container-lowest rounded-xl overflow-hidden soft-shadow hover-lift flex flex-col"
>
<div class="h-48 bg-gray-200 relative">
<img v-if="post.image" alt="" class="w-full h-full object-cover" :src="post.image"/>
<div class="absolute top-4 left-4 bg-surface/90 backdrop-blur-sm px-3 py-1 rounded-full">
<span class="font-label-md text-label-md text-primary">{{ post.category }}</span>
</div>
</div>
<div class="p-card-padding flex flex-col flex-grow">
<h3 class="font-headline-md text-[20px] leading-tight text-on-surface mb-2 line-clamp-2">{{ post.title }}</h3>
<p class="font-body-md text-body-md text-on-surface-variant mb-6 line-clamp-3">{{ post.excerpt }}</p>
<div class="mt-auto flex items-center justify-between pt-4 border-t border-surface-container-high">
<span class="font-label-md text-label-md text-on-surface-variant">Batyr Ana</span>
<span class="font-label-md text-label-md text-outline flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">schedule</span> 8 мин</span>
</div>
</div>
</Link>
</div>
<div class="mt-12 text-center">
<button class="font-button text-button text-primary border border-primary hover:bg-surface-container-low px-6 py-3 rounded-full transition-colors inline-flex items-center gap-2">
                    Показать больше статей
                    <span class="material-symbols-outlined">expand_more</span>
</button>
</div>
</div>
</main>
    </div>
</template>

<style>
.glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }
        .soft-shadow {
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.05);
        }
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .hover-lift:hover {
            transform: translateY(-2px);
            box-shadow: 0px 8px 30px rgba(0, 0, 0, 0.08);
        }
</style>



