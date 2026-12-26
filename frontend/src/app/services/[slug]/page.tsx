import type { Metadata } from "next";
import Link from "next/link";
import { notFound, permanentRedirect } from "next/navigation";
import {
  ArrowLeft,
  BookOpen,
  CheckCircle2,
  MapPin,
  MessageCircle,
  Phone,
  ShieldCheck,
} from "lucide-react";
import { WhatsAppPrivacyNote } from "@/components/legal/PrivacyConsentCheckboxes";
import { Breadcrumbs } from "@/components/seo/Breadcrumbs";
import { FaqAccordion } from "@/components/seo/FaqAccordion";
import { JsonLd } from "@/components/seo/JsonLd";
import { ServiceQuoteForm } from "@/components/services/ServiceQuoteForm";
import { findGuideBySlug } from "@/data/guides";
import { getPublicConfig } from "@/lib/api";
import {
  buildBreadcrumbSchema,
  buildFaqPageSchema,
  buildServiceSchema,
} from "@/lib/schema";
import {
  BUSINESS_IDENTITY,
  buildPageMetadata,
  buildWhatsAppUrl,
} from "@/lib/seo";
import {
  LEGACY_SERVICE_SLUG_REDIRECTS,
  SERVICE_PILLARS,
  findServicePillarBySlug,
} from "@/lib/servicesCatalog";

export const revalidate = 300;

export function generateStaticParams() {
  return SERVICE_PILLARS.map((s) => ({ slug: s.slug }));
}

export async function generateMetadata({
  params,
}: {
  params: Promise<{ slug: string }>;
}): Promise<Metadata> {
  const { slug } = await params;
  const canonicalSlug = LEGACY_SERVICE_SLUG_REDIRECTS[slug] ?? slug;
  const spec = findServicePillarBySlug(canonicalSlug);
  if (!spec) {
    return { title: "Service Not Found", robots: { index: false, follow: false } };
  }

  return buildPageMetadata({
    title: spec.seoTitle,
    description: spec.seoDescription,
    path: `/services/${spec.slug}`,
  });
}

export default async function ServicePillarDetailPage({
  params,
}: {
  params: Promise<{ slug: string }>;
}) {
  const { slug } = await params;

  const redirectedSlug = LEGACY_SERVICE_SLUG_REDIRECTS[slug];
  if (redirectedSlug) {
    permanentRedirect(`/services/${redirectedSlug}`);
  }

  const spec = findServicePillarBySlug(slug);
  if (!spec) {
    notFound();
  }

  const config = await getPublicConfig();

  const breadcrumbs = [
    { name: "Home", path: "/" },
    { name: "Services", path: "/services" },
    { name: spec.title, path: `/services/${spec.slug}` },
  ];

  const schemas = [
    buildServiceSchema({
      name: spec.title,
      serviceType: spec.serviceType,
      description: spec.aeoSummary,
      slug: spec.slug,
    }),
    buildBreadcrumbSchema(breadcrumbs),
    buildFaqPageSchema(spec.faqs),
  ];

  const relatedGuides = spec.relatedGuideSlugs
    .map((gSlug) => findGuideBySlug(gSlug))
    .filter((g): g is NonNullable<typeof g> => Boolean(g));

  const whatsappHref = buildWhatsAppUrl(
    `Hello Win Win Solutions, I would like a consultation/quote for ${spec.title}.`,
  );

  return (
    <div className="bg-white py-8 text-[#0B0B0B] sm:py-12">
      <JsonLd data={schemas} />

      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <Breadcrumbs items={breadcrumbs} className="mb-4" />

        <Link
          href="/services"
          className="inline-flex items-center gap-1.5 text-xs font-semibold text-[#525252] transition hover:text-brand-red"
        >
          <ArrowLeft className="h-3.5 w-3.5" />
          <span>All Services</span>
        </Link>

        {/* Top Header + Direct 2-Sentence AEO Summary */}
        <div className="mt-5 max-w-4xl">
          <span className="inline-flex items-center gap-1.5 rounded-full border border-brand-red/20 bg-brand-red/5 px-3 py-1 text-xs font-bold text-brand-red">
            <ShieldCheck className="h-3.5 w-3.5" />
            <span>
              Division {spec.number} &bull; {BUSINESS_IDENTITY.brandName}
            </span>
          </span>
          <h1 className="mt-4 font-heading text-3xl font-extrabold tracking-tight text-[#0B0B0B] sm:text-4xl">
            {spec.h1}
          </h1>
          <div className="mt-4 rounded-2xl border-l-4 border-brand-red bg-[#F6F6F5] p-5 text-sm leading-relaxed text-[#0B0B0B] sm:text-base">
            {spec.aeoSummary}
          </div>
        </div>

        {/* Main 2-Column Content */}
        <div className="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-12">
          <div className="space-y-6 lg:col-span-6">
            <div className="rounded-3xl border border-black/10 bg-[#F6F6F5] p-6 sm:p-7">
              <p className="text-xs font-bold uppercase tracking-wider text-brand-red">
                {spec.tagline}
              </p>
              <p className="mt-3 text-sm leading-relaxed text-[#333333]">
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

              <div className="mt-6 flex items-start gap-2.5 rounded-2xl border border-black/10 bg-white p-4 text-xs leading-relaxed text-[#525252]">
                <MapPin className="mt-0.5 h-4 w-4 shrink-0 text-brand-red" />
                <div>
                  <strong className="text-[#0B0B0B]">
                    Kegalle &amp; Islandwide Coverage:
                  </strong>{" "}
                  {spec.coverageNote}
                </div>
              </div>
            </div>

            {/* 3-Step Delivery Process */}
            <div className="rounded-3xl border border-black/10 bg-white p-6 sm:p-7">
              <h2 className="font-heading text-lg font-extrabold text-[#0B0B0B]">
                How Our Process Works
              </h2>
              <ol className="mt-4 space-y-4">
                {spec.processSteps.map((step) => (
                  <li key={step.step} className="flex items-start gap-3.5">
                    <span className="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#0B0B0B] font-heading text-xs font-black text-white">
                      {step.step}
                    </span>
                    <div>
                      <h3 className="font-heading text-sm font-bold text-[#0B0B0B]">
                        {step.title}
                      </h3>
                      <p className="mt-1 text-xs leading-relaxed text-[#525252]">
                        {step.detail}
                      </p>
                    </div>
                  </li>
                ))}
              </ol>
            </div>
          </div>

          {/* Right Quote Form */}
          <div className="lg:col-span-6">
            <div className="rounded-3xl border border-black/10 bg-white p-6 shadow-sm sm:p-7 lg:sticky lg:top-24">
              <h2 className="font-heading text-xl font-extrabold text-[#0B0B0B]">
                Request an Itemized Quote or Consultation
              </h2>
              <div className="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-[#525252]">
                <a
                  href={whatsappHref}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="inline-flex items-center gap-1 font-bold text-emerald-700 hover:underline"
                >
                  <MessageCircle className="h-3.5 w-3.5" />
                  <span>
                    WhatsApp &amp; Hotline:{" "}
                    {BUSINESS_IDENTITY.primaryPhone.display}
                  </span>
                </a>
                <span>&bull;</span>
                <span className="inline-flex items-center gap-1">
                  <Phone className="h-3.5 w-3.5 text-brand-red" />
                  <span>
                    Call Only:{" "}
                    {BUSINESS_IDENTITY.secondaryPhones
                      .map((p) => p.display)
                      .join(" / ")}
                  </span>
                </span>
              </div>
              <WhatsAppPrivacyNote variant="light" className="mb-6 mt-2" />

              <ServiceQuoteForm
                defaultVertical={spec.verticalKey}
                scopePlaceholder={spec.scopePlaceholder}
                districts={config.districts}
              />
            </div>
          </div>
        </div>

        {/* Service-Specific FAQs (DOM-matched to FAQPage schema) */}
        <section className="mt-14" aria-labelledby="service-faq-heading">
          <h2
            id="service-faq-heading"
            className="font-heading text-2xl font-extrabold text-[#0B0B0B]"
          >
            Frequently Asked Questions &mdash; {spec.title}
          </h2>
          <FaqAccordion items={spec.faqs} className="mt-5" />
        </section>

        {/* Related Guides */}
        {relatedGuides.length > 0 && (
          <section className="mt-12 rounded-3xl border border-black/10 bg-[#F6F6F5] p-6 sm:p-7">
            <h2 className="flex items-center gap-2 font-heading text-lg font-extrabold text-[#0B0B0B]">
              <BookOpen className="h-4 w-4 text-brand-red" />
              <span>Related Sri Lanka Property &amp; Construction Guides</span>
            </h2>
            <div className="mt-4 grid grid-cols-1 gap-3 md:grid-cols-3">
              {relatedGuides.map((guide) => (
                <Link
                  key={guide.slug}
                  href={`/guides/${guide.slug}`}
                  className="rounded-2xl border border-black/10 bg-white p-4 transition hover:border-brand-red"
                >
                  <p className="text-[11px] font-bold uppercase tracking-wider text-brand-red">
                    {guide.category}
                  </p>
                  <p className="mt-1 font-heading text-sm font-bold text-[#0B0B0B]">
                    {guide.title}
                  </p>
                </Link>
              ))}
            </div>
          </section>
        )}
      </div>
    </div>
  );
}
