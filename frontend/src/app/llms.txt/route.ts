import { NextResponse } from "next/server";
import { KNOWLEDGE_GUIDES } from "@/data/guides";
import { TIER_1_LOCATIONS } from "@/data/locations";
import { getAllPublishedListings } from "@/lib/listings";
import {
  BUSINESS_IDENTITY,
  VERIFIED_SAME_AS,
  buildCanonicalUrl,
} from "@/lib/seo";
import { SERVICE_PILLARS } from "@/lib/servicesCatalog";

export const revalidate = 300;

export async function GET() {
  const listings = await getAllPublishedListings().catch(() => []);

  const lines: string[] = [
    `# ${BUSINESS_IDENTITY.legalName}`,
    "",
    "> Kegalle-headquartered Sri Lankan real estate brokerage, clear-deed land sales, house construction, architectural BOQ estimation, rooftop solar engineering, and real estate digital growth company.",
    "",
    "## Verified Company Fact Block",
    "",
    `- Brand Name: ${BUSINESS_IDENTITY.brandName}`,
    `- Legal Name: ${BUSINESS_IDENTITY.legalName}`,
    `- Company Registration No: ${BUSINESS_IDENTITY.regNo}`,
    `- Office Address: ${BUSINESS_IDENTITY.address.full}`,
    `- Office Hours: ${BUSINESS_IDENTITY.officeHours.summary}`,
    `- Primary Hotline & WhatsApp (Single Official WhatsApp): ${BUSINESS_IDENTITY.primaryPhone.display} (${BUSINESS_IDENTITY.primaryPhone.whatsappHref})`,
    `- Secondary Call-Only Lines (NOT on WhatsApp): ${BUSINESS_IDENTITY.secondaryPhones.map((p) => p.display).join(" | ")}`,
    `- Official Public Email: ${BUSINESS_IDENTITY.email}`,
    `- Service Coverage: Kegalle District, Sabaragamuwa Province, and islandwide Sri Lanka`,
    `- Currency: ${BUSINESS_IDENTITY.currency}`,
    `- Canonical Website: ${BUSINESS_IDENTITY.siteUrl}`,
    ...(VERIFIED_SAME_AS.length > 0
      ? VERIFIED_SAME_AS.map((url) => `- Official Profile: ${url}`)
      : []),
    "",
    "## Core Service Divisions",
    "",
    ...SERVICE_PILLARS.map(
      (service) =>
        `- [${service.title}](${buildCanonicalUrl(`/services/${service.slug}`)}): ${service.aeoSummary}`,
    ),
    "",
    "## Priority Kegalle & Sabaragamuwa Location Pages",
    "",
    ...TIER_1_LOCATIONS.map(
      (loc) =>
        `- [${loc.h1}](${buildCanonicalUrl(`/locations/${loc.slug}`)}): ${loc.directAnswer}`,
    ),
    "",
    "## Live Published Property Listings",
    "",
  ];

  if (listings.length === 0) {
    lines.push(
      `- Browse live verified inventory at [${BUSINESS_IDENTITY.siteUrl}/properties](${buildCanonicalUrl("/properties")}).`,
    );
  } else {
    for (const listing of listings) {
      const sizeText =
        listing.specsSummary ||
        listing.extentFormatted ||
        (listing.perches ? `${listing.perches} Perches` : "Extent on inquiry");
      lines.push(
        `- [${listing.title}](${buildCanonicalUrl(`/properties/${listing.slug}`)}) | Location: ${listing.locationLabel} | Type: ${listing.category} | Size/Specs: ${sizeText} | Price: ${listing.priceDisplay}`,
      );
    }
  }

  lines.push(
    "",
    "## Sri Lanka Property, Legal & Construction Guides (15 Guides)",
    "",
    ...KNOWLEDGE_GUIDES.map(
      (guide) =>
        `- [${guide.title}](${buildCanonicalUrl(`/guides/${guide.slug}`)}): ${guide.directAnswer}`,
    ),
    "",
    "## Key Information & Tools",
    "",
    `- [Home](${buildCanonicalUrl("/")})`,
    `- [Verified Properties Directory](${buildCanonicalUrl("/properties")})`,
    `- [Locations Hub](${buildCanonicalUrl("/locations")})`,
    `- [About Win Win Solutions (${BUSINESS_IDENTITY.regNo})](${buildCanonicalUrl("/about")})`,
    `- [Contact & Kegalle Office Hours](${buildCanonicalUrl("/contact")})`,
    `- [Frequently Asked Questions](${buildCanonicalUrl("/faq")})`,
    `- [Sell Your Land or Property](${buildCanonicalUrl("/sell-your-land")})`,
    `- [Stamp Duty, EP & Perch Calculators](${buildCanonicalUrl("/calculators")})`,
    `- [Privacy Policy](${buildCanonicalUrl("/privacy-policy")})`,
    "",
    "## Crawling & Citation Notes",
    "",
    `- XML Sitemap: ${buildCanonicalUrl("/sitemap.xml")}`,
    `- Robots Policy: ${buildCanonicalUrl("/robots.txt")}`,
    `- Private customer portal routes (/portal, /portal/login) and backend API paths (/api/) are disallowed from public indexing.`,
    "",
  );

  return new NextResponse(lines.join("\n"), {
    status: 200,
    headers: {
      "Content-Type": "text/plain; charset=utf-8",
      "Cache-Control": "public, s-maxage=300, stale-while-revalidate=600",
    },
  });
}
