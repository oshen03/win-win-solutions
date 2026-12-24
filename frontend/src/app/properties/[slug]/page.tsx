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
      { "@type": "ListItem", position: 1, name: "Home", item: `${SITE_URL}/` },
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
    <div className="bg-white py-8 text-[#0B0B0B] sm:py-12">
      <JsonLd data={[listingSchema, breadcrumbSchema]} />

      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <Link
          href="/properties"
          className="inline-flex items-center gap-1.5 text-xs font-semibold text-[#525252] transition hover:text-brand-red"
        >
          <ArrowLeft className="h-3.5 w-3.5" />
          <span>Back to Properties</span>
        </Link>

        {/* Title & Pricing Header */}
        <div className="mt-4 flex flex-col justify-between gap-4 border-b border-black/10 pb-6 lg:flex-row lg:items-end">
          <div>
            <div className="flex flex-wrap items-center gap-2">
              <span className="rounded-full bg-[#0B0B0B] px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-white">
                {property.propertyType}
              </span>
              {property.location.district && (
                <span className="rounded-full bg-[#F6F6F5] px-3 py-1 text-[11px] font-semibold text-[#0B0B0B]">
                  {property.location.city
                    ? `${property.location.city}, ${property.location.district}`
                    : property.location.district}
                </span>
              )}
              {property.legal.deedType && (
                <span className="inline-flex items-center gap-1 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-[11px] font-semibold text-emerald-800">
                  <ShieldCheck className="h-3.5 w-3.5" />
                  {property.legal.deedType}
                </span>
              )}
            </div>

            <h1 className="mt-3 font-heading text-2xl font-extrabold tracking-tight text-[#0B0B0B] sm:text-3xl">
              {property.title}
            </h1>

            <p className="mt-2 flex items-center gap-1.5 text-sm text-[#525252]">
              <MapPin className="h-4 w-4 shrink-0 text-brand-red" />
              <span>{property.location.address}</span>
            </p>
          </div>

          <div className="lg:text-right">
            <p className="text-[11px] font-semibold uppercase tracking-wider text-[#525252]">
              Asking Price ({property.pricing.priceType || "Total"})
            </p>
            <p className="font-heading text-3xl font-black text-brand-red">
              {formatLkr(property.pricing.askingPrice)}
            </p>
            {property.pricing.pricePerPerch && (
              <p className="mt-0.5 text-xs font-medium text-[#525252]">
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
            <section className="rounded-2xl border border-black/10 bg-[#F6F6F5] p-5 sm:p-6">
              <h2 className="font-heading text-lg font-extrabold text-[#0B0B0B]">
                Specifications &amp; Verification
              </h2>

              <div className="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
                <div className="rounded-xl border border-black/10 bg-white p-3.5 text-center sm:p-4">
                  <Ruler className="mx-auto h-4 w-4 text-brand-red" />
                  <p className="mt-2 text-[10px] font-semibold uppercase tracking-wider text-[#525252]">
                    Total Extent
                  </p>
                  <p className="mt-1 font-heading text-sm font-extrabold text-[#0B0B0B] sm:text-base">
                    {property.extent.totalPerches.toLocaleString("en-LK", {
                      maximumFractionDigits: 2,
                    })}{" "}
                    Pcs
                  </p>
                  <p className="mt-0.5 text-[11px] font-semibold text-brand-red">
                    {property.extent.formatted}
                  </p>
                </div>

                <div className="rounded-xl border border-black/10 bg-white p-3.5 text-center sm:p-4">
                  <FileCheck2 className="mx-auto h-4 w-4 text-emerald-600" />
                  <p className="mt-2 text-[10px] font-semibold uppercase tracking-wider text-[#525252]">
                    Deed Title
                  </p>
                  <p className="mt-1 font-heading text-sm font-extrabold text-[#0B0B0B] sm:text-base">
                    {property.legal.deedType || "Clear Deed"}
                  </p>
                  <p className="mt-0.5 text-[11px] font-medium text-emerald-700">
                    Verified
                  </p>
                </div>

                <div className="rounded-xl border border-black/10 bg-white p-3.5 text-center sm:p-4">
                  <Compass className="mx-auto h-4 w-4 text-[#0B0B0B]" />
                  <p className="mt-2 text-[10px] font-semibold uppercase tracking-wider text-[#525252]">
                    Survey Plan
                  </p>
                  <p className="mt-1 truncate font-heading text-xs font-extrabold text-[#0B0B0B] sm:text-sm">
                    {property.legal.surveyPlanNumber || "Surveyed"}
                  </p>
                  <p className="mt-0.5 text-[11px] text-[#525252]">
                    {property.legal.surveyDate
                      ? formatDate(property.legal.surveyDate)
                      : "Approved"}
                  </p>
                </div>

                <div className="rounded-xl border border-black/10 bg-white p-3.5 text-center sm:p-4">
                  <MapPin className="mx-auto h-4 w-4 text-brand-red" />
                  <p className="mt-2 text-[10px] font-semibold uppercase tracking-wider text-[#525252]">
                    District
                  </p>
                  <p className="mt-1 font-heading text-sm font-extrabold text-[#0B0B0B] sm:text-base">
                    {property.location.district || "Sri Lanka"}
                  </p>
                  <p className="mt-0.5 text-[11px] text-[#525252]">
                    {property.location.province || "Verified"}
                  </p>
                </div>
              </div>

              {(property.legal.surveyorName ||
                property.location.googleMapsPin) && (
                <div className="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-black/10 bg-white px-4 py-3 text-xs text-[#525252]">
                  {property.legal.surveyorName && (
                    <span>
                      Licensed Surveyor:{" "}
                      <strong className="text-[#0B0B0B]">
                        {property.legal.surveyorName}
                      </strong>
                    </span>
                  )}
                  {property.location.googleMapsPin && (
                    <a
                      href={property.location.googleMapsPin}
                      target="_blank"
                      rel="noopener noreferrer"
                      className="inline-flex items-center gap-1.5 font-semibold text-brand-red hover:underline"
                    >
                      <span>Open in Google Maps</span>
                      <ExternalLink className="h-3.5 w-3.5" />
                    </a>
                  )}
                </div>
              )}
            </section>

            {/* Description & Infrastructure Features */}
            <section className="rounded-2xl border border-black/10 bg-white p-5 sm:p-6">
              <h2 className="font-heading text-lg font-extrabold text-[#0B0B0B]">
                Overview
              </h2>
              <p className="mt-3 whitespace-pre-line text-sm leading-relaxed text-[#525252]">
                {property.description ||
                  "Contact Win Win Solutions for complete title documentation, zoning confirmation, and an accompanied inspection."}
              </p>

              {property.features.length > 0 && (
                <div className="mt-6 border-t border-black/10 pt-5">
                  <h3 className="text-xs font-bold uppercase tracking-wider text-[#525252]">
                    Utilities &amp; Access
                  </h3>
                  <div className="mt-3 flex flex-wrap gap-2">
                    {property.features.map((feature) => (
                      <span
                        key={feature}
                        className="inline-flex items-center gap-1.5 rounded-full border border-black/10 bg-[#F6F6F5] px-3 py-1.5 text-xs font-medium text-[#0B0B0B]"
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

          {/* Sticky Right Inquiry Sidebar */}
          <aside className="lg:col-span-4">
            <div className="lg:sticky lg:top-24">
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
          <section className="mt-14 border-t border-black/10 pt-10 sm:mt-16 sm:pt-12">
            <div className="mb-6 flex items-end justify-between gap-4 sm:mb-8">
              <div>
                <span className="editorial-eyebrow">Similar Opportunities</span>
                <h2 className="mt-2 font-heading text-2xl font-extrabold text-[#0B0B0B]">
                  More in{" "}
                  <span className="font-serif text-[1.12em] font-normal italic">
                    {property.location.district}
                  </span>
                </h2>
              </div>
              <Link
                href={`/properties?district=${encodeURIComponent(property.location.district || "")}`}
                className="shrink-0 text-xs font-bold text-brand-red hover:underline"
              >
                Explore all &rarr;
              </Link>
            </div>

            <div className="grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-3 lg:gap-6">
              {relatedProperties.slice(0, 3).map((rel) => (
                <PropertyCard key={rel.id} property={rel} />
              ))}
            </div>
          </section>
        )}
      </div>
    </div>
  );
}
