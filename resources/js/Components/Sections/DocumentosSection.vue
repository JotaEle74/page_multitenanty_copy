<template>
  <section class="w-full py-12 px-4 bg-hero">
    <div class="max-w-7xl mx-auto">
      <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-8">{{ title }}</h2>

      <!-- Filtros por categoría -->
      <!-- <div v-if="categorias.length > 0" class="mb-8 flex flex-wrap gap-2">
        <button
          @click="selectedCategoria = null"
          :class="[
            'px-4 py-2 rounded-full text-sm font-medium transition',
            !selectedCategoria
              ? 'bg-primary text-white'
              : 'bg-gray-200 text-gray-700 hover:bg-gray-300'
          ]"
        >
          Todos
        </button>
        <button
          v-for="categoria in categorias"
          :key="categoria"
          @click="selectedCategoria = categoria"
          :class="[
            'px-4 py-2 rounded-full text-sm font-medium transition',
            selectedCategoria === categoria
              ? 'bg-primary text-white'
              : 'bg-gray-200 text-gray-700 hover:bg-gray-300'
          ]"
        >
          {{ categoria }}
        </button>
      </div> -->

      <!-- Lista de documentos -->
      <div v-if="documentosFiltrados.length > 0" class="space-y-4">
        <div
          v-for="documento in documentosFiltrados"
          :key="documento.id"
          class="flex items-center gap-4 p-6 bg-white border rounded-lg hover:shadow-lg hover:border-[#457AAD] transition group cursor-pointer"
        >
          <!-- Icono del documento -->
          <div class="flex-shrink-0">
            <div class="w-12 h-12 bg-[#457AAD] rounded-lg flex items-center justify-center text-white group-hover:bg-gray-400 transition">
              <i :class="getFileIcon(documento.url)" class="text-xl"></i>
            </div>
          </div>

          <!-- Contenido del documento -->
          <a
            :href="documento.url"
            target="_blank"
            rel="noopener noreferrer"
            class="flex-grow hover:text-[#457AAD] transition"
          >
            <h3 class="text-lg font-semibold text-gray-900 hover:text-[#457AAD] transition">
              {{ documento.titulo }}
            </h3>
            <p v-if="documento.descripcion" class="text-sm text-gray-600 mt-1">
              {{ documento.descripcion }}
            </p>
            <div class="flex items-center gap-3 mt-3">
              <span v-if="documento.categoria" class="inline-block px-3 py-1 bg-blue-100 text-blue-700 text-xs font-medium rounded-full uppercase">
                {{ documento.categoria }}
              </span>
              <span v-if="documento.fecha" class="text-xs text-gray-500 flex items-center gap-1">
                <i class="bi bi-calendar3"></i>
                {{ formatDate(documento.fecha) }}
              </span>
            </div>
          </a>

          <!-- Botón de descarga -->
          <div class="flex-shrink-0">
            <button
              @click.stop="downloadFile(documento.url, documento.titulo)"
              class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-100 group-hover:bg-[#457AAD] group-hover:text-white transition focus:outline-none focus:ring-2 focus:ring-[#457AAD] focus:ring-offset-2"
              title="Descargar archivo"
            >
              <i class="bi bi-download text-lg"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Estado vacío -->
      <div v-else class="text-center py-12">
        <i class="bi bi-file-earmark-text text-gray-400 text-5xl block mb-4"></i>
        <p class="text-gray-500">No hay documentos disponibles en esta categoría.</p>
      </div>
    </div>
  </section>
</template>

<script setup>
import { defineProps, ref, computed } from 'vue';

const props = defineProps({
  title: {
    type: String,
    required: true,
  },
  documentos: {
    type: Array,
    required: true,
    default: () => [],
  },
});

const selectedCategoria = ref(null);

const categorias = computed(() => {
  const cats = props.documentos
    .map(doc => doc.categoria)
    .filter(cat => cat);
  return [...new Set(cats)].sort();
});

const documentosFiltrados = computed(() => {
  if (!selectedCategoria.value) {
    return props.documentos;
  }
  return props.documentos.filter(doc => doc.categoria === selectedCategoria.value);
});

const getFileIcon = (url) => {
  if (!url) return 'bi bi-file-earmark';
  const extension = url.split('.').pop()?.toLowerCase();

  switch (extension) {
    case 'pdf':
      return 'bi bi-file-earmark-pdf-fill';
    case 'doc':
    case 'docx':
      return 'bi bi-file-earmark-word-fill';
    case 'xls':
    case 'xlsx':
      return 'bi bi-file-earmark-excel-fill';
    case 'ppt':
    case 'pptx':
      return 'bi bi-file-earmark-ppt-fill';
    case 'zip':
    case 'rar':
    case '7z':
      return 'bi bi-file-earmark-zip-fill';
    default:
      return 'bi bi-file-earmark';
  }
};

const formatDate = (date) => {
  if (!date) return '';
  const d = new Date(date);
  return d.toLocaleDateString('es-ES', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  });
};

const downloadFile = (url, filename) => {
  // Crear un enlace temporal para la descarga
  const link = document.createElement('a');
  link.href = url;
  link.download = filename || 'documento';
  link.target = '_blank';

  // Agregar atributos para forzar descarga
  link.setAttribute('download', '');
  link.setAttribute('rel', 'noopener noreferrer');

  // Simular clic
  document.body.appendChild(link);
  link.click();
  document.body.removeChild(link);
};
</script>