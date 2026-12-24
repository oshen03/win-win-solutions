import type { Metadata } from "next";
import Link from "next/link";
import { notFound } from "next/navigation";
import { ArrowLeft, CheckCircle2, ShieldCheck } from "lucide-react";
import { JsonLd } from "@/components/seo/JsonLd";
import { WhatsAppPrivacyNote } from "@/components/legal/PrivacyConsentCheckboxes";
import { ServiceQuoteForm } from "@/components/services/ServiceQuoteForm";
import { getPublicConfig, SITE_URL } from "@/lib/api";
import {
  findServiceVerticalBySlug,
  SERVICE_VERTICALS,
} from "@/lib/servicesCatalog";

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
    return { title: "Service Not Found" };
  }

  const canonical = `${SITE_URL}/services/${spec.slug}`;
  return {
    title: spec.title,
    description: spec.description,
    alternates: { canonical },
    openGraph: {
      type: "website",
      siteName: "Win Win Solutions",
      title: `${spec.title} | Win Win Solutions`,
      description: spec.description,
      url: canonical,
      images: [
        {
          url: "/img/win%20win%20solutions-white-bg.jpg",
          alt: spec.title,
        },
      ],
    },
    twitter: {
      card: "summary_large_image",
      title: `${spec.title} | Win Win Solutions`,
      description: spec.description,
      images: ["/img/win%20win%20solutions-white-bg.jpg"],
    },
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
        {
          "@type": "ListItem",
          position: 2,
          name: "Services",
          item: `${SITE_URL}/services`,
        },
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
    <div className="bg-white py-8 text-[#0B0B0B] sm:py-12">
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <JsonLd data={jsonLd} />

        <Link
          href="/services"
          className="inline-flex items-center gap-1.5 text-xs font-semibold text-[#525252] transition hover:text-brand-red"
        >
          <ArrowLeft className="h-3.5 w-3.5" />
          <span>All Services</span>
        </Link>

        <div className="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12 lg:gap-8">
          <div className="lg:col-span-5">
            <div className="rounded-3xl border border-black/10 bg-[#F6F6F5] p-6 sm:p-7">
              <span className="inline-flex items-center gap-1.5 rounded-full border border-brand-red/20 bg-white px-3 py-1 text-xs font-bold text-brand-red">
                <ShieldCheck className="h-3.5 w-3.5" />
                Win Win Division
              </span>
              <h1 className="mt-4 font-heading text-2xl font-extrabold text-[#0B0B0B] sm:text-3xl">
                {spec.title}
              </h1>
              <p className="mt-2 text-sm font-semibold text-brand-red">
                {spec.tagline}
              </p>
              <p className="mt-4 text-sm leading-relaxed text-[#525252]">
                {spec.description}
              </p>

              <h2 className="mt-6 text-xs font-bold uppercase tracking-wider text-[#525252]">
                Core Deliverables
              </h2>
              <ul className="mt-3 space-y-2.5 text-sm text-[#0B0B0B]">
                {spec.deliverables.map((item) => (
                  <li key={item} className="flex items-start gap-2.5">
                    <CheckCircle2 className="mt-0.5 h-4 w-4 shrink-0 text-brand-red" />
                    <span>{item}</span>
                  </li>
                ))}
              </ul>
            </div>
          </div>

          <div className="lg:col-span-7">
            <div className="rounded-3xl border border-black/10 bg-white p-6 shadow-sm sm:p-7">
              <h2 className="font-heading text-xl font-extrabold text-[#0B0B0B]">
                Request an Itemized Quote
              </h2>
              <p className="mt-1 text-xs text-[#525252]">
                Call:{" "}
                <a
                  href="tel:+94701504210"
                  className="font-semibold text-[#0B0B0B] hover:text-brand-red"
                >
                  070 150 4210
                </a>{" "}
                &bull; WhatsApp:{" "}
                <a
                  href="https://wa.me/94742586690"
                  target="_blank"
                  rel="noopener noreferrer"
                  className="font-semibold text-brand-red hover:underline"
                >
                  074 258 6690
                </a>
              </p>
              <WhatsAppPrivacyNote variant="light" className="mb-6 mt-1.5" />

              <ServiceQuoteForm
                defaultVertical={spec.verticalKey}
                scopePlaceholder={spec.scopePlaceholder}
                districts={config.districts}
              />
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
