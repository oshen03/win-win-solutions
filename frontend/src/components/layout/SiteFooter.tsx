import Image from "next/image";
import Link from "next/link";
import { Mail, MapPin, MessageCircle, Phone, ShieldCheck } from "lucide-react";

export function SiteFooter() {
  const year = new Date().getFullYear();

  return (
    <footer
      id="contact"
      className="relative overflow-hidden bg-[#0B0B0B] pt-16 text-white sm:pt-20"
    >
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div className="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-12">
          {/* Brand Column */}
          <div className="space-y-5 lg:col-span-4">
            <div className="inline-flex items-center gap-3.5">
              {/* White badge preserves exact black + #CB2C2D red brand mark */}
              <div className="inline-flex shrink-0 items-center justify-center rounded-xl bg-white p-2 shadow-sm">
                <Image
                  src="/images/brand/winwin-logo.png"
                  alt="Win Win Solutions (Pvt) Ltd"
                  width={56}
                  height={46}
                  className="h-10 w-auto object-contain"
                />
              </div>
              <div>
                <p className="font-heading text-base font-black tracking-tight text-white">
                  WIN WIN SOLUTIONS
                </p>
                <p className="mt-0.5 text-[11px] font-bold tracking-[0.2em] text-brand-red">
                  (PVT) LTD
                </p>
              </div>
            </div>

            <p className="max-w-sm text-sm leading-relaxed text-neutral-400">
              Sri Lanka&apos;s trusted partner for verified land sales, real
              estate brokering, residential construction, solar engineering, and
              clear-deed governance.
            </p>

            <div className="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3.5 py-1.5 text-xs font-medium text-neutral-200">
              <ShieldCheck className="h-3.5 w-3.5 text-brand-red" />
              <span>Reg. No: PV 00357665</span>
            </div>
          </div>

          {/* Navigation */}
          <div className="lg:col-span-2">
            <p className="text-[11px] font-bold uppercase tracking-[0.18em] text-neutral-500">
              Navigation
            </p>
            <ul className="mt-4 space-y-2.5 text-sm text-neutral-300">
              <li>
                <Link href="/" className="transition hover:text-white">
                  Home
                </Link>
              </li>
              <li>
                <Link href="/properties" className="transition hover:text-white">
                  Properties
                </Link>
              </li>
              <li>
                <Link href="/services" className="transition hover:text-white">
                  Services
                </Link>
              </li>
              <li>
                <Link href="/oshen" className="transition hover:text-white">
                  Leadership
                </Link>
              </li>
            </ul>
          </div>

          {/* Services & Client Tools */}
          <div className="lg:col-span-3">
            <p className="text-[11px] font-bold uppercase tracking-[0.18em] text-neutral-500">
              Client Tools
            </p>
            <ul className="mt-4 space-y-2.5 text-sm text-neutral-300">
              <li>
                <Link href="/portal" className="transition hover:text-white">
                  Customer Portal
                </Link>
              </li>
              <li>
                <Link href="/calculators" className="transition hover:text-white">
                  Stamp Duty &amp; EP Calculators
                </Link>
              </li>
              <li>
                <Link
                  href="/sell-property"
                  className="transition hover:text-white"
                >
                  Submit a Property Inquiry
                </Link>
              </li>
              <li>
                <Link
                  href="/services/residential-construction"
                  className="transition hover:text-white"
                >
                  Construction &amp; Architecture
                </Link>
              </li>
              <li>
                <Link
                  href="/services/solar-engineering"
                  className="transition hover:text-white"
                >
                  Solar &amp; Engineering
                </Link>
              </li>
            </ul>
          </div>

          {/* Contact & Head Office */}
          <div className="lg:col-span-3">
            <p className="text-[11px] font-bold uppercase tracking-[0.18em] text-neutral-500">
              Head Office &amp; Contact
            </p>
            <ul className="mt-4 space-y-3 text-sm text-neutral-300">
              <li className="flex items-start gap-2.5">
                <MapPin className="mt-0.5 h-4 w-4 shrink-0 text-brand-red" />
                <span className="leading-snug text-neutral-300">
                  NO 08, Jubilee Shopping Mall, Kandy Road, Kegalle 71000, Sri
                  Lanka
                </span>
              </li>
              <li className="flex items-center gap-2.5">
                <Phone className="h-4 w-4 shrink-0 text-brand-red" />
                <a
                  href="tel:+94701504210"
                  className="font-medium text-white transition hover:text-brand-red"
                >
                  Call: 070 150 4210
                </a>
              </li>
              <li className="flex items-center gap-2.5">
                <MessageCircle className="h-4 w-4 shrink-0 text-emerald-400" />
                <a
                  href="https://wa.me/94742586690"
                  target="_blank"
                  rel="noopener noreferrer"
                  className="font-medium text-white transition hover:text-emerald-400"
                >
                  WhatsApp: 074 258 6690
                </a>
              </li>
              <li className="flex items-center gap-2.5">
                <Mail className="h-4 w-4 shrink-0 text-brand-red" />
                <a
                  href="mailto:winwinsolutions.services@gmail.com"
                  className="break-all transition hover:text-white"
                >
                  winwinsolutions.services@gmail.com
                </a>
              </li>
            </ul>

            <p className="mt-4 text-xs text-neutral-500">
              Kegalle &bull; Kandy &bull; Kurunegala &bull; Colombo
            </p>
          </div>
        </div>

        {/* Oversized Editorial Bottom Wordmark (Reference Style) */}
        <div className="relative mt-14 px-2 py-4 sm:mt-20 sm:px-6 sm:py-6">
          <span
            aria-hidden="true"
            className="pointer-events-none absolute left-0 top-0 h-5 w-5 border-l border-t border-white/25"
          />
          <span
            aria-hidden="true"
            className="pointer-events-none absolute right-0 top-0 h-5 w-5 border-r border-t border-white/25"
          />
          <span
            aria-hidden="true"
            className="pointer-events-none absolute bottom-0 left-0 h-5 w-5 border-b border-l border-white/25"
          />
          <span
            aria-hidden="true"
            className="pointer-events-none absolute bottom-0 right-0 h-5 w-5 border-b border-r border-white/25"
          />
          <div aria-hidden="true" className="select-none text-center">
            <p className="font-heading text-[clamp(3.2rem,14.5vw,11.5rem)] font-black leading-[0.86] tracking-[-0.04em] text-white">
              WIN WIN
            </p>
            <div className="mt-3 flex items-center justify-center gap-3 sm:mt-5 sm:gap-5">
              <span className="h-[2px] w-8 rounded-full bg-white sm:h-[3px] sm:w-20 lg:w-28" />
              <span className="font-heading text-[clamp(0.85rem,3.4vw,2.6rem)] font-bold leading-none tracking-[0.36em] text-brand-red pl-[0.36em]">
                SOLUTIONS
              </span>
              <span className="h-[2px] w-8 rounded-full bg-white sm:h-[3px] sm:w-20 lg:w-28" />
            </div>
          </div>
        </div>

        {/* Legal & Social Bar */}
        <div className="mt-6 flex flex-col items-center justify-between gap-4 border-t border-white/10 py-6 text-xs text-neutral-500 sm:flex-row">
          <div className="flex flex-wrap items-center justify-center gap-x-4 gap-y-1 sm:justify-start">
            <p>
              &copy; {year} Win Win Solutions Com (Pvt) Ltd. All rights
              reserved.
            </p>
            <Link
              href="/privacy-policy"
              className="font-medium text-neutral-300 underline decoration-white/25 underline-offset-4 transition hover:text-white hover:decoration-white"
            >
              Privacy Policy
            </Link>
          </div>
          <div className="flex items-center gap-5 text-neutral-400">
            <a
              href="https://web.facebook.com/winwinsolutions.lk"
              target="_blank"
              rel="noopener noreferrer"
              className="transition hover:text-white"
            >
              Facebook
            </a>
            <a
              href="https://www.instagram.com/winwinsolutions.lk/"
              target="_blank"
              rel="noopener noreferrer"
              className="transition hover:text-white"
            >
              Instagram
            </a>
            <a
              href="https://www.linkedin.com/company/win-win-solutions-lk"
              target="_blank"
              rel="noopener noreferrer"
              className="transition hover:text-white"
            >
              LinkedIn
            </a>
          </div>
        </div>
      </div>
    </footer>
  );
}
