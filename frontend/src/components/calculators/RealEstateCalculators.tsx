"use client";

import { useState } from "react";
import { Calculator, Compass, Landmark } from "lucide-react";
import { formatLkr } from "@/lib/format";
import type { PublicConfig } from "@/types/api";

interface RealEstateCalculatorsProps {
  calculators: PublicConfig["calculators"];
}

type CalcTab = "stamp" | "ep" | "extent";

export function RealEstateCalculators({
  calculators,
}: RealEstateCalculatorsProps) {
  const [activeTab, setActiveTab] = useState<CalcTab>("stamp");

  // 1. Stamp Duty Estimator
  const [deedValue, setDeedValue] = useState("3800000");
  const parsedDeedValue = Math.max(0, Number(deedValue || 0));
  const tier1Limit = calculators.stampDutyTier1Limit || 100000;
  const tier1Tax =
    Math.min(parsedDeedValue, tier1Limit) *
    ((calculators.stampDutyTier1Pct || 3.0) / 100);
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
    <div className="rounded-3xl border border-black/10 bg-white p-5 shadow-sm sm:p-8">
      <div className="flex flex-wrap gap-2 border-b border-black/10 pb-5">
        <button
          type="button"
          onClick={() => setActiveTab("stamp")}
          className={`inline-flex items-center gap-2 rounded-full px-4 py-2 text-xs font-semibold transition ${
            activeTab === "stamp"
              ? "bg-[#0B0B0B] text-white"
              : "bg-[#F6F6F5] text-[#525252] hover:bg-black/10 hover:text-[#0B0B0B]"
          }`}
        >
          <Landmark className="h-3.5 w-3.5" />
          <span>Stamp Duty</span>
        </button>

        <button
          type="button"
          onClick={() => setActiveTab("ep")}
          className={`inline-flex items-center gap-2 rounded-full px-4 py-2 text-xs font-semibold transition ${
            activeTab === "ep"
              ? "bg-[#0B0B0B] text-white"
              : "bg-[#F6F6F5] text-[#525252] hover:bg-black/10 hover:text-[#0B0B0B]"
          }`}
        >
          <Calculator className="h-3.5 w-3.5" />
          <span>Easy Payment</span>
        </button>

        <button
          type="button"
          onClick={() => setActiveTab("extent")}
          className={`inline-flex items-center gap-2 rounded-full px-4 py-2 text-xs font-semibold transition ${
            activeTab === "extent"
              ? "bg-[#0B0B0B] text-white"
              : "bg-[#F6F6F5] text-[#525252] hover:bg-black/10 hover:text-[#0B0B0B]"
          }`}
        >
          <Compass className="h-3.5 w-3.5" />
          <span>Land Extent (A-R-P)</span>
        </button>
      </div>

      {activeTab === "stamp" && (
        <div className="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
          <div>
            <label className="mb-2 block text-xs font-semibold text-[#0B0B0B]">
              Deed / Property Value (LKR)
            </label>
            <input
              type="number"
              min={0}
              step={10000}
              value={deedValue}
              onChange={(e) => setDeedValue(e.target.value)}
              className="input-light py-3 text-base font-bold"
            />
            <p className="mt-2 text-xs text-[#525252]">
              {calculators.stampDutyTier1Pct}% on first {formatLkr(tier1Limit)}{" "}
              + {calculators.stampDutyTier2Pct}% on balance.
            </p>
          </div>

          <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div className="rounded-2xl border border-black/10 bg-[#F6F6F5] p-5">
              <p className="text-[11px] font-semibold uppercase tracking-wider text-[#525252]">
                Stamp Duty Payable
              </p>
              <p className="mt-1.5 font-heading text-2xl font-black text-brand-red">
                {formatLkr(totalStampDuty)}
              </p>
            </div>
            <div className="rounded-2xl border border-black/10 bg-[#F6F6F5] p-5">
              <p className="text-[11px] font-semibold uppercase tracking-wider text-[#525252]">
                Legal Fee Est. ({calculators.defaultLegalFeePct}%)
              </p>
              <p className="mt-1.5 font-heading text-2xl font-black text-[#0B0B0B]">
                {formatLkr(legalFeeEstimate)}
              </p>
            </div>
          </div>
        </div>
      )}

      {activeTab === "ep" && (
        <div className="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
          <div className="grid grid-cols-2 gap-3.5">
            <div className="col-span-2">
              <label className="mb-1.5 block text-xs font-semibold text-[#0B0B0B]">
                Property Price (LKR)
              </label>
              <input
                type="number"
                min={0}
                value={epPropertyPrice}
                onChange={(e) => setEpPropertyPrice(e.target.value)}
                className="input-light font-bold"
              />
            </div>

            <div>
              <label className="mb-1.5 block text-xs font-semibold text-[#0B0B0B]">
                Down Payment (%)
              </label>
              <input
                type="number"
                min={10}
                max={90}
                value={epDownPct}
                onChange={(e) => setEpDownPct(e.target.value)}
                className="input-light"
              />
            </div>

            <div>
              <label className="mb-1.5 block text-xs font-semibold text-[#0B0B0B]">
                Tenure
              </label>
              <select
                value={epTenureMonths}
                onChange={(e) => setEpTenureMonths(e.target.value)}
                className="input-light"
              >
                <option value="12">12 Months</option>
                <option value="24">24 Months</option>
                <option value="36">36 Months</option>
                <option value="48">48 Months</option>
                <option value="60">60 Months</option>
              </select>
            </div>

            <div className="col-span-2">
              <label className="mb-1.5 block text-xs font-semibold text-[#0B0B0B]">
                Annual Interest Rate (%)
              </label>
              <input
                type="number"
                step="0.5"
                value={epRatePct}
                onChange={(e) => setEpRatePct(e.target.value)}
                className="input-light"
              />
            </div>
          </div>

          <div className="grid grid-cols-2 gap-3">
            <div className="rounded-2xl border border-black/10 bg-[#F6F6F5] p-4">
              <p className="text-[11px] font-semibold uppercase tracking-wider text-[#525252]">
                Monthly Instalment
              </p>
              <p className="mt-1 font-heading text-lg font-black text-emerald-700 sm:text-xl">
                {formatLkr(monthlyRental)}
              </p>
            </div>
            <div className="rounded-2xl border border-black/10 bg-[#F6F6F5] p-4">
              <p className="text-[11px] font-semibold uppercase tracking-wider text-[#525252]">
                Down Payment ({dpPct}%)
              </p>
              <p className="mt-1 font-heading text-lg font-black text-[#0B0B0B] sm:text-xl">
                {formatLkr(dpAmount)}
              </p>
            </div>
            <div className="rounded-2xl border border-black/10 bg-[#F6F6F5] p-4">
              <p className="text-[11px] font-semibold uppercase tracking-wider text-[#525252]">
                Total Interest
              </p>
              <p className="mt-1 font-heading text-base font-bold text-[#0B0B0B] sm:text-lg">
                {formatLkr(totalInterest)}
              </p>
            </div>
            <div className="rounded-2xl border border-black/10 bg-[#F6F6F5] p-4">
              <p className="text-[11px] font-semibold uppercase tracking-wider text-[#525252]">
                Total Payable
              </p>
              <p className="mt-1 font-heading text-base font-bold text-brand-red sm:text-lg">
                {formatLkr(totalPayable)}
              </p>
            </div>
          </div>
        </div>
      )}

      {activeTab === "extent" && (
        <div className="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
          <div className="grid grid-cols-3 gap-2.5 sm:gap-3">
            <div>
              <label className="mb-1.5 block text-xs font-semibold text-[#0B0B0B]">
                Acres
              </label>
              <input
                type="number"
                min={0}
                step="0.1"
                value={acs}
                onChange={(e) => setAcs(e.target.value)}
                className="input-light font-bold"
              />
            </div>
            <div>
              <label className="mb-1.5 block text-xs font-semibold text-[#0B0B0B]">
                Roods
              </label>
              <input
                type="number"
                min={0}
                step="0.1"
                value={rds}
                onChange={(e) => setRds(e.target.value)}
                className="input-light font-bold"
              />
            </div>
            <div>
              <label className="mb-1.5 block text-xs font-semibold text-[#0B0B0B]">
                Perches
              </label>
              <input
                type="number"
                min={0}
                step="0.1"
                value={pcs}
                onChange={(e) => setPcs(e.target.value)}
                className="input-light font-bold"
              />
            </div>
          </div>

          <div className="grid grid-cols-2 gap-3">
            <div className="rounded-2xl border border-black/10 bg-[#F6F6F5] p-4">
              <p className="text-[11px] font-semibold uppercase tracking-wider text-[#525252]">
                Total Perches
              </p>
              <p className="mt-1 font-heading text-xl font-black text-brand-red">
                {totalPerches.toFixed(2)} Pcs
              </p>
            </div>
            <div className="rounded-2xl border border-black/10 bg-[#F6F6F5] p-4">
              <p className="text-[11px] font-semibold uppercase tracking-wider text-[#525252]">
                Square Feet
              </p>
              <p className="mt-1 font-heading text-xl font-black text-[#0B0B0B]">
                {totalSqFt.toLocaleString("en-LK", {
                  maximumFractionDigits: 1,
                })}{" "}
                ft²
              </p>
            </div>
            <div className="rounded-2xl border border-black/10 bg-[#F6F6F5] p-4">
              <p className="text-[11px] font-semibold uppercase tracking-wider text-[#525252]">
                Square Metres
              </p>
              <p className="mt-1 font-heading text-lg font-bold text-[#0B0B0B]">
                {totalSqMeters.toLocaleString("en-LK", {
                  maximumFractionDigits: 1,
                })}{" "}
                m²
              </p>
            </div>
            <div className="rounded-2xl border border-black/10 bg-[#F6F6F5] p-4">
              <p className="text-[11px] font-semibold uppercase tracking-wider text-[#525252]">
                Hectares
              </p>
              <p className="mt-1 font-heading text-lg font-bold text-[#0B0B0B]">
                {totalHectares.toFixed(4)} ha
              </p>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}
