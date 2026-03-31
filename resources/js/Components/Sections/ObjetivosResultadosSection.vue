<template>
  <section class="w-full py-12 px-4 bg-white">
    <div class="max-w-7xl mx-auto">
      <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-8">{{ title }}</h2>

      <div v-for="(section, sectionIndex) in sections" :key="sectionIndex" class="mb-12">
        <h3 class="text-xl md:text-2xl font-semibold text-gray-800 mb-6">{{ section.title }}</h3>
        <div class="space-y-6">
          <div v-for="(item, itemIndex) in section.items" :key="itemIndex" class="bg-gray-50 p-6 rounded-lg border-l-4 border-primary">
            <h4 class="text-lg font-semibold text-gray-900 mb-3">{{ item.code }}: {{ item.title }}</h4>
            <p class="text-gray-700 leading-relaxed">{{ item.description }}</p>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { defineProps } from 'vue';

const props = defineProps({
  title: {
    type: String,
    required: true,
  },
  sections: {
    type: Array,
    required: true,
    default: () => [],
  },
});
</script>