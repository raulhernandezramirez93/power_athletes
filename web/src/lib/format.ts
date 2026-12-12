import type { ProgramDuration } from "@/types/content";

/** "4, 8 o 12 semanas, semestral o anual" */
export function formatDurations(durations: ProgramDuration[]): string {
  const weeks = durations.filter((d) => d.weeks !== null && d.weeks <= 12).map((d) => d.weeks);
  const others = durations.filter((d) => d.weeks === null || d.weeks > 12).map((d) => d.label.toLowerCase());
  const join = (items: (string | number | null)[]) =>
    items.length <= 1 ? items.join("") : `${items.slice(0, -1).join(", ")} o ${items.at(-1)}`;
  const parts: string[] = [];
  if (weeks.length) parts.push(`${join(weeks)} semanas`);
  if (others.length) parts.push(join(others));
  return parts.join(", ");
}
