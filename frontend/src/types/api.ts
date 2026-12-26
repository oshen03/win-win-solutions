export interface ApiResponse<T> {
  data: T;
  message?: string;
}

export interface MediaItem {
  id: number;
  url: string;
  name: string;
}

export interface PropertyCoordinates {
  latitude: number | null;
  longitude: number | null;
}

export interface PropertyLocation {
  province: string | null;
  district: string | null;
  city: string | null;
  address: string;
  googleMapsPin: string | null;
  coordinates: PropertyCoordinates;
}

export interface PropertyExtent {
  acres: number;
  roods: number;
  perches: number;
  totalPerches: number;
  formatted: string;
}

export interface PropertyPricing {
  currency: "LKR";
  priceType: string | null;
  askingPrice: number | null;
  pricePerPerch: number | null;
}

export interface PropertyLegal {
  deedType: string | null;
  surveyPlanNumber: string | null;
  surveyDate: string | null;
  surveyorName: string | null;
}

export interface Property {
  id: number;
  slug: string;
  title: string;
  propertyType: string;
  status: string;
  isFeatured: boolean;
  location: PropertyLocation;
  extent: PropertyExtent;
  pricing: PropertyPricing;
  legal: PropertyLegal;
  description: string | null;
  features: string[];
  primaryImageUrl: string;
  heroImageUrl: string;
  gallery: MediaItem[];
  whatsappUrl: string;
  createdAt: string | null;
  updatedAt: string | null;
}

export interface PriceRangeOption {
  value: "under_20m" | "20m_50m" | "above_50m";
  label: string;
}

export interface PropertyFacets {
  districts: string[];
  propertyTypes: string[];
  priceRanges: PriceRangeOption[];
}

export interface PaginationMeta {
  currentPage: number;
  from: number | null;
  lastPage: number;
  perPage: number;
  to: number | null;
  total: number;
}

export interface PaginationLinks {
  first: string | null;
  last: string | null;
  prev: string | null;
  next: string | null;
}

export interface PaginatedPropertiesResponse {
  data: Property[];
  meta: PaginationMeta;
  links: PaginationLinks;
  facets?: PropertyFacets;
}

export interface PropertyDetailResponse {
  data: Property;
  relatedProperties: Property[];
}

export interface PropertyAdSpecs {
  perches: number | null;
  beds: number | null;
  baths: number | null;
  summary: string;
}

export interface PropertyAd {
  id: number;
  slug: string;
  title: string;
  category: string;
  badge: string | null;
  aspectRatio: "portrait" | "square" | string;
  imageUrl: string;
  priceText: string | null;
  specs: PropertyAdSpecs;
  location: string | null;
  googleMapsUrl: string | null;
  description: string | null;
  contactPhone: string;
  whatsappNumber: string;
  whatsappUrl: string;
  isFeatured: boolean;
  sortOrder: number;
  brokerageFeePct?: number;
  createdAt: string | null;
  updatedAt: string | null;
}

export interface PropertyAdsResponse {
  data: PropertyAd[];
  meta: {
    total: number;
    categories: string[];
    districts?: string[];
    brokerageFeePct?: number;
  };
}

export interface ProjectTimeline {
  dateOfPurchase: string | null;
  sellingStartsOn: string | null;
  projectPeriodMonths: number;
  developmentPeriodMonths: number;
  sellingPeriodMonths: number;
}

export interface ProjectExtent {
  acres: number;
  roods: number;
  perches: number;
  totalPerches: number;
  reservationsPerches: number;
  saleablePerches: number;
  commercialPerches: number;
  residentialPerches: number;
}

export interface ProjectFinancials {
  currency: "LKR";
  totalEstimatedCost: number;
  costPerPerch: number;
  totalProjectedSales: number;
  avgSellingPricePerPerch: number;
  projectedProfit: number;
  avgProfitPerPerch: number;
  roiOnCost: number;
  roiOnSales: number;
  monthlyRoiOnCost: number;
  monthlyRoiOnSales: number;
}

export interface ProjectLot {
  id: number;
  lotNumber: string;
  planSequence?: number | null;
  extentPerches: number;
  perchPrice?: number;
  salePrice?: number;
  pricePerPerch: number;
  totalPrice: number;
  status: "Available" | "Reserved" | "Sold" | string;
  salesMethod: string;
  reservationDate: string | null;
  soldDate: string | null;
}

export interface ProjectReservation {
  id: number;
  reservationType: string;
  extentPerches: number;
  remarks: string | null;
}

export interface ProjectValuableItem {
  id: number;
  itemName: string;
  quantity: number;
  estimatedValue: number;
  salvageValuation: number;
  remarks: string | null;
}

export interface GovernanceSignOff {
  role: string;
  name: string;
  approvedAt: string | null;
  isApproved: boolean;
}

export interface ProjectGovernance {
  assistantManager: GovernanceSignOff;
  accountsManager: GovernanceSignOff;
  branchManager: GovernanceSignOff;
  director: GovernanceSignOff;
}

export interface ProjectReports {
  pdfUrl: string;
  excelUrl: string;
}

export interface Project {
  id: number;
  code: string;
  name: string;
  location: string | null;
  branch: string;
  status: string;
  approvalStage: string;
  timeline: ProjectTimeline;
  extent: ProjectExtent;
  financials: ProjectFinancials;
  notes: string | null;
  lotsCount: number;
  availableLotsCount: number | null;
  lots?: ProjectLot[];
  reservations?: ProjectReservation[];
  valuableItems?: ProjectValuableItem[];
  governance: ProjectGovernance;
  reports: ProjectReports;
  gallery: MediaItem[];
  lotMaps: MediaItem[];
  createdAt: string | null;
  updatedAt: string | null;
}

export interface ProjectsResponse {
  data: Project[];
  meta: {
    total: number;
  };
}

export interface ServiceItem {
  id: number;
  number: string;
  slug: string;
  title: string;
  shortDescription: string;
  icon: string;
  highlights: string[];
}

export interface ServicesResponse {
  data: ServiceItem[];
  meta: {
    total: number;
  };
}

export interface RealEstateHighlight {
  id: string;
  icon: string;
  title: string;
  description: string;
}

export interface OfficeGuideStep {
  step: number;
  title: string;
  description: string;
  imageUrl: string;
  imageAlt: string;
}

export interface CompanyProfile {
  name: string;
  legalName: string;
  registrationNumber: string;
  tagline: string;
  heroHeadline?: string;
  officeHours?: string;
  logoUrl: string;
  logoWhiteBgUrl: string;
  officeEntranceImageUrl: string;
  address: {
    street: string;
    city: string;
    region: string;
    postalCode: string;
    country: string;
  };
  branches: string[];
  contact: {
    phone: string;
    phoneRaw: string;
    landline: string;
    whatsappUrl: string;
    email: string;
  };
  socials: {
    facebook: string;
    instagram: string;
    linkedin: string;
  };
}

export interface OpenGraphMeta {
  type: string;
  siteName: string;
  title: string;
  description: string;
  imageUrl: string;
}

export interface PageMeta {
  page: string;
  title: string;
  description: string;
  keywords: string[];
  canonicalUrl: string;
  robots: string;
  openGraph: OpenGraphMeta;
  structuredData: Record<string, unknown>[];
}

export interface HomePortalStats {
  totalPerches: number;
  totalProjectValue: number;
  activeListingsCount: number;
  activePropertyAdsCount: number;
  activeProjectsCount: number;
}

export interface HomePortalData {
  propertyAds: PropertyAd[];
  featuredProperties: Property[];
  activeProjects: Project[];
  stats: HomePortalStats;
  brokerageFeePct?: number;
  services: ServiceItem[];
  highlights: RealEstateHighlight[];
  officeLocationGuide: OfficeGuideStep[];
  company: CompanyProfile;
  meta: PageMeta;
}

export interface InquiryPayload {
  customerName: string;
  customerPhone: string;
  customerEmail?: string;
  propertyId?: number;
  budget?: number;
  notes?: string;
  formSource?: "property_inquiry" | "lot_reservation";
  privacyAcknowledged: boolean;
  marketingConsent?: boolean;
  privacyPolicyVersion?: string;
  recaptchaToken?: string;
}

export interface InquiryRecord {
  id: number;
  customerName: string;
  customerPhone: string;
  customerEmail: string | null;
  propertyId: number | null;
  budget: number | null;
  stage: string;
  inquiryDate: string | null;
  notes: string | null;
  createdAt: string | null;
}

export interface InquiryResponse {
  message: string;
  data: InquiryRecord;
}

export interface DistrictOption {
  id: number;
  name: string;
  province: string | null;
}

export interface DeedTypeOption {
  id: number;
  name: string;
}

export interface PublicConfig {
  company: {
    legalName: string;
    regNo: string;
    address: string;
    hotline: string;
    whatsapp: string;
    email: string;
    officeHours: string;
  };
  calculators: {
    vatRatePct: number;
    ssclRatePct: number;
    stampDutyTier1Limit: number;
    stampDutyTier1Pct: number;
    stampDutyTier2Pct: number;
    defaultDownPaymentPct: number;
    epDefaultAnnualInterestPct: number;
    defaultLegalFeePct: number;
    brokerageFeePct?: number;
  };
  brokerageFeePct?: number;
  districts: DistrictOption[];
  deedTypes: DeedTypeOption[];
}

export interface SellerSubmissionPayload {
  ownerName: string;
  phone: string;
  email?: string;
  title: string;
  district: string;
  city: string;
  propertyType: string;
  acres: number;
  roods: number;
  perches: number;
  askingPrice: number;
  deedType: string;
  notes?: string;
  privacyAcknowledged: boolean;
  marketingConsent?: boolean;
  privacyPolicyVersion?: string;
  recaptchaToken?: string;
}

export interface SellerSubmissionResponse {
  message: string;
  data: {
    id: number;
    title: string;
    status: string;
    totalExtentPerches: number;
  };
}

export type ServiceVerticalKey =
  | "Residential_Construction"
  | "Land_Development_Contract"
  | "Solar_Engineering"
  | "Digital_Services";

export interface ServiceQuotePayload {
  customerName: string;
  phone: string;
  email?: string;
  district?: string;
  location?: string;
  vertical: ServiceVerticalKey;
  estimatedScope?: string;
  estimatedBudget?: number;
  notes?: string;
  privacyAcknowledged: boolean;
  marketingConsent?: boolean;
  privacyPolicyVersion?: string;
  recaptchaToken?: string;
}

export interface CustomerPortalProfile {
  id: number;
  customerCode: string;
  title: string;
  fullName: string;
  nicOrPassport: string;
  phonePrimary: string;
  email: string | null;
  permanentAddress: string;
  status: string;
  portalLastLoginAt: string | null;
}

export interface PortalLoginResponse {
  data: {
    tokenType: string;
    accessToken: string;
    customer: CustomerPortalProfile;
  };
}

export interface PortalReceipt {
  receiptNo: string;
  receiptDate: string | null;
  receiptType: string;
  amount: number;
  paymentMethod: string;
  stampDutyApplicable?: boolean;
  status: string;
  pdfUrl?: string;
}

export interface PortalSiteUpdate {
  contractNo: string;
  contractTitle: string;
  logDate: string | null;
  weather: string;
  workCompleted: string;
  reportedProgressPct: number | null;
  photoUrls: string[];
}

export interface CustomerPortalDashboard {
  profile: CustomerPortalProfile;
  kpis: {
    activeReservationsCount: number;
    totalPaid: number;
    outstandingBalance: number;
    activeContractsCount: number;
  };
  recentReceipts: PortalReceipt[];
  recentSiteUpdates: PortalSiteUpdate[];
}

export interface PortalReservation {
  id: number;
  reservationCode: string;
  reservationDate: string | null;
  status: string;
  purchaseMode: string;
  project: {
    code: string;
    name: string;
    location: string | null;
  } | null;
  lot: {
    lotNumber: string;
    extentPerches: number;
  } | null;
  financials: {
    netSellingPrice: number;
    totalPaid: number;
    balanceDue: number;
  };
  easyPayment: {
    loanNumber: string;
    status: string;
    monthlyRental: number;
    tenureMonths: number;
    outstandingBalance: number;
    repayments: {
      instalmentNumber: number;
      dueDate: string | null;
      scheduledRental: number;
      totalPaid: number;
      paidDate: string | null;
      status: string;
    }[];
  } | null;
  deedTransfer: {
    deedNo: string | null;
    status: string;
    instructionReceivedDate: string | null;
    stampPaidDate: string | null;
    deedDate: string | null;
    lrRegisteredDate: string | null;
    handoverDate: string | null;
  } | null;
}

export interface PortalContract {
  id: number;
  contractNo: string;
  vertical: string;
  title: string;
  siteLocation: string | null;
  contractValue: number;
  approvedVariationsTotal: number;
  totalInvoiced: number;
  totalCollected: number;
  progressPct: number;
  status: string;
  milestones: {
    id: number;
    stageName: string;
    weightPct: number;
    netPayable: number;
    paidAmount: number;
    invoiceNo: string | null;
    dueDate: string | null;
    status: string;
    invoicePdfUrl: string | null;
  }[];
  siteLogs: {
    logDate: string | null;
    weather: string;
    workCompleted: string;
    reportedProgressPct: number | null;
    photoUrls: string[];
  }[];
  solar: {
    capacityKw: number;
    scheme: string;
    utilityProvider: string;
    electricityAccountNo: string | null;
    status: string;
    gridSyncDate: string | null;
  } | null;
}
