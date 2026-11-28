import type { MetadataRoute } from "next";
import { getProjects, getProperties, SITE_URL } from "@/lib/api";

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
      url: `${SITE_URL}/projects`,
      lastModified: now,
      changeFrequency: "weekly",
      priority: 0.85,
    },
    {
      url: `${SITE_URL}/oshen`,
      lastModified: now,
      changeFrequency: "monthly",
      priority: 0.7,
    },
  ];

  const dynamicEntries: MetadataRoute.Sitemap = [];

  try {
    const propertiesResponse = await getProperties(
      { perPage: 50 },
      { revalidate: 300 },
    );

    for (const property of propertiesResponse.data) {
      dynamicEntries.push({
        url: `${SITE_URL}/properties/${property.slug}`,
        lastModified: property.updatedAt ? new Date(property.updatedAt) : now,
        changeFrequency: "weekly",
        priority: 0.8,
      });
    }
  } catch {
    // Gracefully skip dynamic property entries if API is unavailable during build
  }

  try {
    const projectsResponse = await getProjects();

    for (const project of projectsResponse.data) {
      dynamicEntries.push({
        url: `${SITE_URL}/projects/${project.code}`,
        lastModified: project.updatedAt ? new Date(project.updatedAt) : now,
        changeFrequency: "weekly",
        priority: 0.8,
      });
    }
  } catch {
    // Gracefully skip dynamic project entries if API is unavailable during build
  }

  return [...staticEntries, ...dynamicEntries];
}
