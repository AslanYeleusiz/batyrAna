<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/Public/AppLayout.vue';

defineOptions({ layout: AppLayout });
</script>

<template>
    <div
        class="bg-surface text-on-surface font-body-md antialiased min-h-screen flex flex-col selection:bg-primary-container selection:text-on-primary-container">

        <Head title="Чистые берега Сырдарьи - Voluntour" />
        <!-- TopNavBar (Hidden on Mobile) -->
        <!-- Main Content Canvas -->
        <main
            class="flex-grow w-full max-w-7xl mx-auto px-gutter md:px-container-margin py-8 pb-32 md:pb-8 flex flex-col lg:flex-row gap-8">
            <!-- Left Column: Details -->
            <div class="flex-grow lg:w-2/3 flex flex-col gap-8">
                <!-- Hero Header -->
                <header class="flex flex-col gap-4">
                    <div class="flex items-center gap-2">
                        <span
                            class="bg-eco-leaf/20 text-primary-container font-label-md text-label-md px-3 py-1 rounded-full flex items-center gap-1">
                            <span class="material-symbols-outlined text-[16px]">eco</span>
                            Экология
                        </span>
                        <span
                            class="bg-secondary-container/20 text-on-secondary-container font-label-md text-label-md px-3 py-1 rounded-full flex items-center gap-1">
                            <span class="material-symbols-outlined text-[16px]">group_add</span>
                            Сбор волонтеров открыт
                        </span>
                    </div>
                    <h1
                        class="font-display-lg text-display-lg text-primary md:font-display-lg font-headline-lg-mobile text-headline-lg-mobile mb-2">
                        Чистые берега Сырдарьи</h1>
                    <!-- Info Row -->
                    <div class="flex flex-wrap gap-x-6 gap-y-4 text-on-surface-variant font-body-md text-body-md">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">calendar_month</span>
                            <span>22 июня, 09:00 - 14:00</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">location_on</span>
                            <span>набережная реки Сырдарья</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">corporate_fare</span>
                            <span>Организатор: Эко-движение Turkestan Green</span>
                        </div>
                    </div>
                </header>
                <!-- Hero Image / Bento Feature -->
                <div
                    class="relative w-full h-[400px] rounded-xl overflow-hidden shadow-[0_4px_20px_rgba(0,0,0,0.05)] group">
                    <img alt="Clean river shores"
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                        data-alt="A sweeping view of a wide, sunlit riverbank featuring calm, reflecting waters bordered by native brush and tall grasses under a clear blue sky. In the foreground, a group of dedicated volunteers wearing bright, unified vests are diligently collecting refuse into large biodegradable bags, actively restoring the natural beauty of the environment. The scene radiates a sense of community, purpose, and environmental stewardship, characterized by vibrant greens, soft blues, and warm, inviting sunlight typical of a bright, hopeful morning."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuAhsKLzuIhqy5g3xRsr5Eg4WPDM10CBpDvVNyennr0621jUg4bjrIAza-4OMnq3b2I14-WctoOYmkqHmRYIGhz5q0dDhtWhuxZcSjhw4c_PXsXmgRmdEk6Kr-xtXCIhY1G0LM4lSK4_9Ca8IWx_P1Bt26-BN-ikvG4JtJ1icAjcwEepg1T1_nqDqbJhF0rW4F95PFXz9xMY-NUJH-nyycjb-5tiRfieZmKPivO-KHB8GiKunB6B2lSkZXkvCTgaBAMUy4PMZaMm_D1L" />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                </div>
                <!-- Description -->
                <section
                    class="bg-surface-container-lowest rounded-xl p-card-padding shadow-[0_4px_20px_rgba(0,0,0,0.05)]">
                    <h2 class="font-headline-md text-headline-md text-primary mb-4">Описание</h2>
                    <p class="font-body-md text-body-md text-on-surface leading-relaxed">
                        Экологическая акция по очистке прибрежной зоны. Мы предоставляем инвентарь и перекус.
                        Присоединяйтесь к нам, чтобы сделать берега нашей великой реки чище и безопаснее для будущих
                        поколений. Эта акция — часть большой инициативы по сохранению водных ресурсов региона.
                    </p>
                </section>
                <!-- Requirements -->
                <section
                    class="bg-surface-container-lowest rounded-xl p-card-padding shadow-[0_4px_20px_rgba(0,0,0,0.05)] border-l-4 border-eco-leaf">
                    <h2 class="font-headline-md text-headline-md text-primary mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined">inventory_2</span>
                        Что нужно взять с собой
                    </h2>
                    <ul class="space-y-3 font-body-md text-body-md text-on-surface">
                        <li class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-eco-leaf mt-1 text-[20px]">check_circle</span>
                            <span>Удобную закрытую обувь (кроссовки или ботинки).</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-eco-leaf mt-1 text-[20px]">check_circle</span>
                            <span>Одежду по погоде, которую не жалко испачкать.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-eco-leaf mt-1 text-[20px]">check_circle</span>
                            <span>Головной убор для защиты от солнца.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-eco-leaf mt-1 text-[20px]">check_circle</span>
                            <span>Многоразовую бутылку для воды (воду для пополнения мы обеспечим).</span>
                        </li>
                    </ul>
                </section>
            </div>
            <!-- Right Column: Sticky Action & Map -->
            <aside class="lg:w-1/3 flex flex-col gap-6">
                <div class="sticky top-28">

                    <!-- Sticky Action Card -->
                    <div
                        class="bg-surface-container-lowest rounded-xl p-card-padding shadow-[0_4px_20px_rgba(0,0,0,0.05)] flex flex-col gap-6">
                        <div class="text-center">
                            <h3 class="font-headline-md text-headline-md text-primary">Присоединяйтесь!</h3>
                            <p class="font-body-md text-body-md text-on-surface-variant mt-2">Осталось 15 мест для
                                волонтеров.</p>
                        </div>
                        <div class="w-full h-2 bg-surface-container rounded-full overflow-hidden">
                            <div class="h-full bg-secondary-container w-[70%]"></div>
                        </div>
                        <div class="flex justify-between text-label-md font-label-md text-outline">
                            <span>35 записались</span>
                            <span>50 мест всего</span>
                        </div>
                        <button
                            class="w-full bg-secondary-container hover:bg-secondary text-on-secondary-container font-button text-button py-4 rounded-xl transition-colors duration-200 flex items-center justify-center gap-2 shadow-sm hover:shadow-md hover:-translate-y-[1px]">
                            <span class="material-symbols-outlined">volunteer_activism</span>
                            Участвовать
                        </button>
                        <div
                            class="flex items-center justify-center gap-2 text-label-md font-label-md text-outline-variant mt-2">
                            <span class="material-symbols-outlined text-[16px]">verified</span>
                            <span>Часы волонтерства будут засчитаны</span>
                        </div>
                    </div>
                    <!-- Map Card -->
                    <div
                        class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-[0_4px_20px_rgba(0,0,0,0.05)] flex flex-col mt-4">
                        <div class="p-4 border-b border-surface-variant flex justify-between items-center">
                            <h3 class="font-headline-md text-headline-md text-primary text-[18px]">Место встречи</h3>
                            <span class="material-symbols-outlined text-outline">map</span>
                        </div>
                        <!-- Static Map Placeholder Image -->
                        <div class="w-full h-48 bg-surface-variant relative" data-location="Сырдарья" style="">
                            <img alt="Map location" class="w-full h-full object-cover"
                                data-alt="A highly detailed, stylized minimalist map view showing the winding path of the Syr Darya river through a modern, light-themed geographic representation. The map features a soft, pastel color palette with gentle blues for the water and light warm grays for the landmasses, characteristic of a high-end UI interface map component. A distinct, bright teal location marker pin is prominent on the riverbank, indicating a precise gathering point for a volunteer event. The overall aesthetic is clean, precise, and navigational, with subtle drop shadows adding depth to the interactive elements."
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuCnMwwmRNJ4aTFSv2UTJeifW1B6NfdekV7Slf-mlM4XwivCzm4IklkDj9yK0tvGwii4FI4IvKzxtsR6nx-_Gwq27aZnpo2pKlx3Gmt5CcGcbA6iyGm20mq89HJMzHaJ_YUXJIjDsy32WM5NnwIK0htMtwNvsS4OGYRsbNL-KR4Mzf3A53WHPDq0h-9sR7ioojsm9UoupiVE_fDnqM2Guk9wQkcfFjA3FlKLKTBUlRf7veMF0drj_wkOpvzJuJdV-wRM6ChuUsfTxvTO" />
                        </div>
                        <div class="p-4 text-body-md font-body-md text-on-surface-variant">
                            <p>Набережная реки Сырдарья, главный спуск со стороны центрального парка.</p>
                        </div>
                    </div>
                </div>

            </aside>
        </main>
    </div>
</template>
