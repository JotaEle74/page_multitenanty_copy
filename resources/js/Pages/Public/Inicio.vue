<template>
    <GuestLayout>
        <Carrusel />
        <ServiciosDestacados :items="serviciosDestacadosData" />
        <section class="w-full py-12 mt-4 px-4 bg-hero">
          <MissionVisionSection
          title="Nuestros Principios y Objetivos como Institución"
          :items="missionVisionData"
          />
        </section>
        <section>
            <DatosEstadisticos :datos="datos"/>
        </section>
        <section class="w-full py-12 px-4 bg-hero">
          <PlanEstudiosSection titulo="Plan de Estudios y Malla Curricular" :items="planEstudiosData"/>
        </section>
        <section class="w-full py-12 px-4 bg-white">
          <LineasInvestigacionSection titulo="Lineas de investigación" :items="lineasInvestigacionData"/>
        </section>
    </GuestLayout>
</template>
<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import Carrusel from '@/Components/public/Inicio/Carrusel.vue';
import DatosEstadisticos from '@/Components/public/Inicio/DatosEstadisticos.vue';
import ServiciosDestacados from '@/Components/public/Inicio/ServiciosDestacados.vue';
import MissionVisionSection from '@/Components/Sections/MissionVisionSection.vue';
import PlanEstudiosSection from '@/Components/Sections/PlanEstudiosSection.vue';
import LineasInvestigacionSection from '@/Components/Sections/LineasInvestigacionSection.vue';

const datos = [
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
];

const missionVisionData=[
  {
    icon: "bi bi-compass",
    title: "Misión",
    paragraphs: [
      "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.",
      "Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.",
      "Curabitur pretium tincidunt lacus. Nulla gravida orci a odio. Nullam varius, turpis et commodo pharetra, est eros bibendum elit, nec luctus magna felis sollicitudin mauris.",
    ]
  },
  {
    icon: "bi bi-eye",
    title: "Visión",
    paragraphs: [
      "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam in dui mauris. Vivamus hendrerit arcu sed erat molestie vehicula. Sed auctor neque eu tellus rhoncus ut eleifend nibh porttitor. Ut in nulla enim.",
      "Phasellus molestie magna non est bibendum non venenatis nisl tempor. Suspendisse dictum feugiat nisl ut dapibus. Mauris iaculis porttitor posuere. Praesent id metus massa, ut blandit odio.",
      "Proin quis tortor orci. Etiam at risus et justo dignissim congue. Donec congue lacinia dui, a porttitor lectus condimentum laoreet. Nunc eu ullamcorper orci.",
    ],
  },
]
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
const lineasInvestigacionData = [
  {
    icon: "bi bi-code-slash",
    title: "Desarrollo de Software",
    description:
      "Diseño e implementación de soluciones tecnológicas innovadoras con enfoque en calidad y eficiencia.",
  },
  {
    icon: "bi bi-cpu",
    title: "Modelos Estadísticos y Algoritmos Computacionales",
    description:
      "Investigación en algoritmos avanzados y técnicas de modelado para análisis predictivo y toma de decisiones basada en datos.",
  },
  {
    icon: "bi bi-diagram-3",
    title: "Redes y Comunicaciones",
    description:
      "Desarrollo e implementación de infraestructuras de redes eficientes y seguras para entornos empresariales y académicos.",
  },
  {
    icon: "bi bi-database",
    title: "Bases de Datos y Analítica",
    description:
      "Investigación en gestión eficiente de datos, sistemas de información y tecnologías emergentes para el análisis y visualización de grandes volúmenes de información.",
  },
];

const serviciosDestacadosData = [
  { title: 'Repositorio institucional', description: 'Accede a repositorios y documentos institucionales', logo: 'https://repositorio.unap.edu.pe/assets/images/unap-logo.svg' },
  { title: 'Libro de reclamaciones', description: 'Registra reclamos y quejas de manera formal', logo: 'https://oti.unap.edu.pe/recursos/oti-ofic.png' },
  { title: 'Biblioteca digital', description: 'Recursos académicos y bases de datos accesibles', logo: 'https://oti.unap.edu.pe/recursos/oti-ofic.png' },
  { title: 'Intranet', description: 'Portal interno para gestión administrativa', logo: null },
  { title: 'OCRI', description: 'Oficina de cooperación y relaciones internacionales', logo: null },
];
</script>