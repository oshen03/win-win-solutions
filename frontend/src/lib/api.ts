import type {
  ApiResponse,
  HomePortalData,
  InquiryPayload,
  InquiryResponse,
  PageMeta,
  PaginatedPropertiesResponse,
  Project,
  ProjectsResponse,
  PropertyAdsResponse,
  PropertyDetailResponse,
  ServicesResponse,
} from "@/types/api";

export const API_BASE_URL = (
  process.env.NEXT_PUBLIC_API_URL || "http://localhost:8000/api/v1"
).replace(/\/+$/, "");

export const SITE_URL = (
  process.env.NEXT_PUBLIC_SITE_URL || "http://localhost:3000"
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

export async function getPropertyAds(
  category?: string,
): Promise<PropertyAdsResponse> {
  const qs = category ? `?category=${encodeURIComponent(category)}` : "";
  return apiGet<PropertyAdsResponse>(`/property-ads${qs}`, {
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
