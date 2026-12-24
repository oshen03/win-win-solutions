import type { Metadata } from "next";
import Link from "next/link";
import { ArrowRight, CheckCircle2 } from "lucide-react";
import { JsonLd } from "@/components/seo/JsonLd";
import { SITE_URL } from "@/lib/api";
import { SERVICE_VERTICALS } from "@/lib/servicesCatalog";

export const metadata: Metadata = {
  title: "Services & Engineering Verticals",
  description:
    "Explore Win Win Solutions services: Residential Construction & BOQ, Land Development Contracting, Verified Real Estate Brokerage, CEB/LECO Solar Engineering, and Digital Systems.",
  alternates: { canonical: `${SITE_URL}/services` },
  openGraph: {
    type: "website",
    siteName: "Win Win Solutions",
    title: "Services & Engineering Verticals | Win Win Solutions",
    description:
      "Explore Win Win Solutions services: Residential Construction & BOQ, Land Development Contracting, Verified Real Estate Brokerage, CEB/LECO Solar Engineering, and Digital Systems.",
    url: `${SITE_URL}/services`,
    images: [
      {
        url: "/img/win%20win%20solutions-white-bg.jpg",
        alt: "Win Win Solutions Services",
      },
    ],
  },
  twitter: {
    card: "summary_large_image",
    title: "Services & Engineering Verticals | Win Win Solutions",
    description:
      "Residential Construction, Land Development, Real Estate Brokerage, Solar Engineering, and Digital Systems in Sri Lanka.",
    images: ["/img/win%20win%20solutions-white-bg.jpg"],
  },
};

export default function ServicesIndexPage() {
  const breadcrumbJsonLd = {
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    itemListElement: [
      { "@type": "ListItem", position: 1, name: "Home", item: `${SITE_URL}/` },
      {
        "@type": "ListItem",
        position: 2,
        name: "Services",
        item: `${SITE_URL}/services`,
      },
    ],
  };

  return (
    <div className="bg-white py-10 text-[#0B0B0B] sm:py-14">
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <JsonLd data={breadcrumbJsonLd} />

        <div className="max-w-3xl">
          <span className="editorial-eyebrow">What We Do</span>
          <h1 className="mt-3 font-heading text-3xl font-extrabold tracking-tight text-[#0B0B0B] sm:text-5xl">
            Services &amp;{" "}
            <span className="font-serif text-[1.1em] font-normal italic">
              Solutions
            </span>
          </h1>
          <p className="mt-3 text-sm leading-relaxed text-[#525252] sm:text-base">
            Real estate, turnkey construction, solar engineering, and digital
            systems — backed by clear documentation and transparent pricing.
          </p>
        </div>

        <div className="mt-10 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6">
          {SERVICE_VERTICALS.map((service) => (
            <Link
              key={service.slug}
              href={`/services/${service.slug}`}
              className="group flex flex-col justify-between rounded-2xl border border-black/10 bg-white p-6 transition hover:-translate-y-1 hover:border-black/20 hover:shadow-lg"
            >
              <div>
                <h2 className="font-heading text-xl font-extrabold text-[#0B0B0B] transition group-hover:text-brand-red">
                  {service.title}
                </h2>
                <p className="mt-1.5 text-xs font-semibold text-brand-red">
                  {service.tagline}
                </p>
                <p className="mt-3 text-sm leading-relaxed text-[#525252]">
                  {service.description}
                </p>
                <ul className="mt-4 space-y-2 border-t border-black/10 pt-4 text-xs text-[#333333]">
                  {service.deliverables.map((item) => (
                    <li key={item} className="flex items-start gap-2">
                      <CheckCircle2 className="mt-0.5 h-3.5 w-3.5 shrink-0 text-brand-red" />
                      <span>{item}</span>
                    </li>
                  ))}
                </ul>
              </div>

              <div className="mt-6 inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-[#0B0B0B] transition group-hover:text-brand-red">
                <span>Request Quote</span>
                <ArrowRight className="h-3.5 w-3.5 transition group-hover:translate-x-1" />
              </div>
            </Link>
          ))}
        </div>
      </div>
    </div>
  );
}
