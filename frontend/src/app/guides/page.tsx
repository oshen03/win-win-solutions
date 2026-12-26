import type { Metadata } from "next";
import Link from "next/link";
import { ArrowRight, BookOpen, Calendar, Clock } from "lucide-react";
import { Breadcrumbs } from "@/components/seo/Breadcrumbs";
import { JsonLd } from "@/components/seo/JsonLd";
import { KNOWLEDGE_GUIDES } from "@/data/guides";
import { buildBreadcrumbSchema, buildItemListSchema } from "@/lib/schema";
import { buildCanonicalUrl, buildPageMetadata } from "@/lib/seo";

export const metadata: Metadata = buildPageMetadata({
  title: "Sri Lanka Land Buying, Deed, Construction & Solar Guides",
  description:
    "15 practical Sri Lankan property guides by Win Win Solutions: how to buy land, verify 30-year title pedigrees, stamp duty costs, survey plans, house construction BOQs, solar costs & Kegalle buying guide.",
  path: "/guides",
  keywords: [
    "how to buy land in Sri Lanka",
    "Sri Lanka deed transfer guide",
    "house construction cost Sri Lanka",
    "BOQ house construction Sri Lanka",
    "Kegalle land buying guide",
  ],
});

const CATEGORY_ORDER = [
  "Buying Land",
  "Legal & Deeds",
  "Construction & BOQ",
  "Solar & Energy",
  "Kegalle Market",
] as const;

export default function GuidesHubPage() {
  const breadcrumbs = [
    { name: "Home", path: "/" },
    { name: "Guides", path: "/guides" },
  ];

  const schemas = [
    buildBreadcrumbSchema(breadcrumbs),
    buildItemListSchema(
      "Sri Lanka Property, Legal & Construction Guides — Win Win Solutions",
      "/guides",
      KNOWLEDGE_GUIDES.map((guide) => ({
        name: guide.title,
        url: buildCanonicalUrl(`/guides/${guide.slug}`),
      })),
    ),
  ];

  return (
    <div className="bg-white py-10 text-[#0B0B0B] sm:py-14">
      <JsonLd data={schemas} />

      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <Breadcrumbs items={breadcrumbs} className="mb-5" />

        <div className="max-w-3xl">
          <span className="editorial-eyebrow">AEO &amp; Buyer Knowledge Hub</span>
          <h1 className="mt-3 font-heading text-3xl font-extrabold tracking-tight text-[#0B0B0B] sm:text-5xl">
            Sri Lanka Property &amp; Construction{" "}
            <span className="font-serif text-[1.1em] font-normal italic">
              Guides
            </span>
          </h1>
          <p className="mt-3 text-sm leading-relaxed text-[#525252] sm:text-base">
            Fifteen plain-English, step-by-step guides written for Sri Lankan
            land buyers, overseas investors, and homeowners &mdash; covering
            deeds, 30-year title checks, stamp duty, survey plans, house
            construction BOQs, CEB/LECO solar, and the Kegalle market.
          </p>
        </div>

        {/* Category Jump Pills */}
        <div className="mt-7 flex flex-wrap gap-2">
          {CATEGORY_ORDER.map((category) => {
            const count = KNOWLEDGE_GUIDES.filter(
              (g) => g.category === category,
            ).length;
            const anchor = category.toLowerCase().replace(/[^a-z0-9]+/g, "-");
            return (
              <a
                key={category}
                href={`#${anchor}`}
                className="rounded-full border border-black/10 bg-[#F6F6F5] px-4 py-1.5 text-xs font-semibold text-[#0B0B0B] transition hover:border-brand-red hover:bg-white hover:text-brand-red"
              >
                {category} ({count})
              </a>
            );
          })}
        </div>

        {/* Grouped Guides */}
        <div className="mt-10 space-y-12">
          {CATEGORY_ORDER.map((category) => {
            const guides = KNOWLEDGE_GUIDES.filter(
              (g) => g.category === category,
            );
            const anchor = category.toLowerCase().replace(/[^a-z0-9]+/g, "-");
            return (
              <section key={category} id={anchor} aria-labelledby={`h-${anchor}`}>
                <h2
                  id={`h-${anchor}`}
                  className="font-heading text-2xl font-extrabold text-[#0B0B0B]"
                >
                  {category}
                </h2>
                <div className="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                  {guides.map((guide) => (
                    <Link
                      key={guide.slug}
                      href={`/guides/${guide.slug}`}
                      className="group flex flex-col justify-between rounded-2xl border border-black/10 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-brand-red/50 hover:shadow-lg"
                    >
                      <div>
                        <div className="flex items-center justify-between gap-2 text-[11px] text-[#525252]">
                          <span className="inline-flex items-center gap-1 font-bold uppercase tracking-wider text-brand-red">
                            <BookOpen className="h-3.5 w-3.5" />
                            <span>{guide.category}</span>
                          </span>
                          <span className="inline-flex items-center gap-1">
                            <Clock className="h-3 w-3" />
                            <span>{guide.readTime}</span>
                          </span>
                        </div>

                        <h3 className="mt-3 font-heading text-lg font-extrabold leading-snug text-[#0B0B0B] transition group-hover:text-brand-red">
                          {guide.title}
                        </h3>

                        <p className="mt-2.5 line-clamp-3 text-xs leading-relaxed text-[#525252]">
                          {guide.directAnswer}
                        </p>
                      </div>

                      <div className="mt-5 flex items-center justify-between border-t border-black/10 pt-3.5 text-xs">
                        <span className="inline-flex items-center gap-1 text-[11px] text-[#737373]">
                          <Calendar className="h-3 w-3" />
                          <span>Updated {guide.lastUpdated}</span>
                        </span>
                        <span className="inline-flex items-center gap-1 font-bold text-[#0B0B0B] transition group-hover:text-brand-red">
                          <span>Read Guide</span>
                          <ArrowRight className="h-3.5 w-3.5 transition group-hover:translate-x-1" />
                        </span>
                      </div>
                    </Link>
                  ))}
                </div>
              </section>
            );
          })}
        </div>
      </div>
    </div>
  );
}
