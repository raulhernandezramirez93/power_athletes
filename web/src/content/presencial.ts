import type { Feature, ServiceCard, ServicePage, Step } from "@/types/content";
import { pending } from "./media";

export const presencialServices: ServiceCard[] = [
  {
    slug: "individual",
    title: "Individual",
    excerpt: "Planificación y seguimiento totalmente personalizados a tus objetivos, tu deporte y tu calendario.",
    href: "/presencial/individual/",
    ctaLabel: "Ver entrenamiento individual",
    image: pending("Entrenador corrigiendo la técnica de un deportista", "Entrenador y deportista 1:1, corrección técnica en gimnasio."),
  },
  {
    slug: "grupos",
    title: "Grupos",
    excerpt: "Entrenamiento en grupos reducidos, con atención de calidad y un entorno competitivo que te impulsa.",
    href: "/presencial/grupos/",
    ctaLabel: "Ver entrenamiento en grupos",
    image: pending("Grupo reducido de deportistas entrenando en el césped", "Grupo de 4–6 deportistas en la zona de césped."),
  },
  {
    slug: "evaluaciones",
    title: "Evaluaciones",
    excerpt: "Análisis de tus capacidades físicas para conocer tu punto de partida, detectar áreas de mejora y orientar tu plan.",
    href: "/presencial/evaluaciones/",
    ctaLabel: "Ver evaluaciones",
    image: pending("Entrenador registrando datos de un test con una tablet", "Test de salto o sprint con registro de datos."),
  },
];

/** Metodología común del servicio presencial. */
export const presencialMethod: Step[] = [
  { title: "Te conocemos", text: "Tu deporte, tu experiencia, tu calendario y tus objetivos." },
  { title: "Evaluamos", text: "Medimos tu punto de partida para decidir qué trabajar." },
  { title: "Entrenamos", text: "Sesiones con intención y la guía constante del entrenador." },
  { title: "Adaptamos", text: "Ajustamos según tu evolución, tus sensaciones y tu temporada." },
];

export const facilities: ServiceCard[] = [
  {
    slug: "cesped",
    title: "Zona de césped",
    excerpt: "Espacio para trabajo de velocidad, cambios de dirección, salto y acciones específicas.",
    href: "/presencial/",
    image: pending("Zona de césped artificial del centro", "Plano general de la zona de césped, sin personas o con 1–2 al fondo.", "card"),
  },
  {
    slug: "fuerza",
    title: "Zona de fuerza",
    excerpt: "Racks, plataformas y material para el desarrollo de la fuerza y la potencia.",
    href: "/presencial/",
    image: pending("Zona de fuerza con racks y discos", "Plano general de la zona de fuerza, racks alineados.", "card"),
  },
];

const evaluationCapacities: Feature[] = [
  { icon: "arrow-up", title: "Salto", text: "Capacidad de salto vertical y reactividad." },
  { icon: "zap", title: "Aceleración", text: "Rendimiento en los primeros metros." },
  { icon: "gauge", title: "Velocidad", text: "Velocidad máxima de carrera." },
  { icon: "shuffle", title: "Cambio de dirección", text: "Agilidad y eficacia al cambiar de dirección." },
];

export const servicePages: ServicePage[] = [
  {
    slug: "individual",
    title: "Entrenamiento individual",
    seo: {
      title: "Entrenamiento individual y preparación física personalizada en Valencia",
      description:
        "Entrenamiento individual en Valencia con un entrenador a tu lado: planificación, corrección técnica y seguimiento adaptados a tu deporte y tu calendario.",
    },
    hero: {
      eyebrow: "Entrenamiento individual",
      title: "El foco está en ti.",
      text: "Atención directa del entrenador y una planificación construida sobre tus necesidades, tu deporte y tu momento de temporada.",
      image: pending("Entrenador guiando a un deportista en una sentadilla", "Entrenador y deportista 1:1, sentadilla.", "hero"),
      primaryCta: { label: "Hablemos de tu objetivo", href: "/contacto/?servicio=individual" },
    },
    intro: {
      title: "Un plan que solo sirve para ti",
      text: "En el entrenamiento individual cada sesión responde a un plan pensado para ti. El entrenador está contigo de principio a fin: ajusta cargas, corrige la técnica y adapta el trabajo a cómo llegas ese día.",
      points: [
        { icon: "target", title: "Trabajo a tu medida", text: "Objetivos, contenidos y cargas definidos para ti." },
        { icon: "sliders", title: "Corrección durante la sesión", text: "Técnica cuidada en cada repetición." },
        { icon: "trending-up", title: "Adaptación a tu evolución", text: "El plan cambia contigo y con tu temporada." },
      ],
    },
    sections: [
      {
        title: "Qué incluye",
        items: [
          { icon: "clipboard", title: "Evaluación inicial", text: "Valoramos tu punto de partida antes de empezar." },
          { icon: "calendar", title: "Planificación por fases", text: "Organizada según tu calendario de competición." },
          { icon: "users", title: "Entrenador dedicado", text: "Sesiones uno a uno con el mismo profesional." },
          { icon: "refresh", title: "Revisiones periódicas", text: "Repetimos pruebas para medir tu progreso." },
        ],
      },
    ],
    cta: {
      title: "Empieza con un plan hecho para ti",
      text: "Cuéntanos tu deporte y tu objetivo y te proponemos cómo empezar.",
      cta: { label: "Contactar", href: "/contacto/?servicio=individual" },
    },
  },
  {
    slug: "grupos",
    title: "Entrenamiento en grupos",
    seo: {
      title: "Entrenamiento en grupos reducidos para deportistas en Valencia",
      description:
        "Preparación física en grupos reducidos en Valencia: guía del entrenador, exigencia y motivación compartida para deportistas de todos los niveles.",
    },
    hero: {
      eyebrow: "Entrenamiento en grupos",
      title: "Comparte el esfuerzo.",
      text: "Un entorno compartido para entrenar con exigencia, motivación y la guía de un profesional en cada sesión.",
      image: pending("Grupo de deportistas haciendo un ejercicio de salto", "Grupo reducido en la zona de césped, ejercicio de salto.", "hero"),
      primaryCta: { label: "Quiero entrenar en grupo", href: "/contacto/?servicio=grupos" },
    },
    intro: {
      title: "Entrenamiento grupal con criterio",
      text: "Grupos reducidos para que el entrenador pueda seguir a cada deportista. Mismo objetivo de sesión, cargas y variantes ajustadas a cada nivel.",
      points: [
        { icon: "users", title: "Dirección del entrenador", text: "Supervisión y corrección durante toda la sesión." },
        { icon: "handshake", title: "Motivación compartida", text: "El grupo empuja a rendir un poco más." },
        { icon: "activity", title: "Preparación física deportiva", text: "Fuerza, velocidad y condición física orientadas a tu deporte." },
      ],
    },
    sections: [
      {
        title: "Cómo se organiza",
        text: "Una guía sencilla para que sepas qué esperar desde el primer día.",
        items: [
          { icon: "users", title: "Grupos reducidos", text: "Pocos deportistas por sesión para mantener la calidad." },
          { icon: "layers", title: "Niveles y variantes", text: "Cada ejercicio tiene progresiones para tu nivel." },
          { icon: "calendar", title: "Horarios fijos", text: "Franjas semanales para crear rutina." },
          { icon: "clipboard", title: "Evaluación de entrada", text: "Conocemos tu punto de partida antes de empezar." },
        ],
      },
    ],
    cta: {
      title: "Entrena con un grupo que te empuja",
      text: "Consulta horarios y plazas disponibles.",
      cta: { label: "Consultar horarios", href: "/contacto/?servicio=grupos" },
    },
  },
  {
    slug: "evaluaciones",
    title: "Evaluaciones",
    seo: {
      title: "Evaluación física y tests de rendimiento para deportistas en Valencia",
      description:
        "Evaluaciones de rendimiento en Valencia: salto, aceleración, velocidad y cambio de dirección. Modalidades Rendimiento y Rendimiento Plus.",
    },
    hero: {
      eyebrow: "Evaluaciones",
      title: "Conoce tu punto de partida.",
      text: "Evaluamos tus capacidades físicas para decidir qué trabajar y medir tu evolución con datos.",
      image: pending("Deportista realizando un test de salto mientras el entrenador registra datos", "Test de salto con plataforma o tablet.", "hero"),
      primaryCta: { label: "Reservar evaluación", href: "/contacto/?servicio=evaluaciones" },
    },
    intro: {
      title: "Qué medimos",
      text: "Pruebas fiables y repetibles sobre las capacidades que más influyen en el rendimiento deportivo.",
      points: evaluationCapacities,
    },
    sections: [
      {
        title: "Dos modalidades",
        text: "El contenido exacto de cada modalidad está pendiente de confirmar.",
        items: [
          {
            icon: "clipboard",
            title: "Rendimiento",
            text: "Batería de pruebas de salto, aceleración, velocidad y cambio de dirección, con informe de resultados.",
          },
          {
            icon: "bar-chart",
            title: "Rendimiento Plus",
            text: "Todo lo anterior más un análisis más amplio y recomendaciones concretas para tu planificación.",
          },
        ],
      },
    ],
    steps: {
      title: "Cómo es el proceso",
      items: [
        { title: "Reserva", text: "Eliges modalidad y fecha." },
        { title: "Pruebas", text: "Realizas la batería de tests en el centro." },
        { title: "Informe", text: "Recibes tus resultados explicados." },
        { title: "Plan", text: "Te orientamos sobre qué trabajar a partir de ahora." },
      ],
    },
    cta: {
      title: "Decide qué trabajar con datos",
      text: "Reserva tu evaluación y conoce tu punto de partida.",
      cta: { label: "Reservar evaluación", href: "/contacto/?servicio=evaluaciones" },
    },
  },
];
