"use client";

import Image from "next/image";
import { useEffect, useMemo, useState } from "react";
import {
  ExternalLink,
  MapPin,
  MessageCircle,
  Phone,
  RotateCcw,
  Search,
  SearchX,
  X,
} from "lucide-react";
import { safeImageUrl } from "@/lib/format";
import { WhatsAppPrivacyNote } from "@/components/legal/PrivacyConsentCheckboxes";
import type { PropertyAd } from "@/types/api";

interface PropertyAdsCatalogProps {
  ads: PropertyAd[];
  categories: string[];
  districts: string[];
  initialCategory?: string;
  initialDistrict?: string;
  initialSearch?: string;
}

export function PropertyAdsCatalog({
  ads,
  categories,
  districts,
  initialCategory = "",
  initialDistrict = "",
  initialSearch = "",
}: PropertyAdsCatalogProps) {
  const [category, setCategory] = useState(initialCategory);
  const [district, setDistrict] = useState(initialDistrict);
  const [search, setSearch] = useState(initialSearch);
  const [activeAd, setActiveAd] = useState<PropertyAd | null>(null);
  const [failedImages, setFailedImages] = useState<Record<number, boolean>>({});

  const filteredAds = useMemo(() => {
    const term = search.trim().toLowerCase();
    return ads.filter((ad) => {
      if (category && ad.category !== category) return false;
      if (
        district &&
        !(ad.location ?? "").toLowerCase().includes(district.toLowerCase())
      ) {
        return false;
      }
      if (term) {
        const haystack = [
          ad.title,
          ad.location,
          ad.description,
          ad.category,
          ad.badge,
        ]
          .filter(Boolean)
          .join(" ")
          .toLowerCase();
        if (!haystack.includes(term)) return false;
      }
      return true;
    });
  }, [ads, category, district, search]);

  const hasFilters = Boolean(category || district || search.trim());

  const resetFilters = () => {
    setCategory("");
    setDistrict("");
    setSearch("");
  };

  useEffect(() => {
    if (!activeAd) return;
    const onKeyDown = (event: KeyboardEvent) => {
      if (event.key === "Escape") setActiveAd(null);
    };
    const prevOverflow = document.body.style.overflow;
    document.body.style.overflow = "hidden";
    window.addEventListener("keydown", onKeyDown);
    return () => {
      document.body.style.overflow = prevOverflow;
      window.removeEventListener("keydown", onKeyDown);
    };
  }, [activeAd]);

  const getImageSrc = (ad: PropertyAd) =>
    failedImages[ad.id]
      ? "/images/brand/winwin-logo.png"
      : safeImageUrl(ad.imageUrl, "/images/brand/winwin-logo.png");

  return (
    <div>
      {/* Compact Light Filter Bar */}
      <div className="mb-6 rounded-2xl border border-black/10 bg-[#F6F6F5] p-3 sm:p-4">
        <div className="grid grid-cols-2 gap-2.5 sm:gap-3 lg:grid-cols-12">
          <div className="relative col-span-2 lg:col-span-5">
            <Search className="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#737373]" />
            <input
              type="text"
              value={search}
              onChange={(e) => setSearch(e.target.value)}
              placeholder="Search town, land, house..."
              aria-label="Search verified properties"
              className="input-light pl-10"
            />
          </div>

          <div className="lg:col-span-3">
            <select
              value={category}
              aria-label="Filter by category"
              onChange={(e) => setCategory(e.target.value)}
              className="input-light"
            >
              <option value="">All Categories</option>
              {categories.map((cat) => (
                <option key={cat} value={cat}>
                  {cat}
                </option>
              ))}
            </select>
          </div>

          <div className="lg:col-span-3">
            <select
              value={district}
              aria-label="Filter by location"
              onChange={(e) => setDistrict(e.target.value)}
              className="input-light"
            >
              <option value="">All Locations</option>
              {districts.map((dist) => (
                <option key={dist} value={dist}>
                  {dist}
                </option>
              ))}
            </select>
          </div>

          <div className="col-span-2 flex items-center justify-end lg:col-span-1">
            {hasFilters ? (
              <button
                type="button"
                onClick={resetFilters}
                aria-label="Reset filters"
                className="inline-flex h-10 w-full items-center justify-center gap-1.5 rounded-full border border-black/15 bg-white px-3 text-xs font-semibold text-[#0B0B0B] transition hover:border-brand-red hover:text-brand-red lg:w-10 lg:px-0"
              >
                <RotateCcw className="h-4 w-4" />
                <span className="lg:hidden">Reset</span>
              </button>
            ) : (
              <span className="hidden h-10 lg:block" />
            )}
          </div>
        </div>

        {categories.length > 1 && (
          <div
            role="tablist"
            aria-label="Property categories"
            className="mt-3 flex flex-wrap gap-2 border-t border-black/10 pt-3"
          >
            <button
              type="button"
              role="tab"
              aria-selected={category === ""}
              onClick={() => setCategory("")}
              className={`rounded-full px-3.5 py-1 text-xs font-semibold transition ${
                category === ""
                  ? "bg-[#0B0B0B] text-white"
                  : "bg-white text-[#525252] hover:bg-black/10 hover:text-[#0B0B0B]"
              }`}
            >
              All ({ads.length})
            </button>
            {categories.map((cat) => {
              const count = ads.filter((a) => a.category === cat).length;
              const selected = category === cat;
              return (
                <button
                  key={cat}
                  type="button"
                  role="tab"
                  aria-selected={selected}
                  onClick={() => setCategory(cat)}
                  className={`rounded-full px-3.5 py-1 text-xs font-semibold transition ${
                    selected
                      ? "bg-[#0B0B0B] text-white"
                      : "bg-white text-[#525252] hover:bg-black/10 hover:text-[#0B0B0B]"
                  }`}
                >
                  {cat} ({count})
                </button>
              );
            })}
          </div>
        )}
      </div>

      {/* Results Count */}
      <div className="mb-5 text-xs text-[#525252]">
        Showing{" "}
        <span className="font-bold text-[#0B0B0B]">{filteredAds.length}</span>{" "}
        of <span className="font-bold text-[#0B0B0B]">{ads.length}</span>{" "}
        verified properties
      </div>

      {/* 2-Column Responsive Grid on Mobile & sm Screens, 3 on lg */}
      {filteredAds.length === 0 ? (
        <div className="rounded-2xl border border-black/10 bg-[#F6F6F5] px-6 py-16 text-center">
          <SearchX className="mx-auto h-10 w-10 text-[#737373]" />
          <h2 className="mt-4 font-heading text-lg font-bold text-[#0B0B0B]">
            No properties match your filters
          </h2>
          <p className="mt-2 text-sm text-[#525252]">
            Try clearing your search or selecting a different category.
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
        <div className="grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-3 lg:gap-6">
          {filteredAds.map((ad) => (
            <button
              key={ad.id}
              type="button"
              onClick={() => setActiveAd(ad)}
              aria-label={`View details for ${ad.title}`}
              className="group flex aspect-[4/5] flex-col overflow-hidden rounded-2xl border border-black/10 bg-white text-left shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-black/20 hover:shadow-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-red"
            >
              {/* Artwork preserved unobstructed with object-contain */}
              <div className="relative w-full flex-1 overflow-hidden bg-[#F6F6F5]">
                <Image
                  src={getImageSrc(ad)}
                  alt={ad.title}
                  fill
                  sizes="(max-width: 1024px) 50vw, 33vw"
                  className="object-contain p-1.5 transition-transform duration-500 group-hover:scale-[1.03] sm:p-2"
                  onError={() =>
                    setFailedImages((prev) => ({ ...prev, [ad.id]: true }))
                  }
                />
              </div>

              {/* Caption strictly below artwork */}
              <div className="shrink-0 border-t border-black/10 bg-white p-2.5 sm:p-4">
                <div className="flex flex-col gap-0.5 sm:flex-row sm:items-baseline sm:justify-between sm:gap-3">
                  <h2 className="line-clamp-1 font-heading text-[11px] font-bold text-[#0B0B0B] transition group-hover:text-brand-red sm:text-sm">
                    {ad.title}
                  </h2>
                  <span className="shrink-0 font-heading text-[11px] font-extrabold text-brand-red sm:text-sm">
                    {ad.priceText || "Price on Request"}
                  </span>
                </div>
                <div className="mt-1 flex items-center justify-between gap-2 text-[10px] text-[#525252] sm:mt-1.5 sm:text-xs">
                  <span className="flex min-w-0 items-center gap-1 truncate">
                    <MapPin className="h-3 w-3 shrink-0 text-brand-red sm:h-3.5 sm:w-3.5" />
                    <span className="truncate">
                      {ad.location || "Sri Lanka"}
                    </span>
                  </span>
                  {ad.specs.summary && (
                    <span className="hidden shrink-0 text-[11px] font-medium text-[#525252] sm:inline">
                      {ad.specs.summary}
                    </span>
                  )}
                </div>
              </div>
            </button>
          ))}
        </div>
      )}

      {/* Light-Theme Detail Modal */}
      {activeAd && (
        <div
          role="dialog"
          aria-modal="true"
          aria-labelledby="verified-ad-modal-title"
          className="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-sm"
          onClick={() => setActiveAd(null)}
        >
          <div
            className="relative max-h-[92vh] w-full max-w-4xl overflow-y-auto rounded-3xl bg-white text-[#0B0B0B] shadow-2xl"
            onClick={(e) => e.stopPropagation()}
          >
            <div className="flex items-center justify-between border-b border-black/10 px-6 py-4">
              <div className="flex flex-wrap items-center gap-2">
                <span className="rounded-full bg-[#F6F6F5] px-3 py-1 text-xs font-semibold text-[#0B0B0B]">
                  {activeAd.category}
                </span>
                {activeAd.badge && (
                  <span className="rounded-full bg-brand-red/10 px-3 py-1 text-xs font-semibold text-brand-red">
                    {activeAd.badge}
                  </span>
                )}
              </div>
              <button
                type="button"
                onClick={() => setActiveAd(null)}
                aria-label="Close property details"
                className="rounded-full p-1.5 text-[#525252] transition hover:bg-black/5 hover:text-[#0B0B0B]"
              >
                <X className="h-5 w-5" />
              </button>
            </div>

            <div className="grid grid-cols-1 gap-6 p-6 md:grid-cols-2">
              <div className="relative min-h-[300px] overflow-hidden rounded-2xl bg-[#F6F6F5] md:min-h-[440px]">
                <Image
                  src={getImageSrc(activeAd)}
                  alt={activeAd.title}
                  fill
                  sizes="(max-width: 768px) 100vw, 50vw"
                  className="object-contain p-2"
                />
              </div>

              <div className="flex flex-col">
                <h3
                  id="verified-ad-modal-title"
                  className="font-heading text-2xl font-extrabold text-[#0B0B0B]"
                >
                  {activeAd.title}
                </h3>

                <p className="mt-2 flex items-center gap-1.5 text-sm text-[#525252]">
                  <MapPin className="h-4 w-4 shrink-0 text-brand-red" />
                  <span>{activeAd.location || "Kegalle, Sri Lanka"}</span>
                </p>

                <p className="mt-4 font-heading text-2xl font-black text-brand-red">
                  {activeAd.priceText || "Price on Request"}
                </p>

                {activeAd.specs.summary && (
                  <p className="mt-3 inline-flex self-start rounded-full bg-[#F6F6F5] px-3.5 py-1.5 text-xs font-semibold text-[#0B0B0B]">
                    {activeAd.specs.summary}
                  </p>
                )}

                <p className="mt-5 flex-1 text-sm leading-relaxed text-[#525252]">
                  {activeAd.description ||
                    "Contact Win Win Solutions directly for deeds, survey plans, and an accompanied site inspection."}
                </p>

                <div className="mt-6 flex flex-wrap gap-3 border-t border-black/10 pt-5">
                  <a
                    href="https://wa.me/94742586690"
                    target="_blank"
                    rel="noopener noreferrer"
                    className="btn-pill-red px-5 py-3"
                  >
                    <MessageCircle className="h-4 w-4 shrink-0" />
                    <span>WhatsApp: 074 258 6690</span>
                  </a>
                  <a
                    href="tel:+94701504210"
                    className="btn-pill-light px-5 py-3"
                  >
                    <Phone className="h-4 w-4 shrink-0 text-brand-red" />
                    <span>Call: 070 150 4210</span>
                  </a>
                  {activeAd.googleMapsUrl && (
                    <a
                      href={activeAd.googleMapsUrl}
                      target="_blank"
                      rel="noopener noreferrer"
                      className="btn-pill-dark px-4 py-3"
                    >
                      <ExternalLink className="h-4 w-4 shrink-0" />
                      <span>Map</span>
                    </a>
                  )}
                </div>
                <WhatsAppPrivacyNote variant="light" className="mt-3" />
              </div>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}
