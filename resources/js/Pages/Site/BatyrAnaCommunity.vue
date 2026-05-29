<script setup>
import { computed } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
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
    categories: {
        type: Array,
        default: () => [],
    },
    filters: {
        type: Object,
        default: () => ({
            category: null,
            search: null,
            sort: 'latest',
        }),
    },
    communityStats: {
        type: Object,
        default: () => ({
            posts: 0,
            comments: 0,
            thanks: 0,
        }),
    },
});

defineOptions({ layout: AppLayout });

const postForm = useForm({
    body: '',
});

const searchForm = useForm({
    search: props.filters.search || '',
});

const sortOptions = [
    { label: 'Новые', value: 'latest', icon: 'schedule' },
    { label: 'Популярные', value: 'popular', icon: 'favorite' },
    { label: 'Обсуждаемые', value: 'discussed', icon: 'forum' },
];

const categoryFilters = computed(() => [
    { label: 'Все записи', value: null, count: props.communityStats.posts },
    ...props.categories.map((category) => ({
        label: category.category,
        value: category.category,
        count: category.posts_count,
    })),
]);

const activeSort = computed(() => props.filters.sort || 'latest');

const feedRoute = (overrides = {}) => {
    const query = {
        category: props.filters.category,
        search: props.filters.search,
        sort: activeSort.value,
        ...overrides,
    };

    Object.keys(query).forEach((key) => {
        if (!query[key]) {
            delete query[key];
        }
    });

    return route('batyr-ana.community', query);
};

const submitPost = () => {
    postForm.post(route('batyr-ana.community.store'), {
        preserveScroll: true,
        onSuccess: () => postForm.reset('body'),
    });
};

const submitSearch = () => {
    router.get(
        route('batyr-ana.community'),
        {
            category: props.filters.category,
            search: searchForm.search || undefined,
            sort: activeSort.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};

const thankPost = (post) => {
    router.post(route('batyr-ana.community.thanks', post.slug), {}, {
        preserveScroll: true,
        only: ['posts', 'communityStats'],
    });
};

const sharePost = async (post) => {
    const url = route('batyr-ana.community.show', post.slug);

    if (navigator.share) {
        await navigator.share({
            title: postTitle(post),
            url,
        });

        return;
    }

    await navigator.clipboard?.writeText(url);
};

const authorName = (post) => {
    if (post.is_anonymous) {
        return 'Анонимная мама';
    }

    return post.user?.name || 'Batyr Ana';
};

const authorInitial = (post) => authorName(post).trim().charAt(0).toUpperCase();

const isParentQuestion = (post) => !post.title && !post.category && !post.excerpt && !post.image;

const postTitle = (post) => post.title || 'Вопрос от родителя';

const postPreview = (post) => post.excerpt || post.body;

const formatDate = (value) => {
    if (!value) {
        return 'сегодня';
    }

    return new Intl.DateTimeFormat('ru-RU', {
        day: 'numeric',
        month: 'short',
    }).format(new Date(value));
};
</script>

<template>
    <div class="bg-background text-on-background font-body-md text-body-md antialiased pb-24 md:pb-0">
        <Head title="Batyr Ana - Сообщество" />

        <main class="max-w-7xl mx-auto px-4 md:px-container-margin py-8 md:py-12 grid grid-cols-1 lg:grid-cols-12 gap-gutter">
            <div class="lg:col-span-8 flex flex-col gap-6">
                <div class="mb-2">
                    <h1 class="text-headline-lg-mobile font-headline-lg-mobile md:text-display-lg md:font-display-lg text-on-background mb-2">
                        Голоса Матерей
                    </h1>
                    <p class="text-body-lg font-body-lg text-on-surface-variant">
                        Безопасное пространство для обмена опытом, поддержки и взаимной заботы.
                    </p>
                </div>

                <div class="bg-surface-container-low border border-batyr-ana-rose/20 rounded-xl p-4 flex items-start gap-4">
                    <span class="material-symbols-outlined text-batyr-ana-rose mt-1" style="font-variation-settings: 'FILL' 1;">shield_person</span>
                    <div>
                        <h3 class="text-button font-button text-on-surface">Анонимный режим доступен</h3>
                        <p class="text-body-md font-body-md text-on-surface-variant mt-1">
                            Можно делиться опытом без имени. Публикации проходят мягкую модерацию сообщества.
                        </p>
                    </div>
                </div>

                <form class="bg-surface-container-lowest rounded-xl p-card-padding ambient-shadow mt-4" @submit.prevent="submitPost">
                    <div class="flex items-start gap-4 mb-4">
                        <div class="w-12 h-12 rounded-full bg-batyr-ana-rose/15 text-batyr-ana-rose flex-shrink-0 flex items-center justify-center">
                            <span class="material-symbols-outlined">incognito</span>
                        </div>

                        <div class="w-full space-y-2">
                            <textarea
                                v-model="postForm.body"
                                class="w-full bg-surface-gray rounded-xl p-4 min-h-[120px] border-none focus:ring-2 focus:ring-primary-container outline-none resize-none text-body-md font-body-md text-text-main placeholder-outline"
                                placeholder="Поделитесь своими мыслями, задайте вопрос или попросите совета..."
                            ></textarea>
                            <div v-if="postForm.hasErrors" class="grid gap-1 text-sm text-batyr-ana-rose">
                                <span v-for="(error, key) in postForm.errors" :key="key">{{ error }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-2 border-t border-surface-container-low">
                        <div class="flex-1"></div>
                        <div class="flex gap-3">
                            <button
                                type="button"
                                class="px-6 py-2 rounded-full border border-outline-variant text-on-surface hover:bg-surface-container-low transition-colors font-button text-button"
                                @click="postForm.reset('body')"
                            >
                                Очистить
                            </button>
                            <button
                                type="submit"
                                :disabled="postForm.processing"
                                class="px-6 py-2 rounded-full bg-primary-container text-on-primary-container hover:brightness-110 disabled:opacity-60 transition-all font-button text-button shadow-sm"
                            >
                                {{ postForm.processing ? 'Публикуем...' : 'Опубликовать' }}
                            </button>
                        </div>
                    </div>
                </form>

                <div class="bg-surface-container-lowest rounded-xl p-3 ambient-shadow flex flex-col gap-3">
                    <form class="flex gap-2" @submit.prevent="submitSearch">
                        <div class="relative flex-1">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span>
                            <input
                                v-model="searchForm.search"
                                class="w-full bg-surface-gray rounded-full pl-10 pr-4 py-2 border-none focus:ring-2 focus:ring-primary-container outline-none text-body-md font-body-md"
                                placeholder="Поиск по историям"
                                type="search"
                            />
                        </div>
                        <button class="px-5 py-2 rounded-full bg-primary text-on-primary font-button text-button" type="submit">
                            Найти
                        </button>
                    </form>

                    <div class="flex gap-3 overflow-x-auto pb-1 scrollbar-hide">
                        <Link
                            v-for="category in categoryFilters"
                            :key="category.label"
                            :href="feedRoute({ category: category.value })"
                            class="px-5 py-2 rounded-full font-label-md text-label-md whitespace-nowrap transition-colors"
                            :class="props.filters.category === category.value || (!props.filters.category && category.value === null)
                                ? 'bg-primary-container text-on-primary-container shadow-sm'
                                : 'bg-surface-gray text-on-surface-variant hover:bg-surface-variant'"
                        >
                            {{ category.label }}
                            <span class="ml-1 text-xs opacity-70">{{ category.count }}</span>
                        </Link>
                    </div>

                    <div class="flex gap-2 overflow-x-auto scrollbar-hide">
                        <Link
                            v-for="sort in sortOptions"
                            :key="sort.value"
                            :href="feedRoute({ sort: sort.value })"
                            class="px-4 py-2 rounded-full font-label-md text-label-md whitespace-nowrap transition-colors flex items-center gap-2"
                            :class="activeSort === sort.value
                                ? 'bg-batyr-ana-rose/10 text-batyr-ana-rose'
                                : 'text-outline hover:bg-surface-container'"
                        >
                            <span class="material-symbols-outlined text-[18px]">{{ sort.icon }}</span>
                            {{ sort.label }}
                        </Link>
                    </div>
                </div>

                <div v-if="!props.posts.length" class="bg-surface-container-lowest rounded-xl p-card-padding ambient-shadow text-on-surface-variant">
                    По этим параметрам пока нет публикаций. Можно изменить фильтр или добавить новую историю.
                </div>

                <article
                    v-for="post in props.posts"
                    :key="post.id"
                    class="bg-surface-container-lowest rounded-xl ambient-shadow hover:shadow-lg hover:-translate-y-[2px] transition-all duration-300 overflow-hidden group border-t-4 border-batyr-ana-rose"
                >
                    <div class="p-card-padding pb-0">
                        <div class="flex justify-between items-start gap-4 mb-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-error-container text-on-error-container flex items-center justify-center font-bold font-button text-button">
                                    {{ post.is_anonymous ? 'А' : authorInitial(post) }}
                                </div>
                                <div>
                                    <h4 class="font-button text-button text-on-surface">{{ authorName(post) }}</h4>
                                    <span class="text-label-md font-label-md text-outline">
                                        {{ formatDate(post.created_at) }}
                                        <span v-if="post.category">в категории</span>
                                        <Link v-if="post.category" class="text-batyr-ana-rose hover:underline" :href="feedRoute({ category: post.category })">
                                            {{ post.category }}
                                        </Link>
                                        <span v-else class="text-batyr-ana-rose">вопрос родителя</span>
                                    </span>
                                </div>
                            </div>
                            <Link :href="route('batyr-ana.community.show', post.slug)" class="text-outline hover:text-on-surface transition-colors">
                                <span class="material-symbols-outlined">open_in_new</span>
                            </Link>
                        </div>

                        <Link :href="route('batyr-ana.community.show', post.slug)">
                            <h2 class="text-headline-md font-headline-md text-on-surface mb-2 group-hover:text-primary transition-colors">
                                {{ postTitle(post) }}
                            </h2>
                        </Link>
                        <p
                            class="text-body-md font-body-md text-text-main mb-4"
                            :class="{ 'text-lg leading-8': isParentQuestion(post) }"
                        >
                            {{ postPreview(post) }}
                        </p>
                    </div>

                    <Link v-if="post.image" :href="route('batyr-ana.community.show', post.slug)" class="block w-full h-64 mt-2">
                        <img :alt="postTitle(post)" class="w-full h-full object-cover" :src="post.image" />
                    </Link>

                    <div class="p-card-padding pt-4">
                        <div class="flex items-center gap-6 text-outline">
                            <button
                                type="button"
                                class="flex items-center gap-2 hover:text-batyr-ana-rose transition-colors group/btn"
                                @click="thankPost(post)"
                            >
                                <span class="material-symbols-outlined group-hover/btn:scale-110 transition-transform">favorite</span>
                                <span class="font-label-md text-label-md">{{ post.thanks_count || 0 }}</span>
                            </button>
                            <Link
                                :href="route('batyr-ana.community.show', post.slug)"
                                class="flex items-center gap-2 hover:text-primary transition-colors group/btn"
                            >
                                <span class="material-symbols-outlined group-hover/btn:scale-110 transition-transform">comment</span>
                                <span class="font-label-md text-label-md">{{ post.comments_count || 0 }} комментариев</span>
                            </Link>
                            <span class="hidden sm:flex items-center gap-2">
                                <span class="material-symbols-outlined text-[20px]">visibility</span>
                                <span class="font-label-md text-label-md">{{ post.views_count || 0 }}</span>
                            </span>
                            <button
                                type="button"
                                class="flex items-center gap-2 hover:text-primary transition-colors ml-auto group/btn"
                                @click="sharePost(post)"
                            >
                                <span class="material-symbols-outlined group-hover/btn:scale-110 transition-transform">share</span>
                            </button>
                        </div>
                    </div>
                </article>
            </div>

            <aside class="hidden lg:flex lg:col-span-4 flex-col gap-6">
                <div class="bg-surface-container-lowest rounded-xl p-card-padding ambient-shadow">
                    <div class="flex items-center gap-2 mb-6">
                        <span class="material-symbols-outlined text-secondary-container" style="font-variation-settings: 'FILL' 1;">trending_up</span>
                        <h3 class="text-headline-md font-headline-md text-on-surface">Популярные темы</h3>
                    </div>
                    <ul class="flex flex-col gap-4">
                        <li v-for="category in props.categories.slice(0, 4)" :key="category.category" class="group cursor-pointer">
                            <Link class="block" :href="feedRoute({ category: category.category })">
                                <div class="text-label-md font-label-md text-outline mb-1">
                                    #{{ category.category.replaceAll(' ', '') }} • {{ category.posts_count }} записей
                                </div>
                                <h4 class="text-button font-button text-on-surface group-hover:text-primary transition-colors">
                                    Смотреть публикации по теме
                                </h4>
                            </Link>
                        </li>
                    </ul>
                    <Link
                        :href="feedRoute({ category: null })"
                        class="w-full mt-6 py-2 rounded-full border border-outline-variant text-on-surface hover:bg-surface-container-low transition-colors font-button text-button flex items-center justify-center"
                    >
                        Показать все
                    </Link>
                </div>

                <div class="bg-[#FDF6F5] dark:bg-tertiary-fixed/10 rounded-xl p-card-padding border border-batyr-ana-rose/20 relative overflow-hidden">
                    <h3 class="text-headline-md font-headline-md text-on-surface mb-3 relative z-10">Наш манифест</h3>
                    <p class="text-body-md font-body-md text-on-surface-variant mb-6 relative z-10">
                        Batyr Ana - это пространство эмпатии. Мы не судим, мы поддерживаем. Пожалуйста, будьте вежливы и уважайте чужой опыт.
                    </p>
                    <div class="grid grid-cols-3 gap-2 mb-6 relative z-10">
                        <div class="rounded-lg bg-white/70 p-2 text-center">
                            <div class="font-bold text-on-surface">{{ props.communityStats.posts }}</div>
                            <div class="text-xs text-outline">записей</div>
                        </div>
                        <div class="rounded-lg bg-white/70 p-2 text-center">
                            <div class="font-bold text-on-surface">{{ props.communityStats.comments }}</div>
                            <div class="text-xs text-outline">ответов</div>
                        </div>
                        <div class="rounded-lg bg-white/70 p-2 text-center">
                            <div class="font-bold text-on-surface">{{ props.communityStats.thanks }}</div>
                            <div class="text-xs text-outline">спасибо</div>
                        </div>
                    </div>
                    <div class="flex flex-col gap-3 relative z-10">
                        <Link class="flex items-center gap-3 text-primary hover:text-batyr-ana-rose transition-colors" :href="route('batyr-ana.specialists.chat')">
                            <span class="material-symbols-outlined">support_agent</span>
                            <span class="font-button text-button">Связаться с модератором</span>
                        </Link>
                        <Link class="flex items-center gap-3 text-primary hover:text-batyr-ana-rose transition-colors" :href="route('batyr-ana.specialists')">
                            <span class="material-symbols-outlined">psychology</span>
                            <span class="font-button text-button">Каталог специалистов</span>
                        </Link>
                    </div>
                </div>

                <div class="bg-surface-container-lowest rounded-xl p-card-padding ambient-shadow">
                    <h3 class="text-headline-md font-headline-md text-on-surface mb-4">Ответы специалистов</h3>
                    <div v-if="props.questions.length" class="space-y-4">
                        <div v-for="question in props.questions" :key="question.id" class="pt-4 first:pt-0 first:border-t-0 border-t border-surface-container-low">
                            <div class="text-label-md font-label-md text-batyr-ana-rose mb-1">{{ question.category }}</div>
                            <p class="text-button font-button text-on-surface">{{ question.question }}</p>
                            <p v-if="question.answer" class="text-body-md font-body-md text-on-surface-variant mt-2 line-clamp-3">
                                {{ question.answer }}
                            </p>
                        </div>
                    </div>
                    <p v-else class="text-body-md font-body-md text-on-surface-variant">
                        Ответы появятся после публикации вопросов.
                    </p>
                    <Link
                        :href="route('batyr-ana.specialists.chat')"
                        class="mt-5 w-full bg-surface-container hover:bg-surface-container-high text-on-surface font-button text-button py-3 rounded-lg flex items-center justify-center gap-2 transition-all"
                    >
                        <span class="material-symbols-outlined">chat_bubble</span>
                        Задать вопрос
                    </Link>
                </div>
            </aside>
        </main>
    </div>
</template>

<style>
.material-symbols-outlined {
    font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
}

.scrollbar-hide::-webkit-scrollbar {
    display: none;
}

.scrollbar-hide {
    -ms-overflow-style: none;
    scrollbar-width: none;
}

.ambient-shadow {
    box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.05);
}
</style>
