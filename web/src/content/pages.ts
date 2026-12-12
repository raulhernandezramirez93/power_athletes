import type { CtaBlock, Hero, Seo } from "@/types/content";
import { pending } from "./media";

interface PageContent {
  seo: Seo;
  hero: Hero;
  cta: CtaBlock;
}

const defaultCta: CtaBlock = {
  title: "¿Hablamos de tu objetivo?",
  text: "Cuéntanos tu caso y te ayudamos a encontrar el servicio que mejor se adapta a ti.",
  cta: { label: "Contactar", href: "/contacto/" },
};

export const pages = {
  home: {
    seo: {
      title: "Power Athletes | Preparación física de alto rendimiento en Valencia",
      description:
        "Centro de preparación física en Valencia: entrenamiento individual y en grupos, evaluaciones, periodos transitorios, asesoramiento y programas online para deportistas.",
    },
    hero: {
      title: "Preparación física de alto rendimiento",
      text: "Entrenamiento, evaluación y planificación para deportistas que quieren rendir más, prevenir lesiones y progresar de forma sostenible.",
      image: pending(
        "Deportista realizando un salto al cajón junto a su entrenador",
        "Salto al cajón con el entrenador observando. Centro, luz natural.",
        "hero",
      ),
      primaryCta: { label: "Servicio presencial", href: "/presencial/" },
      secondaryCta: { label: "Servicio online", href: "/online/" },
    },
    cta: defaultCta,
  },
  presencial: {
    seo: {
      title: "Preparación física presencial en Valencia",
      description:
        "Entrena en nuestro centro de Valencia: entrenamiento individual, grupos reducidos, evaluaciones de rendimiento y periodos transitorios para deportistas.",
    },
    hero: {
      eyebrow: "Servicio presencial",
      title: "Entrena aquí. Compite ahí fuera.",
      text: "Preparación física en Valencia, con un entrenador a tu lado y un trabajo adaptado a tus objetivos y a tu temporada.",
      image: pending(
        "Entrenador ayudando a un deportista en una sentadilla con barra",
        "Entrenador asistiendo una sentadilla con barra en el centro.",
        "hero",
      ),
      primaryCta: { label: "Encuentra tu entrenamiento", href: "#modalidades" },
    },
    cta: {
      title: "Tu siguiente paso empieza en el centro",
      text: "Ven a conocernos, te enseñamos las instalaciones y vemos juntos qué necesitas.",
      cta: { label: "Hablemos de tu objetivo", href: "/contacto/?servicio=visita" },
    },
  },
  periodos: {
    seo: {
      title: "Periodos transitorios: pretemporada, Clínic Navidad y Pascua",
      description:
        "Programas presenciales en Valencia para las fases clave de la temporada: pretemporada, Clínic de Navidad y Pascua. Consulta disponibilidad.",
    },
    hero: {
      eyebrow: "Periodos transitorios",
      title: "Cada momento de la temporada cuenta.",
      text: "Programas específicos para las fases clave de tu temporada, para prepararte, mantener el rendimiento y llegar en el mejor estado a tus próximos objetivos.",
      image: pending("Deportista en plena aceleración sobre césped", "Aceleración en la zona de césped.", "hero"),
      primaryCta: { label: "Consultar disponibilidad", href: "/contacto/?servicio=periodos-transitorios" },
    },
    cta: {
      title: "Consulta disponibilidad",
      text: "Infórmate sobre las próximas fechas y encuentra la opción que mejor se adapta a ti.",
      cta: { label: "Consultar disponibilidad", href: "/contacto/?servicio=periodos-transitorios" },
    },
  },
  online: {
    seo: {
      title: "Preparación física online: asesoramiento y programas",
      description:
        "Asesoramiento online individual y programas de entrenamiento para deportistas: fuerza, velocidad, preparación completa y off season, estés donde estés.",
    },
    hero: {
      eyebrow: "Servicio online",
      title: "Tu entrenamiento. En tu bolsillo.",
      text: "La misma metodología de Power Athletes, estés donde estés: asesoramiento individual con un entrenador o programas estructurados por objetivos.",
      image: pending("Entrenador revisando un plan en el portátil", "Entrenador frente al portátil en el centro.", "hero"),
      primaryCta: { label: "Asesoramiento online", href: "/online/asesoramiento/" },
      secondaryCta: { label: "Ver programas", href: "/online/programas/" },
    },
    cta: {
      title: "¿No sabes qué opción es para ti?",
      text: "Cuéntanos tu objetivo, tu nivel y tu contexto y te recomendamos la mejor opción.",
      cta: { label: "Pedir recomendación", href: "/contacto/?servicio=asesoramiento-online" },
    },
  },
  asesoramiento: {
    seo: {
      title: "Asesoramiento online de preparación física personalizado",
      description:
        "Planificación individual, seguimiento y ajustes continuos con un preparador físico de Power Athletes. Para deportistas de cualquier deporte y nivel.",
    },
    hero: {
      eyebrow: "Asesoramiento online",
      title: "Tu objetivo. Un plan a tu medida.",
      text: "Entrenamiento, planificación y seguimiento online para que avances de forma efectiva, estés donde estés.",
      image: pending("Entrenador trabajando en el portátil en el centro", "Entrenador con portátil, deportistas al fondo.", "hero"),
      primaryCta: { label: "Hablar de mi objetivo", href: "/contacto/?servicio=asesoramiento-online" },
    },
    cta: {
      title: "Hablemos de tu objetivo",
      text: "Cuéntanos tu situación, tus objetivos y cómo podemos ayudarte.",
      cta: { label: "Hablar de mi objetivo", href: "/contacto/?servicio=asesoramiento-online" },
    },
  },
  programas: {
    seo: {
      title: "Programas de entrenamiento online para deportistas",
      description:
        "Programas online GYM, Velocidad agilidad y salto, Completo y Off season. Compara objetivos, enfoque y duraciones y elige el tuyo.",
    },
    hero: {
      eyebrow: "Programas online",
      title: "Elige tu objetivo. Construye tu rendimiento.",
      text: "Programas estructurados, progresivos y adaptados a tus objetivos, para que entrenes con un plan claro estés donde estés.",
      image: pending("Deportista preparando un levantamiento en el gimnasio", "Deportista preparando peso muerto, gimnasio.", "hero"),
      primaryCta: { label: "Ver programas", href: "#programas" },
    },
    cta: {
      title: "¿No sabes qué programa es para ti?",
      text: "Te ayudamos a elegir la opción que mejor se adapta a tus objetivos, tu nivel y tu contexto.",
      cta: { label: "Solicitar recomendación", href: "/contacto/?servicio=otro" },
    },
  },
  quienesSomos: {
    seo: {
      title: "Quiénes somos: centro de preparación física en Valencia",
      description:
        "Power Athletes es un centro de preparación física en Valencia especializado en rendimiento deportivo. Conoce nuestra filosofía, el equipo y las instalaciones.",
    },
    hero: {
      eyebrow: "Quiénes somos",
      title: "Entrenamos deportistas.",
      text: "Un centro de preparación física en Valencia especializado en el rendimiento deportivo, con un enfoque profesional, individualizado y basado en la evidencia.",
      image: pending("Equipo de entrenadores de Power Athletes en el centro", "Foto de equipo en las instalaciones, natural, sin posar en exceso.", "hero"),
    },
    cta: defaultCta,
  },
  contacto: {
    seo: {
      title: "Contacto",
      description:
        "Escríbenos para hablar de tu objetivo o solicitar una visita al centro de Power Athletes en Valencia. Te responderemos lo antes posible.",
    },
    hero: {
      eyebrow: "Contacto",
      title: "Hablemos de tu objetivo",
      text: "Cuéntanos tu situación, tus objetivos y el servicio que te interesa. Te responderemos para ayudarte a dar el siguiente paso.",
      image: pending("Entrenador conversando con un deportista en el césped", "Entrenador y deportista conversando, plano medio.", "hero"),
    },
    cta: defaultCta,
  },
} satisfies Record<string, PageContent>;

export const aboutContent = {
  philosophy: {
    title: "Nuestra filosofía",
    text: "Creemos que el rendimiento se construye con criterio: conocer al deportista, medir, planificar y ajustar. Sin atajos y sin modas.",
    items: [
      { icon: "target", title: "Individualización", text: "Cada deportista tiene un punto de partida, un deporte y un calendario." },
      { icon: "bar-chart", title: "Basado en la evidencia", text: "Métodos contrastados y decisiones apoyadas en datos." },
      { icon: "shield", title: "Salud y prevención", text: "Rendir más también es lesionarse menos." },
      { icon: "trending-up", title: "Progreso sostenible", text: "Mejoras que se mantienen temporada tras temporada." },
    ],
  },
  team: {
    title: "El equipo",
    text: "Pendiente: nombres, cargos, formación y fotografías reales del equipo.",
    members: [
      { name: "Nombre Apellido", role: "Preparador físico", image: pending("Retrato de preparador físico", "Retrato natural en el centro, 4:3.") },
      { name: "Nombre Apellido", role: "Preparador físico", image: pending("Retrato de preparador físico", "Retrato natural en el centro, 4:3.") },
      { name: "Nombre Apellido", role: "Preparador físico", image: pending("Retrato de preparador físico", "Retrato natural en el centro, 4:3.") },
    ],
  },
  facilitiesImage: pending("Vista general de las instalaciones", "Plano general del centro: zona de fuerza y césped.", "split"),
} as const;
