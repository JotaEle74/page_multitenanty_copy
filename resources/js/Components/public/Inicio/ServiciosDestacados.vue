<template>
  <section class="max-w-7xl mx-auto px-4 lg:px-8 -mt-8">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div v-for="(item, idx) in items" :key="idx" class="bg-white rounded-xl border border-slate-100 shadow-sm p-6 flex items-start gap-4">
        <div class="flex items-center justify-center h-12 w-40 bg-hero rounded-xl text-white overflow-hidden">
          <img v-if="item.logo" :src="item.logo" :alt="item.title + ' logo'" class="w-28 object-contain" />
          <svg v-else class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L15 12.75M9.75 7L15 11.25"/></svg>
        </div>
        <div>
          <h3 class="text-sm font-semibold text-gray-900">{{ item.title }}</h3>
          <p class="text-sm text-gray-600 mt-1">{{ item.description }}</p>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
const props = defineProps({
  items: { type: Array, default: () => [
    { title: 'Repositorio institucional', description: 'Accede a repositorios y documentos institucionales', logo: null },
    { title: 'Libro de reclamaciones', description: 'Registra reclamos y quejas de manera formal', logo: null },
    { title: 'Biblioteca digital', description: 'Recursos académicos y bases de datos accesibles', logo: null },
    { title: 'Intranet', description: 'Portal interno para gestión administrativa', logo: null },
    { title: 'OCRI', description: 'Oficina de cooperación y relaciones internacionales', logo: null },
  ] }
})
</script>
