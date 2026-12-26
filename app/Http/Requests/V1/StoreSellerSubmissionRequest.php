<?php

namespace App\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreSellerSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'privacy_acknowledged' => $this->input('privacy_acknowledged', $this->input('privacyAcknowledged')),
            'marketing_consent' => $this->input('marketing_consent', $this->input('marketingConsent', false)),
            'privacy_policy_version' => $this->input('privacy_policy_version', $this->input('privacyPolicyVersion')),
            'recaptchaToken' => $this->input('recaptchaToken', $this->input('recaptcha_token', $this->input('g-recaptcha-response'))),
        ]);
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
            'privacy_acknowledged' => ['required', 'accepted'],
            'marketing_consent' => ['sometimes', 'boolean'],
            'privacy_policy_version' => ['nullable', 'string', 'max:32'],
            'recaptchaToken' => ['nullable', 'string', 'max:4096'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'privacy_acknowledged.required' => 'Please acknowledge the Privacy Policy before submitting.',
            'privacy_acknowledged.accepted' => 'Please acknowledge the Privacy Policy before submitting.',
        ];
    }
}
