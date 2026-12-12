import Link from "next/link";
import { ArrowRight } from "lucide-react";
import type { Cta } from "@/types/content";

export function Button({
  cta,
  variant = "primary",
  arrow = false,
}: {
  cta: Cta;
  variant?: "primary" | "secondary" | "outline";
  arrow?: boolean;
}) {
  return (
    <Link href={cta.href} className={`btn btn--${variant}`}>
      {cta.label}
      {arrow && <ArrowRight aria-hidden="true" />}
    </Link>
  );
}
