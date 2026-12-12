import Link from "next/link";
import { ArrowRight, Check } from "lucide-react";
import type { CtaBlock, Feature, ServiceCard, Step } from "@/types/content";
import { Media } from "@/components/ui/Media";
import { Icon } from "@/components/ui/Icon";
import { Button } from "@/components/ui/Button";
import { Reveal, RevealGroup, RevealItem } from "@/components/ui/Reveal";

type Tone = "dark" | "graphite" | "light" | "white";

export function Section({
  tone = "dark",
  children,
  id,
  labelledBy,
}: {
  tone?: Tone;
  children: React.ReactNode;
  id?: string;
  labelledBy?: string;
}) {
  return (
    <section id={id} className={`section section--${tone}`} aria-labelledby={labelledBy}>
      <div className="container">{children}</div>
    </section>
  );
}

export function SectionHead({
  eyebrow,
  title,
  text,
  id,
  layout = "stack",
}: {
  eyebrow?: string;
  title: string;
  text?: string;
  id?: string;
  layout?: "stack" | "split" | "center";
}) {
  return (
    <Reveal className={`section-head${layout !== "stack" ? ` section-head--${layout}` : ""}`}>
      <div>
        {eyebrow && <p className="eyebrow">{eyebrow}</p>}
        <h2 id={id}>{title}</h2>
      </div>
      {text && <p className="lead">{text}</p>}
    </Reveal>
  );
}

export function CardGrid({
  cards,
  cols = 3,
  headingLevel = 3,
}: {
  cards: ServiceCard[];
  cols?: 2 | 3 | 4;
  headingLevel?: 2 | 3;
}) {
  const H = `h${headingLevel}` as "h2" | "h3";
  return (
    <RevealGroup as="ul" className={`grid grid--${cols}`}>
      {cards.map((card) => (
        <RevealItem as="li" key={card.slug}>
          <Link href={card.href} className="card">
            <div className="card__media">
              <Media image={card.image} sizes="(max-width: 767px) 100vw, 33vw" />
            </div>
            <div className="card__body">
              <H className="card__title">{card.title}</H>
              <p className="card__text">{card.excerpt}</p>
              <div className="card__footer">
                <span className="card__arrow">
                  {card.ctaLabel ?? "Saber más"}
                  <ArrowRight aria-hidden="true" />
                </span>
              </div>
            </div>
          </Link>
        </RevealItem>
      ))}
    </RevealGroup>
  );
}

/** Tarjetas sin enlace (instalaciones, etc.). */
export function StaticCards({ cards, cols = 2 }: { cards: ServiceCard[]; cols?: 2 | 3 }) {
  return (
    <RevealGroup as="ul" className={`grid grid--${cols}`}>
      {cards.map((card) => (
        <RevealItem as="li" key={card.slug}>
          <div className="card">
            <div className="card__media">
              <Media image={card.image} />
            </div>
            <div className="card__body">
              <h3 className="card__title">{card.title}</h3>
              <p className="card__text">{card.excerpt}</p>
            </div>
          </div>
        </RevealItem>
      ))}
    </RevealGroup>
  );
}

export function Features({ items, cols = 4 }: { items: Feature[]; cols?: 3 | 4 | 6 }) {
  return (
    <RevealGroup as="ul" className={`features features--${cols}`}>
      {items.map((f) => (
        <RevealItem as="li" key={f.title} className="feature">
          {f.icon && <Icon name={f.icon} className="feature__icon" />}
          <h3 className="feature__title">{f.title}</h3>
          <p className="feature__text">{f.text}</p>
        </RevealItem>
      ))}
    </RevealGroup>
  );
}

export function Points({ items }: { items: Feature[] }) {
  return (
    <ul className="point-list">
      {items.map((f) => (
        <li key={f.title} className="point">
          <span className="point__icon">{f.icon && <Icon name={f.icon} />}</span>
          <div>
            <h3 className="point__title">{f.title}</h3>
            <p className="point__text">{f.text}</p>
          </div>
        </li>
      ))}
    </ul>
  );
}

export function CheckList({ items }: { items: Feature[] }) {
  return (
    <ul className="check-list">
      {items.map((f) => (
        <li key={f.title}>
          <Check aria-hidden="true" />
          <span>
            <strong>{f.title}.</strong> {f.text}
          </span>
        </li>
      ))}
    </ul>
  );
}

export function Steps({ items }: { items: Step[] }) {
  return (
    <RevealGroup as="ol" className="steps">
      {items.map((s, i) => (
        <RevealItem as="li" key={s.title} className="step">
          <span className="step__num">{String(i + 1).padStart(2, "0")}</span>
          <h3 className="step__title">{s.title}</h3>
          <p className="step__text">{s.text}</p>
        </RevealItem>
      ))}
    </RevealGroup>
  );
}

/** Bloque partido 50/50 con imagen a sangre. */
export function Split({
  image,
  reverse = false,
  tone = "dark",
  children,
}: {
  image: ServiceCard["image"];
  reverse?: boolean;
  tone?: Tone;
  children: React.ReactNode;
}) {
  return (
    <section className={`section--${tone}`}>
      <div className={`split${reverse ? " split--reverse" : ""}`}>
        <div className="split__media">
          <Media image={image} sizes="(max-width: 1023px) 100vw, 50vw" />
        </div>
        <Reveal className="split__content">{children}</Reveal>
      </div>
    </section>
  );
}

/** Imagen + texto dentro del contenedor. */
export function SplitContained({
  image,
  reverse = false,
  children,
}: {
  image: ServiceCard["image"];
  reverse?: boolean;
  children: React.ReactNode;
}) {
  return (
    <div className={`split-contained${reverse ? " split-contained--reverse" : ""}`}>
      <Reveal className="split-contained__media">
        <Media image={image} sizes="(max-width: 1023px) 100vw, 50vw" />
      </Reveal>
      <Reveal delay={0.1}>{children}</Reveal>
    </div>
  );
}

export function CtaFinal({
  block,
  secondary,
  image,
}: {
  block: CtaBlock;
  secondary?: CtaBlock["cta"];
  image?: ServiceCard["image"];
}) {
  return (
    <section className={`cta-final${image ? " cta-final--image" : ""}`} aria-labelledby="cta-final-title">
      {image && (
        <div className="cta-final__media" aria-hidden="true">
          <Media image={{ ...image, alt: "" }} sizes="100vw" />
        </div>
      )}
      <div className="container">
        <Reveal className="cta-final__inner">
          <h2 id="cta-final-title">{block.title}</h2>
          <p className="lead">{block.text}</p>
          <div className="btn-row">
            <Button cta={block.cta} arrow />
            {secondary && <Button cta={secondary} variant="secondary" />}
          </div>
        </Reveal>
      </div>
    </section>
  );
}
