import type { Feature, TransitionPeriod } from "@/types/content";
import { pending } from "./media";

export const periods: TransitionPeriod[] = [
  {
    slug: "pretemporada",
    title: "Pretemporada",
    excerpt: "Construye las bases físicas de la temporada y llega al inicio de la competición en las mejores condiciones.",
    description:
      "La base para afrontar la competición con garantías. Construimos fuerza, mejoramos tus capacidades físicas y te preparamos para llegar al inicio de la temporada en tu mejor nivel.",
    objective: "Preparar y optimizar tu rendimiento.",
    image: pending("Deportista realizando un peso muerto", "Peso muerto en gimnasio, verano.", "card"),
  },
  {
    slug: "clinic-navidad",
    title: "Clínic Navidad",
    excerpt: "Una propuesta intensiva en periodo vacacional para mantener el rendimiento y seguir progresando.",
    description:
      "Un bloque de entrenamiento intensivo durante las vacaciones de Navidad para mantener el nivel, seguir progresando y volver con buenas sensaciones a la siguiente fase.",
    objective: "Mantener la forma y seguir mejorando.",
    image: pending("Grupo de deportistas en un ejercicio de desplazamiento", "Grupo en césped, ejercicio de desplazamiento.", "card"),
  },
  {
    slug: "pascua",
    title: "Pascua",
    excerpt: "Entrenamiento específico en vacaciones de Pascua para llegar en forma al tramo decisivo de la temporada.",
    description:
      "Un periodo para retomar el ritmo, reforzar tus cualidades clave y encarar con solidez el tramo final de la temporada.",
    objective: "Reactivar, reforzar y preparar los próximos retos.",
    image: pending("Deportista lanzando un balón medicinal", "Lanzamiento de balón medicinal en césped.", "card"),
  },
];

export const periodsMethod: Feature[] = [
  { icon: "layers", title: "Planificación específica", text: "Contenidos y cargas adaptados a la fase de la temporada." },
  { icon: "dumbbell", title: "Trabajo integral", text: "Fuerza, velocidad, potencia y condición física." },
  { icon: "sliders", title: "Adaptación individual", text: "Ajustes según tu nivel, objetivos y demandas deportivas." },
  { icon: "bar-chart", title: "Progresión controlada", text: "Una evolución segura y orientada al rendimiento." },
];

export const periodsWhy: Feature[] = [
  { icon: "calendar", title: "Encaje en tu calendario", text: "Compatibles con tus periodos de descanso y competición." },
  { icon: "zap", title: "Mayor continuidad", text: "Mantienes el ritmo, evitas retrocesos y sigues progresando." },
  { icon: "trophy", title: "Preparación más completa", text: "Llegas a cada fase con una base sólida y equilibrada." },
  { icon: "users", title: "Acompañamiento profesional", text: "Un equipo que te guía y adapta el trabajo a ti." },
];
