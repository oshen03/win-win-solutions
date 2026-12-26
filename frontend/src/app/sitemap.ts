import type { MetadataRoute } from "next";
import { KNOWLEDGE_GUIDES } from "@/data/guides";
import {
  ALL_LOCATIONS,
  isLocationIndexable,
  matchListingsForLocation,
} from "@/data/locations";
import { getAllPublishedListings, type UnifiedListing } from "@/lib/listings";
import { buildCanonicalUrl } from "@/lib/seo";
import { SERVICE_PILLARS } from "@/lib/servicesCatalog";

export const revalidate = 300;

function getLatestListingDate(
  items: UnifiedListing[],
  fallback: Date,
): Date {
  let latest = 0;
  for (const item of items) {
    const raw = item.updatedAt ?? item.createdAt;
    if (!raw) continue;
    const ms = Date.parse(raw);
    if (Number.isFinite(ms) && ms > latest) {
      latest = ms;
    }
  }
  return latest > 0 ? new Date(latest) : fallback;
}

function toSafeSitemapImageUrl(url: string | null | undefined): string | null {
  if (!url) return null;
  const trimmed = url.trim();
  if (!trimmed.startsWith("https://")) return null;
  if (trimmed.includes("&")) return null;
  return trimmed.replace(/ /g, "%20");
}

export default async function sitemap(): Promise<MetadataRoute.Sitemap> {
  const now = new Date();
  const listings = await getAllPublishedListings().catch(() => []);
  const latestListingDate = getLatestListingDate(listings, now);

  const staticEntries: MetadataRoute.Sitemap = [
    {
      url: buildCanonicalUrl("/"),
      lastModified: latestListingDate,
      changeFrequency: "daily",
      priority: 1.0,
    },
    {
      url: buildCanonicalUrl("/properties"),
      lastModified: latestListingDate,
      changeFrequency: "daily",
      priority: 0.95,
    },
    {
      url: buildCanonicalUrl("/locations"),
      lastModified: latestListingDate,
      changeFrequency: "weekly",
      priority: 0.85,
    },
    {
      url: buildCanonicalUrl("/services"),
      lastModified: now,
      changeFrequency: "weekly",
      priority: 0.85,
    },
    ...SERVICE_PILLARS.map((service) => ({
      url: buildCanonicalUrl(`/services/${service.slug}`),
      lastModified: now,
      changeFrequency: "monthly" as const,
      priority: 0.85,
    })),
    {
      url: buildCanonicalUrl("/guides"),
      lastModified: now,
      changeFrequency: "weekly",
      priority: 0.85,
    },
    ...KNOWLEDGE_GUIDES.map((guide) => ({
      url: buildCanonicalUrl(`/guides/${guide.slug}`),
      lastModified: new Date(guide.lastUpdated),
      changeFrequency: "monthly" as const,
      priority: 0.8,
    })),
    {
      url: buildCanonicalUrl("/about"),
      lastModified: now,
      changeFrequency: "monthly",
      priority: 0.75,
    },
    {
      url: buildCanonicalUrl("/contact"),
      lastModified: now,
      changeFrequency: "monthly",
      priority: 0.75,
    },
    {
      url: buildCanonicalUrl("/faq"),
      lastModified: now,
      changeFrequency: "monthly",
      priority: 0.75,
    },
    {
      url: buildCanonicalUrl("/sell-your-land"),
      lastModified: now,
      changeFrequency: "monthly",
      priority: 0.8,
    },
    {
      url: buildCanonicalUrl("/calculators"),
      lastModified: now,
      changeFrequency: "monthly",
      priority: 0.7,
    },
    {
      url: buildCanonicalUrl("/oshen"),
      lastModified: now,
      changeFrequency: "monthly",
      priority: 0.65,
    },
    {
      url: buildCanonicalUrl("/privacy-policy"),
      lastModified: now,
      changeFrequency: "yearly",
      priority: 0.4,
    },
  ];

  // Indexable locations only (excludes 0-listing Tier 3 stub pages)
  const locationEntries: MetadataRoute.Sitemap = ALL_LOCATIONS.flatMap((loc) => {
    const { exactMatches } = matchListingsForLocation(loc, listings);
    if (!isLocationIndexable(loc, exactMatches.length)) {
      return [];
    }

    return [
      {
        url: buildCanonicalUrl(`/locations/${loc.slug}`),
        lastModified: getLatestListingDate(exactMatches, now),
        changeFrequency: "weekly" as const,
        priority: loc.tier === "tier1" ? 0.85 : 0.7,
      },
    ];
  });

  // Live published property detail routes with real updated_at timestamps & primary image
  const propertyEntries: MetadataRoute.Sitemap = listings
    .filter((item) => Boolean(item.slug))
    .map((item) => {
      const imageUrl = toSafeSitemapImageUrl(item.primaryImageUrl);
      return {
        url: buildCanonicalUrl(`/properties/${encodeURIComponent(item.slug)}`),
        lastModified: item.updatedAt
          ? new Date(item.updatedAt)
          : item.createdAt
            ? new Date(item.createdAt)
            : now,
        changeFrequency: "weekly" as const,
        priority: 0.9,
        ...(imageUrl ? { images: [imageUrl] } : {}),
      };
    });

  // Deduplicate by canonical URL while preserving order
  const deduped = new Map<string, MetadataRoute.Sitemap[number]>();
  for (const entry of [...staticEntries, ...locationEntries, ...propertyEntries]) {
    if (!deduped.has(entry.url)) {
      deduped.set(entry.url, entry);
    }
  }

  return Array.from(deduped.values());
}
