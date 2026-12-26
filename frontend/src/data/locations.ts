import type { FaqEntry } from "@/lib/schema";
import type { UnifiedListing } from "@/lib/listings";

export type LocationTier = "tier1" | "tier3";
export type LocationScope = "town" | "district" | "province";

export interface LocationConfig {
  slug: string;
  name: string;
  tier: LocationTier;
  scope: LocationScope;
  district: string;
  province: string;
  matchTokens: string[];
  seoTitle: string;
  seoDescription: string;
  h1: string;
  directAnswer: string;
  intro: string;
  localHighlights: string[];
  connectivityNotes: string;
  buyerTips: string;
  faqs: FaqEntry[];
}

export const TIER_1_LOCATIONS: LocationConfig[] = [
  {
    slug: "kegalle",
    name: "Kegalle",
    tier: "tier1",
    scope: "district",
    district: "Kegalle",
    province: "Sabaragamuwa Province",
    matchTokens: ["kegalle", "kandewatta", "court road", "galigamuwa"],
    seoTitle: "Land & Properties for Sale in Kegalle | Win Win Solutions",
    seoDescription:
      "Browse clear-deed lands, houses, and commercial properties for sale in Kegalle District with Win Win Solutions (PV 00357665). Local Kegalle office & legal guidance.",
    h1: "Land & Properties for Sale in Kegalle",
    directAnswer:
      "Win Win Solutions lists verified residential lands, family houses, and commercial properties in Kegalle Town and across Kegalle District, supported by our head office at No. 08, Jubilee Shopping Mall, Kandy Road, Kegalle. Every listing is screened for clear Sinnakkara or Bim Saviya deeds, road access, and bank-loan eligibility.",
    intro:
      "Positioned directly along the A1 Colombo–Kandy Highway roughly 78 km from Colombo and 40 km from Kandy, Kegalle combines central-island accessibility with quieter, elevated residential living. Demand is strongest around Kegalle Town (Court Road / Kandewatta, Meepitiya, Ranwala, and Kegalle–Polgahawela road), where proximity to national schools such as Kegalu Vidyalaya and St. Joseph's Balika, Kegalle Teaching Hospital, and major banks supports steady long-term appreciation.",
    localHighlights: [
      "Direct A1 Colombo–Kandy highway corridor linking Western and Central Provinces",
      "Strong residential neighborhoods including Court Road (Kandewatta), Ranwala, and Meepitiya",
      "Access to leading national schools, Kegalle Teaching Hospital, courts, and major banks",
      "High-elevation plots with lower flood risk and clear pipe-borne water / 3-phase power availability",
    ],
    connectivityNotes:
      "Approximately 1.5–2 hours to Colombo via the A1 highway or Central Expressway (Mirigama/Pothuhera interchanges) and 50–60 minutes to Kandy City.",
    buyerTips:
      "In Kegalle District, buyers should pay special attention to plot slope, retaining-wall requirements on hillside residential lands, Pradeshiya Sabha or Urban Council street-line clearances, and 30-year title extracts at the Kegalle Land Registry.",
    faqs: [
      {
        question: "What affects land price per perch in Kegalle?",
        answer:
          "Land prices in Kegalle vary significantly based on distance to Kegalle Town center, frontage on the A1 Colombo–Kandy road, carpet-road width, elevation, school-zone proximity, and whether the plot has clear Sinnakkara or Bim Saviya title eligible for bank loans.",
      },
      {
        question: "Where is Win Win Solutions' Kegalle office located?",
        answer:
          "Our head office is located at No. 08, Jubilee Shopping Mall, Kandy Road, Kegalle 71000. We are open Mon – Fri 9:00 AM – 4:30 PM and Sat 9:00 AM – 12:00 PM.",
      },
      {
        question: "Can I get help with house construction after buying land in Kegalle?",
        answer:
          "Yes. Win Win Solutions provides architectural plans, Pradeshiya Sabha / Urban Council approval packs, itemized BOQ estimates, and turnkey house construction across Kegalle District.",
      },
    ],
  },
  {
    slug: "mawanella",
    name: "Mawanella",
    tier: "tier1",
    scope: "town",
    district: "Kegalle",
    province: "Sabaragamuwa Province",
    matchTokens: ["mawanella", "hingula", "aluthnuwara", "aranayake"],
    seoTitle: "Land & Houses for Sale in Mawanella | Win Win Solutions",
    seoDescription:
      "Explore verified bare lands, residential homes, and commercial plots in Mawanella along the Colombo–Kandy corridor. Clear deeds & local Kegalle brokerage support.",
    h1: "Land & Properties for Sale in Mawanella",
    directAnswer:
      "Mawanella is one of Kegalle District's busiest commercial and residential hubs along the A1 Colombo–Kandy Highway, just west of Kadugannawa Pass. Win Win Solutions helps buyers find clear-deed residential plots, houses, and commercial frontage around Mawanella, Hingula, and Hemmathagama.",
    intro:
      "Sitting between Kegalle Town and Kadugannawa, Mawanella is known for vibrant retail trade, spice and wholesale commerce, and strong commuter links to both Peradeniya and Kandy. Buyers seeking value-for-money residential plots with cooler hill-border breezes often compare Mawanella, Hingula, and Aluthnuwara against pricier Peradeniya suburbs.",
    localHighlights: [
      "Major commercial trading town on the A1 Colombo–Kandy Highway",
      "Convenient 25–35 minute drive to Peradeniya University & Kandy outskirts",
      "Active commercial demand along Mawanella–Hemmathagama and Mawanella–Rambukkana roads",
      "Growing residential subdivisions in Hingula, Aluthnuwara, and Uthuwankanda borders",
    ],
    connectivityNotes:
      "Located ~12 km east of Kegalle Town and ~25 km west of Kandy on the A1 highway, with frequent intercity bus services.",
    buyerTips:
      "Check Pradeshiya Sabha street-line and building-line reservations carefully on plots bordering the A1 highway or Mawanella–Aranayake road, and confirm whether hillside plots require NBRO landslide clearance.",
    faqs: [
      {
        question: "Why is Mawanella popular for commercial and residential property buyers?",
        answer:
          "Mawanella combines strong retail footfall along the A1 highway with faster commuting distance to Peradeniya and Kandy, making both town commercial plots and quieter outer residential blocks attractive investments.",
      },
      {
        question: "Do I need NBRO clearance when building on hilly land near Mawanella?",
        answer:
          "For sloped or hilly plots in Kegalle District, the local Pradeshiya Sabha may require an NBRO (National Building Research Organisation) site clearance before approving house plans. Our team checks this early during land screening.",
      },
    ],
  },
  {
    slug: "warakapola",
    name: "Warakapola",
    tier: "tier1",
    scope: "town",
    district: "Kegalle",
    province: "Sabaragamuwa Province",
    matchTokens: ["warakapola", "ambepussa", "nelundeniya", "tholangamuwa"],
    seoTitle: "Land & Properties for Sale in Warakapola | Win Win Solutions",
    seoDescription:
      "Find clear-deed lands and homes in Warakapola, Ambepussa & Nelundeniya near the Central Expressway gateway. Verified brokerage by Win Win Solutions Kegalle.",
    h1: "Land & Properties for Sale in Warakapola",
    directAnswer:
      "Warakapola is the western gateway to Kegalle District along the A1 highway, prized by Colombo and Gampaha commuters for its quick access to the Mirigama Central Expressway interchange. Win Win Solutions assists buyers and sellers with clear-deed lands, coconut/mixed estates, and family homes across Warakapola and Ambepussa.",
    intro:
      "As the first major town entering Sabaragamuwa Province from Western Province, Warakapola benefits directly from Central Expressway connectivity via Mirigama (~12–15 minutes away). Areas like Ambepussa, Tholangamuwa, and Nelundeniya attract both families relocating outside congested Gampaha suburbs and investors looking for spacious 15–40 perch plots at far more accessible per-perch prices.",
    localHighlights: [
      "Fast access to Mirigama Central Expressway interchange for Colombo/Katunayake commuters",
      "Direct junction connecting A1 Colombo–Kandy Road and A6 Ambepussa–Kurunegala Road",
      "Generous residential and coconut/cultivated land parcels around Ambepussa and Nelundeniya",
      "Strong rental and resale appeal driven by Western–Sabaragamuwa commuter spillover",
    ],
    connectivityNotes:
      "Approximately 55 km from Colombo via A1 or faster via the Mirigama Central Expressway entrance, and ~22 km west of Kegalle Town.",
    buyerTips:
      "Verify whether agricultural or former estate lands carry clear Sinnakkara title rather than restricted LDO/Swarnabhoomi permits, especially if you plan to finance the purchase through a Sri Lankan bank.",
    faqs: [
      {
        question: "How far is Warakapola from the Central Expressway?",
        answer:
          "Warakapola sits roughly 12 to 15 minutes from the Mirigama interchange on the Central Expressway (E04), making it one of the most convenient Kegalle District towns for Colombo and Gampaha commuters.",
      },
      {
        question: "Can Win Win Solutions source unlisted land in Warakapola or Ambepussa?",
        answer:
          "Yes. Contact our Kegalle desk via WhatsApp on +94 74 258 6690 with your preferred perch extent and LKR budget, and we will match you with verified off-market and active owner listings.",
      },
    ],
  },
  {
    slug: "rambukkana",
    name: "Rambukkana",
    tier: "tier1",
    scope: "town",
    district: "Kegalle",
    province: "Sabaragamuwa Province",
    matchTokens: ["rambukkana", "pinnawala", "kadigamuwa"],
    seoTitle: "Land & Properties for Sale in Rambukkana & Pinnawala | Win Win Solutions",
    seoDescription:
      "Verified residential lands, eco-tourism plots, and houses for sale in Rambukkana and Pinnawala, Kegalle District. Guided title checks & construction support.",
    h1: "Land & Properties for Sale in Rambukkana & Pinnawala",
    directAnswer:
      "Rambukkana is a well-connected railway and tourism-corridor town in Kegalle District, famous for the nearby Pinnawala Elephant Orphanage and direct Main Line train links to Colombo Fort and Kandy. Win Win Solutions handles residential lands, tourism-friendly plots, and family homes across Rambukkana.",
    intro:
      "Located just north of Kegalle Town, Rambukkana serves as a major Sri Lanka Railways Main Line hub while anchoring the Pinnawala tourism belt. Quiet residential zones along the Rambukkana–Kegalle and Rambukkana–Kurunegala roads appeal to railway commuters, hospitality investors exploring boutique villas/homestays, and families seeking green surroundings close to Kegalle schools.",
    localHighlights: [
      "Direct Main Line railway station connecting Colombo Fort, Polgahawela, Peradeniya & Kandy",
      "Proximity to Pinnawala Elephant Orphanage and boutique hospitality / eco-villa potential",
      "Peaceful residential plots with fertile soil, well water, and scenic hill views",
      "Easy 15–20 minute drive to Kegalle Town administrative and school centers",
    ],
    connectivityNotes:
      "~11 km north of Kegalle Town with direct train connections to Colombo Fort and Kandy, plus road access toward Mawanella and Kurunegala.",
    buyerTips:
      "If purchasing near riverbanks or low-lying paddy borders around Rambukkana and Pinnawala, verify flood levels, Agrarian Services boundaries, and road reservation widths before closing.",
    faqs: [
      {
        question: "Is Rambukkana a good area for residential or boutique tourism investment?",
        answer:
          "Yes. Rambukkana offers strong Main Line rail connectivity for daily commuters alongside steady visitor traffic around Pinnawala, making clear-deed plots near main access roads versatile for homes or guest villas.",
      },
      {
        question: "Does Win Win Solutions verify survey plans for Rambukkana lands?",
        answer:
          "Yes. We review licensed survey plans, Pradeshiya Sabha approvals, and deed pedigrees before recommending any plot or coordinating a buyer inspection.",
      },
    ],
  },
  {
    slug: "kotiyakumbura",
    name: "Kotiyakumbura",
    tier: "tier1",
    scope: "town",
    district: "Kegalle",
    province: "Sabaragamuwa Province",
    matchTokens: ["kotiyakumbura", "galigamuwa", "ruwanwella", "yatiyantota"],
    seoTitle: "Land & Houses for Sale in Kotiyakumbura, Kegalle | Win Win Solutions",
    seoDescription:
      "Browse verified houses and clear-deed lands in Kotiyakumbura and along the Kegalle–Avissawella (A21) corridor. Local Kegalle brokerage by Win Win Solutions.",
    h1: "Land & Houses for Sale in Kotiyakumbura, Kegalle",
    directAnswer:
      "Kotiyakumbura is a fast-developing residential town along the Kegalle–Avissawella (A21) main road in Kegalle District, offering affordable family homes and lush land plots within easy reach of Kegalle, Ruwanwella, and Avissawella. Win Win Solutions actively markets verified houses and clear-deed lands in Kotiyakumbura.",
    intro:
      "Strategically positioned on the Kegalle–Bulathkohupitiya–Avissawella corridor, Kotiyakumbura provides direct bus connectivity south toward Avissawella and Colombo via the High Level / Low Level routes and north into Kegalle Town. Buyers appreciate the town's calm residential streets, walking-distance access to schools, banks, and markets, and substantially stronger value per perch compared to inner Colombo suburbs.",
    localHighlights: [
      "Direct positioning along the Kegalle–Avissawella (A21) regional transport artery",
      "Everyday town amenities—schools, supermarkets, medical clinics & banks—within walking distance",
      "Attractive pricing for move-in family homes and 15–30 perch residential plots",
      "Access to both Kegalle Town (~15 km) and Ruwanwella / Avissawella employment centers",
    ],
    connectivityNotes:
      "Located roughly 15 km south of Kegalle Town along the A21 Kegalle–Avissawella road, linking Kegalle with Ruwanwella, Yatiyantota, and Avissawella.",
    buyerTips:
      "When evaluating ready-built houses near Kotiyakumbura Town, inspect pipe-borne water vs. well-water reliability, boundary walls, approved building plans, and bank-loan deed eligibility.",
    faqs: [
      {
        question: "What types of properties are available in Kotiyakumbura?",
        answer:
          "Kotiyakumbura features move-in 3-bedroom family houses near town amenities, clear-deed residential land blocks, and mixed rubber/coconut agricultural plots along the Kegalle–Avissawella road.",
      },
      {
        question: "How can I arrange a site visit to a property in Kotiyakumbura?",
        answer:
          "Message Win Win Solutions on WhatsApp at +94 74 258 6690 or call +94 76 251 0250 / +94 70 150 4210 to schedule an accompanied inspection from our Kegalle head office.",
      },
    ],
  },
  {
    slug: "uthuwankanda",
    name: "Uthuwankanda",
    tier: "tier1",
    scope: "town",
    district: "Kegalle",
    province: "Sabaragamuwa Province",
    matchTokens: ["uthuwankanda", "mologoda", "molagoda", "utuwankanda"],
    seoTitle:
      "Land & Commercial Properties in Uthuwankanda & Mologoda | Win Win Solutions",
    seoDescription:
      "Prime Colombo–Kandy (A1) main-road commercial properties, hospitality investments, and scenic residential lands in Uthuwankanda and Mologoda, Kegalle.",
    h1: "Properties & Land for Sale in Uthuwankanda & Mologoda",
    directAnswer:
      "Uthuwankanda and Mologoda sit directly on the scenic A1 Colombo–Kandy Highway between Kegalle Town and Mawanella, famous for iconic Uthuwankanda Rock views and high-visibility highway frontage. Win Win Solutions offers verified commercial, hospitality, and residential properties across Uthuwankanda and Mologoda.",
    intro:
      "Just minutes from both Kegalle Town and Mawanella, the Uthuwankanda–Mologoda stretch of the A1 Colombo–Kandy Highway carries continuous inter-provincial traffic between Western and Central Sri Lanka. This dual advantage creates strong commercial value for hotels, restaurants, showrooms, and mixed residential-commercial estates while offering dramatic hill views for private homes.",
    localHighlights: [
      "High-visibility A1 Colombo–Kandy Main Road frontage between Kegalle and Mawanella",
      "Iconic Uthuwankanda Rock backdrop appealing to tourism, hospitality & restaurant concepts",
      "Quick 10–15 minute access to Kegalle Town center and Mawanella commercial hub",
      "Strong long-term capital appreciation along one of Sri Lanka's busiest national highways",
    ],
    connectivityNotes:
      "Directly on the A1 Colombo–Kandy Highway, approximately 7–8 km east of Kegalle Town and ~5 km west of Mawanella.",
    buyerTips:
      "For commercial or hospitality properties along the A1 highway in Uthuwankanda and Mologoda, always confirm Road Development Authority (RDA) road-widening lines, parking setback space, and commercial utility connections (3-phase electricity and water supply).",
    faqs: [
      {
        question: "Why is Uthuwankanda attractive for commercial and hotel properties?",
        answer:
          "Uthuwankanda sits directly on the A1 Colombo–Kandy Highway with heavy tourist and intercity traffic, iconic mountain views, and close proximity to both Kegalle and Mawanella.",
      },
      {
        question: "Are there active properties listed in Uthuwankanda with Win Win Solutions?",
        answer:
          "Yes. Check the live listings on this page or message our Kegalle desk on WhatsApp (+94 74 258 6690) for current highway-frontage commercial and residential opportunities in Uthuwankanda and Mologoda.",
      },
    ],
  },
  {
    slug: "polgahawela",
    name: "Polgahawela",
    tier: "tier1",
    scope: "town",
    district: "Kurunegala",
    province: "North Western Province",
    matchTokens: ["polgahawela", "pothuhera", "godawela"],
    seoTitle: "Land & Properties for Sale in Polgahawela | Win Win Solutions",
    seoDescription:
      "Verified bare lands, family houses, and commercial properties in Polgahawela near the Main Line railway junction & Kegalle border. Clear deeds & brokerage support.",
    h1: "Land & Properties for Sale in Polgahawela",
    directAnswer:
      "Polgahawela is a major railway junction and commercial corridor on the Kurunegala–Kegalle border, offering fast Main Line train connections to Colombo, Kandy, and Kurunegala. Win Win Solutions assists buyers and sellers with clear-deed lands, residential plots, and houses across Polgahawela, supported directly from our nearby Kegalle head office.",
    intro:
      "Located roughly 15 km north of Kegalle Town along the Kegalle–Polgahawela road and linked to the Central Expressway via nearby interchanges, Polgahawela attracts daily commuters, railway travelers, and families seeking spacious flat residential plots at accessible prices compared to inner Kurunegala or Gampaha suburbs.",
    localHighlights: [
      "Major Sri Lanka Railways junction connecting Colombo Fort, Kandy, Rambukkana & Kurunegala",
      "Direct road link to Kegalle Town (~20 minutes) and Pothuhera / Central Expressway corridor",
      "Flat residential plots and town-border commercial opportunities with reliable utilities",
      "Strong commuter rental demand backed by schools, banks, and expanding retail centers",
    ],
    connectivityNotes:
      "Approximately 15 km from Kegalle Town and ~20 km south of Kurunegala via the A6/Polgahawela–Kegalle corridor, with direct Main Line & Northern Line rail service.",
    buyerTips:
      "Confirm Pradeshiya Sabha / Urban Council street-line limits near railway crossings and main roads, check low-lying paddy borders for drainage, and verify 30-year Land Registry extracts before paying an advance.",
    faqs: [
      {
        question: "Why is Polgahawela popular with Colombo and Kandy commuters?",
        answer:
          "Polgahawela Junction sits at the split of Sri Lanka's Main Line and Northern Line railways while linking directly to Kegalle and Kurunegala by road, giving commuters fast access in multiple directions at much lower land prices per perch.",
      },
      {
        question: "Does Win Win Solutions handle land sales and house construction in Polgahawela?",
        answer:
          "Yes. From our nearby Kegalle head office, we manage verified property brokerage, clear-deed screening, custom house plans, itemized BOQs, and solar installations across Polgahawela and bordering Kurunegala towns.",
      },
    ],
  },
  {
    slug: "nelundeniya",
    name: "Nelundeniya",
    tier: "tier1",
    scope: "town",
    district: "Kegalle",
    province: "Sabaragamuwa Province",
    matchTokens: ["nelundeniya", "nelumdeniya"],
    seoTitle: "Land & Properties for Sale in Nelundeniya, Kegalle | Win Win Solutions",
    seoDescription:
      "Explore clear-deed lands, residential plots, and houses in Nelundeniya along the A1 Colombo–Kandy highway in Kegalle District. Guided by Win Win Solutions.",
    h1: "Land & Properties for Sale in Nelundeniya",
    directAnswer:
      "Nelundeniya sits right along the A1 Colombo–Kandy Highway between Warakapola and Kegalle Town in Kegalle District, offering quiet residential plots and convenient highway access toward Colombo, Mirigama, and Kegalle. Win Win Solutions screens Nelundeniya listings for clear deeds, legal road access, and bank-loan eligibility.",
    intro:
      "Positioned in a fast-growing commuter pocket of western Kegalle District, Nelundeniya appeals to buyers looking for peaceful greenery, generous 15–30 perch plots, and straightforward access to both Warakapola's Central Expressway gateway (via Mirigama) and Kegalle Town's schools and hospitals.",
    localHighlights: [
      "Direct A1 Colombo–Kandy Highway access between Warakapola and Kegalle Town",
      "Convenient commuting distance to the Mirigama Central Expressway interchange",
      "Quiet residential surroundings with coconut/mixed estates and fertile well-water plots",
      "Attractive per-perch value compared to inner Western Province towns",
    ],
    connectivityNotes:
      "Located on the A1 highway roughly 9–10 km west of Kegalle Town and ~12 km east of Warakapola, with frequent Colombo–Kandy intercity bus connectivity.",
    buyerTips:
      "Verify Road Development Authority (RDA) highway reservation lines for plots directly fronting the A1 road, and ensure residential side-road plots have a clearly marked 12–15 ft legal access road on the survey plan.",
    faqs: [
      {
        question: "How far is Nelundeniya from Kegalle Town and Warakapola?",
        answer:
          "Nelundeniya sits directly on the A1 highway roughly 15 minutes west of Kegalle Town and around 15–20 minutes east of Warakapola, making it convenient for both directions.",
      },
      {
        question: "Can Win Win Solutions help me buy or sell land in Nelundeniya?",
        answer:
          "Yes. Contact our Kegalle desk via WhatsApp on +94 74 258 6690 for verified Nelundeniya listings or to list your property with clear-deed screening.",
      },
    ],
  },
  {
    slug: "alawwa",
    name: "Alawwa",
    tier: "tier1",
    scope: "town",
    district: "Kurunegala",
    province: "North Western Province",
    matchTokens: ["alawwa", "boyawalana", "ambepussa"],
    seoTitle: "Land & Properties for Sale in Alawwa | Win Win Solutions",
    seoDescription:
      "Verified bare lands, estates, and houses in Alawwa along the A6 Ambepussa–Kurunegala highway and Main Line railway. Clear-deed guidance from Win Win Solutions.",
    h1: "Land & Properties for Sale in Alawwa",
    directAnswer:
      "Alawwa is a scenic, well-connected town on the A6 Ambepussa–Kurunegala Highway and Sri Lanka Railways Main Line, bordering Kegalle District near Warakapola and Polgahawela. Win Win Solutions supports buyers and property owners in Alawwa with clear-deed brokerage, land valuation, and construction planning.",
    intro:
      "Set along the banks of the Maha Oya corridor between Ambepussa and Polgahawela, Alawwa combines lush residential estates, coconut lands, and strong daily rail access to Colombo Fort, Gampaha, and Kurunegala. Rising Western Province land prices continue to push commuters and family homebuilders toward spacious clear-deed plots in Alawwa.",
    localHighlights: [
      "Direct A6 highway frontage and Alawwa Main Line railway station linking Colombo & Kurunegala",
      "Easy connection toward Mirigama Central Expressway entrance via Ambepussa/Warakapola",
      "Spacious residential blocks and fertile coconut/mixed plantation lands",
      "Minutes from both Warakapola (Kegalle border) and Polgahawela town centers",
    ],
    connectivityNotes:
      "Located on the A6 Ambepussa–Kurunegala road roughly 10 km north of Ambepussa/Warakapola and ~12 km southwest of Polgahawela Junction.",
    buyerTips:
      "For lands located close to the Maha Oya or low-lying streams around Alawwa, always inspect historical flood lines, bank erosion setbacks, and Pradeshiya Sabha drainage approvals before purchasing.",
    faqs: [
      {
        question: "Is Alawwa well connected for Colombo and Kurunegala commuters?",
        answer:
          "Yes. Alawwa offers both Main Line railway access and direct A6 highway bus links toward Ambepussa, Warakapola, Mirigama (Central Expressway), Polgahawela, and Kurunegala.",
      },
      {
        question: "How can I list or request properties in Alawwa?",
        answer:
          "Message Win Win Solutions on WhatsApp (+94 74 258 6690) or submit your property through our Sell Your Land page for direct verification and buyer matching.",
      },
    ],
  },
  {
    slug: "galigamuwa",
    name: "Galigamuwa",
    tier: "tier1",
    scope: "town",
    district: "Kegalle",
    province: "Sabaragamuwa Province",
    matchTokens: ["galigamuwa", "galigamuwa town"],
    seoTitle: "Land & Houses for Sale in Galigamuwa, Kegalle | Win Win Solutions",
    seoDescription:
      "Browse clear-deed lands and residential houses in Galigamuwa at the Kegalle–Avissawella (A21) junction along the A1 highway. Local Kegalle brokerage support.",
    h1: "Land & Properties for Sale in Galigamuwa",
    directAnswer:
      "Galigamuwa sits at the strategic junction of the A1 Colombo–Kandy Highway and the A21 Kegalle–Avissawella Road, just minutes west of Kegalle Town. Win Win Solutions helps buyers and sellers trade verified residential plots, family homes, and commercial junction properties across Galigamuwa.",
    intro:
      "Because every journey between Colombo/Warakapola and Ruwanwella/Kotiyakumbura/Avissawella connects through Galigamuwa Town, the area benefits from strong commercial visibility and fast access to Kegalle's schools, hospitals, and banks. Nearby residential lanes offer calmer elevated living within a 5–10 minute drive of Kegalle Town center.",
    localHighlights: [
      "Key A1 (Colombo–Kandy) and A21 (Kegalle–Avissawella) highway junction just west of Kegalle",
      "Only 5–10 minutes from Kegalle Town schools, Teaching Hospital, and banks",
      "Strong residential and light-commercial demand serving commuters to Avissawella & Colombo",
      "Managed locally under Galigamuwa Pradeshiya Sabha with clear utility access",
    ],
    connectivityNotes:
      "Approximately 4–5 km west of Kegalle Town directly on the A1 highway at the start of the A21 route to Kotiyakumbura, Ruwanwella, and Avissawella.",
    buyerTips:
      "Confirm whether your plot falls under Galigamuwa Pradeshiya Sabha street-line and building-line rules, especially near the A1/A21 junction, and verify 30-year title extracts at the Kegalle Land Registry.",
    faqs: [
      {
        question: "How close is Galigamuwa to Kegalle Town?",
        answer:
          "Galigamuwa Town is only about 4–5 km (roughly 5–10 minutes) west of Kegalle Town center along the A1 Colombo–Kandy Highway.",
      },
      {
        question: "Does Win Win Solutions inspect properties in Galigamuwa?",
        answer:
          "Yes. Our Kegalle head office is minutes away at Jubilee Shopping Mall, Kandy Road, Kegalle, allowing rapid accompanied inspections and deed verification in Galigamuwa.",
      },
    ],
  },
  {
    slug: "dewalegama",
    name: "Dewalegama",
    tier: "tier1",
    scope: "town",
    district: "Kegalle",
    province: "Sabaragamuwa Province",
    matchTokens: ["dewalegama", "dewalegama junction"],
    seoTitle: "Land & Properties for Sale in Dewalegama, Kegalle | Win Win Solutions",
    seoDescription:
      "Find clear-deed lands and family homes in Dewalegama, Kegalle District—close to Kegalle Town and Rambukkana. Verified brokerage by Win Win Solutions (PV 00357665).",
    h1: "Land & Properties for Sale in Dewalegama",
    directAnswer:
      "Dewalegama is a peaceful residential area in Kegalle District located right along the corridor linking Kegalle Town with Rambukkana and Pinnawala. Win Win Solutions assists buyers and owners in Dewalegama with clear-deed land sales, residential houses, and turnkey construction support from our Kegalle head office.",
    intro:
      "Positioned minutes north of Kegalle Town, Dewalegama offers lush greenery, calm family neighborhoods, and easy access to both Kegalle's leading schools and the Main Line railway station at Rambukkana. Buyers seeking larger 15–30 perch plots outside dense town traffic frequently consider Dewalegama for building their permanent family residence.",
    localHighlights: [
      "Minutes from Kegalle Town schools, courts, hospitals, and commercial centers",
      "Convenient road connection north toward Rambukkana Main Line railway station & Pinnawala",
      "Quiet residential character ideal for family homes and garden plots",
      "Clear groundwater/pipe-borne water availability and established electricity corridors",
    ],
    connectivityNotes:
      "Located just north of Kegalle Town (~4–6 km) along the Kegalle–Rambukkana route, providing quick access to both the A1 highway and Main Line rail.",
    buyerTips:
      "Check access-road width (ideally 12–15 ft+ for bank loans), plot drainage/slope during monsoon periods, and approved survey plan seals before committing to a purchase.",
    faqs: [
      {
        question: "Why choose Dewalegama for building a family home?",
        answer:
          "Dewalegama offers quieter green surroundings and larger plot sizes while keeping Kegalle Town's schools, hospitals, and Rambukkana railway station within an easy 10–15 minute drive.",
      },
      {
        question: "Can Win Win Solutions build my house on land in Dewalegama?",
        answer:
          "Yes. We provide custom architectural house plans, itemized BOQ estimation, council approval guidance, and turnkey residential construction throughout Dewalegama and Kegalle District.",
      },
    ],
  },
  {
    slug: "ratnapura",
    name: "Ratnapura",
    tier: "tier1",
    scope: "district",
    district: "Ratnapura",
    province: "Sabaragamuwa Province",
    matchTokens: ["ratnapura", "eheliyagoda", "pelmadulla", "balangoda", "kuruwita"],
    seoTitle: "Land & Properties for Sale in Ratnapura District | Win Win Solutions",
    seoDescription:
      "Clear-deed lands, residential plots, and construction services in Ratnapura, Eheliyagoda, Kuruwita & Balangoda by Win Win Solutions (PV 00357665).",
    h1: "Land & Properties for Sale in Ratnapura District",
    directAnswer:
      "Ratnapura is the provincial capital of Sabaragamuwa Province and Sri Lanka's historic gem-trading and plantation center, spanning high-demand corridors from Eheliyagoda and Kuruwita to Ratnapura Town and Balangoda. Win Win Solutions provides verified brokerage, land evaluation, and turnkey house construction support across Ratnapura District.",
    intro:
      "Connecting Colombo via the A4 High Level Highway through Avissawella and Eheliyagoda, Ratnapura District offers diverse property profiles—from flood-safe elevated residential plots around Kuruwita and New Town Ratnapura to commercial frontage and tea/rubber agricultural estates. Because terrain and river proximity vary widely across Ratnapura, disciplined flood-line and NBRO screening is essential for safe buying.",
    localHighlights: [
      "Provincial capital of Sabaragamuwa with strong trade, gem industry & government institutions",
      "Growing residential demand in New Town Ratnapura, Kuruwita, and Eheliyagoda",
      "Direct A4 High Level Highway connectivity toward Avissawella and Colombo",
      "Opportunities across residential plots, commercial premises, and cultivated estates",
    ],
    connectivityNotes:
      "Linked to Colombo via the A4 High Level Highway (~100 km) and connected north to Kegalle District via Avissawella–Ruwanwella routes.",
    buyerTips:
      "Always verify historical Kalu Ganga flood contours and NBRO hillside stability clearances before purchasing residential land in Ratnapura District, and inspect deed pedigree thoroughly.",
    faqs: [
      {
        question: "Which areas in Ratnapura are safest from flooding for building a house?",
        answer:
          "Buyers typically prefer higher-elevation zones such as New Town Ratnapura, parts of Kuruwita, Eheliyagoda uplands, and Balangoda. Always check local Pradeshiya Sabha flood-line records and NBRO guidance before buying.",
      },
      {
        question: "Does Win Win Solutions build houses in Ratnapura District?",
        answer:
          "Yes. Our construction and architecture division prepares custom plans, itemized BOQs, and turnkey residential builds across Sabaragamuwa Province, including Ratnapura and Kegalle.",
      },
    ],
  },
  {
    slug: "sabaragamuwa",
    name: "Sabaragamuwa Province",
    tier: "tier1",
    scope: "province",
    district: "Kegalle",
    province: "Sabaragamuwa Province",
    matchTokens: [
      "sabaragamuwa",
      "kegalle",
      "ratnapura",
      "mawanella",
      "warakapola",
      "rambukkana",
      "kotiyakumbura",
      "uthuwankanda",
      "mologoda",
      "nelundeniya",
      "nelumdeniya",
      "galigamuwa",
      "dewalegama",
      "ruwanwella",
      "eheliyagoda",
    ],
    seoTitle:
      "Real Estate & Land for Sale in Sabaragamuwa Province | Win Win Solutions",
    seoDescription:
      "Verified land sales, houses, commercial properties, and house construction across Sabaragamuwa Province (Kegalle & Ratnapura) by Win Win Solutions (PV 00357665).",
    h1: "Real Estate & Land for Sale in Sabaragamuwa Province",
    directAnswer:
      "Sabaragamuwa Province—comprising Kegalle and Ratnapura Districts—is Win Win Solutions' core home market, served directly from our Kegalle head office (PV 00357665). We specialize in clear-deed land sales, family homes, highway commercial properties, turnkey construction, and solar installations across the province.",
    intro:
      "Sitting strategically between Western, Central, Southern, and North Western Provinces, Sabaragamuwa offers Sri Lankan buyers and expatriate investors a rare blend of natural greenery, lower land prices per perch, and fast highway/expressway access to Colombo and Kandy. Whether you are looking near Kegalle Town, Warakapola, Mawanella, Kotiyakumbura, Uthuwankanda, or Ratnapura, working with a locally registered company protects your investment from title disputes and unapproved subdivisions.",
    localHighlights: [
      "Covers both Kegalle District (A1 Colombo–Kandy corridor) and Ratnapura District (A4 corridor)",
      "Headquartered locally inside Jubilee Shopping Mall, Kandy Road, Kegalle",
      "Full lifecycle support: land search, title verification, house construction, BOQ & solar",
      "Strong commuter growth driven by the Central Expressway and Western Province spillover",
    ],
    connectivityNotes:
      "Served by the A1 Colombo–Kandy Highway, A4 Colombo–Ratnapura Highway, A21 Kegalle–Avissawella Road, Main Line Railway (Rambukkana/Polgahawela), and Central Expressway access via Mirigama.",
    buyerTips:
      "Sabaragamuwa properties range from flat highway plots to sloped estates. Always verify 30-year title extracts, licensed survey plans, road access widths (minimum 12–15 ft for smooth bank-loan approval), and local council street lines.",
    faqs: [
      {
        question: "Which districts are included in Sabaragamuwa Province?",
        answer:
          "Sabaragamuwa Province consists of two districts: Kegalle District (including Kegalle, Mawanella, Warakapola, Rambukkana, Kotiyakumbura, and Ruwanwella) and Ratnapura District (including Ratnapura, Eheliyagoda, Kuruwita, and Balangoda).",
      },
      {
        question: "Why buy Sabaragamuwa real estate through Win Win Solutions?",
        answer:
          "Win Win Solutions Com (Pvt) Ltd (PV 00357665) is headquartered in Kegalle with on-the-ground officers who physically inspect boundaries, deeds, survey plans, and access roads before introducing properties to buyers.",
      },
    ],
  },
];

interface Tier3Seed {
  slug: string;
  name: string;
  province: string;
  summary: string;
}

const TIER_3_SEEDS: Tier3Seed[] = [
  {
    slug: "gampaha",
    name: "Gampaha",
    province: "Western Province",
    summary:
      "Western Province commuter hub spanning Kadawatha, Negombo, Gampaha, Kiribathgoda, and Mirigama with direct Central Expressway links toward Kegalle.",
  },
  {
    slug: "kandy",
    name: "Kandy",
    province: "Central Province",
    summary:
      "Central Province hill-capital spanning Peradeniya, Katugastota, Kundasale, and Digana, directly east of our Kegalle and Mawanella corridor.",
  },
  {
    slug: "kurunegala",
    name: "Kurunegala",
    province: "North Western Province",
    summary:
      "North Western Province commercial hub linked by the Central Expressway and A6 highway, bordering Kegalle District via Polgahawela and Pothuhera.",
  },
  {
    slug: "kalutara",
    name: "Kalutara",
    province: "Western Province",
    summary:
      "Coastal and suburban Western Province district covering Panadura, Horana, Bandaragama, and Kalutara with Southern Expressway connectivity.",
  },
  {
    slug: "colombo",
    name: "Colombo",
    province: "Western Province",
    summary:
      "Sri Lanka's commercial capital and surrounding suburbs including Maharagama, Kottawa, Homagama, Malabe, Battaramulla, and Dehiwala.",
  },
  {
    slug: "matale",
    name: "Matale",
    province: "Central Province",
    summary:
      "Central Province spice and agricultural district covering Matale Town, Dambulla, and Ukuwela along the A9 northern corridor.",
  },
  {
    slug: "galle",
    name: "Galle",
    province: "Southern Province",
    summary:
      "Southern Province heritage and coastal tourism hub covering Galle Fort, Unawatuna, Hikkaduwa, and Karapitiya along the Southern Expressway.",
  },
  {
    slug: "matara",
    name: "Matara",
    province: "Southern Province",
    summary:
      "Southern coastal commercial and residential district including Matara Town, Weligama, and Mirissa with expressway access.",
  },
  {
    slug: "hambantota",
    name: "Hambantota",
    province: "Southern Province",
    summary:
      "Southern Province investment and logistics district spanning Tangalle, Tissamaharama, and Hambantota Port growth zones.",
  },
  {
    slug: "anuradhapura",
    name: "Anuradhapura",
    province: "North Central Province",
    summary:
      "North Central Province heritage capital offering spacious residential, hospitality, and agricultural land opportunities.",
  },
  {
    slug: "polonnaruwa",
    name: "Polonnaruwa",
    province: "North Central Province",
    summary:
      "North Central Province agricultural and cultural district covering Kaduruwela, Hingurakgoda, and Polonnaruwa.",
  },
  {
    slug: "trincomalee",
    name: "Trincomalee",
    province: "Eastern Province",
    summary:
      "Eastern Province natural harbor and coastal tourism district spanning Nilaveli, Uppuveli, and Trincomalee Town.",
  },
  {
    slug: "jaffna",
    name: "Jaffna",
    province: "Northern Province",
    summary:
      "Northern Province cultural and commercial capital with steady diaspora-backed residential and commercial property demand.",
  },
];

export const TIER_3_LOCATIONS: LocationConfig[] = TIER_3_SEEDS.map((seed) => ({
  slug: seed.slug,
  name: seed.name,
  tier: "tier3",
  scope: "district",
  district: seed.name,
  province: seed.province,
  matchTokens: [seed.slug, seed.name.toLowerCase()],
  seoTitle: `Land & Properties for Sale in ${seed.name} | Win Win Solutions`,
  seoDescription: `Explore verified properties, land brokerage, house construction, and solar engineering services in ${seed.name} District, ${seed.province} with Win Win Solutions.`,
  h1: `Land & Properties for Sale in ${seed.name}`,
  directAnswer: `Win Win Solutions provides verified property brokerage, seller representation, house construction, and solar installation services for clients across ${seed.name} District (${seed.province}) and islandwide in Sri Lanka.`,
  intro: seed.summary,
  localHighlights: [
    `Verified clear-deed brokerage support across ${seed.name} District`,
    "Title pedigree review, survey plan checks & notary coordination",
    "Custom architectural plans, BOQ estimation & turnkey construction inquiries",
    "Direct WhatsApp property sourcing for off-market lands and homes",
  ],
  connectivityNotes: `Contact our desk on +94 74 258 6690 for active availability and verified owner listings in ${seed.name} District.`,
  buyerTips: `Before committing to land in ${seed.name}, verify 30-year Land Registry extracts, local council street-line certificates, and approved licensed survey plans.`,
  faqs: [
    {
      question: `Can Win Win Solutions help me buy or sell property in ${seed.name}?`,
      answer: `Yes. While our head office is in Kegalle, we assist verified buyers and property owners across ${seed.name} District with brokerage, title screening, and construction quotations. WhatsApp us on +94 74 258 6690.`,
    },
  ],
}));

const TIER_1_PRIORITY_ORDER = [
  "kegalle",
  "polgahawela",
  "rambukkana",
  "mawanella",
  "kotiyakumbura",
  "warakapola",
  "nelundeniya",
  "alawwa",
  "galigamuwa",
  "dewalegama",
  "uthuwankanda",
  "ratnapura",
  "sabaragamuwa",
];

TIER_1_LOCATIONS.sort((a, b) => {
  const ai = TIER_1_PRIORITY_ORDER.indexOf(a.slug);
  const bi = TIER_1_PRIORITY_ORDER.indexOf(b.slug);
  return (ai === -1 ? 999 : ai) - (bi === -1 ? 999 : bi);
});

export const ALL_LOCATIONS: LocationConfig[] = [
  ...TIER_1_LOCATIONS,
  ...TIER_3_LOCATIONS,
];

export const FEATURED_HOME_LOCATION_SLUGS = [
  "kegalle",
  "polgahawela",
  "rambukkana",
  "mawanella",
  "kotiyakumbura",
  "warakapola",
  "nelundeniya",
  "alawwa",
  "galigamuwa",
  "dewalegama",
  "kurunegala",
  "kandy",
  "colombo",
] as const;

export function findLocationBySlug(slug: string): LocationConfig | undefined {
  return ALL_LOCATIONS.find((loc) => loc.slug === slug);
}

function escapeRegex(value: string): string {
  return value.replace(/[.*+?^${}()|[\]\\]/g, "\\$&");
}

function containsWholeWord(text: string, token: string): boolean {
  const re = new RegExp(`\\b${escapeRegex(token)}\\b`, "i");
  return re.test(text);
}

export function matchListingsForLocation(
  location: LocationConfig,
  allListings: UnifiedListing[],
): {
  exactMatches: UnifiedListing[];
  nearbyKegalleMatches: UnifiedListing[];
} {
  const exactMatches = allListings.filter((listing) => {
    const locationHaystack = [
      listing.city,
      listing.district,
      listing.province,
      listing.locationLabel,
      listing.address,
    ]
      .filter(Boolean)
      .join(" | ");

    if (location.scope === "province") {
      return location.matchTokens.some((token) =>
        containsWholeWord(locationHaystack, token),
      );
    }

    if (location.slug === "kegalle") {
      return (
        listing.district?.toLowerCase() === "kegalle" ||
        location.matchTokens.some((token) =>
          containsWholeWord(locationHaystack, token),
        )
      );
    }

    return location.matchTokens.some((token) =>
      containsWholeWord(locationHaystack, token),
    );
  });

  if (exactMatches.length > 0 || location.district !== "Kegalle") {
    return { exactMatches, nearbyKegalleMatches: [] };
  }

  const nearbyKegalleMatches = allListings.filter(
    (listing) =>
      listing.district?.toLowerCase() === "kegalle" ||
      listing.province?.toLowerCase().includes("sabaragamuwa"),
  );

  return { exactMatches: [], nearbyKegalleMatches };
}

/**
 * Thin-content / doorway page guardrail:
 * - Tier 1 Kegalle & Sabaragamuwa pages have rich unique local content and are always indexable.
 * - Tier 3 expansion district pages are ONLY indexed (and included in sitemap.xml)
 *   once they have at least 1 matching live published listing.
 */
export function isLocationIndexable(
  location: LocationConfig,
  exactMatchCount: number,
): boolean {
  if (location.tier === "tier1") return true;
  return exactMatchCount > 0;
}
