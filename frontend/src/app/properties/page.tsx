import type { Metadata } from "next";
import Link from "next/link";
import { ChevronLeft, ChevronRight, SearchX } from "lucide-react";
import { PropertyCard } from "@/components/properties/PropertyCard";
import { PropertyFilterBar } from "@/components/properties/PropertyFilterBar";
import { getPageMeta, getProperties, SITE_URL } from "@/lib/api";
import { DEFAULT_PROPERTY_FACETS } from "@/lib/fallbacks";
import type { PaginatedPropertiesResponse } from "@/types/api";

interface PropertiesPageProps {
  searchParams: Promise<{
    district?: string;
    property_type?: string;
    propertyType?: string;
    price_range?: string;
    priceRange?: string;
    search?: string;
    page?: string;
  }>;
}

export async function generateMetadata(): Promise<Metadata> {
  try {
    const meta = await getPageMeta("properties");
    return {
      title: meta.title,
      description: meta.description,
      keywords: meta.keywords,
      alternates: { canonical: `${SITE_URL}/properties` },
      openGraph: {
        type: "website",
        siteName: meta.openGraph.siteName,
        title: meta.openGraph.title,
        description: meta.openGraph.description,
        url: `${SITE_URL}/properties`,
        images: [{ url: meta.openGraph.imageUrl, alt: meta.openGraph.title }],
      },
      twitter: {
        card: "summary_large_image",
        title: meta.openGraph.title,
        description: meta.openGraph.description,
        images: [meta.openGraph.imageUrl],
      },
    };
  } catch {
    return {
      title: "Real Estate Brokering & Verified Land Listings",
      description:
        "Explore clear-deed bare lands, commercial plots, and plantation estates across Kegalle, Kandy, Kurunegala, and Colombo.",
      alternates: { canonical: `${SITE_URL}/properties` },
    };
  }
}

export default async function PropertiesPage({
  searchParams,
}: PropertiesPageProps) {
  const params = await searchParams;
  const district = params.district ?? "";
  const propertyType = params.property_type ?? params.propertyType ?? "";
  const priceRange = params.price_range ?? params.priceRange ?? "";
  const search = params.search ?? "";
  const page = Math.max(1, Number(params.page) || 1);

  let response: PaginatedPropertiesResponse = {
    data: [],
    meta: {
      currentPage: 1,
      from: null,
      lastPage: 1,
      perPage: 9,
      to: null,
      total: 0,
    },
    links: { first: null, last: null, prev: null, next: null },
    facets: DEFAULT_PROPERTY_FACETS,
  };

  try {
    response = await getProperties(
      {
        district: district || undefined,
        propertyType: propertyType || undefined,
        priceRange: priceRange || undefined,
        search: search || undefined,
        page,
      },
      { revalidate: 60 },
    );
  } catch {
    // Graceful empty fallback if backend is offline
  }

  const facets = response.facets ?? DEFAULT_PROPERTY_FACETS;

  const buildPageHref = (targetPage: number): string => {
    const qs = new URLSearchParams();
    if (district) qs.set("district", district);
    if (propertyType) qs.set("property_type", propertyType);
    if (priceRange) qs.set("price_range", priceRange);
    if (search) qs.set("search", search);
    if (targetPage > 1) qs.set("page", String(targetPage));
    const query = qs.toString();
    return query ? `/properties?${query}` : "/properties";
  };

  return (
    <div className="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
      {/* Page Header */}
      <div className="mb-8">
        <span className="section-eyebrow">Real Estate Catalog</span>
        <h1 className="mt-3 font-heading text-3xl font-black text-white sm:text-4xl">
          Verified <span className="gradient-text">Properties For Sale</span>
        </h1>
        <p className="mt-2 max-w-2xl text-sm text-ink-muted">
          Explore clear-deed Sinnakkara and Bim Saviya lands, highway commercial
          plots, and plantation estates verified across Sri Lanka.
        </p>
      </div>

      {/* Interactive Filter Bar (Client Leaf) */}
      <div className="mb-8">
        <PropertyFilterBar
          facets={facets}
          initialValues={{ district, propertyType, priceRange, search }}
        />
      </div>

      {/* Results Count */}
      <div className="mb-6 flex items-center justify-between text-xs text-ink-muted">
        <p>
          Showing{" "}
          <span className="font-bold text-white">{response.data.length}</span>{" "}
          of{" "}
          <span className="font-bold text-white">{response.meta.total}</span>{" "}
          verified listings
        </p>
        {response.meta.lastPage > 1 && (
          <p>
            Page {response.meta.currentPage} of {response.meta.lastPage}
          </p>
        )}
      </div>

      {/* Listings Grid */}
      {response.data.length === 0 ? (
        <div className="rounded-2xl border border-line bg-canvas-surface px-6 py-16 text-center shadow-card">
          <SearchX className="mx-auto h-10 w-10 text-ink-muted" />
          <h2 className="mt-4 font-heading text-lg font-bold text-white">
            No properties match your filter criteria
          </h2>
          <p className="mt-2 text-sm text-ink-muted">
            Try clearing a filter or browse all verified listings currently
            available.
          </p>
          <Link href="/properties" className="btn-crimson mt-6">
            Reset All Filters
          </Link>
        </div>
      ) : (
        <div className="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
          {response.data.map((property) => (
            <PropertyCard key={property.id} property={property} />
          ))}
        </div>
      )}

      {/* URL-Preserving Pagination */}
      {response.meta.lastPage > 1 && (
        <nav
          aria-label="Properties pagination"
          className="mt-10 flex items-center justify-center gap-2"
        >
          {response.meta.currentPage > 1 ? (
            <Link
              href={buildPageHref(response.meta.currentPage - 1)}
              className="btn-ghost-dark px-3.5 py-2 text-xs"
            >
              <ChevronLeft className="h-4 w-4" />
              <span>Previous</span>
            </Link>
          ) : (
            <span className="inline-flex cursor-not-allowed items-center gap-1.5 rounded-lg border border-line/50 px-3.5 py-2 text-xs text-ink-muted/50">
              <ChevronLeft className="h-4 w-4" />
              <span>Previous</span>
            </span>
          )}

          {Array.from(
            { length: response.meta.lastPage },
            (_, idx) => idx + 1,
          ).map((pageNum) => (
            <Link
              key={pageNum}
              href={buildPageHref(pageNum)}
              aria-current={
                pageNum === response.meta.currentPage ? "page" : undefined
              }
              className={`flex h-9 w-9 items-center justify-center rounded-lg border text-xs font-bold transition ${
                pageNum === response.meta.currentPage
                  ? "border-brand-red bg-brand-red text-white shadow-glow"
                  : "border-line bg-canvas-surface text-ink-secondary hover:border-brand-red/60 hover:text-white"
              }`}
            >
              {pageNum}
            </Link>
          ))}

          {response.meta.currentPage < response.meta.lastPage ? (
            <Link
              href={buildPageHref(response.meta.currentPage + 1)}
              className="btn-ghost-dark px-3.5 py-2 text-xs"
            >
              <span>Next</span>
              <ChevronRight className="h-4 w-4" />
            </Link>
          ) : (
            <span className="inline-flex cursor-not-allowed items-center gap-1.5 rounded-lg border border-line/50 px-3.5 py-2 text-xs text-ink-muted/50">
              <span>Next</span>
              <ChevronRight className="h-4 w-4" />
            </span>
          )}
        </nav>
      )}
    </div>
  );
}
