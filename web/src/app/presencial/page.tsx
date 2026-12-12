import type { Metadata } from "next";
import { pages } from "@/content/pages";
import { getFacilities, getPeriods, getPresencialMethod, getPresencialServices, getServicePage } from "@/lib/api";
import { breadcrumbJsonLd, pageMetadata, serviceJsonLd } from "@/lib/seo";
import { PageHero } from "@/components/sections/PageHero";
import {
  CardGrid,
  CtaFinal,
  Section,
  SectionHead,
  SplitContained,
  StaticCards,
  Steps,
} from "@/components/sections/blocks";
import { Button } from "@/components/ui/Button";
import { JsonLd } from "@/components/ui/JsonLd";
import { Icon } from "@/components/ui/Icon";

const content = pages.presencial;
const path = "/presencial/";

export const metadata: Metadata = pageMetadata({ ...content.seo, path });

export default async function PresencialPage() {
  const [services, periods, method, facilities, evaluations] = await Promise.all([
    getPresencialServices(),
    getPeriods(),
    getPresencialMethod(),
    getFacilities(),
    getServicePage("evaluaciones"),
  ]);
  const trainingModes = services.filter((s) => s.slug !== "evaluaciones");
  const evaluationCard = services.find((s) => s.slug === "evaluaciones");

  return (
    <>
      <PageHero hero={content.hero} />

      <Section tone="light">
        <SectionHead
          eyebrow="Tu deporte. Tu objetivo."
          title="Un entrenamiento con dirección"
          text="Conocemos tu punto de partida y organizamos el trabajo según tu nivel, tus necesidades y el momento de la temporada."
          layout="split"
        />
      </Section>

      <Section tone="dark" id="modalidades" labelledBy="modalidades-title">
        <SectionHead id="modalidades-title" eyebrow="Modalidades" title="Elige cómo quieres entrenar" />
        <CardGrid cards={trainingModes} cols={2} />
      </Section>

      {evaluationCard && evaluations && (
        <Section tone="light" labelledBy="evaluaciones-title">
          <SplitContained image={evaluationCard.image}>
            <p className="eyebrow">Evaluaciones</p>
            <h2 id="evaluaciones-title">Conoce tu punto de partida. Decide qué trabajar.</h2>
            <p className="lead" style={{ marginTop: 16 }}>
              Evaluamos tus capacidades para orientar la preparación y seguir tu evolución. Dos modalidades:
              Rendimiento y Rendimiento Plus.
            </p>
            <ul className="inline-features" style={{ marginTop: 28 }}>
              {evaluations.intro.points.map((p) => (
                <li key={p.title}>
                  {p.icon && <Icon name={p.icon} />}
                  {p.title}
                </li>
              ))}
            </ul>
            <div className="btn-row" style={{ marginTop: 28 }}>
              <Button cta={{ label: "Ver evaluaciones", href: "/presencial/evaluaciones/" }} arrow />
            </div>
          </SplitContained>
        </Section>
      )}

      <Section tone="dark" labelledBy="periodos-title">
        <SectionHead
          id="periodos-title"
          eyebrow="Periodos transitorios"
          title="Prepara la siguiente etapa"
          text="Pretemporada, Clínic de Navidad y Pascua: bloques concretos para los momentos clave del año."
          layout="split"
        />
        <CardGrid
          cols={3}
          cards={periods.map((p) => ({
            slug: p.slug,
            title: p.title,
            excerpt: p.excerpt,
            href: `/periodos-transitorios/#${p.slug}`,
            image: p.image,
            ctaLabel: "Ver detalles",
          }))}
        />
      </Section>

      <Section tone="graphite" labelledBy="metodo-title">
        <SectionHead id="metodo-title" eyebrow="Metodología" title="Así trabajamos contigo" />
        <Steps items={method} />
      </Section>

      <Section tone="dark" labelledBy="instalaciones-title">
        <SectionHead
          id="instalaciones-title"
          eyebrow="Instalaciones"
          title="El entorno también entrena"
          text="Un espacio pensado para el rendimiento: zona de fuerza y zona de césped para el trabajo de velocidad y agilidad."
          layout="split"
        />
        <StaticCards cards={facilities} cols={2} />
      </Section>

      <CtaFinal block={content.cta} />
      <JsonLd
        data={[
          breadcrumbJsonLd([{ name: "Presencial", path }]),
          serviceJsonLd({ name: "Preparación física presencial", description: content.seo.description, path }),
        ]}
      />
    </>
  );
}
