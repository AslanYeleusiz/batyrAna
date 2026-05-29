<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();

const user = computed(() => page.props.auth?.user);

const routeTo = (name, params = {}) => (route().has(name) ? route(name, params) : '#');
const isCurrent = (pattern) => route().current(pattern);

const navItems = [
    { label: 'Batyr Ana', routeName: 'batyr-ana.index', pattern: 'batyr-ana.*', icon: 'favorite', accent: 'text-batyr-ana-rose' },
    { label: 'Tourism', routeName: 'tourism.index', pattern: 'tourism.*', icon: 'explore', accent: 'text-tourism-sky' },
    { label: 'Volunteer', routeName: 'volunteer.index', pattern: 'volunteer.*', icon: 'volunteer_activism', accent: 'text-secondary-container' },
    { label: 'Eco', routeName: 'eco.index', pattern: 'eco.*', icon: 'eco', accent: 'text-eco-leaf' },
];

const batyrAnaItems = [
    { label: 'Community', routeName: 'batyr-ana.community', pattern: 'batyr-ana.community*', icon: 'forum' },
    { label: 'Specialists', routeName: 'batyr-ana.specialists', pattern: 'batyr-ana.specialists', icon: 'diversity_1' },
    { label: 'Events', routeName: 'batyr-ana.events', pattern: 'batyr-ana.events*', icon: 'calendar_month' },
    { label: 'Chat', routeName: 'batyr-ana.specialists.chat', pattern: 'batyr-ana.specialists.chat', icon: 'chat_bubble' },
];

const showBatyrAnaNav = computed(() => route().current('batyr-ana.*'));
const accountHref = computed(() => (user.value ? routeTo('dashboard') : routeTo('login')));
</script>

<template>
    <div class="min-h-screen bg-background text-on-background font-body-md text-body-md antialiased flex flex-col">
        <header class=" shadow-sm sticky top-0 z-50 w-full transition-colors duration-300 backdrop-blur">
            <div class="mx-auto w-full max-w-7xl px-container-margin py-3">
                <div class="flex items-center justify-between rounded-xl border border-outline-variant/50 bg-surface-container-lowest/90 px-4 py-3 shadow-soft backdrop-blur-xl">
                <Link :href="routeTo('home')" class="flex items-center gap-3 text-primary dark:text-inverse-primary">
                    <span class="grid h-11 w-11 place-items-center rounded-xl bg-primary text-on-primary shadow-soft">
                        <span class="material-symbols-outlined text-[26px]" style="font-variation-settings: 'FILL' 1;">travel_explore</span>
                    </span>
                    <span class="flex flex-col">
                        <span class="text-headline-md font-headline-md leading-7 tracking-normal">Voluntour</span>
                        <span class="hidden text-label-md font-label-md text-on-surface-variant md:inline">Mutual Stewardship</span>
                    </span>
                </Link>

                <nav class="hidden md:flex items-center gap-2 rounded-full bg-surface-container-low px-2 py-2">
                    <Link
                        v-for="item in navItems"
                        :key="item.routeName"
                        :href="routeTo(item.routeName)"
                        class="inline-flex items-center gap-2 rounded-full px-4 py-2 font-label-md text-label-md transition-all"
                        :class="isCurrent(item.pattern)
                            ? 'bg-surface-container-lowest text-primary shadow-soft'
                            : 'text-on-surface-variant hover:bg-surface-container-high hover:text-primary'"
                    >
                        <span class="material-symbols-outlined text-[18px]" :class="isCurrent(item.pattern) ? item.accent : ''">{{ item.icon }}</span>
                        {{ item.label }}
                    </Link>
                </nav>

                <div class="flex items-center gap-3">
                    <button class="hidden rounded-full px-3 py-2 font-label-md text-label-md text-primary transition-colors hover:bg-surface-container-low sm:inline-flex">
                        EN
                    </button>
                    <Link
                        :href="accountHref"
                        class="inline-flex items-center gap-2 rounded-full bg-secondary-container px-5 py-3 font-button text-button text-on-secondary-container shadow-soft transition-all hover:-translate-y-0.5 hover:shadow-lift"
                    >
                        <span class="material-symbols-outlined text-[18px]">{{ user ? 'account_circle' : 'login' }}</span>
                        {{ user ? 'Profile' : 'Join' }}
                    </Link>
                </div>
                </div>
            </div>
        </header>

        <main class="flex-1 pb-24 md:pb-0">
            <slot />
        </main>

        <nav
            class="fixed bottom-0 w-full z-50 flex justify-around items-center px-4 py-2 md:hidden bg-surface dark:bg-inverse-surface shadow-[0px_-4px_20px_rgba(0,0,0,0.05)] rounded-t-xl transition-colors duration-300"
        >
            <Link
                v-for="item in navItems"
                :key="item.routeName"
                :href="routeTo(item.routeName)"
                class="flex flex-col items-center justify-center rounded-full px-4 py-1 transition-all"
                :class="isCurrent(item.pattern)
                    ? 'bg-primary-container dark:bg-primary text-on-primary-container dark:text-on-primary scale-90'
                    : 'text-on-surface-variant dark:text-surface-variant hover:bg-surface-variant dark:hover:bg-on-surface-variant'"
            >
                <span class="material-symbols-outlined" :class="isCurrent(item.pattern) ? item.accent : ''">{{ item.icon }}</span>
                <span class="font-label-md text-label-md text-xs mt-1">{{ item.label }}</span>
            </Link>
        </nav>

        <footer class="w-full px-container-margin py-section-gap flex flex-col md:flex-row justify-between items-center gap-base bg-surface-container-low dark:bg-inverse-surface transition-colors duration-300 md:mb-0 mb-20">
            <div class="font-headline-md text-headline-md text-primary dark:text-inverse-primary">
                © 2026 Voluntour. Mutual Stewardship.
            </div>
            <div class="flex flex-wrap gap-4 justify-center">
                <Link class="text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-inverse-primary underline transition-opacity hover:opacity-80 font-body-md text-body-md" :href="routeTo('batyr-ana.index')">Safety Center</Link>
                <Link class="text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-inverse-primary underline transition-opacity hover:opacity-80 font-body-md text-body-md" :href="routeTo('eco.index')">Sustainability</Link>
                <Link class="text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-inverse-primary underline transition-opacity hover:opacity-80 font-body-md text-body-md" :href="routeTo('tourism.index')">Routes</Link>
            </div>
        </footer>
    </div>
</template>
