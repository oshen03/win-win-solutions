import Image from "next/image";
import Link from "next/link";
import { Building2, Mail, MapPin, MessageCircle, Phone, ShieldCheck } from "lucide-react";

export function SiteFooter() {
  const year = new Date().getFullYear();

  return (
    <footer
      id="contact"
      className="relative mt-20 border-t border-line bg-[#03050a] pt-16 pb-10"
    >
      <div
        aria-hidden="true"
        className="absolute inset-x-0 top-0 h-0.5 bg-gradient-to-r from-transparent via-brand-red/60 to-transparent"
      />

      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div className="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-4">
          {/* Brand Column */}
          <div className="space-y-4">
            <div className="inline-flex items-center gap-3">
              <div className="relative h-12 w-12 overflow-hidden rounded-xl bg-white p-1 shadow">
                <Image
                  src="/img/win%20win%20solutions-white-bg.jpg"
                  alt="Win Win Solutions (Pvt) Ltd"
                  fill
                  sizes="48px"
                  className="object-contain p-0.5"
                />
              </div>
              <div>
                <p className="font-heading text-base font-black text-white">
                  WIN WIN SOLUTIONS
                </p>
                <p className="text-[11px] font-bold tracking-[0.2em] text-brand-red">
                  (PVT) LTD
                </p>
              </div>
            </div>

            <p className="text-sm leading-relaxed text-ink-muted">
              Sri Lanka&apos;s trusted enterprise real estate brokering network,
              land development project management ERP, and full-scale
              construction partner.
            </p>

            <div className="inline-flex items-center gap-2 rounded-lg border border-brand-red/30 bg-brand-red/10 px-3 py-1.5 text-xs font-bold text-brand-red">
              <ShieldCheck className="h-4 w-4" />
              <span>Reg. No: PV 00357665</span>
            </div>
          </div>

          {/* Quick Links */}
          <div>
            <h3 className="font-heading text-sm font-bold uppercase tracking-wider text-white">
              Quick Links
            </h3>
            <ul className="mt-4 space-y-2.5 text-sm text-ink-muted">
              <li>
                <Link href="/" className="transition hover:text-brand-red">
                  Home
                </Link>
              </li>
              <li>
                <Link
                  href="/properties"
                  className="transition hover:text-brand-red"
                >
                  Verified Properties For Sale
                </Link>
              </li>
              <li>
                <Link
                  href="/projects"
                  className="transition hover:text-brand-red"
                >
                  Land Development Projects
                </Link>
              </li>
              <li>
                <Link href="/sell-property" className="transition hover:text-brand-red">
                  Sell / List Your Property
                </Link>
              </li>
              <li>
                <Link href="/calculators" className="transition hover:text-brand-red">
                  Stamp Duty &amp; EP Calculators
                </Link>
              </li>
              <li>
                <Link href="/portal" className="transition hover:text-brand-red">
                  Customer Self-Service Portal
                </Link>
              </li>
              <li>
                <Link href="/oshen" className="transition hover:text-brand-red">
                  Director Profile
                </Link>
              </li>
            </ul>
          </div>

          {/* Services */}
          <div>
            <h3 className="font-heading text-sm font-bold uppercase tracking-wider text-white">
              Core Services
            </h3>
            <ul className="mt-4 space-y-2.5 text-sm text-ink-muted">
              <li>
                <Link
                  href="/services/real-estate-brokerage"
                  className="transition hover:text-brand-red"
                >
                  Real Estate &amp; Land Brokering
                </Link>
              </li>
              <li>
                <Link
                  href="/services/residential-construction"
                  className="transition hover:text-brand-red"
                >
                  Residential Construction &amp; BOQ
                </Link>
              </li>
              <li>
                <Link
                  href="/services/solar-engineering"
                  className="transition hover:text-brand-red"
                >
                  Solar Energy &amp; Civil Engineering
                </Link>
              </li>
              <li>
                <Link
                  href="/services/digital-solutions"
                  className="transition hover:text-brand-red"
                >
                  Web &amp; Digital Growth Systems
                </Link>
              </li>
            </ul>
          </div>

          {/* Contact & Head Office */}
          <div>
            <h3 className="font-heading text-sm font-bold uppercase tracking-wider text-white">
              Head Office &amp; Contact
            </h3>
            <ul className="mt-4 space-y-3 text-sm text-ink-muted">
              <li className="flex items-start gap-2.5">
                <MapPin className="mt-0.5 h-4 w-4 shrink-0 text-brand-red" />
                <span>
                  NO 08, Jubilee Shopping Mall, Kandy Road, Kegalle 71000, Sri
                  Lanka
                </span>
              </li>
              <li className="flex items-center gap-2.5">
                <Phone className="h-4 w-4 shrink-0 text-brand-gold" />
                <a
                  href="tel:+94777328472"
                  className="transition hover:text-white"
                >
                  077 732 8472
                </a>
                <span className="text-line">/</span>
                <a
                  href="tel:+94742586690"
                  className="transition hover:text-white"
                >
                  +94 74 258 6690
                </a>
              </li>
              <li className="flex items-center gap-2.5">
                <MessageCircle className="h-4 w-4 shrink-0 text-emerald-400" />
                <a
                  href="https://wa.me/94742586690"
                  target="_blank"
                  rel="noopener noreferrer"
                  className="transition hover:text-emerald-400"
                >
                  WhatsApp Direct Desk
                </a>
              </li>
              <li className="flex items-center gap-2.5">
                <Mail className="h-4 w-4 shrink-0 text-brand-red" />
                <a
                  href="mailto:info@winwinsolutions.lk"
                  className="transition hover:text-white"
                >
                  info@winwinsolutions.lk
                </a>
              </li>
              <li className="flex items-center gap-2.5 text-xs text-ink-muted">
                <Building2 className="h-3.5 w-3.5 shrink-0 text-ink-muted" />
                <span>Branches: Kegalle &bull; Kandy &bull; Kurunegala &bull; Colombo</span>
              </li>
            </ul>
          </div>
        </div>

        <div className="mt-12 flex flex-col items-center justify-between gap-4 border-t border-line/60 pt-6 text-xs text-ink-muted sm:flex-row">
          <p>
            &copy; {year} Win Win Solutions (Pvt) Ltd. All rights reserved.
          </p>
          <div className="flex items-center gap-5">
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
