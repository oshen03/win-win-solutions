import Link from "next/link";
import {
  Building2,
  Clock,
  Mail,
  MapPin,
  MessageCircle,
  Phone,
  ShieldCheck,
} from "lucide-react";
import { BUSINESS_IDENTITY } from "@/lib/seo";

interface CompanyFactBlockProps {
  compact?: boolean;
  className?: string;
}

export function CompanyFactBlock({
  compact = false,
  className = "",
}: CompanyFactBlockProps) {
  return (
    <section
      aria-labelledby="company-fact-block-heading"
      className={`rounded-3xl border border-black/10 bg-[#F6F6F5] p-6 text-[#0B0B0B] sm:p-8 ${className}`}
    >
      <div className="flex flex-col justify-between gap-4 border-b border-black/10 pb-5 md:flex-row md:items-end">
        <div>
          <span className="editorial-eyebrow">Verified Company Facts</span>
          <h2
            id="company-fact-block-heading"
            className="mt-2 font-heading text-2xl font-extrabold tracking-tight text-[#0B0B0B] sm:text-3xl"
          >
            {BUSINESS_IDENTITY.legalName}
          </h2>
          <p className="mt-1.5 max-w-2xl text-sm leading-relaxed text-[#525252]">
            Registered Sri Lankan real estate brokerage, land development, house
            construction, BOQ, and solar engineering company headquartered in
            Kegalle, serving Sabaragamuwa Province and Sri Lanka with clear-deed
            documentation support.
          </p>
        </div>
        <div className="inline-flex shrink-0 items-center gap-2 self-start rounded-full border border-brand-red/30 bg-white px-4 py-2 text-xs font-bold text-brand-red md:self-auto">
          <ShieldCheck className="h-4 w-4 shrink-0" aria-hidden="true" />
          <span>Company Reg. No: {BUSINESS_IDENTITY.regNo}</span>
        </div>
      </div>

      <dl
        className={`mt-6 grid grid-cols-1 gap-4 ${
          compact ? "sm:grid-cols-2 lg:grid-cols-4" : "sm:grid-cols-2 lg:grid-cols-3"
        }`}
      >
        <div className="rounded-2xl border border-black/10 bg-white p-4">
          <dt className="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-[#525252]">
            <MapPin className="h-3.5 w-3.5 text-brand-red" aria-hidden="true" />
            <span>Head Office Address</span>
          </dt>
          <dd className="mt-2 text-sm font-medium leading-snug text-[#0B0B0B]">
            {BUSINESS_IDENTITY.address.full}
          </dd>
        </div>

        <div className="rounded-2xl border border-black/10 bg-white p-4">
          <dt className="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-[#525252]">
            <MessageCircle
              className="h-3.5 w-3.5 text-emerald-600"
              aria-hidden="true"
            />
            <span>Primary Hotline &amp; WhatsApp</span>
          </dt>
          <dd className="mt-2 space-y-1 text-sm">
            <a
              href={BUSINESS_IDENTITY.primaryPhone.telHref}
              className="block font-bold text-[#0B0B0B] hover:text-brand-red"
            >
              {BUSINESS_IDENTITY.primaryPhone.display}
            </a>
            <a
              href={BUSINESS_IDENTITY.primaryPhone.whatsappHref}
              target="_blank"
              rel="noopener noreferrer"
              className="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 hover:underline"
            >
              <span>Chat on WhatsApp</span>
            </a>
          </dd>
        </div>

        <div className="rounded-2xl border border-black/10 bg-white p-4">
          <dt className="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-[#525252]">
            <Phone className="h-3.5 w-3.5 text-brand-red" aria-hidden="true" />
            <span>Secondary Lines (Call Only)</span>
          </dt>
          <dd className="mt-2 space-y-1 text-sm">
            {BUSINESS_IDENTITY.secondaryPhones.map((phone) => (
              <a
                key={phone.e164}
                href={phone.telHref}
                className="block font-semibold text-[#0B0B0B] hover:text-brand-red"
              >
                {phone.display}
              </a>
            ))}
            <p className="text-[11px] text-[#525252]">
              Voice calls only
            </p>
          </dd>
        </div>

        <div className="rounded-2xl border border-black/10 bg-white p-4">
          <dt className="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-[#525252]">
            <Clock className="h-3.5 w-3.5 text-brand-red" aria-hidden="true" />
            <span>Office Hours</span>
          </dt>
          <dd className="mt-2 space-y-0.5 text-xs font-medium leading-relaxed text-[#0B0B0B]">
            <p>{BUSINESS_IDENTITY.officeHours.weekdays}</p>
            <p>{BUSINESS_IDENTITY.officeHours.saturday}</p>
            <p className="text-[#525252]">{BUSINESS_IDENTITY.officeHours.sunday}</p>
          </dd>
        </div>

        {!compact && (
          <>
            <div className="rounded-2xl border border-black/10 bg-white p-4">
              <dt className="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-[#525252]">
                <Mail className="h-3.5 w-3.5 text-brand-red" aria-hidden="true" />
                <span>Official Email</span>
              </dt>
              <dd className="mt-2 text-sm">
                <a
                  href={`mailto:${BUSINESS_IDENTITY.email}`}
                  className="break-all font-semibold text-[#0B0B0B] hover:text-brand-red"
                >
                  {BUSINESS_IDENTITY.email}
                </a>
              </dd>
            </div>

            <div className="rounded-2xl border border-black/10 bg-white p-4">
              <dt className="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-[#525252]">
                <Building2
                  className="h-3.5 w-3.5 text-brand-red"
                  aria-hidden="true"
                />
                <span>Service Areas &amp; Support</span>
              </dt>
              <dd className="mt-2 text-xs leading-relaxed text-[#333333]">
                Kegalle, Sabaragamuwa Province &amp; islandwide Sri Lanka.
                Clear-title screening, legal deed guidance, BOQ construction &amp;
                CEB/LECO solar.
              </dd>
            </div>
          </>
        )}
      </dl>

      {compact && (
        <div className="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-black/10 pt-4 text-xs text-[#525252]">
          <p>
            <strong>Email:</strong>{" "}
            <a
              href={`mailto:${BUSINESS_IDENTITY.email}`}
              className="font-semibold text-[#0B0B0B] hover:text-brand-red"
            >
              {BUSINESS_IDENTITY.email}
            </a>{" "}
            &bull; <strong>Coverage:</strong> Kegalle, Sabaragamuwa &amp; Sri
            Lanka &bull; <strong>Legal Support:</strong> Clear-title &amp; deed
            verification
          </p>
          <div className="flex items-center gap-4">
            <Link
              href="/about"
              className="font-bold text-[#0B0B0B] hover:text-brand-red"
            >
              About Us &rarr;
            </Link>
            <Link
              href="/contact"
              className="font-bold text-brand-red hover:underline"
            >
              Full Contact Details &rarr;
            </Link>
          </div>
        </div>
      )}
    </section>
  );
}
