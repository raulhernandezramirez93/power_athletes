import Link from "next/link";
import { MapPin } from "lucide-react";
import { site } from "@/content/site";
import { legalNav, mainNav } from "@/content/navigation";
import { Icon } from "@/components/ui/Icon";
import { Logo } from "./Logo";

export function Footer() {
  const presencial = mainNav.find((i) => i.href === "/presencial/");
  const online = mainNav.find((i) => i.href === "/online/");
  const year = new Date().getFullYear();

  return (
    <footer className="site-footer">
      <div className="container">
        <div className="footer-grid">
          <div className="footer-brand">
            <Logo />
            <p>
              Centro de preparación física en {site.address.locality}. Entrenamiento, evaluación y
              planificación para deportistas.
            </p>
          </div>

          <nav aria-label="Servicio presencial">
            <p className="footer-title">Presencial</p>
            <ul className="footer-links">
              {presencial?.children?.map((l) => (
                <li key={l.href}>
                  <Link href={l.href}>{l.label}</Link>
                </li>
              ))}
            </ul>
          </nav>

          <nav aria-label="Servicio online">
            <p className="footer-title">Online</p>
            <ul className="footer-links">
              {online?.children?.map((l) => (
                <li key={l.href}>
                  <Link href={l.href}>{l.label}</Link>
                </li>
              ))}
              <li>
                <Link href="/quienes-somos/">Quiénes somos</Link>
              </li>
            </ul>
          </nav>

          <div>
            <p className="footer-title">Contacto</p>
            <ul className="footer-links">
              <li>
                <MapPin aria-hidden="true" />
                <span>
                  {site.address.street ? `${site.address.street}, ` : ""}
                  {site.address.locality}
                </span>
              </li>
              {site.email && (
                <li>
                  <Icon name="mail" />
                  <a href={`mailto:${site.email}`}>{site.email}</a>
                </li>
              )}
              {site.phone && (
                <li>
                  <Icon name="phone" />
                  <a href={`tel:${site.phone.replace(/\s/g, "")}`}>{site.phone}</a>
                </li>
              )}
              {site.social.map((s) => (
                <li key={s.href}>
                  <Icon name={s.icon} />
                  <a href={s.href} target="_blank" rel="noopener noreferrer">
                    {s.label}
                  </a>
                </li>
              ))}
              <li>
                <Link href="/contacto/">Formulario de contacto</Link>
              </li>
            </ul>
          </div>
        </div>

        <div className="footer-bottom">
          <p>
            © {year} {site.legalName}. Todos los derechos reservados.
          </p>
          <ul>
            {legalNav.map((l) => (
              <li key={l.href}>
                <Link href={l.href}>{l.label}</Link>
              </li>
            ))}
          </ul>
        </div>
      </div>
    </footer>
  );
}
