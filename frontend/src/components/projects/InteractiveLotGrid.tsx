"use client";

import { useState, type FormEvent } from "react";
import { CheckCircle2, Loader2, Send, X } from "lucide-react";
import { ApiValidationError, submitInquiry } from "@/lib/api";
import { PrivacyConsentCheckboxes } from "@/components/legal/PrivacyConsentCheckboxes";
import {
  GoogleRecaptcha,
  isRecaptchaConfigured,
} from "@/components/security/GoogleRecaptcha";
import { PRIVACY_POLICY_VERSION } from "@/lib/privacy";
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
  const [privacyAcknowledged, setPrivacyAcknowledged] = useState(false);
  const [marketingConsent, setMarketingConsent] = useState(false);
  const [privacyError, setPrivacyError] = useState<string | null>(null);
  const [recaptchaToken, setRecaptchaToken] = useState<string | null>(null);
  const [recaptchaResetSignal, setRecaptchaResetSignal] = useState(0);
  const [recaptchaError, setRecaptchaError] = useState<string | null>(null);
  const [submitting, setSubmitting] = useState(false);
  const [successMsg, setSuccessMsg] = useState<string | null>(null);
  const [errorMsg, setErrorMsg] = useState<string | null>(null);

  const filteredLots = lots.filter(
    (l) => filter === "All" || l.status === filter,
  );

  const openLotPanel = (lot: ProjectLot) => {
    setSelectedLot(lot);
    setSuccessMsg(null);
    setErrorMsg(null);
    setPrivacyAcknowledged(false);
    setMarketingConsent(false);
    setPrivacyError(null);
    setRecaptchaToken(null);
    setRecaptchaError(null);
    setRecaptchaResetSignal((n) => n + 1);
    setNotes(
      `Interested in reserving ${lot.lotNumber} (${lot.extentPerches.toFixed(2)} Pcs) at ${projectName}.`,
    );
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
    if (!privacyAcknowledged) {
      setPrivacyError("Please acknowledge the Privacy Policy before submitting.");
      return;
    }
    if (isRecaptchaConfigured && !recaptchaToken) {
      setRecaptchaError("Please complete the reCAPTCHA verification.");
      return;
    }
    setSubmitting(true);
    setErrorMsg(null);
    setPrivacyError(null);
    setRecaptchaError(null);

    try {
      const res = await submitInquiry({
        customerName,
        customerPhone,
        customerEmail: customerEmail.trim() || undefined,
        budget: lotTotalPrice(selectedLot),
        notes,
        formSource: "lot_reservation",
        privacyAcknowledged,
        marketingConsent,
        privacyPolicyVersion: PRIVACY_POLICY_VERSION,
        recaptchaToken: recaptchaToken ?? undefined,
      });
      setSuccessMsg(res.message);
      setCustomerName("");
      setCustomerPhone("");
      setCustomerEmail("");
      setPrivacyAcknowledged(false);
      setMarketingConsent(false);
      setRecaptchaToken(null);
      setRecaptchaResetSignal((n) => n + 1);
    } catch (err) {
      if (isRecaptchaConfigured) {
        setRecaptchaResetSignal((n) => n + 1);
      }
      if (err instanceof ApiValidationError) {
        setPrivacyError(err.errors.privacy_acknowledged?.[0] ?? null);
        setRecaptchaError(err.errors.recaptchaToken?.[0] ?? null);
        setErrorMsg("Please verify your details and Privacy Policy acknowledgment.");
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
      <div className="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div className="flex flex-wrap gap-2">
          {["All", "Available", "Reserved", "Sold"].map((statusKey) => (
            <button
              key={statusKey}
              type="button"
              onClick={() => setFilter(statusKey)}
              className={`rounded-full px-3.5 py-1.5 text-xs font-semibold transition ${
                filter === statusKey
                  ? "bg-[#0B0B0B] text-white"
                  : "bg-[#F6F6F5] text-[#525252] hover:bg-black/10 hover:text-[#0B0B0B]"
              }`}
            >
              {statusKey}
            </button>
          ))}
        </div>
        <p className="text-xs text-[#525252]">
          Tap an <strong className="text-emerald-700">Available</strong> lot to
          view pricing &amp; reserve.
        </p>
      </div>

      <div className="grid grid-cols-2 gap-2.5 sm:grid-cols-3 sm:gap-3 md:grid-cols-4 lg:grid-cols-5">
        {filteredLots.map((lot) => {
          const isAvailable = lot.status === "Available";
          const isReserved = lot.status === "Reserved";
          const cardClass = isAvailable
            ? "border-emerald-200 bg-emerald-50/70 hover:border-emerald-500 hover:shadow-sm"
            : isReserved
              ? "border-amber-200 bg-amber-50/70 opacity-90"
              : "border-black/10 bg-[#F6F6F5] opacity-65";

          return (
            <button
              key={lot.id}
              type="button"
              disabled={!isAvailable}
              onClick={() => openLotPanel(lot)}
              className={`rounded-xl border p-3 text-left transition ${cardClass} ${
                isAvailable ? "cursor-pointer" : "cursor-default"
              }`}
            >
              <div className="flex items-center justify-between gap-1">
                <span className="font-heading text-xs font-extrabold text-[#0B0B0B] sm:text-sm">
                  {lot.lotNumber}
                </span>
                <span
                  className={`rounded-full px-1.5 py-0.5 text-[9px] font-bold uppercase sm:text-[10px] ${
                    isAvailable
                      ? "bg-emerald-100 text-emerald-800"
                      : isReserved
                        ? "bg-amber-100 text-amber-800"
                        : "bg-black/10 text-[#525252]"
                  }`}
                >
                  {lot.status}
                </span>
              </div>
              <p className="mt-1.5 text-[11px] text-[#525252] sm:text-xs">
                {lot.extentPerches.toFixed(2)} Perches
              </p>
              <p className="mt-1 truncate text-xs font-bold text-[#0B0B0B]">
                {formatLkr(lotTotalPrice(lot), { compact: true })}
              </p>
            </button>
          );
        })}
      </div>

      {selectedLot && (
        <div className="rounded-2xl border border-brand-red/30 bg-[#F6F6F5] p-5">
          <div className="flex items-start justify-between gap-4 border-b border-black/10 pb-3">
            <div>
              <span className="text-[11px] font-bold uppercase tracking-wider text-emerald-700">
                Selected Available Lot
              </span>
              <h3 className="font-heading text-lg font-extrabold text-[#0B0B0B]">
                {selectedLot.lotNumber} &mdash;{" "}
                {selectedLot.extentPerches.toFixed(2)} Perches
              </h3>
            </div>
            <button
              type="button"
              onClick={() => setSelectedLot(null)}
              aria-label="Close lot reservation panel"
              className="rounded-full border border-black/10 bg-white p-1.5 text-[#525252] hover:text-[#0B0B0B]"
            >
              <X className="h-4 w-4" />
            </button>
          </div>

          <div className="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
            <div className="rounded-xl border border-black/10 bg-white p-3.5">
              <p className="text-[11px] text-[#525252]">Price / Perch</p>
              <p className="mt-0.5 font-bold text-[#0B0B0B]">
                {formatLkr(selectedLot.perchPrice || selectedLot.pricePerPerch)}
              </p>
            </div>
            <div className="rounded-xl border border-black/10 bg-white p-3.5">
              <p className="text-[11px] text-[#525252]">Total Block Price</p>
              <p className="mt-0.5 font-bold text-brand-red">
                {formatLkr(lotTotalPrice(selectedLot))}
              </p>
            </div>
            <div className="rounded-xl border border-black/10 bg-white p-3.5">
              <p className="text-[11px] text-[#525252]">
                Est. 60M EP ({calculators.defaultDownPaymentPct}% DP)
              </p>
              <p className="mt-0.5 font-bold text-emerald-700">
                {formatLkr(estimateMonthlyEp(lotTotalPrice(selectedLot)))} / mo
              </p>
            </div>
          </div>

          <form onSubmit={handleInquiry} className="mt-5 space-y-3">
            {successMsg && (
              <div className="flex items-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-xs text-emerald-800">
                <CheckCircle2 className="h-4 w-4 shrink-0 text-emerald-600" />
                <span>{successMsg}</span>
              </div>
            )}
            {errorMsg && (
              <div className="rounded-xl border border-red-200 bg-red-50 p-3 text-xs text-red-800">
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
                className="input-light text-xs"
              />
              <input
                type="tel"
                required
                value={customerPhone}
                onChange={(e) => setCustomerPhone(e.target.value)}
                placeholder="Mobile Number *"
                className="input-light text-xs"
              />
              <input
                type="email"
                value={customerEmail}
                onChange={(e) => setCustomerEmail(e.target.value)}
                placeholder="Email (Optional)"
                className="input-light text-xs"
              />
            </div>

            <PrivacyConsentCheckboxes
              idPrefix={`lot-reservation-${selectedLot.id}`}
              formSource="lot_reservation"
              privacyAcknowledged={privacyAcknowledged}
              marketingConsent={marketingConsent}
              onPrivacyChange={(checked) => {
                setPrivacyAcknowledged(checked);
                if (privacyError) setPrivacyError(null);
              }}
              onMarketingChange={setMarketingConsent}
              privacyError={privacyError}
              variant="light"
            />

            <GoogleRecaptcha
              onVerify={(token) => {
                setRecaptchaToken(token);
                if (token && recaptchaError) setRecaptchaError(null);
              }}
              resetSignal={recaptchaResetSignal}
              error={recaptchaError}
              theme="light"
            />

            <button
              type="submit"
              disabled={submitting}
              className="btn-pill-red px-5 py-2.5 text-xs"
            >
              {submitting ? (
                <>
                  <Loader2 className="h-3.5 w-3.5 animate-spin" />
                  <span>Reserving...</span>
                </>
              ) : (
                <>
                  <Send className="h-3.5 w-3.5" />
                  <span>Reserve {selectedLot.lotNumber}</span>
                </>
              )}
            </button>
          </form>
        </div>
      )}
    </div>
  );
}
