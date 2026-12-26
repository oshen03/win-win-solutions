import type { Metadata } from "next";
import { Instrument_Serif, Montserrat, Plus_Jakarta_Sans } from "next/font/google";
import { FloatingWhatsAppCta } from "@/components/layout/FloatingWhatsAppCta";
import { SiteFooter } from "@/components/layout/SiteFooter";
import { SiteHeader } from "@/components/layout/SiteHeader";
import { JsonLd } from "@/components/seo/JsonLd";
import { buildGlobalGraphSchema } from "@/lib/schema";
import { BUSINESS_IDENTITY, HOME_DEFAULT_SEO } from "@/lib/seo";
import "./globals.css";

const montserrat = Montserrat({
  subsets: ["latin"],
  weight: ["700", "800", "900"],
  variable: "--font-montserrat",
  display: "swap",
});

const plusJakartaSans = Plus_Jakarta_Sans({
  subsets: ["latin"],
  weight: ["400", "500", "600", "700", "800"],
  variable: "--font-plus-jakarta",
  display: "swap",
});

const instrumentSerif = Instrument_Serif({
  subsets: ["latin"],
  weight: ["400"],
  style: ["normal", "italic"],
  variable: "--font-instrument-serif",
  display: "swap",
});

export const metadata: Metadata = {
  metadataBase: new URL(BUSINESS_IDENTITY.siteUrl),
  title: {
    default: HOME_DEFAULT_SEO.title,
    template: `%s | ${BUSINESS_IDENTITY.brandName}`,
  },
  description: HOME_DEFAULT_SEO.description,
  keywords: [
    "Win Win Solutions",
    "land for sale in Kegalle",
    "real estate Sri Lanka",
    "property brokering Sabaragamuwa",
    "house construction Kegalle",
    "BOQ estimation Sri Lanka",
    "solar panel installation Sri Lanka",
  ],
  authors: [{ name: BUSINESS_IDENTITY.legalName }],
  icons: {
    icon: [
      { url: "/favicon.ico", sizes: "48x48" },
      { url: "/favicon-16x16.png", sizes: "16x16", type: "image/png" },
      { url: "/favicon-32x32.png", sizes: "32x32", type: "image/png" },
      { url: "/android-chrome-192x192.png", sizes: "192x192", type: "image/png" },
      { url: "/android-chrome-512x512.png", sizes: "512x512", type: "image/png" },
    ],
    shortcut: "/favicon.ico",
    apple: [
      { url: "/apple-touch-icon.png", sizes: "180x180", type: "image/png" },
    ],
  },
  openGraph: {
    type: "website",
    locale: "en_LK",
    siteName: BUSINESS_IDENTITY.brandName,
    title: HOME_DEFAULT_SEO.title,
    description: HOME_DEFAULT_SEO.description,
    url: `${BUSINESS_IDENTITY.siteUrl}/`,
    images: [
      {
        url: BUSINESS_IDENTITY.defaultOgImage,
        width: 1200,
        height: 630,
        alt: BUSINESS_IDENTITY.legalName,
      },
    ],
  },
  twitter: {
    card: "summary_large_image",
    title: HOME_DEFAULT_SEO.title,
    description: HOME_DEFAULT_SEO.description,
    images: [BUSINESS_IDENTITY.defaultOgImage],
  },
  robots: {
    index: true,
    follow: true,
    googleBot: {
      index: true,
      follow: true,
      "max-image-preview": "large",
      "max-snippet": -1,
      "max-video-preview": -1,
    },
  },
};

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  const globalSchema = buildGlobalGraphSchema();

  return (
    <html
      lang="en"
      className={`${montserrat.variable} ${plusJakartaSans.variable} ${instrumentSerif.variable}`}
    >
      <body className="min-h-screen bg-white text-[#0B0B0B] antialiased selection:bg-brand-red/15 selection:text-brand-red">
        <JsonLd data={globalSchema} />
        <SiteHeader />
        <main className="min-h-[75vh] pt-20">{children}</main>
        <SiteFooter />
        <FloatingWhatsAppCta />
      </body>
    </html>
  );
}
