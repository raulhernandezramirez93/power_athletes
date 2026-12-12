import type { Metadata } from "next";
import { aboutContent, pages } from "@/content/pages";
import { getFacilities } from "@/lib/api";
import { breadcrumbJsonLd, pageMetadata } from "@/lib/seo";
import { PageHero } from "@/components/sections/PageHero";
import { CtaFinal, Features, Section, SectionHead, Split, StaticCards } from "@/components/sections/blocks";
import { JsonLd } from "@/components/ui/JsonLd";
import { Media } from "@/components/ui/Media";
import { RevealGroup, RevealItem } from "@/components/ui/Reveal";

const content = pages.quienesSomos;
const path = "/quienes-somos/";

export const metadata: Metadata = pageMetadata({ ...content.seo, path });

export default async function QuienesSomosPage() {
  const facilities = await getFacilities();
  const { philosophy, team } = aboutContent;

  return (
    <>
      <PageHero hero={content.hero} />

      <Section tone="light" labelledBy="filosofia-title">
        <SectionHead id="filosofia-title" eyebrow="Filosofía" title={philosophy.title} text={philosophy.text} layout="split" />
        <Features items={[...philosophy.items]} cols={4} />
      </Section>

      <Section tone="dark" labelledBy="equipo-title">
        <SectionHead id="equipo-title" eyebrow="Equipo" title={team.title} text={team.text} />
        <RevealGroup as="ul" className="grid grid--3">
          {team.members.map((m, i) => (
            <RevealItem as="li" key={i}>
              <div className="card">
                <div className="card__media">
                  <Media image={m.image} />
                </div>
                <div className="card__body">
                  <h3 className="card__title">{m.name}</h3>
                  <p className="card__text">{m.role}</p>
                </div>
              </div>
            </RevealItem>
          ))}
        </RevealGroup>
      </Section>

      <Split image={aboutContent.facilitiesImage} tone="graphite" reverse>
        <p className="eyebrow">Instalaciones</p>
        <h2>Un espacio pensado para el rendimiento</h2>
        <p className="lead">
          Zona de fuerza completamente equipada y zona de césped para el trabajo de velocidad, agilidad y salto, en
          Valencia.
        </p>
      </Split>

      <Section tone="dark">
        <StaticCards cards={facilities} cols={2} />
      </Section>

      <CtaFinal block={content.cta} />
      <JsonLd data={breadcrumbJsonLd([{ name: "Quiénes somos", path }])} />
    </>
  );
}
