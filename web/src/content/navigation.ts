import type { NavItem } from "@/types/content";

export const mainNav: NavItem[] = [
  {
    label: "Presencial",
    href: "/presencial/",
    children: [
      { label: "Entrenamiento individual", href: "/presencial/individual/" },
      { label: "Entrenamiento en grupos", href: "/presencial/grupos/" },
      { label: "Evaluaciones", href: "/presencial/evaluaciones/" },
      { label: "Periodos transitorios", href: "/periodos-transitorios/" },
    ],
  },
  {
    label: "Online",
    href: "/online/",
    children: [
      { label: "Asesoramiento online", href: "/online/asesoramiento/" },
      { label: "Programas online", href: "/online/programas/" },
    ],
  },
  { label: "Periodos transitorios", href: "/periodos-transitorios/" },
  { label: "Quiénes somos", href: "/quienes-somos/" },
];

export const contactLink: NavItem = { label: "Contacto", href: "/contacto/" };

export const legalNav: NavItem[] = [
  { label: "Aviso legal", href: "/aviso-legal/" },
  { label: "Política de privacidad", href: "/politica-de-privacidad/" },
  { label: "Política de cookies", href: "/politica-de-cookies/" },
];
