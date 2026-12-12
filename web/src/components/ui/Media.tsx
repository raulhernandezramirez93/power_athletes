import { Camera } from "lucide-react";
import type { ImageAsset } from "@/types/content";

/**
 * Imagen o marcador de fotografía pendiente.
 * Con `src` real usa <img> nativo (export estático, sin optimizador): las fotos
 * deben subirse ya optimizadas (WebP/AVIF) al tamaño de la guía.
 */
export function Media({
  image,
  priority = false,
  sizes,
}: {
  image: ImageAsset;
  priority?: boolean;
  sizes?: string;
}) {
  if (image.src) {
    return (
      <div className="media">
        {/* eslint-disable-next-line @next/next/no-img-element */}
        <img
          src={image.src}
          srcSet={image.srcSet}
          alt={image.alt}
          width={image.width}
          height={image.height}
          loading={priority ? "eager" : "lazy"}
          fetchPriority={priority ? "high" : undefined}
          decoding="async"
          sizes={sizes}
          style={image.position ? { objectPosition: image.position } : undefined}
        />
      </div>
    );
  }

  return (
    <div className="media media--placeholder" role="img" aria-label={image.alt} data-placeholder>
      {image.brief && (
        <p className="media__caption" aria-hidden="true">
          <Camera />
          <span>Foto pendiente: {image.brief}</span>
        </p>
      )}
    </div>
  );
}
