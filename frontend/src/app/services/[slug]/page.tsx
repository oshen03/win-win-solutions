import type { Metadata } from "next";
import Link from "next/link";
import { notFound } from "next/navigation";
import { ArrowLeft, CheckCircle2, ShieldCheck } from "lucide-react";
import { JsonLd } from "@/components/seo/JsonLd";
import { ServiceQuoteForm } from "@/components/services/ServiceQuoteForm";
import { getPublicConfig, SITE_URL } from "@/lib/api";
import { findServiceVerticalBySlug, SERVICE_VERTICALS } from "@/lib/servicesCatalog";

export const revalidate = 300;

export function generateStaticParams() {
  return SERVICE_VERTICALS.map((s) => ({ slug: s.slug }));
}

export async function generateMetadata({
  params,
}: {
  params: Promise<{ slug: string }>;
}): Promise<Metadata> {
  const { slug } = await params;
  const spec = findServiceVerticalBySlug(slug);
  if (!spec) {
    return { title: "Service Not Found | Win Win Solutions" };
  }

  return {
    title: `${spec.title} | Win Win Solutions (Pvt) Ltd`,
    description: spec.description,
    alternates: { canonical: `${SITE_URL}/services/${spec.slug}` },
  };
}

export default async function ServiceVerticalDetailPage({
  params,
}: {
  params: Promise<{ slug: string }>;
}) {
  const { slug } = await params;
  const spec = findServiceVerticalBySlug(slug);

  if (!spec) {
    notFound();
  }

  const config = await getPublicConfig();

  const jsonLd = [
    {
      "@context": "https://schema.org",
      "@type": "Service",
      name: spec.title,
      description: spec.description,
      provider: {
        "@type": "Organization",
        name: config.company.legalName,
        url: SITE_URL,
      },
      areaServed: "Sri Lanka",
    },
    {
      "@context": "https://schema.org",
      "@type": "BreadcrumbList",
      itemListElement: [
        { "@type": "ListItem", position: 1, name: "Home", item: `${SITE_URL}/` },
        { "@type": "ListItem", position: 2, name: "Services", item: `${SITE_URL}/services` },
        {
          "@type": "ListItem",
          position: 3,
          name: spec.title,
          item: `${SITE_URL}/services/${spec.slug}`,
        },
      ],
    },
  ];

  return (
    <div className="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
      <JsonLd data={jsonLd} />

      <Link
        href="/services"
        className="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-ink-muted hover:text-white"
      >
        <ArrowLeft className="h-3.5 w-3.5" />
        <span>All Services</span>
      </Link>

      <div className="mt-6 grid grid-cols-1 gap-8 lg:grid-cols-12">
        <div className="lg:col-span-5">
          <div className="rounded-2xl border border-line bg-canvas-surface p-6">
            <span className="inline-flex items-center gap-1.5 rounded-md border border-brand-red/30 bg-brand-red/10 px-2.5 py-1 text-xs font-bold text-brand-red">
              <ShieldCheck className="h-3.5 w-3.5" />
              Win Win Engineering &amp; ERP Division
            </span>
            <h1 className="mt-4 font-heading text-2xl font-black text-white sm:text-3xl">
              {spec.title}
            </h1>
            <p className="mt-2 text-sm font-semibold text-brand-gold">
              {spec.tagline}
            </p>
            <p className="mt-4 text-sm leading-relaxed text-ink-secondary">
              {spec.description}
            </p>

            <h2 className="mt-6 font-heading text-sm font-bold uppercase tracking-wider text-white">
              Core Deliverables
            </h2>
            <ul className="mt-3 space-y-2.5 text-sm text-ink-secondary">
              {spec.deliverables.map((item) => (
                <li key={item} className="flex items-start gap-2.5">
                  <CheckCircle2 className="mt-0.5 h-4 w-4 shrink-0 text-emerald-400" />
                  <span>{item}</span>
                </li>
              ))}
            </ul>
          </div>
        </div>

        <div className="lg:col-span-7">
          <div className="rounded-2xl border border-line bg-canvas-surface p-6">
            <h2 className="font-heading text-xl font-extrabold text-white">
              Request Itemized BOQ / Engineering Quote
            </h2>
            <p className="mt-1 mb-6 text-xs text-ink-muted">
              Submitted directly into our internal ERP estimating desk. Hotline:{" "}
              {config.company.hotline}
            </p>

            <ServiceQuoteForm
              defaultVertical={spec.verticalKey}
              scopePlaceholder={spec.scopePlaceholder}
              districts={config.districts}
            />
          </div>
        </div>
      </div>
    </div>
  );
}
