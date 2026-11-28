"use client";

import { useRouter } from "next/navigation";
import { useState, useTransition } from "react";
import { RotateCcw, Search, SlidersHorizontal } from "lucide-react";
import type { PropertyFacets } from "@/types/api";

interface PropertyFilterBarProps {
  facets: PropertyFacets;
  initialValues: {
    district: string;
    propertyType: string;
    priceRange: string;
    search: string;
  };
}

export function PropertyFilterBar({
  facets,
  initialValues,
}: PropertyFilterBarProps) {
  const router = useRouter();
  const [isPending, startTransition] = useTransition();

  const [district, setDistrict] = useState(initialValues.district);
  const [propertyType, setPropertyType] = useState(initialValues.propertyType);
  const [priceRange, setPriceRange] = useState(initialValues.priceRange);
  const [search, setSearch] = useState(initialValues.search);

  const pushFilters = (next: {
    district: string;
    propertyType: string;
    priceRange: string;
    search: string;
  }) => {
    const params = new URLSearchParams();
    if (next.district) params.set("district", next.district);
    if (next.propertyType) params.set("property_type", next.propertyType);
    if (next.priceRange) params.set("price_range", next.priceRange);
    if (next.search.trim()) params.set("search", next.search.trim());

    const qs = params.toString();
    startTransition(() => {
      router.push(qs ? `/properties?${qs}` : "/properties", { scroll: false });
    });
  };

  const handleReset = () => {
    setDistrict("");
    setPropertyType("");
    setPriceRange("");
    setSearch("");
    startTransition(() => {
      router.push("/properties", { scroll: false });
    });
  };

  const hasActiveFilters = Boolean(
    district || propertyType || priceRange || search.trim(),
  );

  return (
    <form
      onSubmit={(e) => {
        e.preventDefault();
        pushFilters({ district, propertyType, priceRange, search });
      }}
      className="rounded-2xl border border-line bg-canvas-surface p-4 shadow-card"
    >
      <div className="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-12">
        {/* Search Input */}
        <div className="relative lg:col-span-3">
          <Search className="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-muted" />
          <input
            type="text"
            value={search}
            onChange={(e) => setSearch(e.target.value)}
            placeholder="Search town, road, title..."
            aria-label="Search properties"
            className="w-full rounded-xl border border-line bg-canvas px-3 py-2.5 pl-9 text-sm text-white placeholder:text-ink-muted focus:border-brand-red focus:outline-none"
          />
        </div>

        {/* District */}
        <div className="lg:col-span-2">
          <select
            value={district}
            aria-label="Filter by district"
            onChange={(e) => {
              const value = e.target.value;
              setDistrict(value);
              pushFilters({ district: value, propertyType, priceRange, search });
            }}
            className="w-full rounded-xl border border-line bg-canvas px-3 py-2.5 text-sm text-white focus:border-brand-red focus:outline-none"
          >
            <option value="">All Districts</option>
            {facets.districts.map((d) => (
              <option key={d} value={d}>
                {d}
              </option>
            ))}
          </select>
        </div>

        {/* Property Type */}
        <div className="lg:col-span-3">
          <select
            value={propertyType}
            aria-label="Filter by property type"
            onChange={(e) => {
              const value = e.target.value;
              setPropertyType(value);
              pushFilters({ district, propertyType: value, priceRange, search });
            }}
            className="w-full rounded-xl border border-line bg-canvas px-3 py-2.5 text-sm text-white focus:border-brand-red focus:outline-none"
          >
            <option value="">All Property Types</option>
            {facets.propertyTypes.map((type) => (
              <option key={type} value={type}>
                {type}
              </option>
            ))}
          </select>
        </div>

        {/* Price Range */}
        <div className="lg:col-span-2">
          <select
            value={priceRange}
            aria-label="Filter by price range"
            onChange={(e) => {
              const value = e.target.value;
              setPriceRange(value);
              pushFilters({ district, propertyType, priceRange: value, search });
            }}
            className="w-full rounded-xl border border-line bg-canvas px-3 py-2.5 text-sm text-white focus:border-brand-red focus:outline-none"
          >
            <option value="">Any Price Range</option>
            {facets.priceRanges.map((range) => (
              <option key={range.value} value={range.value}>
                {range.label}
              </option>
            ))}
          </select>
        </div>

        {/* Submit & Reset */}
        <div className="flex items-center gap-2 lg:col-span-2">
          <button
            type="submit"
            disabled={isPending}
            className="btn-crimson flex-1 py-2.5 text-xs disabled:opacity-60"
          >
            <SlidersHorizontal className="h-3.5 w-3.5" />
            <span>{isPending ? "Filtering..." : "Filter"}</span>
          </button>

          {hasActiveFilters && (
            <button
              type="button"
              onClick={handleReset}
              title="Reset all filters"
              aria-label="Reset all filters"
              className="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-line bg-canvas-elevated text-ink-secondary transition hover:border-brand-red hover:text-white"
            >
              <RotateCcw className="h-4 w-4" />
            </button>
          )}
        </div>
      </div>
    </form>
  );
}
