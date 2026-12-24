import type { Metadata } from "next";
import { RealEstateCalculators } from "@/components/calculators/RealEstateCalculators";
import { JsonLd } from "@/components/seo/JsonLd";
import { getPublicConfig, SITE_URL } from "@/lib/api";

export const metadata: Metadata = {
  title: "Sri Lanka Real Estate & Stamp Duty Calculators",
  description:
    "Calculate Sri Lanka Stamp Duty (3% + 4% slab), Easy Payment land instalments, and Acre-Rood-Perch conversions accurately.",
  alternates: { canonical: `${SITE_URL}/calculators` },
  openGraph: {
    type: "website",
    siteName: "Win Win Solutions",
    title: "Sri Lanka Real Estate & Stamp Duty Calculators | Win Win Solutions",
    description:
      "Calculate Sri Lanka Stamp Duty (3% + 4% slab), Easy Payment land instalments, and Acre-Rood-Perch conversions accurately.",
    url: `${SITE_URL}/calculators`,
    images: [
      {
        url: "/img/win%20win%20solutions-white-bg.jpg",
        alt: "Win Win Solutions Property Calculators",
      },
    ],
  },
  twitter: {
    card: "summary_large_image",
    title: "Sri Lanka Real Estate & Stamp Duty Calculators | Win Win Solutions",
    description:
      "Calculate Sri Lanka Stamp Duty (3% + 4% slab), Easy Payment land instalments, and Acre-Rood-Perch conversions.",
    images: ["/img/win%20win%20solutions-white-bg.jpg"],
  },
};

export default async function CalculatorsPage() {
  const config = await getPublicConfig();

  const breadcrumbJsonLd = {
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    itemListElement: [
      { "@type": "ListItem", position: 1, name: "Home", item: `${SITE_URL}/` },
      {
        "@type": "ListItem",
        position: 2,
        name: "Calculators",
        item: `${SITE_URL}/calculators`,
      },
    ],
  };

  return (
    <div className="bg-white py-10 text-[#0B0B0B] sm:py-14">
      <div className="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <JsonLd data={breadcrumbJsonLd} />
        <div className="mb-8 max-w-2xl">
          <span className="editorial-eyebrow">Finance Tools</span>
          <h1 className="mt-3 font-heading text-3xl font-extrabold tracking-tight text-[#0B0B0B] sm:text-5xl">
            Property{" "}
            <span className="font-serif text-[1.1em] font-normal italic">
              Calculators
            </span>
          </h1>
          <p className="mt-2.5 text-sm text-[#525252]">
            Quickly estimate Sri Lanka Stamp Duty, Easy Payment instalments, and
            Acre-Rood-Perch land conversions.
          </p>
        </div>

        <RealEstateCalculators calculators={config.calculators} />
      </div>
    </div>
  );
}
