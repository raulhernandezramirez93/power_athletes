# Power Athletes: tema de WordPress

La misma web que `web/` (Next.js), como **tema de bloques propio** con **bloques Gutenberg a medida**.
El cliente monta y edita páginas apilando secciones (cabecera, tarjetas, imagen y texto, pasos,
preguntas frecuentes, llamada a la acción…) sin poder romper el diseño: los bloques solo dejan
cambiar textos, fotos, enlaces y unas pocas opciones de diseño ya previstas.

Probado con WordPress 7.2 y PHP 8.3. Requiere WordPress 6.9 o superior y PHP 8.0 o superior.

## Instalar

1. Descarga `power-athletes.zip` (o genéralo, ver abajo).
2. En el panel: **Apariencia › Temas › Añadir nuevo › Subir tema**, sube el zip y actívalo.
3. Aparece un aviso: **Importar contenido inicial** (o **Apariencia › Contenido inicial**).
   Crea las 19 páginas de la web con sus bloques, textos y SEO, sube las fotos a la Biblioteca de
   medios, pone el logotipo, configura la portada y los enlaces `/%postname%/`.
   No toca páginas que ya existan, salvo que marques "Sobrescribir".
   Por terminal: `wp power-athletes importar [--sobrescribir]`.
4. **Ajustes › Power Athletes**: email, teléfono, dirección, redes, horario y el email que recibe el
   formulario. Se muestran en el pie, en Contacto y en los datos para Google.

La web debe estar en la raíz del dominio (los enlaces del menú y del pie son `/presencial/`, etc.).

## Qué puede editar el cliente

- **Páginas**: cada sección es un bloque de la categoría *Power Athletes* del insertador. Los textos
  se escriben directamente sobre el diseño; fotos, enlaces y opciones van en la barra lateral.
- **Patrones** (insertador › Patrones): secciones listas para pegar y plantillas de página completa
  (portada, servicio presencial, programa online). Al crear una página nueva, WordPress los ofrece.
- **Menú y pie**: Apariencia › Editor › Patrones › Cabecera / Pie de página.
- **SEO por página**: panel *SEO* en la barra lateral (título, descripción, ocultar en Google).
- **Deportistas**: menú *Deportistas* (ver abajo).
- **Mensajes del formulario**: menú *Mensajes* (se guardan aunque falle el correo del hosting).

En páginas y entradas solo se ofrecen los bloques que encajan con el diseño (los propios y unos
pocos del núcleo: párrafo, título, lista, tabla, imagen, columnas…). Colores y tipografías libres
están desactivados.

## Bloques

| Bloque | Uso |
|---|---|
| Cabecera (hero) | Foto de fondo, H1, texto y dos botones. Tamaños portada, interior y compacta. |
| Sección | Franja a todo el ancho con fondo oscuro, grafito, claro o blanco. Contiene el resto. |
| Título de sección | Antetítulo, título y entradilla. Apilado, partido o centrado. |
| Tarjetas / Tarjeta | Rejilla de 2 a 4 columnas. Tarjeta con foto, enlace o botón, duración, objetivo. |
| Características / Característica | Iconos en rejilla (3, 4 o 6), lista, en línea o con checks. |
| Pasos / Paso | Proceso numerado automáticamente. |
| Imagen y texto | Foto a sangre o dentro del contenedor, a izquierda o derecha. |
| Duraciones / Duración | Opciones de duración de un programa. |
| Preguntas frecuentes / Pregunta | Desplegables. Genera el marcado FAQ para Google. |
| Botones / Botón | Azul, transparente o con borde, con o sin flecha. |
| Llamada a la acción | Franja final centrada, con foto de fondo opcional. |
| Formulario de contacto | Preselecciona el servicio con `?servicio=`. Email + copia en *Mensajes*. |
| Deportistas | Tarjetas del menú *Deportistas*: destacados, o todos con buscador y filtros. |
| Reseñas de Google | Valoración media y carrusel con las reseñas de la ficha. |
| Instagram | Las cuatro últimas publicaciones de la cuenta. |
| Datos de contacto | Lee Ajustes › Power Athletes. |
| Logotipo, Copyright | Para cabecera y pie. |

Además: estilo *Comparativa* para el bloque Tabla y estilos *Entradilla* y *Antetítulo* para Párrafo.

## Deportistas, reseñas de Google e Instagram

**Actualizar una web ya instalada:** tras subir el zip nuevo, *Apariencia › Contenido inicial › Añadir los
bloques nuevos*. Inserta los tres bloques al final de la portada y crea `/deportistas/` sin tocar el resto. Si hay
una sección "Clubes que confían en nosotros", Deportistas queda antes y Reseñas e Instagram después.

**Deportistas** (`inc/athletes.php`): tipo de contenido `pa_athlete` sin página propia y taxonomía `pa_sport`.
La portada (destacados) y `/deportistas/` (todos) leen de `pa_athletes()`. En el listado se destaca, publica u oculta
con un clic. Los filtros salen de las disciplinas que tienen deportistas publicados.

**Reseñas de Google sin claves** (`inc/plugin-sources.php`, solo lectura): salen del plugin Widgets for Google Reviews
(Trustindex, probado con 15.2): media y total de la ficha conectada y hasta 10 reseñas, de la más reciente a la más
antigua. Respeta las reseñas ocultas y el filtro del plugin. En la versión gratuita las reseñas nuevas se descargan a
mano desde *My Reviews*. Usar 15.1 o posterior: las anteriores tienen un fallo de seguridad (CVE-2026-110708).

Alternativa con clave, solo si el plugin no tiene contenido (`inc/google-reviews.php`): Places API (New). Hacen falta
una clave de API y el Place ID, en *Ajustes › Power Athletes* (la clave también puede ir en `wp-config.php` como
`PA_GOOGLE_API_KEY`).
- Google prohíbe guardar en caché valoraciones y reseñas, así que se piden desde el servidor cuando el visitante
  llega al bloque. Cada carga es una consulta facturable, con un máximo diario configurable (30 por defecto).
- La API devuelve como mucho 5 reseñas; el resto se ve en la ficha con el botón.
- La cuenta de Google Cloud debe ser la del propio negocio: con facturación en el EEE, las condiciones solo permiten
  mostrar datos de los establecimientos del cliente.
- [Atribución](https://developers.google.com/maps/documentation/places/web-service/policies) y
  [usos permitidos en el EEE](https://cloud.google.com/terms/maps-platform/eea-places-api-permitted-uses).

**Instagram** (`inc/instagram.php`): API oficial con un token de la cuenta (tiene que ser profesional), que se pega en
*Ajustes › Power Athletes*, donde están los pasos. WP-Cron lee las publicaciones cada hora y guarda miniaturas de 640 px
en `uploads/pa-instagram`. Si falla, se mantienen las últimas publicaciones hasta 7 días.
- Las apps creadas desde finales de 2026 solo tienen el
  [inicio de sesión unificado](https://developers.facebook.com/documentation/instagram-platform/instagram-api-with-instagram-login/migration-guide):
  `graph.facebook.com`, permiso `instagram_basic`. No hay renovación; si la configuración de Meta pone caducidad, hay que
  generar otro token.
- Los tokens de apps anteriores (empiezan por `IG`) siguen funcionando con `graph.instagram.com` y se renuevan solos.
- Si Meta no devuelve la cuenta asignada, se escribe su ID en Ajustes. Con varias cuentas se usa la de la URL de
  Instagram de Ajustes.

Sin contenido, estos bloques no se muestran a los visitantes; los editores ven un aviso.

## SEO

Título y descripción por página, canonical, Open Graph y Twitter (imagen destacada o la imagen por
defecto), `noindex` para las legales, datos estructurados `SportsActivityLocation` con los datos de
Ajustes, migas de pan según la jerarquía de páginas y `FAQPage` en las páginas con preguntas.
Sitemap: el de WordPress (`/wp-sitemap.xml`), sin usuarios y sin las páginas `noindex`.
Si se instala Yoast, Rank Math, SEOPress o AIOSEO, el tema les cede las etiquetas.

Rendimiento: fuentes locales con `preload`, CSS único, JS propio de 4 KB sin dependencias, imágenes
con `srcset` y carga diferida (la del hero con prioridad alta), sin emojis ni scripts de WordPress
innecesarios.

## Animaciones

Las mismas que la web en Next.js, en CSS + IntersectionObserver: entrada de la cabecera (zoom de la
foto y textos escalonados), aparición de secciones y tarjetas al hacer scroll, subrayado animado del
menú, desplegables y FAQ. Se desactivan con `prefers-reduced-motion`. En el editor no se animan.

## Desarrollo

```bash
cd wordpress/power-athletes
npm install
npm run build      # compila src/ (bloques y panel SEO) en build/
npm run start      # igual, en modo vigilancia
npm run icons      # regenera assets/icons.json desde lucide-static
npm run zip        # build + dist/power-athletes.zip
```

```
power-athletes/
  style.css, theme.json, functions.php
  templates/, parts/       plantillas y cabecera/pie (HTML de bloques)
  patterns/                patrones del insertador
  inc/                     PHP: bloques, SEO, ajustes, formulario, contenido inicial e importador
  src/blocks/<bloque>/     block.json, index.js (editor) y render.php (web)
  build/                   compilado (se versiona para poder instalar sin Node)
  assets/css/theme.css     estilos: copia de web/src/app/globals.css + adaptación a WordPress
  assets/js/front.js       animaciones, cabecera y formulario
  assets/fonts, images, brand
```

Todos los bloques son dinámicos (se pintan en PHP con `render.php`): si se cambia el diseño de un
bloque, se actualiza en todas las páginas sin tener que volver a guardarlas.
El contenido inicial está en `inc/demo-content.php`, escrito con funciones que generan bloques.

## Pendiente (igual que en la web Next.js)

Fotos que faltan (en el editor se ven como "Foto pendiente"), datos de contacto y fiscales, textos
legales definitivos, equipo y el contenido de las modalidades de evaluación.

## Modo mantenimiento

En **Ajustes › Power Athletes › Modo mantenimiento** se activa una pantalla de "Estamos preparando la nueva web" para los visitantes (responde con 503, así Google no la indexa). Los usuarios con sesión iniciada ven la web real, y también quien abra el **enlace de vista previa** (guarda una cookie 30 días). Mientras está activo, la barra superior muestra "Mantenimiento activado" en rojo.
