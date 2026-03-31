<template>
  <EscuelaLayout :slug="slug">
    <!-- Publicaciones Section -->
    <section class="py-24 mt-4 bg-hero">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto py-8 max-w-7xl px-4 sm:px-6 lg:px-8" data-aos="fade-up">
          <h1 class="text-3xl md:text-4xl font-bold text-slate-900">Publicaciones</h1>
        </div>
        <div v-if="publicaciones.length > 0">
          <!-- Grid de publicaciones -->
          <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <div
              v-for="publicacion in publicaciones"
              :key="publicacion.id"
              class=""
              data-aos="fade-up"
              data-aos-delay="100"
            >
              <article
                class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden cursor-pointer hover:-translate-y-1 transition-transform duration-300"
                @click="verDetalle(publicacion)"
              >
                <div class="h-52 overflow-hidden relative">
                  <img
                    :src="publicacion.imagen"
                    :alt="publicacion.titulo"
                    class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 hover:scale-105"
                  />
                </div>

                <div class="p-5 space-y-3">
                  <h3 class="text-xl font-semibold text-slate-800">
                    {{ publicacion.titulo }}
                  </h3>
                  <!-- <p class="text-sm text-slate-600 leading-relaxed">
                    {{ publicacion.descripcion }}
                  </p> -->
                  <div class="flex items-center justify-between text-sm text-slate-500">
                    <span v-if="publicacion.fecha" class="flex items-center gap-2">
                      <i class="bi bi-calendar3"></i>
                      {{ formatDate(publicacion.fecha) }}
                    </span>
                  </div>
                </div>
              </article>
            </div>
          </div>
        </div>

        <!-- Empty State -->
        <div v-else class="text-center py-20" data-aos="fade-up">
          <div class="mx-auto mb-6 h-24 w-24 rounded-full bg-slate-100 flex items-center justify-center text-4xl text-slate-400">
            <i class="bi bi-megaphone"></i>
          </div>
          <p class="text-lg font-medium text-slate-600">No hay publicaciones disponibles en este momento.</p>
        </div>
      </div>
    </section>

    <!-- Detalle de publicación (overlay) -->
    <transition name="fade">
      <div
        v-if="publicacionSeleccionada"
        class="fixed inset-0 bg-black/60 z-50 flex items-center justify-center p-4"
        @click.self="cerrarDetalle"
      >
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-5xl overflow-hidden relative" data-aos="zoom-in">
          <button
            class="absolute top-4 right-4 w-9 h-9 bg-black/60 text-white rounded-full flex items-center justify-center hover:bg-black"
            type="button"
            @click="cerrarDetalle"
            aria-label="Cerrar detalle"
          >
            <i class="bi bi-x-lg"></i>
          </button>

          <div class="grid md:grid-cols-2 h-full">
            <div class="relative min-h-[220px] md:min-h-0">
              <img
                :src="publicacionSeleccionada.imagen"
                :alt="publicacionSeleccionada.titulo"
                class="w-full h-full object-cover"
              />
            </div>

            <div class="p-6 md:p-8 flex flex-col gap-4">
              <h2 class="text-2xl md:text-3xl font-bold text-slate-800">
                {{ publicacionSeleccionada.titulo }}
              </h2>
              <div class="flex items-center gap-3 text-sm text-slate-600">
                <i class="bi bi-calendar3"></i>
                <span v-if="publicacionSeleccionada.fecha">{{ formatDate(publicacionSeleccionada.fecha) }}</span>
              </div>
              <p class="text-slate-700 leading-relaxed">
                {{ publicacionSeleccionada.descripcionLarga || publicacionSeleccionada.descripcion }}
              </p>
              <a
                v-if="publicacionSeleccionada.url"
                :href="publicacionSeleccionada.url"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition"
              >
                {{ publicacionSeleccionada.urlLabel || 'Ver documento' }}
              </a>
            </div>
          </div>
        </div>
      </div>
    </transition>
</EscuelaLayout>
</template>

<script setup>
import { ref } from 'vue'
import { publicaciones as publicacionesArr } from '@/Data/publicaciones.js'
import EscuelaLayout from '@/Layouts/EscuelaLayout.vue'

const publicaciones = ref(publicacionesArr)

const publicacionSeleccionada = ref(null)

const verDetalle = (publicacion) => {
  publicacionSeleccionada.value = publicacion
  document.body.style.overflow = 'hidden'
}

const cerrarDetalle = () => {
  publicacionSeleccionada.value = null
  document.body.style.overflow = ''
}

// Formatear fecha
const formatDate = (date) => {
  if (!date) return ''
  const d = new Date(date)
  return d.toLocaleDateString('es-ES', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  })
}
</script>



