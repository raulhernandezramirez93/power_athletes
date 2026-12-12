import type { Faq } from "@/types/content";
import { Reveal } from "@/components/ui/Reveal";
import { FaqList } from "./Faq";

export function FaqSection({ faqs, subject }: { faqs: Faq[]; subject: string }) {
  return (
    <section className="section section--light" aria-labelledby="faq-title">
      <div className="container faq-layout">
        <Reveal className="section-head">
          <p className="eyebrow">Dudas</p>
          <h2 id="faq-title">Preguntas frecuentes</h2>
          <p className="lead">Lo que más nos preguntan sobre {subject}.</p>
        </Reveal>
        <Reveal delay={0.1}>
          <FaqList faqs={faqs} />
        </Reveal>
      </div>
    </section>
  );
}
