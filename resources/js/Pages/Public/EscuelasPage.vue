<template>
    <EscuelaLayout :slug="slug">
        <Info :info="info"/>        <ServiciosDestacados :items="serviciosDestacadosData"/>
        <section class="w-full py-12 mt-4 px-4 bg-hero">
            <MissionVisionSection
            :items="missionVisionData"/>
        </section>
        <CifrasSection
          title="ESCUELA PROFESIONAL DE ARQUITECTURA Y URBANISMO EN CIFRAS"
          :rows="cifrasData"
        />
        <section>
            <DatosEstadisticos :datos="datos" />
        </section>
        <section class="w-full py-12 px-4 bg-hero">
          <PlanEstudiosSection titulo="Plan de Estudios y Malla Curricular" :items="planEstudiosData"/>
        </section>
    </EscuelaLayout>
</template>

<script setup >
import DatosEstadisticos from '@/Components/public/Inicio/DatosEstadisticos.vue';
import Info from '@/Components/public/Inicio/Info.vue';
import ServiciosDestacados from '@/Components/public/Inicio/ServiciosDestacados.vue';
import MissionVisionSection from '@/Components/Sections/MissionVisionSection.vue';
import PlanEstudiosSection from '@/Components/Sections/PlanEstudiosSection.vue';
import CifrasSection from '@/Components/public/Inicio/CifrasSection.vue';
import EscuelaLayout from '@/Layouts/EscuelaLayout.vue';
import { ref } from 'vue';

defineProps({
  slug: String
});
const info=ref([
    { id: 1, title: 'PRESENTACIÓN', description: 'La Escuela Profesional de Arquitectura y Urbanismo forma parte de la Facultad de Ingeniería Civil y Arquitectura. Fue creada como carrera profesional en el año 1991, por acuerdo del Consejo Universitario el 28 de enero de 1991 y autorizada con Resolución Rectoral N° 0214-91-R-UNA del 15 de febrero de 1991.', imagen: 'https://comiteelectoral.unap.edu.pe/img/notis/comiteelectoral.jpg' }
]);

const serviciosDestacadosData = [
  { title: 'Repositorio institucional', description: 'Accede a repositorios y documentos institucionales', logo: 'https://repositorio.unap.edu.pe/assets/images/unap-logo.svg' },
  { title: 'Libro de reclamaciones', description: 'Registra reclamos y quejas de manera formal', logo: 'https://oti.unap.edu.pe/recursos/oti-ofic.png' },
  { title: 'Biblioteca digital', description: 'Recursos académicos y bases de datos accesibles', logo: 'https://oti.unap.edu.pe/recursos/oti-ofic.png' },
  { title: 'Intranet', description: 'Portal interno para gestión administrativa', logo: null },
  { title: 'OCRI', description: 'Oficina de cooperación y relaciones internacionales', logo: null },
];

const missionVisionData=ref([
  {
    icon: "bi bi-compass",
    title: "Misión",
    paragraphs: [
      "Somos una Escuela profesional, formando profesionales altamente calificados en el campo de la arquitectura y el urbanismo dedicados a crear medios preparados con ética  y responsabilidad para el desarrollo sostenible y físico, donde crecen y viven las poblaciones según evidencia científica en armonía con las leyes naturales y socioculturales.",
      ]
  },
  {
    icon: "bi bi-eye",
    title: "Visión",
    paragraphs: [
        "La escuela Profesional de Arquitectura y Urbanismo, líder en la formación de arquitectos profesionales, con excelencia académica e investigativa, acreditada y reconocida  a nivel nacional por la sociedad, pioneros en los procesos de transformación del espacio, en sus diversas escalas, valorando con ética y responsabilidad las expresiones socioculturales en el entorno del desarrollo sostenible."
    ],
  },
]);
const datos = ref([
  {
    icon: "bi bi-person-workspace",
    number: "1,500",
    label: "Estudiantes",
  },
  {
    icon: "bi bi-people-fill",
    number: "47",
    label: "Docentes",
  },
  {
    icon: "bi bi-easel2",
    number: "40",
    label: "Docentes Investigadores",
  },
  {
    icon: "bi bi-journal-text",
    number: "450",
    label: "Tesis Sustentadas",
  },
]);
const planEstudiosData = [
  {
    titulo: "Pregrado",
    contenido:
      "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.",
    urltitle: "Ver Malla Curricular",
    url: "/pregrado",
  },
  {
    titulo: "Posgrado",
    contenido:
      "Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.",
    urltitle: "Ver Plan de estudios",
    url: "/posgrado",
  },
];

const cifrasData = [
  { year: 2025, matriculados: 1104, egresados: 45, graduados: 107 },
  { year: 2024, matriculados: 989, egresados: 43, graduados: 102 },
  { year: 2023, matriculados: 912, egresados: 109, graduados: 115 },
  { year: 2022, matriculados: 989, egresados: 93, graduados: 100 },
  { year: 2021, matriculados: 1004, egresados: 118, graduados: 100 },
];
</script>