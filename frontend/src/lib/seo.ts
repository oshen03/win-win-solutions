import type { Metadata } from "next";
import { SITE_URL } from "./api";

/* ============================================================
   Single Source of Truth — Verified Business Identity & NAP
   (System automated mail addresses must NEVER be displayed publicly)
   ============================================================ */

export const BUSINESS_IDENTITY = {
  brandName: "Win Win Solutions",
  legalName: "Win Win Solutions Com (Pvt) Ltd",
  regNo: "PV 00357665",
  siteUrl: SITE_URL,
  apiUrl: "https://api.winwinsolutions.lk",
  currency: "LKR" as const,
  address: {
    full: "No. 08, Jubilee Shopping Mall, Kandy Road, Kegalle 71000, Sri Lanka",
    street: "No. 08, Jubilee Shopping Mall, Kandy Road",
    city: "Kegalle",
    district: "Kegalle",
    region: "Sabaragamuwa Province",
    postalCode: "71000",
    country: "LK",
    countryName: "Sri Lanka",
  },
  primaryPhone: {
    display: "+94 74 258 6690",
    localDisplay: "074 258 6690",
    e164: "+94742586690",
    telHref: "tel:+94742586690",
    whatsappDigits: "94742586690",
    whatsappHref: "https://wa.me/94742586690",
    label: "Primary Hotline & WhatsApp",
  },
  secondaryPhones: [
    {
      display: "+94 76 251 0250",
      localDisplay: "076 251 0250",
      e164: "+94762510250",
      telHref: "tel:+94762510250",
      label: "Call Only (Not on WhatsApp)",
    },
    {
      display: "+94 70 150 4210",
      localDisplay: "070 150 4210",
      e164: "+94701504210",
      telHref: "tel:+94701504210",
      label: "Call Only (Not on WhatsApp)",
    },
  ] as const,
  email: "winwinsolutions.services@gmail.com",
  officeHours: {
    summary:
      "Mon – Fri: 9:00 AM – 4:30 PM | Sat: 9:00 AM – 12:00 PM | Sun: Closed",
    weekdays: "Mon – Fri: 9:00 AM – 4:30 PM",
    saturday: "Sat: 9:00 AM – 12:00 PM",
    sunday: "Sun: Closed",
  },
  logoUrl: `${SITE_URL}/images/brand/winwin-logo.png`,
  defaultOgImage: `${SITE_URL}/img/win%20win%20solutions-white-bg.jpg`,
  areaServed: ["Kegalle", "Sabaragamuwa Province", "Sri Lanka"] as const,
} as const;

/* ============================================================
   Verified Social & Optional Profile Links (sameAs)
   Add confirmed GBP / YouTube / TikTok URLs via NEXT_PUBLIC_* env
   vars — empty entries are automatically excluded.
   ============================================================ */

const RAW_SAME_AS: Array<string | undefined> = [
  "https://web.facebook.com/winwinsolutions.lk",
  "https://www.instagram.com/winwinsolutions.lk/",
  "https://www.linkedin.com/company/win-win-solutions-lk",
  process.env.NEXT_PUBLIC_GBP_URL,
  process.env.NEXT_PUBLIC_YOUTUBE_URL,
  process.env.NEXT_PUBLIC_TIKTOK_URL,
];

export const VERIFIED_SAME_AS: string[] = RAW_SAME_AS.map((url) =>
  (url ?? "").trim(),
).filter((url) => url.startsWith("https://") || url.startsWith("http://"));

/**
 * Optional Google Maps URL for the Kegalle office.
 * Set NEXT_PUBLIC_OFFICE_MAPS_URL in .env.local once verified.
 */
export const OFFICE_GOOGLE_MAPS_URL: string | null = (() => {
  const url = (process.env.NEXT_PUBLIC_OFFICE_MAPS_URL ?? "").trim();
  return url.startsWith("https://") || url.startsWith("http://") ? url : null;
})();

/**
 * Optional exact verified office coordinates.
 * Omit from JSON-LD unless both NEXT_PUBLIC_OFFICE_LAT and NEXT_PUBLIC_OFFICE_LNG are explicitly configured.
 */
export const VERIFIED_OFFICE_GEO: { latitude: number; longitude: number } | null =
  (() => {
    const lat = Number(process.env.NEXT_PUBLIC_OFFICE_LAT);
    const lng = Number(process.env.NEXT_PUBLIC_OFFICE_LNG);
    if (
      process.env.NEXT_PUBLIC_OFFICE_LAT &&
      process.env.NEXT_PUBLIC_OFFICE_LNG &&
      Number.isFinite(lat) &&
      Number.isFinite(lng)
    ) {
      return { latitude: lat, longitude: lng };
    }
    return null;
  })();

export const HOME_DEFAULT_SEO = {
  title: "Land for Sale in Kegalle & Sri Lanka | Win Win Solutions",
  description:
    "Buy clear-deed lands, houses & brokerage properties in Kegalle and Sri Lanka with Win Win Solutions (PV 00357665). House construction, BOQ & solar experts.",
  heroHeadline: "Land for Sale, Homes & Construction in Kegalle & Sri Lanka",
  heroSubheadline:
    "Clear-deed lands, verified property brokering, turnkey house construction, and solar engineering by Win Win Solutions Com (Pvt) Ltd (PV 00357665).",
} as const;

export function buildWhatsAppUrl(message?: string): string {
  if (!message || !message.trim()) {
    return BUSINESS_IDENTITY.primaryPhone.whatsappHref;
  }
  return `${BUSINESS_IDENTITY.primaryPhone.whatsappHref}?text=${encodeURIComponent(
    message.trim(),
  )}`;
}

export function buildCanonicalUrl(path: string): string {
  const clean = path === "/" ? "/" : `/${path.replace(/^\/+|\/+$/g, "")}`;
  return `${BUSINESS_IDENTITY.siteUrl}${clean}`;
}

export interface PageMetadataInput {
  title: string;
  absoluteTitle?: boolean;
  description: string;
  path: string;
  keywords?: string[];
  ogImage?: string;
  ogImageAlt?: string;
  ogType?: "website" | "article";
  noIndex?: boolean;
}

export function buildPageMetadata({
  title,
  absoluteTitle = false,
  description,
  path,
  keywords,
  ogImage,
  ogImageAlt,
  ogType = "website",
  noIndex = false,
}: PageMetadataInput): Metadata {
  const canonical = buildCanonicalUrl(path);
  const fullTitle = absoluteTitle
    ? title
    : `${title} | ${BUSINESS_IDENTITY.brandName}`;
  const image = ogImage || BUSINESS_IDENTITY.defaultOgImage;
  const alt = ogImageAlt || fullTitle;

  return {
    title: absoluteTitle ? { absolute: title } : title,
    description,
    ...(keywords && keywords.length > 0 ? { keywords } : {}),
    alternates: {
      canonical,
    },
    ...(noIndex
      ? {
          robots: {
            index: false,
            follow: true,
          },
        }
      : {}),
    openGraph: {
      type: ogType,
      locale: "en_LK",
      siteName: BUSINESS_IDENTITY.brandName,
      title: fullTitle,
      description,
      url: canonical,
      images: [
        {
          url: image,
          width: 1200,
          height: 630,
          alt,
        },
      ],
    },
    twitter: {
      card: "summary_large_image",
      title: fullTitle,
      description,
      images: [image],
    },
  };
}
