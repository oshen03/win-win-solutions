import type { Metadata } from "next";
import Link from "next/link";
import {
  FileSpreadsheet,
  FileText,
  Landmark,
  Layers,
  MapPin,
  ShieldCheck,
  TrendingUp,
} from "lucide-react";
import { getPageMeta, getProjects, SITE_URL } from "@/lib/api";
import { formatLkr, formatPercent } from "@/lib/format";
import type { Project } from "@/types/api";

export const revalidate = 60;

export async function generateMetadata(): Promise<Metadata> {
  try {
    const meta = await getPageMeta("projects");
    return {
      title: meta.title,
      description: meta.description,
      keywords: meta.keywords,
      alternates: { canonical: `${SITE_URL}/projects` },
      openGraph: {
        type: "website",
        siteName: meta.openGraph.siteName,
        title: meta.openGraph.title,
        description: meta.openGraph.description,
        url: `${SITE_URL}/projects`,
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
      title: "Land Development Projects & Feasibility ERP",
      description:
        "Review systematically engineered land subdivision projects with lot availability, BOQ feasibility summaries, and Director-approved governance.",
      alternates: { canonical: `${SITE_URL}/projects` },
    };
  }
}

function statusBadgeClass(status: string): string {
  switch (status) {
    case "Selling":
      return "border-emerald-500/40 bg-emerald-500/15 text-emerald-300";
    case "In Development":
      return "border-brand-gold/40 bg-brand-gold/15 text-brand-gold";
    case "Completed":
      return "border-sky-500/40 bg-sky-500/15 text-sky-300";
    default:
      return "border-line bg-canvas-elevated text-ink-secondary";
  }
}

export default async function ProjectsPage() {
  let projects: Project[] = [];

  try {
    const res = await getProjects();
    projects = res.data;
  } catch {
    projects = [];
  }

  return (
    <div className="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
      <div className="mb-10">
        <span className="section-eyebrow">Land Feasibility ERP</span>
        <h1 className="mt-3 font-heading text-3xl font-black text-white sm:text-4xl">
          Land Development <span className="gradient-text">Projects</span>
        </h1>
        <p className="mt-3 max-w-3xl text-sm leading-relaxed text-ink-muted">
          Each project is systematically engineered through our enterprise
          Feasibility ERP — from raw acreage survey conversions and
          multi-category BOQ ledgers to subdivided lot yields and 5-year Easy
          Payment (EP) capital recovery models.
        </p>
      </div>

      {projects.length === 0 ? (
        <div className="rounded-2xl border border-line bg-canvas-surface px-6 py-16 text-center shadow-card">
          <Landmark className="mx-auto h-10 w-10 text-ink-muted" />
          <h2 className="mt-4 font-heading text-lg font-bold text-white">
            No active land development projects available right now
          </h2>
          <p className="mt-2 text-sm text-ink-muted">
            Check back soon or browse our verified brokering property catalog.
          </p>
          <Link href="/properties" className="btn-crimson mt-6">
            Explore Properties
          </Link>
        </div>
      ) : (
        <div className="grid grid-cols-1 gap-6 lg:grid-cols-2">
          {projects.map((project) => (
            <article
              key={project.id}
              className="flex h-full flex-col rounded-2xl border border-line border-l-4 border-l-brand-red bg-canvas-surface p-6 shadow-card transition hover:border-brand-red/60"
            >
              <div className="flex flex-wrap items-start justify-between gap-3">
                <div>
                  <div className="flex flex-wrap items-center gap-2">
                    <span className="rounded-md border border-brand-red/40 bg-brand-red/15 px-2.5 py-0.5 text-xs font-extrabold text-brand-red">
                      {project.code}
                    </span>
                    <span
                      className={`rounded-md border px-2.5 py-0.5 text-xs font-bold ${statusBadgeClass(project.status)}`}
                    >
                      {project.status}
                    </span>
                  </div>

                  <h2 className="mt-2.5 font-heading text-xl font-extrabold text-white">
                    <Link
                      href={`/projects/${project.code}`}
                      className="transition hover:text-brand-red"
                    >
                      {project.name}
                    </Link>
                  </h2>

                  <p className="mt-1 flex items-center gap-1.5 text-xs text-ink-muted">
                    <MapPin className="h-3.5 w-3.5 shrink-0 text-brand-red" />
                    <span>
                      {project.location || "Sri Lanka"} &bull; Branch:{" "}
                      {project.branch}
                    </span>
                  </p>
                </div>

                <span className="inline-flex items-center gap-1 rounded-lg border border-emerald-500/30 bg-emerald-500/10 px-2.5 py-1 text-[11px] font-bold text-emerald-300">
                  <ShieldCheck className="h-3.5 w-3.5" />
                  {project.approvalStage}
                </span>
              </div>

              {/* Core Financial Metrics Strip */}
              <div className="my-5 grid grid-cols-2 gap-3 rounded-xl border border-line/70 bg-canvas/80 p-4 sm:grid-cols-4">
                <div>
                  <p className="text-[10px] uppercase tracking-wider text-ink-muted">
                    Total Extent
                  </p>
                  <p className="mt-1 font-heading text-sm font-bold text-white">
                    {project.extent.totalPerches.toLocaleString("en-LK", {
                      maximumFractionDigits: 1,
                    })}{" "}
                    Pcs
                  </p>
                </div>
                <div>
                  <p className="text-[10px] uppercase tracking-wider text-ink-muted">
                    Saleable
                  </p>
                  <p className="mt-1 font-heading text-sm font-bold text-white">
                    {project.extent.saleablePerches.toLocaleString("en-LK", {
                      maximumFractionDigits: 1,
                    })}{" "}
                    Pcs
                  </p>
                </div>
                <div>
                  <p className="text-[10px] uppercase tracking-wider text-ink-muted">
                    Est. Cost
                  </p>
                  <p className="mt-1 font-heading text-sm font-bold text-white">
                    {formatLkr(project.financials.totalEstimatedCost, {
                      compact: true,
                    })}
                  </p>
                </div>
                <div>
                  <p className="text-[10px] uppercase tracking-wider text-ink-muted">
                    Projected Sales
                  </p>
                  <p className="mt-1 font-heading text-sm font-bold text-brand-gold">
                    {formatLkr(project.financials.totalProjectedSales, {
                      compact: true,
                    })}
                  </p>
                </div>
              </div>

              {/* Net Profit & ROI Bar */}
              <div className="mb-4 flex flex-wrap items-center justify-between gap-2 rounded-xl border border-line bg-canvas px-4 py-2.5 text-xs">
                <div className="flex items-center gap-1.5">
                  <TrendingUp className="h-4 w-4 text-emerald-400" />
                  <span className="text-ink-muted">Projected Net Profit:</span>
                  <strong className="text-emerald-400">
                    {formatLkr(project.financials.projectedProfit)}
                  </strong>
                </div>
                <div>
                  <span className="text-ink-muted">ROI on Cost: </span>
                  <strong className="text-brand-red">
                    {formatPercent(project.financials.roiOnCost)}
                  </strong>
                </div>
              </div>

              <p className="flex-1 text-xs leading-relaxed text-ink-secondary">
                {project.notes ||
                  "Fully subdivided lot plan with access road, drainage, and utility approvals. Financial feasibility certified by the Director Board."}
              </p>

              {/* Actions */}
              <div className="mt-6 flex flex-wrap items-center gap-2.5 border-t border-line pt-4">
                <Link
                  href={`/projects/${project.code}`}
                  className="btn-ghost-dark px-3.5 py-2 text-xs"
                >
                  <Layers className="h-3.5 w-3.5 text-brand-gold" />
                  <span>
                    View Lots ({project.lotsCount}
                    {project.availableLotsCount !== null
                      ? ` • ${project.availableLotsCount} Open`
                      : ""}
                    )
                  </span>
                </Link>

                <a
                  href={project.reports.pdfUrl}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="btn-crimson px-3.5 py-2 text-xs"
                >
                  <FileText className="h-3.5 w-3.5" />
                  <span>Executive PDF</span>
                </a>

                <a
                  href={project.reports.excelUrl}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="inline-flex items-center gap-1.5 rounded-lg border border-emerald-500/40 bg-emerald-500/15 px-3.5 py-2 text-xs font-bold text-emerald-300 transition hover:bg-emerald-600 hover:text-white"
                >
                  <FileSpreadsheet className="h-3.5 w-3.5" />
                  <span>Feasibility Excel</span>
                </a>
              </div>
            </article>
          ))}
        </div>
      )}
    </div>
  );
}
