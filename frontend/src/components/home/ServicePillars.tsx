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
            className="group relative flex h-full flex-col overflow-hidden rounded-2xl border border-black/10 bg-white p-7 transition-all duration-300 hover:-translate-y-1 hover:border-black/20 hover:shadow-lg"
          >
            <span
              aria-hidden="true"
              className="pointer-events-none absolute right-5 top-4 font-heading text-4xl font-black text-black/[0.05] transition-colors group-hover:text-brand-red/15"
            >
              {service.number}
            </span>

            <div className="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-brand-red/10 text-brand-red transition-colors duration-300 group-hover:bg-brand-red group-hover:text-white">
              <Icon className="h-5 w-5" />
            </div>

            <h3 className="font-heading text-lg font-bold text-[#0B0B0B]">
              {service.title}
            </h3>

            <p className="mt-2 text-xs leading-relaxed text-[#525252]">
              {service.shortDescription}
            </p>

            <ul className="mt-5 space-y-2 border-t border-black/10 pt-4 text-sm text-[#333333]">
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
