import type { Metadata } from "next";
import { RealEstateCalculators } from "@/components/calculators/RealEstateCalculators";
import { getPublicConfig } from "@/lib/api";

export const metadata: Metadata = {
  title: "Sri Lanka Real Estate & Stamp Duty Calculators | Win Win Solutions",
  description:
    "Calculate Sri Lanka Stamp Duty (3% + 4% slab), Easy Payment land instalments, and Acre-Rood-Perch conversions accurately.",
};

export default async function CalculatorsPage() {
  const config = await getPublicConfig();

  return (
    <div className="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
      <div className="mb-8 max-w-2xl">
        <span className="inline-block rounded-md border border-brand-red/30 bg-brand-red/10 px-3 py-1 text-xs font-bold uppercase tracking-wider text-brand-red">
          Sri Lanka Property Finance Tools
        </span>
        <h1 className="mt-4 font-heading text-3xl font-black text-white sm:text-4xl">
          Interactive Real Estate &amp; Tax Calculators
        </h1>
        <p className="mt-2 text-sm text-ink-muted">
          Hydrated directly from Win Win Solutions live tax &amp; Easy Payment configuration.
        </p>
      </div>

      <RealEstateCalculators calculators={config.calculators} />
    </div>
  );
}
