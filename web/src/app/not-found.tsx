import type { Metadata } from "next";
import { Button } from "@/components/ui/Button";

export const metadata: Metadata = { title: "Página no encontrada", robots: { index: false } };

export default function NotFound() {
  return (
    <section className="section section--dark" style={{ minHeight: "60vh", display: "flex", alignItems: "center" }}>
      <div className="container">
        <p className="eyebrow">Error 404</p>
        <h1>Esta página no existe</h1>
        <p className="lead" style={{ marginTop: 16, maxWidth: 560 }}>
          Puede que el enlace esté mal escrito o que la página se haya movido.
        </p>
        <div className="btn-row" style={{ marginTop: 28 }}>
          <Button cta={{ label: "Volver al inicio", href: "/" }} />
          <Button cta={{ label: "Contacto", href: "/contacto/" }} variant="secondary" />
        </div>
      </div>
    </section>
  );
}
