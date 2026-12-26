import type { Metadata } from "next";
import Link from "next/link";
import { ArrowRight, MapPin } from "lucide-react";
import { PropertiesDirectory } from "@/components/properties/PropertiesDirectory";
import { Breadcrumbs } from "@/components/seo/Breadcrumbs";
import { JsonLd } from "@/components/seo/JsonLd";
import { TIER_1_LOCATIONS } from "@/data/locations";
import { getPageMeta } from "@/lib/api";
import {
  getAllPublishedListings,
  getStartingPriceLabel,
} from "@/lib/listings";
import { buildBreadcrumbSchema, buildItemListSchema } from "@/lib/schema";
import { buildCanonicalUrl, buildPageMetadata } from "@/lib/seo";

export const revalidate = 300;

interface PropertiesPageProps {
  searchParams: Promise<{
    type?: string;
    category?: string;
    district?: string;
    q?: string;
    search?: string;
    sort?: string;
  }>;
}

export async function generateMetadata(): Promise<Metadata> {
  try {
    const meta = await getPageMeta("properties");
    return buildPageMetadata({
      title: meta.title,
      absoluteTitle: true,
      description: meta.description,
      path: "/properties",
      keywords: meta.keywords,
    });
  } catch {
    return buildPageMetadata({
      title: "Verified Properties for Sale in Kegalle & Sri Lanka",
      description:
        "Browse verified clear-deed lands, houses, and commercial properties for sale in Kegalle, Sabaragamuwa, and Sri Lanka with Win Win Solutions (PV 00357665).",
      path: "/properties",
    });
  }
}

export default async function PropertiesPage({
  searchParams,
}: PropertiesPageProps) {
  const params = await searchParams;
  const listings = await getAllPublishedListings();
  const startingPrice = getStartingPriceLabel(listings);

  const locationOptions = Array.from(
    new Set(
      listings
        .flatMap((item) => [item.city, item.district])
        .filter((v): v is string => Boolean(v && v.trim())),
    ),
  ).sort();

  const breadcrumbs = [
    { name: "Home", path: "/" },
    { name: "Properties", path: "/properties" },
  ];

  const schemas = [
    buildBreadcrumbSchema(breadcrumbs),
    buildItemListSchema(
      "Verified Properties for Sale — Win Win Solutions",
      "/properties",
      listings.map((item) => ({
        name: item.title,
        url: buildCanonicalUrl(`/properties/${item.slug}`),
        image: item.primaryImageUrl,
      })),
    ),
  ];

  return (
    <div className="bg-white py-10 text-[#0B0B0B] sm:py-14">
      <JsonLd data={schemas} />

      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <Breadcrumbs items={breadcrumbs} className="mb-5" />

        <div className="mb-8 flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
          <div>
            <span className="editorial-eyebrow">Verified Portfolio</span>
            <h1 className="mt-3 font-heading text-3xl font-extrabold tracking-tight text-[#0B0B0B] sm:text-5xl">
              Verified Properties for{" "}
              <span className="font-serif text-[1.1em] font-normal italic">
                Sale
              </span>
            </h1>
            <p className="mt-2.5 max-w-2xl text-sm leading-relaxed text-[#525252]">
              Clear-deed lands, family houses, and commercial investments
              published directly by Win Win Solutions across Kegalle,
              Sabaragamuwa, and Sri Lanka.
              {startingPrice ? ` Active listings starting from ${startingPrice}.` : ""}
            </p>
          </div>
          <Link
            href="/sell-your-land"
            className="btn-pill-light self-start px-5 py-2.5 text-xs lg:self-auto"
          >
            <span>Have Property to Sell?</span>
            <ArrowRight className="h-3.5 w-3.5 text-brand-red" />
          </Link>
        </div>

        <PropertiesDirectory
          listings={listings}
          locations={locationOptions}
          initialType={params.type ?? params.category ?? ""}
          initialDistrict={params.district ?? ""}
          initialQuery={params.q ?? params.search ?? ""}
          initialSort={params.sort ?? "newest"}
        />

        {/* Regional Location Shortcuts */}
        <section className="mt-14 rounded-3xl border border-black/10 bg-[#F6F6F5] p-6 sm:p-8">
          <div className="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
            <div>
              <h2 className="font-heading text-xl font-extrabold text-[#0B0B0B]">
                Browse by Kegalle &amp; Sabaragamuwa Location
              </h2>
              <p className="mt-1 text-xs text-[#525252]">
                Explore local guides, road connectivity, and active properties
                by area.
              </p>
            </div>
            <Link
              href="/locations"
              className="text-xs font-bold text-brand-red hover:underline"
            >
              All Sri Lanka Locations &rarr;
            </Link>
          </div>
          <div className="mt-4 flex flex-wrap gap-2">
            {TIER_1_LOCATIONS.map((loc) => (
              <Link
                key={loc.slug}
                href={`/locations/${loc.slug}`}
                className="inline-flex items-center gap-1.5 rounded-full border border-black/10 bg-white px-3.5 py-1.5 text-xs font-semibold text-[#0B0B0B] transition hover:border-brand-red hover:text-brand-red"
              >
                <MapPin className="h-3.5 w-3.5 text-brand-red" aria-hidden="true" />
                <span>{loc.name}</span>
              </Link>
            ))}
          </div>
        </section>
      </div>
    </div>
  );
}
