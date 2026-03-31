<script setup>
import { ref } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import NavLink from '@/Components/NavLink.vue';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue';
import { Link } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const showingNavigationDropdown = ref(false);
const currentYear = new Date().getFullYear();

function scrollToTop(){
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>

<template>
    <div>
        <div class="min-h-screen bg-gray-100">
            <nav
                class="fixed top-0 left-0 w-full z-40 border-b border-gray-100 bg-white"
            >
                <!-- Primary Navigation Menu -->
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="flex h-16 justify-between">
                        <div class="flex">
                            <!-- Logo -->
                            <div class="flex shrink-0 items-center">
                                <Link :href="route('dashboard')">
                                    <ApplicationLogo
                                        class="block h-9 w-auto fill-current text-gray-800"
                                    />
                                </Link>
                            </div>

                            <!-- Navigation Links -->
                            <div
                                class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex"
                            >
                                <NavLink
                                    :href="route('dashboard')"
                                    :active="route().current('dashboard')"
                                >
                                    Dashboard
                                </NavLink>
                            </div>
                        </div>

                        <div class="hidden sm:ms-6 sm:flex sm:items-center gap-3">
                            <!-- Settings Dropdown -->
                            <div class="relative ms-3">
                                <Dropdown align="right" width="48">
                                    <template #trigger>
                                        <span class="inline-flex rounded-md">
                                            <button
                                                type="button"
                                                class="inline-flex items-center rounded-md border border-transparent bg-white px-3 py-2 text-sm font-medium leading-4 text-gray-500 transition duration-150 ease-in-out hover:text-gray-700 focus:outline-none"
                                            >
                                                {{ $page.props.auth.user.name }}

                                                <svg
                                                    class="-me-0.5 ms-2 h-4 w-4"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    viewBox="0 0 20 20"
                                                    fill="currentColor"
                                                >
                                                    <path
                                                        fill-rule="evenodd"
                                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                        clip-rule="evenodd"
                                                    />
                                                </svg>
                                            </button>
                                        </span>
                                    </template>

                                    <template #content>
                                        <DropdownLink
                                            :href="route('profile.edit')"
                                        >
                                            Profile
                                        </DropdownLink>
                                        <DropdownLink
                                            :href="route('logout')"
                                            method="post"
                                            as="button"
                                        >
                                            Log Out
                                        </DropdownLink>
                                    </template>
                                </Dropdown>
                            </div>
                            <PrimaryButton>Noticias OTI</PrimaryButton>
                        </div>

                        <!-- Hamburger -->
                        <div class="-me-2 flex items-center sm:hidden">
                            <button
                                @click="
                                    showingNavigationDropdown =
                                        !showingNavigationDropdown
                                "
                                class="inline-flex items-center justify-center rounded-md p-2 text-gray-400 transition duration-150 ease-in-out hover:bg-gray-100 hover:text-gray-500 focus:bg-gray-100 focus:text-gray-500 focus:outline-none"
                            >
                                <svg
                                    class="h-6 w-6"
                                    stroke="currentColor"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        :class="{
                                            hidden: showingNavigationDropdown,
                                            'inline-flex':
                                                !showingNavigationDropdown,
                                        }"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M4 6h16M4 12h16M4 18h16"
                                    />
                                    <path
                                        :class="{
                                            hidden: !showingNavigationDropdown,
                                            'inline-flex':
                                                showingNavigationDropdown,
                                        }"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"
                                    />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Responsive Navigation Menu -->
                <div
                    :class="{
                        block: showingNavigationDropdown,
                        hidden: !showingNavigationDropdown,
                    }"
                    class="sm:hidden"
                >
                    <div class="space-y-1 pb-3 pt-2">
                        <ResponsiveNavLink
                            :href="route('dashboard')"
                            :active="route().current('dashboard')"
                        >
                            Dashboard
                        </ResponsiveNavLink>
                    </div>

                    <!-- Responsive Settings Options -->
                    <div
                        class="border-t border-gray-200 pb-1 pt-4"
                    >
                        <div class="px-4">
                            <div
                                class="text-base font-medium text-gray-800"
                            >
                                {{ $page.props.auth.user.name }}
                            </div>
                            <div class="text-sm font-medium text-gray-500">
                                {{ $page.props.auth.user.email }}
                            </div>
                        </div>

                        <div class="mt-3 space-y-1">
                            <ResponsiveNavLink :href="route('profile.edit')">
                                Profile
                            </ResponsiveNavLink>
                            <ResponsiveNavLink
                                :href="route('logout')"
                                method="post"
                                as="button"
                            >
                                Log Out
                            </ResponsiveNavLink>
                        </div>
                    </div>
                </div>
            </nav>
            <!-- spacer to compensate fixed nav -->
            <div class="h-16"></div>

            <!-- Page Heading -->
            <header
                class="bg-white shadow"
                v-if="$slots.header"
            >
                <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                    <slot name="header" />
                </div>
            </header>

            <!-- Page Content -->
            <main class="pb-8">
                <slot />
            </main>

            <footer class="bg-[#07101a] text-gray-200 mt-8">
                <div class="max-w-7xl mx-auto px-4 py-8 grid grid-cols-1 md:grid-cols-3 gap-6 text-sm">
                    <div class="text-center">
                        <h4 class="text-sm font-semibold">Comité electoral</h4>
                        <div class="text-sm text-gray-300">Jr. Lima 317, Puno</div>
                        <div class="text-sm text-gray-300">contacto@unap.edu.pe</div>
                        <div class="text-sm text-gray-300">Tel: +595 21 585 588</div>
                    </div>

                    <div class="text-center md:text-left">
                        <h4 class="text-sm font-semibold mb-3">Enlaces Rápidos</h4>
                        <nav class="flex flex-col md:flex-row justify-center md:justify-start gap-2 text-sm">
                            <Link :href="route().has('public.home') ? route('public.home') : '/'" class="hover:text-gray-300">Inicio</Link>
                            <Link :href="route('public.nosotros') + '#funciones'" class="hover:text-gray-300">Funciones</Link>
                            <Link :href="route('public.nosotros') + '#documentos'" class="hover:text-gray-300">Documentos</Link>
                            <Link :href="route('public.nosotros') + '#miembros'" class="hover:text-gray-300">Miembros</Link>
                        </nav>
                    </div>

                    <div class="text-center md:text-right">
                        <h4 class="text-sm font-semibold mb-3">Síguenos</h4>
                        <div class="flex items-center justify-center md:justify-end gap-3">
                            <a href="#" class="w-9 h-9 rounded-full border border-slate-200 flex items-center justify-center text-slate-200 hover:bg-slate-700">
                                <!-- Facebook -->
                                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M22 12.07C22 6.48 17.52 2 11.93 2S2 6.48 2 12.07c0 5 3.66 9.13 8.44 9.95v-7.05H8.1v-2.9h2.34V9.41c0-2.32 1.37-3.6 3.47-3.6.99 0 2.03.18 2.03.18v2.23h-1.14c-1.13 0-1.48.7-1.48 1.42v1.7h2.51l-.4 2.9h-2.11v7.05C18.34 21.2 22 17.07 22 12.07z"/></svg>
                            </a>
                            <a href="#" class="w-9 h-9 rounded-full border border-slate-200 flex items-center justify-center text-slate-200 hover:bg-slate-700">
                                <!-- X/Twitter -->
                                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M19.633 7.997c.013.176.013.353.013.53 0 5.4-4.11 11.62-11.62 11.62A11.56 11.56 0 016 18.62c.3.037.613.05.927.05a8.208 8.208 0 005.08-1.75 4.098 4.098 0 01-3.83-2.85c.25.037.5.05.775.05.38 0 .76-.05 1.12-.137a4.095 4.095 0 01-3.28-4.02v-.05c.55.3 1.22.5 1.92.52a4.095 4.095 0 01-1.82-3.4c0-.75.2-1.4.54-1.98A11.62 11.62 0 003.08 6.61a4.07 4.07 0 001.27 5.46 4.04 4.04 0 01-1.85-.512v.05c0 1.9 1.35 3.49 3.15 3.86a4.12 4.12 0 01-1.84.07c.52 1.63 2.04 2.83 3.83 2.86A8.225 8.225 0 012 20.1a11.615 11.615 0 006.29 1.84c7.55 0 11.68-6.26 11.68-11.68 0-.178-.013-.36-.025-.53A8.38 8.38 0 0022 7.06a8.18 8.18 0 01-2.367.65A4.13 4.13 0 0020 6.2a8.235 8.235 0 01-2.367.67z"/></svg>
                            </a>
                            <a href="#" class="w-9 h-9 rounded-full border border-slate-200 flex items-center justify-center text-slate-200 hover:bg-slate-700">
                                <!-- Instagram -->
                                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M7 2h10a5 5 0 015 5v10a5 5 0 01-5 5H7a5 5 0 01-5-5V7a5 5 0 015-5zm5 6.5A4.5 4.5 0 1016.5 13 4.5 4.5 0 0012 8.5zM18.5 6.25a1.25 1.25 0 11-1.25-1.25 1.25 1.25 0 011.25 1.25z"/></svg>
                            </a>
                            <a href="#" class="w-9 h-9 rounded-full border border-slate-200 flex items-center justify-center text-slate-200 hover:bg-slate-700">
                                <!-- LinkedIn -->
                                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M4.98 3.5C4.98 4.88 3.87 6 2.5 6S0 4.88 0 3.5 1.12 1 2.5 1s2.48 1.12 2.48 2.5zM0 8h5V24H0zM9 8h4.8v2.2h.07c.67-1.27 2.3-2.6 4.73-2.6C23.24 7.6 24 10 24 14.27V24h-5V15.5c0-2.05-.04-4.68-2.86-4.68-2.86 0-3.3 2.24-3.3 4.54V24H9z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="border-t border-gray-100">
                    <div class="max-w-7xl mx-auto px-6 py-4 text-center text-xs text-gray-500">© {{ currentYear }} OTI - UNAP &nbsp;&nbsp;|&nbsp;&nbsp; Desarrollado en <a class="underline" href="#">Subunidad de Gobierno Electrónico</a></div>
                </div>
                <!-- Back to top button -->
                <button @click="scrollToTop" class="fixed right-4 bottom-6 z-50 w-10 h-10 bg-primary text-white rounded shadow flex items-center justify-center hover:scale-105 transition-transform" aria-label="Subir al inicio">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/></svg>
                </button>
            </footer>
        </div>
    </div>
</template>
