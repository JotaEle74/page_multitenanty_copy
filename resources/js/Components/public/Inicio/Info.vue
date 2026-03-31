<template>
    <section class="w-full py-24 mt-4 bg-hero">
        <div class="relative max-w-7xl mx-auto px-4 lg:px-8">
            <div v-for="value in info" class="relative">
                <article class="flex flex-col-reverse md:flex-row items-center justify-between gap-12 lg:gap-20">
                    <div class="relative lg:w-1/2">
                        <div class="text-3xl lg:text-5xl font-extrabold text-gray-900 leading-tight">
                            {{value.title}}
                        </div>
                        <div class="flex items-center justify-center mt-4">
                            <p class="text-justify text-sm">{{value.description}}</p>
                        </div>
                    </div>
                    <div class="overflow-hidden w-full md:w-1/2 lg:max-w-[34rem] shoadow-xl bg-white lg:max-w-[34rem] min-w-[18rem]">
                        <img :src="value.imagen" :alt="value.title" loading="lazy" class="w-full h-auto rounded-xl object-cover"/>
                    </div>
                </article>
            </div>
        </div>
    </section>
</template>
<script setup>
const props=defineProps({
    info: { type: Array }
})
</script>