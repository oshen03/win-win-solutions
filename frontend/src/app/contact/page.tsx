import type { Metadata } from "next";
import {
  Clock,
  ExternalLink,
  Mail,
  MapPin,
  MessageCircle,
  Phone,
  ShieldCheck,
} from "lucide-react";
import { InquiryFormContainer } from "@/components/properties/InquiryFormContainer";
import { Breadcrumbs } from "@/components/seo/Breadcrumbs";
import { JsonLd } from "@/components/seo/JsonLd";
import { buildBreadcrumbSchema } from "@/lib/schema";
import {
  BUSINESS_IDENTITY,
  OFFICE_GOOGLE_MAPS_URL,
  buildPageMetadata,
} from "@/lib/seo";

export const metadata: Metadata = buildPageMetadata({
  title: "Contact Win Win Solutions — Kegalle Office, Hotline & WhatsApp",
  description:
    "Contact Win Win Solutions Com (Pvt) Ltd (PV 00357665) at No. 08, Jubilee Shopping Mall, Kandy Road, Kegalle. Primary Hotline & WhatsApp: +94 74 258 6690.",
  path: "/contact",
  keywords: [
    "Win Win Solutions contact",
    "Win Win Solutions Kegalle phone number",
    "Jubilee Shopping Mall Kegalle real estate",
  ],
});

export default function ContactPage() {
  const breadcrumbs = [
    { name: "Home", path: "/" },
    { name: "Contact Us", path: "/contact" },
  ];

  return (
    <div className="bg-white py-10 text-[#0B0B0B] sm:py-14">
      <JsonLd data={buildBreadcrumbSchema(breadcrumbs)} />

      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <Breadcrumbs items={breadcrumbs} className="mb-5" />

        <div className="max-w-3xl">
          <span className="editorial-eyebrow">Direct Kegalle Desk</span>
          <h1 className="mt-3 font-heading text-3xl font-extrabold tracking-tight text-[#0B0B0B] sm:text-5xl">
            Contact{" "}
            <span className="font-serif text-[1.1em] font-normal italic">
              Win Win Solutions
            </span>
          </h1>
          <p className="mt-3 text-sm leading-relaxed text-[#525252] sm:text-base">
            Speak directly with our Kegalle head office for land inspections,
            property brokerage, architectural BOQs, house construction, or solar
            consultations.
          </p>
        </div>

        <div className="mt-10 grid grid-cols-1 gap-8 lg:grid-cols-12">
          {/* Complete NAP Card */}
          <div className="space-y-6 lg:col-span-6">
            <div className="rounded-3xl border border-black/10 bg-[#F6F6F5] p-6 sm:p-8">
              <div className="flex flex-wrap items-center justify-between gap-2 border-b border-black/10 pb-4">
                <div>
                  <h2 className="font-heading text-xl font-extrabold text-[#0B0B0B]">
                    {BUSINESS_IDENTITY.legalName}
                  </h2>
                  <p className="text-xs text-[#525252]">
                    Registered Private Limited Company &bull; Sri Lanka
                  </p>
                </div>
                <span className="inline-flex items-center gap-1.5 rounded-full bg-white px-3 py-1 text-xs font-bold text-brand-red">
                  <ShieldCheck className="h-3.5 w-3.5" />
                  <span>{BUSINESS_IDENTITY.regNo}</span>
                </span>
              </div>

              <div className="mt-6 space-y-5">
                {/* Address */}
                <div className="flex items-start gap-3.5">
                  <div className="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-brand-red shadow-sm">
                    <MapPin className="h-5 w-5" />
                  </div>
                  <div>
                    <h3 className="text-xs font-bold uppercase tracking-wider text-[#525252]">
                      Office Address
                    </h3>
                    <p className="mt-1 text-sm font-semibold text-[#0B0B0B]">
                      {BUSINESS_IDENTITY.address.full}
                    </p>
                    {OFFICE_GOOGLE_MAPS_URL && (
                      <a
                        href={OFFICE_GOOGLE_MAPS_URL}
                        target="_blank"
                        rel="noopener noreferrer"
                        className="mt-1.5 inline-flex items-center gap-1 text-xs font-bold text-brand-red hover:underline"
                      >
                        <span>Open in Google Maps</span>
                        <ExternalLink className="h-3.5 w-3.5" />
                      </a>
                    )}
                  </div>
                </div>

                {/* Primary Hotline & WhatsApp */}
                <div className="flex items-start gap-3.5 rounded-2xl border border-emerald-200 bg-emerald-50/70 p-4">
                  <div className="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#15803D] text-white shadow-sm">
                    <MessageCircle className="h-5 w-5" />
                  </div>
                  <div>
                    <h3 className="text-xs font-bold uppercase tracking-wider text-emerald-900">
                      Primary Hotline &amp; WhatsApp
                    </h3>
                    <p className="mt-1 text-base font-extrabold text-[#0B0B0B]">
                      <a
                        href={BUSINESS_IDENTITY.primaryPhone.telHref}
                        className="hover:text-brand-red"
                      >
                        {BUSINESS_IDENTITY.primaryPhone.display}
                      </a>
                    </p>
                    <div className="mt-2 flex flex-wrap gap-2">
                      <a
                        href={BUSINESS_IDENTITY.primaryPhone.whatsappHref}
                        target="_blank"
                        rel="noopener noreferrer"
                        className="inline-flex items-center gap-1.5 rounded-full bg-[#15803D] px-4 py-1.5 text-xs font-bold text-white transition hover:bg-[#166534]"
                      >
                        <MessageCircle className="h-3.5 w-3.5" />
                        <span>Message on WhatsApp</span>
                      </a>
                      <a
                        href={BUSINESS_IDENTITY.primaryPhone.telHref}
                        className="inline-flex items-center gap-1.5 rounded-full border border-black/15 bg-white px-4 py-1.5 text-xs font-bold text-[#0B0B0B] transition hover:border-brand-red"
                      >
                        <Phone className="h-3.5 w-3.5 text-brand-red" />
                        <span>Call Now</span>
                      </a>
                    </div>
                  </div>
                </div>

                {/* Secondary Call-Only Lines */}
                <div className="flex items-start gap-3.5">
                  <div className="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-brand-red shadow-sm">
                    <Phone className="h-5 w-5" />
                  </div>
                  <div>
                    <h3 className="text-xs font-bold uppercase tracking-wider text-[#525252]">
                      Secondary Lines &mdash; Call Only 
                    </h3>
                    <div className="mt-1.5 space-y-1">
                      {BUSINESS_IDENTITY.secondaryPhones.map((phone) => (
                        <p key={phone.e164} className="text-sm font-bold">
                          <a
                            href={phone.telHref}
                            className="text-[#0B0B0B] hover:text-brand-red"
                          >
                            {phone.display}
                          </a>{" "}
                          <span className="text-xs font-normal text-[#525252]">
                            (Voice calls only)
                          </span>
                        </p>
                      ))}
                    </div>
                  </div>
                </div>

                {/* Official Email */}
                <div className="flex items-start gap-3.5">
                  <div className="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-brand-red shadow-sm">
                    <Mail className="h-5 w-5" />
                  </div>
                  <div>
                    <h3 className="text-xs font-bold uppercase tracking-wider text-[#525252]">
                      Official Public Email
                    </h3>
                    <p className="mt-1 text-sm font-semibold">
                      <a
                        href={`mailto:${BUSINESS_IDENTITY.email}`}
                        className="break-all text-[#0B0B0B] hover:text-brand-red"
                      >
                        {BUSINESS_IDENTITY.email}
                      </a>
                    </p>
                  </div>
                </div>

                {/* Office Hours */}
                <div className="flex items-start gap-3.5">
                  <div className="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-brand-red shadow-sm">
                    <Clock className="h-5 w-5" />
                  </div>
                  <div>
                    <h3 className="text-xs font-bold uppercase tracking-wider text-[#525252]">
                      Office Hours
                    </h3>
                    <div className="mt-1 space-y-0.5 text-sm text-[#0B0B0B]">
                      <p className="font-medium">
                        {BUSINESS_IDENTITY.officeHours.weekdays}
                      </p>
                      <p className="font-medium">
                        {BUSINESS_IDENTITY.officeHours.saturday}
                      </p>
                      <p className="text-[#525252]">
                        {BUSINESS_IDENTITY.officeHours.sunday}
                      </p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          {/* Live Inquiry Form */}
          <div className="lg:col-span-6">
            <InquiryFormContainer
              whatsappUrl={BUSINESS_IDENTITY.primaryPhone.whatsappHref}
            />
          </div>
        </div>
      </div>
    </div>
  );
}
