import type { Metadata } from "next";
import Image from "next/image";
import {
  Award,
  Briefcase,
  CheckCircle2,
  Code2,
  ExternalLink,
  GraduationCap,
  Languages,
  Mail,
  MapPin,
  Phone,
} from "lucide-react";
import { JsonLd } from "@/components/seo/JsonLd";
import { SITE_URL } from "@/lib/api";

export const metadata: Metadata = {
  title: "Oshen Sathsara Hettiwana | Software Engineer & Director",
  description:
    "Official portfolio of Oshen Sathsara Hettiwana, Director at Win Win Solutions and Software Engineer from Sri Lanka. Explore technical skills, education, and certifications.",
  keywords: [
    "Oshen Sathsara Hettiwana",
    "Oshen Sathsara",
    "Software Engineer Sri Lanka",
    "Win Win Solutions Director",
    "Full Stack Developer",
    "Web Developer Kegalle",
  ],
  alternates: {
    canonical: `${SITE_URL}/oshen`,
  },
  openGraph: {
    type: "profile",
    firstName: "Oshen",
    lastName: "Hettiwana",
    title: "Oshen Sathsara Hettiwana | Software Engineer & Director",
    description:
      "Official portfolio of Oshen Sathsara Hettiwana, Director at Win Win Solutions and Software Engineer.",
    url: `${SITE_URL}/oshen`,
    images: [
      {
        url: "/img/oshen-sathsara-hettiwana.jpg",
        alt: "Oshen Sathsara Hettiwana",
      },
    ],
  },
};

const SKILL_GROUPS = [
  {
    category: "Programming Languages",
    skills: [
      "Java",
      "JavaScript / TypeScript",
      "PHP",
      "Python",
      "C++",
      "HTML / CSS",
      "MATLAB",
    ],
  },
  {
    category: "Frameworks & Libraries",
    skills: [
      "Next.js",
      "Laravel",
      "React Native",
      "Tailwind CSS",
      "Bootstrap",
      "Java Servlets",
      "Hibernate ORM",
      "Java Swing",
    ],
  },
  {
    category: "Cloud & DevOps",
    skills: [
      "Oracle Cloud Infrastructure (OCI)",
      "Docker",
      "Nginx",
      "GitHub Actions",
      "CI/CD Pipelines",
      "VM Deployment",
    ],
  },
  {
    category: "AI / ML Knowledge",
    skills: [
      "Machine Learning",
      "Deep Learning",
      "NLP",
      "Computer Vision",
      "LLMs",
      "Generative AI",
    ],
  },
  {
    category: "Branding & Digital Marketing",
    skills: [
      "Digital Marketing",
      "Brand Strategy",
      "SEO Optimization",
      "Social Media Management",
    ],
  },
  {
    category: "Tools & Platforms",
    skills: [
      "Git / GitHub",
      "Postman",
      "Microsoft Office",
      "Adobe Photoshop",
      "Adobe Illustrator",
    ],
  },
];

const CERTIFICATIONS = [
  {
    title:
      "Oracle Cloud Infrastructure 2025 Certified AI Foundations Associate",
    issuer: "Oracle",
  },
  {
    title: "Oracle Cloud Infrastructure 2025 Certified Foundations Associate",
    issuer: "Oracle",
  },
  {
    title: "Postman API Fundamentals Student Expert",
    issuer: "Postman",
  },
];

const personSchema: Record<string, unknown> = {
  "@context": "https://schema.org",
  "@type": "Person",
  name: "Oshen Sathsara Hettiwana",
  jobTitle: "Director & Software Engineer",
  worksFor: {
    "@type": "Organization",
    name: "Win Win Solutions",
    url: "https://winwinsolutions.lk",
  },
  image: `${SITE_URL}/img/oshen-sathsara-hettiwana.jpg`,
  url: `${SITE_URL}/oshen`,
  email: "mailto:oshensathsara2003@gmail.com",
  telephone: "+94774486310",
  address: {
    "@type": "PostalAddress",
    addressLocality: "Kegalle",
    addressCountry: "LK",
  },
  sameAs: [
    "https://www.linkedin.com/in/oshen-sathsara03/",
    "https://github.com/oshen03",
    "https://www.instagram.com/oshen.sathsara.03/",
  ],
};

export default function OshenProfilePage() {
  return (
    <>
      <JsonLd data={personSchema} />

      <div className="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
        {/* Hero Profile Banner */}
        <section className="relative overflow-hidden rounded-3xl border border-line bg-canvas-surface p-8 shadow-card sm:p-10">
          <div
            aria-hidden="true"
            className="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-brand-red/15 blur-3xl"
          />

          <div className="relative z-10 flex flex-col items-center gap-8 text-center lg:flex-row lg:text-left">
            <div className="relative h-52 w-52 shrink-0 overflow-hidden rounded-full border-4 border-brand-red shadow-glow">
              <Image
                src="/img/oshen-sathsara-hettiwana.jpg"
                alt="Oshen Sathsara Hettiwana"
                fill
                sizes="208px"
                className="object-cover"
                priority
              />
            </div>

            <div className="flex-1">
              <div className="inline-flex items-center gap-2 rounded-full border border-brand-red/30 bg-brand-red/10 px-4 py-1 text-xs font-semibold text-red-200">
                <span className="h-2 w-2 rounded-full bg-brand-red" />
                <span>Director &amp; Software Engineer</span>
              </div>

              <h1 className="mt-4 font-heading text-3xl font-black text-white sm:text-5xl">
                Oshen Sathsara{" "}
                <span className="gradient-text">Hettiwana</span>
              </h1>

              <p className="mt-4 max-w-2xl text-sm leading-relaxed text-ink-secondary sm:text-base">
                Director at{" "}
                <strong className="text-white">Win Win Solutions</strong> and a
                Software Engineering professional bridging enterprise real
                estate, strategic business growth, branding, digital marketing,
                modern full-stack engineering, cloud infrastructure, and AI/ML
                fundamentals.
              </p>

              <div className="mt-6 flex flex-wrap items-center justify-center gap-3 lg:justify-start">
                <a
                  href="https://github.com/oshen03"
                  target="_blank"
                  rel="noopener noreferrer"
                  className="btn-ghost-dark px-4 py-2 text-xs"
                >
                  <span>GitHub</span>
                  <ExternalLink className="h-3.5 w-3.5" />
                </a>
                <a
                  href="https://www.linkedin.com/in/oshen-sathsara03/"
                  target="_blank"
                  rel="noopener noreferrer"
                  className="btn-ghost-dark px-4 py-2 text-xs"
                >
                  <span>LinkedIn</span>
                  <ExternalLink className="h-3.5 w-3.5" />
                </a>
                <a
                  href="https://www.instagram.com/oshen.sathsara.03/"
                  target="_blank"
                  rel="noopener noreferrer"
                  className="btn-ghost-dark px-4 py-2 text-xs"
                >
                  <span>Instagram</span>
                  <ExternalLink className="h-3.5 w-3.5" />
                </a>
                <a
                  href="mailto:oshensathsara2003@gmail.com"
                  className="btn-crimson px-4 py-2 text-xs"
                >
                  <Mail className="h-3.5 w-3.5" />
                  <span>Email Direct</span>
                </a>
              </div>
            </div>
          </div>
        </section>

        {/* Details 2-Column Layout */}
        <div className="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-12">
          {/* Left Column */}
          <div className="space-y-6 lg:col-span-4">
            <section className="rounded-2xl border border-line bg-canvas-surface p-6 shadow-card">
              <h2 className="flex items-center gap-2 font-heading text-base font-extrabold text-white">
                <Phone className="h-4 w-4 text-brand-red" />
                <span>Contact Details</span>
              </h2>
              <ul className="mt-4 space-y-3 text-sm text-ink-secondary">
                <li>
                  <a
                    href="tel:+94774486310"
                    className="flex items-center gap-2.5 transition hover:text-brand-red"
                  >
                    <Phone className="h-4 w-4 shrink-0 text-brand-gold" />
                    <span>+94 77 448 6310</span>
                  </a>
                </li>
                <li>
                  <a
                    href="mailto:oshensathsara2003@gmail.com"
                    className="flex items-center gap-2.5 break-all transition hover:text-brand-red"
                  >
                    <Mail className="h-4 w-4 shrink-0 text-brand-red" />
                    <span>oshensathsara2003@gmail.com</span>
                  </a>
                </li>
                <li className="flex items-center gap-2.5">
                  <MapPin className="h-4 w-4 shrink-0 text-brand-red" />
                  <span>Kegalle, Sri Lanka</span>
                </li>
              </ul>
            </section>

            <section className="rounded-2xl border border-line bg-canvas-surface p-6 shadow-card">
              <h2 className="flex items-center gap-2 font-heading text-base font-extrabold text-white">
                <GraduationCap className="h-4 w-4 text-brand-red" />
                <span>Education</span>
              </h2>
              <div className="mt-4">
                <h3 className="text-sm font-bold text-white">
                  BSc (Hons) in Software Engineering
                </h3>
                <p className="mt-1 text-xs leading-relaxed text-ink-muted">
                  Birmingham City University &bull; Java Institute for Advanced
                  Technology
                </p>
                <span className="mt-3 inline-block rounded-md border border-brand-red/40 bg-brand-red/10 px-2.5 py-0.5 text-xs font-bold text-brand-red">
                  2022 – 2026
                </span>
              </div>
            </section>

            <section className="rounded-2xl border border-line bg-canvas-surface p-6 shadow-card">
              <h2 className="flex items-center gap-2 font-heading text-base font-extrabold text-white">
                <Briefcase className="h-4 w-4 text-brand-red" />
                <span>Experience</span>
              </h2>
              <div className="mt-4 space-y-4">
                <div>
                  <h3 className="text-sm font-bold text-white">
                    Director — Technology &amp; Operations
                  </h3>
                  <p className="mt-0.5 text-xs text-ink-muted">
                    Win Win Solutions (Pvt) Ltd
                  </p>
                </div>
                <div className="border-t border-line/60 pt-3">
                  <h3 className="text-sm font-bold text-white">
                    IT &amp; Digital Marketing Assistant
                  </h3>
                  <a
                    href="https://kvtcampus.lk"
                    target="_blank"
                    rel="noopener noreferrer"
                    className="mt-0.5 inline-flex items-center gap-1 text-xs font-semibold text-brand-red hover:underline"
                  >
                    <span>Kegalle Vocational Training Campus</span>
                    <ExternalLink className="h-3 w-3" />
                  </a>
                </div>
              </div>
            </section>

            <section className="rounded-2xl border border-line bg-canvas-surface p-6 shadow-card">
              <h2 className="flex items-center gap-2 font-heading text-base font-extrabold text-white">
                <Languages className="h-4 w-4 text-brand-red" />
                <span>Languages</span>
              </h2>
              <ul className="mt-4 space-y-2.5 text-sm text-ink-secondary">
                <li className="flex items-center gap-2">
                  <CheckCircle2 className="h-4 w-4 text-emerald-400" />
                  <span>
                    Sinhala <span className="text-ink-muted">(Native)</span>
                  </span>
                </li>
                <li className="flex items-center gap-2">
                  <CheckCircle2 className="h-4 w-4 text-emerald-400" />
                  <span>
                    English{" "}
                    <span className="text-ink-muted">(Working Proficiency)</span>
                  </span>
                </li>
                <li className="flex items-center gap-2">
                  <CheckCircle2 className="h-4 w-4 text-emerald-400" />
                  <span>
                    Tamil <span className="text-ink-muted">(Basic)</span>
                  </span>
                </li>
              </ul>
            </section>
          </div>

          {/* Right Column */}
          <div className="space-y-6 lg:col-span-8">
            <section className="rounded-2xl border border-line bg-canvas-surface p-6 shadow-card">
              <h2 className="flex items-center gap-2 font-heading text-lg font-extrabold text-white">
                <Code2 className="h-5 w-5 text-brand-red" />
                <span>Verified Technical Skill Stack</span>
              </h2>

              <div className="mt-6 space-y-5">
                {SKILL_GROUPS.map((group) => (
                  <div key={group.category}>
                    <h3 className="text-xs font-bold uppercase tracking-widest text-ink-muted">
                      {group.category}
                    </h3>
                    <div className="mt-2.5 flex flex-wrap gap-2">
                      {group.skills.map((skill) => (
                        <span
                          key={skill}
                          className="rounded-full border border-line bg-canvas px-3.5 py-1.5 text-xs font-medium text-ink-primary transition hover:border-brand-red/70 hover:bg-brand-red/10"
                        >
                          {skill}
                        </span>
                      ))}
                    </div>
                  </div>
                ))}
              </div>
            </section>

            <section className="rounded-2xl border border-line bg-canvas-surface p-6 shadow-card">
              <h2 className="flex items-center gap-2 font-heading text-lg font-extrabold text-white">
                <Award className="h-5 w-5 text-brand-gold" />
                <span>Certifications</span>
              </h2>

              <div className="mt-5 space-y-4">
                {CERTIFICATIONS.map((cert) => (
                  <div
                    key={cert.title}
                    className="flex items-start gap-3.5 rounded-xl border border-line bg-canvas p-4"
                  >
                    <Award className="mt-0.5 h-5 w-5 shrink-0 text-brand-gold" />
                    <div>
                      <h3 className="text-sm font-bold text-white">
                        {cert.title}
                      </h3>
                      <span className="mt-1.5 inline-block rounded-md border border-line bg-canvas-elevated px-2.5 py-0.5 text-[11px] font-semibold text-ink-secondary">
                        {cert.issuer}
                      </span>
                    </div>
                  </div>
                ))}
              </div>
            </section>
          </div>
        </div>
      </div>
    </>
  );
}
