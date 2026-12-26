import {
  ApiNotFoundError,
  getProperties,
  getPropertyAds,
  getPropertyBySlug,
} from "./api";
import { formatLkr, safeImageUrl } from "./format";
import { BUSINESS_IDENTITY, buildCanonicalUrl, buildWhatsAppUrl } from "./seo";
import type { MediaItem, Property, PropertyAd } from "@/types/api";

export type ListingCategoryGroup = "Land" | "Houses" | "Commercial";

export interface UnifiedListing {
  id: number;
  source: "property" | "ad";
  propertyId: number | null;
  slug: string;
  title: string;
  category: string;
  categoryGroup: ListingCategoryGroup;
  badge: string | null;
  city: string | null;
  district: string | null;
  province: string | null;
  locationLabel: string;
  address: string;
  perches: number | null;
  extentFormatted: string | null;
  beds: number | null;
  baths: number | null;
  specsSummary: string | null;
  priceNumeric: number | null;
  priceDisplay: string;
  pricePerPerch: number | null;
  priceType: string | null;
  deedType: string | null;
  surveyPlanNumber: string | null;
  surveyDate: string | null;
  surveyorName: string | null;
  googleMapsUrl: string | null;
  coordinates: { latitude: number | null; longitude: number | null } | null;
  description: string | null;
  features: string[];
  primaryImageUrl: string;
  heroImageUrl: string;
  gallery: MediaItem[];
  isFeatured: boolean;
  whatsappUrl: string;
  createdAt: string | null;
  updatedAt: string | null;
}

const KEGALLE_TOWNS = [
  "kegalle",
  "mawanella",
  "warakapola",
  "rambukkana",
  "kotiyakumbura",
  "uthuwankanda",
  "mologoda",
  "galigamuwa",
  "nelundeniya",
  "nelumdeniya",
  "dewalegama",
  "ruwanwella",
  "yatiyantota",
  "deraniyagala",
  "aranayake",
  "bulathkohupitiya",
  "dehiowita",
  "karawanella",
  "kitulgala",
  "kandewatta",
];

const DISTRICT_TO_PROVINCE: Record<string, string> = {
  kegalle: "Sabaragamuwa Province",
  ratnapura: "Sabaragamuwa Province",
  kandy: "Central Province",
  matale: "Central Province",
  "nuwara eliya": "Central Province",
  colombo: "Western Province",
  gampaha: "Western Province",
  kalutara: "Western Province",
  kurunegala: "North Western Province",
  puttalam: "North Western Province",
  galle: "Southern Province",
  matara: "Southern Province",
  hambantota: "Southern Province",
  anuradhapura: "North Central Province",
  polonnaruwa: "North Central Province",
  trincomalee: "Eastern Province",
  batticaloa: "Eastern Province",
  ampara: "Eastern Province",
  jaffna: "Northern Province",
  badulla: "Uva Province",
  monaragala: "Uva Province",
};

export function mapCategoryGroup(raw: string): ListingCategoryGroup {
  const lower = (raw || "").toLowerCase();
  if (
    lower.includes("house") ||
    lower.includes("home") ||
    lower.includes("villa") ||
    lower.includes("apartment") ||
    lower.includes("residential house")
  ) {
    return "Houses";
  }
  if (
    lower.includes("commercial") ||
    lower.includes("hotel") ||
    lower.includes("building") ||
    lower.includes("shop") ||
    lower.includes("office")
  ) {
    return "Commercial";
  }
  return "Land";
}

export function parseLkrPrice(
  priceText: string | null | undefined,
): number | null {
  if (!priceText) return null;
  const cleaned = priceText.replace(/,/g, "").trim();
  const match = cleaned.match(
    /(\d+(?:\.\d+)?)\s*(billion|bn|b|million|mn|m|lakhs?|lakh|k)?/i,
  );
  if (!match) return null;
  const value = Number.parseFloat(match[1]);
  if (!Number.isFinite(value) || value <= 0) return null;

  const unit = (match[2] ?? "").toLowerCase();
  if (unit === "billion" || unit === "bn" || unit === "b") {
    return Math.round(value * 1_000_000_000);
  }
  if (unit === "million" || unit === "mn" || unit === "m") {
    return Math.round(value * 1_000_000);
  }
  if (unit === "lakh" || unit === "lakhs") {
    return Math.round(value * 100_000);
  }
  if (unit === "k") {
    return Math.round(value * 1_000);
  }
  return Math.round(value);
}

export function inferLocationParts(rawLocation: string | null | undefined): {
  city: string | null;
  district: string | null;
  province: string | null;
} {
  const raw = (rawLocation ?? "").trim();
  if (!raw) {
    return { city: null, district: null, province: null };
  }
  const lower = raw.toLowerCase();

  for (const [distKey, prov] of Object.entries(DISTRICT_TO_PROVINCE)) {
    const re = new RegExp(`\\b${distKey.replace(/[.*+?^${}()|[\]\\]/g, "\\$&")}\\b`, "i");
    if (re.test(lower)) {
      const distName = distKey
        .split(" ")
        .map((w) => w.charAt(0).toUpperCase() + w.slice(1))
        .join(" ");
      const city =
        raw.toLowerCase() === distKey
          ? distName
          : raw.split(",")[0]?.trim() || distName;
      return { city, district: distName, province: prov };
    }
  }

  for (const town of KEGALLE_TOWNS) {
    const re = new RegExp(`\\b${town.replace(/[.*+?^${}()|[\]\\]/g, "\\$&")}\\b`, "i");
    if (re.test(lower)) {
      return {
        city: raw.split(",")[0]?.trim() || raw,
        district: "Kegalle",
        province: "Sabaragamuwa Province",
      };
    }
  }

  const parts = raw
    .split(",")
    .map((p) => p.trim())
    .filter(Boolean);
  return {
    city: parts[0] ?? raw,
    district: parts[parts.length - 1] ?? raw,
    province: null,
  };
}

function extractDeedFromAd(ad: PropertyAd): string | null {
  const combined = `${ad.badge ?? ""} ${ad.description ?? ""}`.toLowerCase();
  if (combined.includes("bim saviya")) return "Bim Saviya";
  if (combined.includes("sinnakkara")) return "Sinnakkara";
  if (combined.includes("clear deed") || combined.includes("clear title")) {
    return "Clear Deed (Bank Loan Eligible)";
  }
  return null;
}

export function normalizeProperty(property: Property): UnifiedListing {
  const city = property.location.city || property.location.district;
  const district = property.location.district;
  const province =
    property.location.province ||
    (district ? DISTRICT_TO_PROVINCE[district.toLowerCase()] ?? null : null);
  const locationLabel =
    [city, district && district !== city ? district : null]
      .filter(Boolean)
      .join(", ") || "Sri Lanka";
  const priceNumeric = property.pricing.askingPrice ?? null;
  const priceDisplay = formatLkr(priceNumeric);
  const canonicalUrl = buildCanonicalUrl(`/properties/${property.slug}`);

  return {
    id: property.id,
    source: "property",
    propertyId: property.id,
    slug: property.slug,
    title: property.title,
    category: property.propertyType,
    categoryGroup: mapCategoryGroup(property.propertyType),
    badge: property.legal.deedType || null,
    city,
    district,
    province,
    locationLabel,
    address: property.location.address || locationLabel,
    perches: property.extent.totalPerches || null,
    extentFormatted: property.extent.formatted || null,
    beds: null,
    baths: null,
    specsSummary: property.extent.totalPerches
      ? `${property.extent.totalPerches.toLocaleString("en-LK", { maximumFractionDigits: 2 })} Perches`
      : null,
    priceNumeric,
    priceDisplay,
    pricePerPerch: property.pricing.pricePerPerch ?? null,
    priceType: property.pricing.priceType || "Total",
    deedType: property.legal.deedType || null,
    surveyPlanNumber: property.legal.surveyPlanNumber || null,
    surveyDate: property.legal.surveyDate || null,
    surveyorName: property.legal.surveyorName || null,
    googleMapsUrl: property.location.googleMapsPin || null,
    coordinates: property.location.coordinates,
    description: property.description,
    features: property.features ?? [],
    primaryImageUrl: safeImageUrl(
      property.primaryImageUrl,
      BUSINESS_IDENTITY.defaultOgImage,
    ),
    heroImageUrl: safeImageUrl(
      property.heroImageUrl,
      BUSINESS_IDENTITY.defaultOgImage,
    ),
    gallery: property.gallery ?? [],
    isFeatured: property.isFeatured,
    whatsappUrl: buildWhatsAppUrl(
      `Hello Win Win Solutions, I am interested in "${property.title}" (${priceDisplay}) in ${locationLabel}. Link: ${canonicalUrl}`,
    ),
    createdAt: property.createdAt,
    updatedAt: property.updatedAt,
  };
}

export function normalizePropertyAd(ad: PropertyAd): UnifiedListing {
  const { city, district, province } = inferLocationParts(ad.location);
  const locationLabel =
    [city, district && district !== city ? district : null]
      .filter(Boolean)
      .join(", ") ||
    ad.location ||
    "Kegalle, Sri Lanka";
  const priceNumeric = parseLkrPrice(ad.priceText);
  const priceDisplay = priceNumeric
    ? formatLkr(priceNumeric)
    : ad.priceText
      ? ad.priceText.startsWith("Rs") || ad.priceText.startsWith("LKR")
        ? ad.priceText
        : `LKR ${ad.priceText}`
      : "Price on Request";
  const perches = ad.specs?.perches ?? null;
  const pricePerPerch =
    priceNumeric && perches && perches > 0
      ? Math.round(priceNumeric / perches)
      : null;
  const canonicalUrl = buildCanonicalUrl(`/properties/${ad.slug}`);
  const imgUrl = safeImageUrl(ad.imageUrl, BUSINESS_IDENTITY.defaultOgImage);

  return {
    id: ad.id,
    source: "ad",
    propertyId: null,
    slug: ad.slug,
    title: ad.title,
    category: ad.category,
    categoryGroup: mapCategoryGroup(ad.category),
    badge: ad.badge,
    city,
    district,
    province,
    locationLabel,
    address:
      district && ad.location && !ad.location.toLowerCase().includes(district.toLowerCase())
        ? `${ad.location}, ${district}, Sri Lanka`
        : `${ad.location || "Kegalle"}, Sri Lanka`,
    perches,
    extentFormatted: perches ? `${perches} Perches` : null,
    beds: ad.specs?.beds ?? null,
    baths: ad.specs?.baths ?? null,
    specsSummary: ad.specs?.summary || null,
    priceNumeric,
    priceDisplay,
    pricePerPerch,
    priceType: "Total",
    deedType: extractDeedFromAd(ad),
    surveyPlanNumber: null,
    surveyDate: null,
    surveyorName: null,
    googleMapsUrl: ad.googleMapsUrl,
    coordinates: null,
    description: ad.description,
    features: [],
    primaryImageUrl: imgUrl,
    heroImageUrl: imgUrl,
    gallery: [{ id: ad.id, url: imgUrl, name: ad.title }],
    isFeatured: ad.isFeatured,
    whatsappUrl: buildWhatsAppUrl(
      `Hello Win Win Solutions, I am interested in "${ad.title}" (${ad.priceText || priceDisplay}) in ${locationLabel}. Link: ${canonicalUrl}`,
    ),
    createdAt: ad.createdAt,
    updatedAt: ad.updatedAt,
  };
}

export function buildDescriptivePropertyAlt(listing: UnifiedListing): string {
  const parts: string[] = [listing.title];
  if (
    listing.perches &&
    !listing.title.toLowerCase().includes("perch")
  ) {
    parts.push(`${listing.perches} perches`);
  }
  if (
    listing.locationLabel &&
    !listing.title.toLowerCase().includes(listing.locationLabel.split(",")[0].toLowerCase())
  ) {
    parts.push(`in ${listing.locationLabel}`);
  }
  return `${parts.join(", ")} – ${BUSINESS_IDENTITY.brandName}`;
}

export async function getAllPublishedListings(): Promise<UnifiedListing[]> {
  const [adsRes, propsRes] = await Promise.allSettled([
    getPropertyAds(),
    getProperties({ perPage: 100 }, { revalidate: 300 }),
  ]);

  const bySlug = new Map<string, UnifiedListing>();

  if (propsRes.status === "fulfilled") {
    for (const property of propsRes.value.data ?? []) {
      if (!property.slug) continue;
      bySlug.set(property.slug, normalizeProperty(property));
    }
  }

  if (adsRes.status === "fulfilled") {
    for (const ad of adsRes.value.data ?? []) {
      if (!ad.slug || bySlug.has(ad.slug)) continue;
      bySlug.set(ad.slug, normalizePropertyAd(ad));
    }
  }

  return Array.from(bySlug.values());
}

export async function getListingBySlug(slug: string): Promise<{
  listing: UnifiedListing;
  related: UnifiedListing[];
} | null> {
  try {
    const detail = await getPropertyBySlug(slug);
    return {
      listing: normalizeProperty(detail.data),
      related: (detail.relatedProperties ?? []).map(normalizeProperty),
    };
  } catch (error) {
    if (!(error instanceof ApiNotFoundError)) {
      // If brokerage endpoint errored, still attempt property-ads match below
    }
  }

  const all = await getAllPublishedListings();
  const match = all.find((item) => item.slug === slug);
  if (!match) return null;

  const related = all
    .filter((item) => item.slug !== slug)
    .sort((a, b) => {
      const aScore =
        (a.district && a.district === match.district ? 2 : 0) +
        (a.categoryGroup === match.categoryGroup ? 1 : 0);
      const bScore =
        (b.district && b.district === match.district ? 2 : 0) +
        (b.categoryGroup === match.categoryGroup ? 1 : 0);
      return bScore - aScore;
    })
    .slice(0, 3);

  return { listing: match, related };
}

export function getStartingPriceLabel(
  listings: UnifiedListing[],
): string | null {
  const priced = listings
    .map((l) => l.priceNumeric)
    .filter((v): v is number => v !== null && v > 0);
  if (priced.length === 0) return null;
  const min = Math.min(...priced);
  if (min >= 1_000_000) {
    const millions = min / 1_000_000;
    const formatted = Number.isInteger(millions)
      ? millions.toString()
      : millions.toFixed(1).replace(/\.0$/, "");
    return `LKR ${formatted} Million`;
  }
  return `LKR ${new Intl.NumberFormat("en-LK").format(min)}`;
}
