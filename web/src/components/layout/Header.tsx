"use client";

import Link from "next/link";
import { usePathname } from "next/navigation";
import { useEffect, useRef, useState } from "react";
import { AnimatePresence, motion } from "motion/react";
import { ChevronDown, Menu, X } from "lucide-react";
import { contactLink, mainNav } from "@/content/navigation";
import type { NavItem } from "@/types/content";
import { Logo } from "./Logo";

const isActive = (pathname: string, item: NavItem) =>
  item.href === "/" ? pathname === "/" : pathname.startsWith(item.href) ||
  Boolean(item.children?.some((c) => pathname.startsWith(c.href)));

function Dropdown({ item, pathname }: { item: NavItem; pathname: string }) {
  const [open, setOpen] = useState(false);
  const ref = useRef<HTMLLIElement>(null);
  const id = `menu-${item.href.replace(/\W/g, "")}`;

  useEffect(() => {
    if (!open) return;
    const onKey = (e: KeyboardEvent) => e.key === "Escape" && setOpen(false);
    const onClick = (e: MouseEvent) => !ref.current?.contains(e.target as Node) && setOpen(false);
    document.addEventListener("keydown", onKey);
    document.addEventListener("click", onClick);
    return () => {
      document.removeEventListener("keydown", onKey);
      document.removeEventListener("click", onClick);
    };
  }, [open]);

  return (
    <li
      ref={ref}
      className="nav__item"
      data-open={open}
      onMouseEnter={() => setOpen(true)}
      onMouseLeave={() => setOpen(false)}
      onBlur={(e) => !e.currentTarget.contains(e.relatedTarget as Node) && setOpen(false)}
    >
      <Link
        href={item.href}
        className="nav__link"
        data-active={isActive(pathname, item)}
        aria-current={pathname === item.href ? "page" : undefined}
      >
        {item.label}
      </Link>
      <button
        type="button"
        className="nav__link"
        aria-expanded={open}
        aria-controls={id}
        onClick={() => setOpen((v) => !v)}
        style={{ marginLeft: 4, padding: "8px 0" }}
      >
        <span className="visually-hidden">Abrir submenú de {item.label}</span>
        <ChevronDown className="nav__chevron" aria-hidden="true" />
      </button>
      <AnimatePresence>
        {open && (
          <motion.ul
            id={id}
            className="nav__dropdown"
            initial={{ opacity: 0, y: -6 }}
            animate={{ opacity: 1, y: 0 }}
            exit={{ opacity: 0, y: -6 }}
            transition={{ duration: 0.18, ease: "easeOut" }}
          >
            {item.children?.map((child) => (
              <li key={child.href}>
                <Link
                  href={child.href}
                  aria-current={pathname === child.href ? "page" : undefined}
                  onClick={() => setOpen(false)}
                >
                  {child.label}
                </Link>
              </li>
            ))}
          </motion.ul>
        )}
      </AnimatePresence>
    </li>
  );
}

export function Header() {
  const pathname = usePathname();
  const [scrolled, setScrolled] = useState(false);
  const [mobileOpen, setMobileOpen] = useState(false);
  const [lastPath, setLastPath] = useState(pathname);

  // Cierra el menú móvil al navegar.
  if (pathname !== lastPath) {
    setLastPath(pathname);
    setMobileOpen(false);
  }

  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 8);
    onScroll();
    window.addEventListener("scroll", onScroll, { passive: true });
    return () => window.removeEventListener("scroll", onScroll);
  }, []);

  useEffect(() => {
    document.body.style.overflow = mobileOpen ? "hidden" : "";
    if (!mobileOpen) return;
    const onKey = (e: KeyboardEvent) => e.key === "Escape" && setMobileOpen(false);
    document.addEventListener("keydown", onKey);
    return () => document.removeEventListener("keydown", onKey);
  }, [mobileOpen]);

  // En el menú principal "Periodos transitorios" también está dentro de Presencial;
  // solo se resalta el enlace directo.
  return (
    <header className="site-header" data-scrolled={scrolled || mobileOpen}>
      <div className="container site-header__inner">
        <Logo priority />

        <nav className="nav" aria-label="Principal">
          <ul className="nav__list">
            {mainNav.map((item) =>
              item.children ? (
                <Dropdown key={item.href + item.label} item={item} pathname={pathname} />
              ) : (
                <li key={item.href + item.label} className="nav__item">
                  <Link
                    href={item.href}
                    className="nav__link"
                    aria-current={pathname.startsWith(item.href) ? "page" : undefined}
                  >
                    {item.label}
                  </Link>
                </li>
              ),
            )}
          </ul>
          <Link
            href={contactLink.href}
            className="btn btn--primary nav__cta"
            aria-current={pathname.startsWith(contactLink.href) ? "page" : undefined}
          >
            {contactLink.label}
          </Link>
        </nav>

        <button
          type="button"
          className="menu-button"
          aria-expanded={mobileOpen}
          aria-controls="mobile-menu"
          onClick={() => setMobileOpen((v) => !v)}
        >
          <span className="visually-hidden">{mobileOpen ? "Cerrar menú" : "Abrir menú"}</span>
          {mobileOpen ? <X aria-hidden="true" /> : <Menu aria-hidden="true" />}
        </button>
      </div>

      <AnimatePresence>
        {mobileOpen && (
          <motion.nav
            id="mobile-menu"
            className="mobile-menu"
            aria-label="Principal (móvil)"
            initial={{ opacity: 0 }}
            animate={{ opacity: 1 }}
            exit={{ opacity: 0 }}
            transition={{ duration: 0.2 }}
          >
            <motion.div
              className="container mobile-menu__inner"
              initial={{ y: -12 }}
              animate={{ y: 0 }}
              transition={{ duration: 0.3, ease: [0.22, 1, 0.36, 1] }}
            >
              {mainNav
                .filter((item) => item.href !== "/periodos-transitorios/" || !item.children)
                .filter((item, i, arr) => arr.findIndex((x) => x.href === item.href) === i)
                .map((item) => (
                  <div key={item.href} className="mobile-menu__group">
                    <Link
                      href={item.href}
                      className="mobile-menu__main"
                      aria-current={pathname === item.href ? "page" : undefined}
                    >
                      {item.label}
                    </Link>
                    {item.children && (
                      <ul className="mobile-menu__sub">
                        {item.children.map((child) => (
                          <li key={child.href}>
                            <Link
                              href={child.href}
                              aria-current={pathname === child.href ? "page" : undefined}
                            >
                              {child.label}
                            </Link>
                          </li>
                        ))}
                      </ul>
                    )}
                  </div>
                ))}
              <Link href={contactLink.href} className="btn btn--primary">
                {contactLink.label}
              </Link>
            </motion.div>
          </motion.nav>
        )}
      </AnimatePresence>
    </header>
  );
}
