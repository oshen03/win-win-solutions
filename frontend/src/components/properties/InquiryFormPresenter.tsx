import {
  AlertCircle,
  CalendarCheck2,
  CheckCircle2,
  Loader2,
  MessageCircle,
  Phone,
} from "lucide-react";
import {
  PrivacyConsentCheckboxes,
  WhatsAppPrivacyNote,
} from "@/components/legal/PrivacyConsentCheckboxes";
import { GoogleRecaptcha } from "@/components/security/GoogleRecaptcha";
import { BUSINESS_IDENTITY } from "@/lib/seo";

export interface InquiryFormValues {
  customerName: string;
  customerPhone: string;
  customerEmail: string;
  budget: string;
  notes: string;
  privacyAcknowledged: boolean;
  marketingConsent: boolean;
}

export interface InquiryFormPresenterProps {
  values: InquiryFormValues;
  fieldErrors: Record<string, string[]>;
  generalError: string | null;
  successMessage: string | null;
  isSubmitting: boolean;
  whatsappUrl: string;
  recaptchaResetSignal?: number;
  onRecaptchaChange?: (token: string | null) => void;
  onChange: <K extends keyof InquiryFormValues>(
    field: K,
    value: InquiryFormValues[K],
  ) => void;
  onSubmit: (event: React.FormEvent<HTMLFormElement>) => void;
  onDismissSuccess: () => void;
}

export function InquiryFormPresenter({
  values,
  fieldErrors,
  generalError,
  successMessage,
  isSubmitting,
  whatsappUrl,
  recaptchaResetSignal = 0,
  onRecaptchaChange,
  onChange,
  onSubmit,
  onDismissSuccess,
}: InquiryFormPresenterProps) {
  const firstError = (field: string): string | null =>
    fieldErrors[field]?.[0] ?? null;

  return (
    <div className="rounded-2xl border border-black/10 bg-white p-5 shadow-sm sm:p-6">
      <h2 className="font-heading text-lg font-extrabold text-[#0B0B0B]">
        Schedule Site Visit
      </h2>
      <p className="mt-1 text-xs leading-relaxed text-[#525252]">
        Speak directly with our Kegalle desk for survey plans, deed copies, or
        an accompanied inspection.
      </p>

      {successMessage && (
        <div
          role="status"
          aria-live="polite"
          className="mt-4 flex items-start gap-2.5 rounded-xl border border-emerald-200 bg-emerald-50 p-3.5 text-xs text-emerald-800"
        >
          <CheckCircle2 className="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" />
          <div className="flex-1">
            <p className="font-bold text-emerald-900">Inquiry Confirmed</p>
            <p className="mt-0.5 leading-relaxed">{successMessage}</p>
          </div>
          <button
            type="button"
            onClick={onDismissSuccess}
            className="text-emerald-700 hover:text-emerald-950"
            aria-label="Dismiss confirmation"
          >
            &times;
          </button>
        </div>
      )}

      {generalError && (
        <div
          role="alert"
          className="mt-4 flex items-start gap-2.5 rounded-xl border border-red-200 bg-red-50 p-3.5 text-xs text-red-800"
        >
          <AlertCircle className="mt-0.5 h-4 w-4 shrink-0 text-brand-red" />
          <p>{generalError}</p>
        </div>
      )}

      <form onSubmit={onSubmit} noValidate className="mt-5 space-y-3.5">
        <div>
          <label
            htmlFor="inquiry-name"
            className="mb-1 block text-xs font-semibold text-[#0B0B0B]"
          >
            Full Name <span className="text-brand-red">*</span>
          </label>
          <input
            id="inquiry-name"
            name="customerName"
            type="text"
            required
            value={values.customerName}
            onChange={(e) => onChange("customerName", e.target.value)}
            placeholder="e.g., Ravindu Bandara"
            aria-invalid={Boolean(firstError("customerName"))}
            className={`input-light ${
              firstError("customerName") ? "border-brand-red" : ""
            }`}
          />
          {firstError("customerName") && (
            <p className="mt-1 text-xs text-brand-red">
              {firstError("customerName")}
            </p>
          )}
        </div>

        <div>
          <label
            htmlFor="inquiry-phone"
            className="mb-1 block text-xs font-semibold text-[#0B0B0B]"
          >
            Phone Number <span className="text-brand-red">*</span>
          </label>
          <input
            id="inquiry-phone"
            name="customerPhone"
            type="tel"
            required
            value={values.customerPhone}
            onChange={(e) => onChange("customerPhone", e.target.value)}
            placeholder="07X XXX XXXX"
            aria-invalid={Boolean(firstError("customerPhone"))}
            className={`input-light ${
              firstError("customerPhone") ? "border-brand-red" : ""
            }`}
          />
          {firstError("customerPhone") && (
            <p className="mt-1 text-xs text-brand-red">
              {firstError("customerPhone")}
            </p>
          )}
        </div>

        <div>
          <label
            htmlFor="inquiry-email"
            className="mb-1 block text-xs font-semibold text-[#0B0B0B]"
          >
            Email (Optional)
          </label>
          <input
            id="inquiry-email"
            name="customerEmail"
            type="email"
            value={values.customerEmail}
            onChange={(e) => onChange("customerEmail", e.target.value)}
            placeholder="name@mail.com"
            className="input-light"
          />
        </div>

        <div>
          <label
            htmlFor="inquiry-budget"
            className="mb-1 block text-xs font-semibold text-[#0B0B0B]"
          >
            Offer / Budget (LKR)
          </label>
          <input
            id="inquiry-budget"
            name="budget"
            type="number"
            min={0}
            value={values.budget}
            onChange={(e) => onChange("budget", e.target.value)}
            placeholder="e.g., 50000000"
            className="input-light"
          />
        </div>

        <div>
          <label
            htmlFor="inquiry-notes"
            className="mb-1 block text-xs font-semibold text-[#0B0B0B]"
          >
            Message
          </label>
          <textarea
            id="inquiry-notes"
            name="notes"
            rows={3}
            value={values.notes}
            onChange={(e) => onChange("notes", e.target.value)}
            placeholder="Preferred visit date or questions..."
            className="input-light"
          />
        </div>

        <PrivacyConsentCheckboxes
          idPrefix="property-inquiry"
          formSource="property_inquiry"
          privacyAcknowledged={values.privacyAcknowledged}
          marketingConsent={values.marketingConsent}
          onPrivacyChange={(checked) =>
            onChange("privacyAcknowledged", checked)
          }
          onMarketingChange={(checked) => onChange("marketingConsent", checked)}
          privacyError={
            firstError("privacy_acknowledged") ||
            firstError("privacyAcknowledged")
          }
          variant="light"
        />

        <GoogleRecaptcha
          onVerify={(token) => onRecaptchaChange?.(token)}
          resetSignal={recaptchaResetSignal}
          error={firstError("recaptchaToken")}
          theme="light"
        />

        <button
          type="submit"
          disabled={isSubmitting}
          className="btn-pill-red w-full py-3 disabled:cursor-not-allowed disabled:opacity-60"
        >
          {isSubmitting ? (
            <>
              <Loader2 className="h-4 w-4 animate-spin" />
              <span>Sending...</span>
            </>
          ) : (
            <>
              <CalendarCheck2 className="h-4 w-4" />
              <span>Submit Inquiry</span>
            </>
          )}
        </button>

        <div className="space-y-2">
          <a
            href={whatsappUrl || BUSINESS_IDENTITY.primaryPhone.whatsappHref}
            target="_blank"
            rel="noopener noreferrer"
            className="flex w-full items-center justify-center gap-2 rounded-full bg-[#15803D] px-5 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-[#166534]"
          >
            <MessageCircle className="h-4 w-4 shrink-0" />
            <span>
              WhatsApp &amp; Hotline: {BUSINESS_IDENTITY.primaryPhone.display}
            </span>
          </a>
          <a
            href={BUSINESS_IDENTITY.primaryPhone.telHref}
            className="btn-pill-dark w-full py-2.5 text-xs"
          >
            <Phone className="h-4 w-4 shrink-0" />
            <span>Call Primary: {BUSINESS_IDENTITY.primaryPhone.display}</span>
          </a>
          <div className="grid grid-cols-2 gap-2">
            {BUSINESS_IDENTITY.secondaryPhones.map((phone) => (
              <a
                key={phone.e164}
                href={phone.telHref}
                className="btn-pill-light px-3 py-2 text-[11px]"
                title="Call only — not on WhatsApp"
              >
                <Phone className="h-3.5 w-3.5 shrink-0 text-brand-red" />
                <span>{phone.localDisplay}</span>
              </a>
            ))}
          </div>
          <p className="text-center text-[10px] text-[#525252]">
            Secondary lines ({BUSINESS_IDENTITY.secondaryPhones[0].display} &amp;{" "}
            {BUSINESS_IDENTITY.secondaryPhones[1].display}) are call-only (not
            WhatsApp).
          </p>
        </div>
        <WhatsAppPrivacyNote variant="light" />
      </form>
    </div>
  );
}
