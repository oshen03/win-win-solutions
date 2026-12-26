"use client";

import { useMemo, useState } from "react";
import { ArrowUpDown, RotateCcw, Search, SearchX } from "lucide-react";
import { UnifiedListingCard } from "./UnifiedListingCard";
import type { ListingCategoryGroup, UnifiedListing } from "@/lib/listings";

type SortMode = "newest" | "price_asc" | "price_desc";
type FilterGroup = "All" | ListingCategoryGroup;

const CATEGORY_GROUPS: FilterGroup[] = ["All", "Land", "Houses", "Commercial"];

interface PropertiesDirectoryProps {
  listings: UnifiedListing[];
  locations: string[];
  initialType?: string;
  initialDistrict?: string;
  initialQuery?: string;
  initialSort?: string;
}

function normalizeInitialGroup(raw: string): FilterGroup {
  const lower = raw.trim().toLowerCase();
  if (lower === "land" || lower.includes("land")) return "Land";
  if (lower === "houses" || lower.includes("house") || lower.includes("home")) {
    return "Houses";
  }
  if (lower === "commercial" || lower.includes("hotel")) return "Commercial";
  return "All";
}

function normalizeInitialSort(raw: string): SortMode {
  if (raw === "price_asc" || raw === "price_desc" || raw === "newest") {
    return raw;
  }
  return "newest";
}

export function PropertiesDirectory({
  listings,
  locations,
  initialType = "",
  initialDistrict = "",
  initialQuery = "",
  initialSort = "newest",
}: PropertiesDirectoryProps) {
  const [group, setGroup] = useState<FilterGroup>(() =>
    normalizeInitialGroup(initialType),
  );
  const [district, setDistrict] = useState(initialDistrict);
  const [query, setQuery] = useState(initialQuery);
  const [sort, setSort] = useState<SortMode>(() =>
    normalizeInitialSort(initialSort),
  );

  const filteredListings = useMemo(() => {
    const term = query.trim().toLowerCase();
    const locTerm = district.trim().toLowerCase();

    const matched = listings.filter((item) => {
      if (group !== "All" && item.categoryGroup !== group) return false;
      if (locTerm) {
        const locHaystack = [
          item.city,
          item.district,
          item.province,
          item.locationLabel,
          item.address,
        ]
          .filter(Boolean)
          .join(" ")
          .toLowerCase();
        if (!locHaystack.includes(locTerm)) return false;
      }
      if (term) {
        const haystack = [
          item.title,
          item.locationLabel,
          item.address,
          item.district,
          item.city,
          item.category,
          item.badge,
          item.description,
          item.deedType,
        ]
          .filter(Boolean)
          .join(" ")
          .toLowerCase();
        if (!haystack.includes(term)) return false;
      }
      return true;
    });

    return [...matched].sort((a, b) => {
      if (sort === "price_asc") {
        const ap = a.priceNumeric ?? Number.MAX_SAFE_INTEGER;
        const bp = b.priceNumeric ?? Number.MAX_SAFE_INTEGER;
        return ap - bp;
      }
      if (sort === "price_desc") {
        const ap = a.priceNumeric ?? -1;
        const bp = b.priceNumeric ?? -1;
        return bp - ap;
      }
      const at = a.updatedAt ? Date.parse(a.updatedAt) : 0;
      const bt = b.updatedAt ? Date.parse(b.updatedAt) : 0;
      return bt - at;
    });
  }, [listings, group, district, query, sort]);

  const hasFilters = Boolean(
    group !== "All" || district || query.trim() || sort !== "newest",
  );

  const resetFilters = () => {
    setGroup("All");
    setDistrict("");
    setQuery("");
    setSort("newest");
  };

  return (
    <div>
      {/* Filter & Sort Controls */}
      <div className="mb-6 rounded-2xl border border-black/10 bg-[#F6F6F5] p-3.5 sm:p-4">
        <div className="grid grid-cols-1 gap-2.5 sm:grid-cols-2 lg:grid-cols-12">
          <div className="relative sm:col-span-2 lg:col-span-5">
            <Search
              className="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#737373]"
              aria-hidden="true"
            />
            <input
              type="search"
              value={query}
              onChange={(e) => setQuery(e.target.value)}
              placeholder="Search town, road, house, land..."
              aria-label="Search verified properties"
              className="input-light pl-10"
            />
          </div>

          <div className="lg:col-span-3">
            <select
              value={district}
              aria-label="Filter by district or town"
              onChange={(e) => setDistrict(e.target.value)}
              className="input-light"
            >
              <option value="">All Districts &amp; Towns</option>
              {locations.map((loc) => (
                <option key={loc} value={loc}>
                  {loc}
                </option>
              ))}
            </select>
          </div>

          <div className="relative lg:col-span-3">
            <ArrowUpDown
              className="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#737373]"
              aria-hidden="true"
            />
            <select
              value={sort}
              aria-label="Sort properties"
              onChange={(e) => setSort(e.target.value as SortMode)}
              className="input-light pl-10"
            >
              <option value="newest">Sort: Newest Listed</option>
              <option value="price_asc">Price: Low to High (LKR)</option>
              <option value="price_desc">Price: High to Low (LKR)</option>
            </select>
          </div>

          <div className="flex items-center justify-end lg:col-span-1">
            {hasFilters ? (
              <button
                type="button"
                onClick={resetFilters}
                aria-label="Reset filters"
                className="inline-flex h-10 w-full items-center justify-center gap-1.5 rounded-full border border-black/15 bg-white px-3 text-xs font-semibold text-[#0B0B0B] transition hover:border-brand-red hover:text-brand-red lg:w-10 lg:px-0"
              >
                <RotateCcw className="h-4 w-4" aria-hidden="true" />
                <span className="lg:hidden">Reset</span>
              </button>
            ) : (
              <span className="hidden h-10 lg:block" />
            )}
          </div>
        </div>

        {/* Category Filter Tabs */}
        <div
          role="tablist"
          aria-label="Property types"
          className="mt-3 flex flex-wrap gap-2 border-t border-black/10 pt-3"
        >
          {CATEGORY_GROUPS.map((tab) => {
            const count =
              tab === "All"
                ? listings.length
                : listings.filter((item) => item.categoryGroup === tab).length;
            const selected = group === tab;
            return (
              <button
                key={tab}
                type="button"
                role="tab"
                aria-selected={selected}
                onClick={() => setGroup(tab)}
                className={`rounded-full px-3.5 py-1.5 text-xs font-semibold transition ${
                  selected
                    ? "bg-[#0B0B0B] text-white"
                    : "bg-white text-[#525252] hover:bg-black/10 hover:text-[#0B0B0B]"
                }`}
              >
                {tab} ({count})
              </button>
            );
          })}
        </div>
      </div>

      {/* Results Count */}
      <div className="mb-5 text-xs text-[#525252]">
        Showing{" "}
        <span className="font-bold text-[#0B0B0B]">
          {filteredListings.length}
        </span>{" "}
        of <span className="font-bold text-[#0B0B0B]">{listings.length}</span>{" "}
        verified published properties
      </div>

      {/* Crawlable Listing Grid */}
      {filteredListings.length === 0 ? (
        <div className="rounded-2xl border border-black/10 bg-[#F6F6F5] px-6 py-16 text-center">
          <SearchX
            className="mx-auto h-10 w-10 text-[#737373]"
            aria-hidden="true"
          />
          <h2 className="mt-4 font-heading text-lg font-bold text-[#0B0B0B]">
            No properties match your current filters
          </h2>
          <p className="mt-2 text-sm text-[#525252]">
            Try resetting your search filters or message our Kegalle desk on
            WhatsApp for unlisted off-market opportunities.
          </p>
          {hasFilters && (
            <button
              type="button"
              onClick={resetFilters}
              className="btn-pill-red mt-6 px-6 py-2.5"
            >
              Reset Filters
            </button>
          )}
        </div>
      ) : (
        <div className="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6">
          {filteredListings.map((listing) => (
            <UnifiedListingCard
              key={listing.slug}
              listing={listing}
              headingLevel="h2"
            />
          ))}
        </div>
      )}
    </div>
  );
}
