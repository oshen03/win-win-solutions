import type { Metadata } from "next";
import Link from "next/link";
import { BookOpen, MessageCircle } from "lucide-react";
import { Breadcrumbs } from "@/components/seo/Breadcrumbs";
import { FaqSearchHub } from "@/components/seo/FaqSearchHub";
import { JsonLd } from "@/components/seo/JsonLd";
import { ALL_FAQS, FAQ_CATEGORIES } from "@/data/faqs";
import { buildBreadcrumbSchema, buildFaqPageSchema } from "@/lib/schema";
import { BUSINESS_IDENTITY, buildPageMetadata } from "@/lib/seo";

export const metadata: Metadata = buildPageMetadata({
  title: "Frequently Asked Questions — Land, Deeds, Construction & Solar",
  description:
    "Direct answers on buying clear-deed land in Kegalle & Sri Lanka, Sinnakkara vs. Bim Saviya deeds, stamp duty, BOQ house construction, CEB/LECO solar, and selling land.",
  path: "/faq",
  keywords: [
    "Sri Lanka land buying FAQ",
    "Kegalle real estate FAQ",
    "deed transfer Sri Lanka questions",
    "house construction BOQ FAQ Sri Lanka",
  ],
});

export default function FaqPage() {
  const breadcrumbs = [
    { name: "Home", path: "/" },
    { name: "FAQs", path: "/faq" },
  ];

  const schemas = [
    buildBreadcrumbSchema(breadcrumbs),
    buildFaqPageSchema(ALL_FAQS),
  ];

  return (
    <div className="bg-white py-10 text-[#0B0B0B] sm:py-14">
      <JsonLd data={schemas} />

      <div className="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        <Breadcrumbs items={breadcrumbs} className="mb-5" />

        <div className="max-w-3xl">
          <span className="editorial-eyebrow">Answer Hub</span>
          <h1 className="mt-3 font-heading text-3xl font-extrabold tracking-tight text-[#0B0B0B] sm:text-5xl">
            Frequently Asked{" "}
            <span className="font-serif text-[1.1em] font-normal italic">
              Questions
            </span>
          </h1>
          <p className="mt-3 text-sm leading-relaxed text-[#525252] sm:text-base">
            Clear, factual answers covering buying land in Kegalle and Sri
            Lanka, legal deed transfers, turnkey house construction &amp; BOQs,
            rooftop solar, and selling your property.
          </p>
        </div>

        <div className="mt-8">
          <FaqSearchHub categories={FAQ_CATEGORIES} />
        </div>

        {/* Bottom CTA */}
        <section className="mt-14 rounded-3xl border border-black/10 bg-[#0B0B0B] p-6 text-white sm:p-8">
          <div className="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
            <div>
              <h2 className="font-heading text-xl font-extrabold">
                Need a Detailed Step-by-Step Guide or Direct Advice?
              </h2>
              <p className="mt-1.5 text-xs leading-relaxed text-neutral-300">
                Explore our 15 in-depth Sri Lankan property guides or chat
                directly with our Kegalle desk.
              </p>
            </div>
            <div className="flex shrink-0 flex-wrap gap-2.5">
              <Link href="/guides" className="btn-pill-light px-5 py-2.5 text-xs">
                <BookOpen className="h-4 w-4 text-brand-red" />
                <span>Browse 15 Guides</span>
              </Link>
              <a
                href={BUSINESS_IDENTITY.primaryPhone.whatsappHref}
                target="_blank"
                rel="noopener noreferrer"
                className="inline-flex items-center gap-2 rounded-full bg-[#15803D] px-5 py-2.5 text-xs font-bold text-white transition hover:bg-[#166534]"
              >
                <MessageCircle className="h-4 w-4" />
                <span>WhatsApp {BUSINESS_IDENTITY.primaryPhone.display}</span>
              </a>
            </div>
          </div>
        </section>
      </div>
    </div>
  );
}
