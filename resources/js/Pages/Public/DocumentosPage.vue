<template>
  <EscuelaLayout :slug="slug">
    <section class="w-full py-[56px] mt-4 bg-hero">
        <DocumentosSection 
          title="DOCUMENTOS DISPONIBLES"
          :documentos="documentos"
        />
    </section>
</EscuelaLayout>
</template>

<script setup>
import EscuelaLayout from '@/Layouts/EscuelaLayout.vue';
import DocumentosSection from '@/Components/Sections/DocumentosSection.vue';
import { ref } from 'vue';

defineProps({
  slug: String
});

const documentos = ref([
  {
    id: 1,
    titulo: 'RESOLUCIÓN DE ASAMBLEA UNIVERSITARIO N° 014-2025-AU-UNA',
    descripcion: 'Aprobación del comite electoral.',
    categoria: 'Normativa',
    fecha: '2025-10-20',
    url: '/documentos/resolucion2025.pdf'
  },
  {
    id: 2,
    titulo: 'REGLAMENTO PARA LA ELECCIÓN COMPLEMENTARIA DEL DECANO(A) DE LA FACULTAD DE CIENCIAS DE LA EDUCACIÓN (PERIODO COMPLEMENTARIO 2026-2027)',
    descripcion: 'Reglamento',
    categoria: 'Reglamento',
    fecha: '2025-12-04',
    url: '/documentos/REGLAMENTO DECANO COMPLEMENTARIA.pdf'
  },
  {
    id: 3,
    titulo: 'CRONOGRAMA DE ELECCIÓN COMPLEMENTARIA PARA EL DECANO DE LA FACULTAD DE CIENCIAS DE LA EDUCACIÓN',
    descripcion: 'Cronograma',
    categoria: 'Cronograma',
    fecha: '2025-12-05',
    url: '/documentos/CRONOGRAMA DECANO COMPLEMENTARIA.pdf'
  },
  {
    id: 4,
    titulo: 'PADRON PROVISIONAL DE DOCENTES ORDINARIOS',
    descripcion: 'Padrón Provisional de Docentes Ordinarios',
    categoria: 'Padrón',
    fecha: '2025-12-06',
    url: '/documentos/padron provision docentes-educacion.pdf'
  },
  {
    id: 5,
    titulo: 'PADRON PROVISIONAL DE ESTUDIANTES DE PREGRADO',
    descripcion: 'Padrón Provisional de Estudiantes de Pregrado',
    categoria: 'Padrón',
    fecha: '2025-12-06',
    url: '/documentos/padron provision estudiantes-pregrado.pdf'
  },
  {
    id: 6,
    titulo: 'SOLICITUD DE INSCRIPCIÓN',
    descripcion: '',
    categoria: 'Solicitud',
    fecha: '2025-12-09',
    url: '/documentos/1 solicitud de inscripcion.pdf'
  },
  {
    id: 7,
    titulo: 'DECLARACIÓN JURADA',
    descripcion: '',
    categoria: 'Declaración',
    fecha: '2025-12-09',
    url: '/documentos/2 declaraciones juradas.pdf'
  },
  {
    id: 8,
    titulo: 'ACREDITACIÓN DE PERSONEROS',
    descripcion: '',
    categoria: 'Acreditación',
    fecha: '2025-12-09',
    url: '/documentos/3 acreditacion de personeros.pdf'
  },
  {
    id: 9,
    titulo: 'SOLICITUD DE IMPUGNACIÓN',
    descripcion: '',
    categoria: 'Solicitud',
    fecha: '2025-12-09',
    url: '/documentos/4 solicitud de impugnacion.pdf'
  },
  {
    id: 10,
    titulo: 'PADRON FINAL DOCENTES',
    descripcion: '',
    categoria: 'padron',
    fecha: '2025-12-13',
    url: '/documentos/Padron final docentes-educacion.pdf'
  },
  {
    id: 11,
    titulo: 'PADRON FINAL ESTUDIANTES DE PREGRADO',
    descripcion: '',
    categoria: 'padron',
    fecha: '2025-12-13',
    url: '/documentos/Padron final estudiantes-pregrado.pdf'
  },
  {
    id: 12,
    titulo: 'POSTULANTES CANDIDATOS A DECANO FAC.CS.EDUCACIÓN',
    descripcion: '',
    categoria: 'candidatos',
    fecha: '2025-12-17',
    url: '/documentos/POSTULANTES CANDIDATOS A DECANO FAC. CS. EDUCACION.pdf'
  },
  {
    id: 13,
    titulo: 'LISTA OFICIAL DE CANDICATOS A  DECANO',
    descripcion: '',
    categoria: 'candidatos',
    fecha: '2025-12-20',
    url: '/documentos/LISTA OFICIAL DE CANDICATOS A  DECANO.pdf'
  },
  {
    id: 14,
    titulo: 'LISTA OFICIAL DE CANDICATOS A  DECANO CON NUMERO ASIGNADO',
    descripcion: '',
    categoria: 'candidatos',
    fecha: '2025-12-20',
    url: '/documentos/LISTA OFICIAL DE CANDICATOS A  DECANO CON NUMERO ASIGNADO.pdf'
  },
  {
    id: 15,
    titulo: 'MIEMBROS DE MESA',
    descripcion: 'El dia Lunes 29 de Diciembre de 2025 a las 4:00 pm capacitación de miembro de mesa en el centro de idiomas segundo piso',
    categoria: 'mienbros de mesa',
    fecha: '2025-12-28',
    url: '/documentos/miembros_mesa_publicado.pdf'
  },
  {
    id: 16,
    titulo: 'CAPACITACIÓN DE MIEMBROS DE MESA',
    descripcion: '',
    categoria: 'Capacitación de miembros de mesa',
    fecha: '2025-12-30',
    url: '/documentos/elecciones_complementarias_fce.pdf'
  },
  {
    id: 17,
    titulo: 'Resultado final del proceso de elección complementaria de decano de la Facultad de Ciencias de la Educación 2025-12-30',
    descripcion: '',
    categoria: 'Resultado final del proceso de elecciones',
    fecha: '2025-12-31',
    url: '/documentos/Resultados - Decanos - 2025-12-30-final.pdf'
  },
])
</script>