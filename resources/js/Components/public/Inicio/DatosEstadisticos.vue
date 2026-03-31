<template>
    <div class="w-full bg-white py-12">
        <div class="max-w-7xl mx-auto py-8 px-4">
            <!-- <h2 class="text-white flex justify-center text-2xl">DATOS ESTADISTI</h2> -->
            <div class="relative">
                <div class="flex gap-6 overflow-x-auto snap-x snap-mandatory p-4 -mx-4">
                    <div v-for="(dato, index) in datos":key="index" class="w-full">
                        <div class="bg-hero text-gray-700 p-6 md:p-8 rounded-lg showdow-xl hover:bg-gray-300
                                    transition duration-300 ease-in-out cursor-pointer flex flex-col justify-between">
                            <div>
                                <i :class="dato.icon"></i>
                            </div>
                            <div class="text-3xl md:text-4xl font-bold tracking-tight leading-none text-gray-700 text-center">{{ dato.number }}</div>
                            <div class="text-lg font-semibold border-b border-white border-opacity-30 pb-2 mb-4 text-center">{{ dato.label}}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script setup>
defineProps({
    datos:{
        type: Array,
        required: true,
        default: ()=>[]
    }
})
</script>