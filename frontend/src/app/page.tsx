import type { Metadata } from "next";
import Image from "next/image";
import Link from "next/link";
import {
  ArrowRight,
  BookOpen,
  Building2,
  CheckCircle2,
  FileSignature,
  HelpCircle,
  Home,
  KeyRound,
  MapPin,
  MessageCircle,
  Phone,
  ShieldCheck,
  ThumbsUp,
} from "lucide-react";
import { FeaturedPropertiesSection } from "@/components/home/FeaturedPropertiesSection";
import { Hero3DParallax } from "@/components/home/hero/Hero3DParallax";
import { ServicePillars } from "@/components/home/ServicePillars";
import { WhatsAppPrivacyNote } from "@/components/legal/PrivacyConsentCheckboxes";
import { CompanyFactBlock } from "@/components/seo/CompanyFactBlock";
import { FaqAccordion } from "@/components/seo/FaqAccordion";
import { HOME_PREVIEW_FAQS } from "@/data/faqs";
import {
  ALL_LOCATIONS,
  FEATURED_HOME_LOCATION_SLUGS,
} from "@/data/locations";
import { getHomePortalData } from "@/lib/api";
import { FALLBACK_HOME_DATA } from "@/lib/fallbacks";
import {
  getAllPublishedListings,
  getStartingPriceLabel,
  normalizeProperty,
  normalizePropertyAd,
  type UnifiedListing,
} from "@/lib/listings";
import {
  BUSINESS_IDENTITY,
  HOME_DEFAULT_SEO,
  buildPageMetadata,
} from "@/lib/seo";
import type { HomePortalData } from "@/types/api";

export const revalidate = 300;

async function loadHomeData(): Promise<HomePortalData> {
  try {
    return await getHomePortalData();
  } catch {
    return FALLBACK_HOME_DATA;
  }
}

export async function generateMetadata(): Promise<Metadata> {
  const data = await loadHomeData();
  const title = data.meta?.title?.trim() || HOME_DEFAULT_SEO.title;
  const description =
    data.meta?.description?.trim() || HOME_DEFAULT_SEO.description;
  const keywords =
    data.meta?.keywords && data.meta.keywords.length > 0
      ? data.meta.keywords
      : undefined;

  return buildPageMetadata({
    title,
    absoluteTitle: true,
    description,
    path: "/",
    keywords,
    ogImage: BUSINESS_IDENTITY.defaultOgImage,
    ogImageAlt: title,
  });
}

const HIGHLIGHT_ICONS = {
  home: Home,
  building: Building2,
  key: KeyRound,
} as const;

export default async function HomePage() {
  const [data, unifiedFromApi] = await Promise.all([
    loadHomeData(),
    getAllPublishedListings().catch(() => [] as UnifiedListing[]),
  ]);

  // Combine live published listings seamlessly
  const listings: UnifiedListing[] =
    unifiedFromApi.length > 0
      ? unifiedFromApi
      : [
          ...(data.featuredProperties ?? []).map(normalizeProperty),
          ...(data.propertyAds ?? []).map(normalizePropertyAd),
        ];

  const startingPriceLabel = getStartingPriceLabel(listings);
  const heroHeadline =
    data.company?.heroHeadline?.trim() || HOME_DEFAULT_SEO.heroHeadline;
  const heroSubheadline =
    data.company?.tagline?.trim() || HOME_DEFAULT_SEO.heroSubheadline;

  const featuredLocations = FEATURED_HOME_LOCATION_SLUGS.map((slug) =>
    ALL_LOCATIONS.find((loc) => loc.slug === slug),
  ).filter((loc): loc is NonNullable<typeof loc> => Boolean(loc));

  return (
    <div className="bg-white text-[#0B0B0B]">
      {/* ===================== HERO SECTION (3-LAYER 3D PARALLAX) ===================== */}
      <Hero3DParallax>
        <div className="flex flex-col items-start">
          <Image
            src="/images/brand/winwin-logo.png"
            alt={BUSINESS_IDENTITY.brandName}
            width={160}
            height={132}
            priority
            className="h-14 w-auto object-contain sm:h-16"
          />

          <h1 className="mt-4 font-heading text-3xl font-extrabold leading-[1.08] tracking-tight text-[#0B0B0B] sm:text-4xl lg:text-[2.65rem] [@media(min-width:1024px)_and_(max-height:800px)]:text-[2.25rem]">
            {heroHeadline}
          </h1>

          <p className="mt-3 max-w-md text-sm leading-relaxed text-[#333333] sm:text-base">
            {heroSubheadline}
          </p>

          {startingPriceLabel && (
            <p className="mt-3 inline-flex items-center gap-1.5 rounded-full border border-black/10 bg-white/85 px-3 py-1 text-xs font-bold text-[#0B0B0B] shadow-sm backdrop-blur">
              <span className="h-1.5 w-1.5 rounded-full bg-brand-red" />
              <span>Verified Properties from {startingPriceLabel}</span>
            </p>
          )}

          <div className="mt-6 flex flex-wrap items-center gap-3">
            <Link href="/properties" className="btn-pill-red">
              <span>View Properties</span>
              <ArrowRight className="h-4 w-4" />
            </Link>
            <Link href="/contact" className="btn-pill-light">
              <span>Contact Us</span>
            </Link>
          </div>
        </div>
      </Hero3DParallax>

      {/* ===================== UNIFIED FEATURED PROPERTIES ===================== */}
      <FeaturedPropertiesSection
        listings={listings}
        startingPriceLabel={startingPriceLabel}
      />

      {/* ===================== FEATURED LOCATIONS INTERNAL-LINK STRIP ===================== */}
      <section
        aria-labelledby="featured-locations-heading"
        className="border-y border-black/10 bg-[#F6F6F5] py-14 sm:py-16"
      >
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="flex flex-col justify-between gap-4 md:flex-row md:items-end">
            <div>
              <span className="editorial-eyebrow">
                Kegalle, Sabaragamuwa &amp; Islandwide
              </span>
              <h2
                id="featured-locations-heading"
                className="mt-2 font-heading text-2xl font-extrabold tracking-tight text-[#0B0B0B] sm:text-3xl"
              >
                Explore Properties by{" "}
                <span className="font-serif text-[1.12em] font-normal italic">
                  Location
                </span>
              </h2>
            </div>
            <Link
              href="/locations"
              className="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-brand-red hover:underline"
            >
              <span>View All Locations</span>
              <ArrowRight className="h-3.5 w-3.5" />
            </Link>
          </div>

          <div className="mt-6 flex flex-wrap gap-2.5">
            {featuredLocations.map((loc) => (
              <Link
                key={loc.slug}
                href={`/locations/${loc.slug}`}
                className="inline-flex items-center gap-1.5 rounded-full border border-black/10 bg-white px-4 py-2 text-xs font-semibold text-[#0B0B0B] shadow-sm transition hover:-translate-y-0.5 hover:border-brand-red hover:text-brand-red sm:text-sm"
              >
                <MapPin className="h-3.5 w-3.5 text-brand-red" aria-hidden="true" />
                <span>{loc.name}</span>
              </Link>
            ))}
          </div>
        </div>
      </section>

      {/* ===================== REAL ESTATE HIGHLIGHTS ===================== */}
      <section className="relative overflow-hidden border-y border-white/10 bg-[#14151A] py-20 text-white sm:py-24">
        <div
          aria-hidden="true"
          className="pointer-events-none absolute -top-24 left-1/2 h-64 w-[42rem] -translate-x-1/2 rounded-full bg-brand-red/10 blur-3xl"
        />
        <div className="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="mb-12 flex flex-col justify-between gap-4 md:flex-row md:items-end">
            <div>
              <span className="editorial-eyebrow text-[#F04445]">
                Why Choose Us
              </span>
              <h2 className="mt-3 font-heading text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                Built on Trust &amp;{" "}
                <span className="font-serif text-[1.12em] font-normal italic text-white">
                  Clarity
                </span>
              </h2>
            </div>
            <p className="max-w-md text-sm leading-relaxed text-neutral-300">
              Every plot and project is overseen by our Kegalle desk from
              initial survey verification to final deed handover.
            </p>
          </div>

          <div className="grid grid-cols-1 gap-6 md:grid-cols-3">
            {data.highlights.map((item) => {
              const Icon =
                HIGHLIGHT_ICONS[item.icon as keyof typeof HIGHLIGHT_ICONS] ||
                Home;
              return (
                <div
                  key={item.id}
                  className="group rounded-2xl border border-white/15 bg-white p-8 shadow-lg transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl"
                >
                  <div className="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-brand-red/10 text-brand-red transition-colors duration-300 group-hover:bg-brand-red group-hover:text-white">
                    <Icon className="h-5 w-5" />
                  </div>
                  <h3 className="font-heading text-lg font-bold text-[#0B0B0B]">
                    {item.title}
                  </h3>
                  <p className="mt-2 text-sm leading-relaxed text-[#525252]">
                    {item.description}
                  </p>
                </div>
              );
            })}
          </div>
        </div>
      </section>

      {/* ===================== CORE SERVICE PILLARS ===================== */}
      <section id="services" className="bg-white py-20 sm:py-24">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="mb-12 flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
            <div>
              <span className="editorial-eyebrow">What We Do</span>
              <h2 className="mt-3 font-heading text-3xl font-extrabold tracking-tight text-[#0B0B0B] sm:text-4xl">
                Complete Property &amp;{" "}
                <span className="font-serif text-[1.12em] font-normal italic">
                  Solutions
                </span>
              </h2>
            </div>
            <p className="max-w-md text-sm leading-relaxed text-[#525252]">
              Whether you&apos;re purchasing clear-deed land, constructing your
              family home, or installing solar energy &mdash; we manage every
              phase end-to-end.
            </p>
          </div>

          <ServicePillars services={data.services} />
        </div>
      </section>

      {/* ===================== COMPACT QUOTABLE COMPANY FACT BLOCK (GEO) ===================== */}
      <section className="bg-white pb-20 sm:pb-24">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <CompanyFactBlock compact />
        </div>
      </section>

      {/* ===================== ABOUT US & GOVERNANCE ===================== */}
      <section
        id="about"
        className="relative overflow-hidden border-y border-white/10 bg-[#0B0B0B] py-20 text-white sm:py-24"
      >
        <div
          aria-hidden="true"
          className="pointer-events-none absolute -bottom-24 right-1/4 h-72 w-[36rem] rounded-full bg-brand-red/10 blur-3xl"
        />
        <div className="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 items-center gap-12 lg:grid-cols-2">
            <div className="relative mx-auto w-full max-w-md">
              <div className="rounded-3xl border border-white/10 bg-[#141416] p-9 text-center shadow-2xl">
                <div className="mx-auto mb-5 inline-flex items-center justify-center rounded-2xl bg-white px-5 py-3 shadow-sm">
                  <Image
                    src="/images/brand/winwin-logo.png"
                    alt={BUSINESS_IDENTITY.legalName}
                    width={160}
                    height={132}
                    className="h-16 w-auto object-contain"
                  />
                </div>
                <h3 className="font-heading text-xl font-extrabold text-white">
                  {BUSINESS_IDENTITY.legalName}
                </h3>
                <p className="mt-1 text-sm text-neutral-400">
                  Registered Private Limited Company &mdash; Sri Lanka
                </p>
                <div className="mt-5 inline-flex items-center gap-2 rounded-full border border-brand-red/40 bg-brand-red/15 px-4 py-2 text-sm font-bold text-[#F04445]">
                  <FileSignature className="h-4 w-4" />
                  <span>{BUSINESS_IDENTITY.regNo}</span>
                </div>

                <div className="mt-6 grid grid-cols-2 gap-3 text-left">
                  <div className="flex items-center gap-2.5 rounded-2xl border border-white/10 bg-white/[0.04] p-3.5">
                    <ShieldCheck className="h-5 w-5 shrink-0 text-[#F04445]" />
                    <div>
                      <p className="text-xs font-bold text-white">Registered</p>
                      <p className="text-[11px] text-neutral-400">
                        PV 00357665
                      </p>
                    </div>
                  </div>
                  <div className="flex items-center gap-2.5 rounded-2xl border border-white/10 bg-white/[0.04] p-3.5">
                    <ThumbsUp className="h-5 w-5 shrink-0 text-white" />
                    <div>
                      <p className="text-xs font-bold text-white">Clear Deeds</p>
                      <p className="text-[11px] text-neutral-400">
                        Legal Review
                      </p>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div>
              <span className="editorial-eyebrow text-[#F04445]">
                Who We Are
              </span>
              <h2 className="mt-3 font-heading text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                Sri Lanka&apos;s Reliable{" "}
                <span className="font-serif text-[1.12em] font-normal italic text-white">
                  Partner
                </span>
              </h2>
              <p className="mt-4 text-sm leading-relaxed text-neutral-300 sm:text-base">
                {BUSINESS_IDENTITY.legalName} ({BUSINESS_IDENTITY.regNo}) is a
                legally registered private company headquartered in Kegalle,
                specializing in real estate brokering, clear-deed land sales,
                subdivided development, residential construction, BOQ
                estimation, solar engineering, and digital systems.
              </p>

              <div className="mt-6 space-y-3">
                {[
                  {
                    title: "Legally Registered & Title-Verified",
                    desc: "Every listing undergoes deed screening, survey plan review, and local authority compliance checks.",
                  },
                  {
                    title: "Transparent BOQ & Milestone Billing",
                    desc: "Residential construction and solar projects follow clear itemized pricing and certified progress stages.",
                  },
                  {
                    title: "End-to-End Turnkey Delivery",
                    desc: "From selecting clear-deed land in Kegalle to architectural plans, construction, and solar commissioning.",
                  },
                ].map((feature) => (
                  <div
                    key={feature.title}
                    className="flex items-start gap-3.5 rounded-2xl border border-white/10 bg-[#141416] p-4 transition hover:border-white/20"
                  >
                    <CheckCircle2 className="mt-0.5 h-5 w-5 shrink-0 text-[#F04445]" />
                    <div>
                      <h3 className="text-sm font-bold text-white">
                        {feature.title}
                      </h3>
                      <p className="mt-1 text-xs leading-relaxed text-neutral-400">
                        {feature.desc}
                      </p>
                    </div>
                  </div>
                ))}
              </div>

              <div className="mt-6 flex flex-wrap gap-3">
                <Link href="/about" className="btn-pill-red px-5 py-2.5 text-xs">
                  <span>About Win Win Solutions</span>
                  <ArrowRight className="h-3.5 w-3.5" />
                </Link>
                <Link
                  href="/sell-your-land"
                  className="inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/10 px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-white/20"
                >
                  <span>Sell Your Land</span>
                </Link>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* ===================== FAQ PREVIEW + KNOWLEDGE GUIDES LINK ===================== */}
      <section
        aria-labelledby="home-faq-heading"
        className="border-b border-black/10 bg-[#F6F6F5] py-20 sm:py-24"
      >
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 gap-10 lg:grid-cols-12">
            <div className="lg:col-span-4">
              <span className="editorial-eyebrow">Answers &amp; Guides</span>
              <h2
                id="home-faq-heading"
                className="mt-3 font-heading text-3xl font-extrabold tracking-tight text-[#0B0B0B]"
              >
                Frequently Asked{" "}
                <span className="font-serif text-[1.12em] font-normal italic">
                  Questions
                </span>
              </h2>
              <p className="mt-3 text-sm leading-relaxed text-[#525252]">
                Quick, factual answers on buying clear-deed land in Kegalle and
                Sri Lanka, checking 30-year title pedigrees, stamp duty, BOQs,
                and selling your property.
              </p>
              <div className="mt-6 flex flex-wrap gap-3">
                <Link href="/faq" className="btn-pill-dark px-5 py-2.5 text-xs">
                  <HelpCircle className="h-4 w-4" />
                  <span>All FAQs</span>
                </Link>
                <Link
                  href="/guides"
                  className="btn-pill-light px-5 py-2.5 text-xs"
                >
                  <BookOpen className="h-4 w-4 text-brand-red" />
                  <span>15 Buyer Guides</span>
                </Link>
              </div>
            </div>

            <div className="lg:col-span-8">
              <FaqAccordion items={HOME_PREVIEW_FAQS} />
            </div>
          </div>
        </div>
      </section>

      {/* ===================== 3-STEP JUBILEE BUILDING OFFICE GUIDE ===================== */}
      <section className="bg-white py-20 sm:py-24">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="mx-auto mb-12 max-w-2xl text-center">
            <span className="editorial-eyebrow justify-center">Find Us</span>
            <h2 className="mt-3 font-heading text-3xl font-extrabold tracking-tight text-[#0B0B0B] sm:text-4xl">
              How to Locate Our{" "}
              <span className="font-serif text-[1.12em] font-normal italic">
                Kegalle Office
              </span>
            </h2>
            <p className="mt-3 text-sm leading-relaxed text-[#525252]">
              Visit our head office at {BUSINESS_IDENTITY.address.full}. Open{" "}
              {BUSINESS_IDENTITY.officeHours.summary}.
            </p>
          </div>

          <div className="grid grid-cols-1 gap-6 md:grid-cols-3">
            {data.officeLocationGuide.map((step) => (
              <div
                key={step.step}
                className="group overflow-hidden rounded-2xl border border-black/10 bg-white p-5 transition-all duration-300 hover:-translate-y-1 hover:border-black/20 hover:shadow-lg"
              >
                <div className="relative mb-5 aspect-[4/3] w-full overflow-hidden rounded-xl bg-[#F6F6F5]">
                  <Image
                    src={step.imageUrl}
                    alt={step.imageAlt}
                    fill
                    sizes="(max-width: 768px) 100vw, 33vw"
                    className="object-cover transition-transform duration-500 group-hover:scale-105"
                  />
                  <span className="absolute right-3 top-3 flex h-8 w-8 items-center justify-center rounded-full bg-[#0B0B0B] font-heading text-xs font-black text-white shadow">
                    0{step.step}
                  </span>
                </div>
                <h3 className="font-heading text-lg font-bold text-[#0B0B0B]">
                  {step.title}
                </h3>
                <p className="mt-2 text-sm leading-relaxed text-[#525252]">
                  {step.description}
                </p>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* ===================== FULL-WIDTH VISUAL CTA BANNER ===================== */}
      <section className="relative isolate flex min-h-[420px] items-center justify-center overflow-hidden bg-[#0B0B0B] px-4 py-24 text-center text-white sm:px-6 lg:px-8">
        <Image
          src="/images/hero/hero-back.webp"
          alt=""
          fill
          sizes="100vw"
          className="object-cover object-bottom opacity-45"
        />
        <div
          aria-hidden="true"
          className="absolute inset-0 bg-gradient-to-b from-black/65 via-black/55 to-[#0B0B0B]"
        />

        <div className="relative z-10 mx-auto max-w-2xl">
          <h2 className="font-heading text-3xl font-extrabold leading-[1.1] tracking-tight text-white sm:text-5xl">
            Start Your Journey to Smarter{" "}
            <span className="font-serif text-[1.12em] font-normal italic">
              Living
            </span>
          </h2>
          <p className="mx-auto mt-4 max-w-xl text-sm leading-relaxed text-white/80 sm:text-base">
            Speak with our Kegalle desk for verified title deeds, site visits,
            or custom construction planning across Sri Lanka.
          </p>

          <div className="mt-8 flex flex-wrap items-center justify-center gap-3.5">
            <a
              href={BUSINESS_IDENTITY.primaryPhone.whatsappHref}
              target="_blank"
              rel="noopener noreferrer"
              className="btn-pill-red px-7 py-3.5"
            >
              <MessageCircle className="h-4 w-4" />
              <span>
                WhatsApp &amp; Hotline: {BUSINESS_IDENTITY.primaryPhone.display}
              </span>
            </a>
            <a
              href={BUSINESS_IDENTITY.primaryPhone.telHref}
              className="inline-flex items-center justify-center gap-2 rounded-full border border-white/30 bg-white/10 px-7 py-3.5 text-sm font-semibold text-white backdrop-blur-md transition hover:-translate-y-0.5 hover:bg-white/20"
            >
              <Phone className="h-4 w-4" />
              <span>Call: {BUSINESS_IDENTITY.primaryPhone.display}</span>
            </a>
          </div>
          <p className="mt-4 text-xs text-neutral-300">
            Secondary Call-Only Lines:{" "}
            {BUSINESS_IDENTITY.secondaryPhones.map((p, i) => (
              <span key={p.e164}>
                {i > 0 && " • "}
                <a href={p.telHref} className="underline hover:text-white">
                  {p.display}
                </a>
              </span>
            ))}
          </p>
          <WhatsAppPrivacyNote
            variant="dark"
            className="mt-4 justify-center"
          />
        </div>
      </section>
    </div>
  );
}
