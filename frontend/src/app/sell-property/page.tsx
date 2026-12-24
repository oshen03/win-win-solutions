import type { Metadata } from "next";
import { ShieldCheck } from "lucide-react";
import { SellerSubmissionForm } from "@/components/sell/SellerSubmissionForm";
import { JsonLd } from "@/components/seo/JsonLd";
import { getPublicConfig, SITE_URL } from "@/lib/api";

export const metadata: Metadata = {
  title: "Sell or List Your Property",
  description:
    "Submit your land, house, or commercial property in Sri Lanka for direct buyer matching and verified brokerage representation by Win Win Solutions.",
  alternates: { canonical: `${SITE_URL}/sell-property` },
  openGraph: {
    type: "website",
    siteName: "Win Win Solutions",
    title: "Sell or List Your Property | Win Win Solutions",
    description:
      "Submit your land, house, or commercial property in Sri Lanka for direct buyer matching and verified brokerage representation by Win Win Solutions.",
    url: `${SITE_URL}/sell-property`,
    images: [
      {
        url: "/img/win%20win%20solutions-white-bg.jpg",
        alt: "Sell or List Your Property — Win Win Solutions",
      },
    ],
  },
  twitter: {
    card: "summary_large_image",
    title: "Sell or List Your Property | Win Win Solutions",
    description:
      "Submit your land, house, or commercial property in Sri Lanka for verified brokerage representation.",
    images: ["/img/win%20win%20solutions-white-bg.jpg"],
  },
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
    <div className="bg-white py-10 text-[#0B0B0B] sm:py-14">
      <div className="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
        <JsonLd data={breadcrumbJsonLd} />

        <div className="mb-8">
          <span className="inline-flex items-center gap-1.5 rounded-full border border-brand-red/20 bg-brand-red/5 px-3 py-1 text-xs font-bold uppercase tracking-wider text-brand-red">
            <ShieldCheck className="h-3.5 w-3.5" />
            Property Representation
          </span>
          <h1 className="mt-4 font-heading text-3xl font-extrabold tracking-tight text-[#0B0B0B] sm:text-4xl">
            Submit a Property{" "}
            <span className="font-serif text-[1.12em] font-normal italic">
              Inquiry
            </span>
          </h1>
          <p className="mt-2 text-sm text-[#525252]">
            Share your land or house details with our Kegalle desk for title
            verification and direct buyer representation.
          </p>
        </div>

        <div className="rounded-3xl border border-black/10 bg-white p-5 shadow-sm sm:p-8">
          <SellerSubmissionForm
            districts={config.districts}
            deedTypes={config.deedTypes}
            whatsappNumber="94742586690"
          />
        </div>
      </div>
    </div>
  );
}
