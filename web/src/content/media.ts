import type { ImageAsset } from "@/types/content";

/**
 * Fotografías pendientes. Mientras el cliente no entregue fotos reales, cada
 * imagen lleva `src: null` y una descripción (`brief`) de la toma necesaria.
 * Tamaños según la guía visual: hero 1920x1080, tarjetas 1200x900,
 * bloques partidos 1200x1200.
 */
export const pending = (
  alt: string,
  brief: string,
  size: "hero" | "card" | "split" = "card",
): ImageAsset => {
  const sizes = {
    hero: { width: 1920, height: 1080 },
    card: { width: 1200, height: 900 },
    split: { width: 1200, height: 1200 },
  } as const;
  return { src: null, alt, brief, ...sizes[size] };
};

/**
 * Fotografía real en `public/images/`. Se exporta en dos anchos WebP:
 * `{name}-{width}.webp` (original) y `{name}-800.webp`.
 */
export const photo = (
  name: string,
  width: number,
  height: number,
  alt: string,
  position?: string,
): ImageAsset => ({
  src: `/images/${name}-${width}.webp`,
  srcSet: `/images/${name}-800.webp 800w, /images/${name}-${width}.webp ${width}w`,
  alt,
  width,
  height,
  position,
});

/** Fotos entregadas por el cliente (diciembre 2026). */
export const photos = {
  heroSaltoCajon: photo(
    "entrenador-salto-al-cajon-deportista",
    1536,
    1024,
    "Deportista realizando un salto al cajón supervisada por su preparador físico en Power Athletes Valencia",
    "72% 12%",
  ),
  individual: photo(
    "entrenamiento-individual-remo-mancuerna",
    1672,
    941,
    "Preparador físico corrigiendo la técnica de remo con mancuerna en un entrenamiento individual",
    "60% center",
  ),
  grupos: photo(
    "entrenamiento-grupo-sprint-cesped",
    1672,
    941,
    "Grupo reducido de deportistas haciendo sprints sobre césped artificial en el centro",
  ),
  evaluaciones: photo(
    "evaluacion-velocidad-fotocelulas",
    1672,
    941,
    "Entrenador registrando en el portátil un test de velocidad con fotocélulas",
    "40% center",
  ),
  pretemporada: photo(
    "pretemporada-sprint-cesped",
    1672,
    941,
    "Deportista en una aceleración sobre césped durante la pretemporada",
    "45% center",
  ),
  clinic: photo(
    "clinic-grupo-entrenador-charla",
    1672,
    941,
    "Entrenador explicando la sesión a un grupo de jóvenes deportistas en el clínic",
  ),
  cambioDireccion: photo(
    "cambio-de-direccion-conos",
    1672,
    941,
    "Deportista realizando un cambio de dirección entre conos en la zona de césped",
  ),
  online: photo(
    "entrenador-planificacion-online-portatil",
    1774,
    887,
    "Preparador físico revisando en el portátil la planificación online de un deportista",
    "75% center",
  ),
  zonaFuerza: photo(
    "zona-de-fuerza-discos",
    1774,
    887,
    "Discos olímpicos y racks en la zona de fuerza de Power Athletes",
  ),
  instalaciones: photo(
    "instalaciones-cesped-zona-fuerza",
    1672,
    941,
    "Instalaciones de Power Athletes en Valencia con pista de césped y zona de fuerza",
  ),
};
