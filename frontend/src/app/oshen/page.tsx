import type { Metadata } from "next";
import Image from "next/image";
import Link from "next/link";
import {
  ArrowUpRight,
  Award,
  Building2,
  Facebook,
  Github,
  Globe,
  GraduationCap,
  Instagram,
  Linkedin,
  Mail,
  MessageCircle,
  Phone,
  ShieldCheck,
} from "lucide-react";
import { JsonLd } from "@/components/seo/JsonLd";
import { SITE_URL } from "@/lib/api";

export const metadata: Metadata = {
  title: "Oshen Sathsara Hettiwana | Co-Founder & Director",
  description:
    "Full-Stack Software Engineer and Digital Solutions Specialist in Sri Lanka. Co-Founder & Director at Win Win Solutions Com (Pvt) Ltd and Lead Web Developer at Kegalle Vocational Training Campus (KVTC).",
  keywords: [
    "Oshen Sathsara Hettiwana",
    "Oshen Sathsara",
    "Win Win Solutions Director",
    "Full-Stack Software Engineer Sri Lanka",
    "Lead Web Developer KVTC",
    "kvtcampus.lk developer",
    "oshen.web.lk",
  ],
  alternates: {
    canonical: `${SITE_URL}/oshen`,
  },
  openGraph: {
    type: "profile",
    firstName: "Oshen",
    lastName: "Hettiwana",
    title: "Oshen Sathsara Hettiwana | Co-Founder & Director",
    description:
      "Full-Stack Software Engineer and Digital Solutions Specialist in Sri Lanka. Co-Founder & Director at Win Win Solutions Com (Pvt) Ltd.",
    url: `${SITE_URL}/oshen`,
    images: [
      {
        url: "/img/Oshen%20professional.jpg",
        alt: "Oshen Sathsara Hettiwana",
      },
    ],
  },
  twitter: {
    card: "summary_large_image",
    title: "Oshen Sathsara Hettiwana | Co-Founder & Director",
    description:
      "Co-Founder & Director at Win Win Solutions Com (Pvt) Ltd and Lead Web Developer at KVTC.",
    images: ["/img/Oshen%20professional.jpg"],
  },
};

const CREDENTIALS = [
  {
    period: "2025 · Certified",
    title:
      "Oracle Cloud Infrastructure 2025 Certified AI Foundations Associate",
    detail: "Awarding Body: Oracle University",
    tag: "OCI AI & GenAI Verified",
    icon: "award" as const,
  },
  {
    period: "2025 · Certified",
    title: "Oracle Cloud Infrastructure 2025 Certified Foundations Associate",
    detail: "Awarding Body: Oracle University",
    tag: "Cloud Architecture",
    icon: "award" as const,
  },
  {
    period: "2026 · Undergraduate",
    title: "BSc (Hons) Software Engineering (3rd Year)",
    detail: "Institution: Birmingham City University (UK)",
    tag: "BCU.AC.UK",
    icon: "education" as const,
  },
  {
    period: "2026 · Level 5",
    title: "Professional Higher Diploma in Software Engineering",
    detail:
      "Awarding Body: Skills & Education Group Awards (UK) · Regulated by Ofqual, CCEA, Qualification Wales · Delivery: Java Institute for Advanced Technology · Certificate No: 11846409-01-6K1K",
    tag: "Ofqual Regulated",
    icon: "education" as const,
  },
];

const CORE_FOCUS = [
  "Laravel",
  "Next.js",
  "Java",
  "React Native",
  "ERP Platforms",
  "UI/UX Design",
  "Cloud & OCI",
  "Technical SEO",
];

const SOCIAL_LINKS = [
  {
    label: "LinkedIn",
    href: "https://www.linkedin.com/in/oshen-sathsara03/",
    icon: Linkedin,
    external: true,
  },
  {
    label: "GitHub",
    href: "https://github.com/oshen03",
    icon: Github,
    external: true,
  },
  {
    label: "Instagram",
    href: "https://www.instagram.com/oshen.sathsara.03/",
    icon: Instagram,
    external: true,
  },
  {
    label: "Facebook",
    href: "https://web.facebook.com/oshen.sathsara.03",
    icon: Facebook,
    external: true,
  },
  {
    label: "WhatsApp",
    href: "https://wa.me/94774486310",
    icon: MessageCircle,
    external: true,
  },
  {
    label: "Email",
    href: "mailto:connect.oshen@gmail.com",
    icon: Mail,
    external: false,
  },
];

const personSchema: Record<string, unknown> = {
  "@context": "https://schema.org",
  "@type": "Person",
  name: "Oshen Sathsara Hettiwana",
  jobTitle: "Co-Founder & Director",
  worksFor: [
    {
      "@type": "Organization",
      name: "Win Win Solutions Com (Pvt) Ltd",
      url: "https://winwinsolutions.lk",
    },
    {
      "@type": "Organization",
      name: "Kegalle Vocational Training Campus (KVTC)",
      url: "https://kvtcampus.lk",
    },
  ],
  image: `${SITE_URL}/img/Oshen%20professional.jpg`,
  url: `${SITE_URL}/oshen`,
  email: "mailto:connect.oshen@gmail.com",
  telephone: "+94774486310",
  address: {
    "@type": "PostalAddress",
    addressLocality: "Kegalle",
    addressCountry: "LK",
  },
  sameAs: [
    "https://oshen.web.lk/",
    "https://kvtcampus.lk/developer",
    "https://www.linkedin.com/in/oshen-sathsara03/",
    "https://github.com/oshen03",
    "https://www.instagram.com/oshen.sathsara.03/",
    "https://web.facebook.com/oshen.sathsara.03",
  ],
};

export default function OshenProfilePage() {
  return (
    <div className="bg-white text-[#0B0B0B]">
      <JsonLd data={personSchema} />

      {/* ===================== SECTION 1: PROFILE, PORTRAITS & EDITORIAL BIO ===================== */}
      <section className="border-b border-black/10 bg-white py-12 sm:py-16 lg:py-20">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 items-start gap-10 lg:grid-cols-12 lg:gap-12">
            {/* Visual Column: Professional portrait as the large primary image, followed by Personal & Studio */}
            <div className="lg:col-span-5">
              <div className="relative aspect-[3/4] w-full overflow-hidden rounded-3xl border border-black/10 bg-[#F6F6F5] shadow-sm">
                <Image
                  src="/img/Oshen professional.jpg"
                  alt="Oshen Sathsara Hettiwana — Director Portrait"
                  fill
                  sizes="(min-width: 1024px) 42vw, 100vw"
                  className="object-cover object-top"
                  priority
                />
              </div>

              <div className="mt-4 grid grid-cols-2 gap-4">
                <div className="relative aspect-[4/5] overflow-hidden rounded-2xl border border-black/10 bg-[#F6F6F5]">
                  <Image
                    src="/img/Oshen personal.jpeg"
                    alt="Oshen Sathsara Hettiwana — Personal Portrait"
                    fill
                    sizes="(min-width: 1024px) 20vw, 50vw"
                    className="object-cover object-top"
                  />
                </div>
                <div className="relative aspect-[4/5] overflow-hidden rounded-2xl border border-black/10 bg-[#F6F6F5]">
                  <Image
                    src="/img/oshen-sathsara-hettiwana.jpg"
                    alt="Oshen Sathsara Hettiwana — Studio Headshot"
                    fill
                    sizes="(min-width: 1024px) 20vw, 50vw"
                    className="object-cover object-top"
                  />
                </div>
              </div>
            </div>

            {/* Editorial Bio Column */}
            <div className="lg:col-span-7 lg:pt-2">
              <span className="editorial-eyebrow">
                Co-Founder &amp; Director &bull; Win Win Solutions Com (Pvt) Ltd
              </span>

              <h1 className="mt-4 font-heading text-4xl font-extrabold leading-[1.06] tracking-tight text-[#0B0B0B] sm:text-5xl lg:text-6xl">
                Oshen Sathsara{" "}
                <span className="font-serif text-[1.08em] font-normal italic tracking-normal">
                  Hettiwana
                </span>
              </h1>

              <p className="mt-3 text-sm font-medium text-[#525252] sm:text-base">
                Full-Stack Software Engineer &amp; Digital Solutions Specialist
                &bull; Lead Web Developer,{" "}
                <a
                  href="https://kvtcampus.lk/developer"
                  target="_blank"
                  rel="noopener noreferrer"
                  className="font-semibold text-brand-red hover:underline"
                >
                  KVTC
                </a>
              </p>

              <blockquote className="mt-8 border-l-2 border-brand-red pl-5 font-heading text-xl font-extrabold leading-snug tracking-tight text-[#0B0B0B] sm:text-2xl lg:text-[1.75rem]">
                &ldquo;Software is not merely code written in isolation. It is
                the operational skeleton of scalable modern business.&rdquo;
              </blockquote>

              <div className="mt-7 space-y-4 text-sm leading-relaxed text-[#525252] sm:text-[15px]">
                <p className="text-[#0B0B0B]">
                  Full-Stack Software Engineer and Digital Solutions Specialist
                  in Sri Lanka, passionate about engineering scalable web
                  applications, ERP platforms, and institutional management
                  systems. As Lead Web Developer at{" "}
                  <strong className="font-semibold text-[#0B0B0B]">
                    Kegalle Vocational Training Campus (KVTC)
                  </strong>{" "}
                  and Co-Founder &amp; Director at{" "}
                  <strong className="font-semibold text-[#0B0B0B]">
                    Win Win Solutions Com (Pvt) Ltd
                  </strong>
                  , Oshen Sathsara Hettiwana architected the{" "}
                  <a
                    href="https://kvtcampus.lk/developer"
                    target="_blank"
                    rel="noopener noreferrer"
                    className="font-semibold text-brand-red hover:underline"
                  >
                    kvtcampus.lk
                  </a>{" "}
                  digital ecosystem&mdash;combining modern full-stack
                  development (Laravel, Next.js, Java, React Native), UI/UX
                  design, cloud infrastructure, and technical SEO.
                </p>

                <div className="grid grid-cols-1 gap-5 pt-2 sm:grid-cols-2">
                  <p>
                    Operating at the intersection of technical architecture and
                    business leadership, he engineers integrated systems that
                    streamline real estate, operations, and institutional
                    workflows&mdash;favoring clean Laravel frameworks,
                    enterprise Java systems, normalized relational databases,
                    and cloud infrastructure.
                  </p>
                  <p>
                    In parallel with backend engineering, he directs visual
                    systems, conversion-focused web platforms, and AI-assisted
                    automation&mdash;combining user psychology, layout
                    hierarchy, and acquisition metrics to build durable digital
                    assets that scale with business growth.
                  </p>
                </div>
              </div>

              <div className="mt-7 flex flex-wrap gap-2">
                {CORE_FOCUS.map((item) => (
                  <span
                    key={item}
                    className="rounded-full border border-black/10 bg-[#F6F6F5] px-3.5 py-1.5 text-xs font-semibold text-[#0B0B0B]"
                  >
                    {item}
                  </span>
                ))}
              </div>

              <div className="mt-8 flex flex-wrap items-center gap-3">
                <a
                  href="https://oshen.web.lk/"
                  target="_blank"
                  rel="noopener noreferrer"
                  className="btn-pill-red"
                >
                  <Globe className="h-4 w-4" />
                  <span>Visit Personal Portfolio</span>
                  <ArrowUpRight className="h-4 w-4" />
                </a>
                <a
                  href="https://wa.me/94774486310"
                  target="_blank"
                  rel="noopener noreferrer"
                  className="btn-pill-dark"
                >
                  <MessageCircle className="h-4 w-4" />
                  <span>Chat on WhatsApp</span>
                </a>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* ===================== SECTION 2: CREDENTIALS, EDUCATION & CONTACT ===================== */}
      <section className="bg-[#F6F6F5] py-14 sm:py-16 lg:py-20">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-12">
            {/* Certifications & Education */}
            <div className="lg:col-span-7">
              <div className="flex flex-wrap items-end justify-between gap-3">
                <div>
                  <span className="editorial-eyebrow">
                    Certifications &amp; Education
                  </span>
                  <h2 className="mt-3 font-heading text-2xl font-extrabold tracking-tight text-[#0B0B0B] sm:text-3xl">
                    Officially Validated{" "}
                    <span className="font-serif text-[1.1em] font-normal italic">
                      Records
                    </span>
                  </h2>
                </div>
                <span className="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-[0.14em] text-[#525252]">
                  <ShieldCheck className="h-4 w-4 text-brand-red" />
                  Verified Credentials
                </span>
              </div>

              <div className="mt-7 divide-y divide-black/10 border-y border-black/10">
                {CREDENTIALS.map((cred) => {
                  const Icon = cred.icon === "award" ? Award : GraduationCap;
                  return (
                    <div
                      key={cred.title}
                      className="grid grid-cols-1 gap-3 py-5 sm:grid-cols-12 sm:items-start sm:gap-4"
                    >
                      <div className="flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.12em] text-[#525252] sm:col-span-3 sm:pt-0.5">
                        <Icon className="h-4 w-4 shrink-0 text-brand-red" />
                        <span>{cred.period}</span>
                      </div>

                      <div className="sm:col-span-6">
                        <h3 className="font-heading text-sm font-extrabold leading-snug text-[#0B0B0B] sm:text-base">
                          {cred.title}
                        </h3>
                        <p className="mt-1 text-xs leading-relaxed text-[#525252]">
                          {cred.detail}
                        </p>
                      </div>

                      <div className="sm:col-span-3 sm:text-right">
                        <span className="inline-flex items-center rounded-full border border-black/10 bg-white px-3 py-1 text-[11px] font-bold uppercase tracking-[0.06em] text-[#0B0B0B]">
                          {cred.tag}
                        </span>
                      </div>
                    </div>
                  );
                })}
              </div>
            </div>

            {/* Direct Contact & Social Channels */}
            <div className="lg:col-span-5">
              <div className="rounded-3xl border border-black/10 bg-white p-6 shadow-sm sm:p-8">
                <span className="editorial-eyebrow">Direct Connect</span>
                <h2 className="mt-3 font-heading text-2xl font-extrabold tracking-tight text-[#0B0B0B]">
                  Get in{" "}
                  <span className="font-serif text-[1.1em] font-normal italic">
                    Touch
                  </span>
                </h2>

                <div className="mt-5 flex items-center justify-between gap-3 rounded-2xl border border-brand-red/20 bg-brand-red/[0.04] p-4">
                  <div className="flex min-w-0 items-center gap-3">
                    <div className="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-red/10 text-brand-red">
                      <Building2 className="h-5 w-5" />
                    </div>
                    <div className="min-w-0">
                      <p className="text-[10px] font-bold uppercase tracking-[0.16em] text-brand-red">
                        Co-Founder &amp; Director
                      </p>
                      <p className="truncate font-heading text-sm font-extrabold text-[#0B0B0B]">
                        Win Win Solutions Com (Pvt) Ltd
                      </p>
                    </div>
                  </div>
                  <Link
                    href="/"
                    className="inline-flex shrink-0 items-center gap-1 rounded-full border border-black/15 bg-white px-3 py-1.5 text-xs font-semibold text-[#0B0B0B] transition hover:border-brand-red hover:text-brand-red"
                  >
                    <span>Website</span>
                    <ArrowUpRight className="h-3.5 w-3.5" />
                  </Link>
                </div>

                <ul className="mt-6 space-y-3.5 border-b border-black/10 pb-6">
                  <li>
                    <a
                      href="mailto:connect.oshen@gmail.com"
                      className="group flex items-center gap-3.5 transition"
                    >
                      <span className="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-black/10 bg-[#F6F6F5] text-brand-red transition group-hover:border-brand-red/40 group-hover:bg-brand-red/5">
                        <Mail className="h-4 w-4" />
                      </span>
                      <span className="min-w-0">
                        <span className="block text-[10px] font-bold uppercase tracking-[0.16em] text-[#525252]">
                          Email
                        </span>
                        <span className="block truncate text-sm font-bold text-[#0B0B0B] group-hover:text-brand-red">
                          connect.oshen@gmail.com
                        </span>
                      </span>
                    </a>
                  </li>
                  <li>
                    <a
                      href="https://wa.me/94774486310"
                      target="_blank"
                      rel="noopener noreferrer"
                      className="group flex items-center gap-3.5 transition"
                    >
                      <span className="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-black/10 bg-[#F6F6F5] text-brand-red transition group-hover:border-brand-red/40 group-hover:bg-brand-red/5">
                        <Phone className="h-4 w-4" />
                      </span>
                      <span>
                        <span className="block text-[10px] font-bold uppercase tracking-[0.16em] text-[#525252]">
                          WhatsApp / Phone
                        </span>
                        <span className="block text-sm font-bold text-[#0B0B0B] group-hover:text-brand-red">
                          +94 77 448 6310
                        </span>
                      </span>
                    </a>
                  </li>
                  <li>
                    <a
                      href="https://oshen.web.lk/"
                      target="_blank"
                      rel="noopener noreferrer"
                      className="group flex items-center gap-3.5 transition"
                    >
                      <span className="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-black/10 bg-[#F6F6F5] text-brand-red transition group-hover:border-brand-red/40 group-hover:bg-brand-red/5">
                        <Globe className="h-4 w-4" />
                      </span>
                      <span>
                        <span className="block text-[10px] font-bold uppercase tracking-[0.16em] text-[#525252]">
                          Personal Portfolio
                        </span>
                        <span className="block text-sm font-bold text-[#0B0B0B] group-hover:text-brand-red">
                          oshen.web.lk
                        </span>
                      </span>
                    </a>
                  </li>
                </ul>

                <div className="mt-6">
                  <p className="text-[11px] font-bold uppercase tracking-[0.18em] text-[#525252]">
                    Connect on Social Media
                  </p>
                  <div className="mt-3.5 flex flex-wrap gap-2">
                    {SOCIAL_LINKS.map((social) => {
                      const Icon = social.icon;
                      return (
                        <a
                          key={social.label}
                          href={social.href}
                          target={social.external ? "_blank" : undefined}
                          rel={
                            social.external ? "noopener noreferrer" : undefined
                          }
                          className="inline-flex items-center gap-2 rounded-full border border-black/15 bg-[#F6F6F5] px-4 py-2 text-xs font-semibold text-[#0B0B0B] transition hover:-translate-y-0.5 hover:border-[#0B0B0B] hover:bg-[#0B0B0B] hover:text-white"
                        >
                          <Icon className="h-3.5 w-3.5" />
                          <span>{social.label}</span>
                        </a>
                      );
                    })}
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
  );
}
