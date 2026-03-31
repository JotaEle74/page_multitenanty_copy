<template>
    <section aria-label="Próximos cursos" class="lg:py-36 py-24 bg-hero">
        <section class="relative mb-0">
            <div class="relative max-w-7xl mx-auto px-4 lg:px-8">
                <div ref="carouselContainer" class="overflow-hidden relative">
                    <div ref="carouselWrapper" :style="{ transform: `translateX(-${currentIndex * 100}%)` }" class=     "flex transition-transform duration-300 ease-in-out">
                        <div v-for="(curso, index) in cursos" :key="index" class="w-full flex-shrink-0 px-4">
                            <div class="wrapper max-w-7xl mx-auto">
                                <article class="flex flex-col-reverse lg:flex-row items-center justify-between gap-12 lg:gap-20">
                                    <div class="relative lg:w-1/2 px-4 lg:px-0 text-center lg:text-left min-h-[18rem]">
                                        <div class="leading-headline font-semibold rounded-full px-4 -top-5 -translate-y-5 lg:absolute mx-auto w-max text-sm lg:text-base bg-primary text-white">
                                            <span class="relative">INFORMACIÓN IMPORTANTE</span>
                                        </div>
                                        <div class="mt-4 lg:mt-0">
                                            <a href="curso.url" class="block">
                                                <h1 class="text-3xl lg:text-5xl font-extrabold text-gray-900 leading-tight">
                                                    {{ curso.titulo }}
                                                </h1>
                                            </a>
                                            <p class="text-gray-700 mb-4 mt-4 text-base lg:text-lg max-w-2xl">{{ curso.descripcion }}</p>
                                            <div class="flex items-center gap-3 justify-center lg:justify-start mt-4">
                                                <a :href="curso.url" class="inline-block">
                                                    <button class="rounded-full bg-primary text-white px-5 py-2 text-sm font-medium hover:bg-primary-600">Intro OTI</button>
                                                </a>
                                                <a :href="curso.url" class="inline-block">
                                                    <button class="rounded-full border border-gray-300 text-gray-700 px-4 py-2 text-sm hover:bg-gray-50">Tutorial Firma Digital</button>
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="rounded-xl overflow-hidden w-full lg:w-1/2 lg:max-w-[34rem] shadow-xl bg-white">
                                        <a :href="curso.url" class="block">
                                            <img :src="curso.imagen" :alt="curso.titulo" loading="lazy" class="w-full h-auto rounded-xl object-cover"/>
                                        </a>
                                    </div>
                                </article>
                            </div>
                        </div>
                    </div>
                </div>
                <button v-if="cursos.length>1" aria-label="Anterior" @click="prevSlide" @mouseenter="stopAutoplay" @mouseleave="startAutoplay"
                class="swiper-button-prev absolute left-2 lg:-left-16 top-1/2 -translate-y-1/2 z-20 w-12 h-12 lg:w-14 lg:h-14 flex items-center justify-center bg-gray-200 hover:bg-white/30 backdrop-blur-sm rounded-full transition-all shadow-lg hover:scale-110">
                    <svg class="w-6 h-6 lg:w-7 lg:h-7 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>
                <button v-if="cursos.length>1" aria-label="Siguiente"  @click="nextSlide" @mouseenter="stopAutoplay" @mouseleave="startAutoplay"
                class="swiper-button-next absolute right-2 lg:-right-16 top-1/2 -translate-y-1/2 z-20 w-12 h-12 lg:w-14 lg:h-14 flex items-center justify-center bg-gray-200 hover:bg-white/30 backdrop-blur-sm rounded-full transition-all shadow-lg hover:scale-110">
                    <svg class="w-6 h-6 lg:w-7 lg:h-7 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>
        </section>
    </section>
</template>
<script setup>
import { ref, onMounted } from 'vue';
const props=defineProps({
    cursos:{
        type: Array,
        default:()=>[
            {
                titulo: 'curso de Notion',
                descripcion:'Aprende a organizar tu información con páginas, bases de datos y vistas personalizadas en Notion',
                imagen: 'https://edteam-media.s3.amazonaws.com/courses/big/87a4ecb8-c5f8-4bcd-a4f5-63607e3b9353.png',
                url: '/cursos/notion',
                countdown: null
            },
            {
                titulo: 'Noticion 2',
                descripcion: "Automatiza llamadas y agenda citas con IA usando Retell AI, n8n y Eleven Labs.",
                imagen: 'https://edteam-media.s3.amazonaws.com/courses/big/b71f4ad6-fb36-453c-9f56-d9342b25bcfa.png',
                url: '/cursos/agentes-n8n',
                countdown: null
            }
        ]
    }
})
const currentIndex=ref(0)
const carouselContainer=ref(null)
const carouselWrapper=ref(null)
let autoplayInterval=null
const nextSlide=()=>{
    currentIndex.value=(currentIndex.value+1)%props.cursos.length;
}
const prevSlide=()=>{
    currentIndex.value=currentIndex.value===0 ? props.cursos.length-1 : currentIndex.value-1;
}
const startAutoplay=()=>{
    if(props.cursos.length>1){
        autoplayInterval=setInterval(()=>{
            nextSlide();
        }, 4000);
    }
}
const stopAutoplay = () => {
    if (autoplayInterval) {
        clearInterval(autoplayInterval);
        autoplayInterval = null;
    }
};
onMounted(()=>{
    if(props.cursos.length>1){
        startAutoplay();
    }
})
</script>
<style scoped>
.h1 {
    font-size: 2.5rem;
    line-height: 1.2;
}
@media (max-width: 1024px) {
    .h1{
        font-size: 1.875rem;
    }
}
</style>