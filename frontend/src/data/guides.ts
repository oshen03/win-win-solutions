import type { FaqEntry } from "@/lib/schema";

export interface GuideSection {
  heading: string;
  paragraphs: string[];
  bullets?: string[];
  subSections?: Array<{
    heading: string;
    paragraphs: string[];
    bullets?: string[];
  }>;
}

export interface SolarPackageItem {
  id: string;
  badge: string;
  name: string;
  priceLkr: number;
  priceLabel: string;
  systemType: string;
  imageUrl?: string;
  imageAlt?: string;
  options: string[];
  idealFor: string;
  featured?: boolean;
}

export interface KnowledgeGuide {
  slug: string;
  title: string;
  seoTitle: string;
  seoDescription: string;
  category:
    | "Buying Land"
    | "Legal & Deeds"
    | "Construction & BOQ"
    | "Solar & Energy"
    | "Kegalle Market";
  readTime: string;
  datePublished: string;
  lastUpdated: string;
  directAnswer: string;
  statutoryNotice?: string;
  keywords: string[];
  solarPackages?: {
    heading: string;
    subheading: string;
    items: SolarPackageItem[];
    panelBrands: string[];
    highlights: string[];
    note: string;
  };
  sections: GuideSection[];
  checklist: string[];
  faqs: FaqEntry[];
  relatedServiceSlug: string;
  relatedLocationSlugs: string[];
}

const STATUTORY_NOTE_TAX_LEGAL =
  "Statutory Note: Sri Lankan stamp duty slabs, local authority levies, NBRO thresholds, and foreign ownership exemptions are subject to legislative and Provincial Council amendments. Always verify current statutory rates and legal compliance with a registered Sri Lankan Attorney-at-Law & Notary Public or the Inland Revenue Department (IRD) before transacting.";

const ESTIMATE_NOTE_COST =
  "Cost Estimate Note: LKR figures below are approximate indicative ranges for planning only and vary substantially by district, site topography, material brand selection, labor rates, and current market inflation. Request an itemized BOQ or site-specific technical quotation before finalizing your budget.";

export const KNOWLEDGE_GUIDES: KnowledgeGuide[] = [
  {
    slug: "how-to-buy-land-in-sri-lanka",
    title: "How to Buy Land in Sri Lanka: Step-by-Step Buyer's Guide",
    seoTitle: "How to Buy Land in Sri Lanka (Step-by-Step Legal Checklist)",
    seoDescription:
      "Learn how to buy land in Sri Lanka safely—from site inspection and 30-year Land Registry title checks to survey plan verification, stamp duty, and deed transfer.",
    category: "Buying Land",
    readTime: "7 min read",
    datePublished: "2026-12-25",
    lastUpdated: "2026-12-25",
    directAnswer:
      "To buy land safely in Sri Lanka, inspect the physical site and road access first, verify a clear 30-year title pedigree at the Land Registry through a notary, and confirm an approved licensed survey plan with the local authority. Once cleared, sign a formal Agreement of Sale, settle applicable stamp duty, and execute the Transfer Deed before a Notary Public.",
    statutoryNotice: STATUTORY_NOTE_TAX_LEGAL,
    keywords: [
      "how to buy land in Sri Lanka",
      "buying land Sri Lanka checklist",
      "clear deed land Sri Lanka",
      "land purchase process Sri Lanka",
    ],
    sections: [
      {
        heading: "1. Define Purpose, Location & Total Budget",
        paragraphs: [
          "Before visiting plots, clarify whether the land is for immediate residential construction, commercial frontage, or long-term capital growth. Factor in 6%–8% above the agreed purchase price to cover stamp duty, notary/legal fees, survey updates, and boundary marking.",
        ],
        bullets: [
          "Check commuter links (e.g., A1 Colombo–Kandy road, Central Expressway, or Main Line rail).",
          "Confirm whether you need a bank housing/land loan—lenders enforce stricter title and road-width rules.",
          "Inspect neighborhood utilities: pipe-borne water, reliable groundwater, 3-phase electricity, and fiber coverage.",
        ],
      },
      {
        heading: "2. Conduct a Physical Site & Access Inspection",
        paragraphs: [
          "Never rely solely on photos or an outdated survey sketch. Walk the boundaries with the owner or a registered local brokerage officer to confirm boundary stones, drainage flow, and actual motorable road width.",
        ],
        bullets: [
          "Verify whether the access road is a public Pradeshiya Sabha/Municipal road or a private right-of-way explicitly written in the deed.",
          "Inspect terrain slope, low-lying paddy borders, and seasonal flood marks—especially in wet-zone districts like Kegalle and Ratnapura.",
        ],
      },
      {
        heading: "3. Complete Legal Due Diligence Before Paying Major Advances",
        paragraphs: [
          "Retain an independent Sri Lankan Attorney-at-Law & Notary Public to examine the title chain (pedigree) for at least 30 years at the relevant Land Registry, ensuring no mortgages, caveats, life interests, or co-owner disputes exist.",
        ],
        subSections: [
          {
            heading: "Local Authority Clearances",
            paragraphs: [
              "Apply through the local Pradeshiya Sabha, Urban Council, or Municipal Council for Street Line, Building Line, Non-Vesting, and Ownership/Assessment certificates.",
            ],
          },
        ],
      },
      {
        heading: "4. Sign Agreement of Sale & Complete Deed Registration",
        paragraphs: [
          "If paying an advance while bank loans or title checks finalize, sign a notarized Agreement of Sale specifying the closing deadline, refund clauses if title fails, and exact extent. On closing day, execute the Transfer Deed, pay balance consideration via bank draft/transfer, and ensure your notary lodges the deed promptly at the Land Registry.",
        ],
      },
    ],
    checklist: [
      "Inspect physical boundaries, road width, water, and electricity in person",
      "Obtain photocopies of the current deed, prior deeds, and licensed survey plan",
      "Complete a 30-year Land Registry title search (pedigree report) via a notary",
      "Verify Street Line, Building Line, and Non-Vesting certificates from the local council",
      "Confirm deed execution and Land Registry registration receipt after closing",
    ],
    faqs: [
      {
        question: "Should I pay a cash deposit before checking the deed at the Land Registry?",
        answer:
          "Avoid paying large non-refundable cash deposits before a notary reviews the deed and Land Registry extracts. If a reservation token is needed to hold a high-demand plot, document refund terms clearly in writing.",
      },
      {
        question: "What minimum road width do Sri Lankan banks require for a land loan?",
        answer:
          "Most Sri Lankan licensed banks prefer a clear legal access road of at least 12 to 15 feet (and often 20 feet for larger subdivisions), explicitly shown on the approved survey plan and deed.",
      },
      {
        question: "How can Win Win Solutions help first-time land buyers?",
        answer:
          "Win Win Solutions Com (Pvt) Ltd (PV 00357665) pre-screens deeds and survey plans on our Kegalle and islandwide listings and coordinates accompanied site visits and notary handovers.",
      },
    ],
    relatedServiceSlug: "real-estate-land-sales",
    relatedLocationSlugs: ["kegalle", "sabaragamuwa"],
  },
  {
    slug: "documents-needed-to-buy-land-in-sri-lanka",
    title: "Documents Needed to Buy Land in Sri Lanka: Complete Checklist",
    seoTitle: "Documents Needed to Buy Land in Sri Lanka | Full Checklist",
    seoDescription:
      "Complete list of legal documents needed to buy land in Sri Lanka: Title Deed, 30-year pedigree extracts, approved survey plan, Street Line & Non-Vesting certificates.",
    category: "Legal & Deeds",
    readTime: "6 min read",
    datePublished: "2026-12-25",
    lastUpdated: "2026-12-25",
    directAnswer:
      "To buy land legally in Sri Lanka, you need the seller's current Title Deed (or Bim Saviya Certificate), a 30-year Land Registry extract (pedigree), an approved licensed Survey Plan, local authority Street Line and Non-Vesting certificates, and updated municipal/Pradeshiya Sabha tax receipts. Buyers also need valid NIC or passport copies and TIN details where required.",
    statutoryNotice: STATUTORY_NOTE_TAX_LEGAL,
    keywords: [
      "documents needed to buy land in Sri Lanka",
      "land buying documents Sri Lanka",
      "street line certificate Sri Lanka",
      "non vesting certificate Sri Lanka",
    ],
    sections: [
      {
        heading: "Core Ownership & Title Documents (From Seller)",
        paragraphs: [
          "Your notary cannot certify clear marketable title without examining the full chain of ownership. Request clear copies of every document below before signing a binding transfer.",
        ],
        bullets: [
          "Current Title Deed (Sinnakkara Transfer Deed, Gift Deed, Partition Decree, or Bim Saviya Title Certificate).",
          "Prior deeds spanning at least 30 years to establish uninterrupted pedigree.",
          "Land Registry Folios / Extracts confirming zero unreleased mortgages, seizures, or caveats.",
          "Seller's NIC (or Passport) and marriage/death certificates where co-ownership or inheritance applies.",
        ],
      },
      {
        heading: "Survey & Local Council Clearances",
        paragraphs: [
          "Physical boundaries and council compliance are equally critical—even a clean deed can lose buildable value if a road-widening line cuts across the plot.",
        ],
        bullets: [
          "Licensed Survey Plan (typically updated within the past 10 years for bank loans) approved by the Pradeshiya Sabha, Urban Council, or Municipal Council.",
          "Street Line & Building Line Certificate confirming no road acquisition affects the property.",
          "Certificate of Non-Vesting confirming the local authority has not acquired the land.",
          "Assessment / Rates Tax receipts and Certificate of Ownership from the local authority.",
        ],
      },
      {
        heading: "Additional Documents for Bank Loans & Houses",
        paragraphs: [
          "If purchasing a built house or financing via a Sri Lankan bank, lenders also require the approved Building Plan, Certificate of Conformity (COC), and a valuation report from a panel valuer.",
        ],
      },
    ],
    checklist: [
      "Current Title Deed + 30-year chain of prior deeds",
      "Certified Land Registry extracts (pedigree search)",
      "Council-approved Licensed Survey Plan",
      "Street Line, Building Line & Non-Vesting Certificates",
      "Latest local authority assessment tax receipts (and COC if a house exists)",
      "Valid NIC/Passport of buyer and seller + witness NICs",
    ],
    faqs: [
      {
        question: "What is a Certificate of Non-Vesting in Sri Lanka?",
        answer:
          "A Certificate of Non-Vesting is issued by the local Pradeshiya Sabha, Urban Council, or Municipal Council confirming that the property has not been vested in or acquired by the local authority for public purposes.",
      },
      {
        question: "Do I need a new survey plan if the seller's plan is over 10 years old?",
        answer:
          "Legally an older survey plan can still identify the land if boundaries haven't changed, but most Sri Lankan banks and careful buyers require a fresh survey plan dated within 10 years to confirm boundaries and road access.",
      },
      {
        question: "What if the property is a house without a COC?",
        answer:
          "A house without a Certificate of Conformity (COC) can still be transferred on a cash sale, but most banks will not release a full housing loan until building plan compliance or COC status is resolved.",
      },
    ],
    relatedServiceSlug: "real-estate-land-sales",
    relatedLocationSlugs: ["kegalle", "mawanella"],
  },
  {
    slug: "how-to-check-land-title-sri-lanka",
    title: "How to Check Land Title & Pedigree in Sri Lanka",
    seoTitle: "How to Check Land Title & 30-Year Pedigree in Sri Lanka",
    seoDescription:
      "Step-by-step guide to checking land title in Sri Lanka: Land Registry folio searches, Sinnakkara vs. Bim Saviya verification, encumbrances, and common red flags.",
    category: "Legal & Deeds",
    readTime: "6 min read",
    datePublished: "2026-12-25",
    lastUpdated: "2026-12-25",
    directAnswer:
      "To check a land title in Sri Lanka, instruct a registered Attorney-at-Law & Notary Public to conduct a 30-year search of the Land Registry folios (extracts) for the relevant district. This search verifies uninterrupted ownership (pedigree), confirms the exact lot and survey plan numbers, and reveals any active mortgages, life interests, partition actions, or caveats.",
    statutoryNotice: STATUTORY_NOTE_TAX_LEGAL,
    keywords: [
      "how to check land title Sri Lanka",
      "30 year pedigree search Sri Lanka",
      "Land Registry extract Sri Lanka",
      "verify land deed Sri Lanka",
    ],
    sections: [
      {
        heading: "Why a 30-Year Pedigree Search Matters",
        paragraphs: [
          "Under Sri Lankan property law, holding a single deed in hand does not automatically prove clean ownership. A notary traces the chain of transfers backward for at least 30 years across Land Registry volumes and folios to confirm each seller had full legal right to transfer the land.",
        ],
      },
      {
        heading: "Common Red Flags Uncovered During Title Checks",
        paragraphs: [
          "A proper title search protects you from costly court battles. Watch closely for these warning signs:",
        ],
        bullets: [
          "Unreleased mortgages or bank bonds still registered against the folio.",
          "Life interests (e.g., parents gifting land to children while retaining a lifetime right to occupy).",
          "Undivided co-ownership shares where not all co-owners consent to sell.",
          "State grant restrictions (LDO, Jayabhoomi, Swarnabhoomi) requiring Divisional Secretary permission to sell.",
          "Pending partition cases or registered caveats blocking transfer.",
        ],
      },
      {
        heading: "Sinnakkara vs. Bim Saviya Title Verification",
        paragraphs: [
          "If the land has been converted under the Bim Saviya program, ownership is evidenced by a state-issued Title Certificate rather than a traditional deed chain. Your lawyer still verifies the current Bim Saviya register entry and any registered encumbrances at the Land Registry.",
        ],
      },
    ],
    checklist: [
      "Obtain the exact Volume/Folio reference and photocopy of the current deed",
      "Hire an independent notary (not only the seller's notary) for a 30-year search",
      "Cross-check the deed schedule boundaries against the licensed survey plan",
      "Confirm all prior mortgages have registered Deeds of Release/Cancellation",
      "Verify whether the land is freehold Sinnakkara/Bim Saviya or a restricted state grant",
    ],
    faqs: [
      {
        question: "Can I check a land deed online in Sri Lanka?",
        answer:
          "While certain e-Land Registry services exist for selected registries and Bim Saviya records, a comprehensive 30-year pedigree check still requires a qualified notary or legal clerk to inspect physical and digital folios at the district Land Registry.",
      },
      {
        question: "Can a buyer use their own notary for the land transfer?",
        answer:
          "Yes. Under Sri Lankan practice, the buyer pays the notary and stamp duty fees and has the standard right to appoint their own independent Attorney-at-Law & Notary Public.",
      },
      {
        question: "What if a land has a Swarnabhoomi or Jayabhoomi grant?",
        answer:
          "State grants such as Swarnabhoomi, Jayabhoomi, and LDO permits carry statutory transfer restrictions and typically require prior written consent from the Divisional Secretary before transfer or mortgaging.",
      },
    ],
    relatedServiceSlug: "real-estate-land-sales",
    relatedLocationSlugs: ["kegalle", "ratnapura"],
  },
  {
    slug: "what-is-a-deed-transfer-sri-lanka",
    title: "What Is a Deed Transfer in Sri Lanka & How Does It Work?",
    seoTitle: "What Is a Deed Transfer in Sri Lanka? Process & Timeline",
    seoDescription:
      "Understand how a property deed transfer works in Sri Lanka: Agreement of Sale, notary attestation, stamp duty payment, Land Registry registration, and handover.",
    category: "Legal & Deeds",
    readTime: "5 min read",
    datePublished: "2026-12-25",
    lastUpdated: "2026-12-25",
    directAnswer:
      "A deed transfer in Sri Lanka is the legally notarized process of transferring legal ownership of immovable property (land or house) from seller to buyer via a Deed of Transfer attested by an Attorney-at-Law & Notary Public and two witnesses. Ownership becomes fully protected against third parties once the notary registers the deed at the district Land Registry.",
    statutoryNotice: STATUTORY_NOTE_TAX_LEGAL,
    keywords: [
      "what is a deed transfer Sri Lanka",
      "land deed transfer process Sri Lanka",
      "notary deed registration Sri Lanka",
    ],
    sections: [
      {
        heading: "Key Stages of a Sri Lankan Deed Transfer",
        paragraphs: [
          "Every legitimate transfer follows a structured legal sequence to protect both buyer and seller:",
        ],
        bullets: [
          "Stage 1 — Title Search & Valuation: Buyer's notary verifies 30-year pedigree and local council certificates.",
          "Stage 2 — Agreement of Sale (Optional/Recommended): Fixes price, advance deposit, and closing timeframe.",
          "Stage 3 — Drafting & Stamp Duty: Notary drafts the Transfer Deed, and stamp duty is paid to the relevant Provincial Revenue Department.",
          "Stage 4 — Execution & Attestation: Seller, buyer, two adult witnesses, and the Notary Public sign the deed in triplicate (original for buyer, duplicate for Land Registry, protocol copy for notary).",
          "Stage 5 — Land Registry Registration: The notary submits the deed for registration; once entered in the folio, the buyer receives the registered original deed.",
        ],
      },
      {
        heading: "Transfer Deed vs. Gift Deed",
        paragraphs: [
          "A Transfer Deed conveys property for monetary consideration (a sale), whereas a Gift Deed transfers property without sale price—usually between family members—and carries different stamp duty tiers and revocation rules.",
        ],
      },
    ],
    checklist: [
      "Verify full names, NIC numbers, and addresses on the draft deed before signing",
      "Confirm exact survey plan number, lot number, and perch extent in the deed schedule",
      "Make balance payment via traceable bank draft or bank transfer recorded in the attestation",
      "Obtain the Land Registry submission receipt (day-book number) from your notary",
      "Collect the registered original deed and update local authority ownership records",
    ],
    faqs: [
      {
        question: "When do I receive my original registered deed after signing?",
        answer:
          "After signing, the notary lodges the deed at the Land Registry. Registration turnaround varies by district registry but commonly takes between 2 and 6 weeks before the registered original is returned to the buyer.",
      },
      {
        question: "Do both buyer and seller have to be physically present to sign?",
        answer:
          "Normally yes, before the Notary Public and two witnesses. If either party is overseas, a legally executed Power of Attorney attested properly can authorize a representative to sign on their behalf.",
      },
      {
        question: "Is updating the Pradeshiya Sabha name required after deed transfer?",
        answer:
          "Yes. After registration, submit a copy of the registered deed and survey plan to the local Pradeshiya Sabha, Urban Council, or Municipal Council so assessment tax records reflect your name.",
      },
    ],
    relatedServiceSlug: "real-estate-land-sales",
    relatedLocationSlugs: ["kegalle", "sabaragamuwa"],
  },
  {
    slug: "cost-of-land-transfer-sri-lanka",
    title: "Cost of Land Transfer in Sri Lanka: Stamp Duty, Notary & Fees",
    seoTitle: "Cost of Land Transfer in Sri Lanka: Stamp Duty & Legal Fees",
    seoDescription:
      "Breakdown of land transfer costs in Sri Lanka—Provincial Council stamp duty slabs, notary/attorney fees, local authority certificates, and registration charges.",
    category: "Legal & Deeds",
    readTime: "6 min read",
    datePublished: "2026-12-25",
    lastUpdated: "2026-12-25",
    directAnswer:
      "In Sri Lanka, the buyer typically pays land transfer costs consisting of Provincial Council stamp duty (commonly structured as 3% on the first LKR 100,000 and 4% on the balance of property value), Attorney-at-Law / Notary legal fees, Land Registry registration charges, and local council certificate fees. Always confirm current statutory rates with your notary before closing.",
    statutoryNotice: STATUTORY_NOTE_TAX_LEGAL,
    keywords: [
      "cost of land transfer Sri Lanka",
      "stamp duty Sri Lanka land purchase",
      "notary fees land transfer Sri Lanka",
      "land registration cost Sri Lanka",
    ],
    sections: [
      {
        heading: "1. Stamp Duty Structure on Property Transfers",
        paragraphs: [
          "Stamp duty on immovable property transfers is collected by the Provincial Council where the land is located (for example, the Sabaragamuwa Provincial Council for Kegalle and Ratnapura). Historically, transfer stamp duty has followed a two-tier slab: 3% on the first LKR 100,000 and 4% on the remaining value—meaning a LKR 10,000,000 property incurs approximately LKR 399,000 in stamp duty under standard transfer slabs.",
          "Note that Provincial Revenue officers may independently assess market value if the declared deed price appears significantly below prevailing market benchmarks, issuing a deficiency notice if undervalued.",
        ],
      },
      {
        heading: "2. Notary Public / Attorney-at-Law Fees",
        paragraphs: [
          "Notary fees cover the 30-year title search, drafting the Agreement of Sale and Transfer Deed, attestation, and Land Registry filing. In practice, legal charges commonly range around 1% to 2% (or negotiated fixed/tiered fee schedules for higher-value transactions), plus direct disbursements for folio extracts and travel.",
        ],
      },
      {
        heading: "3. Local Council, Survey & Bank-Loan Extras",
        paragraphs: [
          "Budget separately for administrative items depending on your transaction:",
        ],
        bullets: [
          "Street Line, Building Line, and Non-Vesting certificate applications at the local authority.",
          "Fresh licensed survey plan (if re-surveying or subdividing is needed).",
          "Mortgage bond stamp duty, bank valuation fees, and title insurance if financing through a bank.",
          "Capital Gains Tax (CGT) considerations for the seller (verify current IRD thresholds and exemptions).",
        ],
      },
    ],
    checklist: [
      "Use our online Stamp Duty Calculator (/calculators) for an initial estimate",
      "Request a written fee quote from your Notary Public before instructing the search",
      "Declare the genuine market transaction value to avoid Provincial Revenue penalties",
      "Confirm whether buyer or seller pays for updated survey plans or council certificates",
      "Verify current stamp duty and IRD Capital Gains Tax rules before signing",
    ],
    faqs: [
      {
        question: "Who pays stamp duty and notary fees in Sri Lanka—the buyer or the seller?",
        answer:
          "By standard Sri Lankan custom, the buyer pays transfer stamp duty, notary attestation fees, and Land Registry registration charges, while the seller covers broker commission (if engaged) and any applicable seller Capital Gains Tax.",
      },
      {
        question: "Can I estimate Sri Lankan stamp duty before buying?",
        answer:
          "Yes. You can use Win Win Solutions' free online Stamp Duty Calculator at winwinsolutions.lk/calculators, and confirm the final payable figure with your Notary Public and Provincial Revenue Department.",
      },
      {
        question: "What happens if a deed understates the real purchase price?",
        answer:
          "Provincial Revenue assessors regularly audit registered deeds against regional per-perch valuations. Understating consideration can trigger a deficiency stamp duty assessment plus penalties.",
      },
    ],
    relatedServiceSlug: "real-estate-land-sales",
    relatedLocationSlugs: ["kegalle", "sabaragamuwa"],
  },
  {
    slug: "how-to-check-survey-plan-sri-lanka",
    title: "How to Check a Survey Plan in Sri Lanka Before Buying Land",
    seoTitle: "How to Check a Survey Plan in Sri Lanka | Buyer's Guide",
    seoDescription:
      "Learn how to read and verify a Sri Lankan licensed survey plan: surveyor license, Pradeshiya Sabha approval seal, lot extent, road access, and boundary checks.",
    category: "Legal & Deeds",
    readTime: "5 min read",
    datePublished: "2026-12-25",
    lastUpdated: "2026-12-25",
    directAnswer:
      "To check a survey plan in Sri Lanka, verify that it was prepared and signed by a registered Licensed Surveyor, carries the local authority's subdivision approval seal (where applicable), matches the exact lot number and extent written in the deed, and clearly shows legal road access and physical boundary dimensions.",
    statutoryNotice: STATUTORY_NOTE_TAX_LEGAL,
    keywords: [
      "how to check survey plan Sri Lanka",
      "licensed survey plan Sri Lanka",
      "Pradeshiya Sabha approved survey plan",
      "check land boundaries Sri Lanka",
    ],
    sections: [
      {
        heading: "Key Elements to Verify on Every Survey Plan",
        paragraphs: [
          "A survey plan is the visual blueprint linking legal paper ownership to real physical earth. Inspect these six items carefully:",
        ],
        bullets: [
          "Plan Number & Date: Must match the reference cited in the Title Deed schedule; banks typically prefer plans under 10 years old.",
          "Licensed Surveyor Credentials: Look for the surveyor's full name, registration number, signature, and date of survey.",
          "Extent (A-R-P): Confirm Acres, Roods, and Perches (e.g., 0A-0R-20P) match the advertised size.",
          "Access Road Marking: Confirm road width (e.g., 15 ft / 20 ft reservation) and whether it connects continuously to a public road.",
          "Local Authority Approval Seal: Required for subdivided residential lots (Pradeshiya Sabha, Urban Council, or Municipal Council).",
          "Physical Match: Compare north arrow, adjoining lot numbers, drains, and corner pegs directly on site.",
        ],
      },
      {
        heading: "Why Unapproved Subdivisions Create Problems",
        paragraphs: [
          "If a larger land was split into smaller blocks without local authority subdivision approval, buyers may struggle to obtain bank loans or building permits later. Always verify whether the council's approval stamp appears on the plan.",
        ],
      },
    ],
    checklist: [
      "Match plan number, date, and lot number against the Title Deed",
      "Confirm the surveyor's official registration and signature",
      "Check the local council subdivision approval stamp for blocked-out plots",
      "Verify continuous legal road access and road width on the plan",
      "Walk the physical corners on site to check for neighbor encroachments",
    ],
    faqs: [
      {
        question: "What does A-R-P mean on a Sri Lankan survey plan?",
        answer:
          "A-R-P stands for Acres, Roods, and Perches. One acre equals 4 roods or 160 perches, and one rood equals 40 perches.",
      },
      {
        question: "What if the physical fence doesn't match the survey plan?",
        answer:
          "Commission a licensed surveyor to re-peg the exact boundaries before completing the purchase so you do not inherit a neighbor boundary encroachment dispute.",
      },
      {
        question: "Does Win Win Solutions verify survey plans before listing properties?",
        answer:
          "Yes. Our team reviews survey plans, lot boundaries, and physical road access during property intake in Kegalle and across Sri Lanka.",
      },
    ],
    relatedServiceSlug: "real-estate-land-sales",
    relatedLocationSlugs: ["kegalle", "rambukkana"],
  },
  {
    slug: "can-foreigners-buy-land-in-sri-lanka",
    title: "Can Foreigners Buy Land or Property in Sri Lanka?",
    seoTitle: "Can Foreigners Buy Land or Property in Sri Lanka? Legal Rules",
    seoDescription:
      "Clear explanation of Sri Lanka's Land (Restrictions on Alienation) Act: what foreigners, dual citizens, and overseas Sri Lankans can legally buy or lease.",
    category: "Buying Land",
    readTime: "6 min read",
    datePublished: "2026-12-25",
    lastUpdated: "2026-12-25",
    directAnswer:
      "Under Sri Lanka's Land (Restrictions on Alienation) Act, foreign nationals cannot directly purchase freehold bare land in their individual names. However, foreigners can legally purchase freehold condominium apartments (subject to inward foreign currency remittance rules), enter long-term land leases up to 99 years, or invest via qualifying structures—while Sri Lankan dual citizens can buy freehold land freely.",
    statutoryNotice: STATUTORY_NOTE_TAX_LEGAL,
    keywords: [
      "can foreigners buy land in Sri Lanka",
      "foreigners buying property Sri Lanka",
      "dual citizen buy land Sri Lanka",
      "Sri Lanka Land Restrictions on Alienation Act",
    ],
    sections: [
      {
        heading: "1. Foreign Nationals vs. Dual Citizens vs. Sri Lankan Expats",
        paragraphs: [
          "Property eligibility in Sri Lanka depends strictly on citizenship status at the time of transfer:",
        ],
        bullets: [
          "Sri Lankan Citizens Living Abroad: Full right to buy freehold land and houses, either in person or through a legally attested Power of Attorney.",
          "Sri Lankan Dual Citizens: Full right to purchase freehold land and homes on the same basis as resident citizens upon presenting a valid Dual Citizenship Certificate.",
          "Foreign Nationals (Non-Citizens): Prohibited from direct individual freehold purchase of bare land, with specific legal alternatives outlined below.",
        ],
      },
      {
        heading: "2. Legal Property Options for Foreign Nationals",
        paragraphs: [
          "Foreign investors and retirees generally use one of three compliant pathways:",
        ],
        bullets: [
          "Freehold Condominiums: Foreigners may buy registered condominium units, typically funded through inward foreign currency remittance via an Inward Investment Account (IIA) at a licensed Sri Lankan bank.",
          "Long-Term Lease (Up to 99 Years): Foreigners can lease land or houses legally through a notarized lease deed, subject to applicable lease stamp duty and tax provisions.",
          "Sri Lankan Company with Majority Local Shareholding / Qualifying Exemptions: Certain BOI-approved or minority-foreign corporate structures may hold land—always structure this exclusively with specialized Sri Lankan corporate and property counsel.",
        ],
      },
    ],
    checklist: [
      "Confirm citizenship / Dual Citizenship Certificate status before making offers",
      "Route foreign-sourced funds transparently through a Sri Lankan bank Inward Investment Account (IIA)",
      "Verify condominium CMA registration status if buying an apartment as a foreigner",
      "Avoid informal nominee arrangements—use only legally recognized structures",
      "Consult a licensed Sri Lankan property lawyer to verify current exchange-control and statutory rules",
    ],
    faqs: [
      {
        question: "Can a Sri Lankan dual citizen buy bare land in Kegalle?",
        answer:
          "Yes. Holders of valid Sri Lankan Dual Citizenship can purchase freehold bare land, houses, and commercial property anywhere in Sri Lanka without foreign alienation restrictions.",
      },
      {
        question: "Can a foreigner inherit land in Sri Lanka?",
        answer:
          "Sri Lankan law provides specific statutory treatment for intestate/testamentary inheritance by foreign heirs. Always verify the exact current statutory provisions with a Sri Lankan property attorney.",
      },
      {
        question: "How do overseas Sri Lankans purchase land safely from abroad?",
        answer:
          "Work with a registered Sri Lankan company like Win Win Solutions Com (Pvt) Ltd (PV 00357665) for verified inspections and appoint an independent notary plus a trusted Power of Attorney holder if you cannot attend signing in person.",
      },
    ],
    relatedServiceSlug: "real-estate-land-sales",
    relatedLocationSlugs: ["kegalle", "sabaragamuwa"],
  },
  {
    slug: "what-is-a-perch-land-measurement-sri-lanka",
    title: "What Is a Perch? Sri Lanka Land Measurement & Conversion Guide",
    seoTitle: "What Is a Perch in Sri Lanka? Sq.Ft, Acres & Roods Converter",
    seoDescription:
      "Exact Sri Lankan land measurements explained: 1 perch = 272.25 sq.ft (25.29 sqm), 40 perches = 1 rood, 160 perches = 1 acre, plus typical house plot sizes.",
    category: "Buying Land",
    readTime: "4 min read",
    datePublished: "2026-12-25",
    lastUpdated: "2026-12-25",
    directAnswer:
      "In Sri Lanka, one perch is a standard unit of land area equal to exactly 272.25 square feet (25.2929 square meters). Forty perches make one rood, and 160 perches (4 roods) make one acre—written on deeds and survey plans in A-R-P (Acres-Roods-Perches) format.",
    keywords: [
      "what is a perch Sri Lanka",
      "perch to square feet Sri Lanka",
      "how many perches in an acre Sri Lanka",
      "A R P land measurement Sri Lanka",
    ],
    sections: [
      {
        heading: "Quick Sri Lankan Land Conversion Reference",
        paragraphs: [
          "Sri Lankan survey plans and Title Deeds express land extent in Acres (A), Roods (R), and Perches (P). Memorizing these exact equivalents makes comparing per-perch prices effortless:",
        ],
        bullets: [
          "1 Perch = 272.25 sq.ft = 25.29 sq.m",
          "10 Perches = 2,722.5 sq.ft = 252.93 sq.m (standard urban residential plot)",
          "15 Perches = 4,083.75 sq.ft = 379.39 sq.m (comfortable family home + garden)",
          "20 Perches = 5,445 sq.ft = 505.86 sq.m (half a rood; spacious residential block)",
          "40 Perches = 1 Rood = 10,890 sq.ft = 1,011.71 sq.m (quarter acre)",
          "160 Perches = 4 Roods = 1 Acre = 43,560 sq.ft = 4,046.86 sq.m",
        ],
      },
      {
        heading: "How Many Perches Do You Need to Build a House?",
        paragraphs: [
          "Minimum buildable plot sizes vary by local council regulations (often 6–10 perches in urban UDA zones and 10–15 perches in semi-urban Pradeshiya Sabha areas). In Kegalle and Sabaragamuwa, buyers commonly favor 12 to 20 perches for a comfortable single- or two-storey home with parking and garden space.",
        ],
      },
    ],
    checklist: [
      "Convert A-R-P to total perches: (Acres × 160) + (Roods × 40) + Perches",
      "Use Win Win Solutions' free Acre–Rood–Perch Converter at /calculators",
      "Confirm whether a quoted price is 'per perch' or 'total land price'",
      "Verify minimum buildable plot size with the local Pradeshiya Sabha or UDA",
    ],
    faqs: [
      {
        question: "How many square feet is a 15-perch land in Sri Lanka?",
        answer:
          "A 15-perch land equals 4,083.75 square feet (approximately 379.4 square meters)—a popular size for a 3- or 4-bedroom family home in Kegalle and suburban Sri Lanka.",
      },
      {
        question: "How many perches are in 1 hectare?",
        answer:
          "One hectare equals 10,000 square meters, which is approximately 395.37 perches (or 2.471 acres).",
      },
      {
        question: "What does 0A-1R-10P mean on a deed?",
        answer:
          "0A-1R-10P means 0 Acres, 1 Rood (40 perches), and 10 Perches—giving a total land extent of 50 perches.",
      },
    ],
    relatedServiceSlug: "real-estate-land-sales",
    relatedLocationSlugs: ["kegalle", "kotiyakumbura"],
  },
  {
    slug: "how-to-choose-a-land-broker-sri-lanka",
    title: "How to Choose a Trustworthy Land Broker in Sri Lanka",
    seoTitle: "How to Choose a Reliable Land Broker in Sri Lanka",
    seoDescription:
      "How to evaluate a real estate broker in Sri Lanka: company registration, physical office, transparent brokerage terms, deed screening, and avoiding informal middlemen.",
    category: "Buying Land",
    readTime: "5 min read",
    datePublished: "2026-12-25",
    lastUpdated: "2026-12-25",
    directAnswer:
      "Choose a land broker in Sri Lanka who operates as a legally registered company with a verifiable physical office, screens deeds and survey plans before listing, discloses brokerage fees transparently in writing, and encourages independent notary verification. Avoid informal intermediaries who inflate asking prices secretly or resist sharing deed copies.",
    keywords: [
      "how to choose a land broker Sri Lanka",
      "land brokers Kegalle",
      "trusted real estate company Sri Lanka",
      "property brokerage Sri Lanka",
    ],
    sections: [
      {
        heading: "5 Criteria for Evaluating a Sri Lankan Real Estate Broker",
        paragraphs: [
          "Real estate transactions involve life savings. Working with an accountable, registered company dramatically lowers your risk of title surprises or price manipulation.",
        ],
        bullets: [
          "Verified Company Registration & Physical Office: Confirm a registered Private Limited entity (e.g., PV number) and an office you can actually visit.",
          "Direct Owner Mandate: Ensure the broker deals directly with the legal property owner rather than through a long chain of informal sub-brokers.",
          "Transparent Commission Terms: Standard brokerage in Sri Lanka is typically 3% paid transparently by agreement—never hidden markups added to the seller's price.",
          "Willingness to Share Documents: A trustworthy broker readily provides deed copies and survey plans for your notary's review once genuine buyer interest is established.",
          "Local District Knowledge: Local experts understand Pradeshiya Sabha rules, flood lines, school zones, and realistic per-perch prices in their district.",
        ],
      },
      {
        heading: "Why Buyers & Sellers Choose a Registered Local Firm",
        paragraphs: [
          "Unlike anonymous classified ads where deeds and ownership are unscreened, a registered regional company like Win Win Solutions Com (Pvt) Ltd (PV 00357665) in Kegalle conducts physical inspections, verifies seller identity, and stays accountable from first viewing through final deed handover.",
        ],
      },
    ],
    checklist: [
      "Verify the company's legal registration number and physical office address",
      "Confirm whether the broker has direct access to the titled owner",
      "Agree on commission terms clearly before marketing or viewing",
      "Insist on independent Attorney-at-Law / Notary title verification",
      "Keep all advance payments traceable through bank instruments and formal receipts",
    ],
    faqs: [
      {
        question: "What is the standard real estate broker commission in Sri Lanka?",
        answer:
          "Standard property brokerage commission in Sri Lanka is commonly 3% of the final sale price (usually payable by the seller upon successful transfer, or as otherwise agreed in writing).",
      },
      {
        question: "Should a broker object if I bring my own lawyer to check the deed?",
        answer:
          "Never. A legitimate brokerage welcomes your independent Attorney-at-Law & Notary Public reviewing the 30-year pedigree and survey plan.",
      },
      {
        question: "Does Win Win Solutions represent both land buyers and property sellers?",
        answer:
          "Yes. We help property owners verify, value, and market lands and houses, while helping buyers inspect verified properties across Kegalle, Sabaragamuwa, and Sri Lanka.",
      },
    ],
    relatedServiceSlug: "real-estate-land-sales",
    relatedLocationSlugs: ["kegalle", "warakapola"],
  },
  {
    slug: "is-land-a-good-investment-sri-lanka",
    title: "Is Land a Good Investment in Sri Lanka? Pros, Risks & Growth Corridors",
    seoTitle: "Is Land a Good Investment in Sri Lanka? Market & Risk Guide",
    seoDescription:
      "Objective guide to investing in land in Sri Lanka: capital appreciation drivers, expressway corridors like Kegalle & Warakapola, liquidity risks, and due diligence.",
    category: "Buying Land",
    readTime: "6 min read",
    datePublished: "2026-12-25",
    lastUpdated: "2026-12-25",
    directAnswer:
      "Clear-deed land in well-connected Sri Lankan growth corridors has historically served as a resilient long-term inflation hedge and wealth store, especially near expressways, highways, and regional towns like Kegalle, Warakapola, and Mawanella. However, land is illiquid in the short term, generates no passive rental yield when vacant, and requires strict title and zoning due diligence.",
    keywords: [
      "is land a good investment Sri Lanka",
      "land investment Sri Lanka",
      "best areas to buy land Sri Lanka",
      "Kegalle land investment",
    ],
    sections: [
      {
        heading: "Why Sri Lankan Investors Favor Clear-Deed Land",
        paragraphs: [
          "Unlike depreciating assets, finite residential and commercial land near transport corridors tends to hold real purchasing power over multi-year horizons.",
        ],
        bullets: [
          "Infrastructure Appreciation: Central Expressway interchanges (such as Mirigama and Pothuhera) and upgraded national highways steadily lift commuter demand in Kegalle and Sabaragamuwa.",
          "Low Holding Cost: Bare land carries minimal annual local authority rates compared to building maintenance.",
          "Flexible Future Use: Hold for resale, subdivide into residential blocks, build a family home, or develop commercial rental units.",
        ],
      },
      {
        heading: "Risks to Evaluate Before Investing",
        paragraphs: [
          "Smart land investing balances upside against practical risks:",
        ],
        bullets: [
          "Liquidity: Selling land at full market value can take several months—avoid investing emergency cash.",
          "Title & Encroachment Risks: Unmaintained plots without clear boundary walls or periodic visits risk boundary creep; always fence or clear periodically.",
          "Environmental & Zoning Limits: Avoid flood-prone paddy buffers or steep landslide-risk slopes without NBRO clearance.",
        ],
      },
    ],
    checklist: [
      "Prioritize clear Sinnakkara or Bim Saviya deeds eligible for buyer bank loans",
      "Target plots within 5–15 minutes of town schools, hospitals, or major highways",
      "Confirm 15–20 ft motorable access road, water, and electricity availability",
      "Hold a 3-to-7+ year investment horizon for healthy capital appreciation",
      "Maintain boundary markers and pay annual local council rates on time",
    ],
    faqs: [
      {
        question: "Is bare land or a built house a better investment in Sri Lanka?",
        answer:
          "Bare land requires less upkeep and lower initial capital for long-term appreciation, while a ready house in a town center like Kegalle or Kotiyakumbura can generate immediate rental income alongside land appreciation.",
      },
      {
        question: "Why are buyers shifting toward Kegalle and Warakapola for land investment?",
        answer:
          "Rising per-perch prices in Colombo and Gampaha combined with Central Expressway access via Mirigama make Kegalle, Warakapola, and Mawanella compelling for spacious, clear-deed plots at significantly lower entry costs.",
      },
      {
        question: "Can Win Win Solutions help develop and subdivide investment land?",
        answer:
          "Yes. Our Real Estate & Land Sales division handles contour surveying, council-approved block-out subdivisions, roadworks, and resale marketing.",
      },
    ],
    relatedServiceSlug: "real-estate-land-sales",
    relatedLocationSlugs: ["kegalle", "warakapola", "sabaragamuwa"],
  },
  {
    slug: "house-construction-cost-per-sqft-sri-lanka",
    title: "House Construction Cost Per Sq.Ft in Sri Lanka: Budgeting Guide",
    seoTitle: "House Construction Cost Per Sq.Ft in Sri Lanka (Estimates & BOQ)",
    seoDescription:
      "Indicative house construction cost per square foot in Sri Lanka across standard, mid-range, and modern finishes, cost drivers, and why an itemized BOQ matters.",
    category: "Construction & BOQ",
    readTime: "7 min read",
    datePublished: "2026-12-25",
    lastUpdated: "2026-12-25",
    directAnswer:
      "Approximate house construction costs in Sri Lanka typically range from LKR 12,000–16,000 per sq.ft for practical standard finishes, LKR 16,000–22,000 per sq.ft for mid-to-upper residential finishes, and LKR 22,000–30,000+ per sq.ft for custom architectural luxury builds (indicative estimates only). Final cost depends heavily on soil/foundation conditions, structural design, and brand selections.",
    statutoryNotice: ESTIMATE_NOTE_COST,
    keywords: [
      "house construction cost per sqft Sri Lanka",
      "cost to build a house in Sri Lanka",
      "house builders Kegalle",
      "turnkey house construction Sri Lanka",
    ],
    sections: [
      {
        heading: "Indicative Per-Sq.Ft Cost Tiers (Planning Estimates)",
        paragraphs: [
          "While no honest contractor quotes a final binding price purely from square footage without drawings, these approximate planning bands help homeowners set realistic expectations:",
        ],
        bullets: [
          "Standard Practical Finish (~LKR 12,000 – 16,000 / sq.ft): Functional single- or two-storey layout, local tiles, standard bathroom fittings, aluminum/timber doors, and cement-sand plaster.",
          "Modern Mid-to-Upper Finish (~LKR 16,000 – 22,000 / sq.ft): Upgraded porcelain tiles, branded bathware, engineered pantry cabinetry, modern facade detailing, and enhanced electrical/lighting provisions.",
          "Architectural / Luxury Finish (~LKR 22,000 – 30,000+ / sq.ft): Large structural spans, cantilevered slabs, designer timber/glass work, high-end fittings, and custom landscaping.",
        ],
      },
      {
        heading: "What Drives Your Real Build Cost Up or Down?",
        paragraphs: [
          "Two 2,000 sq.ft houses can differ by millions of rupees depending on engineering factors often missed in rough per-sq.ft quotes:",
        ],
        bullets: [
          "Site Topography & Retaining Walls: Hillside plots in Kegalle or Kandy often need extra excavation, retaining walls, or deeper reinforced foundations.",
          "Single-Storey vs. Two-Storey: A compact two-storey design reduces roof and foundation footprint per square foot compared to a sprawling single-storey house.",
          "Roof Type & Openings: Box-roof waterproofing vs. pitched timber/steel roof, plus large tempered-glass windows.",
          "External Works (Often Excluded from Sq.Ft Rates): Boundary parapet walls, gates, septic tanks/soakage pits, paving, and solar PV.",
        ],
      },
    ],
    checklist: [
      "Finalize architectural floor plans before asking contractors for binding quotes",
      "Insist on a line-by-line itemized BOQ rather than a vague per-sq.ft rate",
      "Clarify whether parapet walls, gates, pantry cupboards, and council fees are included",
      "Keep a 10%–15% contingency reserve for soil surprises or finish upgrades",
      "Tie contractor payments strictly to inspected construction milestones",
    ],
    faqs: [
      {
        question: "Why do two contractors quote very different per-sq.ft rates in Sri Lanka?",
        answer:
          "Lower per-sq.ft quotes frequently exclude boundary walls, pantry cupboards, lighting fixtures, soil excavation, or use lower-grade cement/steel/tile allowances. Comparing itemized BOQs with identical material specs is the only fair method.",
      },
      {
        question: "Does Win Win Solutions build houses in Kegalle and nearby districts?",
        answer:
          "Yes. Win Win Solutions provides custom architectural plans, itemized BOQs, council approvals, and turnkey residential construction across Kegalle, Kandy, Kurunegala, Gampaha, and Sri Lanka.",
      },
      {
        question: "How long does it take to build a 2,000 sq.ft house in Sri Lanka?",
        answer:
          "With approved plans and steady milestone funding, a 2,000 sq.ft residential build typically takes 9 to 14 months depending on weather, site access, and finish complexity.",
      },
    ],
    relatedServiceSlug: "house-construction-architecture",
    relatedLocationSlugs: ["kegalle", "mawanella", "kandy"],
  },
  {
    slug: "boq-for-house-construction-sri-lanka",
    title: "BOQ for House Construction in Sri Lanka: Complete Homeowner Guide",
    seoTitle: "BOQ for House Construction in Sri Lanka | What It Includes",
    seoDescription:
      "What a Bill of Quantities (BOQ) includes for house construction in Sri Lanka, how banks use BOQs for housing loans, and how to review contractor rates.",
    category: "Construction & BOQ",
    readTime: "6 min read",
    datePublished: "2026-12-25",
    lastUpdated: "2026-12-25",
    directAnswer:
      "A Bill of Quantities (BOQ) for house construction in Sri Lanka is an itemized document prepared by a Quantity Surveyor or engineering team that breaks down every work trade—earthworks, concrete, masonry, roofing, MEP, and finishes—with exact quantities, units, and LKR rates. It is essential for accurate budgeting, bank housing loans, and controlling contractor variations.",
    statutoryNotice: ESTIMATE_NOTE_COST,
    keywords: [
      "BOQ for house construction Sri Lanka",
      "house construction BOQ estimation Kegalle",
      "bank loan BOQ Sri Lanka",
      "quantity surveyor house estimate Sri Lanka",
    ],
    sections: [
      {
        heading: "Standard Trade Sections in a Sri Lankan House BOQ",
        paragraphs: [
          "A properly structured residential BOQ follows Sri Lankan SLS/ICTAD measurement conventions and groups costs transparently:",
        ],
        bullets: [
          "Preliminaries & Site Setup: Temporary water/power, site sheds, safety, and council inspections.",
          "Excavation & Substructure: Foundation trenches, rubble masonry, concrete footings, tie beams, and damp-proof course (DPC).",
          "Superstructure: Reinforced concrete columns/beams/slabs, brick or cement-block walls, and lintels.",
          "Roofing & Waterproofing: Timber or steel roof structure, sheets/tiles, gutters, and balcony/bathroom waterproofing.",
          "Doors, Windows & Carpentry: Treated timber or powder-coated aluminum frames, glass, and ironmongery.",
          "Plumbing, Drainage & Electrical (MEP): Concealed piping, septic/soakage pits, wiring, distribution boards, and earthing.",
          "Finishes & Prime Cost (PC) Sums: Plastering, floor/wall tiling, painting, sanitaryware, and pantry allowances.",
        ],
      },
      {
        heading: "Using a BOQ for Bank Construction Loans",
        paragraphs: [
          "Sri Lankan banks require an approved building plan plus a certified BOQ to calculate your housing loan entitlement and release staged tranches as construction progresses.",
        ],
      },
    ],
    checklist: [
      "Ensure the BOQ matches the final approved architectural and structural drawings",
      "Check Prime Cost (PC) allowances for tiles, bathware, and light fittings—ensure they reflect brands you actually want",
      "Verify whether SSCL/VAT and external works (parapet wall, gate, septic tank) are clearly stated",
      "Use the BOQ schedule to define your milestone payment stages",
      "Document any mid-build design changes as written Variation Orders before execution",
    ],
    faqs: [
      {
        question: "Can Win Win Solutions prepare an itemized BOQ for my house plan?",
        answer:
          "Yes. Our House Construction & Architecture division prepares detailed, rate-card itemized BOQs for both turnkey construction clients and bank housing loan applications.",
      },
      {
        question: "What is a Prime Cost (PC) Sum in a BOQ?",
        answer:
          "A Prime Cost (PC) Sum is a budget allowance set aside for client-selected items such as floor tiles, bathroom fittings, or light fixtures. If you choose items costing more or less than the PC rate, only the difference is adjusted.",
      },
      {
        question: "Do I need architectural drawings before preparing a BOQ?",
        answer:
          "Yes. An accurate BOQ requires scaled floor plans, elevations, and structural details so concrete volumes, steel weights, wall areas, and finish quantities can be measured precisely.",
      },
    ],
    relatedServiceSlug: "house-construction-architecture",
    relatedLocationSlugs: ["kegalle", "sabaragamuwa"],
  },
  {
    slug: "house-plan-design-and-pradeshiya-sabha-uda-approval",
    title: "House Plan Design & Pradeshiya Sabha / UDA Approval in Sri Lanka",
    seoTitle:
      "House Plan Design & Pradeshiya Sabha / UDA Approval Guide (Sri Lanka)",
    seoDescription:
      "How to design a compliant house plan and obtain Pradeshiya Sabha, Urban Council, or UDA building approval and COC in Sri Lanka—documents, setbacks, and timelines.",
    category: "Construction & BOQ",
    readTime: "6 min read",
    datePublished: "2026-12-25",
    lastUpdated: "2026-12-25",
    directAnswer:
      "Before building a house in Sri Lanka, your architectural plan must comply with local setback, light-and-ventilation, and plot-coverage regulations and receive formal building permit approval from the relevant Pradeshiya Sabha, Urban Council, Municipal Council, or UDA-declared authority. Once construction finishes, apply for a Certificate of Conformity (COC).",
    statutoryNotice: STATUTORY_NOTE_TAX_LEGAL,
    keywords: [
      "house plan design Sri Lanka",
      "Pradeshiya Sabha house plan approval",
      "UDA building approval Sri Lanka",
      "Certificate of Conformity COC Sri Lanka",
    ],
    sections: [
      {
        heading: "1. Design Compliance Rules to Get Right Early",
        paragraphs: [
          "Designing to local authority regulations from day one avoids costly redesigns and approval rejections:",
        ],
        bullets: [
          "Setbacks & Rear Space: Maintain required front building line, rear open space, and blind-wall/window boundary distances.",
          "Natural Light & Ventilation: Every habitable bedroom and living area must have compliant window openings facing open air.",
          "Plot Coverage & Floor Area: Observe maximum ground coverage rules, especially on smaller 6–10 perch urban plots.",
          "Structural Sign-Off: Multi-storey houses (or buildings above local sq.ft thresholds) require certification by a Chartered Civil/Structural Engineer.",
        ],
      },
      {
        heading: "2. Documents Required for Building Plan Approval",
        paragraphs: [
          "Submission requirements vary slightly by council, but typically include:",
        ],
        bullets: [
          "Completed building application form signed by the landowner.",
          "Certified copies of the Title Deed and council-approved Licensed Survey Plan.",
          "Scaled architectural plans (site plan, floor plans, elevations, cross-sections, septic/drainage layout) signed by a qualified architect/draftsperson/engineer.",
          "Street Line Certificate and latest local authority tax receipt.",
          "NBRO landslide clearance certificate where required for hilly/sloped terrain (common in parts of Kegalle, Mawanella, and Ratnapura).",
        ],
      },
    ],
    checklist: [
      "Check whether your land lies inside a UDA-declared zone or Pradeshiya Sabha area",
      "Verify Street Line and NBRO requirements before finalizing the floor plan",
      "Submit complete architectural + structural drawings with deed and survey plan",
      "Display/keep the approved building permit on site during construction",
      "Apply for your Certificate of Conformity (COC) upon completion",
    ],
    faqs: [
      {
        question: "How long does Pradeshiya Sabha or UDA house plan approval take?",
        answer:
          "Simple residential plans with complete paperwork often take 4 to 8 weeks, while plans requiring NBRO clearance, structural reviews, or committee referrals can take longer.",
      },
      {
        question: "Can I start building before my house plan is approved?",
        answer:
          "Starting construction without council approval risks stop-work notices, fines, inability to obtain a COC, and rejection of bank housing loans or utility connections.",
      },
      {
        question: "Does Win Win Solutions design house plans for council approval?",
        answer:
          "Yes. Our architecture and construction team prepares custom house plans and approval submission packs tailored for Kegalle, Sabaragamuwa, and islandwide local authorities.",
      },
    ],
    relatedServiceSlug: "house-construction-architecture",
    relatedLocationSlugs: ["kegalle", "mawanella", "ratnapura"],
  },
  {
    slug: "solar-panel-installation-cost-sri-lanka",
    title: "Solar Panel Installation Cost in Sri Lanka: Hybrid Packages, CEB/LECO & Guide",
    seoTitle: "Solar Panel Installation Cost in Sri Lanka | Hybrid & Battery Packages",
    seoDescription:
      "Compare hybrid & off-grid solar battery packages in Sri Lanka (FoxESS, Solis & GoodWe 5kWh–16kWh from LKR 1,182,000), Tier-1 panels, CEB/LECO schemes & installation costs.",
    category: "Solar & Energy",
    readTime: "7 min read",
    datePublished: "2026-12-25",
    lastUpdated: "2026-12-26",
    directAnswer:
      "Win Win Solutions offers hybrid and off-grid solar battery packages in Sri Lanka starting from LKR 1,182,000 for FoxESS Avocado P Series (5kW/10kW + 10kWh), LKR 1,386,000 for Solis or GoodWe 5kW + 5kWh hybrid packs, and LKR 2,048,000 for 5kW + 16kWh battery systems. Standard grid-tied setups without batteries generally range lower depending on system kW and site specs.",
    statutoryNotice:
      `${ESTIMATE_NOTE_COST} Package pricing is subject to site inspection, roof type, cable lengths, and current stock availability. Utility export tariffs and grid-connection rules under CEB and LECO are periodically updated by PUCSL—verify current tariff terms before committing.`,
    keywords: [
      "solar panel installation cost Sri Lanka",
      "hybrid solar package Sri Lanka",
      "5kW solar system price Sri Lanka",
      "Solis 5kW hybrid inverter price Sri Lanka",
      "GoodWe 5kW hybrid solar price Sri Lanka",
      "FoxESS Avocado P Series Sri Lanka",
      "16kWh solar battery price Sri Lanka",
      "CEB net metering net accounting Sri Lanka",
      "rooftop solar installation Kegalle",
    ],
    solarPackages: {
      heading: "Hybrid & Off-Grid Solar Battery Combo Packages",
      subheading:
        "Complete backup-ready solar solutions for homes and businesses across Kegalle and Sri Lanka—paired with Tier-1 solar panel brands, up to 25-year panel warranties, and ongoing after-sales maintenance.",
      items: [
        {
          id: "foxess-avocado-p-series",
          badge: "Battery Package • FoxESS",
          name: "FoxESS Avocado P Series",
          priceLkr: 1182000,
          priceLabel: "LKR 1,182,000",
          systemType: "Hybrid & Off-Grid Battery Storage",
          imageUrl: "/images/Solar/Hybrid-Off-Grid-Battery-Storage.webp",
          imageAlt:
            "FoxESS Avocado P Series hybrid and off-grid solar battery storage system installed on a home – Win Win Solutions",
          options: [
            "FoxESS Avocado P Series — 5kW Inverter + 10kWh Battery",
            "FoxESS Avocado P Series — 10kW Inverter + 10kWh Battery",
          ],
          idealFor: "Homes & businesses seeking compact, high-capacity 10kWh backup storage",
        },
        {
          id: "hybrid-5kwh-battery-pack",
          badge: "Most Popular • 5kWh Backup",
          name: "5kWh Hybrid Battery Package",
          priceLkr: 1386000,
          priceLabel: "LKR 1,386,000",
          systemType: "Hybrid Solar Inverter + 5kWh Battery",
          imageUrl: "/images/Solar/Hybrid-Solar-Inverter-5kWh-Battery.webp",
          imageAlt:
            "5kW hybrid solar inverter with 5kWh battery system installed on a residential property – Win Win Solutions",
          options: [
            "Solis 5kW Hybrid Inverter with 5kWh Battery System",
            "GoodWe 5kW Hybrid Inverter with GoodWe 5kWh Battery System",
          ],
          idealFor: "Typical family homes running essential loads, lighting & A/C backup",
          featured: true,
        },
        {
          id: "hybrid-16kwh-battery-pack",
          badge: "Maximum Backup • 16kWh",
          name: "16kWh Hybrid Battery Package",
          priceLkr: 2048000,
          priceLabel: "LKR 2,048,000",
          systemType: "Hybrid Solar Inverter + 16kWh Battery",
          imageUrl: "/images/Solar/Hybrid-Solar-Inverter-16kWh%20Battery.webp",
          imageAlt:
            "5kW hybrid solar inverter with 16kWh stacked lithium battery system – Win Win Solutions",
          options: [
            "Solis 5kW Hybrid Inverter with 16kWh Battery System",
            "GoodWe 5kW Hybrid Inverter with GoodWe 16kWh Battery System",
          ],
          idealFor: "Larger residences, offices & businesses needing extended night/outage autonomy",
        },
      ],
      panelBrands: ["JA Solar", "JinkoSolar", "AE Solar", "Trina Solar", "LONGi"],
      highlights: [
        "Up to 25-year solar panel performance warranty",
        "Continuous after-sales maintenance & technical support",
        "Sustainable, reliable clean energy",
        "Tailored for both homes and commercial businesses",
      ],
      note: "Final quotation depends on roof audit, solar panel brand/wattage selection, mounting structure, cable run distance, and CEB/LECO utility clearance requirements. Contact Win Win Solutions (+94 74 258 6690) for a confirmed site-specific quotation.",
    },
    sections: [
      {
        heading: "1. Standard Grid-Tied vs. Hybrid Battery Solar Costs",
        paragraphs: [
          "Grid-tied (on-grid) systems without battery storage remain the lowest upfront option for reducing CEB or LECO electricity bills—indicative planning bands sit roughly around LKR 650,000–950,000 for 3 kW, LKR 950,000–1,450,000 for 5 kW, and LKR 1,750,000–2,600,000 for 10 kW.",
          "If you also want uninterrupted backup power during grid outages, hybrid and off-grid combo packages (featured above, starting from LKR 1,182,000) combine smart hybrid inverters (FoxESS, Solis, or GoodWe) with lithium battery banks ranging from 5 kWh to 16 kWh.",
        ],
      },
      {
        heading: "2. Choosing Between CEB / LECO Solar Schemes",
        paragraphs: [
          "Sri Lanka's national grid supports three main rooftop solar connection models alongside hybrid/off-grid storage:",
        ],
        bullets: [
          "Net Metering: Excess daytime units are banked as energy credits to offset nighttime/monthly usage—ideal when your main goal is reducing a high monthly electricity bill to zero.",
          "Net Accounting: You consume your own solar power first, and excess exported units are paid at the applicable utility export tariff.",
          "Net Plus: All generated electricity is exported directly to the grid under a separate export meter, while your building pays its normal consumption bill.",
          "Hybrid / Off-Grid (Grid + Battery): Adds lithium battery storage (5 kWh, 10 kWh, or 16 kWh) to keep essential home or business circuits powered during power cuts.",
        ],
      },
      {
        heading: "3. Approximate System Sizing by Monthly Usage",
        paragraphs: [
          "In Sri Lanka's tropical sunshine, a well-oriented 1 kW rooftop system typically generates roughly 110–130 kWh per month depending on weather and shading:",
        ],
        bullets: [
          "3 kW System (~330–390 units/month): Suits smaller families with moderate appliance usage.",
          "5 kW System (~550–650 units/month): Most popular residential choice for homes with 1–2 A/C units—pairs well with 5 kWh, 10 kWh, or 16 kWh battery packs.",
          "10 kW Three-Phase System (~1,100–1,300 units/month): Ideal for large residences, guest houses, and small commercial premises.",
        ],
      },
    ],
    checklist: [
      "Check your last 6 months of CEB or LECO bills to size kW accurately",
      "Decide whether you need on-grid savings only or hybrid battery backup (5 kWh / 10 kWh / 16 kWh)",
      "Confirm roof angle, shading from nearby trees, and structural load capacity",
      "Verify Tier-1 panel brand (JA Solar, JinkoSolar, AE Solar, Trina Solar, or LONGi) and warranty terms",
      "Ensure DC/AC surge protection devices (SPDs) and proper earthing are included",
      "Confirm ongoing after-sales maintenance and CEB/LECO clearance support",
    ],
    faqs: [
      {
        question: "How much is a 5kW hybrid solar package with battery backup in Sri Lanka?",
        answer:
          "Win Win Solutions' featured hybrid battery packages start at LKR 1,182,000 for the FoxESS Avocado P Series (5kW/10kW + 10kWh battery), LKR 1,386,000 for a Solis or GoodWe 5kW hybrid inverter with a 5kWh battery, and LKR 2,048,000 for a Solis or GoodWe 5kW hybrid inverter with a 16kWh battery. Final pricing is confirmed after a roof and load inspection.",
      },
      {
        question: "Which solar panel brands are available with these packages?",
        answer:
          "Our solar installations support leading Tier-1 solar panel brands including JA Solar, JinkoSolar, AE Solar, Trina Solar, and LONGi, backed by up to 25-year panel performance warranties depending on the selected model.",
      },
      {
        question: "Does a standard grid-tied solar system work during a CEB power cut?",
        answer:
          "No. For utility line-worker safety, standard on-grid inverters shut down automatically during a grid outage. If you require backup power during blackouts, choose a hybrid or off-grid inverter package with lithium battery storage (5 kWh, 10 kWh, or 16 kWh).",
      },
      {
        question: "How long does CEB or LECO rooftop solar approval take?",
        answer:
          "Utility technical clearance and meter synchronization timelines depend on your local area engineer office and transformer capacity—typically ranging from 4 to 10 weeks from application.",
      },
      {
        question: "Does Win Win Solutions install solar systems in Kegalle and islandwide?",
        answer:
          "Yes. Our Engineering & Energy division coordinates roof audits, hybrid and grid-tied solar packages, surge protection, electrical wiring, ongoing after-sales maintenance, and CEB/LECO commissioning across Kegalle and Sri Lanka.",
      },
    ],
    relatedServiceSlug: "engineering-energy",
    relatedLocationSlugs: ["kegalle", "sabaragamuwa"],
  },
  {
    slug: "kegalle-land-buying-guide-prices-and-areas",
    title: "Kegalle Land Buying Guide: Top Areas, Prices & Practical Tips",
    seoTitle: "Kegalle Land Buying Guide: Best Areas, Perch Prices & Tips",
    seoDescription:
      "Complete guide to buying land and houses in Kegalle District—comparing Kegalle Town, Mawanella, Warakapola, Rambukkana, Kotiyakumbura & Uthuwankanda.",
    category: "Kegalle Market",
    readTime: "7 min read",
    datePublished: "2026-12-25",
    lastUpdated: "2026-12-25",
    directAnswer:
      "Kegalle District is one of Sri Lanka's best-value property corridors, linking Colombo and Kandy along the A1 Highway with Central Expressway access near Warakapola. Top residential and commercial pockets include Kegalle Town (Court Road / Kandewatta), Mawanella, Warakapola, Rambukkana, Kotiyakumbura, and Uthuwankanda—offering clear-deed plots and homes at far lower entry prices than Colombo or Kandy suburbs.",
    statutoryNotice:
      "Market Note: Land prices per perch in Kegalle vary widely by exact road frontage, slope, school-zone access, and deed status. Check our live Kegalle listings or contact our office for current verified comparables.",
    keywords: [
      "Kegalle land buying guide",
      "land for sale in Kegalle",
      "Kegalle land price per perch",
      "කෑගල්ල ඉඩම්",
      "ඉඩම් විකිණීමට",
      "idam wikunanawa Kegalle",
    ],
    sections: [
      {
        heading: "1. Comparing Kegalle District's Key Property Corridors",
        paragraphs: [
          "Whether Sri Lankan buyers search in English for 'land for sale in Kegalle' or in Sinhala/Singlish for 'කෑගල්ල ඉඩම්', 'ඉඩම් විකිණීමට', or 'idam wikunanawa', understanding Kegalle's sub-markets helps match location to lifestyle and budget:",
        ],
        bullets: [
          "Kegalle Town (Court Road / Kandewatta, Ranwala, Meepitiya): Premier residential and school zone with strong resale liquidity and walking-distance access to national schools, banks, and Kegalle Teaching Hospital.",
          "Warakapola & Ambepussa: Top choice for Western Province commuters thanks to quick access to the Mirigama Central Expressway interchange.",
          "Mawanella & Hingula: Busy A1 commercial hub with fast access toward Peradeniya and Kandy.",
          "Uthuwankanda & Mologoda: High-visibility A1 highway frontage suited to hotels, restaurants, showrooms, and scenic mixed properties.",
          "Kotiyakumbura & Galigamuwa (A21 Corridor): Calm, affordable residential family neighborhoods with convenient town amenities along the Kegalle–Avissawella road.",
          "Rambukkana & Pinnawala: Direct Main Line railway access combined with green residential plots and boutique hospitality potential.",
        ],
      },
      {
        heading: "2. What Determines Land Price Per Perch in Kegalle?",
        paragraphs: [
          "Within the same town, per-perch values can double or triple based on five tangible factors: distance to the A1/A21 highway, carpet-road access width, flat vs. steep hillside topography, clear Sinnakkara/Bim Saviya bank-loan title, and pipe-borne water plus 3-phase electricity availability.",
        ],
      },
      {
        heading: "3. Local Checks Unique to Kegalle & Sabaragamuwa",
        paragraphs: [
          "Because Kegalle combines lowland valleys and scenic foothills, experienced local buyers always check three extra details before finalizing:",
        ],
        bullets: [
          "NBRO Landslide Screening: Confirm whether sloped or hillside plots require National Building Research Organisation clearance prior to house construction.",
          "Drainage & Retaining Walls: Factor earthwork and retaining-wall costs into your total budget when comparing cheaper sloped plots against flat land.",
          "Local Authority Boundaries: Verify whether the property falls under Kegalle Urban Council or the respective Pradeshiya Sabha (e.g., Kegalle, Galigamuwa, Mawanella, Warakapola, or Rambukkana PS).",
        ],
      },
    ],
    checklist: [
      "Compare at least 2–3 Kegalle corridors against your daily commute and school needs",
      "Inspect road width, slope, drainage, and utilities physically on site",
      "Confirm Sinnakkara or Bim Saviya title with a 30-year Kegalle Land Registry search",
      "Check NBRO and Street Line status early for hillside or highway-frontage plots",
      "Visit Win Win Solutions at No. 08, Jubilee Shopping Mall, Kandy Road, Kegalle for verified local guidance",
    ],
    faqs: [
      {
        question: "Which areas in Kegalle are best for building a family home?",
        answer:
          "Kegalle Town (Court Road / Kandewatta, Ranwala, Meepitiya), Kotiyakumbura, Rambukkana, Mawanella, and Warakapola are among the most popular residential choices depending on whether you prioritize schools, rail access, or Colombo/Kandy commuting.",
      },
      {
        question: "Can I view verified houses and lands in Kegalle today?",
        answer:
          "Yes. Browse our live Kegalle listings on winwinsolutions.lk/locations/kegalle or message our Kegalle head office on WhatsApp (+94 74 258 6690) to arrange an accompanied site visit.",
      },
      {
        question: "Does Win Win Solutions assist Sinhala- and English-speaking buyers?",
        answer:
          "Yes. Our Kegalle team assists both local Sri Lankan and overseas buyers smoothly in English and Sinhala—by phone, WhatsApp, or in person at Jubilee Shopping Mall, Kandy Road, Kegalle.",
      },
    ],
    relatedServiceSlug: "real-estate-land-sales",
    relatedLocationSlugs: [
      "kegalle",
      "mawanella",
      "warakapola",
      "kotiyakumbura",
      "uthuwankanda",
    ],
  },
];

export function findGuideBySlug(slug: string): KnowledgeGuide | undefined {
  return KNOWLEDGE_GUIDES.find((g) => g.slug === slug);
}
