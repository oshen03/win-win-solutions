import type { Metadata } from "next";
import Link from "next/link";
import { notFound } from "next/navigation";
import {
  AlertTriangle,
  ArrowLeft,
  ArrowRight,
  Calendar,
  CheckCircle2,
  Clock,
  MapPin,
  MessageCircle,
  ShieldCheck,
} from "lucide-react";
import { SolarPackagesShowcase } from "@/components/guides/SolarPackagesShowcase";
import { Breadcrumbs } from "@/components/seo/Breadcrumbs";
import { FaqAccordion } from "@/components/seo/FaqAccordion";
import { JsonLd } from "@/components/seo/JsonLd";
import { KNOWLEDGE_GUIDES, findGuideBySlug } from "@/data/guides";
import { findLocationBySlug } from "@/data/locations";
import {
  buildArticleSchema,
  buildBreadcrumbSchema,
  buildFaqPageSchema,
} from "@/lib/schema";
import {
  BUSINESS_IDENTITY,
  buildPageMetadata,
  buildWhatsAppUrl,
} from "@/lib/seo";
import { findServicePillarBySlug } from "@/lib/servicesCatalog";

export const revalidate = 300;

export function generateStaticParams() {
  return KNOWLEDGE_GUIDES.map((g) => ({ slug: g.slug }));
}

export async function generateMetadata({
  params,
}: {
  params: Promise<{ slug: string }>;
}): Promise<Metadata> {
  const { slug } = await params;
  const guide = findGuideBySlug(slug);
  if (!guide) {
    return { title: "Guide Not Found", robots: { index: false, follow: false } };
  }

  return buildPageMetadata({
    title: guide.seoTitle,
    description: guide.seoDescription,
    path: `/guides/${guide.slug}`,
    keywords: guide.keywords,
    ogType: "article",
  });
}

export default async function GuideDetailPage({
  params,
}: {
  params: Promise<{ slug: string }>;
}) {
  const { slug } = await params;
  const guide = findGuideBySlug(slug);

  if (!guide) {
    notFound();
  }

  const breadcrumbs = [
    { name: "Home", path: "/" },
    { name: "Guides", path: "/guides" },
    { name: guide.title, path: `/guides/${guide.slug}` },
  ];

  const schemas = [
    buildArticleSchema({
      headline: guide.title,
      description: guide.seoDescription,
      slug: guide.slug,
      datePublished: guide.datePublished,
      dateModified: guide.lastUpdated,
      keywords: guide.keywords,
    }),
    buildBreadcrumbSchema(breadcrumbs),
    ...(guide.faqs.length > 0 ? [buildFaqPageSchema(guide.faqs)] : []),
  ];

  const relatedService = findServicePillarBySlug(guide.relatedServiceSlug);
  const relatedLocations = guide.relatedLocationSlugs
    .map((locSlug) => findLocationBySlug(locSlug))
    .filter((loc): loc is NonNullable<typeof loc> => Boolean(loc));

  const otherGuides = KNOWLEDGE_GUIDES.filter(
    (g) => g.slug !== guide.slug,
  ).slice(0, 3);

  const whatsappHref = buildWhatsAppUrl(
    `Hello Win Win Solutions, I read your guide "${guide.title}" and would like professional advice.`,
  );

  return (
    <div className="bg-white py-8 text-[#0B0B0B] sm:py-12">
      <JsonLd data={schemas} />

      <div className="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        <Breadcrumbs items={breadcrumbs} className="mb-4" />

        <Link
          href="/guides"
          className="inline-flex items-center gap-1.5 text-xs font-semibold text-[#525252] transition hover:text-brand-red"
        >
          <ArrowLeft className="h-3.5 w-3.5" />
          <span>Back to All 15 Guides</span>
        </Link>

        <article className="mt-5">
          {/* Meta Chips */}
          <div className="flex flex-wrap items-center gap-3 text-xs text-[#525252]">
            <span className="rounded-full bg-brand-red/10 px-3 py-1 font-bold text-brand-red">
              {guide.category}
            </span>
            <span className="inline-flex items-center gap-1">
              <Clock className="h-3.5 w-3.5" />
              <span>{guide.readTime}</span>
            </span>
            <span className="inline-flex items-center gap-1">
              <Calendar className="h-3.5 w-3.5" />
              <span>Last updated: {guide.lastUpdated}</span>
            </span>
          </div>

          <h1 className="mt-4 font-heading text-3xl font-extrabold leading-tight tracking-tight text-[#0B0B0B] sm:text-4xl">
            {guide.title}
          </h1>

          {/* Direct Answer Box (First 2 sentences — 40–60 words for AEO/GEO citation) */}
          <section
            aria-label="Direct Answer Summary"
            className="mt-5 rounded-2xl border-l-4 border-brand-red bg-[#F6F6F5] p-5 sm:p-6"
          >
            <p className="text-[11px] font-bold uppercase tracking-[0.18em] text-brand-red">
              Quick Direct Answer
            </p>
            <p className="mt-2 text-sm font-medium leading-relaxed text-[#0B0B0B] sm:text-base">
              {guide.directAnswer}
            </p>
          </section>

          {/* Statutory / Estimate Disclaimer */}
          {guide.statutoryNotice && (
            <div className="mt-5 flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50/70 p-4 text-xs leading-relaxed text-amber-950">
              <AlertTriangle className="mt-0.5 h-4 w-4 shrink-0 text-amber-700" />
              <p>{guide.statutoryNotice}</p>
            </div>
          )}

          {/* Featured Hybrid Solar Battery Packages (when configured) */}
          {guide.solarPackages && (
            <SolarPackagesShowcase packages={guide.solarPackages} />
          )}

          {/* Structured H2 / H3 Sections */}
          <div className="mt-8 space-y-8">
            {guide.sections.map((section) => (
              <section key={section.heading} className="space-y-3">
                <h2 className="font-heading text-xl font-extrabold text-[#0B0B0B] sm:text-2xl">
                  {section.heading}
                </h2>
                {section.paragraphs.map((para) => (
                  <p
                    key={para.slice(0, 40)}
                    className="text-sm leading-relaxed text-[#333333] sm:text-base"
                  >
                    {para}
                  </p>
                ))}
                {section.bullets && section.bullets.length > 0 && (
                  <ul className="space-y-2 pt-1 text-sm text-[#333333]">
                    {section.bullets.map((bullet) => (
                      <li key={bullet} className="flex items-start gap-2.5">
                        <span className="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-red" />
                        <span className="leading-relaxed">{bullet}</span>
                      </li>
                    ))}
                  </ul>
                )}
                {section.subSections?.map((sub) => (
                  <div key={sub.heading} className="mt-4 space-y-2 pl-4 border-l-2 border-black/10">
                    <h3 className="font-heading text-base font-bold text-[#0B0B0B]">
                      {sub.heading}
                    </h3>
                    {sub.paragraphs.map((sp) => (
                      <p
                        key={sp.slice(0, 40)}
                        className="text-sm leading-relaxed text-[#525252]"
                      >
                        {sp}
                      </p>
                    ))}
                    {sub.bullets && sub.bullets.length > 0 && (
                      <ul className="space-y-1.5 text-sm text-[#525252]">
                        {sub.bullets.map((sb) => (
                          <li key={sb} className="flex items-start gap-2">
                            <span className="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#0B0B0B]" />
                            <span>{sb}</span>
                          </li>
                        ))}
                      </ul>
                    )}
                  </div>
                ))}
              </section>
            ))}
          </div>

          {/* Step-by-Step Practical Checklist */}
          <section className="mt-10 rounded-3xl border border-black/10 bg-[#F6F6F5] p-6 sm:p-7">
            <h2 className="flex items-center gap-2 font-heading text-lg font-extrabold text-[#0B0B0B]">
              <ShieldCheck className="h-5 w-5 text-brand-red" />
              <span>Actionable Buyer &amp; Owner Checklist</span>
            </h2>
            <ul className="mt-4 space-y-2.5 text-sm text-[#0B0B0B]">
              {guide.checklist.map((item) => (
                <li key={item} className="flex items-start gap-2.5">
                  <CheckCircle2 className="mt-0.5 h-4 w-4 shrink-0 text-emerald-700" />
                  <span>{item}</span>
                </li>
              ))}
            </ul>
          </section>

          {/* Guide-Specific FAQs (DOM-matched to FAQPage JSON-LD) */}
          {guide.faqs.length > 0 && (
            <section className="mt-10" aria-labelledby="guide-faq-heading">
              <h2
                id="guide-faq-heading"
                className="font-heading text-2xl font-extrabold text-[#0B0B0B]"
              >
                Frequently Asked Questions
              </h2>
              <FaqAccordion items={guide.faqs} className="mt-4" />
            </section>
          )}
        </article>

        {/* Internal Links to Relevant Service, Locations & Live Properties */}
        <section className="mt-12 rounded-3xl border border-black/10 bg-[#0B0B0B] p-6 text-white sm:p-8">
          <div className="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div>
              <p className="text-[11px] font-bold uppercase tracking-[0.2em] text-[#F04445]">
                Need Practical Help?
              </p>
              <h2 className="mt-2 font-heading text-xl font-extrabold">
                Speak With {BUSINESS_IDENTITY.brandName} ({BUSINESS_IDENTITY.regNo})
              </h2>
              <p className="mt-2 text-xs leading-relaxed text-neutral-300">
                Our Kegalle head office ({BUSINESS_IDENTITY.address.full})
                assists buyers, sellers, and homeowners with verified deeds,
                BOQs, construction, and solar installations.
              </p>
              <div className="mt-4 flex flex-wrap gap-2.5">
                <a
                  href={whatsappHref}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="inline-flex items-center gap-2 rounded-full bg-[#15803D] px-5 py-2.5 text-xs font-bold text-white transition hover:bg-[#166534]"
                >
                  <MessageCircle className="h-4 w-4" />
                  <span>
                    WhatsApp {BUSINESS_IDENTITY.primaryPhone.display}
                  </span>
                </a>
                <Link
                  href="/properties"
                  className="btn-pill-red px-5 py-2.5 text-xs"
                >
                  <span>Browse Live Listings</span>
                  <ArrowRight className="h-3.5 w-3.5" />
                </Link>
              </div>
            </div>

            <div className="space-y-3 border-t border-white/10 pt-4 md:border-l md:border-t-0 md:pl-6 md:pt-0">
              {relatedService && (
                <div>
                  <p className="text-[10px] font-bold uppercase tracking-wider text-neutral-400">
                    Related Service Division
                  </p>
                  <Link
                    href={`/services/${relatedService.slug}`}
                    className="mt-1 inline-flex items-center gap-1.5 text-sm font-bold text-white hover:text-[#FCA5A5]"
                  >
                    <span>{relatedService.title}</span>
                    <ArrowRight className="h-3.5 w-3.5" />
                  </Link>
                </div>
              )}

              {relatedLocations.length > 0 && (
                <div>
                  <p className="text-[10px] font-bold uppercase tracking-wider text-neutral-400">
                    Explore Related Locations
                  </p>
                  <div className="mt-2 flex flex-wrap gap-2">
                    {relatedLocations.map((loc) => (
                      <Link
                        key={loc.slug}
                        href={`/locations/${loc.slug}`}
                        className="inline-flex items-center gap-1 rounded-full border border-white/15 bg-white/5 px-3 py-1 text-xs font-semibold text-neutral-200 transition hover:border-brand-red hover:text-white"
                      >
                        <MapPin className="h-3 w-3 text-[#F04445]" />
                        <span>{loc.name}</span>
                      </Link>
                    ))}
                  </div>
                </div>
              )}
            </div>
          </div>
        </section>

        {/* Related Guides */}
        <section className="mt-12 border-t border-black/10 pt-8">
          <h2 className="font-heading text-lg font-extrabold text-[#0B0B0B]">
            More Sri Lanka Property &amp; Construction Guides
          </h2>
          <div className="mt-4 grid grid-cols-1 gap-4 md:grid-cols-3">
            {otherGuides.map((g) => (
              <Link
                key={g.slug}
                href={`/guides/${g.slug}`}
                className="rounded-2xl border border-black/10 bg-[#F6F6F5] p-4 transition hover:border-brand-red hover:bg-white"
              >
                <p className="text-[10px] font-bold uppercase tracking-wider text-brand-red">
                  {g.category}
                </p>
                <p className="mt-1 font-heading text-sm font-bold text-[#0B0B0B]">
                  {g.title}
                </p>
              </Link>
            ))}
          </div>
        </section>
      </div>
    </div>
  );
}
