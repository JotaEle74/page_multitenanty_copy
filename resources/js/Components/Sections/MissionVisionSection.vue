<template>
    <div class="max-w-7xl mx-auto px-4 text-center">
        <div class="text-gray-700">
            <h2 class="text-center text-xl sm:text-2xl md:text-3xl font-bold">{{title}}</h2>
            <div class="flex justify-center items-center gap-2 mx-auto">
                <div class="bg-gray-400 w-20 h-1"></div>
                <div class="bg-blue-500 w-20 h-1"></div>
                <div class="bg-gray-400 w-20 h-1"></div>
            </div>
        </div>
        <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div v-for="(item, index) in items" :key="index" class="relative bg-white rounded-xl p-6 sm:p-8 card-shadow overflow-hidden hover:translate-y-1 transition-transform flex flex-col items-center">
                <div class="flex flex-col items-center w-full">
                    <div class="mb-3 flex justify-center">
                        <i :class="item.icon + ' text-4xl sm:text-5xl text-blue-400 inline-block'" />
                    </div>
                    <h2 class="text-gray-700 text-lg sm:text-xl font-bold text-slate-700 mb-1 text-center">{{item.title}}</h2>
                    <div class="mt-2 border-t border-slate-100 w-full"></div>
                    <div class="mt-4 text-sm sm:text-base text-slate-300 space-y-3 text-center">
                        <p v-for="(paragraph, pIndex) in item.paragraphs" :key="pIndex" class="text-gray-700 text-justify">{{ paragraph }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script setup>
    defineProps({
        title: {type: String, default: "Misión y Visión"},
        items: {type: Array, required:true, default:()=>[]}
    })
</script>