import type { Metadata } from "next";
import Link from "next/link";
import { ArrowRight, CheckCircle2 } from "lucide-react";
import { JsonLd } from "@/components/seo/JsonLd";
import { SITE_URL } from "@/lib/api";
import { SERVICE_VERTICALS } from "@/lib/servicesCatalog";

export const metadata: Metadata = {
  title: "Services & Engineering Verticals | Win Win Solutions (Pvt) Ltd",
  description:
    "Explore Win Win Solutions services: Residential Construction & BOQ, Land Development Contracting, Verified Real Estate Brokerage, CEB/LECO Solar Engineering, and Digital Systems.",
};

export default function ServicesIndexPage() {
  const breadcrumbJsonLd = {
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    itemListElement: [
      { "@type": "ListItem", position: 1, name: "Home", item: `${SITE_URL}/` },
      { "@type": "ListItem", position: 2, name: "Services", item: `${SITE_URL}/services` },
    ],
  };

  return (
    <div className="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
      <JsonLd data={breadcrumbJsonLd} />

      <div className="max-w-3xl">
        <span className="inline-block rounded-md border border-brand-red/40 bg-brand-red/10 px-3 py-1 text-xs font-extrabold uppercase tracking-wider text-brand-red">
          Integrated Service Verticals
        </span>
        <h1 className="mt-4 font-heading text-3xl font-black text-white sm:text-4xl">
          End-to-End Real Estate, Construction &amp; Solar Engineering
        </h1>
        <p className="mt-3 text-base text-ink-muted">
          Every project is backed by BOQ transparency, licensed engineering supervision,
          and stage-wise financial accountability from initial quotation to handover.
        </p>
      </div>

      <div className="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
        {SERVICE_VERTICALS.map((service) => (
          <Link
            key={service.slug}
            href={`/services/${service.slug}`}
            className="group flex flex-col justify-between rounded-2xl border border-line bg-canvas-surface p-6 transition hover:border-brand-red/60"
          >
            <div>
              <h2 className="font-heading text-xl font-extrabold text-white group-hover:text-brand-red">
                {service.title}
              </h2>
              <p className="mt-1.5 text-xs font-semibold text-brand-gold">
                {service.tagline}
              </p>
              <p className="mt-3 text-sm leading-relaxed text-ink-muted">
                {service.description}
              </p>
              <ul className="mt-4 space-y-2 border-t border-line pt-4 text-xs text-ink-secondary">
                {service.deliverables.map((item) => (
                  <li key={item} className="flex items-start gap-2">
                    <CheckCircle2 className="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-400" />
                    <span>{item}</span>
                  </li>
                ))}
              </ul>
            </div>

            <div className="mt-6 inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-brand-red">
              <span>Explore &amp; Request Quote</span>
              <ArrowRight className="h-3.5 w-3.5 transition group-hover:translate-x-1" />
            </div>
          </Link>
        ))}
      </div>
    </div>
  );
}
