import {
  BUSINESS_IDENTITY,
  VERIFIED_OFFICE_GEO,
  VERIFIED_SAME_AS,
  buildCanonicalUrl,
} from "./seo";
import type { UnifiedListing } from "./listings";

export interface BreadcrumbItem {
  name: string;
  path: string;
}

export interface FaqEntry {
  question: string;
  answer: string;
}

const POSTAL_ADDRESS = {
  "@type": "PostalAddress",
  streetAddress: BUSINESS_IDENTITY.address.street,
  addressLocality: BUSINESS_IDENTITY.address.city,
  addressRegion: BUSINESS_IDENTITY.address.region,
  postalCode: BUSINESS_IDENTITY.address.postalCode,
  addressCountry: BUSINESS_IDENTITY.address.country,
};

const OPENING_HOURS = [
  {
    "@type": "OpeningHoursSpecification",
    dayOfWeek: ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"],
    opens: "09:00",
    closes: "16:30",
  },
  {
    "@type": "OpeningHoursSpecification",
    dayOfWeek: ["Saturday"],
    opens: "09:00",
    closes: "12:00",
  },
];

const CONTACT_POINTS = [
  {
    "@type": "ContactPoint",
    telephone: BUSINESS_IDENTITY.primaryPhone.e164,
    contactType: "sales",
    areaServed: "LK",
    availableLanguage: ["en", "si"],
    description: "Primary Hotline and WhatsApp",
  },
  {
    "@type": "ContactPoint",
    telephone: BUSINESS_IDENTITY.secondaryPhones[0].e164,
    contactType: "customer service",
    areaServed: "LK",
    availableLanguage: ["en", "si"],
    description: "Voice calls only (not WhatsApp)",
  },
  {
    "@type": "ContactPoint",
    telephone: BUSINESS_IDENTITY.secondaryPhones[1].e164,
    contactType: "customer service",
    areaServed: "LK",
    availableLanguage: ["en", "si"],
    description: "Voice calls only (not WhatsApp)",
  },
];

const AREA_SERVED = [
  { "@type": "City", name: "Kegalle" },
  { "@type": "AdministrativeArea", name: "Sabaragamuwa Province" },
  { "@type": "Country", name: "Sri Lanka" },
];

export function buildGlobalGraphSchema(): Record<string, unknown> {
  const siteUrl = BUSINESS_IDENTITY.siteUrl;
  const sameAsBlock =
    VERIFIED_SAME_AS.length > 0 ? { sameAs: VERIFIED_SAME_AS } : {};
  const geoBlock = VERIFIED_OFFICE_GEO
    ? {
        geo: {
          "@type": "GeoCoordinates",
          latitude: VERIFIED_OFFICE_GEO.latitude,
          longitude: VERIFIED_OFFICE_GEO.longitude,
        },
      }
    : {};

  return {
    "@context": "https://schema.org",
    "@graph": [
      {
        "@type": "Organization",
        "@id": `${siteUrl}/#organization`,
        name: BUSINESS_IDENTITY.brandName,
        legalName: BUSINESS_IDENTITY.legalName,
        identifier: BUSINESS_IDENTITY.regNo,
        url: siteUrl,
        logo: {
          "@type": "ImageObject",
          url: BUSINESS_IDENTITY.logoUrl,
        },
        email: BUSINESS_IDENTITY.email,
        telephone: BUSINESS_IDENTITY.primaryPhone.e164,
        address: POSTAL_ADDRESS,
        contactPoint: CONTACT_POINTS,
        areaServed: AREA_SERVED,
        ...sameAsBlock,
      },
      {
        "@type": ["RealEstateAgent", "LocalBusiness"],
        "@id": `${siteUrl}/#localbusiness`,
        name: BUSINESS_IDENTITY.brandName,
        legalName: BUSINESS_IDENTITY.legalName,
        identifier: BUSINESS_IDENTITY.regNo,
        description:
          "Registered Sri Lankan real estate brokerage, land sales, house construction, architectural BOQ, solar engineering, and digital growth company based in Kegalle.",
        url: siteUrl,
        image: BUSINESS_IDENTITY.defaultOgImage,
        logo: BUSINESS_IDENTITY.logoUrl,
        email: BUSINESS_IDENTITY.email,
        telephone: BUSINESS_IDENTITY.primaryPhone.e164,
        priceRange: "LKR",
        currenciesAccepted: BUSINESS_IDENTITY.currency,
        address: POSTAL_ADDRESS,
        contactPoint: CONTACT_POINTS,
        openingHoursSpecification: OPENING_HOURS,
        areaServed: AREA_SERVED,
        parentOrganization: { "@id": `${siteUrl}/#organization` },
        ...geoBlock,
        ...sameAsBlock,
      },
      {
        "@type": "WebSite",
        "@id": `${siteUrl}/#website`,
        name: BUSINESS_IDENTITY.brandName,
        alternateName: BUSINESS_IDENTITY.legalName,
        url: siteUrl,
        inLanguage: "en-LK",
        publisher: { "@id": `${siteUrl}/#organization` },
        potentialAction: {
          "@type": "SearchAction",
          target: {
            "@type": "EntryPoint",
            urlTemplate: `${siteUrl}/properties?q={search_term_string}`,
          },
          "query-input": "required name=search_term_string",
        },
      },
    ],
  };
}

export function buildBreadcrumbSchema(
  items: BreadcrumbItem[],
): Record<string, unknown> {
  return {
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    itemListElement: items.map((item, idx) => ({
      "@type": "ListItem",
      position: idx + 1,
      name: item.name,
      item: buildCanonicalUrl(item.path),
    })),
  };
}

export function buildRealEstateListingSchema(
  listing: UnifiedListing,
): Record<string, unknown> {
  const url = buildCanonicalUrl(`/properties/${listing.slug}`);
  const images =
    listing.gallery.length > 0
      ? listing.gallery.map((g) => g.url)
      : [listing.heroImageUrl];

  const offer: Record<string, unknown> = {
    "@type": "Offer",
    url,
    priceCurrency: BUSINESS_IDENTITY.currency,
    availability: "https://schema.org/InStock",
    seller: {
      "@id": `${BUSINESS_IDENTITY.siteUrl}/#organization`,
      "@type": "Organization",
      name: BUSINESS_IDENTITY.legalName,
    },
  };

  if (listing.priceNumeric !== null && listing.priceNumeric > 0) {
    offer.price = listing.priceNumeric;
  }

  return {
    "@context": "https://schema.org",
    "@type": "RealEstateListing",
    name: listing.title,
    description: listing.description || listing.title,
    url,
    image: images,
    datePosted: listing.createdAt ?? undefined,
    dateModified: listing.updatedAt ?? listing.createdAt ?? undefined,
    offers: offer,
    address: {
      "@type": "PostalAddress",
      streetAddress: listing.address || listing.locationLabel,
      addressLocality: listing.city || listing.district || "Kegalle",
      addressRegion: listing.province || "Sabaragamuwa Province",
      addressCountry: "LK",
    },
    ...(listing.coordinates?.latitude && listing.coordinates?.longitude
      ? {
          geo: {
            "@type": "GeoCoordinates",
            latitude: listing.coordinates.latitude,
            longitude: listing.coordinates.longitude,
          },
        }
      : {}),
  };
}

export function buildItemListSchema(
  name: string,
  path: string,
  items: Array<{ name: string; url: string; image?: string }>,
): Record<string, unknown> {
  return {
    "@context": "https://schema.org",
    "@type": "ItemList",
    name,
    url: buildCanonicalUrl(path),
    numberOfItems: items.length,
    itemListElement: items.map((item, idx) => ({
      "@type": "ListItem",
      position: idx + 1,
      name: item.name,
      url: item.url,
      ...(item.image ? { image: item.image } : {}),
    })),
  };
}

export function buildServiceSchema(input: {
  name: string;
  description: string;
  slug: string;
  serviceType: string;
}): Record<string, unknown> {
  return {
    "@context": "https://schema.org",
    "@type": "Service",
    name: input.name,
    serviceType: input.serviceType,
    description: input.description,
    url: buildCanonicalUrl(`/services/${input.slug}`),
    provider: {
      "@id": `${BUSINESS_IDENTITY.siteUrl}/#organization`,
      "@type": "Organization",
      name: BUSINESS_IDENTITY.legalName,
      url: BUSINESS_IDENTITY.siteUrl,
    },
    areaServed: AREA_SERVED,
  };
}

export function buildArticleSchema(input: {
  headline: string;
  description: string;
  slug: string;
  datePublished: string;
  dateModified: string;
  keywords?: string[];
}): Record<string, unknown> {
  const url = buildCanonicalUrl(`/guides/${input.slug}`);
  return {
    "@context": "https://schema.org",
    "@type": "Article",
    headline: input.headline,
    description: input.description,
    url,
    mainEntityOfPage: {
      "@type": "WebPage",
      "@id": url,
    },
    image: BUSINESS_IDENTITY.defaultOgImage,
    datePublished: input.datePublished,
    dateModified: input.dateModified,
    inLanguage: "en-LK",
    author: {
      "@id": `${BUSINESS_IDENTITY.siteUrl}/#organization`,
      "@type": "Organization",
      name: BUSINESS_IDENTITY.legalName,
    },
    publisher: {
      "@id": `${BUSINESS_IDENTITY.siteUrl}/#organization`,
      "@type": "Organization",
      name: BUSINESS_IDENTITY.legalName,
      logo: {
        "@type": "ImageObject",
        url: BUSINESS_IDENTITY.logoUrl,
      },
    },
    ...(input.keywords && input.keywords.length > 0
      ? { keywords: input.keywords.join(", ") }
      : {}),
  };
}

export function buildFaqPageSchema(faqs: FaqEntry[]): Record<string, unknown> {
  return {
    "@context": "https://schema.org",
    "@type": "FAQPage",
    mainEntity: faqs.map((faq) => ({
      "@type": "Question",
      name: faq.question,
      acceptedAnswer: {
        "@type": "Answer",
        text: faq.answer,
      },
    })),
  };
}
