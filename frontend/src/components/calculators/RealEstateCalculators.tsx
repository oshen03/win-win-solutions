"use client";

import { useState } from "react";
import { Calculator, Compass, Landmark } from "lucide-react";
import { formatLkr } from "@/lib/format";
import type { PublicConfig } from "@/types/api";

interface RealEstateCalculatorsProps {
  calculators: PublicConfig["calculators"];
}

type CalcTab = "stamp" | "ep" | "extent";

export function RealEstateCalculators({ calculators }: RealEstateCalculatorsProps) {
  const [activeTab, setActiveTab] = useState<CalcTab>("stamp");

  // 1. Stamp Duty Estimator
  const [deedValue, setDeedValue] = useState("3800000");
  const parsedDeedValue = Math.max(0, Number(deedValue || 0));
  const tier1Limit = calculators.stampDutyTier1Limit || 100000;
  const tier1Tax =
    Math.min(parsedDeedValue, tier1Limit) * ((calculators.stampDutyTier1Pct || 3.0) / 100);
  const tier2Tax =
    Math.max(0, parsedDeedValue - tier1Limit) *
    ((calculators.stampDutyTier2Pct || 4.0) / 100);
  const totalStampDuty = tier1Tax + tier2Tax;
  const legalFeeEstimate =
    parsedDeedValue * ((calculators.defaultLegalFeePct || 1.0) / 100);

  // 2. Easy Payment Estimator
  const [epPropertyPrice, setEpPropertyPrice] = useState("2500000");
  const [epDownPct, setEpDownPct] = useState(
    String(calculators.defaultDownPaymentPct || 30),
  );
  const [epTenureMonths, setEpTenureMonths] = useState("60");
  const [epRatePct, setEpRatePct] = useState(
    String(calculators.epDefaultAnnualInterestPct || 18),
  );

  const totalVal = Math.max(0, Number(epPropertyPrice || 0));
  const dpPct = Math.min(100, Math.max(0, Number(epDownPct || 0)));
  const months = Math.max(12, Number(epTenureMonths || 60));
  const annualRate = Math.max(0, Number(epRatePct || 0));

  const dpAmount = totalVal * (dpPct / 100);
  const principal = Math.max(0, totalVal - dpAmount);
  const interestMultiplier =
    months === 60 ? 0.364 : (annualRate / 100) * (months / 12) * 0.404444;
  const totalInterest = principal * interestMultiplier;
  const totalPayable = principal + totalInterest;
  const monthlyRental = totalPayable / months;

  // 3. Extent Converter
  const [acs, setAcs] = useState("0");
  const [rds, setRds] = useState("1");
  const [pcs, setPcs] = useState("15");

  const totalPerches =
    Math.max(0, Number(acs || 0)) * 160 +
    Math.max(0, Number(rds || 0)) * 40 +
    Math.max(0, Number(pcs || 0));
  const totalSqFt = totalPerches * 272.25;
  const totalSqMeters = totalPerches * 25.2928526;
  const totalHectares = totalPerches / 395.3686;

  return (
    <div className="rounded-2xl border border-line bg-canvas-surface p-6 shadow-card">
      <div className="flex flex-wrap gap-2 border-b border-line pb-4">
        <button
          type="button"
          onClick={() => setActiveTab("stamp")}
          className={`inline-flex items-center gap-2 rounded-lg border px-4 py-2 text-xs font-bold transition ${
            activeTab === "stamp"
              ? "border-brand-red bg-brand-red text-white"
              : "border-line bg-canvas text-ink-secondary hover:text-white"
          }`}
        >
          <Landmark className="h-4 w-4" />
          <span>1. Sri Lanka Stamp Duty &amp; Legal</span>
        </button>

        <button
          type="button"
          onClick={() => setActiveTab("ep")}
          className={`inline-flex items-center gap-2 rounded-lg border px-4 py-2 text-xs font-bold transition ${
            activeTab === "ep"
              ? "border-brand-red bg-brand-red text-white"
              : "border-line bg-canvas text-ink-secondary hover:text-white"
          }`}
        >
          <Calculator className="h-4 w-4" />
          <span>2. Easy Payment (EP) Loan Estimator</span>
        </button>

        <button
          type="button"
          onClick={() => setActiveTab("extent")}
          className={`inline-flex items-center gap-2 rounded-lg border px-4 py-2 text-xs font-bold transition ${
            activeTab === "extent"
              ? "border-brand-red bg-brand-red text-white"
              : "border-line bg-canvas text-ink-secondary hover:text-white"
          }`}
        >
          <Compass className="h-4 w-4" />
          <span>3. Land Extent Converter (A-R-P)</span>
        </button>
      </div>

      {activeTab === "stamp" && (
        <div className="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
          <div>
            <label className="mb-2 block text-xs font-bold uppercase tracking-wider text-ink-muted">
              Deed / Property Consideration Value (LKR)
            </label>
            <input
              type="number"
              min={0}
              step={10000}
              value={deedValue}
              onChange={(e) => setDeedValue(e.target.value)}
              className="w-full rounded-lg border border-line bg-canvas px-4 py-3 text-base font-bold text-white focus:border-brand-red focus:outline-none"
            />
            <p className="mt-2 text-xs text-ink-muted">
              Formula: {calculators.stampDutyTier1Pct}% on first{" "}
              {formatLkr(tier1Limit)} + {calculators.stampDutyTier2Pct}% on
              remaining balance.
            </p>
          </div>

          <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div className="rounded-xl border border-line bg-canvas p-4">
              <p className="text-[11px] uppercase tracking-wider text-ink-muted">
                Stamp Duty Payable
              </p>
              <p className="mt-1 font-heading text-2xl font-black text-brand-red">
                {formatLkr(totalStampDuty)}
              </p>
            </div>
            <div className="rounded-xl border border-line bg-canvas p-4">
              <p className="text-[11px] uppercase tracking-wider text-ink-muted">
                Est. Notary / Legal Fee ({calculators.defaultLegalFeePct}%)
              </p>
              <p className="mt-1 font-heading text-2xl font-black text-brand-gold">
                {formatLkr(legalFeeEstimate)}
              </p>
            </div>
          </div>
        </div>
      )}

      {activeTab === "ep" && (
        <div className="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
          <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div className="sm:col-span-2">
              <label className="mb-1.5 block text-xs font-bold uppercase tracking-wider text-ink-muted">
                Net Lot / Property Price (LKR)
              </label>
              <input
                type="number"
                min={0}
                value={epPropertyPrice}
                onChange={(e) => setEpPropertyPrice(e.target.value)}
                className="w-full rounded-lg border border-line bg-canvas px-3.5 py-2.5 text-sm font-bold text-white"
              />
            </div>

            <div>
              <label className="mb-1.5 block text-xs font-bold uppercase tracking-wider text-ink-muted">
                Down Payment (%)
              </label>
              <input
                type="number"
                min={10}
                max={90}
                value={epDownPct}
                onChange={(e) => setEpDownPct(e.target.value)}
                className="w-full rounded-lg border border-line bg-canvas px-3.5 py-2.5 text-sm text-white"
              />
            </div>

            <div>
              <label className="mb-1.5 block text-xs font-bold uppercase tracking-wider text-ink-muted">
                Tenure
              </label>
              <select
                value={epTenureMonths}
                onChange={(e) => setEpTenureMonths(e.target.value)}
                className="w-full rounded-lg border border-line bg-canvas px-3.5 py-2.5 text-sm text-white"
              >
                <option value="12">12 Months (1 Year)</option>
                <option value="24">24 Months (2 Years)</option>
                <option value="36">36 Months (3 Years)</option>
                <option value="48">48 Months (4 Years)</option>
                <option value="60">60 Months (5 Years)</option>
              </select>
            </div>

            <div className="sm:col-span-2">
              <label className="mb-1.5 block text-xs font-bold uppercase tracking-wider text-ink-muted">
                Annual Interest Rate (%)
              </label>
              <input
                type="number"
                step="0.5"
                value={epRatePct}
                onChange={(e) => setEpRatePct(e.target.value)}
                className="w-full rounded-lg border border-line bg-canvas px-3.5 py-2.5 text-sm text-white"
              />
            </div>
          </div>

          <div className="grid grid-cols-2 gap-3">
            <div className="rounded-xl border border-line bg-canvas p-4">
              <p className="text-[11px] uppercase tracking-wider text-ink-muted">
                Monthly Instalment
              </p>
              <p className="mt-1 font-heading text-xl font-black text-emerald-400">
                {formatLkr(monthlyRental)}
              </p>
            </div>
            <div className="rounded-xl border border-line bg-canvas p-4">
              <p className="text-[11px] uppercase tracking-wider text-ink-muted">
                Down Payment ({dpPct}%)
              </p>
              <p className="mt-1 font-heading text-xl font-black text-white">
                {formatLkr(dpAmount)}
              </p>
            </div>
            <div className="rounded-xl border border-line bg-canvas p-4">
              <p className="text-[11px] uppercase tracking-wider text-ink-muted">
                Total Interest
              </p>
              <p className="mt-1 font-heading text-lg font-bold text-brand-gold">
                {formatLkr(totalInterest)}
              </p>
            </div>
            <div className="rounded-xl border border-line bg-canvas p-4">
              <p className="text-[11px] uppercase tracking-wider text-ink-muted">
                Total Instalments Payable
              </p>
              <p className="mt-1 font-heading text-lg font-bold text-white">
                {formatLkr(totalPayable)}
              </p>
            </div>
          </div>
        </div>
      )}

      {activeTab === "extent" && (
        <div className="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
          <div className="grid grid-cols-3 gap-3">
            <div>
              <label className="mb-1.5 block text-xs font-bold uppercase text-ink-muted">
                Acres
              </label>
              <input
                type="number"
                min={0}
                step="0.1"
                value={acs}
                onChange={(e) => setAcs(e.target.value)}
                className="w-full rounded-lg border border-line bg-canvas px-3 py-2.5 text-sm font-bold text-white"
              />
            </div>
            <div>
              <label className="mb-1.5 block text-xs font-bold uppercase text-ink-muted">
                Roods
              </label>
              <input
                type="number"
                min={0}
                step="0.1"
                value={rds}
                onChange={(e) => setRds(e.target.value)}
                className="w-full rounded-lg border border-line bg-canvas px-3 py-2.5 text-sm font-bold text-white"
              />
            </div>
            <div>
              <label className="mb-1.5 block text-xs font-bold uppercase text-ink-muted">
                Perches
              </label>
              <input
                type="number"
                min={0}
                step="0.1"
                value={pcs}
                onChange={(e) => setPcs(e.target.value)}
                className="w-full rounded-lg border border-line bg-canvas px-3 py-2.5 text-sm font-bold text-white"
              />
            </div>
          </div>

          <div className="grid grid-cols-2 gap-3">
            <div className="rounded-xl border border-line bg-canvas p-4">
              <p className="text-[11px] uppercase text-ink-muted">Total Perches</p>
              <p className="mt-1 font-heading text-xl font-black text-brand-red">
                {totalPerches.toFixed(2)} Pcs
              </p>
            </div>
            <div className="rounded-xl border border-line bg-canvas p-4">
              <p className="text-[11px] uppercase text-ink-muted">Square Feet</p>
              <p className="mt-1 font-heading text-xl font-black text-white">
                {totalSqFt.toLocaleString("en-LK", { maximumFractionDigits: 1 })} Sq.ft
              </p>
            </div>
            <div className="rounded-xl border border-line bg-canvas p-4">
              <p className="text-[11px] uppercase text-ink-muted">Square Metres</p>
              <p className="mt-1 font-heading text-lg font-bold text-brand-gold">
                {totalSqMeters.toLocaleString("en-LK", { maximumFractionDigits: 1 })} m²
              </p>
            </div>
            <div className="rounded-xl border border-line bg-canvas p-4">
              <p className="text-[11px] uppercase text-ink-muted">Hectares</p>
              <p className="mt-1 font-heading text-lg font-bold text-white">
                {totalHectares.toFixed(4)} ha
              </p>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}
