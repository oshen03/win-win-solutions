import type {
  ApiResponse,
  CustomerPortalDashboard,
  HomePortalData,
  InquiryPayload,
  InquiryResponse,
  PageMeta,
  PaginatedPropertiesResponse,
  PortalContract,
  PortalLoginResponse,
  PortalReceipt,
  PortalReservation,
  Project,
  ProjectsResponse,
  PropertyAdsResponse,
  PropertyDetailResponse,
  PublicConfig,
  SellerSubmissionPayload,
  SellerSubmissionResponse,
  ServiceQuotePayload,
  ServicesResponse,
} from "@/types/api";

const rawApiUrl = (
  process.env.NEXT_PUBLIC_API_URL || "https://api.winwinsolutions.lk/api/v1"
).replace(/\/+$/, "");

export const API_BASE_URL = rawApiUrl.endsWith("/api/v1")
  ? rawApiUrl
  : `${rawApiUrl}/api/v1`;

export const SITE_URL = (
  process.env.NEXT_PUBLIC_SITE_URL || "https://winwinsolutions.lk"
).replace(/\/+$/, "");

export class ApiError extends Error {
  public readonly status: number;

  constructor(message: string, status: number) {
    super(message);
    this.name = "ApiError";
    this.status = status;
  }
}

export class ApiValidationError extends ApiError {
  public readonly errors: Record<string, string[]>;

  constructor(message: string, errors: Record<string, string[]>) {
    super(message, 422);
    this.name = "ApiValidationError";
    this.errors = errors;
  }
}

export class ApiNotFoundError extends ApiError {
  constructor(message = "The requested resource was not found.") {
    super(message, 404);
    this.name = "ApiNotFoundError";
  }
}

export class ApiRateLimitError extends ApiError {
  constructor(message = "Too many requests. Please try again in a minute.") {
    super(message, 429);
    this.name = "ApiRateLimitError";
  }
}

export interface ApiFetchOptions extends Omit<RequestInit, "method" | "body"> {
  revalidate?: number | false;
  tags?: string[];
}

function buildEndpointUrl(endpoint: string): string {
  const clean = endpoint.startsWith("/") ? endpoint : `/${endpoint}`;
  return `${API_BASE_URL}${clean}`;
}

async function parseErrorResponse(response: Response): Promise<never> {
  let payload: { message?: string; errors?: Record<string, string[]> } = {};

  try {
    payload = (await response.json()) as {
      message?: string;
      errors?: Record<string, string[]>;
    };
  } catch {
    // Non-JSON error body
  }

  const message =
    payload.message || `API request failed with status ${response.status}.`;

  if (response.status === 422) {
    throw new ApiValidationError(message, payload.errors ?? {});
  }

  if (response.status === 404) {
    throw new ApiNotFoundError(message);
  }

  if (response.status === 429) {
    throw new ApiRateLimitError(message);
  }

  throw new ApiError(message, response.status);
}

export async function apiGet<T>(
  endpoint: string,
  options: ApiFetchOptions = {},
): Promise<T> {
  const { revalidate = 60, tags, headers, cache, ...rest } = options;

  const fetchInit: RequestInit & { next?: { revalidate?: number | false; tags?: string[] } } = {
    method: "GET",
    headers: {
      Accept: "application/json",
      ...headers,
    },
    signal: rest.signal ?? AbortSignal.timeout(8000),
    ...rest,
  };

  if (cache === "no-store") {
    fetchInit.cache = "no-store";
  } else {
    fetchInit.next = {
      revalidate,
      ...(tags ? { tags } : {}),
    };
  }

  const response = await fetch(buildEndpointUrl(endpoint), fetchInit);

  if (!response.ok) {
    await parseErrorResponse(response);
  }

  return (await response.json()) as T;
}

export async function apiPost<TResponse, TBody = unknown>(
  endpoint: string,
  body: TBody,
  options: Omit<RequestInit, "method" | "body"> = {},
): Promise<TResponse> {
  const { headers, ...rest } = options;

  const response = await fetch(buildEndpointUrl(endpoint), {
    method: "POST",
    headers: {
      Accept: "application/json",
      "Content-Type": "application/json",
      ...headers,
    },
    body: JSON.stringify(body),
    cache: "no-store",
    ...rest,
  });

  if (!response.ok) {
    await parseErrorResponse(response);
  }

  return (await response.json()) as TResponse;
}

/* ============================================================
   Repository Helpers (Win Win Solutions API v1)
   ============================================================ */

export async function getHomePortalData(): Promise<HomePortalData> {
  const res = await apiGet<ApiResponse<HomePortalData>>("/home", {
    revalidate: 60,
    tags: ["home", "properties", "property-ads", "projects"],
  });
  return res.data;
}

export interface PropertyQueryFilters {
  district?: string;
  propertyType?: string;
  priceRange?: string;
  search?: string;
  page?: number;
  perPage?: number;
  featured?: boolean;
}

export async function getProperties(
  filters: PropertyQueryFilters = {},
  options: ApiFetchOptions = {},
): Promise<PaginatedPropertiesResponse> {
  const query = new URLSearchParams();

  if (filters.district) query.set("district", filters.district);
  if (filters.propertyType) query.set("propertyType", filters.propertyType);
  if (filters.priceRange) query.set("priceRange", filters.priceRange);
  if (filters.search) query.set("search", filters.search);
  if (filters.page && filters.page > 1) query.set("page", String(filters.page));
  if (filters.perPage) query.set("perPage", String(filters.perPage));
  if (filters.featured !== undefined) {
    query.set("featured", filters.featured ? "1" : "0");
  }

  const qs = query.toString();
  const path = qs ? `/properties?${qs}` : "/properties";

  return apiGet<PaginatedPropertiesResponse>(path, {
    revalidate: 60,
    tags: ["properties"],
    ...options,
  });
}

export async function getPropertyBySlug(
  slug: string,
): Promise<PropertyDetailResponse> {
  return apiGet<PropertyDetailResponse>(
    `/properties/${encodeURIComponent(slug)}`,
    {
      revalidate: 60,
      tags: ["properties", `property:${slug}`],
    },
  );
}

export interface PropertyAdQueryFilters {
  category?: string;
  search?: string;
  district?: string;
}

export async function getPropertyAds(
  filters?: string | PropertyAdQueryFilters,
): Promise<PropertyAdsResponse> {
  const query = new URLSearchParams();
  if (typeof filters === "string") {
    if (filters) query.set("category", filters);
  } else if (filters) {
    if (filters.category) query.set("category", filters.category);
    if (filters.search) query.set("search", filters.search);
    if (filters.district) query.set("district", filters.district);
  }
  const qs = query.toString();
  return apiGet<PropertyAdsResponse>(qs ? `/property-ads?${qs}` : "/property-ads", {
    revalidate: 60,
    tags: ["property-ads"],
  });
}

export async function getProjects(params?: {
  status?: string;
  branch?: string;
}): Promise<ProjectsResponse> {
  const query = new URLSearchParams();
  if (params?.status) query.set("status", params.status);
  if (params?.branch) query.set("branch", params.branch);

  const qs = query.toString();
  return apiGet<ProjectsResponse>(qs ? `/projects?${qs}` : "/projects", {
    revalidate: 60,
    tags: ["projects"],
  });
}

export async function getProjectByCode(code: string): Promise<Project> {
  const res = await apiGet<ApiResponse<Project>>(
    `/projects/${encodeURIComponent(code)}`,
    {
      revalidate: 60,
      tags: ["projects", `project:${code}`],
    },
  );
  return res.data;
}

export async function getServices(): Promise<ServicesResponse> {
  return apiGet<ServicesResponse>("/services", {
    revalidate: 300,
    tags: ["services"],
  });
}

export async function getPageMeta(page: string): Promise<PageMeta> {
  const res = await apiGet<ApiResponse<PageMeta>>(
    `/meta/${encodeURIComponent(page)}`,
    {
      revalidate: 300,
      tags: [`meta:${page}`],
    },
  );
  return res.data;
}

export async function submitInquiry(
  payload: InquiryPayload,
): Promise<InquiryResponse> {
  return apiPost<InquiryResponse, InquiryPayload>("/inquiries", payload);
}

export const DEFAULT_PUBLIC_CONFIG: PublicConfig = {
  company: {
    legalName: "Win Win Solutions Com (Pvt) Ltd",
    regNo: "PV 00357665",
    address: "No. 08, Jubilee Shopping Mall, Kandy Road, Kegalle 71000, Sri Lanka",
    hotline: "+94 74 258 6690",
    whatsapp: "94742586690",
    email: "winwinsolutions.services@gmail.com",
    officeHours:
      "Mon – Fri: 9:00 AM – 4:30 PM | Sat: 9:00 AM – 12:00 PM | Sun: Closed",
  },
  calculators: {
    vatRatePct: 18.0,
    ssclRatePct: 2.5,
    stampDutyTier1Limit: 100000,
    stampDutyTier1Pct: 3.0,
    stampDutyTier2Pct: 4.0,
    defaultDownPaymentPct: 30.0,
    epDefaultAnnualInterestPct: 18.0,
    defaultLegalFeePct: 1.0,
    brokerageFeePct: 3.0,
  },
  brokerageFeePct: 3.0,
  districts: [
    { id: 1, name: "Kegalle", province: "Sabaragamuwa" },
    { id: 2, name: "Kandy", province: "Central" },
    { id: 3, name: "Colombo", province: "Western" },
    { id: 4, name: "Kurunegala", province: "North Western" },
    { id: 5, name: "Gampaha", province: "Western" },
  ],
  deedTypes: [
    { id: 1, name: "Sinnakkara" },
    { id: 2, name: "Bim Saviya Class 1" },
    { id: 3, name: "Bim Saviya Class 2" },
    { id: 4, name: "Special Grant" },
  ],
};

export async function getPublicConfig(): Promise<PublicConfig> {
  try {
    const res = await apiGet<ApiResponse<PublicConfig>>("/public-config", {
      revalidate: 300,
      tags: ["public-config"],
    });
    return res.data;
  } catch {
    return DEFAULT_PUBLIC_CONFIG;
  }
}

export async function submitSellerSubmission(
  payload: SellerSubmissionPayload,
): Promise<SellerSubmissionResponse> {
  return apiPost<SellerSubmissionResponse, SellerSubmissionPayload>(
    "/seller-submissions",
    payload,
  );
}

export async function submitServiceQuote(
  payload: ServiceQuotePayload,
): Promise<InquiryResponse> {
  return apiPost<InquiryResponse, ServiceQuotePayload>(
    "/service-quotes",
    payload,
  );
}

export async function portalLogin(
  identifier: string,
  password: string,
): Promise<PortalLoginResponse> {
  return apiPost<
    PortalLoginResponse,
    { identifier: string; password: string; device_name: string }
  >("/portal/login", {
    identifier,
    password,
    device_name: "winwin-customer-portal",
  });
}

export async function portalLogout(token: string): Promise<void> {
  await apiPost<unknown, Record<string, never>>(
    "/portal/logout",
    {},
    {
      headers: { Authorization: `Bearer ${token}` },
    },
  );
}

export async function getPortalDashboard(
  token: string,
): Promise<CustomerPortalDashboard> {
  const res = await apiGet<ApiResponse<CustomerPortalDashboard>>(
    "/portal/dashboard",
    {
      cache: "no-store",
      headers: { Authorization: `Bearer ${token}` },
    },
  );
  return res.data;
}

export async function getPortalReservations(
  token: string,
): Promise<PortalReservation[]> {
  const res = await apiGet<ApiResponse<PortalReservation[]>>(
    "/portal/reservations",
    {
      cache: "no-store",
      headers: { Authorization: `Bearer ${token}` },
    },
  );
  return res.data;
}

export async function getPortalReceipts(
  token: string,
): Promise<PortalReceipt[]> {
  const res = await apiGet<ApiResponse<PortalReceipt[]>>("/portal/receipts", {
    cache: "no-store",
    headers: { Authorization: `Bearer ${token}` },
  });
  return res.data;
}

export async function getPortalContracts(
  token: string,
): Promise<PortalContract[]> {
  const res = await apiGet<ApiResponse<PortalContract[]>>("/portal/contracts", {
    cache: "no-store",
    headers: { Authorization: `Bearer ${token}` },
  });
  return res.data;
}

export async function downloadAuthenticatedPdf(
  url: string,
  token: string,
  filename: string,
): Promise<void> {
  const response = await fetch(url, {
    headers: { Authorization: `Bearer ${token}` },
  });
  if (!response.ok) {
    throw new Error(`Unable to download PDF (${response.status})`);
  }
  const blob = await response.blob();
  const objectUrl = URL.createObjectURL(blob);
  const anchor = document.createElement("a");
  anchor.href = objectUrl;
  anchor.download = filename;
  document.body.appendChild(anchor);
  anchor.click();
  anchor.remove();
  URL.revokeObjectURL(objectUrl);
}
