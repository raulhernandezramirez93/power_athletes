import type { Metadata } from "next";
import { notFound } from "next/navigation";
import { getServicePage } from "@/lib/api";
import { pageMetadata } from "@/lib/seo";
import { ServicePageView } from "../ServicePageView";

const slug = "evaluaciones";

export async function generateMetadata(): Promise<Metadata> {
  const page = await getServicePage(slug);
  return page ? pageMetadata({ ...page.seo, path: `/presencial/${slug}/` }) : {};
}

export default async function Page() {
  const page = await getServicePage(slug);
  if (!page) notFound();
  return <ServicePageView page={page} />;
}
