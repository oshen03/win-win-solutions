"use client";

import Image from "next/image";
import Link from "next/link";
import { usePathname } from "next/navigation";
import { useEffect, useState } from "react";
import { ArrowUpRight, Menu, MessageCircle, Phone, X } from "lucide-react";
import { BUSINESS_IDENTITY } from "@/lib/seo";

const NAV_LINKS = [
  { href: "/", label: "Home" },
  { href: "/properties", label: "Properties" },
  { href: "/locations", label: "Locations" },
  { href: "/services", label: "Services" },
  { href: "/guides", label: "Guides" },
  { href: "/about", label: "About" },
];

const MOBILE_UTILITY_LINKS = [
  { href: "/sell-your-land", label: "Sell Your Land" },
  { href: "/faq", label: "FAQs" },
  { href: "/contact", label: "Contact & Office Hours" },
  { href: "/calculators", label: "Stamp Duty & EP Calculators" },
  { href: "/portal", label: "Customer Portal" },
];

export function SiteHeader() {
  const pathname = usePathname();
  const isHome = pathname === "/";
  const [mobileOpen, setMobileOpen] = useState(false);
  const [scrolled, setScrolled] = useState(false);

  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 36);
    onScroll();
    window.addEventListener("scroll", onScroll, { passive: true });
    return () => window.removeEventListener("scroll", onScroll);
  }, []);

  useEffect(() => {
    setMobileOpen(false);
  }, [pathname]);

  useEffect(() => {
    if (!mobileOpen) return;
    const prevOverflow = document.body.style.overflow;
    document.body.style.overflow = "hidden";
    return () => {
      document.body.style.overflow = prevOverflow;
    };
  }, [mobileOpen]);

  const isActive = (href: string): boolean => {
    if (href === "/") return pathname === "/";
    return pathname === href || pathname.startsWith(`${href}/`);
  };

  const useSolidBar = !isHome || scrolled;

  return (
    <>
      <header
        className={`fixed inset-x-0 top-0 z-50 transition-all duration-300 ${
          useSolidBar
            ? "border-b border-black/10 bg-white/95 py-3 shadow-sm backdrop-blur-xl"
            : "bg-transparent py-4 lg:py-5"
        }`}
      >
        <div className="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
          <Link
            href="/"
            aria-label="Win Win Solutions — Home"
            className={`inline-flex shrink-0 items-center gap-2.5 rounded-full transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-red ${
              useSolidBar
                ? "py-0.5 pr-2"
                : "border border-black/10 bg-white/75 px-3 py-1.5 shadow-sm backdrop-blur-md hover:bg-white/90"
            }`}
          >
            <Image
              src="/images/brand/winwin-logo.png"
              alt="Win Win Solutions"
              width={44}
              height={36}
              priority
              className="h-7 w-auto object-contain sm:h-8"
            />
            <span className="flex flex-col leading-none">
              <span className="font-heading text-sm font-black tracking-tight text-[#0B0B0B]">
                WIN WIN
              </span>
              <span className="mt-0.5 font-heading text-[9px] font-bold tracking-[0.22em] text-brand-red">
                SOLUTIONS
              </span>
            </span>
          </Link>

          <nav
            aria-label="Primary navigation"
            className={`hidden items-center gap-1 rounded-full px-1.5 py-1.5 lg:flex ${
              useSolidBar
                ? "border border-black/10 bg-[#F6F6F5]"
                : "border border-black/10 bg-white/70 shadow-sm backdrop-blur-md"
            }`}
          >
            {NAV_LINKS.map((item) => {
              const active = isActive(item.href);
              return (
                <Link
                  key={item.href}
                  href={item.href}
                  className={`inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 text-sm font-medium transition-all ${
                    active
                      ? "bg-[#0B0B0B] text-white shadow-sm"
                      : "text-[#0B0B0B]/80 hover:bg-black/5 hover:text-[#0B0B0B]"
                  }`}
                >
                  {active && (
                    <span
                      aria-hidden="true"
                      className="h-1.5 w-1.5 rounded-full bg-brand-red"
                    />
                  )}
                  <span>{item.label}</span>
                </Link>
              );
            })}
          </nav>

          <div className="hidden items-center gap-2 lg:flex">
            <Link
              href="/sell-your-land"
              className="rounded-full border border-black/15 bg-white/85 px-4 py-2 text-xs font-semibold text-[#0B0B0B] shadow-sm backdrop-blur transition hover:border-brand-red hover:text-brand-red"
            >
              Sell Land
            </Link>
            <Link
              href="/contact"
              className="inline-flex items-center gap-1.5 rounded-full bg-brand-red px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-brand-redDark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-red focus-visible:ring-offset-2"
            >
              <span>Contact</span>
              <ArrowUpRight className="h-4 w-4" />
            </Link>
          </div>

          <button
            type="button"
            onClick={() => setMobileOpen(true)}
            aria-label="Open navigation menu"
            aria-expanded={mobileOpen}
            className="inline-flex h-10 w-10 items-center justify-center rounded-full border border-black/15 bg-white/85 text-[#0B0B0B] shadow-sm backdrop-blur-md transition hover:border-brand-red hover:text-brand-red lg:hidden"
          >
            <Menu className="h-5 w-5" />
          </button>
        </div>
      </header>

      {mobileOpen && (
        <div
          className="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm lg:hidden"
          onClick={() => setMobileOpen(false)}
          aria-hidden="true"
        />
      )}

      <aside
        aria-label="Mobile navigation"
        className={`fixed inset-y-0 right-0 z-50 flex w-72 flex-col overflow-y-auto border-l border-black/10 bg-white p-6 text-[#0B0B0B] shadow-2xl transition-transform duration-300 lg:hidden ${
          mobileOpen ? "translate-x-0" : "translate-x-full"
        }`}
      >
        <div className="flex items-center justify-between border-b border-black/10 pb-4">
          <div className="flex items-center gap-2.5">
            <Image
              src="/images/brand/winwin-logo.png"
              alt="Win Win Solutions"
              width={40}
              height={32}
              className="h-7 w-auto object-contain"
            />
            <span className="font-heading text-xs font-extrabold uppercase tracking-wider text-[#0B0B0B]">
              Menu
            </span>
          </div>
          <button
            type="button"
            onClick={() => setMobileOpen(false)}
            aria-label="Close navigation menu"
            className="rounded-full p-1.5 text-[#525252] transition hover:bg-black/5 hover:text-[#0B0B0B]"
          >
            <X className="h-5 w-5" />
          </button>
        </div>

        <nav className="mt-5 flex flex-1 flex-col gap-1">
          {NAV_LINKS.map((item) => {
            const active = isActive(item.href);
            return (
              <Link
                key={item.href}
                href={item.href}
                onClick={() => setMobileOpen(false)}
                className={`rounded-full px-4 py-2.5 text-sm font-medium transition ${
                  active
                    ? "bg-[#0B0B0B] text-white"
                    : "text-[#0B0B0B]/80 hover:bg-[#F6F6F5] hover:text-[#0B0B0B]"
                }`}
              >
                {item.label}
              </Link>
            );
          })}

          <div className="mt-4 border-t border-black/10 pt-4">
            <p className="px-4 text-[10px] font-bold uppercase tracking-[0.2em] text-[#525252]">
              Resources &amp; Tools
            </p>
            <div className="mt-2 flex flex-col gap-1">
              {MOBILE_UTILITY_LINKS.map((item) => (
                <Link
                  key={item.href}
                  href={item.href}
                  onClick={() => setMobileOpen(false)}
                  className="rounded-full px-4 py-2 text-sm text-[#525252] transition hover:bg-[#F6F6F5] hover:text-[#0B0B0B]"
                >
                  {item.label}
                </Link>
              ))}
            </div>
          </div>
        </nav>

        <div className="mt-6 space-y-2 border-t border-black/10 pt-5">
          <a
            href={BUSINESS_IDENTITY.primaryPhone.whatsappHref}
            target="_blank"
            rel="noopener noreferrer"
            className="flex w-full items-center justify-center gap-2 rounded-full bg-[#15803D] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#166534]"
          >
            <MessageCircle className="h-4 w-4" />
            <span>WhatsApp &amp; Hotline: {BUSINESS_IDENTITY.primaryPhone.display}</span>
          </a>
          {BUSINESS_IDENTITY.secondaryPhones.map((phone) => (
            <a
              key={phone.e164}
              href={phone.telHref}
              className="flex w-full items-center justify-center gap-2 rounded-full border border-black/15 bg-[#F6F6F5] px-4 py-2 text-xs font-semibold text-[#0B0B0B] transition hover:border-black/30"
            >
              <Phone className="h-3.5 w-3.5 text-brand-red" />
              <span>Call Only: {phone.display}</span>
            </a>
          ))}
        </div>
      </aside>
    </>
  );
}
