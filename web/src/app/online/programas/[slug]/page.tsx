import type { Metadata } from "next";
import { notFound } from "next/navigation";
import { getProgram, getPrograms } from "@/lib/api";
import { breadcrumbJsonLd, faqJsonLd, pageMetadata, serviceJsonLd } from "@/lib/seo";
import { PageHero } from "@/components/sections/PageHero";
import { CtaFinal, Features, Section, SectionHead, Split, Steps } from "@/components/sections/blocks";
import { FaqSection } from "@/components/sections/FaqSection";
import { JsonLd } from "@/components/ui/JsonLd";
import { RevealGroup, RevealItem } from "@/components/ui/Reveal";
import { Icon } from "@/components/ui/Icon";

export const dynamicParams = false;

export async function generateStaticParams() {
  const programs = await getPrograms();
  return programs.map((p) => ({ slug: p.slug }));
}

export async function generateMetadata({ params }: PageProps<"/online/programas/[slug]">): Promise<Metadata> {
  const { slug } = await params;
  const program = await getProgram(slug);
  if (!program) return {};
  return pageMetadata({ ...program.seo, path: `/online/programas/${slug}/` });
}

export default async function ProgramPage({ params }: PageProps<"/online/programas/[slug]">) {
  const { slug } = await params;
  const program = await getProgram(slug);
  if (!program) notFound();
  const path = `/online/programas/${slug}/`;
  const cta = { label: program.ctaLabel, href: program.hero.primaryCta?.href ?? "/contacto/" };

  return (
    <>
      <PageHero hero={program.hero} />

      <Section tone="dark" labelledBy="contenidos-title">
        <SectionHead
          id="contenidos-title"
          eyebrow="Contenidos"
          title={program.contents.title}
          text={program.contents.text}
        />
        <Features items={program.contents.items} cols={program.contents.items.length === 3 ? 3 : 4} />
      </Section>

      <Split image={program.audience.image} tone="light">
        <p className="eyebrow">Perfil</p>
        <h2>{program.audience.title}</h2>
        <p className="lead">{program.audience.text}</p>
        {program.audience.groups && (
          <ul className="point-list" style={{ marginTop: 36 }}>
            {program.audience.groups.map((g) => (
              <li key={g.title} className="point">
                <span className="point__icon">{g.icon && <Icon name={g.icon} />}</span>
                <div>
                  <h3 className="point__title">{g.title}</h3>
                  <p className="point__text">{g.text}</p>
                </div>
              </li>
            ))}
          </ul>
        )}
      </Split>

      {program.methodology && (
        <Section tone="graphite" labelledBy="metodo-title">
          <SectionHead id="metodo-title" eyebrow="Metodología" title={program.methodology.title} text={program.methodology.text} />
          <Steps items={program.methodology.items} />
        </Section>
      )}

      <Section tone="dark" labelledBy="duracion-title">
        <SectionHead
          id="duracion-title"
          eyebrow="Duración"
          title="Elige la duración"
          text="Elige la duración que mejor se adapta a tu calendario y a tus objetivos."
        />
        <RevealGroup as="ul" className="durations">
          {program.durations.map((d) => (
            <RevealItem as="li" key={d.label} className="duration">
              <p className="duration__label">{d.label}</p>
              {d.description && <p className="duration__text">{d.description}</p>}
            </RevealItem>
          ))}
        </RevealGroup>
      </Section>

      <FaqSection faqs={program.faqs} subject={`el ${program.name}`} />

      <CtaFinal
        block={{
          title: program.ctaLabel,
          text: `Solicita información del ${program.name} y te ayudamos a elegir la duración adecuada.`,
          cta,
        }}
        secondary={{ label: "Comparar programas", href: "/online/programas/" }}
      />

      <JsonLd
        data={[
          breadcrumbJsonLd([
            { name: "Online", path: "/online/" },
            { name: "Programas", path: "/online/programas/" },
            { name: program.name, path },
          ]),
          serviceJsonLd({ name: program.name, description: program.seo.description, path }),
          faqJsonLd(program.faqs),
        ]}
      />
    </>
  );
}
