import type { Metadata } from "next";
import Link from "next/link";
import { notFound } from "next/navigation";
import {
  ArrowLeft,
  Check,
  Compass,
  ExternalLink,
  FileCheck2,
  MapPin,
  Ruler,
  ShieldCheck,
} from "lucide-react";
import { InquiryFormContainer } from "@/components/properties/InquiryFormContainer";
import { PropertyCard } from "@/components/properties/PropertyCard";
import { PropertyGallery } from "@/components/properties/PropertyGallery";
import { JsonLd } from "@/components/seo/JsonLd";
import { ApiNotFoundError, getPropertyBySlug, SITE_URL } from "@/lib/api";
import { formatDate, formatLkr } from "@/lib/format";

export const revalidate = 60;

interface PropertyDetailPageProps {
  params: Promise<{ slug: string }>;
}

export async function generateMetadata({
  params,
}: PropertyDetailPageProps): Promise<Metadata> {
  const { slug } = await params;

  try {
    const { data: property } = await getPropertyBySlug(slug);
    const canonical = `${SITE_URL}/properties/${property.slug}`;
    const priceLabel = formatLkr(property.pricing.askingPrice);
    const description =
      property.description?.slice(0, 155) ||
      `${property.title} in ${property.location.district || "Sri Lanka"} (${property.extent.formatted}) listed at ${priceLabel}.`;

    return {
      title: property.title,
      description,
      alternates: { canonical },
      openGraph: {
        type: "article",
        title: property.title,
        description,
        url: canonical,
        images: [
          {
            url: property.heroImageUrl,
            alt: property.title,
          },
        ],
      },
      twitter: {
        card: "summary_large_image",
        title: property.title,
        description,
        images: [property.heroImageUrl],
      },
    };
  } catch {
    return {
      title: "Property Listing",
      description: "Verified property listing by Win Win Solutions, Sri Lanka.",
    };
  }
}

export default async function PropertyDetailPage({
  params,
}: PropertyDetailPageProps) {
  const { slug } = await params;

  let detail;
  try {
    detail = await getPropertyBySlug(slug);
  } catch (error) {
    if (error instanceof ApiNotFoundError) {
      notFound();
    }
    throw error;
  }

  const { data: property, relatedProperties } = detail;

  const listingSchema: Record<string, unknown> = {
    "@context": "https://schema.org",
    "@type": "RealEstateListing",
    name: property.title,
    description: property.description || property.title,
    url: `${SITE_URL}/properties/${property.slug}`,
    image:
      property.gallery.length > 0
        ? property.gallery.map((g) => g.url)
        : [property.heroImageUrl],
    datePosted: property.createdAt ?? undefined,
    offers: {
      "@type": "Offer",
      price: property.pricing.askingPrice ?? undefined,
      priceCurrency: property.pricing.currency,
      availability: "https://schema.org/InStock",
    },
    address: {
      "@type": "PostalAddress",
      streetAddress: property.location.address,
      addressLocality: property.location.city ?? property.location.district,
      addressRegion: property.location.province ?? "Sri Lanka",
      addressCountry: "LK",
    },
    ...(property.location.coordinates.latitude &&
    property.location.coordinates.longitude
      ? {
          geo: {
            "@type": "GeoCoordinates",
            latitude: property.location.coordinates.latitude,
            longitude: property.location.coordinates.longitude,
          },
        }
      : {}),
  };

  const breadcrumbSchema: Record<string, unknown> = {
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    itemListElement: [
      {
        "@type": "ListItem",
        position: 1,
        name: "Home",
        item: `${SITE_URL}/`,
      },
      {
        "@type": "ListItem",
        position: 2,
        name: "Properties",
        item: `${SITE_URL}/properties`,
      },
      {
        "@type": "ListItem",
        position: 3,
        name: property.title,
        item: `${SITE_URL}/properties/${property.slug}`,
      },
    ],
  };

  return (
    <>
      <JsonLd data={[listingSchema, breadcrumbSchema]} />

      <div className="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        {/* Top Back Link & Title Bar */}
        <Link
          href="/properties"
          className="inline-flex items-center gap-1.5 text-xs font-semibold text-ink-muted transition hover:text-brand-red"
        >
          <ArrowLeft className="h-3.5 w-3.5" />
          <span>Back to Properties Catalog</span>
        </Link>

        <div className="mt-4 flex flex-col justify-between gap-4 border-b border-line pb-6 lg:flex-row lg:items-end">
          <div>
            <div className="flex flex-wrap items-center gap-2">
              <span className="rounded-md bg-brand-red px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider text-white">
                {property.propertyType}
              </span>
              {property.location.district && (
                <span className="rounded-md border border-line bg-canvas-elevated px-2.5 py-1 text-[11px] font-semibold text-ink-secondary">
                  {property.location.city
                    ? `${property.location.city}, ${property.location.district}`
                    : property.location.district}
                </span>
              )}
              {property.legal.deedType && (
                <span className="inline-flex items-center gap-1 rounded-md border border-emerald-500/30 bg-emerald-500/10 px-2.5 py-1 text-[11px] font-semibold text-emerald-300">
                  <ShieldCheck className="h-3.5 w-3.5" />
                  {property.legal.deedType}
                </span>
              )}
            </div>

            <h1 className="mt-3 font-heading text-2xl font-black text-white sm:text-3xl">
              {property.title}
            </h1>

            <p className="mt-2 flex items-center gap-1.5 text-sm text-ink-muted">
              <MapPin className="h-4 w-4 shrink-0 text-brand-red" />
              <span>{property.location.address}</span>
            </p>
          </div>

          <div className="lg:text-right">
            <p className="text-xs uppercase tracking-wider text-ink-muted">
              Asking Price ({property.pricing.priceType || "Total"})
            </p>
            <p className="font-heading text-3xl font-black text-brand-red">
              {formatLkr(property.pricing.askingPrice)}
            </p>
            {property.pricing.pricePerPerch && (
              <p className="mt-0.5 text-xs font-medium text-brand-gold">
                {formatLkr(property.pricing.pricePerPerch)} per perch
              </p>
            )}
          </div>
        </div>

        {/* Main 2-Column Content */}
        <div className="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-12">
          <div className="space-y-6 lg:col-span-8">
            <PropertyGallery
              title={property.title}
              heroImageUrl={property.heroImageUrl}
              gallery={property.gallery}
            />

            {/* Specifications Grid */}
            <section className="rounded-2xl border border-line bg-canvas-surface p-6 shadow-card">
              <h2 className="font-heading text-lg font-extrabold text-white">
                Property Specifications &amp; Legal Verification
              </h2>

              <div className="mt-5 grid grid-cols-2 gap-3.5 sm:grid-cols-4">
                <div className="rounded-xl border border-line bg-canvas p-4 text-center">
                  <Ruler className="mx-auto h-4 w-4 text-brand-red" />
                  <p className="mt-2 text-[11px] uppercase tracking-wider text-ink-muted">
                    Total Extent
                  </p>
                  <p className="mt-1 font-heading text-base font-extrabold text-white">
                    {property.extent.totalPerches.toLocaleString("en-LK", {
                      maximumFractionDigits: 2,
                    })}{" "}
                    Pcs
                  </p>
                  <p className="mt-0.5 text-xs font-semibold text-brand-red">
                    {property.extent.formatted}
                  </p>
                </div>

                <div className="rounded-xl border border-line bg-canvas p-4 text-center">
                  <FileCheck2 className="mx-auto h-4 w-4 text-emerald-400" />
                  <p className="mt-2 text-[11px] uppercase tracking-wider text-ink-muted">
                    Deed Title
                  </p>
                  <p className="mt-1 font-heading text-base font-extrabold text-white">
                    {property.legal.deedType || "Clear Deed"}
                  </p>
                  <p className="mt-0.5 text-xs text-emerald-400">Verified</p>
                </div>

                <div className="rounded-xl border border-line bg-canvas p-4 text-center">
                  <Compass className="mx-auto h-4 w-4 text-brand-gold" />
                  <p className="mt-2 text-[11px] uppercase tracking-wider text-ink-muted">
                    Survey Plan
                  </p>
                  <p className="mt-1 truncate font-heading text-sm font-extrabold text-white">
                    {property.legal.surveyPlanNumber || "Surveyed"}
                  </p>
                  <p className="mt-0.5 text-xs text-ink-muted">
                    {property.legal.surveyDate
                      ? formatDate(property.legal.surveyDate)
                      : "Approved Plan"}
                  </p>
                </div>

                <div className="rounded-xl border border-line bg-canvas p-4 text-center">
                  <MapPin className="mx-auto h-4 w-4 text-brand-red" />
                  <p className="mt-2 text-[11px] uppercase tracking-wider text-ink-muted">
                    District
                  </p>
                  <p className="mt-1 font-heading text-base font-extrabold text-white">
                    {property.location.district || "Sri Lanka"}
                  </p>
                  <p className="mt-0.5 text-xs text-ink-muted">
                    {property.location.province || "Verified Zone"}
                  </p>
                </div>
              </div>

              {(property.legal.surveyorName || property.location.googleMapsPin) && (
                <div className="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-line/70 bg-canvas/70 px-4 py-3 text-xs text-ink-secondary">
                  {property.legal.surveyorName && (
                    <span>
                      Licensed Surveyor:{" "}
                      <strong className="text-white">
                        {property.legal.surveyorName}
                      </strong>
                    </span>
                  )}
                  {property.location.googleMapsPin && (
                    <a
                      href={property.location.googleMapsPin}
                      target="_blank"
                      rel="noopener noreferrer"
                      className="inline-flex items-center gap-1.5 font-semibold text-brand-gold hover:underline"
                    >
                      <span>Open Location Pin in Google Maps</span>
                      <ExternalLink className="h-3.5 w-3.5" />
                    </a>
                  )}
                </div>
              )}
            </section>

            {/* Description & Infrastructure Features */}
            <section className="rounded-2xl border border-line bg-canvas-surface p-6 shadow-card">
              <h2 className="font-heading text-lg font-extrabold text-white">
                Property Description
              </h2>
              <p className="mt-3 whitespace-pre-line text-sm leading-relaxed text-ink-secondary">
                {property.description ||
                  "Contact Win Win Solutions for complete title documentation, zoning confirmation, and an accompanied inspection."}
              </p>

              {property.features.length > 0 && (
                <div className="mt-6 border-t border-line pt-5">
                  <h3 className="font-heading text-sm font-bold uppercase tracking-wider text-white">
                    Utilities, Road Access &amp; Infrastructure
                  </h3>
                  <div className="mt-3 flex flex-wrap gap-2">
                    {property.features.map((feature) => (
                      <span
                        key={feature}
                        className="inline-flex items-center gap-1.5 rounded-lg border border-line bg-canvas px-3 py-1.5 text-xs font-medium text-ink-primary"
                      >
                        <Check className="h-3.5 w-3.5 text-brand-red" />
                        {feature}
                      </span>
                    ))}
                  </div>
                </div>
              )}
            </section>
          </div>

          {/* Sticky Right Inquiry Sidebar (Container/Presenter) */}
          <aside className="lg:col-span-4">
            <div className="sticky top-24">
              <InquiryFormContainer
                propertyId={property.id}
                defaultBudget={property.pricing.askingPrice}
                whatsappUrl={property.whatsappUrl}
              />
            </div>
          </aside>
        </div>

        {/* Related Properties */}
        {relatedProperties.length > 0 && (
          <section className="mt-16 border-t border-line pt-12">
            <div className="mb-8 flex items-end justify-between">
              <div>
                <span className="section-eyebrow">Similar Opportunities</span>
                <h2 className="mt-2 font-heading text-2xl font-black text-white">
                  Related Properties in{" "}
                  <span className="gradient-text">
                    {property.location.district}
                  </span>
                </h2>
              </div>
              <Link
                href={`/properties?district=${encodeURIComponent(property.location.district || "")}`}
                className="text-xs font-bold text-brand-red hover:underline"
              >
                Explore all &rarr;
              </Link>
            </div>

            <div className="grid grid-cols-1 gap-6 md:grid-cols-3">
              {relatedProperties.slice(0, 3).map((rel) => (
                <PropertyCard key={rel.id} property={rel} />
              ))}
            </div>
          </section>
        )}
      </div>
    </>
  );
}
