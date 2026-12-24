"use client";

import { useEffect, useState } from "react";
import { useRouter } from "next/navigation";
import {
  Building2,
  CheckCircle2,
  Clock,
  Download,
  FileText,
  HardHat,
  Loader2,
  LogOut,
  MapPin,
  Receipt,
  Sun,
} from "lucide-react";
import {
  downloadAuthenticatedPdf,
  getPortalContracts,
  getPortalDashboard,
  getPortalReceipts,
  getPortalReservations,
  portalLogout,
} from "@/lib/api";
import { formatDate, formatLkr } from "@/lib/format";
import type {
  CustomerPortalDashboard,
  PortalContract,
  PortalReceipt,
  PortalReservation,
} from "@/types/api";

type PortalTab = "overview" | "deeds" | "receipts" | "construction";

export default function CustomerPortalDashboardPage() {
  const router = useRouter();
  const [token, setToken] = useState<string | null>(null);
  const [activeTab, setActiveTab] = useState<PortalTab>("overview");
  const [loading, setLoading] = useState(true);
  const [errorMsg, setErrorMsg] = useState<string | null>(null);

  const [dashboard, setDashboard] = useState<CustomerPortalDashboard | null>(
    null,
  );
  const [reservations, setReservations] = useState<PortalReservation[]>([]);
  const [receipts, setReceipts] = useState<PortalReceipt[]>([]);
  const [contracts, setContracts] = useState<PortalContract[]>([]);

  useEffect(() => {
    const stored =
      typeof window !== "undefined"
        ? window.sessionStorage.getItem("wws_portal_token")
        : null;

    if (!stored) {
      router.replace("/portal/login");
      return;
    }

    setToken(stored);

    Promise.all([
      getPortalDashboard(stored),
      getPortalReservations(stored),
      getPortalReceipts(stored),
      getPortalContracts(stored),
    ])
      .then(([dash, resList, recList, conList]) => {
        setDashboard(dash);
        setReservations(resList);
        setReceipts(recList);
        setContracts(conList);
      })
      .catch(() => {
        window.sessionStorage.removeItem("wws_portal_token");
        router.replace("/portal/login");
      })
      .finally(() => setLoading(false));
  }, [router]);

  const handleLogout = async () => {
    if (token) {
      try {
        await portalLogout(token);
      } catch {
        // Ignore signout error
      }
    }
    if (typeof window !== "undefined") {
      window.sessionStorage.removeItem("wws_portal_token");
    }
    router.replace("/portal/login");
  };

  const handleDownloadPdf = async (url: string, filename: string) => {
    if (!token) return;
    setErrorMsg(null);
    try {
      await downloadAuthenticatedPdf(url, token, filename);
    } catch (err) {
      setErrorMsg(
        err instanceof Error ? err.message : "Failed to download PDF.",
      );
    }
  };

  if (loading || !dashboard) {
    return (
      <div className="flex min-h-[55vh] items-center justify-center bg-white">
        <Loader2 className="h-7 w-7 animate-spin text-brand-red" />
      </div>
    );
  }

  return (
    <div className="bg-white py-10 text-[#0B0B0B] sm:py-12">
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {/* Top Bar */}
        <div className="flex flex-col justify-between gap-4 rounded-2xl border border-black/10 bg-[#F6F6F5] p-5 sm:flex-row sm:items-center sm:p-6">
          <div>
            <span className="inline-block rounded-full border border-brand-red/20 bg-white px-3 py-0.5 text-xs font-extrabold text-brand-red">
              {dashboard.profile.customerCode}
            </span>
            <h1 className="mt-2 font-heading text-2xl font-extrabold text-[#0B0B0B]">
              Welcome, {dashboard.profile.fullName}
            </h1>
            <p className="mt-1 text-xs text-[#525252]">
              NIC: {dashboard.profile.nicOrPassport} &bull; Tel:{" "}
              {dashboard.profile.phonePrimary}
            </p>
          </div>

          <button
            type="button"
            onClick={handleLogout}
            className="btn-pill-light self-start px-4 py-2 text-xs sm:self-auto"
          >
            <LogOut className="h-4 w-4" />
            <span>Sign Out</span>
          </button>
        </div>

        {errorMsg && (
          <div className="mt-4 rounded-xl border border-red-200 bg-red-50 p-3 text-xs text-red-800">
            {errorMsg}
          </div>
        )}

        {/* KPI Row */}
        <div className="mt-6 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
          <div className="rounded-2xl border border-black/10 bg-white p-4">
            <p className="text-[11px] font-semibold uppercase tracking-wider text-[#525252]">
              Active Reservations
            </p>
            <p className="mt-1 font-heading text-2xl font-black text-[#0B0B0B]">
              {dashboard.kpis.activeReservationsCount}
            </p>
          </div>
          <div className="rounded-2xl border border-black/10 bg-white p-4">
            <p className="text-[11px] font-semibold uppercase tracking-wider text-[#525252]">
              Total Paid
            </p>
            <p className="mt-1 font-heading text-lg font-black text-emerald-700 sm:text-2xl">
              {formatLkr(dashboard.kpis.totalPaid, { compact: true })}
            </p>
          </div>
          <div className="rounded-2xl border border-black/10 bg-white p-4">
            <p className="text-[11px] font-semibold uppercase tracking-wider text-[#525252]">
              Balance Due
            </p>
            <p className="mt-1 font-heading text-lg font-black text-brand-red sm:text-2xl">
              {formatLkr(dashboard.kpis.outstandingBalance, { compact: true })}
            </p>
          </div>
          <div className="rounded-2xl border border-black/10 bg-white p-4">
            <p className="text-[11px] font-semibold uppercase tracking-wider text-[#525252]">
              Active Contracts
            </p>
            <p className="mt-1 font-heading text-2xl font-black text-[#0B0B0B]">
              {dashboard.kpis.activeContractsCount}
            </p>
          </div>
        </div>

        {/* Tabs */}
        <div className="mt-6 flex flex-wrap gap-2 border-b border-black/10 pb-4">
          {[
            { key: "overview" as const, label: "My Lots", icon: MapPin },
            { key: "deeds" as const, label: "Deed Tracker", icon: FileText },
            { key: "receipts" as const, label: "Receipts", icon: Receipt },
            {
              key: "construction" as const,
              label: "Construction & Solar",
              icon: HardHat,
            },
          ].map((tab) => {
            const Icon = tab.icon;
            return (
              <button
                key={tab.key}
                type="button"
                onClick={() => setActiveTab(tab.key)}
                className={`inline-flex items-center gap-2 rounded-full px-4 py-2 text-xs font-semibold transition ${
                  activeTab === tab.key
                    ? "bg-[#0B0B0B] text-white"
                    : "bg-[#F6F6F5] text-[#525252] hover:bg-black/10 hover:text-[#0B0B0B]"
                }`}
              >
                <Icon className="h-3.5 w-3.5" />
                <span>{tab.label}</span>
              </button>
            );
          })}
        </div>

        {/* TAB 1: Overview & My Lots */}
        {activeTab === "overview" && (
          <div className="mt-6 space-y-6">
            {reservations.length === 0 ? (
              <div className="rounded-2xl border border-black/10 bg-[#F6F6F5] p-8 text-center text-sm text-[#525252]">
                No land reservations found under your account yet.
              </div>
            ) : (
              reservations.map((res) => {
                const pct =
                  res.financials.netSellingPrice > 0
                    ? Math.min(
                        100,
                        Math.round(
                          (res.financials.totalPaid /
                            res.financials.netSellingPrice) *
                            100,
                        ),
                      )
                    : 0;
                return (
                  <div
                    key={res.id}
                    className="rounded-2xl border border-black/10 bg-white p-5 shadow-sm sm:p-6"
                  >
                    <div className="flex flex-wrap items-center justify-between gap-3">
                      <div>
                        <span className="text-xs font-extrabold text-brand-red">
                          {res.reservationCode}
                        </span>
                        <h2 className="font-heading text-lg font-extrabold text-[#0B0B0B]">
                          {res.project?.name || "Land Project"}{" "}
                          {res.lot
                            ? `— ${res.lot.lotNumber} (${res.lot.extentPerches} Pcs)`
                            : ""}
                        </h2>
                      </div>
                      <span className="rounded-full bg-[#F6F6F5] px-3 py-1 text-xs font-semibold text-[#0B0B0B]">
                        {res.status} &bull; {res.purchaseMode}
                      </span>
                    </div>

                    <div className="mt-4">
                      <div className="mb-1.5 flex justify-between text-xs text-[#525252]">
                        <span>Settlement Progress ({pct}%)</span>
                        <span>
                          Paid {formatLkr(res.financials.totalPaid)} of{" "}
                          {formatLkr(res.financials.netSellingPrice)}
                        </span>
                      </div>
                      <div className="h-2.5 w-full overflow-hidden rounded-full bg-[#F6F6F5]">
                        <div
                          className="h-full bg-emerald-600 transition-all"
                          style={{ width: `${pct}%` }}
                        />
                      </div>
                    </div>

                    {res.easyPayment && (
                      <div className="mt-5 border-t border-black/10 pt-4">
                        <p className="text-xs font-bold uppercase tracking-wider text-[#525252]">
                          Easy Payment ({res.easyPayment.loanNumber}) &bull;{" "}
                          {formatLkr(res.easyPayment.monthlyRental)} / mo
                        </p>
                        <div className="mt-3 overflow-x-auto">
                          <table className="w-full border-collapse text-left text-xs">
                            <thead>
                              <tr className="border-b border-black/10 text-[#525252]">
                                <th className="py-2 pr-3">#</th>
                                <th className="py-2 pr-3">Due Date</th>
                                <th className="py-2 pr-3">Rental</th>
                                <th className="py-2 pr-3">Paid</th>
                                <th className="py-2">Status</th>
                              </tr>
                            </thead>
                            <tbody className="divide-y divide-black/5">
                              {res.easyPayment.repayments.map((rep) => (
                                <tr key={rep.instalmentNumber}>
                                  <td className="py-2 pr-3 font-bold text-[#0B0B0B]">
                                    #{rep.instalmentNumber}
                                  </td>
                                  <td className="py-2 pr-3 text-[#525252]">
                                    {rep.dueDate ? formatDate(rep.dueDate) : "—"}
                                  </td>
                                  <td className="py-2 pr-3 text-[#0B0B0B]">
                                    {formatLkr(rep.scheduledRental)}
                                  </td>
                                  <td className="py-2 pr-3 font-semibold text-emerald-700">
                                    {formatLkr(rep.totalPaid)}
                                  </td>
                                  <td className="py-2 text-[#525252]">
                                    {rep.status}
                                  </td>
                                </tr>
                              ))}
                            </tbody>
                          </table>
                        </div>
                      </div>
                    )}
                  </div>
                );
              })
            )}
          </div>
        )}

        {/* TAB 2: Deed Transfer Tracker */}
        {activeTab === "deeds" && (
          <div className="mt-6 space-y-5">
            {reservations.map((res) => {
              const deed = res.deedTransfer;
              const steps = [
                {
                  label: "Instruction Received",
                  date: deed?.instructionReceivedDate,
                },
                { label: "Stamp Duty Paid", date: deed?.stampPaidDate },
                { label: "Deed Executed", date: deed?.deedDate },
                { label: "LR Registered", date: deed?.lrRegisteredDate },
                { label: "Handed Over", date: deed?.handoverDate },
              ];
              return (
                <div
                  key={res.id}
                  className="rounded-2xl border border-black/10 bg-white p-5 sm:p-6"
                >
                  <div className="flex flex-wrap items-center justify-between gap-2">
                    <h2 className="font-heading text-base font-extrabold text-[#0B0B0B]">
                      {res.reservationCode} &mdash; {res.project?.name}{" "}
                      {res.lot ? `(${res.lot.lotNumber})` : ""}
                    </h2>
                    <span className="text-xs font-bold text-brand-red">
                      {deed
                        ? `Deed #${deed.deedNo || "Pending"} • ${deed.status}`
                        : "Awaiting Settlement"}
                    </span>
                  </div>

                  <div className="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-5">
                    {steps.map((step) => {
                      const done = Boolean(step.date);
                      return (
                        <div
                          key={step.label}
                          className={`rounded-xl border p-3.5 ${
                            done
                              ? "border-emerald-200 bg-emerald-50"
                              : "border-black/10 bg-[#F6F6F5]"
                          }`}
                        >
                          <div className="flex items-center gap-1.5 text-xs font-bold text-[#0B0B0B]">
                            {done ? (
                              <CheckCircle2 className="h-4 w-4 shrink-0 text-emerald-600" />
                            ) : (
                              <Clock className="h-4 w-4 shrink-0 text-[#737373]" />
                            )}
                            <span>{step.label}</span>
                          </div>
                          <p className="mt-1.5 text-[11px] text-[#525252]">
                            {step.date ? formatDate(step.date) : "Pending"}
                          </p>
                        </div>
                      );
                    })}
                  </div>
                </div>
              );
            })}
          </div>
        )}

        {/* TAB 3: Receipts & Invoices */}
        {activeTab === "receipts" && (
          <div className="mt-6 rounded-2xl border border-black/10 bg-white p-5 sm:p-6">
            <h2 className="mb-4 font-heading text-lg font-extrabold text-[#0B0B0B]">
              Official Payment Receipts
            </h2>
            {receipts.length === 0 ? (
              <p className="text-sm text-[#525252]">
                No receipts posted to your account yet.
              </p>
            ) : (
              <div className="overflow-x-auto">
                <table className="w-full border-collapse text-left text-sm">
                  <thead>
                    <tr className="border-b border-black/10 text-xs uppercase text-[#525252]">
                      <th className="py-2.5 pr-4">Receipt No</th>
                      <th className="py-2.5 pr-4">Date</th>
                      <th className="py-2.5 pr-4">Type</th>
                      <th className="py-2.5 pr-4">Amount</th>
                      <th className="py-2.5 pr-4">Status</th>
                      <th className="py-2.5 text-right">PDF</th>
                    </tr>
                  </thead>
                  <tbody className="divide-y divide-black/5">
                    {receipts.map((rec) => (
                      <tr key={rec.receiptNo}>
                        <td className="py-3 pr-4 font-bold text-[#0B0B0B]">
                          {rec.receiptNo}
                        </td>
                        <td className="py-3 pr-4 text-[#525252]">
                          {rec.receiptDate ? formatDate(rec.receiptDate) : "—"}
                        </td>
                        <td className="py-3 pr-4 text-[#525252]">
                          {rec.receiptType}
                        </td>
                        <td className="py-3 pr-4 font-bold text-emerald-700">
                          {formatLkr(rec.amount)}
                        </td>
                        <td className="py-3 pr-4 text-xs text-[#0B0B0B]">
                          {rec.status}
                        </td>
                        <td className="py-3 text-right">
                          {rec.pdfUrl && (
                            <button
                              type="button"
                              onClick={() =>
                                handleDownloadPdf(
                                  rec.pdfUrl as string,
                                  `${rec.receiptNo}.pdf`,
                                )
                              }
                              className="inline-flex items-center gap-1.5 rounded-full bg-brand-red px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-redDark"
                            >
                              <Download className="h-3.5 w-3.5" />
                              <span>PDF</span>
                            </button>
                          )}
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            )}
          </div>
        )}

        {/* TAB 4: Construction & Solar Updates */}
        {activeTab === "construction" && (
          <div className="mt-6 space-y-6">
            {contracts.length === 0 ? (
              <div className="rounded-2xl border border-black/10 bg-[#F6F6F5] p-8 text-center text-sm text-[#525252]">
                No active construction or solar service contracts on your
                account.
              </div>
            ) : (
              contracts.map((contract) => (
                <div
                  key={contract.id}
                  className="rounded-2xl border border-black/10 bg-white p-5 sm:p-6"
                >
                  <div className="flex flex-wrap items-center justify-between gap-3">
                    <div>
                      <span className="text-xs font-extrabold text-brand-red">
                        {contract.contractNo}
                      </span>
                      <h2 className="font-heading text-lg font-extrabold text-[#0B0B0B]">
                        {contract.title}
                      </h2>
                    </div>
                    <div className="flex items-center gap-2 text-xs">
                      <span className="rounded-full bg-[#F6F6F5] px-3 py-1 font-bold text-[#0B0B0B]">
                        {contract.progressPct}% Complete
                      </span>
                      <span className="rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 font-bold text-emerald-800">
                        {contract.status}
                      </span>
                    </div>
                  </div>

                  {contract.solar && (
                    <div className="mt-4 flex flex-wrap items-center gap-4 rounded-xl border border-amber-200 bg-amber-50 p-3.5 text-xs text-amber-950">
                      <Sun className="h-4 w-4 text-amber-600" />
                      <span>
                        <strong>{contract.solar.capacityKw} kW</strong> (
                        {contract.solar.scheme} &bull;{" "}
                        {contract.solar.utilityProvider})
                      </span>
                      <span>
                        Status: <strong>{contract.solar.status}</strong>
                      </span>
                    </div>
                  )}

                  <div className="mt-5 grid grid-cols-1 gap-6 lg:grid-cols-2">
                    <div>
                      <h3 className="mb-2 flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-[#525252]">
                        <Building2 className="h-3.5 w-3.5 text-brand-red" />
                        Stage Milestones
                      </h3>
                      <div className="space-y-2">
                        {contract.milestones.map((ms) => (
                          <div
                            key={ms.id}
                            className="flex items-center justify-between rounded-xl border border-black/10 bg-[#F6F6F5] p-3 text-xs"
                          >
                            <div>
                              <p className="font-bold text-[#0B0B0B]">
                                {ms.stageName}
                              </p>
                              <p className="text-[#525252]">
                                {formatLkr(ms.netPayable)} &bull; {ms.status}
                              </p>
                            </div>
                            {ms.invoicePdfUrl && (
                              <button
                                type="button"
                                onClick={() =>
                                  handleDownloadPdf(
                                    ms.invoicePdfUrl as string,
                                    `${ms.invoiceNo || ms.id}.pdf`,
                                  )
                                }
                                className="inline-flex items-center gap-1 rounded-full border border-black/15 bg-white px-3 py-1 font-semibold text-[#0B0B0B] hover:border-brand-red"
                              >
                                <Download className="h-3 w-3" />
                                <span>{ms.invoiceNo || "Invoice"}</span>
                              </button>
                            )}
                          </div>
                        ))}
                      </div>
                    </div>

                    <div>
                      <h3 className="mb-2 flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-[#525252]">
                        <HardHat className="h-3.5 w-3.5 text-brand-red" />
                        Daily Site Logs
                      </h3>
                      {contract.siteLogs.length === 0 ? (
                        <p className="text-xs text-[#525252]">
                          No site logs posted yet.
                        </p>
                      ) : (
                        <div className="space-y-2">
                          {contract.siteLogs.map((log, i) => (
                            <div
                              key={`${log.logDate}-${i}`}
                              className="rounded-xl border border-black/10 bg-[#F6F6F5] p-3 text-xs"
                            >
                              <div className="flex justify-between font-bold text-[#0B0B0B]">
                                <span>
                                  {log.logDate
                                    ? formatDate(log.logDate)
                                    : "Today"}
                                </span>
                                <span className="text-brand-red">
                                  {log.weather}
                                </span>
                              </div>
                              <p className="mt-1 text-[#525252]">
                                {log.workCompleted}
                              </p>
                            </div>
                          ))}
                        </div>
                      )}
                    </div>
                  </div>
                </div>
              ))
            )}
          </div>
        )}
      </div>
    </div>
  );
}
