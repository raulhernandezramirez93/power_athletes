# Power Athletes: web pública

Next.js (App Router, TypeScript) exportado como sitio estático para el hosting compartido.

## Comandos

```bash
npm install
npm run dev     # http://localhost:3000
npm run build   # genera out/
npm run lint
```

## Despliegue (hosting compartido)

1. Copia `.env.example` a `.env.production` y ajusta el dominio.
2. `npm run build`.
3. Sube **el contenido** de `out/` a `public_html/` (incluye `.htaccess` y `api/contacto.php`).
4. En `public_html/api/contacto.php` pon el email de destino en `$to`.

## Estructura

```
src/
  app/            rutas (una carpeta por página), sitemap, robots, iconos, OG
  components/     layout (header/footer), sections (bloques), ui (primitivas)
  content/        contenido tipado (servicios, programas, periodos, textos)
  lib/api.ts      capa de datos: hoy lee src/content, mañana la API de Django
  lib/seo.ts      metadata y JSON-LD
  types/          tipos con la forma de la futura API
public/
  brand/          logotipo
  api/            contacto.php (formulario, fase 1)
```

## Contenido

Todo el texto editable está en `src/content/`. Los componentes solo reciben datos a
través de `src/lib/api.ts`, así que al conectar Django basta con cambiar esas funciones
por `fetch` a los endpoints (se ejecutan en build y la web sigue siendo estática).

Las fotos pendientes tienen `src: null` y una descripción de la toma (`brief`). Se ven como
un marcador neutro con la nota "Foto pendiente". Al recibir las fotos: súbelas optimizadas
(WebP, tamaños de la guía) a `public/images/` y rellena `src`.

## Diseño

Fuente de verdad: guía visual del cliente (colores, Barlow Condensed + Inter, medidas).
Los tokens están al principio de `src/app/globals.css`. Animaciones con Motion
(`motion/react`), siempre sutiles y desactivadas con `prefers-reduced-motion`.
