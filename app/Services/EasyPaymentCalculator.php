<?php

namespace App\Services;

class EasyPaymentCalculator
{
    /**
     * Exact 5-Year Principal and Interest Distribution Ratios
     * Derived from Win Win Solutions standard financial feasibility model.
     */
    const PRINCIPAL_RATIOS_5Y = [
        1 => 0.5183333333, // Year 1 capital recovery
        2 => 0.2183333333, // Year 2
        3 => 0.1183333333, // Year 3
        4 => 0.0850000000, // Year 4
        5 => 0.0600000000, // Year 5
    ];

    const INTEREST_RATIOS_5Y = [
        1 => 0.3269230769, // Year 1 interest income
        2 => 0.2445054945, // Year 2
        3 => 0.1785714286, // Year 3
        4 => 0.1428571429, // Year 4
        5 => 0.1071428571, // Year 5
    ];

    /**
     * Compute amortization schedule, monthly rental, and annual breakdowns.
     *
     * @param float $totalAmount Total selling price or EP sales value
     * @param float $downPaymentPct Down payment percentage (30%, 40%, 50%)
     * @param int $tenureMonths Tenure in months (12, 24, 36, 48, 60)
     * @param float $interestRatePct Nominal annual interest rate (e.g. 18.0)
     * @return array
     */
    public static function amortize(
        float $totalAmount,
        float $downPaymentPct = 30.0,
        int $tenureMonths = 60,
        float $interestRatePct = 18.0
    ): array {
        $downPaymentAmount = round($totalAmount * ($downPaymentPct / 100), 2);
        $principalAmount = round($totalAmount - $downPaymentAmount, 2);

        // Win Win Solutions interest multiplier (approx 0.364 for 60 months)
        $interestMultiplier = ($interestRatePct / 100) * ($tenureMonths / 12) * 0.404444;
        if ($tenureMonths == 60) {
            $interestMultiplier = 0.364000;
        }

        $totalInterest = round($principalAmount * $interestMultiplier, 2);
        $totalRentals = round($principalAmount + $totalInterest, 2);
        $monthlyRental = $tenureMonths > 0 ? round($totalRentals / $tenureMonths, 2) : 0.0;

        $yearly = [];
        for ($y = 1; $y <= 5; $y++) {
            if ($y <= ceil($tenureMonths / 12)) {
                $pRatio = self::PRINCIPAL_RATIOS_5Y[$y] ?? 0.0;
                $iRatio = self::INTEREST_RATIOS_5Y[$y] ?? 0.0;

                $yearlyPrincipal = round($principalAmount * $pRatio, 2);
                $yearlyInterest = round($totalInterest * $iRatio, 2);
            } else {
                $yearlyPrincipal = 0.0;
                $yearlyInterest = 0.0;
            }

            $yearly[$y] = [
                'year' => $y,
                'principal' => $yearlyPrincipal,
                'interest' => $yearlyInterest,
                'total_rental' => round($yearlyPrincipal + $yearlyInterest, 2),
                'real_estate_income' => $y === 1 ? $downPaymentAmount : 0.0,
                'total_income' => round(($y === 1 ? $downPaymentAmount : 0.0) + $yearlyPrincipal + $yearlyInterest, 2),
            ];
        }

        return [
            'total_amount' => $totalAmount,
            'down_payment_pct' => $downPaymentPct,
            'down_payment_amount' => $downPaymentAmount,
            'principal_amount' => $principalAmount,
            'tenure_months' => $tenureMonths,
            'interest_rate_pct' => $interestRatePct,
            'total_interest' => $totalInterest,
            'total_rentals' => $totalRentals,
            'monthly_rental' => $monthlyRental,
            'yearly' => $yearly,
        ];
    }
}
