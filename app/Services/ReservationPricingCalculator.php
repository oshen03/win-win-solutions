<?php

namespace App\Services;

class ReservationPricingCalculator
{
    /**
     * Calculate gross selling price, taxes, net selling price, and minimum down payment.
     * Unspecified tax or down payment percentages automatically default from SystemSettingsService.
     *
     * @return array{
     *   base_price: float,
     *   la_tax_amount: float,
     *   vat_amount: float,
     *   gross_selling_price: float,
     *   net_selling_price: float,
     *   minimum_down_payment: float
     * }
     */
    public static function calculate(
        float|int|null $landExtent,
        float|int|null $perchPrice,
        float|int|null $laTaxPct = null,
        float|int|null $vatPct = null,
        float|int|null $otherTax = 0,
        float|int|null $discountAmount = 0,
        float|int|null $downPaymentPct = null
    ): array {
        $settings = app(SystemSettingsService::class);

        $extent = max(0.0, (float) ($landExtent ?? 0));
        $perPerch = max(0.0, (float) ($perchPrice ?? 0));
        $laPct = max(0.0, (float) ($laTaxPct ?? $settings->getFloat('local_authority_tax_pct', 1.0)));
        $vat = max(0.0, (float) ($vatPct ?? $settings->getFloat('vat_rate_pct', 18.0)));
        $other = max(0.0, (float) ($otherTax ?? 0));
        $discount = max(0.0, (float) ($discountAmount ?? 0));
        $dpPct = max(0.0, min(100.0, (float) ($downPaymentPct ?? $settings->getFloat('default_down_payment_pct', 30.0))));

        $basePrice = round($extent * $perPerch, 2);
        $laTaxAmount = round($basePrice * ($laPct / 100), 2);
        $vatAmount = round($basePrice * ($vat / 100), 2);
        $grossSellingPrice = round($basePrice + $laTaxAmount + $vatAmount + $other, 2);
        $netSellingPrice = max(0.0, round($grossSellingPrice - $discount, 2));
        $minimumDownPayment = round($netSellingPrice * ($dpPct / 100), 2);

        return [
            'base_price' => $basePrice,
            'la_tax_amount' => $laTaxAmount,
            'vat_amount' => $vatAmount,
            'gross_selling_price' => $grossSellingPrice,
            'net_selling_price' => $netSellingPrice,
            'minimum_down_payment' => $minimumDownPayment,
        ];
    }
}
