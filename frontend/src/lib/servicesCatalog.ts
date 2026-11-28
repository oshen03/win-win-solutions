import type { ServiceVerticalKey } from "@/types/api";

export interface ServiceVerticalSpec {
  slug: string;
  verticalKey: ServiceVerticalKey;
  title: string;
  tagline: string;
  description: string;
  deliverables: string[];
  scopePlaceholder: string;
}

export const SERVICE_VERTICALS: ServiceVerticalSpec[] = [
  {
    slug: "residential-construction",
    verticalKey: "Residential_Construction",
    title: "Residential Construction & Architecture",
    tagline: "Turnkey Home Construction, Transparent BOQ & Stage-Wise Milestone Billing",
    description:
      "End-to-end architectural planning, itemized Sri Lankan BOQ costing with zero hidden markups, daily site engineer logging, and structured milestone invoicing.",
    deliverables: [
      "Architectural Floor Plans & Council Drawings",
      "Rate-Card Itemized BOQ Quotations (SSCL & VAT Transparent)",
      "Stage-Wise Retention & Milestone Certification",
      "Daily Site Engineer Progress Reports & Photo Tracking",
    ],
    scopePlaceholder: "e.g. 2,200 Sq.ft Two-Storey House in Kandy",
  },
  {
    slug: "land-development",
    verticalKey: "Land_Development_Contract",
    title: "Land Development & Civil Contracting",
    tagline: "Block-Out Subdivisions, Surveying, Demolition, Roadways & Storm Drainage",
    description:
      "Complete land development engineering for estates and commercial plots—from perimeter contour surveying and UDA/Pradeshiya Sabha approvals to ABC gravel/asphalt access roads and retaining walls.",
    deliverables: [
      "Licensed Survey Plans & Block-Out Subdivisions",
      "UDA, Street Line & Local Authority Clearances",
      "Site Clearing, Demolition & Earthworks",
      "Asphalt / Interlock Roads & Reinforced Storm Drains",
    ],
    scopePlaceholder: "e.g. 2-Acre Land Subdivision & Access Road in Kegalle",
  },
  {
    slug: "real-estate-brokerage",
    verticalKey: "Land_Development_Contract",
    title: "Real Estate & Land Brokering",
    tagline: "Verified Title Deeds, Valuation & Advisory Across Kegalle & Islandwide",
    description:
      "Direct-verified bare lands, residential homes, commercial buildings, and plantation estates with complete pedigree verification, bank-loan coordination, and transparent 3% commission mandates.",
    deliverables: [
      "Pedigree & Deed Verification (Sinnakkara / Bim Saviya)",
      "Structured Buyer Inspection & Negotiation Desk",
      "Agreement of Sale & Stamp Duty Advisory",
      "End-to-End Land Registry Deed Execution",
    ],
    scopePlaceholder: "e.g. Looking for 20-Perch Residential Plot near Colombo/Kandy",
  },
  {
    slug: "solar-engineering",
    verticalKey: "Solar_Engineering",
    title: "Solar Energy & Electrical Engineering",
    tagline: "CEB / LECO Net Metering, Net Accounting & Net Plus Rooftop Solar",
    description:
      "Tier-1 solar PV installations engineered to Sri Lankan utility standards, complete with CEB/LECO clearance tracking, inverter telemetry, surge protection, and grid synchronization commissioning.",
    deliverables: [
      "Roof Shading Audit & kW Sizing Consultation",
      "Tier-1 Monocrystalline Panels & Branded Inverters",
      "CEB / LECO Clearance & Grid Synchronization Coordination",
      "25-Year Panel Performance & System Warranty Tracking",
    ],
    scopePlaceholder: "e.g. 10 kW Three-Phase Net Accounting System",
  },
  {
    slug: "digital-solutions",
    verticalKey: "Digital_Services",
    title: "Digital & Enterprise Growth Systems",
    tagline: "High-Performance Web Platforms, ERP Engineering & Targeted Digital Marketing",
    description:
      "Custom Laravel & Next.js digital platforms, real estate lead generation funnels, and analytics-driven brand campaigns built for Sri Lankan enterprises.",
    deliverables: [
      "SEO-First Next.js Web Portals & Custom Software",
      "Headless ERP API Integrations & Customer Portals",
      "Meta, Google & ikman.lk Performance Campaigns",
      "CPL / CPS Marketing ROI Analytics",
    ],
    scopePlaceholder: "e.g. Corporate Web Portal & Lead Automation Setup",
  },
];

export function findServiceVerticalBySlug(slug: string): ServiceVerticalSpec | undefined {
  return SERVICE_VERTICALS.find((s) => s.slug === slug);
}
