import type { Metadata } from "next";
import Link from "next/link";
import { notFound } from "next/navigation";
import {
  ArrowLeft,
  BookOpen,
  Check,
  ExternalLink,
  MapPin,
  MessageCircle,
  Phone,
  ShieldCheck,
} from "lucide-react";
import { InquiryFormContainer } from "@/components/properties/InquiryFormContainer";
import { PropertyGallery } from "@/components/properties/PropertyGallery";
import { UnifiedListingCard } from "@/components/properties/UnifiedListingCard";
import { Breadcrumbs } from "@/components/seo/Breadcrumbs";
import { JsonLd } from "@/components/seo/JsonLd";
import { formatDate, formatLkr } from "@/lib/format";
import {
  buildDescriptivePropertyAlt,
  getAllPublishedListings,
  getListingBySlug,
} from "@/lib/listings";
import {
  buildBreadcrumbSchema,
  buildRealEstateListingSchema,
} from "@/lib/schema";
import { BUSINESS_IDENTITY, buildPageMetadata } from "@/lib/seo";

export const revalidate = 300;

interface PropertyDetailPageProps {
  params: Promise<{ slug: string }>;
}

export async function generateStaticParams() {
  try {
    const listings = await getAllPublishedListings();
    return listings.map((item) => ({ slug: item.slug }));
  } catch {
    return [];
  }
}

export async function generateMetadata({
  params,
}: PropertyDetailPageProps): Promise<Metadata> {
  const { slug } = await params;
  const result = await getListingBySlug(slug);

  if (!result) {
    return {
      title: "Property Not Found",
      robots: { index: false, follow: false },
    };
  }

  const { listing } = result;
  const placeSuffix = [
    listing.city,
    listing.district && listing.district !== listing.city
      ? listing.district
      : null,
  ]
    .filter(Boolean)
    .join(", ");

  const titleHasPlace =
    Boolean(placeSuffix) &&
    listing.title.toLowerCase().includes(placeSuffix.split(",")[0].toLowerCase());

  const title =
    placeSuffix && !titleHasPlace
      ? `${listing.title} | ${placeSuffix} | ${BUSINESS_IDENTITY.brandName}`
      : `${listing.title} | ${BUSINESS_IDENTITY.brandName}`;

  const specBits = [
    listing.priceDisplay,
    listing.perches ? `${listing.perches}P` : null,
    listing.beds ? `${listing.beds} Beds` : null,
    listing.baths ? `${listing.baths} Baths` : null,
    listing.deedType ? "Clear Deed" : null,
  ]
    .filter(Boolean)
    .join(", ");

  const locationClause = titleHasPlace
    ? ""
    : ` in ${placeSuffix || "Kegalle, Sri Lanka"}`;
  const rawDesc = `${listing.title}${locationClause} - ${specBits}. Verified by Win Win Solutions. WhatsApp +94 74 258 6690.`;
  const description =
    rawDesc.length > 156 ? `${rawDesc.slice(0, 153).trimEnd()}...` : rawDesc;

  return buildPageMetadata({
    title,
    absoluteTitle: true,
    description,
    path: `/properties/${listing.slug}`,
    ogType: "article",
    ogImage: listing.heroImageUrl,
    ogImageAlt: buildDescriptivePropertyAlt(listing),
  });
}

export default async function PropertyDetailPage({
  params,
}: PropertyDetailPageProps) {
  const { slug } = await params;
  const result = await getListingBySlug(slug);

  if (!result) {
    notFound();
  }

  const { listing, related } = result;

  const breadcrumbs = [
    { name: "Home", path: "/" },
    { name: "Properties", path: "/properties" },
    { name: listing.title, path: `/properties/${listing.slug}` },
  ];

  const schemas = [
    buildRealEstateListingSchema(listing),
    buildBreadcrumbSchema(breadcrumbs),
  ];

  const specRows: Array<{ label: string; value: string }> = [
    { label: "Location / Area", value: listing.city || listing.locationLabel },
    { label: "District", value: listing.district || "Kegalle" },
    { label: "Province", value: listing.province || "Sabaragamuwa Province" },
    { label: "Property Type", value: listing.category },
    ...(listing.perches
      ? [
          {
            label: "Land Extent",
            value: listing.extentFormatted || `${listing.perches} Perches`,
          },
        ]
      : []),
    {
      label: `Price (${listing.priceType || "Total"})`,
      value: listing.priceDisplay,
    },
    ...(listing.pricePerPerch
      ? [
          {
            label: "Indicative Price Per Perch",
            value: `${formatLkr(listing.pricePerPerch)} / perch`,
          },
        ]
      : []),
    ...(listing.beds !== null
      ? [{ label: "Bedrooms", value: String(listing.beds) }]
      : []),
    ...(listing.baths !== null
      ? [{ label: "Bathrooms", value: String(listing.baths) }]
      : []),
    {
      label: "Deed / Title Status",
      value: listing.deedType || "Verified Clear Deed (Confirm on Inspection)",
    },
    ...(listing.surveyPlanNumber
      ? [{ label: "Survey Plan No.", value: listing.surveyPlanNumber }]
      : []),
    ...(listing.surveyDate
      ? [{ label: "Survey Date", value: formatDate(listing.surveyDate) }]
      : []),
    ...(listing.surveyorName
      ? [{ label: "Licensed Surveyor", value: listing.surveyorName }]
      : []),
  ];

  return (
    <div className="bg-white py-8 text-[#0B0B0B] sm:py-12">
      <JsonLd data={schemas} />

      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <Breadcrumbs items={breadcrumbs} className="mb-4" />

        <Link
          href="/properties"
          className="inline-flex items-center gap-1.5 text-xs font-semibold text-[#525252] transition hover:text-brand-red"
        >
          <ArrowLeft className="h-3.5 w-3.5" />
          <span>Back to All Properties</span>
        </Link>

        {/* Title & Pricing Header */}
        <div className="mt-4 flex flex-col justify-between gap-4 border-b border-black/10 pb-6 lg:flex-row lg:items-end">
          <div>
            <div className="flex flex-wrap items-center gap-2">
              <span className="rounded-full bg-[#0B0B0B] px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-white">
                {listing.category}
              </span>
              {listing.locationLabel && (
                <span className="rounded-full bg-[#F6F6F5] px-3 py-1 text-[11px] font-semibold text-[#0B0B0B]">
                  {listing.locationLabel}
                </span>
              )}
              {(listing.badge || listing.deedType) && (
                <span className="inline-flex items-center gap-1 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-[11px] font-semibold text-emerald-800">
                  <ShieldCheck className="h-3.5 w-3.5" />
                  {listing.badge || listing.deedType}
                </span>
              )}
            </div>

            <h1 className="mt-3 font-heading text-2xl font-extrabold tracking-tight text-[#0B0B0B] sm:text-3xl">
              {listing.title}
            </h1>

            <p className="mt-2 flex items-center gap-1.5 text-sm text-[#525252]">
              <MapPin className="h-4 w-4 shrink-0 text-brand-red" />
              <span>{listing.address}</span>
            </p>
          </div>

          <div className="lg:text-right">
            <p className="text-[11px] font-semibold uppercase tracking-wider text-[#525252]">
              Asking Price ({listing.priceType || "Total"})
            </p>
            <p className="font-heading text-3xl font-black text-brand-red">
              {listing.priceDisplay}
            </p>
            {listing.pricePerPerch && (
              <p className="mt-0.5 text-xs font-medium text-[#525252]">
                Approx. {formatLkr(listing.pricePerPerch)} per perch
              </p>
            )}
          </div>
        </div>

        {/* Main 2-Column Content */}
        <div className="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-12">
          <div className="space-y-6 lg:col-span-8">
            <PropertyGallery
              title={buildDescriptivePropertyAlt(listing)}
              heroImageUrl={listing.heroImageUrl}
              gallery={listing.gallery}
            />

            {/* Direct Quick Action Strip */}
            <div className="flex flex-wrap items-center gap-2.5 rounded-2xl border border-black/10 bg-[#F6F6F5] p-4">
              <a
                href={listing.whatsappUrl}
                target="_blank"
                rel="noopener noreferrer"
                className="inline-flex items-center gap-2 rounded-full bg-[#15803D] px-5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-[#166534]"
              >
                <MessageCircle className="h-4 w-4" />
                <span>
                  WhatsApp Inquiry ({BUSINESS_IDENTITY.primaryPhone.display})
                </span>
              </a>
              <a
                href={BUSINESS_IDENTITY.primaryPhone.telHref}
                className="btn-pill-dark px-5 py-2.5 text-xs"
              >
                <Phone className="h-3.5 w-3.5" />
                <span>Call {BUSINESS_IDENTITY.primaryPhone.display}</span>
              </a>
              {listing.googleMapsUrl && (
                <a
                  href={listing.googleMapsUrl}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="btn-pill-light px-4 py-2.5 text-xs"
                >
                  <ExternalLink className="h-3.5 w-3.5 text-brand-red" />
                  <span>Google Maps Pin</span>
                </a>
              )}
            </div>

            {/* Semantic HTML Specifications Table */}
            <section
              aria-labelledby="property-specs-heading"
              className="overflow-hidden rounded-2xl border border-black/10 bg-white"
            >
              <div className="border-b border-black/10 bg-[#F6F6F5] px-5 py-4 sm:px-6">
                <h2
                  id="property-specs-heading"
                  className="font-heading text-lg font-extrabold text-[#0B0B0B]"
                >
                  Property Specifications &amp; Legal Summary
                </h2>
              </div>
              <div className="overflow-x-auto">
                <table className="w-full text-left text-sm">
                  <tbody className="divide-y divide-black/10">
                    {specRows.map((row) => (
                      <tr key={row.label}>
                        <th
                          scope="row"
                          className="w-44 bg-[#FAFAFA] px-5 py-3 text-xs font-bold uppercase tracking-wider text-[#525252] sm:w-56 sm:px-6"
                        >
                          {row.label}
                        </th>
                        <td className="px-5 py-3 font-medium text-[#0B0B0B] sm:px-6">
                          {row.value}
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            </section>

            {/* Full Description & Utilities */}
            <section className="rounded-2xl border border-black/10 bg-white p-5 sm:p-6">
              <h2 className="font-heading text-lg font-extrabold text-[#0B0B0B]">
                Property Overview
              </h2>
              <p className="mt-3 whitespace-pre-line text-sm leading-relaxed text-[#525252]">
                {listing.description ||
                  "Contact Win Win Solutions Com (Pvt) Ltd for complete title documentation, survey plans, and an accompanied site inspection."}
              </p>

              {listing.features.length > 0 && (
                <div className="mt-6 border-t border-black/10 pt-5">
                  <h3 className="text-xs font-bold uppercase tracking-wider text-[#525252]">
                    Utilities &amp; Access Features
                  </h3>
                  <div className="mt-3 flex flex-wrap gap-2">
                    {listing.features.map((feature) => (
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

            {/* Helpful Buyer Guide Cross-Link */}
            <section className="rounded-2xl border border-brand-red/20 bg-brand-red/[0.04] p-5 sm:p-6">
              <div className="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                  <p className="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-brand-red">
                    <BookOpen className="h-3.5 w-3.5" />
                    <span>Buyer Due-Diligence Guide</span>
                  </p>
                  <h2 className="mt-1 font-heading text-base font-extrabold text-[#0B0B0B]">
                    Planning to inspect or purchase this property?
                  </h2>
                  <p className="mt-1 text-xs leading-relaxed text-[#525252]">
                    Read our step-by-step Sri Lankan legal guides on verifying
                    land titles, checking survey plans, and calculating stamp
                    duty before closing.
                  </p>
                </div>
                <div className="flex shrink-0 flex-wrap gap-2">
                  <Link
                    href="/guides/how-to-check-land-title-sri-lanka"
                    className="btn-pill-dark px-4 py-2 text-xs"
                  >
                    How to Check Land Title
                  </Link>
                  <Link
                    href="/calculators"
                    className="btn-pill-light px-4 py-2 text-xs"
                  >
                    Stamp Duty Calculator
                  </Link>
                </div>
              </div>
            </section>
          </div>

          {/* Sticky Right Inquiry Sidebar */}
          <aside className="lg:col-span-4">
            <div className="lg:sticky lg:top-24">
              <InquiryFormContainer
                propertyId={listing.propertyId}
                listingTitle={listing.title}
                defaultBudget={listing.priceNumeric}
                whatsappUrl={listing.whatsappUrl}
              />
            </div>
          </aside>
        </div>

        {/* Related Properties */}
        {related.length > 0 && (
          <section className="mt-14 border-t border-black/10 pt-10 sm:mt-16 sm:pt-12">
            <div className="mb-6 flex items-end justify-between gap-4 sm:mb-8">
              <div>
                <span className="editorial-eyebrow">Similar Opportunities</span>
                <h2 className="mt-2 font-heading text-2xl font-extrabold text-[#0B0B0B]">
                  More Verified{" "}
                  <span className="font-serif text-[1.12em] font-normal italic">
                    Properties
                  </span>
                </h2>
              </div>
              <Link
                href="/properties"
                className="shrink-0 text-xs font-bold text-brand-red hover:underline"
              >
                Explore all &rarr;
              </Link>
            </div>

            <div className="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6">
              {related.slice(0, 3).map((rel) => (
                <UnifiedListingCard key={rel.slug} listing={rel} />
              ))}
            </div>
          </section>
        )}
      </div>
    </div>
  );
}
