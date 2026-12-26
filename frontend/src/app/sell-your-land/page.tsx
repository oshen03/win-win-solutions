import type { Metadata } from "next";
import Link from "next/link";
import { CheckCircle2, MessageCircle, Phone, ShieldCheck } from "lucide-react";
import { SellerSubmissionForm } from "@/components/sell/SellerSubmissionForm";
import { Breadcrumbs } from "@/components/seo/Breadcrumbs";
import { FaqAccordion } from "@/components/seo/FaqAccordion";
import { JsonLd } from "@/components/seo/JsonLd";
import { FAQ_CATEGORIES } from "@/data/faqs";
import { getPublicConfig } from "@/lib/api";
import { buildBreadcrumbSchema, buildFaqPageSchema } from "@/lib/schema";
import {
  BUSINESS_IDENTITY,
  buildPageMetadata,
  buildWhatsAppUrl,
} from "@/lib/seo";

export const revalidate = 300;

export const metadata: Metadata = buildPageMetadata({
  title: "Sell Your Land or House in Kegalle & Sri Lanka | Land Brokers",
  description:
    "Want to sell your land or house in Kegalle or Sri Lanka? Submit your property to Win Win Solutions (PV 00357665) for valuation guidance, deed screening & direct buyer matching.",
  path: "/sell-your-land",
  keywords: [
    "sell my land Sri Lanka",
    "land brokers Kegalle",
    "land valuation Sri Lanka",
    "sell house Kegalle",
    "property brokerage Sri Lanka",
  ],
});

export default async function SellYourLandPage() {
  const config = await getPublicConfig();
  const sellingFaqs =
    FAQ_CATEGORIES.find((c) => c.id === "selling-land")?.items ?? [];

  const breadcrumbs = [
    { name: "Home", path: "/" },
    { name: "Sell Your Land", path: "/sell-your-land" },
  ];

  const schemas = [
    buildBreadcrumbSchema(breadcrumbs),
    ...(sellingFaqs.length > 0 ? [buildFaqPageSchema(sellingFaqs)] : []),
  ];

  const whatsappHref = buildWhatsAppUrl(
    "Hello Win Win Solutions, I would like to list my land or property for sale.",
  );

  return (
    <div className="bg-white py-10 text-[#0B0B0B] sm:py-14">
      <JsonLd data={schemas} />

      <div className="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        <Breadcrumbs items={breadcrumbs} className="mb-5" />

        <div className="mb-8 max-w-3xl">
          <span className="inline-flex items-center gap-1.5 rounded-full border border-brand-red/20 bg-brand-red/5 px-3 py-1 text-xs font-bold uppercase tracking-wider text-brand-red">
            <ShieldCheck className="h-3.5 w-3.5" />
            Verified Seller Representation
          </span>
          <h1 className="mt-4 font-heading text-3xl font-extrabold tracking-tight text-[#0B0B0B] sm:text-5xl">
            Sell Your Land or Property in{" "}
            <span className="font-serif text-[1.1em] font-normal italic">
              Kegalle &amp; Sri Lanka
            </span>
          </h1>
          <p className="mt-3 text-sm leading-relaxed text-[#525252] sm:text-base">
            List your bare land, family house, or commercial property directly
            with {BUSINESS_IDENTITY.legalName} ({BUSINESS_IDENTITY.regNo}). Our
            Kegalle land brokers inspect your property, provide realistic
            district valuation guidance, screen deed readiness, and match
            serious local and overseas buyers.
          </p>

          <div className="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-3">
            {[
              "Direct owner representation & transparent terms",
              "Kegalle, Sabaragamuwa & islandwide buyer network",
              "Guided deed, survey & buyer bank-loan readiness",
            ].map((item) => (
              <div
                key={item}
                className="flex items-start gap-2 rounded-2xl border border-black/10 bg-[#F6F6F5] p-3.5 text-xs font-medium text-[#0B0B0B]"
              >
                <CheckCircle2 className="mt-0.5 h-4 w-4 shrink-0 text-brand-red" />
                <span>{item}</span>
              </div>
            ))}
          </div>
        </div>

        <div className="rounded-3xl border border-black/10 bg-white p-5 shadow-sm sm:p-8">
          <SellerSubmissionForm
            districts={config.districts}
            deedTypes={config.deedTypes}
            whatsappNumber={BUSINESS_IDENTITY.primaryPhone.whatsappDigits}
          />
        </div>

        {/* Direct Desk Fallback */}
        <div className="mt-6 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-black/10 bg-[#F6F6F5] p-5 text-xs text-[#525252]">
          <div>
            <p className="font-bold text-[#0B0B0B]">
              Prefer to send your deed details or photos directly?
            </p>
            <p className="mt-0.5">
              WhatsApp &amp; Primary Hotline:{" "}
              <a
                href={whatsappHref}
                target="_blank"
                rel="noopener noreferrer"
                className="font-bold text-emerald-700 hover:underline"
              >
                {BUSINESS_IDENTITY.primaryPhone.display}
              </a>{" "}
              &bull; Call Only (Not WhatsApp):{" "}
              {BUSINESS_IDENTITY.secondaryPhones.map((p, idx) => (
                <span key={p.e164}>
                  {idx > 0 && " / "}
                  <a
                    href={p.telHref}
                    className="font-semibold text-[#0B0B0B] hover:text-brand-red"
                  >
                    {p.display}
                  </a>
                </span>
              ))}
            </p>
          </div>
          <div className="flex items-center gap-2">
            <a
              href={whatsappHref}
              target="_blank"
              rel="noopener noreferrer"
              className="inline-flex items-center gap-1.5 rounded-full bg-[#15803D] px-4 py-2 font-bold text-white transition hover:bg-[#166534]"
            >
              <MessageCircle className="h-3.5 w-3.5" />
              <span>WhatsApp Desk</span>
            </a>
            <Link href="/contact" className="btn-pill-light px-4 py-2 text-xs">
              <Phone className="h-3.5 w-3.5 text-brand-red" />
              <span>Office Hours</span>
            </Link>
          </div>
        </div>

        {sellingFaqs.length > 0 && (
          <section className="mt-12" aria-labelledby="sell-faq-heading">
            <h2
              id="sell-faq-heading"
              className="font-heading text-2xl font-extrabold text-[#0B0B0B]"
            >
              Selling Property FAQs
            </h2>
            <FaqAccordion items={sellingFaqs} className="mt-4" />
          </section>
        )}
      </div>
    </div>
  );
}
