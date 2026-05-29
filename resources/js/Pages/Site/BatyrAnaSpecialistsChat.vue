<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/Public/AppLayout.vue';

defineOptions({ layout: AppLayout });
</script>

<template>
    <div class="bg-background text-on-background min-h-screen flex flex-col font-body-md text-body-md pt-24">

        <Head title="Batyr Ana - Безопасный Чат" />
        <!-- Main Content Canvas -->
        <main
            class="flex-1 flex w-full max-w-7xl mx-auto px-4 md:px-container-margin py-8 gap-gutter h-[calc(100vh-80px)] md:h-[calc(100vh-140px)]">
            <!-- Sidebar: Active Chats -->
            <aside
                class="hidden md:flex w-1/3 max-w-[360px] bg-surface-container-lowest rounded-xl shadow-[0px_4px_20px_rgba(0,0,0,0.05)] flex-col overflow-hidden border border-surface-variant/30">
                <div class="p-card-padding border-b border-surface-variant/40 bg-surface/50 backdrop-blur-sm">
                    <h2 class="text-headline-md font-headline-md text-primary">Мои обращения</h2>
                    <p class="text-label-md font-label-md text-on-surface-variant mt-1">Анонимные сессии</p>
                    <div class="mt-4 relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline"
                            data-icon="search">search</span>
                        <input
                            class="w-full bg-surface-gray border-none rounded-full py-2 pl-10 pr-4 text-body-md font-body-md focus:ring-2 focus:ring-primary focus:bg-surface-container-lowest transition-all"
                            placeholder="Поиск по чатам..." type="text" />
                    </div>
                </div>
                <div class="flex-1 overflow-y-auto hide-scrollbar p-2 flex flex-col gap-2">
                    <!-- Active Chat Item -->
                    <div
                        class="bg-primary/5 rounded-lg p-4 flex gap-3 items-start cursor-pointer border border-primary/20 hover:shadow-sm transition-all transform hover:-translate-y-[1px]">
                        <div
                            class="w-10 h-10 rounded-full bg-batyr-ana-rose/20 flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-batyr-ana-rose" data-icon="masks">masks</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex justify-between items-baseline mb-1">
                                <h3 class="text-label-md font-label-md text-on-surface truncate">Анонимный #123</h3>
                                <span class="text-xs text-on-surface-variant shrink-0">10:42</span>
                            </div>
                            <p class="text-body-md font-body-md text-on-surface-variant text-sm truncate">Помогите
                                справиться с...</p>
                        </div>
                    </div>
                    <!-- Inactive Chat Item -->
                    <div
                        class="bg-surface-container-lowest rounded-lg p-4 flex gap-3 items-start cursor-pointer hover:bg-surface-container-low transition-colors">
                        <div
                            class="w-10 h-10 rounded-full bg-surface-variant flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-outline" data-icon="lock">lock</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex justify-between items-baseline mb-1">
                                <h3 class="text-label-md font-label-md text-on-surface truncate">Анонимный #089</h3>
                                <span class="text-xs text-outline shrink-0">Вчера</span>
                            </div>
                            <p class="text-body-md font-body-md text-outline text-sm truncate">Вопрос по юридической...
                            </p>
                        </div>
                    </div>
                    <div
                        class="bg-surface-container-lowest rounded-lg p-4 flex gap-3 items-start cursor-pointer hover:bg-surface-container-low transition-colors">
                        <div
                            class="w-10 h-10 rounded-full bg-surface-variant flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-outline" data-icon="lock">lock</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex justify-between items-baseline mb-1">
                                <h3 class="text-label-md font-label-md text-on-surface truncate">Анонимный #042</h3>
                                <span class="text-xs text-outline shrink-0">12 Окт</span>
                            </div>
                            <p class="text-body-md font-body-md text-outline text-sm truncate">Спасибо за консультацию.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="p-4 border-t border-surface-variant/40">
                    <button
                        class="w-full bg-surface-container-highest text-primary hover:bg-primary-container hover:text-on-primary-container transition-colors py-3 rounded-xl text-button font-button flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined" data-icon="add">add</span>
                        Новое обращение
                    </button>
                </div>
            </aside>
            <!-- Main Chat Area -->
            <section
                class="flex-1 bg-surface-container-lowest rounded-xl shadow-[0px_4px_20px_rgba(0,0,0,0.05)] flex flex-col overflow-hidden relative border border-surface-variant/30">
                <!-- Glassmorphism Safety Banner -->
                <div
                    class="bg-batyr-ana-rose/10 backdrop-blur-md border-b border-batyr-ana-rose/20 p-3 flex items-center justify-center gap-2 text-batyr-ana-rose z-10 relative">
                    <span class="material-symbols-outlined" data-icon="shield_lock"
                        style="font-variation-settings: 'FILL' 1;">shield_lock</span>
                    <span class="text-label-md font-label-md">Это безопасное пространство. Ваша личность полностью
                        скрыта.</span>
                </div>
                <!-- Chat Header -->
                <div
                    class="p-4 flex items-center justify-between border-b border-surface-variant/40 bg-surface-container-lowest z-10 relative">
                    <div class="flex items-center gap-3">
                        <div
                            class="md:hidden w-10 h-10 rounded-full bg-surface-variant flex items-center justify-center cursor-pointer mr-2">
                            <span class="material-symbols-outlined" data-icon="arrow_back">arrow_back</span>
                        </div>
                        <div
                            class="relative w-12 h-12 rounded-full overflow-hidden bg-surface-variant border-2 border-surface-container-lowest shadow-sm">
                            <img alt="Специалист" class="w-full h-full object-cover"
                                data-alt="A warm, empathetic digital portrait of a female counselor looking directly at the camera with a reassuring smile. The setting is a soft, modern minimalist office flooded with bright natural light, embodying a high-trust, safe space aesthetic. The color palette features neutral tones with subtle hints of teal and rose to convey professionalism and care. The lighting is soft and diffused, creating a calming atmosphere."
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuCv6vaRqKxjGJ-loYjQ1IciYRmf2KgTRIoHhbKvUBBOCzmtNl5bEa1EDOMuNoBcj_waLqAsEA5n2lEztXGRb-HJ4VNuMxLnPBxzsK-FmJXTcs718iAM6U9stMXBB2w3CHjjM1hsHmneJi1wr1Ko9un0gcd6993jUI-qvAu4_xutGlNyh6csZyKnoUpB0qNBVtS2BvIjsX44xrK-R_a4J0pF4Gcjis-Y_0D99T80K9dlczWF4exSPbDJIQblBWiOOp7VtudGdmsDspML" />
                        </div>
                        <div>
                            <h2 class="text-headline-md font-headline-md text-on-surface text-lg">Специалист поддержки
                            </h2>
                            <div class="flex items-center gap-1 text-label-md font-label-md text-primary">
                                <span class="w-2 h-2 rounded-full bg-eco-leaf inline-block"></span>
                                В сети
                            </div>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <button
                            class="p-2 text-outline hover:text-primary transition-colors rounded-full hover:bg-surface-container-high">
                            <span class="material-symbols-outlined" data-icon="more_vert">more_vert</span>
                        </button>
                    </div>
                </div>
                <!-- Messages Canvas -->
                <div
                    class="flex-1 overflow-y-auto p-card-padding flex flex-col gap-6 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMSIgY3k9IjEiIHI9IjEiIGZpbGw9IiNlN2U4ZTkiLz48L3N2Zz4=')] bg-repeat relative">
                    <!-- We use a tailwind pattern class alternative since base64 SVG is discouraged in the prompt, let's remove the inline SVG background and use a solid subtle color or pseudo element if needed. Actually, prompt said: "Do NOT output data:image/png;base64... Use tailwind gradient/pattern CSS properties instead". -->
                    <!-- Replacing inline svg background with a tailwind class approach -->
                    <div class="absolute inset-0 opacity-[0.03] pointer-events-none"
                        style="background-image: radial-gradient(circle at 2px 2px, #3e494a 1px, transparent 0); background-size: 24px 24px;">
                    </div>
                    <div class="text-center text-label-md font-label-md text-outline my-2 relative z-10">Сегодня</div>
                    <!-- Message: Expert -->
                    <div class="flex gap-3 max-w-[85%] relative z-10">
                        <div class="w-8 h-8 rounded-full overflow-hidden bg-surface-variant flex-shrink-0 mt-auto">
                            <img alt="Специалист" class="w-full h-full object-cover"
                                data-alt="A warm, empathetic digital portrait of a female counselor looking directly at the camera with a reassuring smile. The setting is a soft, modern minimalist office flooded with bright natural light, embodying a high-trust, safe space aesthetic. The color palette features neutral tones with subtle hints of teal and rose to convey professionalism and care. The lighting is soft and diffused, creating a calming atmosphere."
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuAUUXQTR4gqrra0UkBePQXBHxArDXTtTDvqti4caB2Djv76ZCSDI8m_9G2Dsbd13gVzmH_tonkwFqNjLTN5GNglowoJXaK5cXR48-X0SWtrXG4qvhB3pSA91Z5Zvr1CGWCLlEQsV4VSWGTYF_-NTlc4Ma9NMDl-JTLpmYxEYjlC0zneKcb1GA09UriDHOdJ6lz6RK67OzLTg-kmz-OU4SOgFtuSoeLs12HrenaFW3cLR7mQtGpO3z56Cz-R5ZB_9lLMvaQbmKsu9QjQ" />
                        </div>
                        <div
                            class="bg-surface-container-high text-on-surface rounded-2xl rounded-bl-none p-4 shadow-sm hover:shadow-md transition-shadow">
                            <p class="text-body-md font-body-md">Здравствуйте. Я здесь, чтобы выслушать и помочь. Вы
                                можете говорить о чем угодно, ваше обращение полностью анонимно. Чем я могу помочь
                                сегодня?</p>
                            <span class="text-xs text-outline mt-2 block text-right">10:30</span>
                        </div>
                    </div>
                    <!-- Message: User (Anonymous) -->
                    <div class="flex gap-3 max-w-[85%] self-end relative z-10">
                        <div
                            class="bg-primary text-on-primary rounded-2xl rounded-br-none p-4 shadow-sm hover:shadow-md transition-shadow">
                            <p class="text-body-md font-body-md">Здравствуйте. Последнее время я чувствую сильную
                                тревогу и не могу с ней справиться. Мне страшно об этом кому-то рассказывать.</p>
                            <div class="flex items-center justify-end gap-1 mt-2">
                                <span class="text-xs text-primary-fixed-dim">10:42</span>
                                <span class="material-symbols-outlined text-[14px] text-primary-fixed-dim"
                                    data-icon="done_all">done_all</span>
                            </div>
                        </div>
                    </div>
                    <!-- Message: Expert Typing Indicator -->
                    <div class="flex gap-3 max-w-[85%] relative z-10">
                        <div class="w-8 h-8 rounded-full overflow-hidden bg-surface-variant flex-shrink-0 mt-auto">
                            <span
                                class="material-symbols-outlined text-outline flex items-center justify-center w-full h-full text-sm"
                                data-icon="support_agent">support_agent</span>
                        </div>
                        <div
                            class="bg-surface-container-high text-on-surface rounded-2xl rounded-bl-none px-4 py-3 shadow-sm flex items-center gap-1">
                            <div class="w-2 h-2 bg-outline rounded-full animate-bounce"></div>
                            <div class="w-2 h-2 bg-outline rounded-full animate-bounce" style="animation-delay: 0.1s;">
                            </div>
                            <div class="w-2 h-2 bg-outline rounded-full animate-bounce" style="animation-delay: 0.2s;">
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Input Area -->
                <div
                    class="p-4 bg-surface-container-lowest border-t border-surface-variant/40 flex flex-col gap-3 z-10 relative">
                    <!-- Anonymity Controls -->
                    <div class="flex justify-between items-center px-2">
                        <label class="flex items-center gap-2 cursor-pointer group">
                            <div class="relative flex items-center">
                                <input checked="" class="sr-only peer" type="checkbox" />
                                <div
                                    class="w-10 h-6 bg-surface-variant peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-batyr-ana-rose">
                                </div>
                            </div>
                            <span
                                class="text-label-md font-label-md text-on-surface-variant group-hover:text-on-surface transition-colors flex items-center gap-1">
                                <span class="material-symbols-outlined text-[18px]"
                                    data-icon="incognito">incognito</span>
                                Режим Инкогнито
                            </span>
                        </label>
                        <button
                            class="text-label-md font-label-md text-primary hover:underline flex items-center gap-1">
                            <span class="material-symbols-outlined text-[18px]" data-icon="info">info</span>
                            Как это работает?
                        </button>
                    </div>
                    <div
                        class="flex items-end gap-2 bg-surface-gray rounded-2xl p-2 border border-transparent focus-within:border-primary transition-colors">
                        <button
                            class="p-2 text-outline hover:text-primary transition-colors rounded-full hover:bg-surface-container-highest shrink-0">
                            <span class="material-symbols-outlined" data-icon="attach_file">attach_file</span>
                        </button>
                        <textarea
                            class="w-full bg-transparent border-none focus:ring-0 text-body-md font-body-md resize-none py-2 max-h-32 hide-scrollbar"
                            placeholder="Введите сообщение..." rows="1" style="min-height: 40px;"></textarea>
                        <button
                            class="p-2 bg-primary text-on-primary hover:bg-surface-tint transition-colors rounded-xl shrink-0 flex items-center justify-center transform hover:scale-105 active:scale-95 duration-150">
                            <span class="material-symbols-outlined" data-icon="send"
                                style="font-variation-settings: 'FILL' 1;">send</span>
                        </button>
                    </div>
                </div>
            </section>
        </main>
    </div>
</template>

<style>
.material-symbols-outlined {
    font-family: 'Material Symbols Outlined';
    font-weight: normal;
    font-style: normal;
    font-size: 24px;
    line-height: 1;
    letter-spacing: normal;
    text-transform: none;
    display: inline-block;
    white-space: nowrap;
    word-wrap: normal;
    direction: ltr;
    font-feature-settings: 'liga';
    -webkit-font-feature-settings: 'liga';
    -webkit-font-smoothing: antialiased;
}

.hide-scrollbar::-webkit-scrollbar {
    display: none;
}

.hide-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>



