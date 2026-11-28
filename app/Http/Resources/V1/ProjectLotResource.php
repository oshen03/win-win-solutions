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
        return [
            'id' => $this->id,
            'lotNumber' => $this->lot_number,
            'extentPerches' => (float) $this->extent_pcs,
            'pricePerPerch' => (float) $this->price_per_perch,
            'totalPrice' => (float) $this->total_price,
            'status' => $this->status,
            'salesMethod' => $this->sales_method ?: 'Open',
            'reservationDate' => $this->reservation_date?->toDateString(),
            'soldDate' => $this->sold_date?->toDateString(),
        ];
    }
}
