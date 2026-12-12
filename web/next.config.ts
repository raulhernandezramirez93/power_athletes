import type { NextConfig } from "next";

/**
 * Fase 1: web estática exportada a `out/` para subir al hosting compartido
 * (public_html). Cache Components y Partial Prefetching no son compatibles con
 * `output: "export"`, por eso no se activan.
 */
const nextConfig: NextConfig = {
  output: "export",
  trailingSlash: true,
  images: { unoptimized: true },
  reactStrictMode: true,
  poweredByHeader: false,
};

export default nextConfig;
