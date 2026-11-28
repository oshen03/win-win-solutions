import {
  Building2,
  HardHat,
  Laptop,
  Sun,
  type LucideIcon,
} from "lucide-react";
import type { ServiceItem } from "@/types/api";

interface ServicePillarsProps {
  services: ServiceItem[];
}

const ICON_MAP: Record<string, LucideIcon> = {
  building: Building2,
  "hard-hat": HardHat,
  "solar-panel": Sun,
  "laptop-code": Laptop,
};

export function ServicePillars({ services }: ServicePillarsProps) {
  return (
    <div className="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
      {services.map((service) => {
        const Icon = ICON_MAP[service.icon] || Building2;
        return (
          <div
            key={service.id}
            className="group relative flex h-full flex-col overflow-hidden rounded-2xl border border-line bg-canvas-surface p-7 shadow-card transition-all duration-300 hover:-translate-y-1.5 hover:border-brand-red/60 hover:shadow-glow"
          >
            <div
              aria-hidden="true"
              className="absolute inset-x-0 top-0 h-1 origin-left scale-x-0 bg-gradient-to-r from-brand-red to-brand-gold transition-transform duration-300 group-hover:scale-x-100"
            />

            <span
              aria-hidden="true"
              className="pointer-events-none absolute right-5 top-4 font-heading text-5xl font-black text-white/[0.04] transition-colors group-hover:text-brand-red/10"
            >
              {service.number}
            </span>

            <div className="mb-5 flex h-13 w-13 h-14 w-14 items-center justify-center rounded-xl bg-brand-red/10 text-brand-red transition-all duration-300 group-hover:rounded-full group-hover:bg-brand-red group-hover:text-white group-hover:shadow-glow">
              <Icon className="h-6 w-6" />
            </div>

            <h3 className="font-heading text-lg font-bold text-white">
              {service.title}
            </h3>

            <p className="mt-2 text-xs leading-relaxed text-ink-muted">
              {service.shortDescription}
            </p>

            <ul className="mt-5 space-y-2 border-t border-line/60 pt-4 text-sm text-ink-secondary">
              {service.highlights.map((item) => (
                <li key={item} className="flex items-start gap-2.5">
                  <span className="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-red" />
                  <span>{item}</span>
                </li>
              ))}
            </ul>
          </div>
        );
      })}
    </div>
  );
}
