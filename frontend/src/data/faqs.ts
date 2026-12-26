import type { FaqEntry } from "@/lib/schema";

export interface FaqCategory {
  id: string;
  title: string;
  description: string;
  items: FaqEntry[];
}

export const FAQ_CATEGORIES: FaqCategory[] = [
  {
    id: "buying-land",
    title: "Buying Land in Kegalle & Sri Lanka",
    description:
      "Essential questions on purchasing clear-deed lands, inspections, pricing, and working with Win Win Solutions.",
    items: [
      {
        question: "How do I buy land safely in Kegalle or elsewhere in Sri Lanka?",
        answer:
          "Start by inspecting the physical boundaries and access road, then verify a 30-year title extract at the Land Registry and confirm the licensed survey plan with the local Pradeshiya Sabha or Urban Council. Win Win Solutions screens listings before marketing and guides buyers through notary-verified deed transfers.",
      },
      {
        question: "Can I obtain a bank loan to buy land or a house through Win Win Solutions?",
        answer:
          "Yes, provided the property has clear Sinnakkara or Bim Saviya title, an approved survey plan, and legal road access (typically 12–15 ft or wider). We supply buyers with the deed copies and survey packs required by Sri Lankan licensed banks for valuation.",
      },
      {
        question: "What is one perch in Sri Lankan land measurement?",
        answer:
          "One perch equals 272.25 square feet (25.29 square meters). Forty perches equal one rood, and 160 perches equal one acre.",
      },
      {
        question: "Can Sri Lankans living abroad buy land or houses through Win Win Solutions?",
        answer:
          "Yes. Sri Lankan citizens living overseas can purchase property directly or via a legally executed Power of Attorney attested in their country of residence, and we coordinate virtual inspections and verified document packs via WhatsApp (+94 74 258 6690).",
      },
      {
        question: "Can foreigners buy land in Sri Lanka?",
        answer:
          "Under Sri Lanka's Land (Restrictions on Alienation) Act, foreign nationals generally cannot purchase freehold bare land directly, though exceptions exist for condominium apartments and long-term leases or qualifying structures. Always consult a Sri Lankan property lawyer to verify current statutory rules.",
      },
    ],
  },
  {
    id: "legal-deeds",
    title: "Legal & Deed Transfers",
    description:
      "Title deeds, pedigree checks, survey plans, stamp duty, and notary transfer procedures.",
    items: [
      {
        question: "What is the difference between a Sinnakkara deed and a Bim Saviya title?",
        answer:
          "A Sinnakkara deed is a traditional freehold private deed whose ownership history is proved via a 30-year pedigree search at the Land Registry. A Bim Saviya certificate is a state-guaranteed title issued under Sri Lanka's Title Registration Act that replaces traditional deed-chain tracking.",
      },
      {
        question: "What documents should I check before signing an Agreement of Sale?",
        answer:
          "Always verify the current deed, 30-year Land Registry extracts (pedigree), approved licensed survey plan, Pradeshiya Sabha or Municipal Council street-line and non-vesting certificates, and latest property tax/assessment receipts.",
      },
      {
        question: "How much does a land deed transfer cost in Sri Lanka?",
        answer:
          "Buyers typically budget for Provincial Council stamp duty (historically structured as 3% on the first LKR 100,000 and 4% on the remaining value, though statutory rates should be confirmed with your notary), Attorney-at-Law / Notary fees, and Land Registry registration charges.",
      },
      {
        question: "How long does a deed transfer take in Sri Lanka?",
        answer:
          "For a cash purchase with clean paperwork, title search, Agreement of Sale, and final deed signing typically take 2 to 4 weeks. Bank-loan purchases usually take 4 to 8 weeks depending on bank valuation and legal clearance timelines.",
      },
    ],
  },
  {
    id: "construction-boq",
    title: "House Construction & BOQ",
    description:
      "Architectural planning, council approvals, itemized BOQs, and turnkey residential construction.",
    items: [
      {
        question: "What is a BOQ (Bill of Quantities) and why do I need one before building?",
        answer:
          "A BOQ is an itemized engineering schedule listing every material quantity, labor stage, and unit rate required to construct your house. Having a transparent BOQ prevents unexpected cost escalations and lets you compare quotes fairly.",
      },
      {
        question: "How much does house construction cost per square foot in Sri Lanka?",
        answer:
          "Construction costs depend heavily on structural complexity, soil conditions, material brands, and finish level, typically ranging roughly from LKR 12,000–16,000+ per sq.ft for standard finishes to LKR 18,000–25,000+ per sq.ft for modern architectural finishes (estimates only—request an itemized BOQ for accurate costing).",
      },
      {
        question: "Does Win Win Solutions handle Pradeshiya Sabha and UDA house plan approvals?",
        answer:
          "Yes. Our architectural team prepares council-compliant floor plans, elevations, drainage layouts, and structural drawings required for Pradeshiya Sabha, Urban Council, or UDA building permits.",
      },
      {
        question: "Can you build a house on land I already own in Kegalle or another district?",
        answer:
          "Yes. You do not need to purchase land from us to use our architecture, BOQ estimation, or turnkey residential construction services.",
      },
    ],
  },
  {
    id: "solar-wiring",
    title: "Solar Energy & Electrical Wiring",
    description:
      "CEB/LECO rooftop solar schemes, system sizing, electrical wiring, and civil site works.",
    items: [
      {
        question: "What rooftop solar schemes are available through CEB and LECO?",
        answer:
          "Sri Lankan homeowners and businesses can connect rooftop solar PV systems under Net Metering (unit rollover), Net Accounting (paid export surplus), or Net Plus (full export generation), subject to current CEB/LECO utility tariffs and technical clearance.",
      },
      {
        question: "How do I know what solar kW size my house needs?",
        answer:
          "System sizing is based on your average monthly electricity consumption in units (kWh), roof orientation, shading, and phase type (single-phase vs. three-phase). Share a copy of your recent CEB/LECO bill via WhatsApp (+94 74 258 6690) for a sizing estimate.",
      },
      {
        question: "Do you provide full house electrical wiring and civil works?",
        answer:
          "Yes. Our Engineering & Energy division delivers certified residential and commercial electrical wiring, surge protection, earthing, water supply lines, retaining walls, and land access roads.",
      },
    ],
  },
  {
    id: "selling-land",
    title: "Selling Your Land or Property",
    description:
      "Listing your property, brokerage representation, valuation guidance, and direct buyer matching.",
    items: [
      {
        question: "How can I sell my land or house quickly in Kegalle or Sri Lanka?",
        answer:
          "Submit your property details through our Sell Your Land page or WhatsApp (+94 74 258 6690) along with your deed type, extent in perches, and asking price. Our team inspects the property, verifies documentation, advises on market pricing, and markets directly to active buyers.",
      },
      {
        question: "What brokerage fee applies when selling through Win Win Solutions?",
        answer:
          "Standard Sri Lankan real estate brokerage terms apply (typically 3% on completed transactions, confirmed transparently in writing before marketing your property), with no hidden upfront charges for initial listing review.",
      },
      {
        question: "How can I contact Win Win Solutions directly?",
        answer:
          "Call or WhatsApp our Primary Hotline on +94 74 258 6690 (https://wa.me/94742586690), or call our secondary voice-only lines on +94 76 251 0250 and +94 70 150 4210. You can also email winwinsolutions.services@gmail.com or visit No. 08, Jubilee Shopping Mall, Kandy Road, Kegalle.",
      },
    ],
  },
];

export const ALL_FAQS: FaqEntry[] = FAQ_CATEGORIES.flatMap((cat) => cat.items);

export const HOME_PREVIEW_FAQS: FaqEntry[] = [
  FAQ_CATEGORIES[0].items[0],
  FAQ_CATEGORIES[1].items[0],
  FAQ_CATEGORIES[1].items[2],
  FAQ_CATEGORIES[2].items[0],
  FAQ_CATEGORIES[4].items[0],
];
