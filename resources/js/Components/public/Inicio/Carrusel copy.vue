<template>
    <section 
        aria-label="Próximos cursos" 
        class="lg:py-36 py-24 bg-neutral-900"
    >
        <section class="relative mb-0">
            <div class="relative max-w-7xl mx-auto px-4 lg:px-8">
                <!-- Carrusel Container -->
                <div 
                    ref="carouselContainer"
                    class="overflow-hidden relative"
                >
                    <div 
                        ref="carouselWrapper"
                        class="flex transition-transform duration-300 ease-in-out"
                        :style="{ transform: `translateX(-${currentIndex * 100}%)` }"
                    >
                        <!-- Slides -->
                        <div 
                            v-for="(curso, index) in cursos" 
                            :key="index"
                            class="w-full flex-shrink-0 px-4"
                        >
                            <div class="wrapper max-w-7xl mx-auto">
                                <article class="flex flex-col-reverse lg:flex-row items-center justify-between gap-16">
                                    <!-- Descripción -->
                                    <div 
                                        class="relative lg:w-1/2 px-4 lg:px-0 text-center lg:text-left min-h-[15rem]"
                                    >
                                        <div 
                                            class="leading-headline font-bold rounded-l-md px-4 -top-5 -translate-y-5 lg:absolute mx-auto w-max text-sm lg:text-base bg-green-500 text-white"
                                        >
                                            <span class="relative">Próximo curso</span>
                                        </div>
                                        <div>
                                            <a :href="curso.url" class="block">
                                                <h3 class="h1 font-sans font-bold text-white leading-snug mb-3.5 text-2xl lg:text-4xl">
                                                    {{ curso.titulo }}
                                                </h3>
                                            </a>
                                            <p class="text-white/60 text-sm lg:text-base leading-relaxed mb-3.5">
                                                {{ curso.fecha }}
                                            </p>
                                            <p class="text-white mb-2 text-base lg:text-lg">
                                                {{ curso.descripcion }}
                                                <a 
                                                    :href="curso.url" 
                                                    class="block mt-2 text-blue-400 hover:text-blue-300 transition-colors"
                                                >
                                                    Más detalles.
                                                </a>
                                            </p>
                                        </div>
                                        <!-- Countdown (opcional, solo para algunos cursos) -->
                                        <div 
                                            v-if="curso.countdown"
                                            class="flex flex-col lg:flex-row justify-center lg:justify-start lg:items-center gap-1 lg:gap-4 flex-wrap mt-4"
                                        >
                                            <span class="text-white/80 text-sm">Comenzamos en:</span>
                                            <div class="flex gap-2 lg:gap-4">
                                                <div class="flex flex-col items-center">
                                                    <span class="text-white text-xl font-bold">{{ curso.countdown.dias }}</span>
                                                    <span class="text-white/60 text-xs">Días</span>
                                                </div>
                                                <div class="flex flex-col items-center">
                                                    <span class="text-white text-xl font-bold">{{ curso.countdown.horas }}</span>
                                                    <span class="text-white/60 text-xs">Horas</span>
                                                </div>
                                                <div class="flex flex-col items-center">
                                                    <span class="text-white text-xl font-bold">{{ curso.countdown.minutos }}</span>
                                                    <span class="text-white/60 text-xs">Minutos</span>
                                                </div>
                                                <div class="flex flex-col items-center">
                                                    <span class="text-white text-xl font-bold">{{ curso.countdown.segundos }}</span>
                                                    <span class="text-white/60 text-xs">Segundos</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Imagen del curso -->
                                    <div class="rounded-xl overflow-hidden max-w-[20rem] lg:max-w-none w-full lg:w-auto">
                                        <a :href="curso.url" class="block">
                                            <img 
                                                :alt="curso.titulo" 
                                                :src="curso.imagen" 
                                                loading="lazy"
                                                class="w-full h-auto rounded-xl"
                                            />
                                        </a>
                                    </div>
                                </article>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Botones de navegación -->
                <button
                    v-if="cursos.length > 1"
                    @click="prevSlide"
                    @mouseenter="stopAutoplay"
                    @mouseleave="startAutoplay"
                    class="swiper-button-prev absolute left-2 lg:-left-16 top-1/2 -translate-y-1/2 z-20 w-12 h-12 lg:w-14 lg:h-14 flex items-center justify-center bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-full transition-all shadow-lg hover:scale-110"
                    aria-label="Anterior"
                >
                    <svg 
                        class="w-6 h-6 lg:w-7 lg:h-7 text-white" 
                        fill="none" 
                        stroke="currentColor" 
                        viewBox="0 0 24 24"
                    >
                        <path 
                            stroke-linecap="round" 
                            stroke-linejoin="round" 
                            stroke-width="2.5" 
                            d="M15 19l-7-7 7-7"
                        />
                    </svg>
                </button>
                
                <button
                    v-if="cursos.length > 1"
                    @click="nextSlide"
                    @mouseenter="stopAutoplay"
                    @mouseleave="startAutoplay"
                    class="swiper-button-next absolute right-2 lg:-right-16 top-1/2 -translate-y-1/2 z-20 w-12 h-12 lg:w-14 lg:h-14 flex items-center justify-center bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-full transition-all shadow-lg hover:scale-110"
                    aria-label="Siguiente"
                >
                    <svg 
                        class="w-6 h-6 lg:w-7 lg:h-7 text-white" 
                        fill="none" 
                        stroke="currentColor" 
                        viewBox="0 0 24 24"
                    >
                        <path 
                            stroke-linecap="round" 
                            stroke-linejoin="round" 
                            stroke-width="2.5" 
                            d="M9 5l7 7-7 7"
                        />
                    </svg>
                </button>
            </div>
        </section>
    </section>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';

const props = defineProps({
    cursos: {
        type: Array,
        default: () => [
            {
                titulo: 'Notion desde cero con IA',
                fecha: 'Disponible desde el viernes 14 de noviembre',
                descripcion: 'Aprende a organizar tu información con páginas, bases de datos y vistas personalizadas en Notion',
                imagen: 'https://edteam-media.s3.amazonaws.com/courses/big/87a4ecb8-c5f8-4bcd-a4f5-63607e3b9353.png',
                url: '/cursos/notion',
                countdown: null
            },
            {
                titulo: 'Crea agentes de voz con n8n',
                fecha: 'Disponible desde el jueves 04 de diciembre',
                descripcion: 'Automatiza llamadas y agenda citas con IA usando Retell AI, n8n y Eleven Labs.',
                imagen: 'https://edteam-media.s3.amazonaws.com/courses/big/b71f4ad6-fb36-453c-9f56-d9342b25bcfa.png',
                url: '/cursos/agentes-n8n',
                countdown: {
                    dias: '00',
                    horas: '23',
                    minutos: '20',
                    segundos: '33'
                }
            },
            {
                titulo: 'Desarrollo full stack con IA',
                fecha: 'Disponible desde el viernes 14 de noviembre',
                descripcion: 'Aprende a crear un SaaS completo con Next.js, Supabase e IA desde la idea hasta el despliegue en producción.',
                imagen: 'https://edteam-media.s3.amazonaws.com/courses/big/f57dc235-48f3-4c9a-a128-b16d2d61e50d.png',
                url: '/cursos/fullstack-ia',
                countdown: null
            },
            {
                titulo: 'Claude Code',
                fecha: 'Disponible desde el viernes 14 de noviembre',
                descripcion: 'Optimiza tu flujo de desarrollo: configura Claude Code, crea comandos a tu medida y conéctalo a tus herramientas con MCP.',
                imagen: 'https://edteam-media.s3.amazonaws.com/courses/big/c598aa9b-f894-41f9-bf1e-09e3d022bf14.png',
                url: '/cursos/claude-code',
                countdown: null
            },
            {
                titulo: 'Ingeniería de datos para programadores',
                fecha: 'Disponible desde el viernes 14 de noviembre',
                descripcion: 'Aprende cómo trabajan los ingenieros de datos creando pipelines automatizados y preparando bases de datos listas para el análisis.',
                imagen: 'https://edteam-media.s3.amazonaws.com/courses/big/004f479a-8e91-4f85-aafd-196324973549.png',
                url: '/cursos/data-engineering',
                countdown: null
            }
        ]
    }
});

const currentIndex = ref(0);
const carouselContainer = ref(null);
const carouselWrapper = ref(null);
let autoplayInterval = null;

const nextSlide = () => {
    currentIndex.value = (currentIndex.value + 1) % props.cursos.length;
};

const prevSlide = () => {
    currentIndex.value = currentIndex.value === 0 ? props.cursos.length - 1 : currentIndex.value - 1;
};

const startAutoplay = () => {
    if (props.cursos.length > 1) {
        stopAutoplay(); // Limpiar cualquier intervalo existente
        autoplayInterval = setInterval(() => {
            nextSlide();
        }, 5000); // Cambia cada 5 segundos
    }
};

const stopAutoplay = () => {
    if (autoplayInterval) {
        clearInterval(autoplayInterval);
        autoplayInterval = null;
    }
};

onMounted(() => {
    if (props.cursos.length > 1) {
        startAutoplay();
    }
});

onUnmounted(() => {
    stopAutoplay();
});
</script>

<style scoped>
/* Estilos adicionales si son necesarios */
.h1 {
    font-size: 2.5rem;
    line-height: 1.2;
}

@media (max-width: 1024px) {
    .h1 {
        font-size: 1.875rem;
    }
}
</style>

