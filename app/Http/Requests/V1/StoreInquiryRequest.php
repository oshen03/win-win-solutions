<?php

namespace App\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreInquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalize any snake_case fields into camelCase so validation error keys
     * consistently follow the camelCase API boundary contract.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'customerName' => $this->input('customerName', $this->input('customer_name')),
            'customerPhone' => $this->input('customerPhone', $this->input('customer_phone')),
            'customerEmail' => $this->input('customerEmail', $this->input('customer_email')),
            'propertyId' => $this->input('propertyId', $this->input('property_id')),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'customerName' => ['required', 'string', 'min:2', 'max:255'],
            'customerPhone' => ['required', 'string', 'min:7', 'max:50'],
            'customerEmail' => ['nullable', 'email:rfc', 'max:255'],
            'propertyId' => ['nullable', 'integer', 'exists:brokerage_properties,id'],
            'budget' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'customerName.required' => 'Please provide your full name.',
            'customerPhone.required' => 'Please provide a valid contact phone number.',
            'customerEmail.email' => 'Please provide a valid email address.',
            'propertyId.exists' => 'The selected property could not be found.',
            'budget.numeric' => 'Budget must be a valid numeric value in LKR.',
        ];
    }

    /**
     * Map validated camelCase input into the persistence array expected by SubmitInquiryAction.
     *
     * @return array<string, mixed>
     */
    public function toInquiryData(): array
    {
        $validated = $this->validated();

        return [
            'customer_name' => $validated['customerName'],
            'customer_phone' => $validated['customerPhone'],
            'customer_email' => $validated['customerEmail'] ?? null,
            'property_id' => $validated['propertyId'] ?? null,
            'budget' => $validated['budget'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ];
    }
}
