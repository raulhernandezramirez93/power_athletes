/**
 * Capa de acceso a contenido.
 *
 * Hoy lee los ficheros tipados de `src/content`. Cuando exista la API de
 * Django, estas funciones harán `fetch` a los endpoints equivalentes (se
 * ejecutan en build, así que la web seguirá siendo estática). Los componentes
 * no tienen que cambiar.
 *
 * Endpoints previstos:
 *   GET /api/site/                    -> getSite()
 *   GET /api/services/?channel=...    -> getPresencialServices(), getOnlineServices()
 *   GET /api/service-pages/{slug}/    -> getServicePage()
 *   GET /api/periods/                 -> getPeriods()
 *   GET /api/programs/                -> getPrograms()
 *   GET /api/programs/{slug}/         -> getProgram()
 */
import { site } from "@/content/site";
import { facilities, presencialMethod, presencialServices, servicePages } from "@/content/presencial";
import { periods, periodsMethod, periodsWhy } from "@/content/periods";
import { advisoryFactors, advisoryPillars, advisoryProcess, onlineServices } from "@/content/online";
import { programComparisonRows, programs } from "@/content/programs";

export const getSite = async () => site;

export const getPresencialServices = async () => presencialServices;
export const getPresencialMethod = async () => presencialMethod;
export const getFacilities = async () => facilities;
export const getServicePage = async (slug: string) => servicePages.find((p) => p.slug === slug) ?? null;

export const getPeriods = async () => periods;
export const getPeriodsMethod = async () => periodsMethod;
export const getPeriodsWhy = async () => periodsWhy;

export const getOnlineServices = async () => onlineServices;
export const getAdvisory = async () => ({
  factors: advisoryFactors,
  pillars: advisoryPillars,
  process: advisoryProcess,
});

export const getPrograms = async () => programs;
export const getProgram = async (slug: string) => programs.find((p) => p.slug === slug) ?? null;
export const getProgramComparisonRows = async () => programComparisonRows;

/** Opciones del selector "Servicio de interés" del formulario de contacto. */
export const getContactServiceOptions = async () => [
  { value: "individual", label: "Entrenamiento individual" },
  { value: "grupos", label: "Entrenamiento en grupos" },
  { value: "evaluaciones", label: "Evaluaciones" },
  { value: "periodos-transitorios", label: "Periodos transitorios" },
  { value: "asesoramiento-online", label: "Asesoramiento online" },
  ...programs.map((p) => ({ value: `programa-${p.slug}`, label: p.name })),
  { value: "visita", label: "Visitar el centro" },
  { value: "otro", label: "Otro" },
];
