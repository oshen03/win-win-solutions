<?php

namespace App\Services;

class LandExtentConverter
{
    /**
     * Convert Acres, Roods, and Perches to Total Perches.
     * 1 Acre = 4 Roods = 160 Perches
     * 1 Rood = 40 Perches
     */
    public static function toPerches(float|int|null $acs, float|int|null $rds, float|int|null $pcs): float
    {
        $acs = (float) ($acs ?? 0);
        $rds = (float) ($rds ?? 0);
        $pcs = (float) ($pcs ?? 0);

        return round(($acs * 160) + ($rds * 40) + $pcs, 4);
    }

    /**
     * Convert Total Perches into Decimal Acres (1 Acre = 160 Perches).
     */
    public static function toAcres(float|int|null $totalPerches): float
    {
        $perches = (float) ($totalPerches ?? 0);
        if ($perches <= 0) {
            return 0.0;
        }

        return round($perches / 160, 4);
    }

    /**
     * Convert Total Perches to Acres, Roods, and Perches breakdown.
     *
     * @return array{acs: int, rds: int, pcs: float, formatted: string}
     */
    public static function fromPerches(float|int|null $totalPerches): array
    {
        $perches = (float) ($totalPerches ?? 0);
        if ($perches <= 0) {
            return [
                'acs' => 0,
                'rds' => 0,
                'pcs' => 0.0,
                'formatted' => '0A 0R 0.00P',
            ];
        }

        $acs = (int) floor($perches / 160);
        $remAfterAcs = $perches - ($acs * 160);

        $rds = (int) floor($remAfterAcs / 40);
        $pcs = round($remAfterAcs - ($rds * 40), 4);

        return [
            'acs' => $acs,
            'rds' => $rds,
            'pcs' => $pcs,
            'formatted' => sprintf('%dA %dR %.2fP', $acs, $rds, $pcs),
        ];
    }

    /**
     * Format a perch amount with Pcs suffix.
     */
    public static function formatPerches(float|int|null $perches, int $decimals = 2): string
    {
        return number_format((float) ($perches ?? 0), $decimals) . ' Pcs';
    }
}
