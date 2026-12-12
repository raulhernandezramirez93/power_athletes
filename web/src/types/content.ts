/**
 * Tipos de contenido de la web pública.
 *
 * Están pensados con la misma forma que tendrán las respuestas de la futura
 * API REST (Django + DRF). Cuando exista el backend, solo cambiará la fuente de
 * datos en `src/lib/api.ts`; los componentes seguirán recibiendo estos tipos.
 * Todo es serializable a JSON (los iconos se guardan como nombre, no como
 * componente).
 */

export type IconName =
  | "target"
  | "sliders"
  | "trending-up"
  | "users"
  | "handshake"
  | "activity"
  | "arrow-up"
  | "zap"
  | "gauge"
  | "shuffle"
  | "dumbbell"
  | "layers"
  | "bar-chart"
  | "heart-pulse"
  | "calendar"
  | "clock"
  | "refresh"
  | "clipboard"
  | "laptop"
  | "map-pin"
  | "mail"
  | "phone"
  | "instagram"
  | "youtube"
  | "trophy"
  | "shield"
  | "check";

/** Imagen. `src: null` = fotografía pendiente; se pinta un marcador neutro. */
export interface ImageAsset {
  src: string | null;
  alt: string;
  width: number;
  height: number;
  /** Descripción para el fotógrafo / cliente mientras no exista la foto. */
  brief?: string;
  /** srcset con variantes de ancho (p. ej. "/images/x-800.webp 800w, ..."). */
  srcSet?: string;
  /** object-position para encuadrar al recortar (p. ej. "70% center"). */
  position?: string;
}

export interface Cta {
  label: string;
  href: string;
}

export interface Feature {
  icon?: IconName;
  title: string;
  text: string;
}

export interface Step {
  title: string;
  text: string;
}

export interface Faq {
  question: string;
  answer: string;
}

export interface Seo {
  title: string;
  description: string;
}

export interface Hero {
  eyebrow?: string;
  title: string;
  text: string;
  image: ImageAsset;
  primaryCta?: Cta;
  secondaryCta?: Cta;
}

/** Tarjeta de servicio (presencial, periodos, online…). */
export interface ServiceCard {
  slug: string;
  title: string;
  excerpt: string;
  href: string;
  image: ImageAsset;
  ctaLabel?: string;
}

/** Página de servicio presencial (individual, grupos, evaluaciones). */
export interface ServicePage {
  slug: string;
  title: string;
  seo: Seo;
  hero: Hero;
  intro: { title: string; text: string; points: Feature[] };
  sections: { title: string; text?: string; items: Feature[] }[];
  steps?: { title: string; text?: string; items: Step[] };
  cta: CtaBlock;
}

export interface TransitionPeriod {
  slug: string;
  title: string;
  excerpt: string;
  description: string;
  objective: string;
  /** Fechas y plazas aún por confirmar con el cliente. */
  when?: string;
  image: ImageAsset;
}

export interface ProgramDuration {
  weeks: number | null;
  label: string;
  description?: string;
}

export interface Program {
  slug: string;
  name: string;
  /** Nombre corto para tablas y menús. */
  shortName: string;
  excerpt: string;
  seo: Seo;
  hero: Hero;
  /** Datos de la comparativa. */
  comparison: { objective: string; focus: string; audience: string };
  contents: { title: string; text: string; items: Feature[] };
  audience: { title: string; text: string; image: ImageAsset; groups?: Feature[] };
  methodology?: { title: string; text?: string; items: Step[] };
  durations: ProgramDuration[];
  /** false mientras el cliente no confirme duraciones. */
  durationsConfirmed: boolean;
  faqs: Faq[];
  cardImage: ImageAsset;
  ctaLabel: string;
}

export interface CtaBlock {
  title: string;
  text: string;
  cta: Cta;
}

export interface NavItem {
  label: string;
  href: string;
  children?: NavItem[];
}

export interface SiteSettings {
  name: string;
  legalName: string;
  tagline: string;
  description: string;
  url: string;
  locale: string;
  email: string | null;
  phone: string | null;
  address: {
    street: string | null;
    locality: string;
    region: string;
    postalCode: string | null;
    country: string;
  };
  geo: { lat: number; lng: number } | null;
  social: { label: string; href: string; icon: IconName }[];
  openingHours: string[];
}
