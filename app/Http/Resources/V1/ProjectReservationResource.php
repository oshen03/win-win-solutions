<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectReservationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'reservationType' => $this->reservation_type,
            'extentPerches' => (float) $this->extent_pcs,
            'remarks' => $this->remarks,
        ];
    }
}
