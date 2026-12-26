import Link from "next/link";
import {
  ArrowRight,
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
          <Link
            key={service.id}
            href={`/services/${service.slug}`}
            className="group relative flex h-full flex-col overflow-hidden rounded-2xl border border-white/10 bg-[#27272A] p-7 text-white shadow-md transition-all duration-300 hover:-translate-y-1 hover:border-brand-red/60 hover:bg-[#303036] hover:shadow-xl"
          >
            <span
              aria-hidden="true"
              className="pointer-events-none absolute right-5 top-4 font-heading text-4xl font-black text-white/15 transition-colors group-hover:text-brand-red/40"
            >
              {service.number}
            </span>

            <div className="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-brand-red/20 text-[#F87171] transition-colors duration-300 group-hover:bg-brand-red group-hover:text-white">
              <Icon className="h-5 w-5" />
            </div>

            <h3 className="font-heading text-lg font-bold text-white transition group-hover:text-[#FCA5A5]">
              {service.title}
            </h3>

            <p className="mt-2 text-xs leading-relaxed text-neutral-300">
              {service.shortDescription}
            </p>

            <ul className="mt-5 space-y-2 border-t border-white/15 pt-4 text-sm text-neutral-200">
              {service.highlights.map((item) => (
                <li key={item} className="flex items-start gap-2.5">
                  <span className="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#F04445]" />
                  <span>{item}</span>
                </li>
              ))}
            </ul>

            <span className="mt-auto inline-flex items-center gap-1.5 pt-5 text-xs font-bold uppercase tracking-wider text-[#FCA5A5] transition group-hover:text-white">
              <span>Explore Service</span>
              <ArrowRight className="h-3.5 w-3.5 transition group-hover:translate-x-1" />
            </span>
          </Link>
        );
      })}
    </div>
  );
}
