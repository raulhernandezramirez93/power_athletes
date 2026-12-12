import type { MetadataRoute } from "next";
import { getPrograms } from "@/lib/api";
import { absoluteUrl } from "@/lib/seo";

export const dynamic = "force-static";

export default async function sitemap(): Promise<MetadataRoute.Sitemap> {
  const programs = await getPrograms();
  const routes: { path: string; priority: number }[] = [
    { path: "/", priority: 1 },
    { path: "/presencial/", priority: 0.9 },
    { path: "/presencial/individual/", priority: 0.8 },
    { path: "/presencial/grupos/", priority: 0.8 },
    { path: "/presencial/evaluaciones/", priority: 0.8 },
    { path: "/periodos-transitorios/", priority: 0.8 },
    { path: "/online/", priority: 0.9 },
    { path: "/online/asesoramiento/", priority: 0.8 },
    { path: "/online/programas/", priority: 0.8 },
    ...programs.map((p) => ({ path: `/online/programas/${p.slug}/`, priority: 0.7 })),
    { path: "/quienes-somos/", priority: 0.6 },
    { path: "/contacto/", priority: 0.7 },
  ];
  return routes.map((r) => ({
    url: absoluteUrl(r.path),
    changeFrequency: "monthly",
    priority: r.priority,
  }));
}
