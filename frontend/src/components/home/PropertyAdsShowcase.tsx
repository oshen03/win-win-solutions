"use client";

import Image from "next/image";
import { useEffect, useMemo, useState } from "react";
import {
  CheckCircle2,
  ExternalLink,
  Info,
  Layers,
  MapPin,
  MessageCircle,
  Phone,
  X,
  ZoomIn,
} from "lucide-react";
import type { PropertyAd } from "@/types/api";

interface PropertyAdsShowcaseProps {
  ads: PropertyAd[];
}

const DEFAULT_CATEGORIES = ["Land Sale", "House for Sale", "Commercial"];

export function PropertyAdsShowcase({ ads }: PropertyAdsShowcaseProps) {
  const [selectedCategory, setSelectedCategory] = useState<string>("all");
  const [activeAd, setActiveAd] = useState<PropertyAd | null>(null);
  const [failedImages, setFailedImages] = useState<Record<number, boolean>>({});

  const categories = useMemo(() => {
    const discovered = Array.from(
      new Set(ads.map((ad) => ad.category).filter(Boolean)),
    );
    return discovered.length > 0 ? discovered : DEFAULT_CATEGORIES;
  }, [ads]);

  const filteredAds = useMemo(() => {
    if (selectedCategory === "all") return ads;
    return ads.filter((ad) => ad.category === selectedCategory);
  }, [ads, selectedCategory]);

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

  const resolveImage = (ad: PropertyAd) =>
    failedImages[ad.id] ? "/img/win%20win%20solutions.png" : ad.imageUrl;

  return (
    <div>
      {/* Category Filter Pills */}
      <div
        role="tablist"
        aria-label="Filter property flyers by category"
        className="mb-10 flex flex-wrap items-center justify-center gap-2.5"
      >
        <button
          type="button"
          role="tab"
          aria-selected={selectedCategory === "all"}
          onClick={() => setSelectedCategory("all")}
          className={`rounded-full border px-4 py-2 text-xs font-bold tracking-wide transition ${
            selectedCategory === "all"
              ? "border-brand-red bg-brand-red text-white shadow-glow"
              : "border-line bg-canvas-surface text-ink-secondary hover:border-brand-red/50 hover:text-white"
          }`}
        >
          All Showcases ({ads.length})
        </button>

        {categories.map((category) => {
          const count = ads.filter((a) => a.category === category).length;
          const active = selectedCategory === category;
          return (
            <button
              key={category}
              type="button"
              role="tab"
              aria-selected={active}
              onClick={() => setSelectedCategory(category)}
              className={`rounded-full border px-4 py-2 text-xs font-bold tracking-wide transition ${
                active
                  ? "border-brand-red bg-brand-red text-white shadow-glow"
                  : "border-line bg-canvas-surface text-ink-secondary hover:border-brand-red/50 hover:text-white"
              }`}
            >
              {category} ({count})
            </button>
          );
        })}
      </div>

      {/* 4-Column Responsive Flyer Grid */}
      {filteredAds.length === 0 ? (
        <div className="rounded-2xl border border-line bg-canvas-surface p-12 text-center">
          <p className="text-sm text-ink-muted">
            No promotional property flyers are currently listed in this
            category. Check back soon or explore our verified brokering catalog.
          </p>
        </div>
      ) : (
        <div className="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
          {filteredAds.map((ad) => {
            const isSquare = ad.aspectRatio === "square";
            return (
              <article
                key={ad.id}
                className="group flex h-full flex-col overflow-hidden rounded-2xl border border-line bg-[#0d121c] shadow-card transition-all duration-300 hover:-translate-y-1.5 hover:border-brand-red/50 hover:shadow-glow"
              >
                <button
                  type="button"
                  onClick={() => setActiveAd(ad)}
                  className="relative flex h-[340px] w-full items-center justify-center overflow-hidden bg-[#080c14] text-left focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-red"
                  aria-label={`Preview full flyer for ${ad.title}`}
                >
                  <span className="absolute left-3 top-3 z-10 inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-[#0d121c]/90 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-white backdrop-blur">
                    <span className="h-1.5 w-1.5 rounded-full bg-brand-red shadow-[0_0_8px_#E53935]" />
                    {ad.category}
                  </span>

                  {ad.badge && (
                    <span className="absolute right-3 top-3 z-10 rounded-full bg-gradient-to-r from-brand-red to-brand-redDeep px-2.5 py-1 text-[10px] font-bold text-white shadow">
                      {ad.badge}
                    </span>
                  )}

                  <div
                    className={`relative transition-transform duration-300 group-hover:scale-[1.03] ${
                      isSquare
                        ? "h-[86%] w-[86%] overflow-hidden rounded-xl shadow-2xl"
                        : "h-full w-full"
                    }`}
                  >
                    <Image
                      src={resolveImage(ad)}
                      alt={ad.title}
                      fill
                      sizes="(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 25vw"
                      className="object-contain"
                      onError={() =>
                        setFailedImages((prev) => ({ ...prev, [ad.id]: true }))
                      }
                    />
                  </div>

                  <span className="absolute bottom-3 left-3 z-10 inline-flex translate-y-2 items-center gap-1 rounded-md border border-white/15 bg-black/75 px-2.5 py-1 text-[11px] font-semibold text-white opacity-0 backdrop-blur transition-all duration-200 group-hover:translate-y-0 group-hover:opacity-100">
                    <ZoomIn className="h-3.5 w-3.5" />
                    View Full Flyer
                  </span>
                </button>

                <div className="flex flex-1 flex-col border-t border-white/5 p-4">
                  <h3
                    title={ad.title}
                    className="line-clamp-2 min-h-[2.6rem] font-sans text-sm font-bold leading-snug text-white"
                  >
                    {ad.title}
                  </h3>

                  {ad.location && (
                    <p className="mt-1.5 flex items-center gap-1.5 text-xs text-ink-muted">
                      <MapPin className="h-3.5 w-3.5 shrink-0 text-brand-red" />
                      <span className="truncate">{ad.location}</span>
                    </p>
                  )}

                  <div className="my-3 flex items-center justify-between gap-2 rounded-lg border border-white/10 bg-white/[0.03] px-2.5 py-1.5 text-xs">
                    <span className="flex items-center gap-1.5 truncate font-medium text-ink-secondary">
                      <Layers className="h-3.5 w-3.5 shrink-0 text-brand-red" />
                      <span className="truncate">{ad.specs.summary}</span>
                    </span>
                    {ad.priceText && (
                      <span className="shrink-0 font-bold text-brand-gold">
                        {ad.priceText}
                      </span>
                    )}
                  </div>

                  <div className="mt-auto flex items-center gap-2">
                    <button
                      type="button"
                      onClick={() => setActiveAd(ad)}
                      className="inline-flex flex-1 items-center justify-center gap-1.5 rounded-lg border border-white/15 bg-white/5 px-3 py-2 text-xs font-semibold text-white transition hover:border-brand-red hover:bg-brand-red"
                    >
                      <Info className="h-3.5 w-3.5" />
                      <span>More Details</span>
                    </button>
                    <a
                      href={ad.whatsappUrl}
                      target="_blank"
                      rel="noopener noreferrer"
                      aria-label={`Inquire on WhatsApp about ${ad.title}`}
                      className="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#25D366] text-white shadow transition hover:scale-105 hover:bg-[#1ebc59]"
                    >
                      <MessageCircle className="h-4 w-4" />
                    </a>
                  </div>
                </div>
              </article>
            );
          })}
        </div>
      )}

      {/* High-Resolution Flyer Modal */}
      {activeAd && (
        <div
          role="dialog"
          aria-modal="true"
          aria-labelledby="flyer-modal-title"
          className="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4 backdrop-blur-sm"
          onClick={() => setActiveAd(null)}
        >
          <div
            className="relative max-h-[92vh] w-full max-w-5xl overflow-y-auto rounded-2xl border border-line bg-[#0f1523] shadow-2xl"
            onClick={(e) => e.stopPropagation()}
          >
            <div className="flex items-center justify-between border-b border-line px-6 py-4">
              <div className="flex flex-wrap items-center gap-2">
                <span className="rounded-full bg-brand-red px-3 py-1 text-xs font-bold text-white">
                  {activeAd.category}
                </span>
                {activeAd.badge && (
                  <span className="rounded-full border border-brand-gold/40 bg-brand-gold/10 px-3 py-1 text-xs font-bold text-brand-gold">
                    {activeAd.badge}
                  </span>
                )}
              </div>
              <button
                type="button"
                onClick={() => setActiveAd(null)}
                aria-label="Close property flyer preview"
                className="rounded-lg p-1.5 text-ink-muted transition hover:bg-white/10 hover:text-white"
              >
                <X className="h-5 w-5" />
              </button>
            </div>

            <div className="grid grid-cols-1 gap-6 p-6 lg:grid-cols-2">
              <div className="relative flex min-h-[340px] items-center justify-center overflow-hidden rounded-xl border border-line bg-[#080c14] lg:min-h-[480px]">
                <Image
                  src={resolveImage(activeAd)}
                  alt={activeAd.title}
                  fill
                  sizes="(max-width: 1024px) 100vw, 50vw"
                  className="object-contain p-2"
                />
              </div>

              <div className="flex flex-col">
                <h3
                  id="flyer-modal-title"
                  className="font-heading text-2xl font-extrabold text-white"
                >
                  {activeAd.title}
                </h3>

                <p className="mt-2 flex items-center gap-2 text-sm text-ink-secondary">
                  <MapPin className="h-4 w-4 shrink-0 text-brand-red" />
                  <span>{activeAd.location || "Kegalle, Sri Lanka"}</span>
                </p>

                <p className="mt-4 font-heading text-2xl font-black text-brand-red">
                  {activeAd.priceText || "Price on Inquiry"}
                </p>

                <div className="mt-4 flex flex-wrap items-center gap-3 rounded-xl border border-line bg-canvas-surface px-4 py-3 text-sm text-ink-secondary">
                  <CheckCircle2 className="h-4 w-4 shrink-0 text-brand-gold" />
                  <span>{activeAd.specs.summary || "Clear Sinnakkara Deeds"}</span>
                </div>

                <h4 className="mt-6 text-xs font-bold uppercase tracking-widest text-ink-muted">
                  Property Overview &amp; Key Details
                </h4>
                <p className="mt-2 flex-1 text-sm leading-relaxed text-ink-secondary">
                  {activeAd.description ||
                    "Contact Win Win Solutions directly for full deeds, survey plans, and an accompanied site visit."}
                </p>

                <div className="mt-6 flex flex-wrap gap-3 border-t border-line pt-5">
                  <a
                    href={activeAd.whatsappUrl}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-[#25D366] px-5 py-3 text-sm font-bold text-white shadow transition hover:bg-[#1ebc59]"
                  >
                    <MessageCircle className="h-4 w-4" />
                    <span>Inquire on WhatsApp</span>
                  </a>

                  <a
                    href={`tel:${activeAd.contactPhone.replace(/[^0-9+]/g, "")}`}
                    className="btn-ghost-dark px-4 py-3 text-sm"
                  >
                    <Phone className="h-4 w-4 text-brand-gold" />
                    <span>Call Us</span>
                  </a>

                  {activeAd.googleMapsUrl && (
                    <a
                      href={activeAd.googleMapsUrl}
                      target="_blank"
                      rel="noopener noreferrer"
                      className="btn-outline-crimson px-4 py-3 text-sm"
                    >
                      <ExternalLink className="h-4 w-4" />
                      <span>View Map</span>
                    </a>
                  )}
                </div>
              </div>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}
