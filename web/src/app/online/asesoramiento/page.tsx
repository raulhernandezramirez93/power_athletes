import type { Metadata } from "next";
import { pages } from "@/content/pages";
import { pending } from "@/content/media";
import { getAdvisory } from "@/lib/api";
import { breadcrumbJsonLd, pageMetadata, serviceJsonLd } from "@/lib/seo";
import { PageHero } from "@/components/sections/PageHero";
import { CtaFinal, Features, Points, Section, SectionHead, SplitContained, Steps } from "@/components/sections/blocks";
import { JsonLd } from "@/components/ui/JsonLd";

const content = pages.asesoramiento;
const path = "/online/asesoramiento/";

export const metadata: Metadata = pageMetadata({ ...content.seo, path });

export default async function AsesoramientoPage() {
  const advisory = await getAdvisory();

  return (
    <>
      <PageHero hero={content.hero} />

      <Section tone="dark" labelledBy="factores-title">
        <SectionHead
          id="factores-title"
          eyebrow="Personalización"
          title="Qué tenemos en cuenta"
          text="Diseñamos tu planificación de forma individual, teniendo en cuenta todos los factores que influyen en tu rendimiento."
        />
        <Features items={advisory.factors} cols={6} />
      </Section>

      <Section tone="light" labelledBy="metodo-title">
        <SplitContained
          image={pending("Entrenador revisando con una deportista los datos en una tablet", "Entrenador y deportista con tablet, césped.", "card")}
        >
          <p className="eyebrow">Metodología</p>
          <h2 id="metodo-title">Planificación, seguimiento y ajustes</h2>
          <p className="lead" style={{ marginTop: 16 }}>
            Un proceso claro, estructurado y flexible para que entrenes con dirección, confianza y resultados.
          </p>
          <div style={{ marginTop: 36 }}>
            <Points items={advisory.pillars} />
          </div>
        </SplitContained>
      </Section>

      <Section tone="dark" labelledBy="proceso-title">
        <SectionHead
          id="proceso-title"
          eyebrow="Proceso"
          title="El proceso, paso a paso"
          text="Así empezamos a trabajar contigo en el asesoramiento online."
        />
        <Steps items={advisory.process} />
      </Section>

      <CtaFinal block={content.cta} />
      <JsonLd
        data={[
          breadcrumbJsonLd([
            { name: "Online", path: "/online/" },
            { name: "Asesoramiento online", path },
          ]),
          serviceJsonLd({ name: "Asesoramiento online", description: content.seo.description, path }),
        ]}
      />
    </>
  );
}
