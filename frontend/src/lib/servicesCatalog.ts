import type { ServiceVerticalKey } from "@/types/api";
import type { FaqEntry } from "./schema";

export interface ServicePillarSpec {
  slug: string;
  number: string;
  verticalKey: ServiceVerticalKey;
  serviceType: string;
  title: string;
  seoTitle: string;
  seoDescription: string;
  h1: string;
  aeoSummary: string;
  tagline: string;
  description: string;
  coverageNote: string;
  deliverables: string[];
  processSteps: Array<{ step: string; title: string; detail: string }>;
  faqs: FaqEntry[];
  scopePlaceholder: string;
  relatedGuideSlugs: string[];
}

export const SERVICE_PILLARS: ServicePillarSpec[] = [
  {
    slug: "real-estate-land-sales",
    number: "01",
    verticalKey: "Land_Development_Contract",
    serviceType: "Real Estate Brokerage & Land Development",
    title: "Real Estate & Land Sales",
    seoTitle:
      "Land Sales, Property Brokering & Deed Verification in Kegalle & Sri Lanka",
    seoDescription:
      "Clear-deed land sales, property brokering, land subdivision, property law guidance & fast land selling in Kegalle and Sri Lanka by Win Win Solutions (PV 00357665).",
    h1: "Real Estate, Land Sales & Property Brokering in Kegalle & Sri Lanka",
    aeoSummary:
      "Win Win Solutions Com (Pvt) Ltd (PV 00357665) provides verified land sales, property brokering, land subdivision, and clear-deed transfer coordination in Kegalle, Sabaragamuwa Province, and across Sri Lanka. Every property undergoes title pedigree checks, survey plan review, and local authority verification before closing.",
    tagline:
      "Verified Land Sales, Brokering, Subdivision & Legal Deed Support",
    description:
      "Whether you are buying residential bare land, commercial frontage on the Colombo–Kandy road, or selling property fast with transparent brokerage terms, our Kegalle desk manages title inspection, negotiation, and Land Registry deed execution.",
    coverageNote:
      "Primary desk in Kegalle (Mawanella, Warakapola, Rambukkana, Kotiyakumbura, Uthuwankanda & Ratnapura) with islandwide brokerage coverage across Kandy, Gampaha, Kurunegala, and Colombo.",
    deliverables: [
      "Clear-deed residential, commercial, and agricultural land sales",
      "Pedigree, Sinnakkara & Bim Saviya title verification and notary coordination",
      "Land development, licensed surveying, block-out subdivisions & road access",
      "Property law guidance, Agreement of Sale, stamp duty & ownership transfer",
      "Seller representation, valuation benchmarks & direct buyer matching",
    ],
    processSteps: [
      {
        step: "01",
        title: "Title & Survey Screening",
        detail:
          "We review deed copies, 30-year title pedigree, licensed survey plans, and Pradeshiya Sabha / UDA street-line certificates before listing or recommending a property.",
      },
      {
        step: "02",
        title: "Accompanied Site Inspection",
        detail:
          "Inspect boundaries, road access width, water/electricity availability, and neighborhood comparables with our Kegalle field officers.",
      },
      {
        step: "03",
        title: "Transparent Negotiation & Legal Transfer",
        detail:
          "Coordinate Agreement of Sale, bank loan valuation packs (if financed), stamp duty preparation, and deed signing through a registered Attorney-at-Law & Notary Public.",
      },
    ],
    faqs: [
      {
        question: "How does Win Win Solutions verify land deeds before a sale?",
        answer:
          "We coordinate title extracts at the relevant Land Registry, review the licensed survey plan and local authority approvals, and confirm there are no undisclosed encumbrances before any buyer commits to a final transfer.",
      },
      {
        question: "Can I list my land or house for sale through Win Win Solutions?",
        answer:
          "Yes. Property owners in Kegalle and across Sri Lanka can submit their land or house via our Sell Your Land page or WhatsApp (+94 74 258 6690) for verification, pricing guidance, and direct buyer marketing.",
      },
      {
        question: "Do you handle land development and block-out subdivisions?",
        answer:
          "Yes. Our land development team handles contour surveying, block-out layout planning, Pradeshiya Sabha / UDA clearances, access roads, and storm drainage for estate and residential land subdivisions.",
      },
      {
        question: "Can buyers arrange bank loans for properties listed by Win Win Solutions?",
        answer:
          "Where a property carries clear Sinnakkara or Bim Saviya title with approved survey plans, we provide the documentation pack required by Sri Lankan licensed banks for mortgage valuation and facility approval.",
      },
    ],
    scopePlaceholder: "e.g. 20-Perch Clear-Deed Plot near Kegalle or Mawanella",
    relatedGuideSlugs: [
      "how-to-buy-land-in-sri-lanka",
      "how-to-check-land-title-sri-lanka",
      "cost-of-land-transfer-sri-lanka",
    ],
  },
  {
    slug: "house-construction-architecture",
    number: "02",
    verticalKey: "Residential_Construction",
    serviceType: "Residential House Construction, Architecture & BOQ Estimation",
    title: "House Construction & Architecture",
    seoTitle:
      "House Construction, Architecture & BOQ Estimation in Kegalle & Sri Lanka",
    seoDescription:
      "Trusted house builders in Kegalle & Sri Lanka. Custom house plan designing, turnkey residential construction & itemized BOQ estimation by Win Win Solutions.",
    h1: "House Construction, Architectural Plans & BOQ Estimation in Kegalle & Sri Lanka",
    aeoSummary:
      "Win Win Solutions designs custom house plans, prepares itemized Sri Lankan Bills of Quantities (BOQ), and delivers turnkey residential house construction across Kegalle and Sri Lanka. Every build follows stage-wise milestone billing, council-approved drawings, and transparent material specifications.",
    tagline:
      "Custom House Plans, Accurate BOQ Estimation & Turnkey Home Building",
    description:
      "Build your family home with one accountable engineering and architecture team. From council-compliant architectural drawings and structural plans to foundation, superstructure, and interior finishing, we eliminate guesswork and hidden contractor markups.",
    coverageNote:
      "Active residential construction management across Kegalle, Mawanella, Warakapola, Rambukkana, Kandy, Kurunegala, Gampaha, and Colombo districts.",
    deliverables: [
      "Custom 2D architectural floor plans, 3D elevations & structural drawings",
      "Pradeshiya Sabha, Urban Council & UDA building plan approval packs",
      "Rate-card itemized BOQ estimations with clear material grades",
      "Turnkey residential construction with stage-wise milestone invoicing",
      "Site engineer supervision, quality checks & photo progress reporting",
    ],
    processSteps: [
      {
        step: "01",
        title: "Concept Design & Council Drawings",
        detail:
          "We translate your plot dimensions, setback rules, ventilation needs, and budget into architectural plans ready for local authority approval.",
      },
      {
        step: "02",
        title: "Itemized BOQ & Fixed-Scope Agreement",
        detail:
          "Receive a line-by-line Bill of Quantities covering masonry, concrete, roofing, plumbing, electrical, and finishing allowances before breaking ground.",
      },
      {
        step: "03",
        title: "Milestone Construction & Handover",
        detail:
          "Work progresses through certified stages—foundation, slab, brickwork, roof, MEP, and finishes—with transparent billing and key handover.",
      },
    ],
    faqs: [
      {
        question: "Do you provide a detailed BOQ before starting house construction?",
        answer:
          "Yes. Every residential project begins with an itemized Bill of Quantities (BOQ) listing quantities, unit rates, and finish specifications so you know your projected budget before signing a construction contract.",
      },
      {
        question: "Can Win Win Solutions design a house plan for my existing land in Kegalle?",
        answer:
          "Yes. We inspect your survey plan and site topography first, then design custom single-storey or two-storey architectural drawings compliant with Pradeshiya Sabha or Municipal Council setback regulations.",
      },
      {
        question: "How are payments structured during turnkey house construction?",
        answer:
          "Payments follow verified construction milestones (such as mobilization, foundation, tie-beam/slab, roof completion, plastering, and final finishing) rather than arbitrary lump sums.",
      },
      {
        question: "Can Sri Lankans living overseas build a house through Win Win Solutions?",
        answer:
          "Yes. Overseas Sri Lankan clients receive structured stage reports, site photos, digital milestone invoices, and direct WhatsApp coordination with our Kegalle office throughout the build.",
      },
    ],
    scopePlaceholder: "e.g. 2,200 Sq.ft Two-Storey Modern House in Kegalle",
    relatedGuideSlugs: [
      "house-construction-cost-per-sqft-sri-lanka",
      "boq-for-house-construction-sri-lanka",
      "house-plan-design-and-pradeshiya-sabha-uda-approval",
    ],
  },
  {
    slug: "engineering-energy",
    number: "03",
    verticalKey: "Solar_Engineering",
    serviceType: "Solar Panel Installation, Electrical Wiring & Civil Engineering",
    title: "Engineering & Energy",
    seoTitle:
      "Solar Panel Installation, Electrical Wiring & Civil Engineering in Sri Lanka",
    seoDescription:
      "CEB/LECO rooftop solar panel installation, certified electrical wiring, and civil water & road engineering in Kegalle and Sri Lanka by Win Win Solutions.",
    h1: "Solar Panel Installation, Electrical Wiring & Civil Engineering in Sri Lanka",
    aeoSummary:
      "Win Win Solutions delivers rooftop solar PV installations (CEB and LECO Net Metering, Net Accounting, and Net Plus), certified residential and commercial electrical wiring, and civil water and access-road engineering across Kegalle and Sri Lanka.",
    tagline:
      "Rooftop Solar PV (CEB/LECO), Certified Electrical & Civil Infrastructure",
    description:
      "Engineered energy and infrastructure built to Sri Lankan safety and utility standards. From roof shading assessments and Tier-1 solar systems to complete house wiring and land drainage/roadworks, our engineering team delivers durable, compliant installations.",
    coverageNote:
      "Serving residential homes, commercial buildings, and land development sites across Kegalle, Sabaragamuwa, Central, North Western, and Western Provinces.",
    deliverables: [
      "CEB / LECO Net Metering, Net Accounting & Net Plus solar PV systems",
      "Roof load & shading audits with Tier-1 solar panels and branded inverters",
      "Surge protection, earthing, distribution boards & certified electrical wiring",
      "Civil access roads (ABC / interlock / asphalt), retaining walls & storm drains",
      "Water supply lines, overhead tanks, and site drainage engineering",
    ],
    processSteps: [
      {
        step: "01",
        title: "Technical Site & Load Audit",
        detail:
          "We review your monthly electricity units, roof orientation, or civil site survey to size the right solar kW capacity or engineering specification.",
      },
      {
        step: "02",
        title: "Utility & Technical Approvals",
        detail:
          "Our engineers prepare CEB/LECO clearance applications, electrical schematics, and safety protection designs before installation.",
      },
      {
        step: "03",
        title: "Commissioning & After-Sales Support",
        detail:
          "Systems are tested, grid-synchronized, and handed over with manufacturer warranty documentation and monitoring setup.",
      },
    ],
    faqs: [
      {
        question: "Which rooftop solar schemes are supported in Sri Lanka?",
        answer:
          "We design and install grid-tied rooftop solar systems compatible with Sri Lanka's CEB and LECO Net Metering, Net Accounting, and Net Plus schemes, as well as hybrid battery-backup setups.",
      },
      {
        question: "Does Win Win Solutions handle CEB or LECO clearance paperwork?",
        answer:
          "Yes. Our solar engineering team coordinates technical applications, schematic submissions, inspection readiness, and grid synchronization with CEB or LECO.",
      },
      {
        question: "Can you combine electrical wiring and solar installation for a new house?",
        answer:
          "Yes. Designing electrical distribution, earthing, and solar conduit provisions together during house construction reduces rework and ensures cleaner safety compliance.",
      },
      {
        question: "What civil engineering services do you provide for lands?",
        answer:
          "We execute site clearing, retaining walls, reinforced storm drainage, water supply layouts, and ABC gravel, interlock, or asphalt access roads for private plots and subdivisions.",
      },
    ],
    scopePlaceholder: "e.g. 5 kW Rooftop Solar System or Full House Wiring in Kegalle",
    relatedGuideSlugs: [
      "solar-panel-installation-cost-sri-lanka",
      "house-construction-cost-per-sqft-sri-lanka",
    ],
  },
  {
    slug: "digital-growth",
    number: "04",
    verticalKey: "Digital_Services",
    serviceType: "Real Estate Website Development & Property Digital Marketing",
    title: "Digital & Growth",
    seoTitle:
      "Real Estate Website Development & Property Advertising in Sri Lanka",
    seoDescription:
      "SEO-first real estate website development, custom web portals, and targeted property advertising campaigns in Sri Lanka by Win Win Solutions.",
    h1: "Real Estate Website Development & Strategic Property Advertising in Sri Lanka",
    aeoSummary:
      "Win Win Solutions builds fast, SEO-optimized real estate websites, custom business portals, and targeted digital property advertising campaigns for developers, brokers, and enterprises across Sri Lanka.",
    tagline:
      "SEO-First Real Estate Websites, Custom Portals & Property Advertising",
    description:
      "Turn property inventory and business services into qualified WhatsApp and form leads. Our digital division combines modern Next.js and Laravel web engineering with focused Google, Meta, and Sri Lankan property-buyer advertising.",
    coverageNote:
      "Supporting real estate agencies, land developers, construction firms, and SMEs across Kegalle, Colombo, Kandy, and islandwide.",
    deliverables: [
      "SEO-first Next.js & Laravel websites engineered for Core Web Vitals",
      "Property listing portals, inquiry funnels & WhatsApp lead capture",
      "Targeted Facebook, Instagram & Google Search property ad campaigns",
      "Search engine optimization (SEO), local Kegalle/district visibility & analytics",
    ],
    processSteps: [
      {
        step: "01",
        title: "Audience & Keyword Strategy",
        detail:
          "We map real Sri Lankan buyer search intent, service positioning, and conversion paths before designing layouts or launching ad sets.",
      },
      {
        step: "02",
        title: "Engineering & Creative Production",
        detail:
          "Build fast mobile-first landing pages, structured listing templates, and clear property ad visuals designed for Sri Lankan mobile networks.",
      },
      {
        step: "03",
        title: "Launch, Tracking & Optimization",
        detail:
          "Track WhatsApp clicks, inquiry forms, and cost-per-lead performance so marketing budgets stay focused on genuine buyer inquiries.",
      },
    ],
    faqs: [
      {
        question: "Do you build websites specifically for real estate and construction companies?",
        answer:
          "Yes. We build SEO-structured real estate portals, project showcases, and corporate websites using Next.js and Laravel—the same proven stack powering winwinsolutions.lk.",
      },
      {
        question: "Can Win Win Solutions advertise my land or housing project online?",
        answer:
          "Yes. We plan and run targeted digital property campaigns on Meta (Facebook & Instagram) and Google Search aimed at verified local and overseas Sri Lankan buyers.",
      },
      {
        question: "Will my new website be mobile-friendly and optimized for Google Search?",
        answer:
          "Yes. Every website we build ships with responsive mobile layouts, clean semantic HTML, structured JSON-LD metadata, dynamic sitemaps, and fast image delivery.",
      },
    ],
    scopePlaceholder: "e.g. Real Estate Website & Property Lead Generation Campaign",
    relatedGuideSlugs: [
      "how-to-choose-a-land-broker-sri-lanka",
      "kegalle-land-buying-guide-prices-and-areas",
    ],
  },
];

/**
 * Legacy service slug redirects so existing links/bookmarks never break.
 */
export const LEGACY_SERVICE_SLUG_REDIRECTS: Record<string, string> = {
  "residential-construction": "house-construction-architecture",
  "land-development": "real-estate-land-sales",
  "real-estate-brokerage": "real-estate-land-sales",
  "solar-engineering": "engineering-energy",
  "digital-solutions": "digital-growth",
};

// Backwards-compatible export alias for any existing imports
export const SERVICE_VERTICALS = SERVICE_PILLARS;

export function findServicePillarBySlug(
  slug: string,
): ServicePillarSpec | undefined {
  return SERVICE_PILLARS.find((s) => s.slug === slug);
}

export const findServiceVerticalBySlug = findServicePillarBySlug;
