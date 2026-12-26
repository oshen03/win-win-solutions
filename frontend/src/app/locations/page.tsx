import type { Metadata } from "next";
import Link from "next/link";
import { ArrowRight, MapPin } from "lucide-react";
import { Breadcrumbs } from "@/components/seo/Breadcrumbs";
import { JsonLd } from "@/components/seo/JsonLd";
import {
  TIER_1_LOCATIONS,
  TIER_3_LOCATIONS,
  matchListingsForLocation,
} from "@/data/locations";
import { getAllPublishedListings } from "@/lib/listings";
import { buildBreadcrumbSchema } from "@/lib/schema";
import { buildPageMetadata } from "@/lib/seo";

export const revalidate = 300;

export const metadata: Metadata = buildPageMetadata({
  title: "Property Locations in Kegalle, Sabaragamuwa & Sri Lanka",
  description:
    "Explore clear-deed lands, houses, and commercial properties across Kegalle, Mawanella, Warakapola, Rambukkana, Kotiyakumbura, Uthuwankanda, Ratnapura, and Sri Lanka.",
  path: "/locations",
  keywords: [
    "land for sale Kegalle",
    "Mawanella land for sale",
    "Warakapola land",
    "Kotiyakumbura houses",
    "Uthuwankanda commercial property",
    "Sabaragamuwa real estate",
  ],
});

export default async function LocationsIndexPage() {
  const listings = await getAllPublishedListings();

  const breadcrumbs = [
    { name: "Home", path: "/" },
    { name: "Locations", path: "/locations" },
  ];

  return (
    <div className="bg-white py-10 text-[#0B0B0B] sm:py-14">
      <JsonLd data={buildBreadcrumbSchema(breadcrumbs)} />

      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <Breadcrumbs items={breadcrumbs} className="mb-5" />

        <div className="max-w-3xl">
          <span className="editorial-eyebrow">Regional Coverage</span>
          <h1 className="mt-3 font-heading text-3xl font-extrabold tracking-tight text-[#0B0B0B] sm:text-5xl">
            Sri Lanka Property{" "}
            <span className="font-serif text-[1.1em] font-normal italic">
              Locations
            </span>
          </h1>
          <p className="mt-3 text-sm leading-relaxed text-[#525252] sm:text-base">
            Headquartered in Kegalle, Win Win Solutions focuses on clear-deed
            properties across Sabaragamuwa Province while supporting verified
            brokerage, construction, and solar clients islandwide.
          </p>
        </div>

        {/* Tier 1 Priority Kegalle & Sabaragamuwa */}
        <section className="mt-10" aria-labelledby="tier1-locations-heading">
          <h2
            id="tier1-locations-heading"
            className="font-heading text-2xl font-extrabold text-[#0B0B0B]"
          >
            Kegalle District &amp; Sabaragamuwa Priority Areas
          </h2>
          <p className="mt-1 text-sm text-[#525252]">
            Dedicated local area guides, active listings, and direct Kegalle
            head-office inspection support.
          </p>

          <div className="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            {TIER_1_LOCATIONS.map((loc) => {
              const { exactMatches } = matchListingsForLocation(loc, listings);
              return (
                <Link
                  key={loc.slug}
                  href={`/locations/${loc.slug}`}
                  className="group flex flex-col justify-between rounded-2xl border border-black/10 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:border-brand-red/50 hover:shadow-lg"
                >
                  <div>
                    <div className="flex items-center justify-between gap-2">
                      <span className="inline-flex items-center gap-1 text-xs font-bold text-brand-red">
                        <MapPin className="h-3.5 w-3.5" aria-hidden="true" />
                        <span>{loc.province.replace(" Province", "")}</span>
                      </span>
                      {exactMatches.length > 0 && (
                        <span className="rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-emerald-800">
                          {exactMatches.length}{" "}
                          {exactMatches.length === 1 ? "listing" : "listings"}
                        </span>
                      )}
                    </div>
                    <h3 className="mt-2 font-heading text-lg font-extrabold text-[#0B0B0B] transition group-hover:text-brand-red">
                      {loc.name}
                    </h3>
                    <p className="mt-2 line-clamp-3 text-xs leading-relaxed text-[#525252]">
                      {loc.directAnswer}
                    </p>
                  </div>

                  <span className="mt-4 inline-flex items-center gap-1 text-xs font-bold text-[#0B0B0B] transition group-hover:text-brand-red">
                    <span>Explore {loc.name}</span>
                    <ArrowRight className="h-3.5 w-3.5 transition group-hover:translate-x-1" />
                  </span>
                </Link>
              );
            })}
          </div>
        </section>

        {/* Tier 3 Islandwide Districts */}
        <section
          className="mt-14 border-t border-black/10 pt-10"
          aria-labelledby="tier3-locations-heading"
        >
          <h2
            id="tier3-locations-heading"
            className="font-heading text-2xl font-extrabold text-[#0B0B0B]"
          >
            Islandwide Expansion Districts
          </h2>
          <p className="mt-1 text-sm text-[#525252]">
            Looking to buy, sell, or build in another Sri Lankan district? Browse
            district hubs or request verified off-market sourcing.
          </p>

          <div className="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
            {TIER_3_LOCATIONS.map((loc) => {
              const { exactMatches } = matchListingsForLocation(loc, listings);
              return (
                <Link
                  key={loc.slug}
                  href={`/locations/${loc.slug}`}
                  className="group flex items-center justify-between rounded-xl border border-black/10 bg-[#F6F6F5] px-4 py-3 text-sm font-semibold text-[#0B0B0B] transition hover:border-brand-red hover:bg-white hover:text-brand-red"
                >
                  <span>{loc.name}</span>
                  {exactMatches.length > 0 ? (
                    <span className="rounded-full bg-brand-red px-2 py-0.5 text-[10px] font-bold text-white">
                      {exactMatches.length}
                    </span>
                  ) : (
                    <ArrowRight className="h-3.5 w-3.5 text-[#737373] transition group-hover:text-brand-red" />
                  )}
                </Link>
              );
            })}
          </div>
        </section>
      </div>
    </div>
  );
}
