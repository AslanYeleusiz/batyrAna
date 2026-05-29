<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/Public/AppLayout.vue';

defineOptions({ layout: AppLayout });
</script>

<template>
    <div class="bg-background text-on-background antialiased min-h-screen flex flex-col font-body-md">

        <Head title="Вебинар: Психологическая поддержка мам - Batyr Ana" />
        <main class="flex-grow pb-24 md:pb-0">
            <!-- Hero Section -->
            <section class="relative w-full overflow-hidden bg-surface-bright py-12 md:py-20 px-container-margin">
                <div
                    class="absolute inset-0 z-0 opacity-10 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-batyr-ana-rose via-surface-bright to-surface-bright">
                </div>
                <div class="max-w-7xl mx-auto relative z-10 flex flex-col md:flex-row gap-8 items-center">
                    <div class="w-full md:w-3/5 space-y-6">
                        <div
                            class="inline-flex items-center gap-2 px-3 py-1 bg-surface-container rounded-full text-primary font-label-md text-label-md">
                            <span class="material-symbols-outlined text-sm">videocam</span> Online
                        </div>
                        <h1
                            class="text-headline-lg-mobile md:text-display-lg font-headline-lg-mobile md:font-display-lg text-primary">
                            Вебинар: Психологическая поддержка мам
                        </h1>
                        <div class="flex flex-wrap gap-6 mt-4">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-12 h-12 rounded-full bg-batyr-ana-rose/20 flex items-center justify-center text-batyr-ana-rose">
                                    <span class="material-symbols-outlined">calendar_today</span>
                                </div>
                                <div>
                                    <p class="text-label-md font-label-md text-on-surface-variant">Дата</p>
                                    <p class="text-body-lg font-body-lg text-on-surface">15 июня</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-12 h-12 rounded-full bg-tourism-sky/20 flex items-center justify-center text-tourism-sky">
                                    <span class="material-symbols-outlined">schedule</span>
                                </div>
                                <div>
                                    <p class="text-label-md font-label-md text-on-surface-variant">Время</p>
                                    <p class="text-body-lg font-body-lg text-on-surface">18:00 - 19:30 (Астана)</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="w-full md:w-2/5">
                        <img alt="Webinar concept"
                            class="rounded-xl shadow-lg w-full object-cover h-64 md:h-auto aspect-[4/3]"
                            data-alt="A serene, soft-focus photograph of a woman sitting comfortably with a laptop in a brightly lit, modern living room. The room has soft white and warm organic tones. Sunlight streams through a window, illuminating green house plants. The mood is calm, empathetic, and focused. The overall aesthetic aligns with a clean, high-trust digital platform focusing on mental well-being for mothers."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuCHjtvTChd4ce4Z6_78eVm8X2hBZhkEp7wK2hNNotB6_xCALeszYG8C68Aq6boWtjcwrS9pNng8h1LGjrVdyqrCJXa7xILPRCCpTI5RF2Lu2CNx8-rV5SZUzhSHMP0OVtj8i1uPFkkKAjbYQ-bUS0iLQGHywb4EMz53n3dh8GwgnT9dQKJE4AbDrd4UhUbOCqDrHfD98gBUAYelqPFNx-vz5YKyiPLMGrrlv9_-iJNrxtod-IWz5lyReNHNt_Z2fQ6hUyZe5FaymPnJ" />
                    </div>
                </div>
            </section>
            <!-- Main Content -->
            <section class="max-w-7xl mx-auto px-container-margin py-section-gap grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left Column: Details -->
                <div class="lg:col-span-2 space-y-12">
                    <!-- Description -->
                    <div>
                        <h2 class="text-headline-md font-headline-md text-primary mb-4">О мероприятии</h2>
                        <div class="text-body-md font-body-md text-on-surface space-y-4">
                            <p>Материнство — это не только радость, но и колоссальная нагрузка, которая часто приводит к
                                эмоциональному выгоранию и тревожности. На этом вебинаре мы создадим безопасное
                                пространство для обсуждения сложностей, с которыми сталкиваются мамы ежедневно.</p>
                            <p>Мы разберем, как распознавать первые признаки усталости, почему важно просить о помощи и
                                как находить баланс между потребностями ребенка и заботой о себе. Вы получите
                                практические инструменты для работы с тревогой и восстановления внутреннего ресурса.</p>
                        </div>
                    </div>
                    <!-- Agenda -->
                    <div>
                        <h2 class="text-headline-md font-headline-md text-primary mb-6">Программа вебинара</h2>
                        <div class="space-y-4">
                            <div
                                class="flex gap-4 p-card-padding bg-surface-container-lowest rounded-xl shadow-[0px_4px_20px_rgba(0,0,0,0.05)] border border-surface-container hover:shadow-lg transition-shadow duration-300">
                                <div
                                    class="flex-shrink-0 w-8 h-8 rounded-full bg-batyr-ana-rose text-white flex items-center justify-center font-bold">
                                    1</div>
                                <div>
                                    <h3 class="text-button font-button text-on-surface mb-1">Признаки эмоционального
                                        выгорания</h3>
                                    <p class="text-body-md font-body-md text-on-surface-variant">Как отличить обычную
                                        усталость от состояния, требующего внимания.</p>
                                </div>
                            </div>
                            <div
                                class="flex gap-4 p-card-padding bg-surface-container-lowest rounded-xl shadow-[0px_4px_20px_rgba(0,0,0,0.05)] border border-surface-container hover:shadow-lg transition-shadow duration-300">
                                <div
                                    class="flex-shrink-0 w-8 h-8 rounded-full bg-tourism-sky text-white flex items-center justify-center font-bold">
                                    2</div>
                                <div>
                                    <h3 class="text-button font-button text-on-surface mb-1">Практики заземления и
                                        дыхания</h3>
                                    <p class="text-body-md font-body-md text-on-surface-variant">Простые техники,
                                        которые можно применять "здесь и сейчас", даже с ребенком на руках.</p>
                                </div>
                            </div>
                            <div
                                class="flex gap-4 p-card-padding bg-surface-container-lowest rounded-xl shadow-[0px_4px_20px_rgba(0,0,0,0.05)] border border-surface-container hover:shadow-lg transition-shadow duration-300">
                                <div
                                    class="flex-shrink-0 w-8 h-8 rounded-full bg-primary-container text-white flex items-center justify-center font-bold">
                                    3</div>
                                <div>
                                    <h3 class="text-button font-button text-on-surface mb-1">Сессия вопросов и ответов
                                        (Q&amp;A)</h3>
                                    <p class="text-body-md font-body-md text-on-surface-variant">Анонимный разбор ваших
                                        ситуаций и ответы на волнующие вопросы.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Speaker -->
                    <div>
                        <h2 class="text-headline-md font-headline-md text-primary mb-6">Спикер</h2>
                        <div
                            class="flex flex-col sm:flex-row gap-6 p-6 bg-surface-bright rounded-xl border-l-4 border-batyr-ana-rose">
                            <img alt="Анна Смирнова" class="w-24 h-24 rounded-full object-cover shadow-sm"
                                data-alt="A professional headshot of a friendly, approachable woman with warm eyes, wearing a light soft-toned blouse. She is smiling gently. The background is a soft, blurred studio setting with neutral colors. The lighting is soft and flattering, conveying empathy and professional trust."
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuAnEOcoSo53jc4oEAiZN8TK5p0XDZKyx1JY7oGQXjrFl_mnxPo7ydHIY-qnoTePC5TLgFP4He0JrNeBdmGURXBHNuIE--U9WBjAqI8sLSt3uy6XVuiLpCtZxPehdwdA0yZdeG71jize67LXkQZ4QVx038g8MZ5cle881N7TtQYBwuZEePyqt8MwEzn4FK4UdoN03eGWrw1vwHxow62pugLwmmFtugMsWTOgl4Ox5gjCJIKTEUaosLNR9G0IRaIuptDI7Ujx1oGPilc8" />
                            <div>
                                <h3 class="text-headline-md font-headline-md text-on-surface mb-1">Анна Смирнова</h3>
                                <p class="text-label-md font-label-md text-batyr-ana-rose mb-3">Семейный Психолог, мама
                                    двоих детей</p>
                                <p class="text-body-md font-body-md text-on-surface-variant">
                                    Практикующий психолог с 10-летним стажем. Специализируется на послеродовой
                                    депрессии, семейных кризисах и поиске личной идентичности в материнстве. Автор курса
                                    "Мама в ресурсе".
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Right Column: Registration -->
                <div class="lg:col-span-1">
                    <div
                        class="sticky top-24 bg-surface-container-lowest rounded-xl p-card-padding shadow-[0px_4px_20px_rgba(0,0,0,0.08)] border border-surface-container">
                        <h3 class="text-headline-md font-headline-md text-primary mb-2">Регистрация</h3>
                        <p class="text-body-md font-body-md text-on-surface-variant mb-6">
                            Участие бесплатное. После регистрации мы отправим ссылку на трансляцию на ваш email за час
                            до начала.
                        </p>
                        <form class="space-y-4">
                            <div>
                                <label class="block text-label-md font-label-md text-on-surface mb-1"
                                    for="name">Имя</label>
                                <input
                                    class="w-full bg-surface-gray border-transparent focus:border-primary focus:ring-0 rounded-lg p-3 text-body-md font-body-md"
                                    id="name" placeholder="Ваше имя" type="text" />
                            </div>
                            <div>
                                <label class="block text-label-md font-label-md text-on-surface mb-1"
                                    for="email">Email</label>
                                <input
                                    class="w-full bg-surface-gray border-transparent focus:border-primary focus:ring-0 rounded-lg p-3 text-body-md font-body-md"
                                    id="email" placeholder="example@mail.com" type="email" />
                            </div>
                            <div class="pt-4">
                                <button
                                    class="w-full bg-primary text-on-primary py-3 px-6 rounded-full text-button font-button hover:bg-primary-fixed-variant transition-colors shadow-sm hover:shadow-md transform hover:-translate-y-0.5 duration-200"
                                    type="button">
                                    Зарегистрироваться
                                </button>
                            </div>
                            <p class="text-xs text-center text-on-surface-variant mt-2">
                                Нажимая кнопку, вы соглашаетесь с условиями обработки данных.
                            </p>
                        </form>
                    </div>
                </div>
            </section>
            <!-- Related Events -->
            <section class="bg-surface-bright py-section-gap px-container-margin border-t border-surface-container">
                <div class="max-w-7xl mx-auto">
                    <div class="flex justify-between items-end mb-8">
                        <h2 class="text-headline-md font-headline-md text-primary">Другие события</h2>
                        <a class="text-label-md font-label-md text-batyr-ana-rose hover:text-primary transition-colors flex items-center gap-1"
                            href="/batyr-ana/events">
                            Все события <span class="material-symbols-outlined text-sm">arrow_forward</span>
                        </a>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Event Card 1 -->
                        <div
                            class="bg-surface-container-lowest rounded-xl p-card-padding shadow-sm hover:shadow-[0px_4px_20px_rgba(0,0,0,0.08)] transition-all duration-300 border border-surface-container flex gap-4">
                            <div
                                class="flex-shrink-0 w-16 h-16 bg-surface-container rounded-lg flex flex-col items-center justify-center text-primary">
                                <span class="text-label-md font-label-md font-bold">20</span>
                                <span class="text-xs">Июн</span>
                            </div>
                            <div>
                                <span
                                    class="inline-block px-2 py-1 bg-surface-variant text-on-surface-variant rounded text-xs mb-2">Офлайн
                                    • Алматы</span>
                                <h4 class="text-button font-button text-on-surface mb-1">Встреча клуба "Batyr Ana"</h4>
                                <p class="text-body-md font-body-md text-on-surface-variant line-clamp-2">Поддерживающая
                                    встреча для мам. Тема: Искусство делегирования.</p>
                            </div>
                        </div>
                        <!-- Event Card 2 -->
                        <div
                            class="bg-surface-container-lowest rounded-xl p-card-padding shadow-sm hover:shadow-[0px_4px_20px_rgba(0,0,0,0.08)] transition-all duration-300 border border-surface-container flex gap-4">
                            <div
                                class="flex-shrink-0 w-16 h-16 bg-surface-container rounded-lg flex flex-col items-center justify-center text-primary">
                                <span class="text-label-md font-label-md font-bold">25</span>
                                <span class="text-xs">Июн</span>
                            </div>
                            <div>
                                <span
                                    class="inline-block px-2 py-1 bg-primary-container text-on-primary-container rounded text-xs mb-2">Онлайн</span>
                                <h4 class="text-button font-button text-on-surface mb-1">Лекция: Детский сон</h4>
                                <p class="text-body-md font-body-md text-on-surface-variant line-clamp-2">Консультант по
                                    сну ответит на главные вопросы о режиме малышей до года.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
</template>



