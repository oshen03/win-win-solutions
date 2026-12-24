"use client";

import Image from "next/image";
import Link from "next/link";
import { useEffect, useMemo, useState } from "react";
import {
  ArrowUpRight,
  ExternalLink,
  MapPin,
  MessageCircle,
  Phone,
  X,
} from "lucide-react";
import { safeImageUrl } from "@/lib/format";
import { WhatsAppPrivacyNote } from "@/components/legal/PrivacyConsentCheckboxes";
import type { PropertyAd } from "@/types/api";

interface FeaturedPropertiesSectionProps {
  propertyAds: PropertyAd[];
}

function mapCategory(raw: string): string {
  const lower = raw.toLowerCase();
  if (lower.includes("house") || lower.includes("residential")) return "Houses";
  if (lower.includes("commercial") || lower.includes("hotel"))
    return "Commercial";
  return "Land";
}

export function FeaturedPropertiesSection({
  propertyAds,
}: FeaturedPropertiesSectionProps) {
  const [activeCategory, setActiveCategory] = useState<string>("All");
  const [showAll, setShowAll] = useState(false);
  const [activeFlyer, setActiveFlyer] = useState<PropertyAd | null>(null);
  const [failedImages, setFailedImages] = useState<Record<number, boolean>>({});

  const items = useMemo(
    () =>
      propertyAds.map((ad) => ({
        ad,
        group: mapCategory(ad.category),
      })),
    [propertyAds],
  );

  const categories = useMemo(() => {
    const present = Array.from(new Set(items.map((item) => item.group)));
    return present.length > 1 ? ["All", ...present] : [];
  }, [items]);

  const filteredItems = useMemo(() => {
    if (activeCategory === "All") return items;
    return items.filter((item) => item.group === activeCategory);
  }, [items, activeCategory]);

  const INITIAL_COUNT = 6;
  const visibleItems = showAll
    ? filteredItems
    : filteredItems.slice(0, INITIAL_COUNT);
  const hasMore = filteredItems.length > INITIAL_COUNT;

  useEffect(() => {
    if (!activeFlyer) return;
    const onKeyDown = (event: KeyboardEvent) => {
      if (event.key === "Escape") setActiveFlyer(null);
    };
    const prevOverflow = document.body.style.overflow;
    document.body.style.overflow = "hidden";
    window.addEventListener("keydown", onKeyDown);
    return () => {
      document.body.style.overflow = prevOverflow;
      window.removeEventListener("keydown", onKeyDown);
    };
  }, [activeFlyer]);

  const getImageSrc = (ad: PropertyAd) =>
    failedImages[ad.id]
      ? "/images/brand/winwin-logo.png"
      : safeImageUrl(ad.imageUrl, "/images/brand/winwin-logo.png");

  return (
    <section
      id="featured-properties"
      className="bg-white py-16 text-[#0B0B0B] sm:py-24"
    >
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {/* Reference-style Header Row */}
        <div className="flex flex-col justify-between gap-6 md:flex-row md:items-end">
          <div>
            <h2 className="font-heading text-4xl font-extrabold leading-[1.05] tracking-tight text-[#0B0B0B] sm:text-5xl">
              Featured{" "}
              <span className="block font-serif text-[1.12em] font-normal italic tracking-normal text-[#0B0B0B]">
                Properties
              </span>
            </h2>
          </div>

          <div className="flex flex-col items-start gap-4 md:max-w-sm md:items-end md:text-right">
            <p className="text-sm leading-relaxed text-[#525252]">
              Handpicked lands, residences, and commercial properties across
              Kegalle, Kandy, and Sri Lanka.
            </p>
            <Link href="/properties" className="btn-pill-red px-5 py-2.5">
              <span>View All</span>
              <ArrowUpRight className="h-4 w-4" />
            </Link>
          </div>
        </div>

        {/* Minimal Category Tabs */}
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

        {/* Standalone Artwork & Property Ads Grid (2 columns on mobile & sm) */}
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
          <div className="mt-8 grid grid-cols-2 gap-3 sm:mt-10 sm:gap-5 lg:grid-cols-3 lg:gap-6">
            {visibleItems.map(({ ad }) => (
              <button
                key={ad.id}
                type="button"
                onClick={() => setActiveFlyer(ad)}
                className="group flex aspect-[4/5] flex-col overflow-hidden rounded-2xl border border-black/10 bg-white text-left shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-black/20 hover:shadow-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-red"
                aria-label={`View details for ${ad.title}`}
              >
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
                <div className="shrink-0 border-t border-black/10 bg-white p-2.5 sm:p-4">
                  <div className="flex flex-col gap-0.5 sm:flex-row sm:items-baseline sm:justify-between sm:gap-3">
                    <h3 className="line-clamp-1 font-heading text-[11px] font-bold text-[#0B0B0B] transition group-hover:text-brand-red sm:text-sm">
                      {ad.title}
                    </h3>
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

        {/* Expand / Collapse Toggle */}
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

      {/* Light-Theme Detail Modal */}
      {activeFlyer && (
        <div
          role="dialog"
          aria-modal="true"
          aria-labelledby="property-modal-title"
          className="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-sm"
          onClick={() => setActiveFlyer(null)}
        >
          <div
            className="relative max-h-[92vh] w-full max-w-4xl overflow-y-auto rounded-3xl bg-white text-[#0B0B0B] shadow-2xl"
            onClick={(e) => e.stopPropagation()}
          >
            <div className="flex items-center justify-between border-b border-black/10 px-6 py-4">
              <div className="flex flex-wrap items-center gap-2">
                <span className="rounded-full bg-[#F6F6F5] px-3 py-1 text-xs font-semibold text-[#0B0B0B]">
                  {activeFlyer.category}
                </span>
                {activeFlyer.badge && (
                  <span className="rounded-full bg-brand-red/10 px-3 py-1 text-xs font-semibold text-brand-red">
                    {activeFlyer.badge}
                  </span>
                )}
              </div>
              <button
                type="button"
                onClick={() => setActiveFlyer(null)}
                aria-label="Close property details"
                className="rounded-full p-1.5 text-[#525252] transition hover:bg-black/5 hover:text-[#0B0B0B]"
              >
                <X className="h-5 w-5" />
              </button>
            </div>

            <div className="grid grid-cols-1 gap-6 p-6 md:grid-cols-2">
              <div className="relative min-h-[300px] overflow-hidden rounded-2xl bg-[#F6F6F5] md:min-h-[440px]">
                <Image
                  src={getImageSrc(activeFlyer)}
                  alt={activeFlyer.title}
                  fill
                  sizes="(max-width: 768px) 100vw, 50vw"
                  className="object-contain p-2"
                />
              </div>

              <div className="flex flex-col">
                <h3
                  id="property-modal-title"
                  className="font-heading text-2xl font-extrabold text-[#0B0B0B]"
                >
                  {activeFlyer.title}
                </h3>

                <p className="mt-2 flex items-center gap-1.5 text-sm text-[#525252]">
                  <MapPin className="h-4 w-4 shrink-0 text-brand-red" />
                  <span>{activeFlyer.location || "Kegalle, Sri Lanka"}</span>
                </p>

                <p className="mt-4 font-heading text-2xl font-black text-brand-red">
                  {activeFlyer.priceText || "Price on Request"}
                </p>

                {activeFlyer.specs.summary && (
                  <p className="mt-3 inline-flex self-start rounded-full bg-[#F6F6F5] px-3.5 py-1.5 text-xs font-semibold text-[#0B0B0B]">
                    {activeFlyer.specs.summary}
                  </p>
                )}

                <p className="mt-5 flex-1 text-sm leading-relaxed text-[#525252]">
                  {activeFlyer.description ||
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
                  {activeFlyer.googleMapsUrl && (
                    <a
                      href={activeFlyer.googleMapsUrl}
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
    </section>
  );
}
