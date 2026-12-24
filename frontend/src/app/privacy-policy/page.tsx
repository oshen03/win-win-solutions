import type { Metadata } from "next";
import Link from "next/link";
import {
  ArrowLeft,
  Building2,
  Mail,
  MapPin,
  MessageCircle,
  Phone,
  ShieldCheck,
} from "lucide-react";
import {
  BRANCH_OFFICE_ADDRESS,
  CALL_PHONE_DISPLAY,
  CALL_PHONE_HREF,
  COMPANY_LEGAL_NAME,
  COMPANY_REG_NO,
  PRIVACY_CONTROLLER_EMAIL,
  PRIVACY_POLICY_EFFECTIVE_DATE,
  PRIVACY_POLICY_VERSION,
  REGISTERED_OFFICE_ADDRESS,
  WEBSITE_CANONICAL_ORIGIN,
  WHATSAPP_DISPLAY,
  WHATSAPP_URL,
} from "@/lib/privacy";

export const metadata: Metadata = {
  title: "Privacy Policy",
  description:
    "How Win Win Solutions Com (Pvt) Ltd (PV 00357665) collects, uses, secures, retains, and protects personal data under Sri Lanka's Personal Data Protection Act, No. 9 of 2022 (as amended in 2025).",
  alternates: {
    canonical: `${WEBSITE_CANONICAL_ORIGIN}/privacy-policy`,
  },
  openGraph: {
    type: "article",
    siteName: "Win Win Solutions",
    title: "Privacy Policy | Win Win Solutions",
    description:
      "Data protection disclosures under Sri Lanka's Personal Data Protection Act, No. 9 of 2022 (as amended in 2025).",
    url: `${WEBSITE_CANONICAL_ORIGIN}/privacy-policy`,
  },
  twitter: {
    card: "summary",
    title: "Privacy Policy | Win Win Solutions",
    description:
      "Data protection disclosures for Win Win Solutions Com (Pvt) Ltd.",
  },
};

const TOC_ITEMS = [
  { id: "who-we-are", label: "1. Who We Are (Data Controller)" },
  { id: "regulatory-scope", label: "2. Regulatory Framework" },
  { id: "data-we-collect", label: "3. Data We Collect & Lawful Basis" },
  { id: "children-sensitive", label: "4. Children & Sensitive Data" },
  { id: "cross-border", label: "5. Sharing & Cross-Border Transfers" },
  { id: "cookies-storage", label: "6. Cookies & Browser Storage" },
  { id: "retention", label: "7. Data Retention Schedule" },
  { id: "security-breaches", label: "8. Security & Breach Response" },
  { id: "your-rights", label: "9. Your Rights & Marketing Opt-Out" },
  { id: "updates", label: "10. Policy Updates & Effective Date" },
];

const COLLECTION_TABLE = [
  {
    source: "Property Inquiries & Site Visits",
    data: "Full name, phone number, optional email, budget/offer, preferred property, message notes.",
    basis: "Pre-contract steps / Contract (PDPA Schedule I); optional Consent for marketing updates.",
    requirement:
      "Name and phone are mandatory; without them we cannot respond or schedule a site inspection.",
  },
  {
    source: "Land Project Lot Reservation Inquiries",
    data: "Full name, phone number, optional email, selected lot, budget, notes.",
    basis: "Pre-contract steps / Contract; optional Consent for marketing updates.",
    requirement:
      "Name and phone are mandatory to hold an inquiry or follow up on lot availability.",
  },
  {
    source: "Seller Property Submissions (/sell-property)",
    data: "Owner name, phone, optional email, property title, location, extent, deed type, asking price, notes, and optional property photos.",
    basis: "Pre-contract steps / Contract (verification & representation); Legal obligation if a sale proceeds.",
    requirement:
      "Core owner and property details are mandatory; omitting them prevents listing review.",
  },
  {
    source: "Construction, Solar, Engineering & Digital Quotes",
    data: "Full name, phone, optional email, district, site address, project scope, estimated budget, notes.",
    basis: "Pre-contract steps / Contract (preparing BOQ or technical quotation); optional Consent for marketing.",
    requirement:
      "Name, phone, and service category are mandatory to prepare an itemized quotation.",
  },
  {
    source: "Housing Loan Document Preparation & Property Transactions",
    data: "Deed/survey details, transaction records, and—only when contractually or legally required—NIC/passport copies or financial documents.",
    basis: "Contract performance & Legal obligation (AML/KYC under Financial Transactions Reporting Act).",
    requirement:
      "Mandatory where required by law, notary, or lending institution. We do not accept public deposits.",
  },
  {
    source: "Property-Related Legal Advisory",
    data: "Contact details, deed references, title search records, and relevant transaction correspondence.",
    basis: "Contract performance, Legal obligation, and Legitimate interests (protecting legal rights).",
    requirement: "Required to evaluate title status or coordinate with licensed attorneys/notaries.",
  },
  {
    source: "Customer Portal Accounts (/portal)",
    data: "NIC/passport number or email, hashed password, login timestamp, reservations, receipts, site logs.",
    basis: "Contract performance (providing existing customers secure self-service access).",
    requirement:
      "Mandatory for portal sign-in; existing customers may alternatively request statements from our office.",
  },
  {
    source: "Optional Direct Marketing Updates",
    data: "Name, phone, email, and recorded opt-in/withdrawal timestamps.",
    basis: "Explicit Consent (freely given, unchecked by default, never blocks form submission).",
    requirement: "Strictly optional. You can withdraw consent free of charge at any time.",
  },
];

const RETENTION_TABLE = [
  {
    category: "General Inquiries & Unconverted Quotes",
    period: "Up to 12–24 months from last interaction",
    criteria: "Retained to follow up on inquiries unless an active project or contract begins.",
  },
  {
    category: "Active Customer, Project & Construction Records",
    period: "Duration of contract + applicable statutory limitation periods",
    criteria: "Needed for warranty, snagging, deed handover, dispute resolution, and service records.",
  },
  {
    category: "AML/KYC, Tax, Accounting & Statutory Records",
    period: "6–10 years as required by law",
    criteria: "Retained under the Companies Act No. 7 of 2007 and Financial Transactions Reporting Act No. 6 of 2006.",
  },
  {
    category: "Privacy Consent & Withdrawal Audit Logs",
    period: "Duration of processing + statutory accountability period",
    criteria: "Demonstrates compliance with PDPA Schedule III accountability and withdrawal requests.",
  },
  {
    category: "Customer Portal Session Token",
    period: "Cleared on logout or browser tab session close",
    criteria: "Stored only in browser sessionStorage (wws_portal_token) for authenticated access.",
  },
];

export default function PrivacyPolicyPage() {
  return (
    <div className="bg-white py-10 text-[#0B0B0B] sm:py-16 print:py-4">
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div className="mb-6 print:hidden">
          <Link
            href="/"
            className="inline-flex items-center gap-1.5 text-xs font-semibold text-[#525252] transition hover:text-brand-red"
          >
            <ArrowLeft className="h-3.5 w-3.5" />
            <span>Back to Home</span>
          </Link>
        </div>

        {/* Hero / Header */}
        <header className="max-w-4xl border-b border-black/10 pb-8 sm:pb-10">
          <span className="editorial-eyebrow">Legal &amp; Data Protection</span>
          <h1 className="mt-4 font-heading text-3xl font-extrabold tracking-tight text-[#0B0B0B] sm:text-5xl">
            Privacy{" "}
            <span className="font-serif text-[1.12em] font-normal italic">
              Policy
            </span>
          </h1>
          <p className="mt-4 max-w-3xl text-sm leading-relaxed text-[#525252] sm:text-base">
            This notice explains how{" "}
            <strong className="font-semibold text-[#0B0B0B]">
              {COMPANY_LEGAL_NAME}
            </strong>{" "}
            ({COMPANY_REG_NO}) collects, uses, shares, secures, and retains
            personal data through{" "}
            <a
              href={WEBSITE_CANONICAL_ORIGIN}
              className="font-medium text-[#0B0B0B] underline underline-offset-2 hover:text-brand-red"
            >
              winwinsolutions.lk
            </a>{" "}
            and our office operations, aligned with Sri Lanka&apos;s Personal
            Data Protection Act, No. 9 of 2022 (as amended in 2025).
          </p>

          <div className="mt-6 flex flex-wrap gap-2.5 text-xs">
            <span className="inline-flex items-center gap-1.5 rounded-full border border-black/10 bg-[#F6F6F5] px-3.5 py-1.5 font-semibold text-[#0B0B0B]">
              <ShieldCheck className="h-3.5 w-3.5 text-brand-red" />
              Policy Version: {PRIVACY_POLICY_VERSION}
            </span>
            <span className="inline-flex items-center rounded-full border border-black/10 bg-[#F6F6F5] px-3.5 py-1.5 font-medium text-[#525252]">
              Effective Date: {PRIVACY_POLICY_EFFECTIVE_DATE}
            </span>
          </div>
        </header>

        <div className="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-12">
          {/* Desktop Sticky Table of Contents */}
          <aside className="lg:col-span-3 print:hidden">
            <nav
              aria-label="Privacy policy table of contents"
              className="rounded-2xl border border-black/10 bg-[#F6F6F5] p-5 lg:sticky lg:top-28"
            >
              <p className="text-[11px] font-bold uppercase tracking-[0.18em] text-[#525252]">
                On This Page
              </p>
              <ul className="mt-3 space-y-2 text-xs">
                {TOC_ITEMS.map((item) => (
                  <li key={item.id}>
                    <a
                      href={`#${item.id}`}
                      className="block rounded-lg px-2 py-1 text-[#525252] transition hover:bg-white hover:text-brand-red"
                    >
                      {item.label}
                    </a>
                  </li>
                ))}
              </ul>
            </nav>
          </aside>

          {/* Main Policy Body */}
          <article className="space-y-10 text-sm leading-relaxed text-[#3A3A3A] lg:col-span-9">
            {/* 1. Who We Are */}
            <section id="who-we-are" className="scroll-mt-28 space-y-4">
              <h2 className="font-heading text-2xl font-extrabold text-[#0B0B0B]">
                1. Who We Are{" "}
                <span className="font-serif text-[1.08em] font-normal italic text-brand-red">
                  (Data Controller)
                </span>
              </h2>
              <p>
                The data controller responsible for your personal data is{" "}
                <strong className="font-semibold text-[#0B0B0B]">
                  {COMPANY_LEGAL_NAME}
                </strong>
                , a Private Limited Company incorporated on{" "}
                <strong>4 March 2026</strong> under the Companies Act, No. 7 of
                2007 (Registration No. <strong>{COMPANY_REG_NO}</strong>).
              </p>

              <div className="grid grid-cols-1 gap-4 rounded-2xl border border-black/10 bg-[#F6F6F5] p-5 sm:grid-cols-2">
                <div className="space-y-2.5">
                  <p className="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#0B0B0B]">
                    <Building2 className="h-4 w-4 text-brand-red" />
                    Registered Office
                  </p>
                  <p className="text-sm text-[#3A3A3A]">
                    {REGISTERED_OFFICE_ADDRESS}
                  </p>
                </div>
                <div className="space-y-2.5">
                  <p className="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#0B0B0B]">
                    <MapPin className="h-4 w-4 text-brand-red" />
                    Customer / Branch Office
                  </p>
                  <p className="text-sm text-[#3A3A3A]">
                    {BRANCH_OFFICE_ADDRESS}
                  </p>
                </div>
                <div className="space-y-2 border-t border-black/10 pt-3 sm:col-span-2 sm:flex sm:flex-wrap sm:items-center sm:gap-6 sm:space-y-0">
                  <a
                    href={`mailto:${PRIVACY_CONTROLLER_EMAIL}`}
                    className="inline-flex items-center gap-2 font-medium text-[#0B0B0B] hover:text-brand-red"
                  >
                    <Mail className="h-4 w-4 text-brand-red" />
                    <span>{PRIVACY_CONTROLLER_EMAIL}</span>
                  </a>
                  <a
                    href={CALL_PHONE_HREF}
                    className="inline-flex items-center gap-2 font-medium text-[#0B0B0B] hover:text-brand-red"
                  >
                    <Phone className="h-4 w-4 text-brand-red" />
                    <span>Call Only: {CALL_PHONE_DISPLAY}</span>
                  </a>
                  <a
                    href={WHATSAPP_URL}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="inline-flex items-center gap-2 font-medium text-[#0B0B0B] hover:text-brand-red"
                  >
                    <MessageCircle className="h-4 w-4 text-brand-red" />
                    <span>WhatsApp Only: {WHATSAPP_DISPLAY}</span>
                  </a>
                </div>
                <p className="text-xs text-[#525252] sm:col-span-2">
                  For privacy inquiries, please use the subject line{" "}
                  <strong>&ldquo;Attention: Privacy &amp; Data Protection&rdquo;</strong>.
                  Our official email account is accessed strictly by authorized
                  office staff.
                </p>
              </div>

              <div className="rounded-2xl border border-black/10 bg-white p-5">
                <h3 className="font-heading text-base font-bold text-[#0B0B0B]">
                  Business Scope &amp; Non-Deposit Notice
                </h3>
                <p className="mt-2">
                  In accordance with our Articles of Association, our operations
                  cover: real estate sales and property brokering; house and
                  building construction, planning, design, and estimation;
                  property development, maintenance, and repair; solar panel
                  installation and maintenance; engineering services (power and
                  water lines, road construction); web development and
                  advertising; preparation of documents for property and housing
                  loans; and property-related legal advisory.
                </p>
                <p className="mt-2 font-medium text-[#0B0B0B]">
                  Please note: {COMPANY_LEGAL_NAME} does <strong>not</strong>{" "}
                  accept public deposits and is not a licensed bank or finance
                  company.
                </p>
              </div>
            </section>

            {/* 2. Regulatory Framework */}
            <section id="regulatory-scope" className="scroll-mt-28 space-y-3">
              <h2 className="font-heading text-2xl font-extrabold text-[#0B0B0B]">
                2. Regulatory Framework
              </h2>
              <p>
                Our privacy governance is guided by the{" "}
                <strong>
                  Personal Data Protection Act, No. 9 of 2022 (PDPA)
                </strong>{" "}
                as amended by the{" "}
                <strong>
                  Personal Data Protection (Amendment) Act, No. 22 of 2025
                </strong>{" "}
                (certificate endorsed 30 October 2025):
              </p>
              <ul className="list-disc space-y-1.5 pl-5">
                <li>
                  <strong>Gazette Extraordinary No. 2498/16 (22 July 2026):</strong>{" "}
                  Sections 2–3, Part I (Sections 4–12: lawful processing, privacy
                  notice, security, and Data Protection Management Programme),
                  and Part III (Sections 20–26: controller/processor obligations,
                  DPO rules, breach provisions, and cross-border transfers)
                  commence on <strong>1 January 2027</strong>.
                </li>
                <li>
                  <strong>
                    Cross-Border Data Flows Directives No. 1 of 2026 (18 December
                    2026):
                  </strong>{" "}
                  Governs overseas processing and transfers under amended Section
                  26 of the PDPA.
                </li>
                <li>
                  <strong>Pending PDPA Parts:</strong> Part II (data subject
                  rights, Sections 13–19), Part IV (solicited/marketing messages
                  and opt-out, Section 27), and Part VII (administrative
                  penalties up to LKR 10 million per non-compliance, doubled for
                  repeat breaches) await further Gazette commencement orders. We
                  voluntarily honor these rights and opt-out standards ahead of
                  commencement.
                </li>
                <li>
                  <strong>Related Sri Lankan Legislation:</strong> Financial
                  Transactions Reporting Act, No. 6 of 2006 (AML/KYC and
                  statutory record keeping), Computer Crimes Act, No. 24 of 2007,
                  Electronic Transactions Act, No. 19 of 2006, and Companies Act,
                  No. 7 of 2007.
                </li>
              </ul>
            </section>

            {/* 3. Data We Collect */}
            <section id="data-we-collect" className="scroll-mt-28 space-y-4">
              <h2 className="font-heading text-2xl font-extrabold text-[#0B0B0B]">
                3. Data We Collect, Purpose &amp;{" "}
                <span className="font-serif text-[1.08em] font-normal italic text-brand-red">
                  Lawful Basis
                </span>
              </h2>
              <p>
                We collect only personal data relevant to the service you
                request. We do not rely on consent where contract performance,
                legal obligations, or legitimate interests are the appropriate
                lawful basis under PDPA Schedule I.
              </p>

              <div className="overflow-x-auto rounded-2xl border border-black/10">
                <table className="w-full min-w-[680px] border-collapse text-left text-xs">
                  <thead className="bg-[#F6F6F5] text-[#0B0B0B]">
                    <tr>
                      <th className="border-b border-black/10 px-4 py-3 font-bold">
                        Collection Point / Service
                      </th>
                      <th className="border-b border-black/10 px-4 py-3 font-bold">
                        Data Categories
                      </th>
                      <th className="border-b border-black/10 px-4 py-3 font-bold">
                        PDPA Schedule I Basis
                      </th>
                      <th className="border-b border-black/10 px-4 py-3 font-bold">
                        Mandatory / Consequence if Omitted
                      </th>
                    </tr>
                  </thead>
                  <tbody className="divide-y divide-black/10 bg-white">
                    {COLLECTION_TABLE.map((row) => (
                      <tr key={row.source} className="align-top">
                        <td className="px-4 py-3 font-semibold text-[#0B0B0B]">
                          {row.source}
                        </td>
                        <td className="px-4 py-3 text-[#3A3A3A]">{row.data}</td>
                        <td className="px-4 py-3 text-[#3A3A3A]">{row.basis}</td>
                        <td className="px-4 py-3 text-[#525252]">
                          {row.requirement}
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            </section>

            {/* 4. Children & Special Category Data */}
            <section id="children-sensitive" className="scroll-mt-28 space-y-3">
              <h2 className="font-heading text-2xl font-extrabold text-[#0B0B0B]">
                4. Children &amp; Special Category Data
              </h2>
              <p>
                Our website and services are intended for adults aged{" "}
                <strong>16 years and older</strong>. Under the PDPA, personal
                data relating to a child under 16 is treated as special category
                data and requires verifiable consent from a parent or legal
                guardian before processing. Please do not submit information
                about anyone under 16 through our public forms.
              </p>
              <p>
                National Identity Card (NIC), passport, deed, and financial
                documents are collected only when legally or contractually
                necessary for property transactions, customer portal
                verification, or housing loan document preparation, and access is
                strictly restricted. Please do not submit third-party personal
                ID documents without lawful authority.
              </p>
            </section>

            {/* 5. Sharing & Cross-Border Transfers */}
            <section id="cross-border" className="scroll-mt-28 space-y-4">
              <h2 className="font-heading text-2xl font-extrabold text-[#0B0B0B]">
                5. Who We Share Data With &amp;{" "}
                <span className="font-serif text-[1.08em] font-normal italic text-brand-red">
                  Cross-Border Transfers
                </span>
              </h2>
              <p>
                We do <strong>not</strong> sell or rent personal data. Depending
                on the service you engage, we share limited necessary data with:
              </p>
              <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div className="rounded-2xl border border-black/10 bg-[#F6F6F5] p-4">
                  <h3 className="font-heading text-sm font-bold text-[#0B0B0B]">
                    Local Professional &amp; Service Partners (Sri Lanka)
                  </h3>
                  <ul className="mt-2 list-disc space-y-1 pl-4 text-xs text-[#3A3A3A]">
                    <li>Notaries public and attorneys-at-law (deed transfers &amp; title verification).</li>
                    <li>Licensed banks and financial institutions (only on your instruction for housing/property loan documentation).</li>
                    <li>Licensed surveyors, engineers, architects, and solar installation subcontractors.</li>
                    <li>
                      Local Sri Lankan SMS gateways (only when automated SMS alerts are enabled in production, e.g., Notify.lk, Text.lk, or Dialog eSMS).
                    </li>
                  </ul>
                </div>

                <div className="rounded-2xl border border-black/10 bg-white p-4">
                  <h3 className="font-heading text-sm font-bold text-[#0B0B0B]">
                    Overseas / International Processors
                  </h3>
                  <ul className="mt-2 list-disc space-y-1 pl-4 text-xs text-[#3A3A3A]">
                    <li>
                      <strong>Google LLC (Gmail):</strong> Receives and stores incoming office and customer emails sent to{" "}
                      <span className="font-medium text-[#0B0B0B]">
                        {PRIVACY_CONTROLLER_EMAIL}
                      </span>
                      .
                    </li>
                    <li>
                      <strong>Meta Platforms (WhatsApp):</strong> Processes chat messages and attachments when you choose to contact us on{" "}
                      <span className="font-medium text-[#0B0B0B]">
                        {WHATSAPP_DISPLAY}
                      </span>
                      .
                    </li>
                    <li>
                      <strong>Cloud Hosting &amp; Configured SMTP/Email Providers:</strong>{" "}
                      Web hosting infrastructure and any transactional SMTP/email service configured in production may operate outside Sri Lanka.
                    </li>
                  </ul>
                </div>
              </div>
              <p>
                Cross-border processing is conducted in accordance with{" "}
                <strong>amended Section 26 of the PDPA</strong> and the{" "}
                <strong>
                  DPA Cross-Border Data Flows Directives No. 1 of 2026
                </strong>{" "}
                (18 December 2026), taking into account contractual safeguards,
                security protections, and user-initiated communication channels
                such as email and WhatsApp.
              </p>
            </section>

            {/* 6. Cookies & Browser Storage */}
            <section id="cookies-storage" className="scroll-mt-28 space-y-3">
              <h2 className="font-heading text-2xl font-extrabold text-[#0B0B0B]">
                6. Cookies &amp; Browser Storage
              </h2>
              <p>
                Our website currently uses <strong>only strictly necessary</strong>{" "}
                session and security mechanisms:
              </p>
              <ul className="list-disc space-y-1.5 pl-5">
                <li>
                  <strong>Customer Portal Session Storage:</strong> When you sign
                  in to <code>/portal</code>, an access token is stored in your
                  browser&apos;s <code>sessionStorage</code> under{" "}
                  <code>wws_portal_token</code> and removed when you log out or
                  close the tab.
                </li>
                <li>
                  <strong>Backend Session &amp; CSRF Cookies:</strong> Our Laravel
                  application sets encrypted session and CSRF-protection cookies
                  necessary for authenticated administrative and API security.
                </li>
                <li>
                  <strong>No Non-Essential Tracking Active:</strong> We do{" "}
                  <strong>not</strong> currently run Google Analytics, Meta Pixel,
                  advertising trackers, or third-party session-replay scripts. If
                  optional analytics or marketing cookies are introduced in the
                  future, this Policy will be updated and prior opt-in consent
                  will be requested.
                </li>
              </ul>
            </section>

            {/* 7. Data Retention */}
            <section id="retention" className="scroll-mt-28 space-y-4">
              <h2 className="font-heading text-2xl font-extrabold text-[#0B0B0B]">
                7. Data Retention Schedule
              </h2>
              <p>
                We keep personal data only for as long as necessary for the
                purposes described above or to comply with Sri Lankan statutory
                obligations:
              </p>
              <div className="overflow-x-auto rounded-2xl border border-black/10">
                <table className="w-full min-w-[560px] border-collapse text-left text-xs">
                  <thead className="bg-[#F6F6F5] text-[#0B0B0B]">
                    <tr>
                      <th className="border-b border-black/10 px-4 py-3 font-bold">
                        Record Category
                      </th>
                      <th className="border-b border-black/10 px-4 py-3 font-bold">
                        Typical Retention Period
                      </th>
                      <th className="border-b border-black/10 px-4 py-3 font-bold">
                        Criteria / Basis
                      </th>
                    </tr>
                  </thead>
                  <tbody className="divide-y divide-black/10 bg-white">
                    {RETENTION_TABLE.map((row) => (
                      <tr key={row.category} className="align-top">
                        <td className="px-4 py-3 font-semibold text-[#0B0B0B]">
                          {row.category}
                        </td>
                        <td className="px-4 py-3 text-[#3A3A3A]">{row.period}</td>
                        <td className="px-4 py-3 text-[#525252]">
                          {row.criteria}
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            </section>

            {/* 8. Security & Breach Response */}
            <section id="security-breaches" className="scroll-mt-28 space-y-3">
              <h2 className="font-heading text-2xl font-extrabold text-[#0B0B0B]">
                8. Data Security &amp; Breach Response
              </h2>
              <p>
                We apply technical and organizational safeguards designed to
                protect personal data against unauthorized access, loss, or
                misuse:
              </p>
              <ul className="list-disc space-y-1.5 pl-5">
                <li>HTTPS encryption for data transmitted between your browser and our servers.</li>
                <li>Role-Based Access Control (RBAC) across our internal Filament admin portal and audit logging of sensitive record changes.</li>
                <li>Cryptographic password hashing for Customer Portal and staff accounts.</li>
                <li>Protected backups, server-side secrets management, and API rate limiting on public forms and login endpoints.</li>
                <li>
                  Multi-factor authentication (2-Step Verification) and restricted
                  authorized-staff access on our official Gmail account (
                  <strong>{PRIVACY_CONTROLLER_EMAIL}</strong>).
                </li>
              </ul>
              <p>
                We maintain internal incident-logging procedures to investigate
                suspected personal data breaches. Where a breach is likely to
                pose a risk to individuals, we aim to notify the Data Protection
                Authority of Sri Lanka (guided by the DPA&apos;s
                consultation-draft <strong>72-hour</strong> notification
                benchmark) and affected individuals where required.
              </p>
            </section>

            {/* 9. Your Rights & Marketing Opt-Out */}
            <section id="your-rights" className="scroll-mt-28 space-y-4">
              <h2 className="font-heading text-2xl font-extrabold text-[#0B0B0B]">
                9. Your Rights &amp; How to{" "}
                <span className="font-serif text-[1.08em] font-normal italic text-brand-red">
                  Exercise Them
                </span>
              </h2>
              <p>
                Consistent with the PDPA (including Part II and Part IV, which
                await further Gazette commencement orders and are honored
                voluntarily by us ahead of enforcement), you may request to:
              </p>
              <ul className="list-disc space-y-1.5 pl-5">
                <li>
                  <strong>Access</strong> the personal data we hold about you.
                </li>
                <li>
                  <strong>Rectify</strong> inaccurate or incomplete personal data.
                </li>
                <li>
                  <strong>Erase</strong> personal data, subject to mandatory
                  statutory retention (e.g., tax, Companies Act, AML/KYC, or
                  active legal claims).
                </li>
                <li>
                  <strong>Withdraw consent</strong> free of charge at any time
                  (withdrawal does not affect prior lawful processing).
                </li>
                <li>
                  <strong>Object</strong> to certain processing, including direct
                  marketing, and request review of any automated decision-making
                  if applicable.
                </li>
              </ul>

              <div className="rounded-2xl border border-black/10 bg-[#F6F6F5] p-5 space-y-2">
                <h3 className="font-heading text-sm font-bold text-[#0B0B0B]">
                  Free Marketing &amp; WhatsApp Opt-Out
                </h3>
                <p className="text-xs leading-relaxed text-[#3A3A3A]">
                  To stop receiving promotional emails, SMS messages, or WhatsApp
                  updates at any time and free of charge, email{" "}
                  <a
                    href={`mailto:${PRIVACY_CONTROLLER_EMAIL}?subject=Marketing%20Opt-Out`}
                    className="font-semibold text-[#0B0B0B] underline hover:text-brand-red"
                  >
                    {PRIVACY_CONTROLLER_EMAIL}
                  </a>{" "}
                  with subject &ldquo;Marketing Opt-Out&rdquo;, or reply{" "}
                  <strong>STOP</strong> on WhatsApp ({WHATSAPP_DISPLAY}).
                </p>
                <p className="text-xs leading-relaxed text-[#3A3A3A]">
                  <strong>Response Timeline &amp; Verification:</strong> We may
                  request reasonable verification of your identity before
                  disclosing or deleting records. We aim to respond within{" "}
                  <strong>1 month</strong> (extendable by up to{" "}
                  <strong>2 further months</strong> for complex requests, as
                  provided under the 2025 Amendment).
                </p>
              </div>

              <div className="rounded-2xl border border-black/10 bg-white p-5">
                <h3 className="font-heading text-sm font-bold text-[#0B0B0B]">
                  Complaints to the Regulator
                </h3>
                <p className="mt-1.5 text-xs leading-relaxed text-[#3A3A3A]">
                  If you are unsatisfied with how we handle your personal data or
                  a rights request, you may contact the{" "}
                  <strong>Data Protection Authority of Sri Lanka (DPA)</strong>:
                  Website:{" "}
                  <a
                    href="https://www.dpa.gov.lk"
                    target="_blank"
                    rel="noopener noreferrer"
                    className="font-semibold text-[#0B0B0B] underline hover:text-brand-red"
                  >
                    https://www.dpa.gov.lk
                  </a>{" "}
                  &bull; Email:{" "}
                  <a
                    href="mailto:info@dpa.gov.lk"
                    className="font-semibold text-[#0B0B0B] underline hover:text-brand-red"
                  >
                    info@dpa.gov.lk
                  </a>
                  .
                </p>
              </div>
            </section>

            {/* 10. Updates */}
            <section id="updates" className="scroll-mt-28 space-y-3">
              <h2 className="font-heading text-2xl font-extrabold text-[#0B0B0B]">
                10. Policy Updates &amp; Effective Date
              </h2>
              <p>
                This is Privacy Policy version{" "}
                <strong>{PRIVACY_POLICY_VERSION}</strong>, effective{" "}
                <strong>{PRIVACY_POLICY_EFFECTIVE_DATE}</strong>. Any material
                changes will be published on this page with an updated version
                identifier and effective date.
              </p>
              <p className="border-t border-black/10 pt-4 text-xs italic text-[#737373]">
                Prepared ahead of the 1 January 2027 PDPA commencement date;
                subject to periodic legal review as additional Gazette orders and
                DPA directives are issued.
              </p>
            </section>
          </article>
        </div>
      </div>
    </div>
  );
}
