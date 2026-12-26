import type { Metadata } from "next";
import Link from "next/link";
import { notFound } from "next/navigation";
import {
  ArrowRight,
  CheckCircle2,
  Compass,
  MapPin,
  MessageCircle,
  Phone,
  ShieldCheck,
} from "lucide-react";
import { UnifiedListingCard } from "@/components/properties/UnifiedListingCard";
import { Breadcrumbs } from "@/components/seo/Breadcrumbs";
import { FaqAccordion } from "@/components/seo/FaqAccordion";
import { JsonLd } from "@/components/seo/JsonLd";
import {
  ALL_LOCATIONS,
  TIER_1_LOCATIONS,
  findLocationBySlug,
  isLocationIndexable,
  matchListingsForLocation,
} from "@/data/locations";
import {
  getAllPublishedListings,
  getStartingPriceLabel,
} from "@/lib/listings";
import {
  buildBreadcrumbSchema,
  buildFaqPageSchema,
  buildItemListSchema,
} from "@/lib/schema";
import {
  BUSINESS_IDENTITY,
  buildCanonicalUrl,
  buildPageMetadata,
  buildWhatsAppUrl,
} from "@/lib/seo";

export const revalidate = 300;

export function generateStaticParams() {
  return ALL_LOCATIONS.map((loc) => ({ slug: loc.slug }));
}

export async function generateMetadata({
  params,
}: {
  params: Promise<{ slug: string }>;
}): Promise<Metadata> {
  const { slug } = await params;
  const location = findLocationBySlug(slug);
  if (!location) {
    return { title: "Location Not Found", robots: { index: false, follow: false } };
  }

  const allListings = await getAllPublishedListings();
  const { exactMatches } = matchListingsForLocation(location, allListings);
  const indexable = isLocationIndexable(location, exactMatches.length);

  return buildPageMetadata({
    title: location.seoTitle,
    absoluteTitle: true,
    description: location.seoDescription,
    path: `/locations/${location.slug}`,
    noIndex: !indexable,
  });
}

export default async function LocationDetailPage({
  params,
}: {
  params: Promise<{ slug: string }>;
}) {
  const { slug } = await params;
  const location = findLocationBySlug(slug);
  if (!location) {
    notFound();
  }

  const allListings = await getAllPublishedListings();
  const { exactMatches, nearbyKegalleMatches } = matchListingsForLocation(
    location,
    allListings,
  );
  const displayListings =
    exactMatches.length > 0 ? exactMatches : nearbyKegalleMatches;
  const startingPrice = getStartingPriceLabel(exactMatches);

  const breadcrumbs = [
    { name: "Home", path: "/" },
    { name: "Locations", path: "/locations" },
    { name: location.name, path: `/locations/${location.slug}` },
  ];

  const schemas: Record<string, unknown>[] = [
    buildBreadcrumbSchema(breadcrumbs),
  ];
  if (exactMatches.length > 0) {
    schemas.push(
      buildItemListSchema(
        `Properties for Sale in ${location.name}`,
        `/locations/${location.slug}`,
        exactMatches.map((item) => ({
          name: item.title,
          url: buildCanonicalUrl(`/properties/${item.slug}`),
          image: item.primaryImageUrl,
        })),
      ),
    );
  }
  if (location.faqs.length > 0) {
    schemas.push(buildFaqPageSchema(location.faqs));
  }

  const whatsappRequestHref = buildWhatsAppUrl(
    `Hello Win Win Solutions, I am looking for verified properties or want to list land in ${location.name}.`,
  );

  const siblingTier1 = TIER_1_LOCATIONS.filter(
    (item) => item.slug !== location.slug,
  );

  return (
    <div className="bg-white py-10 text-[#0B0B0B] sm:py-14">
      <JsonLd data={schemas} />

      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <Breadcrumbs items={breadcrumbs} className="mb-5" />

        {/* Header & Direct Answer */}
        <div className="max-w-4xl">
          <div className="flex flex-wrap items-center gap-2">
            <span className="inline-flex items-center gap-1.5 rounded-full bg-[#F6F6F5] px-3 py-1 text-xs font-bold text-[#0B0B0B]">
              <MapPin className="h-3.5 w-3.5 text-brand-red" />
              <span>
                {location.district} &bull; {location.province}
              </span>
            </span>
            {startingPrice && (
              <span className="rounded-full border border-brand-red/25 bg-brand-red/5 px-3 py-1 text-xs font-bold text-brand-red">
                Properties from {startingPrice}
              </span>
            )}
          </div>

          <h1 className="mt-4 font-heading text-3xl font-extrabold tracking-tight text-[#0B0B0B] sm:text-5xl">
            {location.h1}
          </h1>

          {/* Direct AEO/GEO Answer Box */}
          <div className="mt-5 rounded-2xl border-l-4 border-brand-red bg-[#F6F6F5] p-5 text-sm leading-relaxed text-[#0B0B0B] sm:text-base">
            {location.directAnswer}
          </div>

          <p className="mt-5 text-sm leading-relaxed text-[#525252] sm:text-base">
            {location.intro}
          </p>
        </div>

        {/* Live Matching Listings */}
        <section className="mt-10" aria-labelledby="location-listings-heading">
          <div className="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
            <div>
              <span className="editorial-eyebrow">
                {exactMatches.length > 0
                  ? `Active Listings in ${location.name}`
                  : nearbyKegalleMatches.length > 0
                    ? "Nearby in Kegalle District"
                    : "Direct Property Sourcing"}
              </span>
              <h2
                id="location-listings-heading"
                className="mt-2 font-heading text-2xl font-extrabold text-[#0B0B0B]"
              >
                {exactMatches.length > 0
                  ? `Verified Properties in ${location.name} (${exactMatches.length})`
                  : nearbyKegalleMatches.length > 0
                    ? `Nearby Verified Properties in Kegalle District (${nearbyKegalleMatches.length})`
                    : `Request Verified Listings in ${location.name}`}
              </h2>
            </div>
            <Link
              href="/properties"
              className="text-xs font-bold text-brand-red hover:underline"
            >
              Browse All Sri Lanka Properties &rarr;
            </Link>
          </div>

          {displayListings.length > 0 ? (
            <div className="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
              {displayListings.map((listing) => (
                <UnifiedListingCard
                  key={listing.slug}
                  listing={listing}
                  headingLevel="h3"
                />
              ))}
            </div>
          ) : (
            <div className="mt-6 rounded-2xl border border-black/10 bg-[#F6F6F5] p-6 sm:p-8">
              <p className="text-sm leading-relaxed text-[#333333]">
                We do not currently have a publicly published listing inside{" "}
                <strong>{location.name}</strong>, as many clear-deed plots and
                houses are matched privately from our owner registry. Send your
                required perch extent and LKR budget via WhatsApp or list your
                own property with us.
              </p>
              <div className="mt-5 flex flex-wrap gap-3">
                <a
                  href={whatsappRequestHref}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="inline-flex items-center gap-2 rounded-full bg-[#15803D] px-5 py-2.5 text-xs font-bold text-white transition hover:bg-[#166534]"
                >
                  <MessageCircle className="h-4 w-4" />
                  <span>
                    Request Unlisted Properties in {location.name}
                  </span>
                </a>
                <Link
                  href="/sell-your-land"
                  className="btn-pill-dark px-5 py-2.5 text-xs"
                >
                  <span>List Your Land in {location.name}</span>
                </Link>
              </div>
            </div>
          )}
        </section>

        {/* Local Insights & Buyer Tips */}
        <section className="mt-12 grid grid-cols-1 gap-6 lg:grid-cols-12">
          <div className="rounded-3xl border border-black/10 bg-[#F6F6F5] p-6 sm:p-7 lg:col-span-7">
            <h2 className="font-heading text-xl font-extrabold text-[#0B0B0B]">
              Why Buyers Consider {location.name}
            </h2>
            <ul className="mt-4 space-y-2.5 text-sm text-[#333333]">
              {location.localHighlights.map((item) => (
                <li key={item} className="flex items-start gap-2.5">
                  <CheckCircle2 className="mt-0.5 h-4 w-4 shrink-0 text-brand-red" />
                  <span>{item}</span>
                </li>
              ))}
            </ul>

            <div className="mt-6 grid grid-cols-1 gap-4 border-t border-black/10 pt-5 sm:grid-cols-2">
              <div>
                <h3 className="flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-[#0B0B0B]">
                  <Compass className="h-3.5 w-3.5 text-brand-red" />
                  <span>Connectivity</span>
                </h3>
                <p className="mt-1.5 text-xs leading-relaxed text-[#525252]">
                  {location.connectivityNotes}
                </p>
              </div>
              <div>
                <h3 className="flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-[#0B0B0B]">
                  <ShieldCheck className="h-3.5 w-3.5 text-brand-red" />
                  <span>Local Due-Diligence Tip</span>
                </h3>
                <p className="mt-1.5 text-xs leading-relaxed text-[#525252]">
                  {location.buyerTips}
                </p>
              </div>
            </div>
          </div>

          {/* Services & Direct Inquiry Card */}
          <div className="flex flex-col justify-between rounded-3xl border border-black/10 bg-[#0B0B0B] p-6 text-white sm:p-7 lg:col-span-5">
            <div>
              <span className="text-[11px] font-bold uppercase tracking-[0.2em] text-[#F04445]">
                Full Property Lifecycle
              </span>
              <h2 className="mt-2 font-heading text-xl font-extrabold text-white">
                Request Unlisted Properties or List Your Land in {location.name}
              </h2>
              <p className="mt-2 text-xs leading-relaxed text-neutral-300">
                Beyond brokerage, our Kegalle engineering and legal desk helps
                buyers with clear-title checks, custom house construction, BOQs,
                and rooftop solar installations.
              </p>

              <div className="mt-5 space-y-2 text-xs">
                <Link
                  href="/services/real-estate-land-sales"
                  className="flex items-center justify-between rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-neutral-200 transition hover:border-brand-red hover:text-white"
                >
                  <span>Property Law, Deeds &amp; Land Sales</span>
                  <ArrowRight className="h-3.5 w-3.5" />
                </Link>
                <Link
                  href="/services/house-construction-architecture"
                  className="flex items-center justify-between rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-neutral-200 transition hover:border-brand-red hover:text-white"
                >
                  <span>House Construction, Plans &amp; BOQ</span>
                  <ArrowRight className="h-3.5 w-3.5" />
                </Link>
                <Link
                  href="/services/engineering-energy"
                  className="flex items-center justify-between rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-neutral-200 transition hover:border-brand-red hover:text-white"
                >
                  <span>Solar Panel &amp; Electrical Engineering</span>
                  <ArrowRight className="h-3.5 w-3.5" />
                </Link>
              </div>
            </div>

            <div className="mt-6 space-y-2 border-t border-white/10 pt-5">
              <a
                href={whatsappRequestHref}
                target="_blank"
                rel="noopener noreferrer"
                className="flex w-full items-center justify-center gap-2 rounded-full bg-[#15803D] px-5 py-3 text-xs font-bold text-white transition hover:bg-[#166534]"
              >
                <MessageCircle className="h-4 w-4" />
                <span>
                  WhatsApp &amp; Hotline: {BUSINESS_IDENTITY.primaryPhone.display}
                </span>
              </a>
              <div className="flex items-center justify-center gap-4 pt-1 text-[11px] text-neutral-400">
                {BUSINESS_IDENTITY.secondaryPhones.map((phone) => (
                  <a
                    key={phone.e164}
                    href={phone.telHref}
                    className="inline-flex items-center gap-1 hover:text-white"
                  >
                    <Phone className="h-3 w-3 text-brand-red" />
                    <span>{phone.display} (Call only)</span>
                  </a>
                ))}
              </div>
            </div>
          </div>
        </section>

        {/* Local FAQs */}
        {location.faqs.length > 0 && (
          <section className="mt-12" aria-labelledby="location-faq-heading">
            <h2
              id="location-faq-heading"
              className="font-heading text-2xl font-extrabold text-[#0B0B0B]"
            >
              Frequently Asked Questions &mdash; {location.name}
            </h2>
            <FaqAccordion items={location.faqs} className="mt-5" />
          </section>
        )}

        {/* Explore Nearby Priority Locations */}
        <section className="mt-12 border-t border-black/10 pt-8">
          <h2 className="text-xs font-bold uppercase tracking-wider text-[#525252]">
            Nearby Kegalle &amp; Sabaragamuwa Locations
          </h2>
          <div className="mt-3 flex flex-wrap gap-2">
            {siblingTier1.map((loc) => (
              <Link
                key={loc.slug}
                href={`/locations/${loc.slug}`}
                className="rounded-full border border-black/10 bg-[#F6F6F5] px-3.5 py-1.5 text-xs font-semibold text-[#0B0B0B] transition hover:border-brand-red hover:bg-white hover:text-brand-red"
              >
                {loc.name}
              </Link>
            ))}
          </div>
        </section>
      </div>
    </div>
  );
}
