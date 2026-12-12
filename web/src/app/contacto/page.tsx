import type { Metadata } from "next";
import { Suspense } from "react";
import { pages } from "@/content/pages";
import { pending } from "@/content/media";
import { site } from "@/content/site";
import { getContactServiceOptions } from "@/lib/api";
import { breadcrumbJsonLd, pageMetadata } from "@/lib/seo";
import { PageHero } from "@/components/sections/PageHero";
import { Points, Split } from "@/components/sections/blocks";
import { Button } from "@/components/ui/Button";
import { JsonLd } from "@/components/ui/JsonLd";
import { Reveal } from "@/components/ui/Reveal";
import type { Feature } from "@/types/content";
import { ContactForm } from "./ContactForm";

const content = pages.contacto;
const path = "/contacto/";

export const metadata: Metadata = pageMetadata({ ...content.seo, path });

export default async function ContactoPage() {
  const options = await getContactServiceOptions();
  const channels: Feature[] = [
    ...(site.email ? [{ icon: "mail" as const, title: "Email", text: site.email }] : []),
    ...(site.phone ? [{ icon: "phone" as const, title: "Teléfono", text: site.phone }] : []),
    {
      icon: "map-pin",
      title: "Centro de entrenamiento",
      text: site.address.street ? `${site.address.street}, ${site.address.locality}` : site.address.locality,
    },
  ];

  return (
    <>
      <PageHero hero={content.hero} variant="compact" />

      <section className="section section--light" aria-labelledby="form-title">
        <div className="container contact-layout">
          <Reveal>
            <p className="eyebrow">Formulario</p>
            <h2 id="form-title">Escríbenos</h2>
            <p className="lead" style={{ marginTop: 16 }}>
              Completa el formulario y nos pondremos en contacto contigo lo antes posible.
            </p>
            <Suspense fallback={null}>
              <ContactForm options={options} />
            </Suspense>
          </Reveal>
          <Reveal delay={0.1} className="contact-aside">
            <h2 style={{ fontSize: "var(--h3)" }}>Información de contacto</h2>
            <p className="lead" style={{ marginTop: 16 }}>
              Si lo prefieres, también puedes contactar con nosotros por estos canales.
            </p>
            <Points items={channels} />
          </Reveal>
        </div>
      </section>

      <Split
        tone="dark"
        reverse
        image={pending("Deportista entrenando en la zona de césped", "Deportista y entrenador en el césped, plano general.", "split")}
      >
        <p className="eyebrow">Visítanos</p>
        <h2>Acceso al centro</h2>
        <p className="lead">
          Si quieres conocer el centro, coordinamos una visita para que veas las instalaciones, resuelvas tus dudas y te
          expliquemos cómo trabajamos.
        </p>
        {/* Pendiente: dirección exacta y mapa (iframe de Google Maps con consentimiento de cookies). */}
        <div className="btn-row">
          <Button cta={{ label: "Solicitar visita", href: "/contacto/?servicio=visita#form-title" }} arrow />
        </div>
      </Split>

      <JsonLd data={breadcrumbJsonLd([{ name: "Contacto", path }])} />
    </>
  );
}
