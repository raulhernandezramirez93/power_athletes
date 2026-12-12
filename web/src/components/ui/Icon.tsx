import {
  Activity,
  ArrowUp,
  BarChart3,
  Calendar,
  Check,
  ClipboardList,
  Clock,
  Dumbbell,
  Gauge,
  Handshake,
  HeartPulse,
  Laptop,
  Layers,
  Mail,
  MapPin,
  Phone,
  RefreshCw,
  Shield,
  Shuffle,
  SlidersHorizontal,
  Target,
  TrendingUp,
  Trophy,
  Users,
  Zap,
  type LucideIcon,
} from "lucide-react";
import type { IconName } from "@/types/content";

/** Iconos de marca simples (lucide ya no incluye logotipos). */
function Instagram(props: React.SVGProps<SVGSVGElement>) {
  return (
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.8} {...props}>
      <rect x="3" y="3" width="18" height="18" rx="5" />
      <circle cx="12" cy="12" r="4" />
      <circle cx="17.5" cy="6.5" r="0.8" fill="currentColor" stroke="none" />
    </svg>
  );
}

function Youtube(props: React.SVGProps<SVGSVGElement>) {
  return (
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.8} {...props}>
      <rect x="2.5" y="5" width="19" height="14" rx="4" />
      <path d="m10 9 5 3-5 3z" fill="currentColor" stroke="none" />
    </svg>
  );
}

const icons: Record<IconName, LucideIcon | typeof Instagram> = {
  target: Target,
  sliders: SlidersHorizontal,
  "trending-up": TrendingUp,
  users: Users,
  handshake: Handshake,
  activity: Activity,
  "arrow-up": ArrowUp,
  zap: Zap,
  gauge: Gauge,
  shuffle: Shuffle,
  dumbbell: Dumbbell,
  layers: Layers,
  "bar-chart": BarChart3,
  "heart-pulse": HeartPulse,
  calendar: Calendar,
  clock: Clock,
  refresh: RefreshCw,
  clipboard: ClipboardList,
  laptop: Laptop,
  "map-pin": MapPin,
  mail: Mail,
  phone: Phone,
  instagram: Instagram,
  youtube: Youtube,
  trophy: Trophy,
  shield: Shield,
  check: Check,
};

export function Icon({ name, className }: { name: IconName; className?: string }) {
  const Component = icons[name];
  return <Component className={className} aria-hidden="true" focusable="false" />;
}
