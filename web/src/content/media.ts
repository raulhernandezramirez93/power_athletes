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
