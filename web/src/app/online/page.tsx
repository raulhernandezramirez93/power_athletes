import type { Metadata } from "next";
import { pages } from "@/content/pages";
import { getAdvisory, getOnlineServices, getPrograms } from "@/lib/api";
import { breadcrumbJsonLd, pageMetadata, serviceJsonLd } from "@/lib/seo";
import { PageHero } from "@/components/sections/PageHero";
import { CardGrid, CtaFinal, Section, SectionHead, Steps } from "@/components/sections/blocks";
import { JsonLd } from "@/components/ui/JsonLd";

const content = pages.online;
const path = "/online/";

export const metadata: Metadata = pageMetadata({ ...content.seo, path });

export default async function OnlinePage() {
  const [services, programs, advisory] = await Promise.all([getOnlineServices(), getPrograms(), getAdvisory()]);

  return (
    <>
      <PageHero hero={content.hero} />

      <Section tone="dark" labelledBy="opciones-title">
        <SectionHead
          id="opciones-title"
          eyebrow="Dos formas de entrenar online"
          title="Asesoramiento y programas"
          text="Con el asesoramiento, un entrenador diseña y ajusta tu plan contigo. Con los programas, sigues un plan estructurado por objetivos a tu ritmo."
          layout="split"
        />
        <CardGrid cards={services} cols={2} />
      </Section>

      <Section tone="light" labelledBy="catalogo-title">
        <SectionHead
          id="catalogo-title"
          eyebrow="Catálogo"
          title="Programas online"
          text="Cuatro programas para cuatro objetivos."
          layout="split"
        />
        <CardGrid
          cols={4}
          cards={programs.map((p) => ({
            slug: p.slug,
            title: p.shortName,
            excerpt: p.excerpt,
            href: `/online/programas/${p.slug}/`,
            image: p.cardImage,
            ctaLabel: "Ver programa",
          }))}
        />
      </Section>

      <Section tone="graphite" labelledBy="proceso-title">
        <SectionHead id="proceso-title" eyebrow="Asesoramiento" title="Cómo empezamos" />
        <Steps items={advisory.process} />
      </Section>

      <CtaFinal block={content.cta} />
      <JsonLd
        data={[
          breadcrumbJsonLd([{ name: "Online", path }]),
          serviceJsonLd({ name: "Preparación física online", description: content.seo.description, path }),
        ]}
      />
    </>
  );
}
