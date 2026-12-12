import type { Metadata } from "next";
import { LegalPage } from "@/components/legal/LegalPage";
import { pageMetadata } from "@/lib/seo";

export const metadata: Metadata = {
  ...pageMetadata({
    title: "Política de cookies",
    description: "Información sobre el uso de cookies en el sitio web de Power Athletes.",
    path: "/politica-de-cookies/",
  }),
  robots: { index: false, follow: true },
};

export default function Page() {
  return (
    <LegalPage
      title="Política de cookies"
      sections={[
        {
          heading: "Cookies utilizadas",
          body: [
            "Actualmente este sitio web no utiliza cookies de análisis ni de publicidad. Si en el futuro se añaden (por ejemplo, analítica o mapas), se pedirá el consentimiento previo.",
          ],
        },
      ]}
    />
  );
}
