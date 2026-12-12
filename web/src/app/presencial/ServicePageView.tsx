import type { ServicePage } from "@/types/content";
import { PageHero } from "@/components/sections/PageHero";
import { CtaFinal, Features, Points, Section, SectionHead, Steps } from "@/components/sections/blocks";
import { JsonLd } from "@/components/ui/JsonLd";
import { Reveal } from "@/components/ui/Reveal";
import { breadcrumbJsonLd, serviceJsonLd } from "@/lib/seo";
import { getPresencialMethod } from "@/lib/api";

/** Plantilla común para Individual, Grupos y Evaluaciones. */
export async function ServicePageView({ page }: { page: ServicePage }) {
  const method = await getPresencialMethod();
  const path = `/presencial/${page.slug}/`;

  return (
    <>
      <PageHero hero={page.hero} />

      <Section tone="light" labelledBy="intro-title">
        <div className="split-contained" style={{ alignItems: "start" }}>
          <Reveal>
            <p className="eyebrow">{page.title}</p>
            <h2 id="intro-title">{page.intro.title}</h2>
            <p className="lead" style={{ marginTop: 16 }}>
              {page.intro.text}
            </p>
          </Reveal>
          <Reveal delay={0.1}>
            <Points items={page.intro.points} />
          </Reveal>
        </div>
      </Section>

      {page.sections.map((s, i) => (
        <Section key={s.title} tone={i % 2 === 0 ? "dark" : "graphite"}>
          <SectionHead title={s.title} text={s.text} />
          <Features items={s.items} cols={s.items.length === 2 ? 3 : 4} />
        </Section>
      ))}

      <Section tone="graphite" labelledBy="metodo-title">
        {page.steps ? (
          <>
            <SectionHead id="metodo-title" eyebrow="Proceso" title={page.steps.title} />
            <Steps items={page.steps.items} />
          </>
        ) : (
          <>
            <SectionHead id="metodo-title" eyebrow="Metodología" title="Así trabajamos contigo" />
            <Steps items={method} />
          </>
        )}
      </Section>

      <CtaFinal block={page.cta} />
      <JsonLd
        data={[
          breadcrumbJsonLd([
            { name: "Presencial", path: "/presencial/" },
            { name: page.title, path },
          ]),
          serviceJsonLd({ name: page.title, description: page.seo.description, path }),
        ]}
      />
    </>
  );
}
