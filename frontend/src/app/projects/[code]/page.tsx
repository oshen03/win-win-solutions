import type { Metadata } from "next";
import Link from "next/link";
import { notFound } from "next/navigation";
import {
  ArrowLeft,
  BadgeCheck,
  Clock,
  FileSpreadsheet,
  FileText,
  MapPin,
  ShieldCheck,
} from "lucide-react";
import { JsonLd } from "@/components/seo/JsonLd";
import { ApiNotFoundError, getProjectByCode, SITE_URL } from "@/lib/api";
import { formatDate, formatLkr, formatPercent } from "@/lib/format";

export const revalidate = 60;

interface ProjectDetailPageProps {
  params: Promise<{ code: string }>;
}

export async function generateMetadata({
  params,
}: ProjectDetailPageProps): Promise<Metadata> {
  const { code } = await params;

  try {
    const project = await getProjectByCode(code);
    const canonical = `${SITE_URL}/projects/${project.code}`;
    const description =
      project.notes ||
      `${project.name} (${project.code}) in ${project.location || "Sri Lanka"} — ${project.extent.saleablePerches} saleable perches across ${project.lotsCount} subdivided lots.`;

    return {
      title: `${project.name} (${project.code}) — Land ERP`,
      description,
      alternates: { canonical },
      openGraph: {
        type: "article",
        title: `${project.name} | Win Win Solutions Land ERP`,
        description,
        url: canonical,
      },
      twitter: {
        card: "summary_large_image",
        title: `${project.name} | Win Win Solutions Land ERP`,
        description,
      },
    };
  } catch {
    return {
      title: "Land Development Project",
      description:
        "Land development feasibility report and subdivided lot availability.",
    };
  }
}

function lotStatusClass(status: string): string {
  switch (status) {
    case "Available":
      return "border-emerald-500/40 bg-emerald-500/15 text-emerald-300";
    case "Reserved":
      return "border-brand-gold/40 bg-brand-gold/15 text-brand-gold";
    default:
      return "border-line bg-canvas-elevated text-ink-muted";
  }
}

export default async function ProjectDetailPage({
  params,
}: ProjectDetailPageProps) {
  const { code } = await params;

  let project;
  try {
    project = await getProjectByCode(code);
  } catch (error) {
    if (error instanceof ApiNotFoundError) {
      notFound();
    }
    throw error;
  }

  const governanceTiers = [
    project.governance.assistantManager,
    project.governance.accountsManager,
    project.governance.branchManager,
    project.governance.director,
  ];

  const breadcrumbSchema: Record<string, unknown> = {
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    itemListElement: [
      { "@type": "ListItem", position: 1, name: "Home", item: `${SITE_URL}/` },
      {
        "@type": "ListItem",
        position: 2,
        name: "Land Projects",
        item: `${SITE_URL}/projects`,
      },
      {
        "@type": "ListItem",
        position: 3,
        name: project.name,
        item: `${SITE_URL}/projects/${project.code}`,
      },
    ],
  };

  return (
    <>
      <JsonLd data={breadcrumbSchema} />

      <div className="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <Link
          href="/projects"
          className="inline-flex items-center gap-1.5 text-xs font-semibold text-ink-muted transition hover:text-brand-red"
        >
          <ArrowLeft className="h-3.5 w-3.5" />
          <span>Back to Land Projects</span>
        </Link>

        {/* Project Title & Report Exports */}
        <div className="mt-4 flex flex-col justify-between gap-4 border-b border-line pb-6 lg:flex-row lg:items-end">
          <div>
            <div className="flex flex-wrap items-center gap-2">
              <span className="rounded-md border border-brand-red/40 bg-brand-red/15 px-2.5 py-1 text-xs font-extrabold text-brand-red">
                {project.code}
              </span>
              <span className="rounded-md border border-line bg-canvas-elevated px-2.5 py-1 text-xs font-semibold text-white">
                {project.status}
              </span>
              <span className="inline-flex items-center gap-1 rounded-md border border-emerald-500/30 bg-emerald-500/10 px-2.5 py-1 text-xs font-semibold text-emerald-300">
                <ShieldCheck className="h-3.5 w-3.5" />
                {project.approvalStage}
              </span>
            </div>

            <h1 className="mt-3 font-heading text-2xl font-black text-white sm:text-3xl">
              {project.name}
            </h1>

            <p className="mt-2 flex items-center gap-1.5 text-sm text-ink-muted">
              <MapPin className="h-4 w-4 shrink-0 text-brand-red" />
              <span>
                {project.location || "Sri Lanka"} &bull; Branch: {project.branch}
              </span>
            </p>
          </div>

          <div className="flex flex-wrap gap-3">
            <a
              href={project.reports.pdfUrl}
              target="_blank"
              rel="noopener noreferrer"
              className="btn-crimson px-4 py-2.5 text-xs"
            >
              <FileText className="h-4 w-4" />
              <span>Printable Executive PDF</span>
            </a>
            <a
              href={project.reports.excelUrl}
              target="_blank"
              rel="noopener noreferrer"
              className="inline-flex items-center gap-2 rounded-lg border border-emerald-500/40 bg-emerald-500/15 px-4 py-2.5 text-xs font-bold text-emerald-300 transition hover:bg-emerald-600 hover:text-white"
            >
              <FileSpreadsheet className="h-4 w-4" />
              <span>Multi-Sheet Excel (.xlsx)</span>
            </a>
          </div>
        </div>

        {/* Financial Feasibility Summary Cards */}
        <section className="mt-8 rounded-2xl border border-line bg-canvas-surface p-6 shadow-card">
          <h2 className="font-heading text-lg font-extrabold text-white">
            Project Financial Feasibility Summary
          </h2>

          <div className="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div className="rounded-xl border border-line bg-canvas p-4">
              <p className="text-[11px] uppercase tracking-wider text-ink-muted">
                Total Land Extent
              </p>
              <p className="mt-1.5 font-heading text-xl font-black text-white">
                {project.extent.totalPerches.toLocaleString("en-LK", {
                  maximumFractionDigits: 2,
                })}{" "}
                Pcs
              </p>
              <p className="mt-1 text-xs text-ink-muted">
                {project.extent.acres}A {project.extent.roods}R{" "}
                {project.extent.perches}P
              </p>
            </div>

            <div className="rounded-xl border border-line bg-canvas p-4">
              <p className="text-[11px] uppercase tracking-wider text-ink-muted">
                Saleable Extent
              </p>
              <p className="mt-1.5 font-heading text-xl font-black text-white">
                {project.extent.saleablePerches.toLocaleString("en-LK", {
                  maximumFractionDigits: 2,
                })}{" "}
                Pcs
              </p>
              <p className="mt-1 text-xs text-brand-red">
                Reservations: {project.extent.reservationsPerches.toFixed(2)} Pcs
              </p>
            </div>

            <div className="rounded-xl border border-line bg-canvas p-4">
              <p className="text-[11px] uppercase tracking-wider text-ink-muted">
                Estimated Total Cost
              </p>
              <p className="mt-1.5 font-heading text-xl font-black text-white">
                {formatLkr(project.financials.totalEstimatedCost)}
              </p>
              <p className="mt-1 text-xs text-ink-muted">
                {formatLkr(project.financials.costPerPerch)} / Perch
              </p>
            </div>

            <div className="rounded-xl border border-line bg-canvas p-4">
              <p className="text-[11px] uppercase tracking-wider text-ink-muted">
                Projected Net Profit
              </p>
              <p className="mt-1.5 font-heading text-xl font-black text-emerald-400">
                {formatLkr(project.financials.projectedProfit)}
              </p>
              <p className="mt-1 text-xs font-semibold text-brand-gold">
                ROI on Cost: {formatPercent(project.financials.roiOnCost)} &bull;
                Monthly: {formatPercent(project.financials.monthlyRoiOnCost)}
              </p>
            </div>
          </div>
        </section>

        {/* Subdivided Lots Table */}
        <section className="mt-8 rounded-2xl border border-line bg-canvas-surface p-6 shadow-card">
          <div className="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
            <h2 className="font-heading text-lg font-extrabold text-white">
              Subdivided Lots / Blocks ({project.lots?.length ?? 0} Lots)
            </h2>
            <p className="text-xs text-ink-muted">
              Avg. Selling Price:{" "}
              <strong className="text-brand-gold">
                {formatLkr(project.financials.avgSellingPricePerPerch)} / Perch
              </strong>
            </p>
          </div>

          <div className="mt-5 overflow-x-auto">
            <table className="w-full min-w-[640px] border-collapse text-left text-sm">
              <thead>
                <tr className="border-b border-line text-xs uppercase tracking-wider text-ink-muted">
                  <th className="py-3 pr-4">Lot #</th>
                  <th className="px-4 py-3">Extent (Pcs)</th>
                  <th className="px-4 py-3">Price / Perch</th>
                  <th className="px-4 py-3">Total Selling Price</th>
                  <th className="px-4 py-3">Status</th>
                  <th className="py-3 pl-4">Sales Method</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-line/60">
                {project.lots && project.lots.length > 0 ? (
                  project.lots.map((lot) => (
                    <tr
                      key={lot.id}
                      className="transition hover:bg-canvas-elevated/60"
                    >
                      <td className="py-3.5 pr-4 font-bold text-white">
                        {lot.lotNumber}
                      </td>
                      <td className="px-4 py-3.5 text-ink-secondary">
                        {lot.extentPerches.toFixed(2)} Pcs
                      </td>
                      <td className="px-4 py-3.5 text-ink-secondary">
                        {formatLkr(lot.pricePerPerch)}
                      </td>
                      <td className="px-4 py-3.5 font-bold text-brand-red">
                        {formatLkr(lot.totalPrice)}
                      </td>
                      <td className="px-4 py-3.5">
                        <span
                          className={`inline-flex rounded-full border px-2.5 py-0.5 text-xs font-bold ${lotStatusClass(lot.status)}`}
                        >
                          {lot.status}
                        </span>
                      </td>
                      <td className="py-3.5 pl-4 text-ink-secondary">
                        {lot.salesMethod}
                      </td>
                    </tr>
                  ))
                ) : (
                  <tr>
                    <td
                      colSpan={6}
                      className="py-8 text-center text-sm text-ink-muted"
                    >
                      No subdivided lot blocks registered yet.
                    </td>
                  </tr>
                )}
              </tbody>
            </table>
          </div>
        </section>

        {/* 4-Tier Governance & Approval Sign-offs */}
        <section className="mt-8 rounded-2xl border border-line bg-canvas-surface p-6 shadow-card">
          <h2 className="font-heading text-lg font-extrabold text-white">
            4-Tier Governance &amp; Approval Sign-Offs
          </h2>
          <p className="mt-1 text-xs text-ink-muted">
            Every feasibility sheet is independently audited before public sales
            launch.
          </p>

          <div className="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            {governanceTiers.map((tier) => (
              <div
                key={tier.role}
                className="rounded-xl border border-line bg-canvas p-4 text-center"
              >
                <p className="text-[11px] font-bold uppercase tracking-wider text-ink-muted">
                  {tier.role}
                </p>
                <p className="mt-2 text-sm font-bold text-white">{tier.name}</p>
                <div className="mt-3 flex items-center justify-center gap-1.5 text-xs">
                  {tier.isApproved ? (
                    <span className="inline-flex items-center gap-1 font-semibold text-emerald-400">
                      <BadgeCheck className="h-4 w-4" />
                      <span>
                        Approved{" "}
                        {tier.approvedAt ? `• ${formatDate(tier.approvedAt)}` : ""}
                      </span>
                    </span>
                  ) : (
                    <span className="inline-flex items-center gap-1 font-semibold text-brand-gold">
                      <Clock className="h-4 w-4" />
                      <span>Pending Review</span>
                    </span>
                  )}
                </div>
              </div>
            ))}
          </div>
        </section>
      </div>
    </>
  );
}
