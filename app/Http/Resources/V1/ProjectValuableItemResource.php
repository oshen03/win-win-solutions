<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectValuableItemResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'itemName' => $this->item_name,
            'quantity' => (int) $this->quantity,
            'estimatedValue' => (float) $this->estimated_value,
            'salvageValuation' => (float) $this->salvage_valuation,
            'remarks' => $this->remarks,
        ];
    }
}
