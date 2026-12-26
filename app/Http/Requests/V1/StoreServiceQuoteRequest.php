<?php

namespace App\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceQuoteRequest extends FormRequest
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
            'customerName' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:255'],
            'district' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:255'],
            'vertical' => ['required', 'in:Residential_Construction,Land_Development_Contract,Solar_Engineering,Digital_Services'],
            'estimatedScope' => ['nullable', 'string', 'max:255'],
            'estimatedBudget' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:3000'],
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
