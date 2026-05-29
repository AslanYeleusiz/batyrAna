<script setup>
import { computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/Public/AppLayout.vue';

const props = defineProps({
    post: {
        type: Object,
        required: true,
    },
    comments: {
        type: Array,
        default: () => [],
    },
    relatedPosts: {
        type: Array,
        default: () => [],
    },
    supportStats: {
        type: Object,
        default: () => ({
            comments: 0,
            posts: 0,
            questions: 0,
        }),
    },
});

defineOptions({ layout: AppLayout });

const commentForm = useForm({
    body: '',
    display_name: '',
    is_anonymous: true,
});

const thanksForm = useForm({});

const visibleComments = computed(() => props.comments ?? props.post.approved_comments ?? []);
const commentsCount = computed(() => props.post.comments_count ?? visibleComments.value.length);
const readingTime = computed(() => props.post.reading_time_minutes || 5);
const thanksCount = computed(() => props.post.thanks_count || 0);
const viewsCount = computed(() => props.post.views_count || 0);
const isParentQuestion = computed(() => !props.post.title && !props.post.category && !props.post.excerpt && !props.post.image);
const pageTitle = computed(() => props.post.title || 'Вопрос от родителя');
const postKind = computed(() => (isParentQuestion.value ? 'Вопрос родителя' : props.post.category));
const commentsTitle = computed(() => (isParentQuestion.value ? 'Ответы сообщества' : 'Поддержка сообщества'));

const postAuthor = computed(() => {
    if (props.post.is_anonymous) {
        return 'Анонимная мама';
    }

    return props.post.user?.name || 'Сообщество Batyr Ana';
});

const supportGuides = computed(() => [
    {
        title: '1. Сначала маленький шаг',
        body: 'Выберите одно действие на сегодня: записать вопрос, попросить о помощи или сделать короткую паузу. Небольшой шаг снижает тревогу и возвращает чувство контроля.',
    },
    {
        title: '2. Фиксируйте наблюдения',
        body: 'Запишите, что сработало, что было тяжело и какие реакции вы заметили у ребенка. Такие заметки помогают специалистам быстрее увидеть картину.',
    },
    {
        title: '3. Оставайтесь в контакте',
        body: 'Если тема откликается, напишите комментарий или перейдите в анонимный чат. В Batyr Ana можно говорить о сложном спокойно и без осуждения.',
    },
]);

const formatDate = (value) => {
    if (!value) {
        return 'только что';
    }

    const date = new Date(value);

    if (Number.isNaN(date.getTime())) {
        return 'только что';
    }

    const diffMinutes = Math.floor((Date.now() - date.getTime()) / 60000);

    if (diffMinutes < 1) {
        return 'только что';
    }

    if (diffMinutes < 60) {
        return `${diffMinutes} мин назад`;
    }

    const diffHours = Math.floor(diffMinutes / 60);

    if (diffHours < 24) {
        return `${diffHours} ч назад`;
    }

    return new Intl.DateTimeFormat('ru-RU', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    }).format(date);
};

const commentAuthor = (comment) => {
    if (comment.is_anonymous) {
        return 'Анонимная мама';
    }

    return comment.display_name || comment.user?.name || 'Участница сообщества';
};

const commentInitial = (comment) => commentAuthor(comment).trim().charAt(0).toUpperCase();

const submitComment = () => {
    commentForm.post(route('batyr-ana.community.comments.store', props.post.slug), {
        preserveScroll: true,
        onSuccess: () => commentForm.reset('body'),
    });
};

const sendThanks = () => {
    thanksForm.post(route('batyr-ana.community.thanks', props.post.slug), {
        preserveScroll: true,
    });
};
</script>

<template>
    <div class="bg-surface text-on-surface flex flex-col min-h-screen">
        <Head :title="`${pageTitle} - Batyr Ana`" />

        <main class="flex-grow w-full max-w-7xl mx-auto px-gutter md:px-container-margin py-8 md:py-12 grid grid-cols-1 lg:grid-cols-12 gap-8">
            <article class="lg:col-span-8 space-y-8">
                <header class="space-y-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="bg-batyr-ana-rose/10 text-batyr-ana-rose font-label-md text-label-md px-3 py-1 rounded-full">
                            {{ postKind }}
                        </span>
                        <span class="text-outline text-label-md font-label-md flex items-center gap-1">
                            <span class="material-symbols-outlined text-[16px]">schedule</span>
                        {{ readingTime }} мин чтения
                        </span>
                        <span class="text-outline text-label-md font-label-md flex items-center gap-1">
                            <span class="material-symbols-outlined text-[16px]">visibility</span>
                            {{ viewsCount }}
                        </span>
                    </div>

                    <h1 class="font-headline-lg-mobile md:font-headline-lg text-headline-lg-mobile md:text-headline-lg text-on-surface">
                        {{ pageTitle }}
                    </h1>

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-y border-surface-variant py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-full bg-batyr-ana-rose/15 text-batyr-ana-rose flex items-center justify-center overflow-hidden">
                                <span class="material-symbols-outlined" :class="{ 'text-[28px]': props.post.is_anonymous }">
                                    {{ props.post.is_anonymous ? 'incognito' : 'volunteer_activism' }}
                                </span>
                            </div>
                            <div>
                                <p class="font-label-md text-label-md text-on-surface">{{ postAuthor }}</p>
                                <p class="font-body-md text-body-md text-outline text-sm">
                                    {{ isParentQuestion ? 'Вопрос родителя' : (props.post.is_anonymous ? 'Анонимная публикация' : 'Материал сообщества') }}
                                </p>
                            </div>
                        </div>

                        <button
                            type="button"
                            :disabled="thanksForm.processing"
                            class="flex items-center justify-center gap-2 bg-surface-container hover:bg-surface-container-high disabled:opacity-60 transition-colors px-4 py-2 rounded-full text-on-surface-variant font-button text-button group"
                            @click="sendThanks"
                        >
                            <span class="material-symbols-outlined group-hover:text-batyr-ana-rose transition-colors">favorite</span>
                            <span>Поблагодарить</span>
                            <span class="text-outline">{{ thanksCount }}</span>
                        </button>
                    </div>
                </header>

                <div class="prose max-w-none font-body-lg text-body-lg text-on-surface-variant space-y-6">
                    <p v-if="props.post.excerpt" class="font-body-lg text-body-lg text-on-surface">{{ props.post.excerpt }}</p>

                    <div class="bg-surface-container-low p-6 rounded-xl border-l-4 border-batyr-ana-rose soft-shadow">
                        <p
                            class="font-body-md text-body-md text-on-surface m-0 whitespace-pre-line"
                            :class="{ 'text-lg leading-8': isParentQuestion }"
                        >
                            {{ props.post.body }}
                        </p>
                    </div>

                    <template v-if="!isParentQuestion" v-for="guide in supportGuides" :key="guide.title">
                        <h3 class="font-headline-md text-headline-md text-on-surface mt-8 mb-4">{{ guide.title }}</h3>
                        <p>{{ guide.body }}</p>
                    </template>

                    <div v-if="!isParentQuestion" class="my-8 rounded-xl overflow-hidden aspect-video relative">
                        <img
                            :alt="pageTitle"
                            class="w-full h-full object-cover"
                            :src="props.post.image || 'https://images.unsplash.com/photo-1517486808906-6ca8b3f04846?auto=format&fit=crop&w=1200&q=80'"
                        />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 not-prose">
                        <div class="bg-surface-container-lowest rounded-xl p-4 soft-shadow">
                            <div class="text-2xl font-bold text-on-surface">{{ commentsCount }}</div>
                            <div class="text-sm text-outline">комментариев</div>
                        </div>
                        <div class="bg-surface-container-lowest rounded-xl p-4 soft-shadow">
                            <div class="text-2xl font-bold text-on-surface">{{ thanksCount }}</div>
                            <div class="text-sm text-outline">спасибо</div>
                        </div>
                        <div class="bg-surface-container-lowest rounded-xl p-4 soft-shadow">
                            <div class="text-2xl font-bold text-on-surface">{{ viewsCount }}</div>
                            <div class="text-sm text-outline">просмотров</div>
                        </div>
                    </div>
                </div>

                <section class="mt-12 pt-8 border-t border-surface-variant">
                    <h3 class="font-headline-md text-headline-md text-on-surface mb-6 flex items-center gap-2">
                        <span class="material-symbols-outlined text-outline">forum</span>
                        {{ commentsTitle }} ({{ commentsCount }})
                    </h3>

                    <div v-if="visibleComments.length" class="space-y-6">
                        <div
                            v-for="comment in visibleComments"
                            :key="comment.id"
                            class="bg-surface-container-lowest p-card-padding rounded-xl soft-shadow"
                            :class="{ 'border border-batyr-ana-rose/20': comment.display_name === 'Сообщество Batyr Ana' || comment.display_name === 'Модератор Batyr Ana' }"
                        >
                            <div class="flex items-start justify-between gap-3 mb-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-batyr-ana-rose/15 text-batyr-ana-rose flex items-center justify-center font-bold">
                                        {{ commentInitial(comment) }}
                                    </div>
                                    <span class="font-label-md text-label-md text-on-surface font-semibold">
                                        {{ commentAuthor(comment) }}
                                    </span>
                                </div>
                                <span class="text-sm text-outline whitespace-nowrap">{{ formatDate(comment.published_at || comment.created_at) }}</span>
                            </div>
                            <p class="font-body-md text-body-md text-on-surface-variant">{{ comment.body }}</p>
                            <div v-if="comment.helpful_count" class="mt-3 flex items-center gap-1 text-xs text-outline">
                                <span class="material-symbols-outlined text-[16px]">favorite</span>
                                {{ comment.helpful_count }} поддержали
                            </div>
                        </div>
                    </div>

                    <div v-else class="bg-surface-container-lowest p-card-padding rounded-xl soft-shadow text-on-surface-variant">
                        Здесь пока нет комментариев. Можно стать первой, кто оставит слова поддержки.
                    </div>

                    <form class="mt-8 bg-surface-container-low p-card-padding rounded-xl" @submit.prevent="submitComment">
                        <textarea
                            v-model="commentForm.body"
                            class="w-full bg-surface-lowest border-0 rounded-lg p-3 text-body-md font-body-md focus:ring-2 focus:ring-primary focus:outline-none resize-none"
                            :placeholder="isParentQuestion ? 'Ответить комментарием...' : 'Написать слова поддержки...'"
                            rows="4"
                        ></textarea>
                        <p v-if="commentForm.errors.body" class="mt-2 text-sm text-batyr-ana-rose">{{ commentForm.errors.body }}</p>

                        <div class="mt-3 grid grid-cols-1 sm:grid-cols-[1fr_auto] gap-3 sm:items-center">
                            <div class="space-y-3">
                                <label class="flex items-center gap-2 text-sm text-outline cursor-pointer">
                                    <input
                                        v-model="commentForm.is_anonymous"
                                        class="rounded text-primary focus:ring-primary border-outline-variant"
                                        type="checkbox"
                                    />
                                    Отправить анонимно
                                </label>
                                <input
                                    v-if="!commentForm.is_anonymous"
                                    v-model="commentForm.display_name"
                                    class="w-full sm:max-w-xs bg-surface-lowest border-0 rounded-lg px-3 py-2 text-body-md font-body-md focus:ring-2 focus:ring-primary focus:outline-none"
                                    placeholder="Ваше имя"
                                    type="text"
                                />
                            </div>

                            <button
                                type="submit"
                                :disabled="commentForm.processing"
                                class="bg-primary text-on-primary font-button text-button px-6 py-2 rounded-full hover:bg-on-primary-fixed-variant disabled:opacity-60 transition-colors"
                            >
                                {{ commentForm.processing ? 'Отправляем...' : 'Отправить' }}
                            </button>
                        </div>
                    </form>
                </section>
            </article>

            <aside class="lg:col-span-4 space-y-6">
                <div class="bg-surface-container-lowest rounded-xl soft-shadow overflow-hidden border border-batyr-ana-rose/30 hover-lift relative">
                    <div class="absolute top-0 left-0 w-full h-1 bg-batyr-ana-rose"></div>
                    <div class="p-card-padding">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-full bg-batyr-ana-rose/20 flex items-center justify-center text-batyr-ana-rose">
                                <span class="material-symbols-outlined">healing</span>
                            </div>
                            <h3 class="font-headline-md text-headline-md text-on-surface text-lg">Нужна помощь прямо сейчас?</h3>
                        </div>
                        <p class="font-body-md text-body-md text-on-surface-variant mb-6 text-sm">
                            Мы понимаем, как бывает тяжело. Специалисты и модераторы готовы выслушать вас анонимно и бесплатно.
                        </p>
                        <div class="grid grid-cols-3 gap-2 mb-6 text-center">
                            <div class="rounded-lg bg-surface-container p-2">
                                <div class="font-bold text-on-surface">{{ props.supportStats.posts }}</div>
                                <div class="text-xs text-outline">записей</div>
                            </div>
                            <div class="rounded-lg bg-surface-container p-2">
                                <div class="font-bold text-on-surface">{{ props.supportStats.comments }}</div>
                                <div class="text-xs text-outline">ответов</div>
                            </div>
                            <div class="rounded-lg bg-surface-container p-2">
                                <div class="font-bold text-on-surface">{{ props.supportStats.questions }}</div>
                                <div class="text-xs text-outline">вопросов</div>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <Link
                                :href="route('batyr-ana.specialists.chat')"
                                class="w-full bg-batyr-ana-rose text-white font-button text-button py-3 rounded-lg flex items-center justify-center gap-2 hover:bg-opacity-90 transition-all"
                            >
                                <span class="material-symbols-outlined">chat_bubble</span>
                                Анонимный чат
                            </Link>
                            <a
                                class="w-full bg-surface-container hover:bg-surface-container-high text-on-surface font-button text-button py-3 rounded-lg flex items-center justify-center gap-2 transition-all"
                                href="tel:+77000000000"
                            >
                                <span class="material-symbols-outlined">call</span>
                                Горячая линия
                            </a>
                        </div>
                    </div>
                </div>

                <div class="bg-surface-container-lowest rounded-xl soft-shadow p-card-padding">
                    <h3 class="font-headline-md text-headline-md text-on-surface text-lg mb-4">Похожие материалы</h3>
                    <ul v-if="props.relatedPosts.length" class="space-y-4">
                        <li v-for="related in props.relatedPosts" :key="related.id">
                            <Link class="group flex gap-3" :href="route('batyr-ana.community.show', related.slug)">
                                <div class="w-16 h-16 rounded-md bg-surface-container-high overflow-hidden flex-shrink-0">
                                    <img
                                        :alt="related.title || 'Вопрос от родителя'"
                                        class="w-full h-full object-cover"
                                        :src="related.image || 'https://images.unsplash.com/photo-1517486808906-6ca8b3f04846?auto=format&fit=crop&w=300&q=80'"
                                    />
                                </div>
                                <div>
                                    <h4 class="font-label-md text-label-md text-on-surface group-hover:text-primary transition-colors line-clamp-2">
                                        {{ related.title || 'Вопрос от родителя' }}
                                    </h4>
                                    <span class="text-xs text-outline mt-1 block">{{ related.category || 'вопрос родителя' }}</span>
                                </div>
                            </Link>
                        </li>
                    </ul>
                    <p v-else class="text-sm text-outline">Материалы появятся после публикации новых историй.</p>
                </div>

                <div class="bg-[#FDF6F5] rounded-xl p-card-padding border border-batyr-ana-rose/20">
                    <h3 class="font-headline-md text-headline-md text-on-surface text-lg mb-3">Правила бережного общения</h3>
                    <ul class="space-y-3 text-sm text-on-surface-variant">
                        <li class="flex gap-2">
                            <span class="material-symbols-outlined text-batyr-ana-rose text-[18px]">check_circle</span>
                            Говорим от своего опыта и не оцениваем чужие решения.
                        </li>
                        <li class="flex gap-2">
                            <span class="material-symbols-outlined text-batyr-ana-rose text-[18px]">check_circle</span>
                            Сохраняем конфиденциальность семей и специалистов.
                        </li>
                        <li class="flex gap-2">
                            <span class="material-symbols-outlined text-batyr-ana-rose text-[18px]">check_circle</span>
                            Срочные вопросы отправляем в чат поддержки.
                        </li>
                    </ul>
                </div>
            </aside>
        </main>
    </div>
</template>

<style>
body {
    font-family: 'Inter', sans-serif;
    background-color: #f8f9fa;
    color: #191c1d;
}

.soft-shadow {
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
}

.hover-lift {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.hover-lift:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
}
</style>
