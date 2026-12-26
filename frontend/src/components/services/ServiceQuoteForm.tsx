"use client";

import { useState, type FormEvent } from "react";
import { CheckCircle2, Loader2, Send } from "lucide-react";
import {
  ApiRateLimitError,
  ApiValidationError,
  submitServiceQuote,
} from "@/lib/api";
import { PrivacyConsentCheckboxes } from "@/components/legal/PrivacyConsentCheckboxes";
import {
  GoogleRecaptcha,
  isRecaptchaConfigured,
} from "@/components/security/GoogleRecaptcha";
import { PRIVACY_POLICY_VERSION } from "@/lib/privacy";
import type { ServiceVerticalKey } from "@/types/api";

interface ServiceQuoteFormProps {
  defaultVertical: ServiceVerticalKey;
  scopePlaceholder?: string;
  districts?: { id: number; name: string }[];
}

export function ServiceQuoteForm({
  defaultVertical,
  scopePlaceholder = "Describe your project size, kW capacity, or floor area",
  districts = [],
}: ServiceQuoteFormProps) {
  const [customerName, setCustomerName] = useState("");
  const [phone, setPhone] = useState("");
  const [email, setEmail] = useState("");
  const [district, setDistrict] = useState("Kegalle");
  const [location, setLocation] = useState("");
  const [estimatedScope, setEstimatedScope] = useState("");
  const [estimatedBudget, setEstimatedBudget] = useState("");
  const [notes, setNotes] = useState("");
  const [privacyAcknowledged, setPrivacyAcknowledged] = useState(false);
  const [marketingConsent, setMarketingConsent] = useState(false);
  const [recaptchaToken, setRecaptchaToken] = useState<string | null>(null);
  const [recaptchaResetSignal, setRecaptchaResetSignal] = useState(0);

  const [submitting, setSubmitting] = useState(false);
  const [successMsg, setSuccessMsg] = useState<string | null>(null);
  const [errorMsg, setErrorMsg] = useState<string | null>(null);
  const [fieldErrors, setFieldErrors] = useState<Record<string, string[]>>({});

  const handleSubmit = async (e: FormEvent) => {
    e.preventDefault();
    setSuccessMsg(null);
    setErrorMsg(null);

    if (!privacyAcknowledged) {
      setFieldErrors({
        privacy_acknowledged: [
          "Please acknowledge the Privacy Policy before submitting.",
        ],
      });
      setErrorMsg("Please acknowledge the Privacy Policy to continue.");
      return;
    }

    if (isRecaptchaConfigured && !recaptchaToken) {
      setFieldErrors({
        recaptchaToken: ["Please complete the reCAPTCHA verification."],
      });
      setErrorMsg("Please complete the reCAPTCHA verification to continue.");
      return;
    }

    setSubmitting(true);
    setFieldErrors({});

    try {
      const res = await submitServiceQuote({
        customerName,
        phone,
        email: email.trim() || undefined,
        district: district || undefined,
        location: location.trim() || undefined,
        vertical: defaultVertical,
        estimatedScope: estimatedScope.trim() || undefined,
        estimatedBudget: estimatedBudget ? Number(estimatedBudget) : undefined,
        notes: notes.trim() || undefined,
        privacyAcknowledged,
        marketingConsent,
        privacyPolicyVersion: PRIVACY_POLICY_VERSION,
        recaptchaToken: recaptchaToken ?? undefined,
      });

      setSuccessMsg(res.message);
      setCustomerName("");
      setPhone("");
      setEmail("");
      setLocation("");
      setEstimatedScope("");
      setEstimatedBudget("");
      setNotes("");
      setPrivacyAcknowledged(false);
      setMarketingConsent(false);
      setRecaptchaToken(null);
      setRecaptchaResetSignal((n) => n + 1);
    } catch (err) {
      if (isRecaptchaConfigured) {
        setRecaptchaResetSignal((n) => n + 1);
      }
      if (err instanceof ApiValidationError) {
        setFieldErrors(err.errors);
        setErrorMsg("Please review the highlighted fields.");
      } else if (err instanceof ApiRateLimitError) {
        setErrorMsg(err.message);
      } else if (err instanceof Error) {
        setErrorMsg(err.message);
      } else {
        setErrorMsg("Unable to submit quote request. Please try again.");
      }
    } finally {
      setSubmitting(false);
    }
  };

  return (
    <form onSubmit={handleSubmit} className="space-y-4">
      {successMsg && (
        <div className="flex items-start gap-2.5 rounded-xl border border-emerald-200 bg-emerald-50 p-3.5 text-sm text-emerald-800">
          <CheckCircle2 className="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" />
          <p>{successMsg}</p>
        </div>
      )}

      {errorMsg && (
        <div className="rounded-xl border border-red-200 bg-red-50 p-3.5 text-sm text-red-800">
          {errorMsg}
        </div>
      )}

      <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
          <label className="mb-1.5 block text-xs font-semibold text-[#0B0B0B]">
            Full Name <span className="text-brand-red">*</span>
          </label>
          <input
            type="text"
            required
            value={customerName}
            onChange={(e) => setCustomerName(e.target.value)}
            placeholder="Your full name"
            className="input-light"
          />
          {fieldErrors.customerName?.[0] && (
            <p className="mt-1 text-xs text-brand-red">
              {fieldErrors.customerName[0]}
            </p>
          )}
        </div>

        <div>
          <label className="mb-1.5 block text-xs font-semibold text-[#0B0B0B]">
            Mobile Number <span className="text-brand-red">*</span>
          </label>
          <input
            type="tel"
            required
            value={phone}
            onChange={(e) => setPhone(e.target.value)}
            placeholder="07X XXX XXXX"
            className="input-light"
          />
          {fieldErrors.phone?.[0] && (
            <p className="mt-1 text-xs text-brand-red">
              {fieldErrors.phone[0]}
            </p>
          )}
        </div>

        <div>
          <label className="mb-1.5 block text-xs font-semibold text-[#0B0B0B]">
            Email (Optional)
          </label>
          <input
            type="email"
            value={email}
            onChange={(e) => setEmail(e.target.value)}
            placeholder="name@example.com"
            className="input-light"
          />
        </div>

        <div>
          <label className="mb-1.5 block text-xs font-semibold text-[#0B0B0B]">
            District
          </label>
          <select
            value={district}
            onChange={(e) => setDistrict(e.target.value)}
            className="input-light"
          >
            {districts.length > 0 ? (
              districts.map((d) => (
                <option key={d.id} value={d.name}>
                  {d.name}
                </option>
              ))
            ) : (
              <>
                <option value="Kegalle">Kegalle</option>
                <option value="Kandy">Kandy</option>
                <option value="Colombo">Colombo</option>
                <option value="Kurunegala">Kurunegala</option>
              </>
            )}
          </select>
        </div>

        <div>
          <label className="mb-1.5 block text-xs font-semibold text-[#0B0B0B]">
            Project Size / Scope
          </label>
          <input
            type="text"
            value={estimatedScope}
            onChange={(e) => setEstimatedScope(e.target.value)}
            placeholder={scopePlaceholder}
            className="input-light"
          />
        </div>

        <div>
          <label className="mb-1.5 block text-xs font-semibold text-[#0B0B0B]">
            Estimated Budget (LKR)
          </label>
          <input
            type="number"
            min={0}
            value={estimatedBudget}
            onChange={(e) => setEstimatedBudget(e.target.value)}
            placeholder="e.g. 5000000"
            className="input-light"
          />
        </div>
      </div>

      <div>
        <label className="mb-1.5 block text-xs font-semibold text-[#0B0B0B]">
          Site Address &amp; Details
        </label>
        <input
          type="text"
          value={location}
          onChange={(e) => setLocation(e.target.value)}
          placeholder="Site town / street address"
          className="input-light mb-3"
        />
        <textarea
          rows={3}
          value={notes}
          onChange={(e) => setNotes(e.target.value)}
          placeholder="Share timeline, survey details, or specific technical requirements..."
          className="input-light"
        />
      </div>

      <PrivacyConsentCheckboxes
        idPrefix={`service-quote-${defaultVertical}`}
        formSource="service_quote"
        privacyAcknowledged={privacyAcknowledged}
        marketingConsent={marketingConsent}
        onPrivacyChange={(checked) => {
          setPrivacyAcknowledged(checked);
          if (fieldErrors.privacy_acknowledged) {
            setFieldErrors((prev) => {
              const next = { ...prev };
              delete next.privacy_acknowledged;
              return next;
            });
          }
        }}
        onMarketingChange={setMarketingConsent}
        privacyError={
          fieldErrors.privacy_acknowledged?.[0] ||
          fieldErrors.privacyAcknowledged?.[0]
        }
        variant="light"
      />

      <GoogleRecaptcha
        onVerify={(token) => {
          setRecaptchaToken(token);
          if (token && fieldErrors.recaptchaToken) {
            setFieldErrors((prev) => {
              const next = { ...prev };
              delete next.recaptchaToken;
              return next;
            });
          }
        }}
        resetSignal={recaptchaResetSignal}
        error={fieldErrors.recaptchaToken?.[0] ?? null}
        theme="light"
      />

      <button
        type="submit"
        disabled={submitting}
        className="btn-pill-red w-full sm:w-auto"
      >
        {submitting ? (
          <>
            <Loader2 className="h-4 w-4 animate-spin" />
            <span>Submitting...</span>
          </>
        ) : (
          <>
            <Send className="h-4 w-4" />
            <span>Submit Quote Request</span>
          </>
        )}
      </button>
    </form>
  );
}
