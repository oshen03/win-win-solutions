<?php

namespace App\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FilterPropertiesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'property_type' => $this->input('propertyType', $this->input('property_type')),
            'price_range' => $this->input('priceRange', $this->input('price_range')),
            'per_page' => $this->input('perPage', $this->input('per_page')),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'district' => ['nullable', 'string', 'max:100'],
            'property_type' => ['nullable', 'string', 'max:100'],
            'price_range' => ['nullable', 'string', Rule::in(['under_20m', '20m_50m', 'above_50m'])],
            'search' => ['nullable', 'string', 'max:150'],
            'featured' => ['nullable', 'boolean'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
            'page' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
