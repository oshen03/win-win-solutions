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

  const [dashboard, setDashboard] = useState<CustomerPortalDashboard | null>(null);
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
      setErrorMsg(err instanceof Error ? err.message : "Failed to download PDF.");
    }
  };

  if (loading || !dashboard) {
    return (
      <div className="flex min-h-[55vh] items-center justify-center">
        <Loader2 className="h-7 w-7 animate-spin text-brand-red" />
      </div>
    );
  }

  return (
    <div className="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
      {/* Top Bar */}
      <div className="flex flex-col justify-between gap-4 rounded-2xl border border-line bg-canvas-surface p-6 sm:flex-row sm:items-center">
        <div>
          <span className="inline-block rounded bg-brand-red/15 px-2.5 py-0.5 text-xs font-extrabold text-brand-red">
            {dashboard.profile.customerCode}
          </span>
          <h1 className="mt-2 font-heading text-2xl font-black text-white">
            Welcome, {dashboard.profile.fullName}
          </h1>
          <p className="mt-1 text-xs text-ink-muted">
            NIC: {dashboard.profile.nicOrPassport} &bull; Tel: {dashboard.profile.phonePrimary}
          </p>
        </div>

        <button
          type="button"
          onClick={handleLogout}
          className="inline-flex items-center gap-2 rounded-lg border border-line bg-canvas px-4 py-2 text-xs font-bold text-ink-secondary hover:border-brand-red hover:text-white"
        >
          <LogOut className="h-4 w-4" />
          <span>Sign Out</span>
        </button>
      </div>

      {errorMsg && (
        <div className="mt-4 rounded-xl border border-brand-red/40 bg-brand-red/10 p-3 text-xs text-red-300">
          {errorMsg}
        </div>
      )}

      {/* KPI Row */}
      <div className="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        <div className="rounded-xl border border-line bg-canvas-surface p-4">
          <p className="text-[11px] uppercase text-ink-muted">Active Reservations</p>
          <p className="mt-1 font-heading text-2xl font-black text-white">
            {dashboard.kpis.activeReservationsCount}
          </p>
        </div>
        <div className="rounded-xl border border-line bg-canvas-surface p-4">
          <p className="text-[11px] uppercase text-ink-muted">Total Paid To Date</p>
          <p className="mt-1 font-heading text-2xl font-black text-emerald-400">
            {formatLkr(dashboard.kpis.totalPaid)}
          </p>
        </div>
        <div className="rounded-xl border border-line bg-canvas-surface p-4">
          <p className="text-[11px] uppercase text-ink-muted">Balance Remaining</p>
          <p className="mt-1 font-heading text-2xl font-black text-brand-red">
            {formatLkr(dashboard.kpis.outstandingBalance)}
          </p>
        </div>
        <div className="rounded-xl border border-line bg-canvas-surface p-4">
          <p className="text-[11px] uppercase text-ink-muted">Active Contracts</p>
          <p className="mt-1 font-heading text-2xl font-black text-brand-gold">
            {dashboard.kpis.activeContractsCount}
          </p>
        </div>
      </div>

      {/* Tabs */}
      <div className="mt-6 flex flex-wrap gap-2 border-b border-line pb-4">
        {[
          { key: "overview" as const, label: "1. Overview & My Lots", icon: MapPin },
          { key: "deeds" as const, label: "2. Deed Transfer Tracker", icon: FileText },
          { key: "receipts" as const, label: "3. Receipts & Invoices", icon: Receipt },
          { key: "construction" as const, label: "4. Construction & Solar Updates", icon: HardHat },
        ].map((tab) => {
          const Icon = tab.icon;
          return (
            <button
              key={tab.key}
              type="button"
              onClick={() => setActiveTab(tab.key)}
              className={`inline-flex items-center gap-2 rounded-lg border px-4 py-2 text-xs font-bold transition ${
                activeTab === tab.key
                  ? "border-brand-red bg-brand-red text-white"
                  : "border-line bg-canvas-surface text-ink-secondary hover:text-white"
              }`}
            >
              <Icon className="h-4 w-4" />
              <span>{tab.label}</span>
            </button>
          );
        })}
      </div>

      {/* TAB 1: Overview & My Lots */}
      {activeTab === "overview" && (
        <div className="mt-6 space-y-6">
          {reservations.length === 0 ? (
            <div className="rounded-2xl border border-line bg-canvas-surface p-8 text-center text-sm text-ink-muted">
              No land reservations found under your customer account yet.
            </div>
          ) : (
            reservations.map((res) => {
              const pct =
                res.financials.netSellingPrice > 0
                  ? Math.min(100, Math.round((res.financials.totalPaid / res.financials.netSellingPrice) * 100))
                  : 0;
              return (
                <div
                  key={res.id}
                  className="rounded-2xl border border-line bg-canvas-surface p-6"
                >
                  <div className="flex flex-wrap items-center justify-between gap-3">
                    <div>
                      <span className="text-xs font-extrabold text-brand-red">
                        {res.reservationCode}
                      </span>
                      <h2 className="font-heading text-lg font-black text-white">
                        {res.project?.name || "Land Project"}{" "}
                        {res.lot ? `— ${res.lot.lotNumber} (${res.lot.extentPerches} Pcs)` : ""}
                      </h2>
                    </div>
                    <span className="rounded-md border border-line bg-canvas px-3 py-1 text-xs font-bold text-white">
                      {res.status} &bull; {res.purchaseMode}
                    </span>
                  </div>

                  <div className="mt-4">
                    <div className="mb-1.5 flex justify-between text-xs text-ink-muted">
                      <span>Settlement Progress ({pct}%)</span>
                      <span>
                        Paid {formatLkr(res.financials.totalPaid)} of{" "}
                        {formatLkr(res.financials.netSellingPrice)}
                      </span>
                    </div>
                    <div className="h-2.5 w-full overflow-hidden rounded-full bg-canvas">
                      <div
                        className="h-full bg-emerald-500 transition-all"
                        style={{ width: `${pct}%` }}
                      />
                    </div>
                  </div>

                  {res.easyPayment && (
                    <div className="mt-5 border-t border-line pt-4">
                      <p className="text-xs font-bold uppercase tracking-wider text-brand-gold">
                        Easy Payment Schedule ({res.easyPayment.loanNumber}) &bull; Monthly Rental:{" "}
                        {formatLkr(res.easyPayment.monthlyRental)}
                      </p>
                      <div className="mt-3 overflow-x-auto">
                        <table className="w-full border-collapse text-left text-xs">
                          <thead>
                            <tr className="border-b border-line text-ink-muted">
                              <th className="py-2 pr-3">#</th>
                              <th className="py-2 pr-3">Due Date</th>
                              <th className="py-2 pr-3">Rental</th>
                              <th className="py-2 pr-3">Paid</th>
                              <th className="py-2">Status</th>
                            </tr>
                          </thead>
                          <tbody className="divide-y divide-line/50">
                            {res.easyPayment.repayments.map((rep) => (
                              <tr key={rep.instalmentNumber}>
                                <td className="py-2 pr-3 font-bold text-white">
                                  #{rep.instalmentNumber}
                                </td>
                                <td className="py-2 pr-3 text-ink-secondary">
                                  {rep.dueDate ? formatDate(rep.dueDate) : "—"}
                                </td>
                                <td className="py-2 pr-3 text-white">
                                  {formatLkr(rep.scheduledRental)}
                                </td>
                                <td className="py-2 pr-3 text-emerald-400">
                                  {formatLkr(rep.totalPaid)}
                                </td>
                                <td className="py-2 text-ink-secondary">{rep.status}</td>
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
              { label: "Instruction Received", date: deed?.instructionReceivedDate },
              { label: "Stamp Duty Paid", date: deed?.stampPaidDate },
              { label: "Deed Executed", date: deed?.deedDate },
              { label: "Land Registry Registered", date: deed?.lrRegisteredDate },
              { label: "Handed Over to Client", date: deed?.handoverDate },
            ];
            return (
              <div
                key={res.id}
                className="rounded-2xl border border-line bg-canvas-surface p-6"
              >
                <div className="flex flex-wrap items-center justify-between gap-2">
                  <h2 className="font-heading text-base font-black text-white">
                    {res.reservationCode} &mdash; {res.project?.name}{" "}
                    {res.lot ? `(${res.lot.lotNumber})` : ""}
                  </h2>
                  <span className="text-xs font-bold text-brand-gold">
                    {deed ? `Deed #${deed.deedNo || "Pending"} • ${deed.status}` : "Awaiting Settlement"}
                  </span>
                </div>

                <div className="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-5">
                  {steps.map((step) => {
                    const done = Boolean(step.date);
                    return (
                      <div
                        key={step.label}
                        className={`rounded-xl border p-3.5 ${
                          done
                            ? "border-emerald-500/40 bg-emerald-500/10"
                            : "border-line bg-canvas"
                        }`}
                      >
                        <div className="flex items-center gap-1.5 text-xs font-bold text-white">
                          {done ? (
                            <CheckCircle2 className="h-4 w-4 text-emerald-400" />
                          ) : (
                            <Clock className="h-4 w-4 text-ink-muted" />
                          )}
                          <span>{step.label}</span>
                        </div>
                        <p className="mt-1.5 text-[11px] text-ink-muted">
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
        <div className="mt-6 rounded-2xl border border-line bg-canvas-surface p-6">
          <h2 className="mb-4 font-heading text-lg font-extrabold text-white">
            Official Payment Receipts
          </h2>
          {receipts.length === 0 ? (
            <p className="text-sm text-ink-muted">No receipts posted to your account yet.</p>
          ) : (
            <div className="overflow-x-auto">
              <table className="w-full border-collapse text-left text-sm">
                <thead>
                  <tr className="border-b border-line text-xs uppercase text-ink-muted">
                    <th className="py-2.5 pr-4">Receipt No</th>
                    <th className="py-2.5 pr-4">Date</th>
                    <th className="py-2.5 pr-4">Type</th>
                    <th className="py-2.5 pr-4">Amount</th>
                    <th className="py-2.5 pr-4">Status</th>
                    <th className="py-2.5 text-right">Official PDF</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-line/60">
                  {receipts.map((rec) => (
                    <tr key={rec.receiptNo}>
                      <td className="py-3 pr-4 font-bold text-white">{rec.receiptNo}</td>
                      <td className="py-3 pr-4 text-ink-secondary">
                        {rec.receiptDate ? formatDate(rec.receiptDate) : "—"}
                      </td>
                      <td className="py-3 pr-4 text-ink-secondary">{rec.receiptType}</td>
                      <td className="py-3 pr-4 font-bold text-emerald-400">
                        {formatLkr(rec.amount)}
                      </td>
                      <td className="py-3 pr-4 text-xs text-white">{rec.status}</td>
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
                            className="inline-flex items-center gap-1.5 rounded-lg border border-brand-red/40 bg-brand-red/10 px-3 py-1.5 text-xs font-bold text-brand-red hover:bg-brand-red hover:text-white"
                          >
                            <Download className="h-3.5 w-3.5" />
                            <span>Receipt PDF</span>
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
            <div className="rounded-2xl border border-line bg-canvas-surface p-8 text-center text-sm text-ink-muted">
              No active construction or solar service contracts on your account.
            </div>
          ) : (
            contracts.map((contract) => (
              <div
                key={contract.id}
                className="rounded-2xl border border-line bg-canvas-surface p-6"
              >
                <div className="flex flex-wrap items-center justify-between gap-3">
                  <div>
                    <span className="text-xs font-extrabold text-brand-red">
                      {contract.contractNo}
                    </span>
                    <h2 className="font-heading text-lg font-black text-white">
                      {contract.title}
                    </h2>
                  </div>
                  <div className="flex items-center gap-3 text-xs">
                    <span className="rounded bg-canvas px-3 py-1 font-bold text-white">
                      Progress: {contract.progressPct}%
                    </span>
                    <span className="rounded bg-emerald-500/15 px-3 py-1 font-bold text-emerald-300">
                      {contract.status}
                    </span>
                  </div>
                </div>

                {contract.solar && (
                  <div className="mt-4 flex flex-wrap items-center gap-4 rounded-xl border border-brand-gold/40 bg-brand-gold/10 p-3.5 text-xs text-white">
                    <Sun className="h-4 w-4 text-brand-gold" />
                    <span>
                      <strong>{contract.solar.capacityKw} kW</strong> ({contract.solar.scheme} &bull;{" "}
                      {contract.solar.utilityProvider})
                    </span>
                    <span>Status: <strong>{contract.solar.status}</strong></span>
                  </div>
                )}

                <div className="mt-5 grid grid-cols-1 gap-6 lg:grid-cols-2">
                  <div>
                    <h3 className="mb-2 flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-ink-muted">
                      <Building2 className="h-3.5 w-3.5 text-brand-red" />
                      Stage Milestones
                    </h3>
                    <div className="space-y-2">
                      {contract.milestones.map((ms) => (
                        <div
                          key={ms.id}
                          className="flex items-center justify-between rounded-lg border border-line bg-canvas p-3 text-xs"
                        >
                          <div>
                            <p className="font-bold text-white">{ms.stageName}</p>
                            <p className="text-ink-muted">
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
                              className="inline-flex items-center gap-1 rounded border border-line px-2.5 py-1 font-bold text-white hover:border-brand-red"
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
                    <h3 className="mb-2 flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-ink-muted">
                      <HardHat className="h-3.5 w-3.5 text-brand-gold" />
                      Daily Site Engineer Logs
                    </h3>
                    {contract.siteLogs.length === 0 ? (
                      <p className="text-xs text-ink-muted">No site logs posted yet.</p>
                    ) : (
                      <div className="space-y-2">
                        {contract.siteLogs.map((log, i) => (
                          <div
                            key={`${log.logDate}-${i}`}
                            className="rounded-lg border border-line bg-canvas p-3 text-xs"
                          >
                            <div className="flex justify-between font-bold text-white">
                              <span>{log.logDate ? formatDate(log.logDate) : "Today"}</span>
                              <span className="text-brand-gold">{log.weather}</span>
                            </div>
                            <p className="mt-1 text-ink-secondary">{log.workCompleted}</p>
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
  );
}
