<?php

namespace App\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreSellerSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'ownerName' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'district' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'propertyType' => ['required', 'in:Bare Land,Residential House,Commercial Property,Agricultural / Plantation Land,Cabana / Leisure Land'],
            'acres' => ['nullable', 'numeric', 'min:0'],
            'roods' => ['nullable', 'numeric', 'min:0'],
            'perches' => ['nullable', 'numeric', 'min:0'],
            'askingPrice' => ['required', 'numeric', 'min:1'],
            'deedType' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:3000'],
            'photos' => ['nullable', 'array', 'max:8'],
            'photos.*' => ['image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
        ];
    }
}
