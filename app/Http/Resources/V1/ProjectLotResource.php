<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Public API resource for subdivided ProjectLot blocks.
 * Strictly strips buyer PII (buyer_name, buyer_phone, buyer_nic).
 */
class ProjectLotResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $perchPrice = (float) ($this->perch_price > 0 ? $this->perch_price : $this->price_per_perch);
        $salePrice = (float) ($this->sale_price > 0 ? $this->sale_price : $this->total_price);

        return [
            'id' => $this->id,
            'lotNumber' => $this->lot_number,
            'planSequence' => $this->plan_sequence !== null ? (int) $this->plan_sequence : null,
            'extentPerches' => (float) ($this->lot_extent > 0 ? $this->lot_extent : $this->extent_pcs),
            'perchPrice' => $perchPrice,
            'salePrice' => $salePrice,
            'pricePerPerch' => $perchPrice,
            'totalPrice' => $salePrice,
            'status' => $this->status,
            'salesMethod' => $this->sales_method ?: 'Open',
            'reservationDate' => $this->reservation_date?->toDateString(),
            'soldDate' => $this->sold_date?->toDateString(),
        ];
    }
}
