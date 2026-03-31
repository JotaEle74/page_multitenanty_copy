<template>
  <section class="w-full py-12 px-4 bg-gray-50">
    <div class="max-w-7xl mx-auto">
      <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-6">{{ title }}</h2>
      <div class="overflow-x-auto rounded-lg border border-gray-200 shadow-sm">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-100">
            <tr>
              <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Año</th>
              <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Número de estudiantes matriculados</th>
              <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Número de egresados</th>
              <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Número de graduados</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200 bg-white">
            <tr v-for="(row, index) in rows" :key="index" class="hover:bg-gray-50">
              <td class="px-3 py-2 text-sm text-gray-700">{{ row.year }}</td>
              <td class="px-3 py-2 text-sm text-gray-700">{{ row.matriculados }}</td>
              <td class="px-3 py-2 text-sm text-gray-700">{{ row.egresados }}</td>
              <td class="px-3 py-2 text-sm text-gray-700">{{ row.graduados }}</td>
            </tr>
          </tbody>
        </table>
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
  rows: {
    type: Array,
    required: true,
    default: () => [],
  },
});
</script>