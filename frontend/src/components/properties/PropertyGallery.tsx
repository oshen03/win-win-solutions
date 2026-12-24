"use client";

import Image from "next/image";
import { useEffect, useState } from "react";
import { ChevronLeft, ChevronRight, Expand, X } from "lucide-react";
import type { MediaItem } from "@/types/api";

interface PropertyGalleryProps {
  title: string;
  heroImageUrl: string;
  gallery: MediaItem[];
}

export function PropertyGallery({
  title,
  heroImageUrl,
  gallery,
}: PropertyGalleryProps) {
  const images =
    gallery.length > 0
      ? gallery.map((item) => ({ url: item.url, alt: item.name || title }))
      : [
          {
            url: heroImageUrl || "/img/Main%20Road%20POV%20from%20Entrance.jpeg",
            alt: title,
          },
        ];

  const [activeIndex, setActiveIndex] = useState(0);
  const [lightboxOpen, setLightboxOpen] = useState(false);
  const [failedMap, setFailedMap] = useState<Record<number, boolean>>({});

  useEffect(() => {
    if (!lightboxOpen) return;
    const onKeyDown = (event: KeyboardEvent) => {
      if (event.key === "Escape") setLightboxOpen(false);
      if (event.key === "ArrowRight") {
        setActiveIndex((prev) => (prev + 1) % images.length);
      }
      if (event.key === "ArrowLeft") {
        setActiveIndex((prev) => (prev - 1 + images.length) % images.length);
      }
    };
    window.addEventListener("keydown", onKeyDown);
    return () => window.removeEventListener("keydown", onKeyDown);
  }, [lightboxOpen, images.length]);

  const resolveUrl = (idx: number) =>
    failedMap[idx]
      ? "/img/Main%20Road%20POV%20from%20Entrance.jpeg"
      : images[idx].url;

  return (
    <div className="space-y-3">
      <div className="group relative aspect-[16/10] w-full overflow-hidden rounded-2xl border border-black/10 bg-[#F6F6F5] shadow-sm">
        <Image
          src={resolveUrl(activeIndex)}
          alt={images[activeIndex].alt}
          fill
          priority
          sizes="(max-width: 1024px) 100vw, 66vw"
          className="object-cover transition-transform duration-500 group-hover:scale-[1.02]"
          onError={() =>
            setFailedMap((prev) => ({ ...prev, [activeIndex]: true }))
          }
        />

        <button
          type="button"
          onClick={() => setLightboxOpen(true)}
          aria-label="Open full-screen image lightbox"
          className="absolute bottom-3 right-3 inline-flex items-center gap-1.5 rounded-full bg-white/90 px-3 py-1.5 text-xs font-semibold text-[#0B0B0B] shadow-sm backdrop-blur transition hover:bg-[#0B0B0B] hover:text-white sm:bottom-4 sm:right-4"
        >
          <Expand className="h-3.5 w-3.5" />
          <span>Expand</span>
        </button>

        {images.length > 1 && (
          <>
            <button
              type="button"
              onClick={() =>
                setActiveIndex(
                  (prev) => (prev - 1 + images.length) % images.length,
                )
              }
              aria-label="Previous image"
              className="absolute left-3 top-1/2 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-[#0B0B0B] shadow-sm backdrop-blur transition hover:bg-[#0B0B0B] hover:text-white sm:h-10 sm:w-10"
            >
              <ChevronLeft className="h-5 w-5" />
            </button>
            <button
              type="button"
              onClick={() =>
                setActiveIndex((prev) => (prev + 1) % images.length)
              }
              aria-label="Next image"
              className="absolute right-3 top-1/2 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-[#0B0B0B] shadow-sm backdrop-blur transition hover:bg-[#0B0B0B] hover:text-white sm:h-10 sm:w-10"
            >
              <ChevronRight className="h-5 w-5" />
            </button>
          </>
        )}
      </div>

      {images.length > 1 && (
        <div className="grid grid-cols-4 gap-2 sm:grid-cols-6 sm:gap-2.5">
          {images.map((img, idx) => (
            <button
              key={`${img.url}-${idx}`}
              type="button"
              onClick={() => setActiveIndex(idx)}
              className={`relative aspect-[4/3] overflow-hidden rounded-xl border transition ${
                idx === activeIndex
                  ? "border-brand-red ring-2 ring-brand-red/30"
                  : "border-black/10 opacity-75 hover:opacity-100"
              }`}
            >
              <Image
                src={resolveUrl(idx)}
                alt={img.alt}
                fill
                sizes="120px"
                className="object-cover"
              />
            </button>
          ))}
        </div>
      )}

      {lightboxOpen && (
        <div
          role="dialog"
          aria-modal="true"
          aria-label={`${title} image lightbox`}
          className="fixed inset-0 z-50 flex items-center justify-center bg-black/90 p-4 backdrop-blur-sm"
          onClick={() => setLightboxOpen(false)}
        >
          <button
            type="button"
            onClick={() => setLightboxOpen(false)}
            aria-label="Close lightbox"
            className="absolute right-5 top-5 rounded-full bg-white/15 p-2 text-white transition hover:bg-brand-red"
          >
            <X className="h-6 w-6" />
          </button>

          <div
            className="relative h-[80vh] w-full max-w-5xl"
            onClick={(e) => e.stopPropagation()}
          >
            <Image
              src={resolveUrl(activeIndex)}
              alt={images[activeIndex].alt}
              fill
              sizes="100vw"
              className="object-contain"
            />
          </div>
        </div>
      )}
    </div>
  );
}
