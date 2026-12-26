import Image from "next/image";
import Link from "next/link";
import { ArrowUpRight, MapPin } from "lucide-react";
import {
  buildDescriptivePropertyAlt,
  type UnifiedListing,
} from "@/lib/listings";

interface UnifiedListingCardProps {
  listing: UnifiedListing;
  headingLevel?: "h2" | "h3";
}

export function UnifiedListingCard({
  listing,
  headingLevel = "h3",
}: UnifiedListingCardProps) {
  const Heading = headingLevel;
  const altText = buildDescriptivePropertyAlt(listing);
  const href = `/properties/${listing.slug}`;

  return (
    <article className="group flex h-full flex-col overflow-hidden rounded-2xl border border-black/10 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-black/20 hover:shadow-xl">
      <Link
        href={href}
        aria-label={`View property details: ${listing.title}`}
        className="relative block aspect-[4/3] w-full overflow-hidden bg-[#F6F6F5]"
      >
        <Image
          src={listing.primaryImageUrl}
          alt={altText}
          fill
          sizes="(max-width: 768px) 100vw, (max-width: 1024px) 50vw, 33vw"
          className="object-contain p-1.5 transition-transform duration-500 group-hover:scale-[1.03]"
        />

        <span className="absolute left-3 top-3 rounded-full bg-white/95 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-[#0B0B0B] shadow-sm backdrop-blur">
          {listing.category}
        </span>

        {listing.badge && (
          <span className="absolute right-3 top-3 hidden max-w-[55%] truncate rounded-full bg-brand-red px-2.5 py-1 text-[10px] font-bold text-white shadow-sm sm:inline-flex">
            {listing.badge}
          </span>
        )}
      </Link>

      <div className="flex flex-1 flex-col p-4 sm:p-5">
        <div className="flex items-center gap-1.5 text-xs text-[#525252]">
          <MapPin
            className="h-3.5 w-3.5 shrink-0 text-brand-red"
            aria-hidden="true"
          />
          <span className="truncate">{listing.locationLabel}</span>
        </div>

        <Heading className="mt-1.5 line-clamp-2 font-heading text-sm font-bold leading-snug text-[#0B0B0B] transition group-hover:text-brand-red sm:text-base">
          <Link href={href} aria-label={listing.title}>
            {listing.title}
          </Link>
        </Heading>

        {(listing.specsSummary || listing.deedType) && (
          <p className="mt-2 text-xs text-[#525252]">
            {[listing.specsSummary, listing.deedType].filter(Boolean).join(" • ")}
          </p>
        )}

        <div className="mt-auto flex items-end justify-between gap-3 border-t border-black/10 pt-3.5 mt-4">
          <div className="min-w-0">
            <p className="text-[10px] font-semibold uppercase tracking-wider text-[#525252]">
              Asking Price
            </p>
            <p className="truncate font-heading text-base font-extrabold text-brand-red sm:text-lg">
              {listing.priceDisplay}
            </p>
          </div>

          <Link
            href={href}
            aria-label={`Inspect ${listing.title}`}
            className="inline-flex shrink-0 items-center gap-1 rounded-full bg-[#0B0B0B] px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-brand-red"
          >
            <span>Details</span>
            <ArrowUpRight className="h-3.5 w-3.5" aria-hidden="true" />
          </Link>
        </div>
      </div>
    </article>
  );
}
