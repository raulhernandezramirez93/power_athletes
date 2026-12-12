import type { Metadata } from "next";
import { Laptop, Layers } from "lucide-react";
import { pages } from "@/content/pages";
import { getAdvisory, getPeriods, getPresencialServices, getPrograms } from "@/lib/api";
import { pageMetadata } from "@/lib/seo";
import { PageHero } from "@/components/sections/PageHero";
import { CardGrid, CtaFinal, Points, Section, SectionHead, Split, SplitContained } from "@/components/sections/blocks";
import { Button } from "@/components/ui/Button";
import { Reveal } from "@/components/ui/Reveal";
import { pending } from "@/content/media";

const content = pages.home;

export const metadata: Metadata = {
  ...pageMetadata({ ...content.seo, path: "/" }),
  title: { absolute: content.seo.title },
};

export default async function HomePage() {
  const [services, periods, programs, advisory] = await Promise.all([
    getPresencialServices(),
    getPeriods(),
    getPrograms(),
    getAdvisory(),
  ]);

  return (
    <>
      <PageHero hero={content.hero} variant="home" />

      <Section tone="dark" labelledBy="servicios-title">
        <SectionHead
          id="servicios-title"
          eyebrow="Servicio presencial"
          title="Preparación física para deportistas"
          text="Programas personalizados y basados en la evidencia para mejorar el rendimiento, la salud y la disponibilidad competitiva."
        />
        <CardGrid cards={services} cols={3} />
      </Section>

      <Section tone="light" labelledBy="periodos-title">
        <SectionHead
          id="periodos-title"
          eyebrow="Periodos transitorios"
          title="Los momentos clave de la temporada"
          text="Programas presenciales para las fases que más cuentan: llegar preparado, no perder lo construido y rematar la temporada."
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
        <div className="section-actions section-actions--center">
          <Button cta={{ label: "Ver periodos transitorios", href: "/periodos-transitorios/" }} variant="outline" arrow />
        </div>
      </Section>

      <Split
        tone="graphite"
        reverse
        image={pending("Deportista consultando su plan de entrenamiento en el portátil", "Portátil con la plataforma de entrenamiento, deportista desenfocado.", "split")}
      >
        <p className="eyebrow">Servicio online</p>
        <h2>Tu entrenamiento. En tu bolsillo.</h2>
        <p className="lead">
          Accede a asesoramiento profesional y programas online con la misma metodología de Power Athletes, estés donde
          estés.
        </p>
        <ul className="inline-features">
          <li>
            <Laptop aria-hidden="true" /> Asesoramiento online
          </li>
          <li>
            <Layers aria-hidden="true" /> Programas online
          </li>
        </ul>
        <div className="btn-row">
          <Button cta={{ label: "Servicio online", href: "/online/" }} arrow />
        </div>
      </Split>

      <Section tone="dark" labelledBy="programas-title">
        <SectionHead
          id="programas-title"
          eyebrow="Programas online"
          title="Elige tu programa"
          text="Planes estructurados y progresivos para entrenar con un objetivo claro."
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

      <Section tone="graphite" labelledBy="asesoramiento-title">
        <SplitContained
          image={pending("Entrenadora revisando con una deportista los datos de su sesión", "Entrenador y deportista revisando una tablet.", "card")}
        >
          <p className="eyebrow">Asesoramiento online</p>
          <h2 id="asesoramiento-title">Un entrenador contigo, aunque no estés aquí</h2>
          <p className="lead" style={{ marginTop: 16 }}>
            Diseñamos tu planificación de forma individual y la ajustamos contigo semana a semana.
          </p>
          <div style={{ marginTop: 36 }}>
            <Points items={advisory.pillars} />
          </div>
          <div className="btn-row" style={{ marginTop: 28 }}>
            <Button cta={{ label: "Ver asesoramiento", href: "/online/asesoramiento/" }} arrow />
          </div>
        </SplitContained>
      </Section>

      <Section tone="light" labelledBy="quienes-title">
        <SplitContained
          reverse
          image={pending("Instalaciones de Power Athletes: zona de fuerza y césped", "Plano general real del centro.", "card")}
        >
          <Reveal>
            <p className="eyebrow">Quiénes somos</p>
            <h2 id="quienes-title">Un centro hecho para deportistas</h2>
            <p className="lead" style={{ marginTop: 16 }}>
              Power Athletes es un centro de preparación física en Valencia especializado en el rendimiento deportivo.
              Acompañamos a deportistas de distintos niveles con un enfoque profesional, individualizado y basado en la
              evidencia.
            </p>
            <div className="btn-row" style={{ marginTop: 28 }}>
              <Button cta={{ label: "Conocer más", href: "/quienes-somos/" }} variant="outline" arrow />
            </div>
          </Reveal>
        </SplitContained>
      </Section>

      <CtaFinal block={content.cta} />
    </>
  );
}
