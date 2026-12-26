import type { Metadata } from "next";
import Link from "next/link";
import { ArrowRight, CheckCircle2 } from "lucide-react";
import { Breadcrumbs } from "@/components/seo/Breadcrumbs";
import { JsonLd } from "@/components/seo/JsonLd";
import { SERVICE_PILLARS } from "@/lib/servicesCatalog";
import { buildBreadcrumbSchema } from "@/lib/schema";
import { buildPageMetadata } from "@/lib/seo";

export const metadata: Metadata = buildPageMetadata({
  title: "Real Estate, Construction, Solar & Digital Services in Sri Lanka",
  description:
    "Explore Win Win Solutions' 4 core divisions: Real Estate & Land Sales, House Construction & BOQ Architecture, Solar & Civil Engineering, and Real Estate Digital Growth.",
  path: "/services",
  keywords: [
    "real estate services Kegalle",
    "house builders Kegalle",
    "BOQ estimation Sri Lanka",
    "solar panel installation Sri Lanka",
    "real estate website development Sri Lanka",
  ],
});

export default function ServicesIndexPage() {
  const breadcrumbs = [
    { name: "Home", path: "/" },
    { name: "Services", path: "/services" },
  ];

  return (
    <div className="bg-white py-10 text-[#0B0B0B] sm:py-14">
      <JsonLd data={buildBreadcrumbSchema(breadcrumbs)} />

      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <Breadcrumbs items={breadcrumbs} className="mb-5" />

        <div className="max-w-3xl">
          <span className="editorial-eyebrow">What We Do</span>
          <h1 className="mt-3 font-heading text-3xl font-extrabold tracking-tight text-[#0B0B0B] sm:text-5xl">
            Services &amp;{" "}
            <span className="font-serif text-[1.1em] font-normal italic">
              Solutions
            </span>
          </h1>
          <p className="mt-3 text-sm leading-relaxed text-[#525252] sm:text-base">
            Four integrated divisions serving Kegalle, Sabaragamuwa Province, and
            islandwide Sri Lanka &mdash; from clear-deed land sales and legal
            transfers to custom house construction, rooftop solar, and digital
            growth.
          </p>
        </div>

        <div className="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2">
          {SERVICE_PILLARS.map((service) => (
            <Link
              key={service.slug}
              href={`/services/${service.slug}`}
              className="group flex flex-col justify-between rounded-3xl border border-black/10 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-brand-red/50 hover:shadow-xl sm:p-7"
            >
              <div>
                <span className="text-xs font-black tracking-widest text-brand-red">
                  DIVISION {service.number}
                </span>
                <h2 className="mt-2 font-heading text-2xl font-extrabold text-[#0B0B0B] transition group-hover:text-brand-red">
                  {service.title}
                </h2>
                <p className="mt-1.5 text-xs font-semibold text-[#525252]">
                  {service.tagline}
                </p>
                <p className="mt-3 text-sm leading-relaxed text-[#333333]">
                  {service.aeoSummary}
                </p>
                <ul className="mt-5 space-y-2 border-t border-black/10 pt-4 text-xs text-[#333333]">
                  {service.deliverables.map((item) => (
                    <li key={item} className="flex items-start gap-2">
                      <CheckCircle2 className="mt-0.5 h-3.5 w-3.5 shrink-0 text-brand-red" />
                      <span>{item}</span>
                    </li>
                  ))}
                </ul>
              </div>

              <div className="mt-6 inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-[#0B0B0B] transition group-hover:text-brand-red">
                <span>View Details &amp; Request Quote</span>
                <ArrowRight className="h-3.5 w-3.5 transition group-hover:translate-x-1" />
              </div>
            </Link>
          ))}
        </div>
      </div>
    </div>
  );
}
