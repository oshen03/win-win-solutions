"use client";

import Link from "next/link";
import { useMemo, useState } from "react";
import { ArrowUpRight } from "lucide-react";
import { UnifiedListingCard } from "@/components/properties/UnifiedListingCard";
import type { ListingCategoryGroup, UnifiedListing } from "@/lib/listings";

interface FeaturedPropertiesSectionProps {
  listings: UnifiedListing[];
  startingPriceLabel?: string | null;
}

export function FeaturedPropertiesSection({
  listings,
  startingPriceLabel,
}: FeaturedPropertiesSectionProps) {
  const [activeCategory, setActiveCategory] = useState<
    "All" | ListingCategoryGroup
  >("All");
  const [showAll, setShowAll] = useState(false);

  const categories = useMemo(() => {
    const present = Array.from(new Set(listings.map((item) => item.categoryGroup)));
    return present.length > 1 ? (["All", ...present] as const) : [];
  }, [listings]);

  const filteredItems = useMemo(() => {
    if (activeCategory === "All") return listings;
    return listings.filter((item) => item.categoryGroup === activeCategory);
  }, [listings, activeCategory]);

  const INITIAL_COUNT = 6;
  const visibleItems = showAll
    ? filteredItems
    : filteredItems.slice(0, INITIAL_COUNT);
  const hasMore = filteredItems.length > INITIAL_COUNT;

  return (
    <section
      id="featured-properties"
      className="bg-white py-16 text-[#0B0B0B] sm:py-24"
    >
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div className="flex flex-col justify-between gap-6 md:flex-row md:items-end">
          <div>
            {startingPriceLabel && (
              <span className="inline-flex items-center gap-1.5 rounded-full border border-brand-red/25 bg-brand-red/5 px-3 py-1 text-xs font-bold text-brand-red">
                Live Verified Listings &bull; From {startingPriceLabel}
              </span>
            )}
            <h2 className="mt-3 font-heading text-4xl font-extrabold leading-[1.05] tracking-tight text-[#0B0B0B] sm:text-5xl">
              Featured{" "}
              <span className="block font-serif text-[1.12em] font-normal italic tracking-normal text-[#0B0B0B]">
                Properties
              </span>
            </h2>
          </div>

          <div className="flex flex-col items-start gap-4 md:max-w-sm md:items-end md:text-right">
            <p className="text-sm leading-relaxed text-[#525252]">
              Handpicked clear-deed lands, family houses, and commercial
              investments across Kegalle, Sabaragamuwa, and Sri Lanka.
            </p>
            <Link href="/properties" className="btn-pill-red px-5 py-2.5">
              <span>Browse All Properties</span>
              <ArrowUpRight className="h-4 w-4" />
            </Link>
          </div>
        </div>

        {categories.length > 0 && (
          <div
            role="tablist"
            aria-label="Filter featured properties"
            className="mt-8 flex flex-wrap items-center gap-2 border-b border-black/10 pb-5"
          >
            {categories.map((cat) => {
              const selected = activeCategory === cat;
              return (
                <button
                  key={cat}
                  type="button"
                  role="tab"
                  aria-selected={selected}
                  onClick={() => {
                    setActiveCategory(cat);
                    setShowAll(false);
                  }}
                  className={`rounded-full px-4 py-1.5 text-xs font-semibold transition ${
                    selected
                      ? "bg-[#0B0B0B] text-white"
                      : "bg-[#F6F6F5] text-[#525252] hover:bg-black/10 hover:text-[#0B0B0B]"
                  }`}
                >
                  {cat}
                </button>
              );
            })}
          </div>
        )}

        {visibleItems.length === 0 ? (
          <div className="mt-10 rounded-2xl border border-black/10 bg-[#F6F6F5] px-6 py-16 text-center">
            <p className="font-heading text-lg font-bold text-[#0B0B0B]">
              Portfolio updating
            </p>
            <p className="mt-2 text-sm text-[#525252]">
              Browse our verified properties page or contact our Kegalle desk
              for current availability.
            </p>
            <div className="mt-6 flex flex-wrap justify-center gap-3">
              <Link href="/properties" className="btn-pill-dark px-5 py-2.5">
                View Properties
              </Link>
            </div>
          </div>
        ) : (
          <div className="mt-8 grid grid-cols-1 gap-5 sm:mt-10 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6">
            {visibleItems.map((listing) => (
              <UnifiedListingCard
                key={listing.slug}
                listing={listing}
                headingLevel="h3"
              />
            ))}
          </div>
        )}

        {hasMore && (
          <div className="mt-10 text-center">
            <button
              type="button"
              onClick={() => setShowAll((prev) => !prev)}
              className="btn-pill-light px-6 py-2.5"
            >
              {showAll
                ? "Show Less"
                : `Show All ${filteredItems.length} Featured Properties`}
            </button>
          </div>
        )}
      </div>
    </section>
  );
}
