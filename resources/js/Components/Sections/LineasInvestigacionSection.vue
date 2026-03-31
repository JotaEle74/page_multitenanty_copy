<template>
    <div class="max-w-7xl mx-auto px-4 text-center">
        <div class="text-center">
            <h2 class="text-gray-700 text-center text-xl sm:text-2xl md:text-3xl font-bold">{{ titulo }}</h2>
            <div class="flex justify-center items-center gap-2 mx-auto">
                <div class="bg-gray-400 w-20 h-1"></div>
                <div class="bg-blue-500 w-20 h-1"></div>
                <div class="bg-gray-400 w-20 h-1"></div>
            </div>
        </div>
        <div class="mt-8 grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 px-6">
            <div v-for="(item, index) in items" :key="index" class="relative overflow-hidden hover:translate-y-1 transition-transform flex flex-col items-center">
                <div class="rounded-lg bg-hero p-4 h-full">
                    <h3 class="text-gray-200 text-lg font-semibold text-slate-700 mb-4 border-b border-gray-400">{{ item.title }}</h3>
                    <p class="text-gray-700 text-sm line-clamp-4 text-justify">{{ item.description }}</p>
                </div>
            </div>
        </div>
    </div>
</template>
<script setup>
    defineProps({
        titulo: {type: String, defauld: "Lineas de investigación"},
        items: {type: Array, required: true, defauld: ()=>[]},
    })
</script>
