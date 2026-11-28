import type { Metadata } from "next";
import { ShieldCheck } from "lucide-react";
import { SellerSubmissionForm } from "@/components/sell/SellerSubmissionForm";
import { JsonLd } from "@/components/seo/JsonLd";
import { getPublicConfig, SITE_URL } from "@/lib/api";

export const metadata: Metadata = {
  title: "Sell or List Your Property | Win Win Solutions (Pvt) Ltd",
  description:
    "Submit your land, house, or commercial property in Sri Lanka for direct buyer matching and verified brokerage representation by Win Win Solutions.",
};

export default async function SellPropertyPage() {
  const config = await getPublicConfig();

  const breadcrumbJsonLd = {
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    itemListElement: [
      { "@type": "ListItem", position: 1, name: "Home", item: `${SITE_URL}/` },
      {
        "@type": "ListItem",
        position: 2,
        name: "Sell Property",
        item: `${SITE_URL}/sell-property`,
      },
    ],
  };

  return (
    <div className="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
      <JsonLd data={breadcrumbJsonLd} />

      <div className="mb-8">
        <span className="inline-flex items-center gap-1.5 rounded-md border border-brand-red/30 bg-brand-red/10 px-3 py-1 text-xs font-bold uppercase tracking-wider text-brand-red">
          <ShieldCheck className="h-3.5 w-3.5" />
          Seller Mandate Desk
        </span>
        <h1 className="mt-4 font-heading text-3xl font-black text-white sm:text-4xl">
          Sell or List Your Property With Win Win Solutions
        </h1>
        <p className="mt-2 text-sm text-ink-muted">
          Submit your property details directly into our verified brokerage review queue.
          Every listing is title-checked before public publication.
        </p>
      </div>

      <div className="rounded-2xl border border-line bg-canvas-surface p-6 shadow-card sm:p-8">
        <SellerSubmissionForm
          districts={config.districts}
          deedTypes={config.deedTypes}
          whatsappNumber={config.company.whatsapp}
        />
      </div>
    </div>
  );
}
