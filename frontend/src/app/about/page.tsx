import type { Metadata } from "next";
import Image from "next/image";
import Link from "next/link";
import {
  ArrowRight,
  Building2,
  CheckCircle2,
  ShieldCheck,
  Users,
} from "lucide-react";
import { Breadcrumbs } from "@/components/seo/Breadcrumbs";
import { CompanyFactBlock } from "@/components/seo/CompanyFactBlock";
import { JsonLd } from "@/components/seo/JsonLd";
import { buildBreadcrumbSchema } from "@/lib/schema";
import { BUSINESS_IDENTITY, buildPageMetadata } from "@/lib/seo";
import { SERVICE_PILLARS } from "@/lib/servicesCatalog";

export const metadata: Metadata = buildPageMetadata({
  title: "About Win Win Solutions Com (Pvt) Ltd — Registered Kegalle Company",
  description:
    "Learn about Win Win Solutions Com (Pvt) Ltd (Reg. No. PV 00357665), headquartered at Jubilee Shopping Mall, Kandy Road, Kegalle — clear-deed real estate, construction, BOQ & solar.",
  path: "/about",
  keywords: [
    "Win Win Solutions Com Pvt Ltd",
    "PV 00357665",
    "registered real estate company Kegalle",
    "construction company Kegalle",
  ],
});

export default function AboutPage() {
  const breadcrumbs = [
    { name: "Home", path: "/" },
    { name: "About Us", path: "/about" },
  ];

  return (
    <div className="bg-white py-10 text-[#0B0B0B] sm:py-14">
      <JsonLd data={buildBreadcrumbSchema(breadcrumbs)} />

      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <Breadcrumbs items={breadcrumbs} className="mb-5" />

        {/* Intro Hero */}
        <div className="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
          <div className="lg:col-span-7">
            <span className="editorial-eyebrow">About Our Company</span>
            <h1 className="mt-3 font-heading text-3xl font-extrabold tracking-tight text-[#0B0B0B] sm:text-5xl">
              {BUSINESS_IDENTITY.legalName}
            </h1>
            <p className="mt-4 rounded-2xl border-l-4 border-brand-red bg-[#F6F6F5] p-5 text-sm leading-relaxed text-[#0B0B0B] sm:text-base">
              {BUSINESS_IDENTITY.legalName} (Company Registration No.{" "}
              <strong>{BUSINESS_IDENTITY.regNo}</strong>) is a legally
              registered Sri Lankan private limited company operating from{" "}
              {BUSINESS_IDENTITY.address.full}. We deliver clear-deed land
              sales, verified real estate brokerage, architectural house
              construction, itemized BOQs, rooftop solar engineering, and real
              estate digital systems across Kegalle, Sabaragamuwa, and Sri
              Lanka.
            </p>
            <div className="mt-6 flex flex-wrap gap-3">
              <Link href="/properties" className="btn-pill-red px-5 py-2.5 text-xs">
                <span>Browse Verified Properties</span>
                <ArrowRight className="h-4 w-4" />
              </Link>
              <Link href="/oshen" className="btn-pill-light px-5 py-2.5 text-xs">
                <Users className="h-4 w-4 text-brand-red" />
                <span>Meet Leadership</span>
              </Link>
            </div>
          </div>

          <div className="lg:col-span-5">
            <div className="overflow-hidden rounded-3xl border border-black/10 bg-[#F6F6F5] p-4 shadow-sm">
              <div className="relative aspect-[4/3] w-full overflow-hidden rounded-2xl bg-white">
                <Image
                  src="/img/Jubilee%20Building%20Kegalle.jpeg"
                  alt="Jubilee Shopping Mall on Kandy Road, Kegalle — Head Office of Win Win Solutions Com (Pvt) Ltd"
                  fill
                  sizes="(max-width: 1024px) 100vw, 40vw"
                  className="object-cover"
                />
              </div>
              <p className="mt-3 px-1 text-xs text-[#525252]">
                <strong className="text-[#0B0B0B]">Head Office:</strong>{" "}
                {BUSINESS_IDENTITY.address.full}
              </p>
            </div>
          </div>
        </div>

        {/* Verified Company Fact Block */}
        <div className="mt-12">
          <CompanyFactBlock />
        </div>

        {/* Why Buyers Work With a Registered Local Company */}
        <section className="mt-14 grid grid-cols-1 gap-8 lg:grid-cols-12">
          <div className="rounded-3xl border border-black/10 bg-white p-6 sm:p-8 lg:col-span-7">
            <span className="editorial-eyebrow">E-E-A-T &amp; Buyer Protection</span>
            <h2 className="mt-2 font-heading text-2xl font-extrabold text-[#0B0B0B]">
              Why Work With a Registered Local Company Instead of Unverified
              Classifieds?
            </h2>
            <p className="mt-3 text-sm leading-relaxed text-[#525252]">
              Purchasing land or constructing a house in Sri Lanka is often a
              family&apos;s largest lifetime financial decision. Unscreened
              classified listings and informal intermediaries leave buyers to
              discover missing street-line clearances, co-owner disputes, or
              hidden price markups only after paying an advance.
            </p>
            <ul className="mt-5 space-y-3 text-sm text-[#333333]">
              {[
                "Accountable Corporate Entity: Registered private limited company (PV 00357665) with a physical walk-in office at Jubilee Shopping Mall, Kegalle.",
                "Pre-Screened Paperwork: Deeds, licensed survey plans, road widths, and utility access are reviewed before introducing buyers.",
                "Direct Owner Access & Written Terms: Transparent brokerage standards with zero hidden price inflation.",
                "One-Stop Execution: Move seamlessly from land acquisition to house plan approval, itemized BOQ costing, construction, and CEB/LECO solar installation.",
              ].map((point) => (
                <li key={point} className="flex items-start gap-2.5">
                  <CheckCircle2 className="mt-0.5 h-4 w-4 shrink-0 text-brand-red" />
                  <span>{point}</span>
                </li>
              ))}
            </ul>
          </div>

          {/* 4 Service Pillars Summary */}
          <div className="rounded-3xl border border-black/10 bg-[#0B0B0B] p-6 text-white sm:p-8 lg:col-span-5">
            <div className="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#F04445]">
              <Building2 className="h-4 w-4" />
              <span>Four Integrated Divisions</span>
            </div>
            <div className="mt-5 space-y-3">
              {SERVICE_PILLARS.map((pillar) => (
                <Link
                  key={pillar.slug}
                  href={`/services/${pillar.slug}`}
                  className="block rounded-2xl border border-white/10 bg-white/5 p-4 transition hover:border-brand-red"
                >
                  <p className="font-heading text-sm font-bold text-white">
                    {pillar.number}. {pillar.title}
                  </p>
                  <p className="mt-1 text-xs text-neutral-400">
                    {pillar.tagline}
                  </p>
                </Link>
              ))}
            </div>
            <div className="mt-6 flex items-center gap-2 border-t border-white/10 pt-5 text-xs text-neutral-300">
              <ShieldCheck className="h-4 w-4 shrink-0 text-[#F04445]" />
              <span>
                Compliant with Sri Lanka&apos;s PDPA No. 9 of 2022 &mdash;{" "}
                <Link
                  href="/privacy-policy"
                  className="underline hover:text-white"
                >
                  Read Privacy Policy
                </Link>
              </span>
            </div>
          </div>
        </section>
      </div>
    </div>
  );
}
