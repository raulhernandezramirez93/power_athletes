// Genera assets/icons.json (nombre -> contenido interior del SVG) a partir de lucide-static.
// Lo usan el PHP (render de bloques) y el editor (selector de iconos).
import { readFileSync, writeFileSync } from "node:fs";
import { createRequire } from "node:module";
import path from "node:path";

const require = createRequire(import.meta.url);
const dir = path.join(path.dirname(require.resolve("lucide-static/package.json")), "icons");

// nombre en la web -> [icono lucide, etiqueta en el editor]
const map = {
  target: ["target", "Diana"],
  sliders: ["sliders-horizontal", "Ajustes"],
  "trending-up": ["trending-up", "Tendencia"],
  users: ["users", "Personas"],
  handshake: ["handshake", "Apretón de manos"],
  activity: ["activity", "Actividad"],
  "arrow-up": ["arrow-up", "Flecha arriba (salto)"],
  zap: ["zap", "Rayo (potencia)"],
  gauge: ["gauge", "Velocímetro"],
  shuffle: ["shuffle", "Cambio de dirección"],
  dumbbell: ["dumbbell", "Mancuerna"],
  layers: ["layers", "Capas"],
  "bar-chart": ["chart-column", "Gráfica"],
  "heart-pulse": ["heart-pulse", "Pulso"],
  calendar: ["calendar", "Calendario"],
  clock: ["clock", "Reloj"],
  refresh: ["refresh-cw", "Repetir"],
  clipboard: ["clipboard-list", "Lista"],
  laptop: ["laptop", "Portátil"],
  "map-pin": ["map-pin", "Ubicación"],
  mail: ["mail", "Email"],
  phone: ["phone", "Teléfono"],
  trophy: ["trophy", "Trofeo"],
  shield: ["shield", "Escudo"],
  check: ["check", "Check"],
  timer: ["timer", "Cronómetro"],
  medal: ["medal", "Medalla"],
  footprints: ["footprints", "Pisadas"],
  "message-circle": ["message-circle", "Mensaje"],
  star: ["star", "Estrella"],
  // Iconos de interfaz (no se ofrecen en el selector)
  "arrow-right": ["arrow-right", null],
  plus: ["plus", null],
  camera: ["camera", null],
  "calendar-days": ["calendar-days", null],
  search: ["search", null],
  "chevron-left": ["chevron-left", null],
  "chevron-right": ["chevron-right", null],
};

const icons = {};
for (const [name, [file, label]] of Object.entries(map)) {
  const svg = readFileSync(path.join(dir, `${file}.svg`), "utf8");
  const inner = svg
    .replace(/<!--[\s\S]*?-->/g, "")
    .replace(/^[\s\S]*?<svg[^>]*>/, "")
    .replace(/<\/svg>[\s\S]*$/, "")
    .replace(/\s*\n\s*/g, "")
    .trim();
  icons[name] = { label, svg: inner };
}

// Logotipos simples de redes (lucide no incluye marcas)
icons.instagram = {
  label: "Instagram",
  svg: '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="0.8" fill="currentColor" stroke="none"/>',
};
icons.youtube = {
  label: "YouTube",
  svg: '<rect x="2.5" y="5" width="19" height="14" rx="4"/><path d="m10 9 5 3-5 3z" fill="currentColor" stroke="none"/>',
};

icons.reel = {
  label: null,
  svg: '<rect x="3" y="3" width="18" height="18" rx="5"/><path d="M3 8.2h18M8.3 3l3 5.2M14 3l3 5.2"/><path d="m10.3 11.4 5 3-5 3z" fill="currentColor"/>',
};

writeFileSync(new URL("../assets/icons.json", import.meta.url), JSON.stringify(icons, null, "\t") + "\n");
console.log(`${Object.keys(icons).length} iconos`);
