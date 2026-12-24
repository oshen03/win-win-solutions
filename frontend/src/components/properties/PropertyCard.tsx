import Image from "next/image";
import Link from "next/link";
import { ArrowUpRight, MapPin } from "lucide-react";
import { formatLkr, safeImageUrl } from "@/lib/format";
import type { Property } from "@/types/api";

interface PropertyCardProps {
  property: Property;
}

export function PropertyCard({ property }: PropertyCardProps) {
  const imageSrc = safeImageUrl(property.primaryImageUrl);
  const locationLabel = [property.location.city, property.location.district]
    .filter(Boolean)
    .join(", ");

  const perchesLabel = `${property.extent.totalPerches.toLocaleString("en-LK", {
    maximumFractionDigits: 1,
  })} Perches`;

  return (
    <article className="group flex h-full flex-col overflow-hidden rounded-2xl border border-black/10 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-black/20 hover:shadow-lg">
      <Link
        href={`/properties/${property.slug}`}
        className="relative block aspect-[4/3] w-full overflow-hidden bg-[#F6F6F5]"
      >
        <Image
          src={imageSrc}
          alt={property.title}
          fill
          sizes="(max-width: 1024px) 50vw, 33vw"
          className="object-cover transition-transform duration-500 group-hover:scale-105"
        />

        <span className="absolute left-2 top-2 max-w-[calc(100%-1rem)] truncate whitespace-nowrap rounded-full bg-white/90 px-2 py-0.5 text-[9px] font-bold uppercase tracking-wider text-[#0B0B0B] shadow-sm backdrop-blur sm:left-3 sm:top-3 sm:max-w-[65%] sm:px-2.5 sm:py-1 sm:text-[10px]">
          {property.propertyType}
        </span>

        {property.isFeatured && (
          <span className="absolute right-2 top-2 hidden rounded-full bg-brand-red px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white shadow-sm sm:inline-flex sm:right-3 sm:top-3">
            Featured
          </span>
        )}
      </Link>

      <div className="flex flex-1 flex-col p-3 sm:p-5">
        <div className="flex items-center gap-1 text-[11px] text-[#525252] sm:text-xs">
          <MapPin className="h-3 w-3 shrink-0 text-brand-red sm:h-3.5 sm:w-3.5" />
          <span className="truncate">{locationLabel || "Sri Lanka"}</span>
        </div>

        <h3 className="mt-1 line-clamp-2 font-heading text-xs font-bold leading-snug text-[#0B0B0B] transition group-hover:text-brand-red sm:mt-1.5 sm:text-base">
          <Link href={`/properties/${property.slug}`}>{property.title}</Link>
        </h3>

        <p className="mt-1.5 truncate text-[11px] text-[#525252] sm:text-xs">
          {perchesLabel}
          {property.legal.deedType ? ` • ${property.legal.deedType}` : ""}
        </p>

        <div className="mt-auto flex items-end justify-between gap-2 border-t border-black/10 pt-2.5 sm:pt-4 mt-3">
          <div className="min-w-0">
            <p className="hidden text-[10px] font-semibold uppercase tracking-wider text-[#525252] sm:block">
              Asking Price
            </p>
            <p className="truncate font-heading text-xs font-extrabold text-brand-red sm:text-lg">
              {formatLkr(property.pricing.askingPrice, { compact: true })}
            </p>
          </div>
          <Link
            href={`/properties/${property.slug}`}
            aria-label={`View details for ${property.title}`}
            className="inline-flex shrink-0 items-center justify-center rounded-full bg-[#0B0B0B] p-1.5 text-white transition hover:bg-brand-red sm:gap-1 sm:px-3.5 sm:py-2 sm:text-xs sm:font-semibold"
          >
            <span className="hidden sm:inline">View</span>
            <ArrowUpRight className="h-3.5 w-3.5" />
          </Link>
        </div>
      </div>
    </article>
  );
}
