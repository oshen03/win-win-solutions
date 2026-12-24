import type { HomePortalData, PageMeta, PropertyFacets } from "@/types/api";
import { SITE_URL } from "./api";

export const DEFAULT_PROPERTY_FACETS: PropertyFacets = {
  districts: ["Kegalle", "Kandy", "Kurunegala", "Colombo"],
  propertyTypes: [
    "Bare Land",
    "Commercial Property",
    "Residential House",
    "Agricultural / Plantation Land",
  ],
  priceRanges: [
    { value: "under_20m", label: "Under Rs. 20 Million" },
    { value: "20m_50m", label: "Rs. 20M - Rs. 50M" },
    { value: "above_50m", label: "Above Rs. 50 Million" },
  ],
};

export const FALLBACK_HOME_META: PageMeta = {
  page: "home",
  title: "Win Win Solutions | Real Estate, Land Sales & Construction in Sri Lanka",
  description:
    "Win Win Solutions offers premium land sales, property brokering, real estate, house construction, architecture, and engineering services in Kegalle, Sri Lanka.",
  keywords: [
    "land sale Kegalle",
    "real estate Sabaragamuwa",
    "property brokering",
    "construction company Sri Lanka",
    "buy land Sri Lanka",
    "house construction Kegalle",
    "solar panel installation",
    "Win Win Solutions",
  ],
  canonicalUrl: `${SITE_URL}/`,
  robots: "index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1",
  openGraph: {
    type: "website",
    siteName: "Win Win Solutions",
    title: "Win Win Solutions | Land Sales & Construction in Sri Lanka",
    description:
      "Discover prime real estate, bare lands for sale, and expert construction services in Sri Lanka with Win Win Solutions.",
    imageUrl: `${SITE_URL}/img/win%20win%20solutions-white-bg.jpg`,
  },
  structuredData: [
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      name: "Win Win Solutions Com (Pvt) Ltd",
      alternateName: "Win Win Solutions",
      url: "https://winwinsolutions.lk",
      logo: `${SITE_URL}/images/brand/winwin-logo.png`,
      address: {
        "@type": "PostalAddress",
        streetAddress: "No. 08, Jubilee Shopping Mall, Kandy Road",
        addressLocality: "Kegalle",
        addressRegion: "Sabaragamuwa Province",
        postalCode: "71000",
        addressCountry: "LK",
      },
      telephone: "+94701504210",
      sameAs: [
        "https://web.facebook.com/winwinsolutions.lk",
        "https://www.instagram.com/winwinsolutions.lk/",
        "https://www.linkedin.com/company/win-win-solutions-lk",
      ],
    },
    {
      "@context": "https://schema.org",
      "@type": "WebSite",
      name: "Win Win Solutions",
      url: "https://winwinsolutions.lk",
      inLanguage: "en-LK",
    },
    {
      "@context": "https://schema.org",
      "@type": "RealEstateAgent",
      name: "Win Win Solutions",
      image: `${SITE_URL}/img/win%20win%20solutions-white-bg.jpg`,
      description:
        "Sri Lanka's trusted partner for land sales, real estate, and property development.",
      address: {
        "@type": "PostalAddress",
        streetAddress: "No. 08, Jubilee Shopping Mall, Kandy Road",
        addressLocality: "Kegalle",
        addressRegion: "Sabaragamuwa Province",
        postalCode: "71000",
        addressCountry: "LK",
      },
      geo: {
        "@type": "GeoCoordinates",
        latitude: 7.2514,
        longitude: 80.3464,
      },
      areaServed: "Sri Lanka",
      telephone: "+94701504210",
      url: "https://winwinsolutions.lk",
      sameAs: [
        "https://web.facebook.com/winwinsolutions.lk",
        "https://www.instagram.com/winwinsolutions.lk/",
        "https://www.linkedin.com/company/win-win-solutions-lk",
      ],
    },
    {
      "@context": "https://schema.org",
      "@type": "GeneralContractor",
      name: "Win Win Solutions Construction",
      image: `${SITE_URL}/img/win%20win%20solutions-white-bg.jpg`,
      description:
        "Expert residential construction, architecture, and engineering services in Sri Lanka.",
      address: {
        "@type": "PostalAddress",
        streetAddress: "No. 08, Jubilee Shopping Mall, Kandy Road",
        addressLocality: "Kegalle",
        addressRegion: "Sabaragamuwa Province",
        postalCode: "71000",
        addressCountry: "LK",
      },
      areaServed: "Sri Lanka",
      telephone: "+94701504210",
      url: "https://winwinsolutions.lk",
      knowsAbout: [
        "House Construction",
        "Architecture",
        "Solar Panel Installation",
        "Electrical Wiring",
      ],
    },
  ],
};

export const FALLBACK_HOME_DATA: HomePortalData = {
  propertyAds: [],
  featuredProperties: [],
  activeProjects: [],
  stats: {
    totalPerches: 0,
    totalProjectValue: 0,
    activeListingsCount: 0,
    activePropertyAdsCount: 0,
    activeProjectsCount: 0,
  },
  brokerageFeePct: 3.0,
  services: [
    {
      id: 1,
      number: "01",
      slug: "real-estate-land-sales",
      title: "Real Estate & Land Sales",
      shortDescription:
        "Premium land plots, verified property brokering, and full legal documentation across Sri Lanka.",
      icon: "building",
      highlights: [
        "Land Sale & Brokerage",
        "Land Development & Maintenance",
        "Comprehensive Documentation",
        "Expert Property Law Advice",
      ],
    },
    {
      id: 2,
      number: "02",
      slug: "house-construction-architecture",
      title: "House Construction & Architecture",
      shortDescription:
        "End-to-end architectural design, BOQ estimation, and turnkey residential construction.",
      icon: "hard-hat",
      highlights: [
        "Custom House Plan Designing",
        "Full Residential Construction",
        "Accurate Estimations (BOQ)",
      ],
    },
    {
      id: 3,
      number: "03",
      slug: "engineering-energy",
      title: "Engineering & Energy",
      shortDescription:
        "Solar energy installations, certified electrical wiring, and civil water/road infrastructure.",
      icon: "solar-panel",
      highlights: [
        "Solar Panel Installation",
        "Professional Electrical Wiring",
        "Water & Road Engineering",
      ],
    },
    {
      id: 4,
      number: "04",
      slug: "digital-growth",
      title: "Digital & Growth",
      shortDescription:
        "Modern web engineering and targeted digital marketing for growing enterprises.",
      icon: "laptop-code",
      highlights: [
        "Professional Web Development",
        "Strategic Advertising Services",
      ],
    },
  ],
  highlights: [
    {
      id: "land-sales",
      icon: "home",
      title: "Land Sales",
      description:
        "Premium plots in prime Sri Lankan locations with clear titles and legal guidance.",
    },
    {
      id: "property-development",
      icon: "building",
      title: "Property Development",
      description:
        "Full-scale land development, subdivisions, and property enhancement services.",
    },
    {
      id: "legal-documentation",
      icon: "key",
      title: "Legal & Documentation",
      description:
        "Expert property law advice, deed preparation, and seamless ownership transfer.",
    },
  ],
  officeLocationGuide: [
    {
      step: 1,
      title: "The Jubilee Building",
      description:
        "Look for the Jubilee Building complex from the main road. This is the main exterior.",
      imageUrl: "/img/Jubilee%20Building%20Kegalle.jpeg",
      imageAlt: "Jubilee Building Complex Kegalle",
    },
    {
      step: 2,
      title: "Main Road View",
      description:
        "This is the view of the Colombo - Kandy main road taken directly from our entrance.",
      imageUrl: "/img/Main%20Road%20POV%20from%20Entrance.jpeg",
      imageAlt: "Main Road View from Jubilee Building",
    },
    {
      step: 3,
      title: "Office Entrance",
      description:
        "Head inside the complex to find our welcoming main office entrance.",
      imageUrl: "/img/entrance.jpeg",
      imageAlt: "Win Win Solutions Office Entrance",
    },
  ],
  company: {
    name: "Win Win Solutions",
    legalName: "Win Win Solutions Com (Pvt) Ltd",
    registrationNumber: "PV 00357665",
    tagline: "Sri Lanka's Trusted Real Estate & Construction Partner",
    logoUrl: "/images/brand/winwin-logo.png",
    logoWhiteBgUrl: "/img/win%20win%20solutions-white-bg.jpg",
    officeEntranceImageUrl: "/img/entrance.jpeg",
    address: {
      street: "NO 08, Jubilee Shopping Mall, Kandy Road",
      city: "Kegalle",
      region: "Sabaragamuwa Province",
      postalCode: "71000",
      country: "LK",
    },
    branches: [
      "Kegalle (Head Office)",
      "Kandy Branch",
      "Kurunegala",
      "Colombo Office",
    ],
    contact: {
      phone: "070 150 4210",
      phoneRaw: "+94701504210",
      landline: "",
      whatsappUrl: "https://wa.me/94742586690",
      email: "winwinsolutions.services@gmail.com",
    },
    socials: {
      facebook: "https://web.facebook.com/winwinsolutions.lk",
      instagram: "https://www.instagram.com/winwinsolutions.lk/",
      linkedin: "https://www.linkedin.com/company/win-win-solutions-lk",
    },
  },
  meta: FALLBACK_HOME_META,
};
