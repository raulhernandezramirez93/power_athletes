import { site } from "@/content/site";

/**
 * Plantilla de páginas legales. PENDIENTE: el texto definitivo debe
 * redactarlo/validarlo el cliente o su asesoría (RGPD, LSSI-CE).
 */
export function LegalPage({ title, sections }: { title: string; sections: { heading: string; body: string[] }[] }) {
  return (
    <section className="section section--light">
      <div className="container prose">
        <h1>{title}</h1>
        <p className="notice" style={{ marginTop: 28 }}>
          Texto provisional. Pendiente de los datos fiscales de {site.legalName} y de la revisión legal del cliente.
        </p>
        {sections.map((s) => (
          <div key={s.heading}>
            <h2>{s.heading}</h2>
            {s.body.map((p, i) => (
              <p key={i}>{p}</p>
            ))}
          </div>
        ))}
      </div>
    </section>
  );
}
