import Image from "next/image";
import {
  BatteryCharging,
  Building2,
  CheckCircle2,
  Leaf,
  MessageCircle,
  ShieldCheck,
  Sun,
  Wrench,
} from "lucide-react";
import type { KnowledgeGuide } from "@/data/guides";
import { BUSINESS_IDENTITY, buildWhatsAppUrl } from "@/lib/seo";

interface SolarPackagesShowcaseProps {
  packages: NonNullable<KnowledgeGuide["solarPackages"]>;
}

const HIGHLIGHT_ICONS = [ShieldCheck, Wrench, Leaf, Building2];

export function SolarPackagesShowcase({
  packages,
}: SolarPackagesShowcaseProps) {
  return (
    <section
      aria-labelledby="solar-packages-heading"
      className="mt-8 rounded-3xl border border-black/10 bg-[#F6F6F5] p-5 sm:p-7"
    >
      <div className="max-w-3xl">
        <span className="inline-flex items-center gap-1.5 rounded-full bg-brand-red/10 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-brand-red">
          <Sun className="h-3.5 w-3.5" aria-hidden="true" />
          <span>Win Win Solutions Solar Packages</span>
        </span>
        <h2
          id="solar-packages-heading"
          className="mt-3 font-heading text-2xl font-extrabold tracking-tight text-[#0B0B0B] sm:text-3xl"
        >
          {packages.heading}
        </h2>
        <p className="mt-2 text-sm leading-relaxed text-[#525252]">
          {packages.subheading}
        </p>
      </div>

      {/* Package Cards */}
      <div className="mt-6 grid grid-cols-1 gap-5 lg:grid-cols-3">
        {packages.items.map((pkg) => {
          const waHref = buildWhatsAppUrl(
            `Hello Win Win Solutions, I would like a quotation for the "${pkg.name}" solar package (${pkg.priceLabel}) — ${pkg.systemType}.`,
          );

          return (
            <article
              key={pkg.id}
              className={`flex flex-col justify-between overflow-hidden rounded-2xl border shadow-sm transition hover:-translate-y-0.5 hover:shadow-md ${
                pkg.featured
                  ? "border-brand-red bg-white ring-1 ring-brand-red/20"
                  : "border-black/10 bg-white"
              }`}
            >
              <div>
                {pkg.imageUrl && (
                  <div className="relative aspect-[4/3] w-full overflow-hidden bg-[#ECECE9]">
                    <Image
                      src={pkg.imageUrl}
                      alt={pkg.imageAlt || `${pkg.name} – Win Win Solutions`}
                      fill
                      sizes="(max-width: 1024px) 100vw, 33vw"
                      className="object-cover"
                    />
                    <span
                      className={`absolute left-3 top-3 inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider shadow-sm backdrop-blur ${
                        pkg.featured
                          ? "bg-brand-red text-white"
                          : "bg-white/95 text-[#0B0B0B]"
                      }`}
                    >
                      <BatteryCharging className="h-3 w-3" aria-hidden="true" />
                      <span>{pkg.badge}</span>
                    </span>
                  </div>
                )}

                <div className="p-5 pb-0 sm:p-6 sm:pb-0">
                  {!pkg.imageUrl && (
                    <div className="mb-3 flex items-center justify-between gap-2">
                      <span
                        className={`inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider ${
                          pkg.featured
                            ? "bg-brand-red text-white"
                            : "bg-[#F6F6F5] text-[#0B0B0B]"
                        }`}
                      >
                        <BatteryCharging className="h-3 w-3" aria-hidden="true" />
                        <span>{pkg.badge}</span>
                      </span>
                    </div>
                  )}

                  <h3 className="font-heading text-xl font-extrabold text-[#0B0B0B]">
                    {pkg.name}
                  </h3>
                  <p className="mt-1 text-xs font-medium text-[#525252]">
                    {pkg.systemType}
                  </p>

                  <div className="mt-4 border-y border-black/10 py-3">
                    <p className="text-[10px] font-bold uppercase tracking-wider text-[#525252]">
                      Package Price (LKR)
                    </p>
                    <p className="mt-0.5 font-heading text-2xl font-black tracking-tight text-brand-red sm:text-[1.7rem]">
                      {pkg.priceLabel}
                    </p>
                  </div>

                  <ul className="mt-4 space-y-2 text-xs leading-relaxed text-[#333333]">
                    {pkg.options.map((opt) => (
                      <li key={opt} className="flex items-start gap-2">
                        <CheckCircle2
                          className="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-700"
                          aria-hidden="true"
                        />
                        <span>{opt}</span>
                      </li>
                    ))}
                  </ul>

                  <p className="mt-4 rounded-xl bg-[#F6F6F5] p-3 text-[11px] leading-relaxed text-[#525252]">
                    <strong className="text-[#0B0B0B]">Ideal for:</strong>{" "}
                    {pkg.idealFor}
                  </p>
                </div>
              </div>

              <div className="p-5 pt-5 sm:p-6 sm:pt-5">
                <a
                  href={waHref}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="inline-flex w-full items-center justify-center gap-2 rounded-full bg-[#15803D] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#166534]"
                >
                  <MessageCircle className="h-4 w-4 shrink-0" aria-hidden="true" />
                  <span>Request Quote on WhatsApp</span>
                </a>
              </div>
            </article>
          );
        })}
      </div>

      {/* Supported Tier-1 Panel Brands */}
      <div className="mt-6 rounded-2xl border border-black/10 bg-white p-4 sm:p-5">
        <p className="text-[11px] font-bold uppercase tracking-[0.16em] text-[#525252]">
          Supported Tier-1 Solar Panel Brands
        </p>
        <div className="mt-3 flex flex-wrap gap-2">
          {packages.panelBrands.map((brand) => (
            <span
              key={brand}
              className="rounded-full border border-black/10 bg-[#F6F6F5] px-3.5 py-1.5 font-heading text-xs font-bold text-[#0B0B0B]"
            >
              {brand}
            </span>
          ))}
        </div>
      </div>

      {/* Key Warranty & Service Highlights */}
      <div className="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
        {packages.highlights.map((text, idx) => {
          const Icon = HIGHLIGHT_ICONS[idx % HIGHLIGHT_ICONS.length];
          return (
            <div
              key={text}
              className="flex items-start gap-2.5 rounded-2xl border border-black/10 bg-white p-3.5"
            >
              <Icon
                className="mt-0.5 h-4 w-4 shrink-0 text-brand-red"
                aria-hidden="true"
              />
              <span className="text-xs font-semibold leading-snug text-[#0B0B0B]">
                {text}
              </span>
            </div>
          );
        })}
      </div>

      <p className="mt-4 text-[11px] leading-relaxed text-[#525252]">
        <strong>Note:</strong> {packages.note} Call-only lines:{" "}
        {BUSINESS_IDENTITY.secondaryPhones.map((p) => p.display).join(" / ")}.
      </p>
    </section>
  );
}
