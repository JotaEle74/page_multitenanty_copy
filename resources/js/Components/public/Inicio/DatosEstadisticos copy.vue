<template>
    <div class="w-full bg-[#07101a] py-12">
        <div class="max-w-7xl mx-auto py-8 px-4">
        <h2 class="sr-only">Datos estadísticos</h2>

        <!-- Horizontal scroll container with snap -->
        <div class="relative">
            <div class="flex gap-6 overflow-x-auto snap-x snap-mandatory p-4 -mx-4">
                <div
                    v-for="(dato, index) in datos"
                    :key="index"
                    :class="['min-w-full sm:min-w-[300px] md:min-w-[420px] rounded-2xl p-6 relative snap-center flex-shrink-0 transition-transform transform hover:-translate-y-2 overflow-hidden stat-card', cardOuter(index)]"
                    role="group"
                    aria-label="Estadística"
                >
                    <!-- colored top border like in design -->
                    <div :class="['absolute top-0 left-0 right-0 h-1', headerGradient(index)]"></div>
                    <div class="flex items-start gap-4 sm:gap-6">
                        <div :class="['flex items-center justify-center w-12 h-12 sm:w-16 sm:h-16 rounded-full text-white shrink-0', iconBg(index)]">
                            <i :class="dato.icon + ' text-2xl sm:text-3xl'" aria-hidden="true"></i>
                        </div>
                        <div class="flex-1">
                            <div class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-gray-900 dark:text-gray-100">{{ dato.number }}</div>
                            <div class="mt-1 sm:mt-2 text-sm sm:text-base text-gray-500 dark:text-gray-300">{{ dato.label }}</div>
                            <div class="mt-3 sm:mt-4">
                                <button class="inline-flex items-center gap-2 px-3 py-2 sm:px-4 sm:py-2 rounded-full bg-white/10 hover:bg-white/20 text-xs sm:text-sm text-white/90">Ver detalles
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Decorative badge top-right -->
                    <div :class="['absolute top-6 right-6 w-12 h-12 rounded-full p-2 card-badge', badgeBg(index)]">
                        <div class="w-full h-full rounded-full bg-white/10 flex items-center justify-center">
                            <i :class="dato.icon + ' text-lg text-white/90'"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';

defineProps({
    datos: {
        type: Array,
        required: true,
        default: () => [],
    },
});

const gradientClasses = [
    'from-indigo-500 to-purple-500',
    'from-emerald-500 to-teal-500',
    'from-yellow-400 to-orange-400',
    'from-pink-500 to-rose-500',
];

const solidClasses = [
    'bg-indigo-600',
    'bg-emerald-600',
    'bg-yellow-500',
    'bg-pink-600',
];

const outerBorder = [
    'bg-gradient-to-r from-neutral-900/60 to-neutral-900/40 border border-neutral-800/30',
    'bg-gradient-to-r from-neutral-900/60 to-neutral-900/40 border border-neutral-800/30',
    'bg-gradient-to-r from-neutral-900/60 to-neutral-900/40 border border-neutral-800/30',
    'bg-gradient-to-r from-neutral-900/60 to-neutral-900/40 border border-neutral-800/30',
];

function cardOuter(index) {
    // subtle glassy card with light border
    return outerBorder[index % outerBorder.length] + ' backdrop-blur-sm shadow-lg bg-neutral-900/60';
}

function iconBg(index) {
    return solidClasses[index % solidClasses.length];
}

function badgeBg(index) {
    const g = gradientClasses[index % gradientClasses.length];
    return `bg-gradient-to-br ${g}`;
}

function headerGradient(index) {
    const g = gradientClasses[index % gradientClasses.length];
    return `bg-gradient-to-r ${g}`;
}
</script>

<style scoped>
/* Horizontal scroll - hide scrollbar where possible */
.flex::-webkit-scrollbar {
    height: 10px;
}
.flex::-webkit-scrollbar-thumb {
    background: rgba(255,255,255,0.06);
    border-radius: 9999px;
}
.flex {
    scrollbar-width: thin;
    scrollbar-color: rgba(255,255,255,0.06) transparent;
}

/* Slight glass effect for cards */
.rounded-2xl {
    border-radius: 1rem;
}

/* ensure contrast of the section background */
.bg-hero-dark {
    background: linear-gradient(180deg, rgba(8,16,26,1) 0%, rgba(10,18,28,1) 100%);
}

/* Responsive adjustments */
@media (max-width: 640px) {
    .stat-card {
        padding-left: 1rem;
        padding-right: 1rem;
    }
    .card-badge {
        top: 12px !important;
        right: 12px !important;
        width: 40px !important;
        height: 40px !important;
    }
    .flex::-webkit-scrollbar {
        height: 8px;
    }
}

/* larger-screen tweaks (no-op placeholder removed) */

/* Ensure horizontal scroll is smooth and shows one card on small screens */
.flex {
    scroll-behavior: smooth;
}
</style>