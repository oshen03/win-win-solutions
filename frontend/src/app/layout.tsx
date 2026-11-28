import type { Metadata } from "next";
import { Montserrat, Plus_Jakarta_Sans } from "next/font/google";
import { CursorGlow } from "@/components/layout/CursorGlow";
import { SiteFooter } from "@/components/layout/SiteFooter";
import { SiteHeader } from "@/components/layout/SiteHeader";
import { SITE_URL } from "@/lib/api";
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

export const metadata: Metadata = {
  metadataBase: new URL(SITE_URL),
  title: {
    default:
      "Win Win Solutions | Real Estate, Land Sales & Construction in Sri Lanka",
    template: "%s | Win Win Solutions",
  },
  description:
    "Win Win Solutions offers premium land sales, property brokering, real estate, house construction, architecture, and engineering services in Kegalle, Kandy, and Sri Lanka.",
  keywords: [
    "Win Win Solutions",
    "land sale Kegalle",
    "real estate Sri Lanka",
    "property brokering Sabaragamuwa",
    "house construction Sri Lanka",
    "land development projects",
  ],
  authors: [{ name: "Win Win Solutions (Pvt) Ltd" }],
  openGraph: {
    type: "website",
    locale: "en_LK",
    siteName: "Win Win Solutions",
    title:
      "Win Win Solutions | Real Estate, Land Sales & Construction in Sri Lanka",
    description:
      "Discover prime real estate, clear-deed bare lands for sale, and expert construction services across Sri Lanka.",
    images: [
      {
        url: "/img/win%20win%20solutions-white-bg.jpg",
        width: 1200,
        height: 630,
        alt: "Win Win Solutions",
      },
    ],
  },
  twitter: {
    card: "summary_large_image",
    title: "Win Win Solutions | Land Sales & Construction in Sri Lanka",
    description:
      "Trusted property brokering, land development projects, and turnkey construction across Sri Lanka.",
    images: ["/img/win%20win%20solutions-white-bg.jpg"],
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
  return (
    <html
      lang="en"
      className={`${montserrat.variable} ${plusJakartaSans.variable}`}
    >
      <body className="min-h-screen bg-canvas text-ink-primary antialiased selection:bg-brand-red/30 selection:text-white">
        <CursorGlow />
        <SiteHeader />
        <main className="min-h-[75vh] pt-20">{children}</main>
        <SiteFooter />
      </body>
    </html>
  );
}
