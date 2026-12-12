"use client";

import { useSearchParams } from "next/navigation";
import { useState } from "react";
import Link from "next/link";
import { ArrowRight } from "lucide-react";

type Option = { value: string; label: string };
type Status = { type: "idle" | "sending" | "ok" | "error"; message?: string };

/**
 * Formulario de contacto. En fase 1 envía a un script PHP en el propio hosting
 * (`/api/contacto.php`); cuando exista la API de Django bastará con cambiar
 * NEXT_PUBLIC_CONTACT_ENDPOINT.
 */
const ENDPOINT = process.env.NEXT_PUBLIC_CONTACT_ENDPOINT ?? "/api/contacto.php";

export function ContactForm({ options }: { options: Option[] }) {
  const params = useSearchParams();
  const preset = params.get("servicio") ?? "";
  const periodo = params.get("periodo");
  const [status, setStatus] = useState<Status>({ type: "idle" });

  async function onSubmit(e: React.FormEvent<HTMLFormElement>) {
    e.preventDefault();
    const form = e.currentTarget;
    setStatus({ type: "sending" });
    try {
      const res = await fetch(ENDPOINT, {
        method: "POST",
        headers: { Accept: "application/json" },
        body: new FormData(form),
      });
      const data = (await res.json().catch(() => ({}))) as { ok?: boolean; error?: string };
      if (!res.ok || !data.ok) throw new Error(data.error);
      form.reset();
      setStatus({ type: "ok", message: "Mensaje enviado. Te responderemos lo antes posible." });
    } catch (err) {
      setStatus({
        type: "error",
        message:
          (err instanceof Error && err.message) ||
          "No hemos podido enviar el mensaje. Inténtalo de nuevo en unos minutos.",
      });
    }
  }

  return (
    <form key={preset + (periodo ?? "")} className="form" onSubmit={onSubmit}>
      <div className="field">
        <label htmlFor="nombre">Nombre y apellidos *</label>
        <input id="nombre" name="nombre" type="text" autoComplete="name" required />
      </div>
      <div className="field">
        <label htmlFor="email">Email *</label>
        <input id="email" name="email" type="email" autoComplete="email" required />
      </div>
      <div className="field">
        <label htmlFor="telefono">Teléfono *</label>
        <input id="telefono" name="telefono" type="tel" autoComplete="tel" required />
      </div>
      <div className="field">
        <label htmlFor="servicio">Servicio de interés *</label>
        <select id="servicio" name="servicio" required defaultValue={options.some((o) => o.value === preset) ? preset : ""}>
          <option value="" disabled>
            Selecciona una opción
          </option>
          {options.map((o) => (
            <option key={o.value} value={o.value}>
              {o.label}
            </option>
          ))}
        </select>
      </div>
      <div className="field form__full">
        <label htmlFor="mensaje">Mensaje *</label>
        <textarea
          id="mensaje"
          name="mensaje"
          required
          defaultValue={periodo ? `Me interesa el periodo: ${periodo.replace(/-/g, " ")}.\n` : undefined}
          placeholder="Tu deporte, tu nivel y qué te gustaría conseguir."
        />
      </div>
      <div className="hp-field" aria-hidden="true">
        <label htmlFor="website">No rellenar</label>
        <input id="website" name="website" type="text" tabIndex={-1} autoComplete="off" />
      </div>
      <label className="checkbox form__full">
        <input type="checkbox" name="privacidad" value="1" required />
        <span>
          He leído y acepto la <Link href="/politica-de-privacidad/">política de privacidad</Link>. *
        </span>
      </label>
      <div className="form__full">
        <button type="submit" className="btn btn--primary" disabled={status.type === "sending"}>
          {status.type === "sending" ? "Enviando…" : "Enviar mensaje"}
          <ArrowRight aria-hidden="true" />
        </button>
      </div>
      <div className="form__full" aria-live="polite">
        {(status.type === "ok" || status.type === "error") && (
          <p className={`form-status form-status--${status.type}`}>{status.message}</p>
        )}
      </div>
    </form>
  );
}
