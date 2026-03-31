<template>
    <div class="max-w-7xl mx-auto px-4 text-center">
        <div class="">
            <h2 class="text-gray-600 text-center text-xl sm:text-2xl md:text-3xl font-bold">{{ titulo }}</h2>
            <div class="flex justify-center items-center gap-2 mx-auto">
                <div class="bg-gray-400 w-20 h-1"></div>
                <div class="bg-blue-500 w-20 h-1"></div>
                <div class="bg-gray-400 w-20 h-1"></div>
            </div>
        </div>
        <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div v-for="(item, index) in items" :key="index" class="relative bg-white rounded-xl p-6 sm:p-8 card-shadow overflow-hidden hover:translate-y-1 transition-transform flex flex-col items-center">
                <div class="flex flex-col w-full">
                    <h2 class="text-gray-700 tex-lg font-bold text-slate-700 mb-1 flex">{{item.titulo}}</h2>
                    <div class="mt-2 border-t border-slate-100 flex"></div>
                        <div class="mt-4 text-sm sm:text-base text-slate-300 space-y-3 text-center">
                            <p class="text-gray-700 text-justify">{{ item.contenido }}</p>
                        </div>
                        <div class="mt-4">
                            <PrimaryButton>{{ item.urltitle }}</PrimaryButton>
                        </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script setup>
    import PrimaryButton from '@/Components/PrimaryButton.vue';
    defineProps({
        titulo: {type: String, defauld: "Plan de Estudios y Malla Curricular"},
        items: {type: Array, required: true, defauld: ()=>[]}
    })
</script>