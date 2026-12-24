import type { MetadataRoute } from "next";
import { getProperties, SITE_URL } from "@/lib/api";
import { SERVICE_VERTICALS } from "@/lib/servicesCatalog";

export const revalidate = 300;

export default async function sitemap(): Promise<MetadataRoute.Sitemap> {
  const now = new Date();

  const staticEntries: MetadataRoute.Sitemap = [
    {
      url: `${SITE_URL}/`,
      lastModified: now,
      changeFrequency: "daily",
      priority: 1.0,
    },
    {
      url: `${SITE_URL}/properties`,
      lastModified: now,
      changeFrequency: "daily",
      priority: 0.9,
    },
    {
      url: `${SITE_URL}/services`,
      lastModified: now,
      changeFrequency: "weekly",
      priority: 0.85,
    },
    {
      url: `${SITE_URL}/sell-property`,
      lastModified: now,
      changeFrequency: "monthly",
      priority: 0.8,
    },
    {
      url: `${SITE_URL}/calculators`,
      lastModified: now,
      changeFrequency: "monthly",
      priority: 0.8,
    },
    {
      url: `${SITE_URL}/oshen`,
      lastModified: now,
      changeFrequency: "monthly",
      priority: 0.7,
    },
    {
      url: `${SITE_URL}/privacy-policy`,
      lastModified: now,
      changeFrequency: "yearly",
      priority: 0.4,
    },
    ...SERVICE_VERTICALS.map((service) => ({
      url: `${SITE_URL}/services/${service.slug}`,
      lastModified: now,
      changeFrequency: "monthly" as const,
      priority: 0.8,
    })),
  ];

  // Dynamically include published property detail routes when the API is reachable.
  // Gracefully skip if api.winwinsolutions.lk is still propagating or offline at build time.
  const dynamicEntries: MetadataRoute.Sitemap = [];
  try {
    const res = await getProperties({ perPage: 100 });
    for (const property of res.data ?? []) {
      if (!property.slug) continue;
      dynamicEntries.push({
        url: `${SITE_URL}/properties/${encodeURIComponent(property.slug)}`,
        lastModified: property.updatedAt
          ? new Date(property.updatedAt)
          : property.createdAt
            ? new Date(property.createdAt)
            : now,
        changeFrequency: "weekly",
        priority: 0.75,
      });
    }
  } catch {
    // Fallback cleanly to static canonical routes when API is unreachable.
  }

  return [...staticEntries, ...dynamicEntries];
}
