import type { Feature, ServiceCard, Step } from "@/types/content";
import { pending } from "./media";

export const onlineServices: ServiceCard[] = [
  {
    slug: "asesoramiento",
    title: "Asesoramiento online",
    excerpt: "Planificación individual, seguimiento y ajustes continuos con un entrenador, estés donde estés.",
    href: "/online/asesoramiento/",
    ctaLabel: "Ver asesoramiento",
    image: pending("Entrenador revisando una planificación en el portátil", "Entrenador con portátil en el centro.", "card"),
  },
  {
    slug: "programas",
    title: "Programas online",
    excerpt: "Programas estructurados y progresivos por objetivos: fuerza, velocidad, preparación completa y off season.",
    href: "/online/programas/",
    ctaLabel: "Ver programas",
    image: pending("Deportista entrenando con su plan en el móvil", "Deportista consultando el móvil entre series.", "card"),
  },
];

/** Los seis factores de personalización del asesoramiento. */
export const advisoryFactors: Feature[] = [
  { icon: "activity", title: "Deporte", text: "Las demandas y particularidades de tu disciplina." },
  { icon: "bar-chart", title: "Nivel", text: "Tu punto de partida y tu experiencia entrenando." },
  { icon: "calendar", title: "Temporada", text: "El momento del año y tus objetivos competitivos." },
  { icon: "clock", title: "Disponibilidad", text: "El tiempo real que puedes dedicar al entrenamiento." },
  { icon: "dumbbell", title: "Material", text: "Los recursos con los que cuentas para entrenar." },
  { icon: "trending-up", title: "Evolución", text: "Tu progreso, tus sensaciones y tu respuesta al trabajo." },
];

export const advisoryPillars: Feature[] = [
  { icon: "calendar", title: "Planificación individual", text: "Un plan adaptado a tus objetivos, tu contexto y tus necesidades reales." },
  { icon: "laptop", title: "Guía y seguimiento", text: "Indicaciones claras para cada sesión y un seguimiento continuo de tu progreso." },
  { icon: "sliders", title: "Ajustes", text: "Revisamos tu evolución y hacemos los cambios necesarios para que sigas avanzando." },
];

export const advisoryProcess: Step[] = [
  { title: "Hablamos de tu objetivo", text: "Conocemos tu situación, tus objetivos y lo que necesitas." },
  { title: "Diseñamos tu plan", text: "Una planificación individual y realista para ti." },
  { title: "Entrenas con guía", text: "Accedes a tus sesiones con indicaciones claras." },
  { title: "Evolucionas", text: "Revisamos tu progreso y ajustamos el plan." },
];
