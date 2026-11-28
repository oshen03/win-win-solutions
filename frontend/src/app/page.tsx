import type { Metadata } from "next";
import Image from "next/image";
import Link from "next/link";
import {
  ArrowRight,
  Building2,
  CheckCircle2,
  FileSignature,
  Home,
  KeyRound,
  Landmark,
  MessageCircle,
  Phone,
  ShieldCheck,
  ThumbsUp,
} from "lucide-react";
import { PropertyAdsShowcase } from "@/components/home/PropertyAdsShowcase";
import { ServicePillars } from "@/components/home/ServicePillars";
import { PropertyCard } from "@/components/properties/PropertyCard";
import { JsonLd } from "@/components/seo/JsonLd";
import { getHomePortalData, SITE_URL } from "@/lib/api";
import { FALLBACK_HOME_DATA, FALLBACK_HOME_META } from "@/lib/fallbacks";
import { formatLkr } from "@/lib/format";
import type { HomePortalData } from "@/types/api";

export const revalidate = 60;

async function loadHomeData(): Promise<HomePortalData> {
  try {
    return await getHomePortalData();
  } catch {
    return FALLBACK_HOME_DATA;
  }
}

export async function generateMetadata(): Promise<Metadata> {
  const data = await loadHomeData();
  const meta = data.meta ?? FALLBACK_HOME_META;

  return {
    title: meta.title,
    description: meta.description,
    keywords: meta.keywords,
    alternates: {
      canonical: `${SITE_URL}/`,
    },
    openGraph: {
      type: "website",
      siteName: meta.openGraph.siteName,
      title: meta.openGraph.title,
      description: meta.openGraph.description,
      url: `${SITE_URL}/`,
      images: [
        {
          url: meta.openGraph.imageUrl,
          alt: meta.openGraph.title,
        },
      ],
    },
    twitter: {
      card: "summary_large_image",
      title: meta.openGraph.title,
      description: meta.openGraph.description,
      images: [meta.openGraph.imageUrl],
    },
  };
}

const HIGHLIGHT_ICONS = {
  home: Home,
  building: Building2,
  key: KeyRound,
} as const;

export default async function HomePage() {
  const data = await loadHomeData();

  const localBusinessSchemas: Record<string, unknown>[] =
    data.meta.structuredData.length > 0
      ? data.meta.structuredData.map((schema) => {
          if (schema["@type"] === "RealEstateAgent") {
            return {
              ...schema,
              geo: {
                "@type": "GeoCoordinates",
                latitude: 7.2514,
                longitude: 80.3464,
              },
            };
          }
          return schema;
        })
      : FALLBACK_HOME_META.structuredData;

  return (
    <>
      <JsonLd data={localBusinessSchemas} />

      {/* ===================== HERO SECTION ===================== */}
      <section className="relative overflow-hidden pb-24 pt-12 sm:pt-16 lg:pb-32 lg:pt-20">
        {/* Ambient Gradients & Grid */}
        <div aria-hidden="true" className="pointer-events-none absolute inset-0">
          <div
            className="absolute inset-0"
            style={{
              background:
                "radial-gradient(ellipse 75% 55% at 18% 35%, rgba(229, 57, 53, 0.14) 0%, transparent 60%), radial-gradient(ellipse 55% 45% at 82% 65%, rgba(255, 179, 0, 0.08) 0%, transparent 60%)",
            }}
          />
          <div className="hero-grid-pattern absolute inset-0" />
          <div className="animate-float-orb absolute -left-24 top-10 h-80 w-80 rounded-full bg-brand-red/15 blur-3xl" />
          <div className="animate-float-orb absolute right-0 bottom-10 h-72 w-72 rounded-full bg-brand-gold/10 blur-3xl" />
        </div>

        <div className="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 items-center gap-12 lg:grid-cols-12">
            <div className="lg:col-span-7">
              <div className="inline-flex items-center gap-2.5 rounded-full border border-brand-red/30 bg-brand-red/10 px-4 py-1.5 text-xs font-semibold text-red-200 backdrop-blur">
                <span className="h-2 w-2 animate-pulse rounded-full bg-brand-red" />
                <span>{data.company.tagline}</span>
              </div>

              <h1 className="mt-6 font-heading text-4xl font-black leading-[1.08] tracking-tight text-white sm:text-5xl lg:text-6xl">
                Premium <span className="gradient-text">Land Sales</span>,
                Brokering &amp; Construction
              </h1>

              <p className="mt-6 max-w-2xl text-base leading-relaxed text-ink-secondary sm:text-lg">
                Find prime real estate, clear-deed bare lands, and high-yield
                subdivided projects across Kegalle, Kandy, and Sri Lanka —
                backed by full architectural construction, solar engineering,
                and transparent legal governance.
              </p>

              <div className="mt-8 flex flex-wrap items-center gap-4">
                <Link href="/properties" className="btn-crimson px-6 py-3.5 text-sm">
                  <span>Explore Verified Properties</span>
                  <ArrowRight className="h-4 w-4" />
                </Link>
                <Link href="/projects" className="btn-ghost-dark px-6 py-3.5 text-sm">
                  <Landmark className="h-4 w-4 text-brand-gold" />
                  <span>Land Projects ERP</span>
                </Link>
                <a
                  href={data.company.contact.whatsappUrl}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="btn-outline-crimson px-5 py-3.5 text-sm"
                >
                  <MessageCircle className="h-4 w-4" />
                  <span>Free Consultation</span>
                </a>
              </div>

              {/* Live Portfolio Stats */}
              <div className="mt-10 grid max-w-xl grid-cols-3 divide-x divide-line rounded-2xl border border-line bg-canvas-surface/80 p-5 shadow-card backdrop-blur-md">
                <div className="pr-4">
                  <p className="font-heading text-xl font-black text-white sm:text-2xl">
                    {data.stats.totalPerches.toLocaleString("en-LK", {
                      maximumFractionDigits: 1,
                    })}
                    <span className="text-brand-red">+</span>
                  </p>
                  <p className="mt-1 text-[11px] font-semibold uppercase tracking-wider text-ink-muted">
                    Managed Perches
                  </p>
                </div>
                <div className="px-4">
                  <p className="font-heading text-xl font-black text-brand-gold sm:text-2xl">
                    {formatLkr(data.stats.totalProjectValue, { compact: true })}
                  </p>
                  <p className="mt-1 text-[11px] font-semibold uppercase tracking-wider text-ink-muted">
                    Portfolio Value
                  </p>
                </div>
                <div className="pl-4">
                  <p className="font-heading text-xl font-black text-white sm:text-2xl">
                    {data.stats.activeListingsCount +
                      data.stats.activePropertyAdsCount}
                    <span className="text-brand-red">+</span>
                  </p>
                  <p className="mt-1 text-[11px] font-semibold uppercase tracking-wider text-ink-muted">
                    Live Listings
                  </p>
                </div>
              </div>
            </div>

            {/* Right Animated Emblem */}
            <div className="hidden justify-center lg:col-span-5 lg:flex">
              <div className="relative flex h-[390px] w-[390px] items-center justify-center">
                <div className="animate-spin-slow absolute inset-0 rounded-full border border-brand-red/20" />
                <div className="animate-spin-reverse absolute inset-10 rounded-full border border-brand-gold/15" />
                <div className="animate-spin-slow absolute inset-20 rounded-full border border-dashed border-brand-red/30" />
                <div className="relative z-10 flex h-48 w-48 items-center justify-center rounded-full border border-brand-red/25 bg-white p-6 shadow-[0_0_80px_rgba(229,57,53,0.18)]">
                  <Image
                    src="/img/win%20win%20solutions.png"
                    alt="Win Win Solutions Emblem"
                    width={140}
                    height={140}
                    className="h-auto w-32 object-contain"
                    priority
                  />
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* ===================== REAL ESTATE HIGHLIGHTS ===================== */}
      <section className="relative z-20 -mt-10 pb-16">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 gap-6 md:grid-cols-3">
            {data.highlights.map((item) => {
              const Icon =
                HIGHLIGHT_ICONS[item.icon as keyof typeof HIGHLIGHT_ICONS] ||
                Home;
              return (
                <div
                  key={item.id}
                  className="group rounded-2xl border border-line bg-canvas-surface p-7 text-center shadow-card transition-all duration-300 hover:-translate-y-1.5 hover:border-brand-red/50"
                >
                  <div className="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-brand-red/10 text-brand-red transition group-hover:bg-brand-red group-hover:text-white group-hover:shadow-glow">
                    <Icon className="h-6 w-6" />
                  </div>
                  <h2 className="font-heading text-lg font-bold text-white">
                    {item.title}
                  </h2>
                  <p className="mt-2 text-sm leading-relaxed text-ink-muted">
                    {item.description}
                  </p>
                </div>
              );
            })}
          </div>
        </div>
      </section>

      {/* ===================== FEATURED PROPERTIES (SSR GRID) ===================== */}
      {data.featuredProperties.length > 0 && (
        <section className="py-16">
          <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div className="mb-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
              <div>
                <span className="section-eyebrow">Verified Brokering</span>
                <h2 className="mt-3 font-heading text-3xl font-black text-white sm:text-4xl">
                  Featured <span className="gradient-text">Properties</span>
                </h2>
                <p className="mt-2 max-w-xl text-sm text-ink-muted">
                  Clear-deed commercial plots, residential lands, and estates
                  inspected and verified by our licensed property executives.
                </p>
              </div>
              <Link
                href="/properties"
                className="btn-outline-crimson self-start sm:self-auto"
              >
                <span>View All Properties</span>
                <ArrowRight className="h-4 w-4" />
              </Link>
            </div>

            <div className="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
              {data.featuredProperties.slice(0, 6).map((property) => (
                <PropertyCard key={property.id} property={property} />
              ))}
            </div>
          </div>
        </section>
      )}

      {/* ===================== PROPERTY ADS & ARTWORK SHOWCASE ===================== */}
      <section
        id="featured-ads"
        className="relative border-y border-line/70 bg-[#070a11] py-20"
      >
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="mx-auto mb-10 max-w-2xl text-center">
            <span className="section-eyebrow justify-center">
              Win Win Solutions Property Ads
            </span>
            <h2 className="mt-3 font-heading text-3xl font-black text-white sm:text-4xl">
              Featured <span className="gradient-text">Lands &amp; Houses</span>{" "}
              for Sale
            </h2>
            <p className="mt-3 text-sm leading-relaxed text-ink-muted">
              Browse our verified promotional artwork flyers for prime bare
              lands, modern houses, and commercial opportunities with clear
              deeds, bank loans, and easy payment plans.
            </p>
          </div>

          <PropertyAdsShowcase ads={data.propertyAds} />
        </div>
      </section>

      {/* ===================== CORE SERVICE PILLARS ===================== */}
      <section id="services" className="py-20">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="mb-12 flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
            <div>
              <span className="section-eyebrow">What We Do</span>
              <h2 className="mt-3 font-heading text-3xl font-black text-white sm:text-4xl">
                Complete Property &amp;{" "}
                <span className="gradient-text">Business Solutions</span>
              </h2>
            </div>
            <p className="max-w-md text-sm leading-relaxed text-ink-muted">
              Whether you&apos;re purchasing clear-deed land, constructing your
              family home, installing solar energy, or scaling online — we
              handle every phase end-to-end.
            </p>
          </div>

          <ServicePillars services={data.services} />
        </div>
      </section>

      {/* ===================== ABOUT US & GOVERNANCE ===================== */}
      <section
        id="about"
        className="border-y border-line/70 bg-canvas-surface py-20"
      >
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 items-center gap-12 lg:grid-cols-2">
            {/* Left Registration Card Stack */}
            <div className="relative mx-auto w-full max-w-md">
              <div className="rounded-3xl border border-line bg-canvas p-9 text-center shadow-card">
                <div className="mx-auto mb-5 inline-flex rounded-2xl bg-white px-5 py-3 shadow">
                  <Image
                    src="/img/win%20win%20solutions.png"
                    alt="Win Win Solutions"
                    width={120}
                    height={64}
                    className="h-14 w-auto object-contain"
                  />
                </div>
                <h3 className="font-heading text-xl font-extrabold text-white">
                  {data.company.legalName}
                </h3>
                <p className="mt-1 text-sm text-ink-muted">
                  Registered Private Limited Company — Sri Lanka
                </p>
                <div className="mt-5 inline-flex items-center gap-2 rounded-xl border border-brand-red/30 bg-brand-red/10 px-4 py-2 text-sm font-bold text-brand-red">
                  <FileSignature className="h-4 w-4" />
                  <span>{data.company.registrationNumber}</span>
                </div>

                <div className="mt-6 grid grid-cols-2 gap-3 text-left">
                  <div className="flex items-center gap-2.5 rounded-xl border border-line bg-canvas-elevated p-3">
                    <ShieldCheck className="h-5 w-5 shrink-0 text-brand-red" />
                    <div>
                      <p className="text-xs font-bold text-white">Certified</p>
                      <p className="text-[11px] text-ink-muted">Reg. Entity</p>
                    </div>
                  </div>
                  <div className="flex items-center gap-2.5 rounded-xl border border-line bg-canvas-elevated p-3">
                    <ThumbsUp className="h-5 w-5 shrink-0 text-brand-gold" />
                    <div>
                      <p className="text-xs font-bold text-white">Trusted</p>
                      <p className="text-[11px] text-ink-muted">
                        4-Tier Audit
                      </p>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            {/* Right Narrative */}
            <div>
              <span className="section-eyebrow">Who We Are</span>
              <h2 className="mt-3 font-heading text-3xl font-black text-white sm:text-4xl">
                Sri Lanka&apos;s Reliable{" "}
                <span className="gradient-text">Real Estate Partner</span>
              </h2>
              <p className="mt-4 text-sm leading-relaxed text-ink-secondary sm:text-base">
                Win Win Solutions is a legally registered private company (
                {data.company.registrationNumber}) specializing in real estate
                brokering, land sales, subdivided development ERP, residential
                construction, engineering, and digital systems.
              </p>

              <div className="mt-6 space-y-3.5">
                {[
                  {
                    title: "Legally Registered & Title-Verified",
                    desc: "Every listing undergoes deed verification, survey plan review, and local authority compliance checks.",
                  },
                  {
                    title: "Precision Financial Feasibility",
                    desc: "Our land development projects are governed by multi-tier Assistant, Accounts, Branch, and Director sign-offs.",
                  },
                  {
                    title: "End-to-End Turnkey Delivery",
                    desc: "From selecting clear-deed land to BOQ construction and solar commissioning — one trusted partner.",
                  },
                ].map((feature) => (
                  <div
                    key={feature.title}
                    className="flex items-start gap-3.5 rounded-xl border border-line bg-canvas/70 p-4"
                  >
                    <CheckCircle2 className="mt-0.5 h-5 w-5 shrink-0 text-brand-red" />
                    <div>
                      <h3 className="text-sm font-bold text-white">
                        {feature.title}
                      </h3>
                      <p className="mt-1 text-xs leading-relaxed text-ink-muted">
                        {feature.desc}
                      </p>
                    </div>
                  </div>
                ))}
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* ===================== 3-STEP JUBILEE BUILDING OFFICE GUIDE ===================== */}
      <section className="py-20">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="mx-auto mb-12 max-w-2xl text-center">
            <span className="section-eyebrow justify-center">Find Us</span>
            <h2 className="mt-3 font-heading text-3xl font-black text-white sm:text-4xl">
              How to Locate Our{" "}
              <span className="gradient-text">Kegalle Office</span>
            </h2>
            <p className="mt-3 text-sm leading-relaxed text-ink-muted">
              Our head office is located inside the Jubilee Building Complex
              (NO 08, Kandy Road, Kegalle). Follow these 3 visual landmarks from
              the Colombo–Kandy main road.
            </p>
          </div>

          <div className="grid grid-cols-1 gap-6 md:grid-cols-3">
            {data.officeLocationGuide.map((step) => (
              <div
                key={step.step}
                className="group overflow-hidden rounded-2xl border border-line bg-canvas-surface p-5 shadow-card transition hover:-translate-y-1 hover:border-brand-red/50"
              >
                <div className="relative mb-5 aspect-[4/3] w-full overflow-hidden rounded-xl bg-canvas-elevated">
                  <Image
                    src={step.imageUrl}
                    alt={step.imageAlt}
                    fill
                    sizes="(max-width: 768px) 100vw, 33vw"
                    className="object-cover transition-transform duration-500 group-hover:scale-105"
                  />
                  <span className="absolute right-3 top-3 flex h-9 w-9 items-center justify-center rounded-full bg-brand-red font-heading text-sm font-black text-white shadow-glow">
                    {step.step}
                  </span>
                </div>
                <h3 className="font-heading text-lg font-bold text-white">
                  {step.title}
                </h3>
                <p className="mt-2 text-sm leading-relaxed text-ink-muted">
                  {step.description}
                </p>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* ===================== CTA BANNER ===================== */}
      <section className="px-4 sm:px-6 lg:px-8">
        <div className="mx-auto max-w-7xl overflow-hidden rounded-3xl border border-brand-red/30 bg-gradient-to-br from-[#230608] via-canvas-surface to-[#160a08] px-6 py-14 text-center shadow-card sm:px-12">
          <h2 className="font-heading text-2xl font-black text-white sm:text-4xl">
            Looking to Buy or Sell Land or Property in Sri Lanka?
          </h2>
          <p className="mx-auto mt-3 max-w-2xl text-sm text-ink-secondary sm:text-base">
            Connect with our licensed brokering desk today for verified title
            deeds, site inspections, and hassle-free transfers.
          </p>
          <div className="mt-8 flex flex-wrap items-center justify-center gap-4">
            <a
              href={data.company.contact.whatsappUrl}
              target="_blank"
              rel="noopener noreferrer"
              className="btn-crimson px-7 py-3.5 text-sm"
            >
              <MessageCircle className="h-4 w-4" />
              <span>Chat on WhatsApp</span>
            </a>
            <a
              href="tel:+94777328472"
              className="btn-ghost-dark px-7 py-3.5 text-sm"
            >
              <Phone className="h-4 w-4 text-brand-gold" />
              <span>Call 077 732 8472</span>
            </a>
          </div>
        </div>
      </section>
    </>
  );
}
