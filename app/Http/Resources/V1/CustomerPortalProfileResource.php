<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerPortalProfileResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'customerCode' => $this->customer_code,
            'title' => $this->title,
            'fullName' => $this->full_name,
            'nicOrPassport' => $this->nic_or_passport,
            'phonePrimary' => $this->phone_primary,
            'email' => $this->email,
            'permanentAddress' => $this->permanent_address,
            'status' => $this->status,
            'portalLastLoginAt' => $this->portal_last_login_at?->toIso8601String(),
        ];
    }
}
