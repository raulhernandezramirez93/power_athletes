import type { Faq, Program, ProgramDuration } from "@/types/content";
import { pending } from "./media";

/** Duraciones confirmadas por el cliente (diciembre 2026). */
const d4: ProgramDuration = {
  weeks: 4,
  label: "4 semanas",
  description: "Un bloque corto y concreto para arrancar o para un objetivo puntual.",
};
const d8: ProgramDuration = {
  weeks: 8,
  label: "8 semanas",
  description: "Tiempo suficiente para consolidar adaptaciones y notar el cambio.",
};
const d12: ProgramDuration = {
  weeks: 12,
  label: "12 semanas",
  description: "Un ciclo completo con fases de acumulación, intensificación y descarga.",
};
const semestral: ProgramDuration = {
  weeks: 26,
  label: "Semestral",
  description: "Seis meses de trabajo planificado alrededor de tu temporada.",
};
const anual: ProgramDuration = {
  weeks: 52,
  label: "Anual",
  description: "La planificación de todo tu año deportivo, fase a fase.",
};

const commonFaqs: Faq[] = [
  {
    question: "¿Cómo recibo el programa?",
    answer:
      "Tras la compra tendrás acceso a tu plan con las sesiones organizadas por semanas, la descripción de cada ejercicio y las cargas orientativas.",
  },
  {
    question: "¿Puedo compaginarlo con los entrenamientos de mi equipo?",
    answer:
      "Sí. Los programas están pensados para convivir con tu deporte. Si tienes una carga de entrenamiento o competición muy alta, te recomendamos el asesoramiento online para ajustar el volumen.",
  },
];

export const programs: Program[] = [
  {
    slug: "gym",
    name: "Programa GYM",
    shortName: "GYM",
    excerpt: "Construye una base sólida de fuerza, masa muscular y control del movimiento.",
    seo: {
      title: "Programa GYM online de fuerza para deportistas",
      description:
        "Programa online de fuerza para deportistas: base de fuerza, potencia y control del movimiento en el gimnasio. Duraciones de 4, 8 y 12 semanas, semestral o anual.",
    },
    hero: {
      eyebrow: "Programa GYM",
      title: "Más fuerza. Más rendimiento.",
      text: "Programa de fuerza para deportistas que quieren construir una base física sólida y transferible a su deporte.",
      image: pending(
        "Deportista realizando una sentadilla con barra en el gimnasio",
        "Sentadilla trasera con barra, gimnasio del centro, luz natural lateral.",
        "hero",
      ),
      primaryCta: { label: "Quiero empezar GYM", href: "/contacto/?servicio=programa-gym" },
    },
    comparison: {
      objective: "Fuerza y masa muscular",
      focus: "Fuerza e hipertrofia",
      audience: "Quien quiere ganar fuerza y músculo",
    },
    contents: {
      title: "Qué vas a trabajar",
      text: "Un plan de fuerza estructurado y adaptado al entorno de gimnasio.",
      items: [
        { icon: "dumbbell", title: "Fuerza", text: "Una base de fuerza sólida y transferible a tu deporte." },
        { icon: "zap", title: "Potencia", text: "Capacidad de aplicar fuerza de forma rápida y eficaz." },
        { icon: "layers", title: "Control del movimiento", text: "Técnica, estabilidad y eficiencia en los ejercicios clave." },
        { icon: "bar-chart", title: "Progresión", text: "Una evolución lógica de cargas, sostenible en el tiempo." },
      ],
    },
    audience: {
      title: "Para quién es",
      text: "Para deportistas de cualquier nivel que quieren ganar fuerza, mejorar su rendimiento y reducir el riesgo de lesión entrenando en un gimnasio.",
      image: pending("Deportista preparando un peso muerto", "Peso muerto, plano medio, gimnasio.", "split"),
    },
    methodology: {
      title: "Cómo funciona",
      items: [
        { title: "Punto de partida", text: "Registras tus marcas iniciales con las pruebas que incluye el programa." },
        { title: "Plan por semanas", text: "Sesiones organizadas con ejercicios, series, repeticiones y cargas." },
        { title: "Entrenas", text: "Sigues el plan en tu gimnasio con indicaciones claras." },
        { title: "Progresas", text: "Las cargas y el volumen avanzan según la planificación." },
      ],
    },
    durations: [d4, d8, d12, semestral, anual],
    durationsConfirmed: true,
    faqs: [
      {
        question: "¿Necesito experiencia previa?",
        answer:
          "No es imprescindible. El programa incluye progresiones para cada ejercicio, aunque es recomendable conocer los movimientos básicos de gimnasio.",
      },
      {
        question: "¿El programa es específico para mi deporte?",
        answer:
          "Es un programa de fuerza general orientado al rendimiento deportivo. Si necesitas un plan específico para tu deporte y tu calendario, la opción adecuada es el asesoramiento online.",
      },
      ...commonFaqs,
    ],
    cardImage: pending("Deportista con barra en sentadilla", "Sentadilla con barra, plano medio.", "card"),
    ctaLabel: "Quiero empezar GYM",
  },
  {
    slug: "velocidad-agilidad-salto",
    name: "Programa Velocidad, agilidad y salto",
    shortName: "Velocidad, agilidad y salto",
    excerpt: "Mejora tu velocidad, cambia de dirección con más eficacia y aumenta tu capacidad de salto.",
    seo: {
      title: "Programa online de velocidad, agilidad y salto",
      description:
        "Programa online para mejorar aceleración, velocidad máxima, cambios de dirección y salto. Para deportistas de equipo e individuales. 4, 8 o 12 semanas.",
    },
    hero: {
      eyebrow: "Programa Velocidad, agilidad y salto",
      title: "Sé más rápido. Sé más explosivo.",
      text: "Desarrolla tu aceleración, tu velocidad, tu agilidad y tu capacidad de salto con un plan progresivo.",
      image: pending(
        "Deportista en una salida de sprint sobre césped artificial",
        "Salida de sprint en la zona de césped, conos al fondo.",
        "hero",
      ),
      primaryCta: { label: "Quiero mejorar mi velocidad", href: "/contacto/?servicio=programa-velocidad-agilidad-salto" },
    },
    comparison: {
      objective: "Velocidad, agilidad y salto",
      focus: "Potencia y cualidades atléticas",
      audience: "Quien busca mejorar su rendimiento atlético",
    },
    contents: {
      title: "Tres capacidades, un mismo plan",
      text: "Trabajamos las cualidades que deciden las acciones importantes de tu deporte.",
      items: [
        { icon: "gauge", title: "Velocidad", text: "Aceleración en los primeros metros y velocidad máxima de carrera." },
        { icon: "shuffle", title: "Agilidad", text: "Cambios de dirección con más control, reactividad y eficacia." },
        { icon: "arrow-up", title: "Salto", text: "Potencia de piernas y reactividad para saltar más y mejor." },
      ],
    },
    audience: {
      title: "A quién va dirigido",
      text: "Deportistas de distintos niveles que quieren ser más rápidos y explosivos, con un programa estructurado y adaptado a las exigencias de su deporte.",
      image: pending("Deportista realizando un cambio de dirección", "Cambio de dirección entre conos, césped.", "split"),
      groups: [
        { icon: "users", title: "Deportes de equipo", text: "Fútbol, baloncesto, balonmano, rugby…" },
        { icon: "activity", title: "Deportes individuales", text: "Atletismo, tenis, pádel, deportes de combate…" },
        { icon: "trending-up", title: "Deportistas en formación", text: "Que buscan optimizar su rendimiento físico." },
      ],
    },
    methodology: {
      title: "Progresión",
      text: "Cada bloque se apoya en el anterior para que el trabajo sea seguro y eficaz.",
      items: [
        { title: "Técnica y base", text: "Mecánica de carrera, aterrizajes y fuerza de base." },
        { title: "Aceleración", text: "Salidas, primeros apoyos y fuerza aplicada." },
        { title: "Velocidad y cambios", text: "Velocidad máxima y cambios de dirección con más intensidad." },
        { title: "Transferencia", text: "Acciones reactivas y específicas, cerca de tu deporte." },
      ],
    },
    durations: [d4, d8, d12],
    durationsConfirmed: true,
    faqs: [
      {
        question: "¿Qué aspectos de la velocidad se trabajan?",
        answer:
          "La aceleración, la velocidad máxima, los cambios de dirección y la capacidad de salto, con una planificación integrada y progresiva.",
      },
      {
        question: "¿Necesito experiencia previa?",
        answer:
          "No. El programa empieza con un bloque técnico y de base que prepara el cuerpo para las fases más intensas.",
      },
      {
        question: "¿Qué material necesito?",
        answer: "Un espacio para correr de al menos 30 metros, conos y acceso a un gimnasio básico.",
      },
      ...commonFaqs,
    ],
    cardImage: pending("Deportista corriendo entre conos", "Carrera con conos, plano general.", "card"),
    ctaLabel: "Quiero mejorar mi velocidad",
  },
  {
    slug: "completo",
    name: "Programa Completo",
    shortName: "Completo",
    excerpt: "Un programa integral que combina fuerza, potencia, velocidad y condición física.",
    seo: {
      title: "Programa Completo online de preparación física",
      description:
        "Preparación física integral online: fuerza, potencia, velocidad y condición física en un solo plan. Duraciones de 4, 8 y 12 semanas, semestral o anual.",
    },
    hero: {
      eyebrow: "Programa Completo",
      title: "Desarrolla todo tu potencial.",
      text: "Preparación física integral para deportistas: fuerza, potencia, velocidad y condición física en un solo plan.",
      image: pending(
        "Deportista empujando un trineo con carga",
        "Empuje de trineo en la zona de césped.",
        "hero",
      ),
      primaryCta: { label: "Quiero el programa completo", href: "/contacto/?servicio=programa-completo" },
    },
    comparison: {
      objective: "Desarrollo integral",
      focus: "Fuerza, potencia y condición física",
      audience: "Quien quiere un plan completo y estructurado",
    },
    contents: {
      title: "Los pilares del programa",
      text: "Un plan global que integra las capacidades clave del rendimiento deportivo.",
      items: [
        { icon: "dumbbell", title: "Fuerza", text: "Una base sólida, estable y transferible a tu deporte." },
        { icon: "zap", title: "Potencia", text: "Generar fuerza de forma rápida y eficaz." },
        { icon: "gauge", title: "Velocidad", text: "Aceleración, desplazamiento y cambios de dirección." },
        { icon: "heart-pulse", title: "Condición física", text: "Resistencia, capacidad de trabajo y recuperación." },
      ],
    },
    audience: {
      title: "A quién va dirigido",
      text: "Deportistas de cualquier nivel y disciplina que quieren un programa completo, equilibrado y adaptable para prepararse de forma integral.",
      image: pending("Deportista en una acción de carrera", "Sprint lateral, exterior o césped.", "split"),
    },
    methodology: {
      title: "Nuestra metodología",
      text: "Un proceso claro y progresivo, de la planificación a la mejora real en tu deporte.",
      items: [
        { title: "Evaluamos", text: "Partimos de tus marcas, tus necesidades y el contexto de tu deporte." },
        { title: "Planificamos", text: "Un programa completo con una progresión lógica." },
        { title: "Entrenas", text: "Sesiones prácticas, exigentes y bien estructuradas." },
        { title: "Evolucionas", text: "El plan avanza por fases para que sigas mejorando." },
      ],
    },
    durations: [d4, d8, d12, semestral, anual],
    durationsConfirmed: true,
    faqs: [
      {
        question: "¿Qué incluye el Programa Completo?",
        answer:
          "Sesiones de fuerza, potencia, velocidad y condición física organizadas por semanas, con la descripción de cada ejercicio y las cargas orientativas.",
      },
      {
        question: "¿Tengo que practicar un deporte concreto?",
        answer:
          "No. Está pensado para deportistas de cualquier disciplina que buscan una preparación física general y completa.",
      },
      ...commonFaqs,
    ],
    cardImage: pending("Deportista empujando un trineo", "Trineo, plano medio.", "card"),
    ctaLabel: "Quiero el programa completo",
  },
  {
    slug: "off-season",
    name: "Programa Off season",
    shortName: "Off season",
    excerpt: "Mantén y desarrolla tus capacidades físicas en el periodo fuera de competición.",
    seo: {
      title: "Programa Off season: preparación entre temporadas",
      description:
        "Programa online para el periodo entre temporadas: recupera, corrige déficits y construye una base física más sólida. 4 u 8 semanas.",
    },
    hero: {
      eyebrow: "Programa Off season",
      title: "Preparación entre temporadas.",
      text: "Un programa para el periodo entre competiciones: recupera, corrige déficits y construye una base física más sólida para la próxima temporada.",
      image: pending(
        "Deportista en posición de salida sobre césped",
        "Posición de salida baja en césped, luz de tarde.",
        "hero",
      ),
      primaryCta: { label: "Empieza tu off season", href: "/contacto/?servicio=programa-off-season" },
    },
    comparison: {
      objective: "Mantenimiento y desarrollo general",
      focus: "Fuerza, potencia y prevención",
      audience: "Quien quiere seguir progresando fuera de temporada",
    },
    contents: {
      title: "El momento de construir tu próxima temporada",
      text: "La off season es una fase clave. La aprovechamos para trabajar de forma planificada, reducir el riesgo de lesión y llegar a la pretemporada en mejor posición.",
      items: [
        { icon: "refresh", title: "Recupera", text: "Llega sin cargas acumuladas a la siguiente fase." },
        { icon: "shield", title: "Corrige", text: "Desequilibrios y puntos débiles de la temporada." },
        { icon: "trending-up", title: "Mejora", text: "Fuerza, potencia, velocidad y capacidad de trabajo." },
        { icon: "layers", title: "Sienta las bases", text: "Para rendir más desde el primer partido." },
      ],
    },
    audience: {
      title: "Para quién es",
      text: "Para deportistas que terminan su temporada y quieren seguir progresando, sin perder lo construido y llegando más fuertes a la pretemporada.",
      image: pending("Deportista trabajando con kettlebell", "Zancada con kettlebell, césped.", "split"),
    },
    durations: [
      { ...d4, description: "Una puesta a punto eficaz entre temporadas, con un enfoque concreto." },
      { ...d8, description: "Más margen para trabajar en profundidad y llegar más fuerte a la próxima temporada." },
    ],
    durationsConfirmed: true,
    faqs: [
      {
        question: "¿Qué diferencia hay entre 4 y 8 semanas?",
        answer:
          "Las 4 semanas son una puesta a punto. Con 8 semanas hay tiempo para corregir déficits y desarrollar capacidades con más profundidad.",
      },
      {
        question: "¿Qué tipo de trabajo se realiza?",
        answer: "Fuerza, potencia, prevención de lesiones y condición física, con un volumen adaptado a un periodo de descanso competitivo.",
      },
      ...commonFaqs,
    ],
    cardImage: pending("Deportista de espaldas en el campo", "Deportista de espaldas en el campo, plano medio.", "card"),
    ctaLabel: "Empieza tu off season",
  },
];

export const programComparisonRows: { label: string; key: keyof Program["comparison"] | "duration" }[] = [
  { label: "Objetivo principal", key: "objective" },
  { label: "Enfoque", key: "focus" },
  { label: "Duración", key: "duration" },
  { label: "¿Para quién es?", key: "audience" },
];
