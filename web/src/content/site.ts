import type { SiteSettings } from "@/types/content";

/**
 * Datos generales del negocio.
 * PENDIENTE DE CONFIRMAR CON EL CLIENTE: dominio, email, teléfono, dirección,
 * coordenadas, horario y redes sociales. Lo que es `null` no se muestra.
 */
export const site: SiteSettings = {
  name: "Power Athletes",
  legalName: "Power Athletes",
  tagline: "Preparación física de alto rendimiento",
  description:
    "Centro de preparación física en Valencia. Entrenamiento individual y en grupos, evaluaciones de rendimiento, periodos transitorios, asesoramiento y programas online para deportistas.",
  url: (process.env.NEXT_PUBLIC_SITE_URL ?? "https://www.powerathletes.es").replace(/\/$/, ""),
  locale: "es_ES",
  email: null,
  phone: null,
  address: {
    street: null,
    locality: "Valencia",
    region: "Comunidad Valenciana",
    postalCode: null,
    country: "ES",
  },
  geo: null,
  social: [],
  openingHours: [],
};
