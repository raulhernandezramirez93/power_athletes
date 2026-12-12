import type { Metadata } from "next";
import Link from "next/link";
import { ArrowRight, CalendarDays } from "lucide-react";
import { pages } from "@/content/pages";
import { getProgramComparisonRows, getPrograms } from "@/lib/api";
import { formatDurations } from "@/lib/format";
import { absoluteUrl, breadcrumbJsonLd, pageMetadata } from "@/lib/seo";
import { PageHero } from "@/components/sections/PageHero";
import { CtaFinal, Section, SectionHead } from "@/components/sections/blocks";
import { JsonLd } from "@/components/ui/JsonLd";
import { Media } from "@/components/ui/Media";
import { Reveal, RevealGroup, RevealItem } from "@/components/ui/Reveal";

const content = pages.programas;
const path = "/online/programas/";

export const metadata: Metadata = pageMetadata({ ...content.seo, path });

export default async function ProgramasPage() {
  const [programs, rows] = await Promise.all([getPrograms(), getProgramComparisonRows()]);

  return (
    <>
      <PageHero hero={content.hero} />

      <Section tone="dark" id="programas" labelledBy="programas-title">
        <h2 id="programas-title" className="visually-hidden">
          Programas disponibles
        </h2>
        <RevealGroup as="ul" className="grid grid--2">
          {programs.map((p) => (
            <RevealItem as="li" key={p.slug}>
              <Link href={`/online/programas/${p.slug}/`} className="card card--row">
                <div className="card__media">
                  <Media image={p.cardImage} sizes="(max-width: 767px) 100vw, 25vw" />
                </div>
                <div className="card__body">
                  <h3 className="card__title">{p.shortName}</h3>
                  <p className="card__text">{p.excerpt}</p>
                  <p className="card__meta">
                    <CalendarDays aria-hidden="true" />
                    {formatDurations(p.durations)}
                  </p>
                  <div className="card__footer">
                    <span className="card__arrow">
                      Ver programa <ArrowRight aria-hidden="true" />
                    </span>
                  </div>
                </div>
              </Link>
            </RevealItem>
          ))}
        </RevealGroup>
      </Section>

      <Section tone="dark" labelledBy="comparativa-title">
        <SectionHead id="comparativa-title" eyebrow="Comparativa" title="Compara los programas" />
        <Reveal className="table-wrap">
          <table className="comparison">
            <caption className="visually-hidden">Comparativa de programas online</caption>
            <thead>
              <tr>
                <td />
                {programs.map((p) => (
                  <th key={p.slug} scope="col">
                    <Link href={`/online/programas/${p.slug}/`}>{p.shortName}</Link>
                  </th>
                ))}
              </tr>
            </thead>
            <tbody>
              {rows.map((row) => (
                <tr key={row.key}>
                  <th scope="row">{row.label}</th>
                  {programs.map((p) => (
                    <td key={p.slug}>
                      {row.key === "duration" ? formatDurations(p.durations) : p.comparison[row.key]}
                    </td>
                  ))}
                </tr>
              ))}
            </tbody>
          </table>
        </Reveal>
      </Section>

      <CtaFinal block={content.cta} />
      <JsonLd
        data={[
          breadcrumbJsonLd([
            { name: "Online", path: "/online/" },
            { name: "Programas", path },
          ]),
          {
            "@context": "https://schema.org",
            "@type": "ItemList",
            itemListElement: programs.map((p, i) => ({
              "@type": "ListItem",
              position: i + 1,
              url: absoluteUrl(`/online/programas/${p.slug}/`),
              name: p.name,
            })),
          },
        ]}
      />
    </>
  );
}
