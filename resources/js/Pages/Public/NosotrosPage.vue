<template>
    <GuestLayout class="w-full py-24 bg-hero">
        <section class="max-w-7xl mx-auto px-4 py-12 grid md:grid-cols-2 gap-8 items-center">
            <div>
                <!-- <span class="inline-flex items-center gap-2 bg-white/60 text-sm px-3 py-1 rounded-full shadow-sm">UNA Puno</span> -->
                <h1 class="heading-tight text-3xl md:text-3xl lg:text-4xl font-semibold mt-4 text-gray-700 font-serif">{{ titulo }}</h1>
                <div class="mt-4 max-w-2xl">
                    <div class="bg-gray-100 border-l-4 gray-200 rounded-md p-4 shadow-sm text-gray-700 text-base md:text-lg leading-7">
                        <p class="m-0 font-serif text-gray-700 text-base">{{ descripcion }}</p>
                    </div>
                </div>
            </div>

            <div>
                <img :src="heroImage" alt="OTI - Nosotros" class="w-full rounded-lg shadow-lg object-cover h-56 md:h-80" />
            </div>
        </section>

        <!-- Funciones (anchor target) -->
        <!-- <section id="funciones" class="max-w-7xl mx-auto px-4 py-8" style="scroll-margin-top:84px">
            <h2 class="text-2xl font-semibold mb-4 font-serif">Funciones</h2>
            <ul class="list-disc pl-6 text-gray-700 space-y-2 font-serif text-base">
                <li>Desarrollar e implementar soluciones tecnológicas para la institución.</li>
                <li>Mantener y administrar la infraestructura de redes y comunicaciones.</li>
                <li>Brindar soporte técnico y capacitaciones al personal académico y administrativo.</li>
            </ul>
        </section> -->

        <!-- Representantes -->
        <section id="representantes" class="max-w-7xl mx-auto px-4 py-8" style="scroll-margin-top:84px">
            <h2 class="text-2xl font-semibold mb-6 font-serif text-gray-700">Representantes</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div v-for="rep in representantes" :key="rep.id" class="bg-white rounded-lg p-4 shadow-sm">
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0">
                            <img v-if="rep.photo" :src="rep.photo" :alt="rep.name" class="h-16 w-16 rounded-full object-cover" />
                            <div v-else class="h-16 w-16 rounded-full bg-slate-100 flex items-center justify-center text-slate-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16 14a4 4 0 10-8 0v1h8v-1z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 12a4 4 0 110-8 4 4 0 010 8z"/></svg>
                            </div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 font-serif">{{ rep.role }}</div>
                            <div class="text-md font-semibold font-ser">{{ rep.name }}</div>
                            <div class="text-sm text-slate-500 mt-1">{{ rep.subunidad }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </GuestLayout>
</template>

<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { onMounted, onUnmounted, ref } from 'vue';

// Si tienes una foto propia, coloca el archivo en public/img y actualiza esta ruta
const heroImage = 'https://oti.unap.edu.pe/assets/res/oti-1.jpg';
const titulo = 'Facultad de Ingeniería Mecánica Eléctrica, Electrónica y Sistemas';
const descripcion = '24 años desarrollando soluciones informáticas, tecnológicas y de telecomunicaciones para el personal y oficinas de nuestra primera casa de estudios superiores, ahora de la mano con'
const representantes = ref([
    { id: 1, name: 'Dr. VALERIANO ZENON MAQUERA MARON', role: 'Presidente comité electoral', subunidad: 'Docente Principal D.E. - Facultad de Medicina Veterinaria y Zootecnia', photo: null },
    { id: 2, name: 'Dr. ROBERTO CHAVEZ FLORES', role: 'Miembro del comité electoral', subunidad: 'Docente Principal T.C. - Facultad de Ingeniería de Minas', photo: null },
    { id: 3, name: 'Dra. NOEMI EMPERATRIZ CAYO VELASQUEZ', role: 'Miembro del comité electoral', subunidad: 'Docente Principal T.C. - Facultad de Ciencias Sociales', photo: null },
]);

// Manejo robusto de hashes: scroll con offset y listeners para hashchange/popstate
const SCROLL_OFFSET = 84; // px - ajusta si el header cambia

function scrollToId(id) {
    if (!id) return;
    const el = document.getElementById(id);
    if (!el) return;
    const top = el.getBoundingClientRect().top + window.pageYOffset - SCROLL_OFFSET;
    window.scrollTo({ top, behavior: 'smooth' });
}

function handleHash() {
    const hash = window.location.hash.replace('#', '');
    if (hash) scrollToId(hash);
}

onMounted(() => {
    // Intentar un scroll corto tras montaje (para Inertia/hash-navigation)
    setTimeout(handleHash, 60);

    // Escuchar cambios de hash y navegación del historial
    window.addEventListener('hashchange', handleHash);
    window.addEventListener('popstate', handleHash);
});

onUnmounted(() => {
    window.removeEventListener('hashchange', handleHash);
    window.removeEventListener('popstate', handleHash);
});
</script>