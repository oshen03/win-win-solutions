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
  MessageCircle,
  Phone,
  ShieldCheck,
  ThumbsUp,
} from "lucide-react";
import { FeaturedPropertiesSection } from "@/components/home/FeaturedPropertiesSection";
import { Hero3DParallax } from "@/components/home/hero/Hero3DParallax";
import { ServicePillars } from "@/components/home/ServicePillars";
import { JsonLd } from "@/components/seo/JsonLd";
import { WhatsAppPrivacyNote } from "@/components/legal/PrivacyConsentCheckboxes";
import { getHomePortalData, SITE_URL } from "@/lib/api";
import { FALLBACK_HOME_DATA, FALLBACK_HOME_META } from "@/lib/fallbacks";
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
    title: { absolute: meta.title },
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
    <div className="bg-white text-[#0B0B0B]">
      <JsonLd data={localBusinessSchemas} />

      {/* ===================== HERO SECTION (3-LAYER 3D PARALLAX) ===================== */}
      <Hero3DParallax>
        <div className="flex flex-col items-start">
          <Image
            src="/images/brand/winwin-logo.png"
            alt="Win Win Solutions"
            width={160}
            height={132}
            priority
            className="h-14 w-auto object-contain sm:h-16"
          />

          <h1 className="mt-4 font-heading text-3xl font-extrabold leading-[1.08] tracking-tight text-[#0B0B0B] sm:text-4xl lg:text-[2.85rem] [@media(min-width:1024px)_and_(max-height:800px)]:text-[2.4rem]">
            Clear-Deed Lands, Homes &amp;{" "}
            <span className="font-serif text-[1.12em] font-normal italic tracking-normal">
              Living
            </span>
          </h1>

          <p className="mt-3 max-w-md text-sm leading-relaxed text-[#333333] sm:text-base">
            Verified properties, land development, and turnkey construction
            across Kegalle, Kandy, and Sri Lanka.
          </p>

          <div className="mt-6 flex flex-wrap items-center gap-3">
            <Link href="/properties" className="btn-pill-red">
              <span>View Properties</span>
              <ArrowRight className="h-4 w-4" />
            </Link>
            <Link href="/#contact" className="btn-pill-light">
              <span>Contact Us</span>
            </Link>
          </div>
        </div>
      </Hero3DParallax>

      {/* ===================== UNIFIED FEATURED PROPERTIES ===================== */}
      <FeaturedPropertiesSection propertyAds={data.propertyAds} />

      {/* ===================== REAL ESTATE HIGHLIGHTS ===================== */}
      <section className="relative overflow-hidden border-y border-white/10 bg-[#0B0B0B] py-20 text-white sm:py-24">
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
            <p className="max-w-md text-sm leading-relaxed text-neutral-400">
              Every plot and project is overseen by licensed officers from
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
                  className="group rounded-2xl border border-white/10 bg-[#141416] p-8 transition-all duration-300 hover:-translate-y-1 hover:border-brand-red/50 hover:bg-[#19191C] hover:shadow-2xl"
                >
                  <div className="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-brand-red/15 text-[#F04445] transition-colors duration-300 group-hover:bg-brand-red group-hover:text-white">
                    <Icon className="h-5 w-5" />
                  </div>
                  <h3 className="font-heading text-lg font-bold text-white">
                    {item.title}
                  </h3>
                  <p className="mt-2 text-sm leading-relaxed text-neutral-400">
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
              family home, or installing solar energy — we manage every phase
              end-to-end.
            </p>
          </div>

          <ServicePillars services={data.services} />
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
            {/* Left Registration Card */}
            <div className="relative mx-auto w-full max-w-md">
              <div className="rounded-3xl border border-white/10 bg-[#141416] p-9 text-center shadow-2xl">
                <div className="mx-auto mb-5 inline-flex items-center justify-center rounded-2xl bg-white px-5 py-3 shadow-sm">
                  <Image
                    src="/images/brand/winwin-logo.png"
                    alt="Win Win Solutions"
                    width={160}
                    height={132}
                    className="h-16 w-auto object-contain"
                  />
                </div>
                <h3 className="font-heading text-xl font-extrabold text-white">
                  {data.company.legalName}
                </h3>
                <p className="mt-1 text-sm text-neutral-400">
                  Registered Private Limited Company &mdash; Sri Lanka
                </p>
                <div className="mt-5 inline-flex items-center gap-2 rounded-full border border-brand-red/40 bg-brand-red/15 px-4 py-2 text-sm font-bold text-[#F04445]">
                  <FileSignature className="h-4 w-4" />
                  <span>{data.company.registrationNumber}</span>
                </div>

                <div className="mt-6 grid grid-cols-2 gap-3 text-left">
                  <div className="flex items-center gap-2.5 rounded-2xl border border-white/10 bg-white/[0.04] p-3.5">
                    <ShieldCheck className="h-5 w-5 shrink-0 text-[#F04445]" />
                    <div>
                      <p className="text-xs font-bold text-white">Certified</p>
                      <p className="text-[11px] text-neutral-400">
                        Reg. Entity
                      </p>
                    </div>
                  </div>
                  <div className="flex items-center gap-2.5 rounded-2xl border border-white/10 bg-white/[0.04] p-3.5">
                    <ThumbsUp className="h-5 w-5 shrink-0 text-white" />
                    <div>
                      <p className="text-xs font-bold text-white">Trusted</p>
                      <p className="text-[11px] text-neutral-400">
                        4-Tier Audit
                      </p>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            {/* Right Narrative */}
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
                Win Win Solutions is a legally registered private company (
                {data.company.registrationNumber}) specializing in real estate
                brokering, land sales, subdivided development, residential
                construction, engineering, and digital systems.
              </p>

              <div className="mt-6 space-y-3">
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
              Visit our head office inside the Jubilee Building Complex (NO 08,
              Kandy Road, Kegalle). Follow these 3 visual landmarks from the
              Colombo&ndash;Kandy main road.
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
              href="https://wa.me/94742586690"
              target="_blank"
              rel="noopener noreferrer"
              className="btn-pill-red px-7 py-3.5"
            >
              <MessageCircle className="h-4 w-4" />
              <span>WhatsApp: 074 258 6690</span>
            </a>
            <a
              href="tel:+94701504210"
              className="inline-flex items-center justify-center gap-2 rounded-full border border-white/30 bg-white/10 px-7 py-3.5 text-sm font-semibold text-white backdrop-blur-md transition hover:-translate-y-0.5 hover:bg-white/20"
            >
              <Phone className="h-4 w-4" />
              <span>Call: 070 150 4210</span>
            </a>
          </div>
          <WhatsAppPrivacyNote
            variant="dark"
            className="mt-4 justify-center"
          />
        </div>
      </section>
    </div>
  );
}
