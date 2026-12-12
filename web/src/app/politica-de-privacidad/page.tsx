import type { Metadata } from "next";
import { LegalPage } from "@/components/legal/LegalPage";
import { pageMetadata } from "@/lib/seo";

export const metadata: Metadata = {
  ...pageMetadata({
    title: "Política de privacidad",
    description: "Cómo trata Power Athletes los datos personales que recibe a través de este sitio web.",
    path: "/politica-de-privacidad/",
  }),
  robots: { index: false, follow: true },
};

export default function Page() {
  return (
    <LegalPage
      title="Política de privacidad"
      sections={[
        { heading: "Responsable del tratamiento", body: ["Datos del responsable: pendientes de facilitar."] },
        {
          heading: "Finalidad",
          body: ["Atender las solicitudes de información enviadas mediante el formulario de contacto."],
        },
        { heading: "Legitimación", body: ["Consentimiento de la persona interesada al enviar el formulario."] },
        {
          heading: "Derechos",
          body: [
            "Puedes ejercer tus derechos de acceso, rectificación, supresión, oposición, limitación y portabilidad escribiendo al email del responsable.",
          ],
        },
      ]}
    />
  );
}
