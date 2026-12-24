import type { Metadata } from "next";
import { PropertyAdsCatalog } from "@/components/properties/PropertyAdsCatalog";
import { getPageMeta, getPropertyAds, SITE_URL } from "@/lib/api";
import type { PropertyAdsResponse } from "@/types/api";

export const revalidate = 60;

interface PropertiesPageProps {
  searchParams: Promise<{
    category?: string;
    district?: string;
    search?: string;
  }>;
}

export async function generateMetadata(): Promise<Metadata> {
  try {
    const meta = await getPageMeta("properties");
    return {
      title: { absolute: meta.title },
      description: meta.description,
      keywords: meta.keywords,
      alternates: { canonical: `${SITE_URL}/properties` },
      openGraph: {
        type: "website",
        siteName: meta.openGraph.siteName,
        title: meta.openGraph.title,
        description: meta.openGraph.description,
        url: `${SITE_URL}/properties`,
        images: [{ url: meta.openGraph.imageUrl, alt: meta.openGraph.title }],
      },
      twitter: {
        card: "summary_large_image",
        title: meta.openGraph.title,
        description: meta.openGraph.description,
        images: [meta.openGraph.imageUrl],
      },
    };
  } catch {
    return {
      title: "Verified Properties",
      description:
        "Browse verified lands, modern houses, and commercial properties offered by Win Win Solutions across Sri Lanka.",
      alternates: { canonical: `${SITE_URL}/properties` },
      openGraph: {
        type: "website",
        siteName: "Win Win Solutions",
        title: "Verified Properties | Win Win Solutions",
        description:
          "Browse verified lands, modern houses, and commercial properties offered by Win Win Solutions across Sri Lanka.",
        url: `${SITE_URL}/properties`,
        images: [
          {
            url: "/img/win%20win%20solutions-white-bg.jpg",
            alt: "Win Win Solutions Verified Properties",
          },
        ],
      },
      twitter: {
        card: "summary_large_image",
        title: "Verified Properties | Win Win Solutions",
        description:
          "Browse verified lands, modern houses, and commercial properties offered by Win Win Solutions across Sri Lanka.",
        images: ["/img/win%20win%20solutions-white-bg.jpg"],
      },
    };
  }
}

export default async function PropertiesPage({
  searchParams,
}: PropertiesPageProps) {
  const params = await searchParams;

  let response: PropertyAdsResponse = {
    data: [],
    meta: {
      total: 0,
      categories: [],
      districts: [],
      brokerageFeePct: 3.0,
    },
  };

  try {
    response = await getPropertyAds();
  } catch {
    // Graceful empty fallback if backend is offline
  }

  const categories =
    response.meta.categories.length > 0
      ? response.meta.categories
      : Array.from(
          new Set(response.data.map((ad) => ad.category).filter(Boolean)),
        );
  const districts =
    response.meta.districts && response.meta.districts.length > 0
      ? response.meta.districts
      : Array.from(
          new Set(
            response.data
              .map((ad) => {
                const parts = (ad.location ?? "")
                  .split(",")
                  .map((p) => p.trim())
                  .filter(Boolean);
                return parts[parts.length - 1] ?? "";
              })
              .filter(Boolean),
          ),
        ).sort();

  return (
    <div className="bg-white py-10 text-[#0B0B0B] sm:py-14">
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {/* Page Header */}
        <div className="mb-8">
          <span className="editorial-eyebrow">Verified Portfolio</span>
          <h1 className="mt-3 font-heading text-3xl font-extrabold tracking-tight text-[#0B0B0B] sm:text-5xl">
            Verified{" "}
            <span className="font-serif text-[1.1em] font-normal italic">
              Properties
            </span>
          </h1>
          <p className="mt-2.5 max-w-2xl text-sm leading-relaxed text-[#525252]">
            Curated lands, houses, and commercial opportunities published
            directly by Win Win Solutions across Kegalle, Kandy, and Sri Lanka.
          </p>
        </div>

        {/* Standalone PropertyAds Catalog */}
        <PropertyAdsCatalog
          ads={response.data}
          categories={categories}
          districts={districts}
          initialCategory={params.category ?? ""}
          initialDistrict={params.district ?? ""}
          initialSearch={params.search ?? ""}
        />
      </div>
    </div>
  );
}
