import Link from "next/link";

/** Logotipo original (PNG pensado para fondo oscuro). */
export function Logo({ priority = false }: { priority?: boolean }) {
  return (
    <Link href="/" className="brand" aria-label="Power Athletes, ir al inicio">
      {/* eslint-disable-next-line @next/next/no-img-element */}
      <img
        src="/brand/power-athletes-logo.png"
        alt="Power Athletes"
        width={750}
        height={163}
        fetchPriority={priority ? "high" : undefined}
      />
    </Link>
  );
}
