import type { Metadata } from "next";
import { LegalPage } from "@/components/legal/LegalPage";
import { pageMetadata } from "@/lib/seo";

export const metadata: Metadata = {
  ...pageMetadata({ title: "Aviso legal", description: "Aviso legal del sitio web de Power Athletes.", path: "/aviso-legal/" }),
  robots: { index: false, follow: true },
};

export default function Page() {
  return (
    <LegalPage
      title="Aviso legal"
      sections={[
        {
          heading: "Titular del sitio web",
          body: ["Razón social, NIF, domicilio, email de contacto y datos registrales: pendientes de facilitar."],
        },
        {
          heading: "Condiciones de uso",
          body: ["El acceso a este sitio web implica la aceptación de estas condiciones de uso."],
        },
        {
          heading: "Propiedad intelectual",
          body: ["Los contenidos, el logotipo y las imágenes de este sitio son propiedad de su titular o se usan con autorización."],
        },
      ]}
    />
  );
}
