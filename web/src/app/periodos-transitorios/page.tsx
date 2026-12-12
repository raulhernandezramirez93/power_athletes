import type { Metadata } from "next";
import { pages } from "@/content/pages";
import { getPeriods, getPeriodsMethod, getPeriodsWhy } from "@/lib/api";
import { breadcrumbJsonLd, pageMetadata, serviceJsonLd } from "@/lib/seo";
import { PageHero } from "@/components/sections/PageHero";
import { CtaFinal, Features, Section, SectionHead } from "@/components/sections/blocks";
import { Button } from "@/components/ui/Button";
import { JsonLd } from "@/components/ui/JsonLd";
import { Media } from "@/components/ui/Media";
import { RevealGroup, RevealItem } from "@/components/ui/Reveal";

const content = pages.periodos;
const path = "/periodos-transitorios/";

export const metadata: Metadata = pageMetadata({ ...content.seo, path });

export default async function PeriodosPage() {
  const [periods, method, why] = await Promise.all([getPeriods(), getPeriodsMethod(), getPeriodsWhy()]);

  return (
    <>
      <PageHero hero={content.hero} />

      <Section tone="dark" labelledBy="periodos-title">
        <SectionHead
          id="periodos-title"
          eyebrow="Calendario"
          title="Nuestros periodos transitorios"
          text="Tres momentos del año, tres objetivos distintos. Fechas y plazas se anuncian antes de cada periodo."
          layout="split"
        />
        <RevealGroup as="ul" className="grid grid--3">
          {periods.map((p) => (
            <RevealItem as="li" key={p.slug}>
              <article id={p.slug} className="card" style={{ scrollMarginTop: "calc(var(--header) + 24px)" }}>
                <div className="card__media">
                  <Media image={p.image} />
                </div>
                <div className="card__body">
                  <h3 className="card__title">{p.title}</h3>
                  <p className="card__text">{p.description}</p>
                  <dl className="period-objective">
                    <dt>Objetivo</dt>
                    <dd>{p.objective}</dd>
                    {p.when && (
                      <>
                        <dt>Fechas</dt>
                        <dd>{p.when}</dd>
                      </>
                    )}
                  </dl>
                  <div className="card__footer">
                    <Button
                      cta={{ label: `Reservar ${p.title.split(" ")[0].toLowerCase()}`, href: `/contacto/?servicio=periodos-transitorios&periodo=${p.slug}` }}
                    />
                  </div>
                </div>
              </article>
            </RevealItem>
          ))}
        </RevealGroup>
      </Section>

      <Section tone="light" labelledBy="metodo-title">
        <SectionHead
          id="metodo-title"
          eyebrow="Metodología"
          title="Cómo los organizamos"
          text="Una metodología estructurada y adaptable, que respeta tu calendario y optimiza tu preparación en cada fase."
          layout="split"
        />
        <Features items={method} cols={4} />
      </Section>

      <Section tone="graphite" labelledBy="why-title">
        <SectionHead id="why-title" eyebrow="Ventajas" title="¿Por qué elegirlos?" />
        <Features items={why} cols={4} />
      </Section>

      <CtaFinal block={content.cta} />
      <JsonLd
        data={[
          breadcrumbJsonLd([{ name: "Periodos transitorios", path }]),
          serviceJsonLd({ name: "Periodos transitorios", description: content.seo.description, path }),
        ]}
      />
    </>
  );
}
