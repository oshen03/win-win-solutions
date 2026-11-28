"use client";

import Image from "next/image";
import Link from "next/link";
import { usePathname } from "next/navigation";
import { useEffect, useState } from "react";
import { Menu, MessageCircle, Phone, X } from "lucide-react";

const NAV_LINKS = [
  { href: "/", label: "Home" },
  { href: "/properties", label: "Properties" },
  { href: "/projects", label: "Land Projects" },
  { href: "/services", label: "Services" },
  { href: "/sell-property", label: "Sell Property" },
  { href: "/calculators", label: "Calculators" },
  { href: "/portal", label: "Customer Portal" },
];

export function SiteHeader() {
  const pathname = usePathname();
  const [mobileOpen, setMobileOpen] = useState(false);
  const [scrolled, setScrolled] = useState(false);

  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 32);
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
    if (href.startsWith("/#")) return false;
    return pathname === href || pathname.startsWith(`${href}/`);
  };

  return (
    <>
      <header
        className={`fixed inset-x-0 top-0 z-50 border-b transition-all duration-300 ${
          scrolled
            ? "border-line bg-canvas/95 py-3 shadow-lg backdrop-blur-xl"
            : "border-white/5 bg-canvas/80 py-4 backdrop-blur-md"
        }`}
      >
        <div className="mx-auto flex max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
          <Link
            href="/"
            className="flex items-center gap-3 focus-visible:outline-none"
          >
            <div className="relative h-11 w-11 shrink-0 overflow-hidden rounded-xl bg-white p-1 shadow-md">
              <Image
                src="/img/win%20win%20solutions-white-bg.jpg"
                alt="Win Win Solutions"
                fill
                sizes="44px"
                className="object-contain p-0.5"
                priority
              />
            </div>
            <div className="flex flex-col leading-none">
              <span className="font-heading text-lg font-black tracking-tight text-white">
                WIN WIN
              </span>
              <span className="mt-1 font-heading text-[11px] font-extrabold tracking-[0.22em] text-brand-red">
                SOLUTIONS
              </span>
            </div>
          </Link>

          <nav
            aria-label="Primary navigation"
            className="hidden items-center gap-1 lg:flex"
          >
            {NAV_LINKS.map((item) => {
              const active = isActive(item.href);
              return (
                <Link
                  key={item.href}
                  href={item.href}
                  className={`rounded-lg px-3.5 py-2 text-sm font-semibold transition-colors ${
                    active
                      ? "bg-brand-red/10 text-brand-red"
                      : "text-ink-secondary hover:bg-white/5 hover:text-white"
                  }`}
                >
                  {item.label}
                </Link>
              );
            })}
          </nav>

          <div className="hidden items-center gap-3 lg:flex">
            <a
              href="tel:+94777328472"
              className="inline-flex items-center gap-2 rounded-lg border border-line bg-canvas-elevated/80 px-3.5 py-2 text-xs font-bold text-ink-primary transition hover:border-brand-gold/60 hover:text-brand-gold"
            >
              <Phone className="h-3.5 w-3.5 text-brand-gold" />
              <span>077 732 8472</span>
            </a>
            <a
              href="https://wa.me/94742586690"
              target="_blank"
              rel="noopener noreferrer"
              className="btn-crimson px-4 py-2 text-xs"
            >
              <MessageCircle className="h-3.5 w-3.5" />
              <span>WhatsApp Us</span>
            </a>
          </div>

          <button
            type="button"
            onClick={() => setMobileOpen(true)}
            aria-label="Open navigation menu"
            aria-expanded={mobileOpen}
            className="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-line bg-canvas-elevated text-ink-primary transition hover:border-brand-red hover:text-brand-red lg:hidden"
          >
            <Menu className="h-5 w-5" />
          </button>
        </div>
      </header>

      {/* Mobile Drawer Overlay */}
      {mobileOpen && (
        <div
          className="fixed inset-0 z-50 bg-black/70 backdrop-blur-sm lg:hidden"
          onClick={() => setMobileOpen(false)}
          aria-hidden="true"
        />
      )}

      {/* Mobile Slide-Over Menu Sheet */}
      <aside
        aria-label="Mobile navigation"
        className={`fixed inset-y-0 right-0 z-50 flex w-72 flex-col border-l border-line bg-canvas-surface p-6 shadow-2xl transition-transform duration-300 lg:hidden ${
          mobileOpen ? "translate-x-0" : "translate-x-full"
        }`}
      >
        <div className="flex items-center justify-between border-b border-line pb-4">
          <span className="font-heading text-sm font-extrabold uppercase tracking-wider text-white">
            Navigation
          </span>
          <button
            type="button"
            onClick={() => setMobileOpen(false)}
            aria-label="Close navigation menu"
            className="rounded-lg p-1.5 text-ink-muted transition hover:bg-white/5 hover:text-white"
          >
            <X className="h-5 w-5" />
          </button>
        </div>

        <nav className="mt-6 flex flex-1 flex-col gap-1.5">
          {NAV_LINKS.map((item) => {
            const active = isActive(item.href);
            return (
              <Link
                key={item.href}
                href={item.href}
                onClick={() => setMobileOpen(false)}
                className={`rounded-xl px-4 py-3 text-sm font-semibold transition ${
                  active
                    ? "bg-brand-red/15 text-brand-red"
                    : "text-ink-secondary hover:bg-white/5 hover:text-white"
                }`}
              >
                {item.label}
              </Link>
            );
          })}
        </nav>

        <div className="mt-6 space-y-3 border-t border-line pt-5">
          <a
            href="tel:+94777328472"
            className="flex w-full items-center justify-center gap-2 rounded-lg border border-line bg-canvas-elevated px-4 py-2.5 text-sm font-bold text-ink-primary"
          >
            <Phone className="h-4 w-4 text-brand-gold" />
            <span>Call 077 732 8472</span>
          </a>
          <a
            href="https://wa.me/94742586690"
            target="_blank"
            rel="noopener noreferrer"
            className="btn-crimson w-full"
          >
            <MessageCircle className="h-4 w-4" />
            <span>WhatsApp Consultation</span>
          </a>
        </div>
      </aside>
    </>
  );
}
