"use client";

import { useState, type FormEvent } from "react";
import { CheckCircle2, Loader2, Send, X } from "lucide-react";
import { ApiValidationError, submitInquiry } from "@/lib/api";
import { formatLkr } from "@/lib/format";
import type { ProjectLot, PublicConfig } from "@/types/api";

interface InteractiveLotGridProps {
  lots: ProjectLot[];
  projectName: string;
  calculators: PublicConfig["calculators"];
}

export function InteractiveLotGrid({
  lots,
  projectName,
  calculators,
}: InteractiveLotGridProps) {
  const [filter, setFilter] = useState<string>("All");
  const [selectedLot, setSelectedLot] = useState<ProjectLot | null>(null);

  const [customerName, setCustomerName] = useState("");
  const [customerPhone, setCustomerPhone] = useState("");
  const [customerEmail, setCustomerEmail] = useState("");
  const [notes, setNotes] = useState("");
  const [submitting, setSubmitting] = useState(false);
  const [successMsg, setSuccessMsg] = useState<string | null>(null);
  const [errorMsg, setErrorMsg] = useState<string | null>(null);

  const filteredLots = lots.filter((l) => filter === "All" || l.status === filter);

  const openLotPanel = (lot: ProjectLot) => {
    setSelectedLot(lot);
    setSuccessMsg(null);
    setErrorMsg(null);
    setNotes(`Interested in reserving ${lot.lotNumber} (${lot.extentPerches.toFixed(2)} Pcs) at ${projectName}.`);
  };

  const lotTotalPrice = (lot: ProjectLot): number =>
    lot.salePrice && lot.salePrice > 0 ? lot.salePrice : lot.totalPrice;

  const estimateMonthlyEp = (price: number): number => {
    const dp = price * ((calculators.defaultDownPaymentPct || 30) / 100);
    const principal = Math.max(0, price - dp);
    const interest = principal * 0.364; // 60 months standard
    return (principal + interest) / 60;
  };

  const handleInquiry = async (e: FormEvent) => {
    e.preventDefault();
    if (!selectedLot) return;
    setSubmitting(true);
    setErrorMsg(null);

    try {
      const res = await submitInquiry({
        customerName,
        customerPhone,
        customerEmail: customerEmail.trim() || undefined,
        budget: lotTotalPrice(selectedLot),
        notes,
      });
      setSuccessMsg(res.message);
      setCustomerName("");
      setCustomerPhone("");
      setCustomerEmail("");
    } catch (err) {
      if (err instanceof ApiValidationError) {
        setErrorMsg("Please verify your name and phone number.");
      } else if (err instanceof Error) {
        setErrorMsg(err.message);
      } else {
        setErrorMsg("Failed to submit lot reservation inquiry.");
      }
    } finally {
      setSubmitting(false);
    }
  };

  return (
    <div className="space-y-5">
      <div className="flex flex-wrap items-center justify-between gap-3">
        <div className="flex flex-wrap gap-2">
          {["All", "Available", "Reserved", "Sold"].map((statusKey) => (
            <button
              key={statusKey}
              type="button"
              onClick={() => setFilter(statusKey)}
              className={`rounded-lg border px-3 py-1.5 text-xs font-bold transition ${
                filter === statusKey
                  ? "border-brand-red bg-brand-red text-white"
                  : "border-line bg-canvas text-ink-muted hover:text-white"
              }`}
            >
              {statusKey}
            </button>
          ))}
        </div>
        <p className="text-xs text-ink-muted">
          Click any <strong className="text-emerald-400">Available</strong> lot block to view pricing &amp; reserve.
        </p>
      </div>

      <div className="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5">
        {filteredLots.map((lot) => {
          const isAvailable = lot.status === "Available";
          const isReserved = lot.status === "Reserved";
          const badgeClass = isAvailable
            ? "border-emerald-500/40 bg-emerald-500/10 hover:border-emerald-400"
            : isReserved
              ? "border-amber-500/40 bg-amber-500/10 opacity-85"
              : "border-line bg-canvas opacity-60";

          return (
            <button
              key={lot.id}
              type="button"
              disabled={!isAvailable}
              onClick={() => openLotPanel(lot)}
              className={`rounded-xl border p-3.5 text-left transition ${badgeClass} ${
                isAvailable ? "cursor-pointer" : "cursor-default"
              }`}
            >
              <div className="flex items-center justify-between">
                <span className="font-heading text-sm font-black text-white">
                  {lot.lotNumber}
                </span>
                <span
                  className={`rounded px-1.5 py-0.5 text-[10px] font-bold uppercase ${
                    isAvailable
                      ? "bg-emerald-500/20 text-emerald-300"
                      : isReserved
                        ? "bg-amber-500/20 text-amber-300"
                        : "bg-white/10 text-ink-muted"
                  }`}
                >
                  {lot.status}
                </span>
              </div>
              <p className="mt-1.5 text-xs text-ink-secondary">
                {lot.extentPerches.toFixed(2)} Perches
              </p>
              <p className="mt-1 text-xs font-bold text-white">
                {formatLkr(lotTotalPrice(lot))}
              </p>
            </button>
          );
        })}
      </div>

      {selectedLot && (
        <div className="rounded-2xl border border-brand-red/50 bg-canvas p-5">
          <div className="flex items-start justify-between gap-4 border-b border-line pb-3">
            <div>
              <span className="text-[11px] font-bold uppercase tracking-wider text-emerald-400">
                Selected Available Block
              </span>
              <h3 className="font-heading text-lg font-black text-white">
                {selectedLot.lotNumber} &mdash; {selectedLot.extentPerches.toFixed(2)} Perches
              </h3>
            </div>
            <button
              type="button"
              onClick={() => setSelectedLot(null)}
              className="rounded-lg border border-line p-1.5 text-ink-muted hover:text-white"
            >
              <X className="h-4 w-4" />
            </button>
          </div>

          <div className="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
            <div className="rounded-lg border border-line bg-canvas-surface p-3">
              <p className="text-[11px] text-ink-muted">Price / Perch</p>
              <p className="font-bold text-white">
                {formatLkr(selectedLot.perchPrice || selectedLot.pricePerPerch)}
              </p>
            </div>
            <div className="rounded-lg border border-line bg-canvas-surface p-3">
              <p className="text-[11px] text-ink-muted">Total Block Price</p>
              <p className="font-bold text-brand-red">
                {formatLkr(lotTotalPrice(selectedLot))}
              </p>
            </div>
            <div className="rounded-lg border border-line bg-canvas-surface p-3">
              <p className="text-[11px] text-ink-muted">
                Est. 60M EP Rental ({calculators.defaultDownPaymentPct}% DP)
              </p>
              <p className="font-bold text-emerald-400">
                {formatLkr(estimateMonthlyEp(lotTotalPrice(selectedLot)))} / mo
              </p>
            </div>
          </div>

          <form onSubmit={handleInquiry} className="mt-5 space-y-3">
            {successMsg && (
              <div className="flex items-center gap-2 rounded-lg border border-emerald-500/40 bg-emerald-500/10 p-3 text-xs text-emerald-300">
                <CheckCircle2 className="h-4 w-4 shrink-0" />
                <span>{successMsg}</span>
              </div>
            )}
            {errorMsg && (
              <div className="rounded-lg border border-brand-red/40 bg-brand-red/10 p-3 text-xs text-red-300">
                {errorMsg}
              </div>
            )}

            <div className="grid grid-cols-1 gap-3 sm:grid-cols-3">
              <input
                type="text"
                required
                value={customerName}
                onChange={(e) => setCustomerName(e.target.value)}
                placeholder="Your Full Name *"
                className="rounded-lg border border-line bg-canvas-surface px-3 py-2 text-xs text-white"
              />
              <input
                type="tel"
                required
                value={customerPhone}
                onChange={(e) => setCustomerPhone(e.target.value)}
                placeholder="Mobile Number *"
                className="rounded-lg border border-line bg-canvas-surface px-3 py-2 text-xs text-white"
              />
              <input
                type="email"
                value={customerEmail}
                onChange={(e) => setCustomerEmail(e.target.value)}
                placeholder="Email (Optional)"
                className="rounded-lg border border-line bg-canvas-surface px-3 py-2 text-xs text-white"
              />
            </div>

            <button
              type="submit"
              disabled={submitting}
              className="btn-crimson px-5 py-2.5 text-xs"
            >
              {submitting ? (
                <>
                  <Loader2 className="h-3.5 w-3.5 animate-spin" />
                  <span>Reserving...</span>
                </>
              ) : (
                <>
                  <Send className="h-3.5 w-3.5" />
                  <span>Reserve / Inquire About {selectedLot.lotNumber}</span>
                </>
              )}
            </button>
          </form>
        </div>
      )}
    </div>
  );
}
