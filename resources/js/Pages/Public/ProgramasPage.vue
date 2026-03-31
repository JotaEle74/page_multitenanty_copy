<template>
    <EscuelaLayout>
        <Info :info="info"/>
        <div class="py-6"></div>
        <MissionVisionSection 
            title="Perfiles del Programa de Arquitectura y Urbanismo"
            :items="perfilesData"/>
        <div class="py-6"></div>
        <section class="max-w-7xl mx-auto lg:px-8 mt-8">
            <ObjetivosResultadosSection
              title="OBJETIVOS EDUCACIONALES Y RESULTADOS DEL ESTUDIANTE DEL PROGRAMA DE ARQUITECTURA Y URBANISMO"
              :sections="objetivosResultadosData"
            />
        </section>
        <CifrasSection
          title="ESCUELA PROFESIONAL DE ARQUITECTURA Y URBANISMO EN CIFRAS"
          :rows="cifrasData"
        />
    </EscuelaLayout>
</template>
<script setup>
import CifrasSection from '@/Components/public/Inicio/CifrasSection.vue';
import Info from '@/Components/public/Inicio/Info.vue';
import MissionVisionSection from '@/Components/Sections/MissionVisionSection.vue';
import ObjetivosResultadosSection from '@/Components/Sections/ObjetivosResultadosSection.vue';
import PlanEstudiosSection from '@/Components/Sections/PlanEstudiosSection.vue';
import EscuelaLayout from '@/Layouts/EscuelaLayout.vue';
import { ref } from 'vue';

const info=ref([
    { id: 1, title: 'PRESENTACIÓN', description: 'La Escuela Profesional de Arquitectura y Urbanismo forma parte de la Facultad de Ingeniería Civil y Arquitectura. Fue creada como carrera profesional en el año 1991, por acuerdo del Consejo Universitario el 28 de enero de 1991 y autorizada con Resolución Rectoral N° 0214-91-R-UNA del 15 de febrero de 1991.', imagen: 'https://comiteelectoral.unap.edu.pe/img/notis/comiteelectoral.jpg' }
]);

const perfilesData=[
  {
    icon: "bi bi-compass",
    title: "Perfil del Egresado",
    paragraphs: [
      "Utiliza el lenguaje para comprender, argumentar y producir textos académicos en contextos comunicativos interculturales.",
      "Fundamenta las racionalidades y las teorías del conocimiento científico para la investigación y la comprensión de la realidad con ética, pensamiento crítico reflexivo en contextos académicos y socioculturales.",
      "Resuelve problemas contextualizados haciendo uso de las ciencias básicas permitiendo el desarrollo autónomo del estudiante con criterio objetivo y juicios lógicos de valor.",
      "Desarrolla emprendimiento creativo vinculado a su proyecto de vida, orientado a la construcción del tejido social cultural y sociolaboral.",
      "Explica las relaciones entre los elementos sociales y naturales para la preservación de la vida, valorando la identidad e interculturalidad en un mundo diversificado."
    ]
  },
  {
    icon: "bi bi-eye",
    title: "Perfil del Ingresante",
    paragraphs: [
      "En la UNA-Puno articulamos con lo previsto en la educación pública del país y asumimos el perfil de egreso previsto en el Currículo Nacional, como el perfil del ingresante, que son los siguientes logros del estudiante egresado de Educación Básica Regular:",
      "Se reconoce como persona valiosa y se identifica con su cultura en diferentes contextos.",
      "Propicia la vida en democracia a partir del reconocimiento de sus derechos y deberes y de la comprensión de los procesos históricos y sociales de nuestro país y del mundo.",
      "Practica una vida activa y saludable para su bienestar, cuida su cuerpo e interactúa respetuosamente en la práctica de distintas actividades físicas, cotidianas o deportivas.",
      "Aprecia manifestaciones artístico-culturales para comprender el aporte del arte a la cultura y a la sociedad, y crea proyectos artísticos utilizando los diversos lenguajes del arte para comunicar sus ideas a otros.",
      "Comunica en su lengua materna, en castellano como segunda lengua en inglés como lengua extranjera de manera asertiva y responsable para interactuar con otras personas en diversos contextos y con distintos propósitos.",
      "Indaga y comprende el mundo natural y artificial utilizando conocimientos científicos en diálogo con saberes locales para mejorar la calidad de vida y cuidando la naturaleza.",
      "El estudiante interpreta la realidad y toma decisiones a partir de conocimientos matemáticos que aporten a su contexto.",
      "Gestiona proyectos de emprendimiento económico o social de manera ética, que le permiten articularse con el mundo del trabajo y con el desarrollo social, económico y ambiental del entorno.",
      "Aprovecha responsablemente las tecnologías de la información y de la comunicación",
      "(TIC) para interactuar con la información, gestionar su comunicación y aprendizaje.",
      "Desarrolla procesos autónomos de aprendizaje en forma permanente para la mejora continua de su proceso de aprendizaje y de sus resultados.",
      "Comprende y aprecia la dimensión espiritual y religiosa en la vida de las personas y de las sociedades.",
    ],
  },
]

const objetivosResultadosData = [
  {
    title: "OBJETIVOS EDUCACIONALES DEL PROGRAMA DE ARQUITECTURA Y URBANISMO",
    items: [
      {
        code: "OEP1",
        title: "",
        description: "Diseña y planifica proyectos a escala territorial, urbana y arquitectónica innovadores, que garanticen condiciones de habitabilidad para el ser humano y desarrolla soluciones en base a contenidos físico-espaciales, socio-culturales, estéticos, tecnológicos, ecológicos y sostenibles."
      },
      {
        code: "OEP2",
        title: "",
        description: "Planifica, gestiona, ejecuta y supervisa proyectos de edificación con responsabilidad social, ambiental, cultural y ética, considerando exigencias administrativas, requerimientos técnicos, normativos y legales vigentes."
      },
      {
        code: "OEP3",
        title: "",
        description: "Realiza investigación científica e innovación tecnológica, en el campo profesional del arquitecto con resultados certificados, comunicándolos de manera clara y precisa, para contribuir en la solución de problemas del hábitat; con responsabilidad social, económica y ambiental."
      },
      {
        code: "OEP4",
        title: "",
        description: "Trabaja e interactúa en equipos multidisciplinarios con liderazgo en las diferentes etapas de un proyecto de arquitectura y urbanismo, respetando principios éticos de la profesión, proyectándose como profesionales responsables."
      }
    ]
  },
  {
    title: "RESULTADOS DEL ESTUDIANTE DEL PROGRAMA DE ARQUITECTURA Y URBANISMO",
    items: [
      {
        code: "[RE-A01]",
        title: "Arquitectura y contexto",
        description: "Comprende la relación entre las personas, los edificios y su entorno, así como la necesidad de relacionar los edificios y los espacios entre ellos con la escala y las necesidades humanas."
      },
      {
        code: "[RE-A02]",
        title: "Arquitectura y sociedad",
        description: "Analiza y evalúa el impacto de las soluciones a problemas de arquitectura en el desarrollo sostenible de la sociedad, la economía, la sostenibilidad, la salud y la seguridad, los marcos legales, el patrimonio arquitectónico y urbanístico, y el medio ambiente."
      },
      {
        code: "[RE-A03]",
        title: "Investigación",
        description: "Conduce estudios de problemas usando métodos de investigación incluyendo conocimiento basado en investigación, diseño y conducción de experimentos, análisis e interpretación de datos y síntesis de información para producir conclusiones y recomendaciones válidas."
      },
      {
        code: "[RE-A04]",
        title: "Diseño arquitectónico",
        description: "Crea diseños arquitectónicos que satisfacen los requisitos estéticos y técnicos."
      },
      {
        code: "[RE-A05]",
        title: "Ingeniería de edificios",
        description: "Comprende los problemas de diseño estructural y ambiental para la construcción e ingeniería asociados con el diseño de edificios."
      },
      {
        code: "[RE-A06]",
        title: "Confort y protección ambiental de edificios",
        description: "Demuestra conocimiento adecuado de problemas físicos y tecnologías, así como de la función de los edificios para proporcionarles condiciones internas de confort y protección dentro de parámetros medio ambientales."
      },
      {
        code: "[RE-A07]",
        title: "Competencia en Diseño",
        description: "Posee las habilidades de diseño necesarias para satisfacer los requerimientos de los usuarios del edificio dentro de las restricciones impuestas por los factores de costo y las regulaciones de construcción."
      },
      {
        code: "[RE-A08]",
        title: "Ética",
        description: "Aplica principios éticos y se compromete con la ética profesional y las normas de la práctica de la arquitectura, se adhiere a las leyes nacionales e internacionales relevantes y demuestra comprensión de la necesidad de la diversidad y la inclusión."
      },
      {
        code: "[RE-A09]",
        title: "Responsabilidad Ecológica y Ambiental",
        description: "Demuestra conocimiento adecuado de los medios para lograr un diseño ecológicamente responsable y la conservación y rehabilitación ambiental."
      },
      {
        code: "[RE-A10]",
        title: "Procedimientos constructivos",
        description: "Posee capacidad creativa en técnicas de construcción, fundada en una comprensión integral de las disciplinas y métodos de construcción relacionados con la arquitectura."
      },
      {
        code: "[RE-A11]",
        title: "Gestión de Proyectos",
        description: "Aplica los principios de gestión y la toma de decisiones económicas considerando eventuales riesgos, como miembro o líder de equipo, para gestionar proyectos en entornos multidisciplinarios."
      },
      {
        code: "[RE-A12]",
        title: "Aprendizaje Permanente",
        description: "Reconoce la necesidad del aprendizaje permanente para: i) aprender de forma independiente y continua, ii) adaptarse a tecnologías nuevas y emergentes, y iii) aplicar el pensamiento crítico en el contexto más amplio de los cambios tecnológicos."
      },
      {
        code: "[RE-A13]",
        title: "Conocimientos de Arquitectura",
        description: "Aplica conocimientos de matemáticas, ciencias naturales y tecnologías de la información en soluciones arquitectónico-urbanísticas y de diseño de interiores."
      },
      {
        code: "[RE-A14]",
        title: "Comunicación",
        description: "Se comunica de forma efectiva e inclusiva con la comunidad de arquitectos y la sociedad en general, siendo capaz de comprender y redactar informes y documentación de diseño efectivos, y realizar presentaciones efectivas, teniendo en cuenta diferencias culturales, de idioma y de aprendizaje."
      },
      {
        code: "[RE-A15]",
        title: "Trabajo Individual y en Equipo",
        description: "Se desempeña efectivamente como individuo, y como miembro o líder en equipos diversos e inclusivos y en entornos multidisciplinarios, presenciales, remotos y sus combinaciones."
      }
    ]
  }
];
const cifrasData = [
  { year: 2025, matriculados: 1104, egresados: 45, graduados: 107 },
  { year: 2024, matriculados: 989, egresados: 43, graduados: 102 },
  { year: 2023, matriculados: 912, egresados: 109, graduados: 115 },
  { year: 2022, matriculados: 989, egresados: 93, graduados: 100 },
  { year: 2021, matriculados: 1004, egresados: 118, graduados: 100 },
];
</script>