import Image from "next/image";
import Link from "next/link";
import { ArrowRight, FileCheck2, MapPin, Ruler, Tag } from "lucide-react";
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

  return (
    <article className="group flex h-full flex-col overflow-hidden rounded-2xl border border-line bg-canvas-surface shadow-card transition-all duration-300 hover:-translate-y-1 hover:border-brand-red/60 hover:shadow-glow">
      <Link
        href={`/properties/${property.slug}`}
        className="relative block h-56 w-full overflow-hidden bg-canvas-elevated"
      >
        <Image
          src={imageSrc}
          alt={property.title}
          fill
          sizes="(max-width: 768px) 100vw, (max-width: 1200px) 50vw, 33vw"
          className="object-cover transition-transform duration-500 group-hover:scale-105"
        />
        <div
          aria-hidden="true"
          className="absolute inset-0 bg-gradient-to-t from-canvas/85 via-transparent to-transparent"
        />

        <span className="absolute left-3 top-3 rounded-md bg-gradient-to-r from-brand-red to-brand-redDeep px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider text-white shadow">
          {property.propertyType}
        </span>

        {property.isFeatured && (
          <span className="absolute right-3 top-3 rounded-md border border-brand-gold/40 bg-canvas/85 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-brand-gold backdrop-blur">
            Featured
          </span>
        )}

        {property.legal.deedType && (
          <span className="absolute bottom-3 right-3 inline-flex items-center gap-1.5 rounded-md border border-white/15 bg-canvas/85 px-2.5 py-1 text-[11px] font-semibold text-ink-primary backdrop-blur">
            <FileCheck2 className="h-3.5 w-3.5 text-brand-red" />
            {property.legal.deedType}
          </span>
        )}
      </Link>

      <div className="flex flex-1 flex-col p-5">
        <div className="mb-1.5 flex items-center gap-1.5 text-xs text-ink-muted">
          <MapPin className="h-3.5 w-3.5 shrink-0 text-brand-red" />
          <span className="truncate">{locationLabel || "Sri Lanka"}</span>
        </div>

        <h3 className="line-clamp-2 font-heading text-base font-bold leading-snug text-white transition group-hover:text-brand-red">
          <Link href={`/properties/${property.slug}`}>{property.title}</Link>
        </h3>

        <div className="my-4 grid grid-cols-2 gap-2 border-y border-line/70 py-3 text-xs text-ink-secondary">
          <div className="flex items-center gap-1.5">
            <Ruler className="h-3.5 w-3.5 shrink-0 text-brand-red" />
            <span className="truncate">
              {property.extent.totalPerches.toLocaleString("en-LK", {
                maximumFractionDigits: 1,
              })}{" "}
              Perches
            </span>
          </div>
          <div className="flex items-center justify-end gap-1.5">
            <Tag className="h-3.5 w-3.5 shrink-0 text-brand-gold" />
            <span className="truncate">
              {property.pricing.pricePerPerch
                ? `${formatLkr(property.pricing.pricePerPerch)}/Pc`
                : property.pricing.priceType || "Lump Sum"}
            </span>
          </div>
        </div>

        <div className="mt-auto flex items-end justify-between gap-3">
          <div>
            <p className="text-[11px] uppercase tracking-wider text-ink-muted">
              Asking Price
            </p>
            <p className="font-heading text-lg font-extrabold text-brand-red">
              {formatLkr(property.pricing.askingPrice)}
            </p>
          </div>
          <Link
            href={`/properties/${property.slug}`}
            className="btn-crimson px-3.5 py-2 text-xs"
          >
            <span>Details</span>
            <ArrowRight className="h-3.5 w-3.5" />
          </Link>
        </div>
      </div>
    </article>
  );
}
