import {
  AlertCircle,
  CalendarCheck2,
  CheckCircle2,
  Loader2,
  MessageCircle,
} from "lucide-react";

export interface InquiryFormValues {
  customerName: string;
  customerPhone: string;
  customerEmail: string;
  budget: string;
  notes: string;
}

export interface InquiryFormPresenterProps {
  values: InquiryFormValues;
  fieldErrors: Record<string, string[]>;
  generalError: string | null;
  successMessage: string | null;
  isSubmitting: boolean;
  whatsappUrl: string;
  onChange: (field: keyof InquiryFormValues, value: string) => void;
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
  onChange,
  onSubmit,
  onDismissSuccess,
}: InquiryFormPresenterProps) {
  const firstError = (field: string): string | null =>
    fieldErrors[field]?.[0] ?? null;

  return (
    <div className="rounded-2xl border border-line bg-canvas-surface p-6 shadow-card">
      <h2 className="font-heading text-lg font-extrabold text-white">
        Schedule Site Inspection
      </h2>
      <p className="mt-1.5 text-xs leading-relaxed text-ink-muted">
        Our licensed brokering executive will arrange a physical inspection and
        provide the full survey plan &amp; deed verification pack.
      </p>

      {successMessage && (
        <div
          role="status"
          aria-live="polite"
          className="mt-4 flex items-start gap-2.5 rounded-xl border border-emerald-500/40 bg-emerald-500/10 p-3.5 text-xs text-emerald-200"
        >
          <CheckCircle2 className="mt-0.5 h-4 w-4 shrink-0 text-emerald-400" />
          <div className="flex-1">
            <p className="font-semibold text-emerald-300">Inquiry Confirmed</p>
            <p className="mt-0.5 leading-relaxed">{successMessage}</p>
          </div>
          <button
            type="button"
            onClick={onDismissSuccess}
            className="text-emerald-300/80 hover:text-white"
            aria-label="Dismiss confirmation"
          >
            &times;
          </button>
        </div>
      )}

      {generalError && (
        <div
          role="alert"
          className="mt-4 flex items-start gap-2.5 rounded-xl border border-brand-red/50 bg-brand-red/10 p-3.5 text-xs text-red-200"
        >
          <AlertCircle className="mt-0.5 h-4 w-4 shrink-0 text-brand-red" />
          <p>{generalError}</p>
        </div>
      )}

      <form onSubmit={onSubmit} noValidate className="mt-5 space-y-4">
        <div>
          <label
            htmlFor="inquiry-name"
            className="mb-1.5 block text-xs font-semibold text-ink-secondary"
          >
            Your Full Name <span className="text-brand-red">*</span>
          </label>
          <input
            id="inquiry-name"
            name="customerName"
            type="text"
            required
            value={values.customerName}
            onChange={(e) => onChange("customerName", e.target.value)}
            placeholder="e.g., Kamal Perera"
            aria-invalid={Boolean(firstError("customerName"))}
            className={`w-full rounded-xl border bg-canvas px-3.5 py-2.5 text-sm text-white placeholder:text-ink-muted focus:outline-none ${
              firstError("customerName")
                ? "border-brand-red"
                : "border-line focus:border-brand-red"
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
            className="mb-1.5 block text-xs font-semibold text-ink-secondary"
          >
            Contact Phone Number <span className="text-brand-red">*</span>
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
            className={`w-full rounded-xl border bg-canvas px-3.5 py-2.5 text-sm text-white placeholder:text-ink-muted focus:outline-none ${
              firstError("customerPhone")
                ? "border-brand-red"
                : "border-line focus:border-brand-red"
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
            className="mb-1.5 block text-xs font-semibold text-ink-secondary"
          >
            Email Address
          </label>
          <input
            id="inquiry-email"
            name="customerEmail"
            type="email"
            value={values.customerEmail}
            onChange={(e) => onChange("customerEmail", e.target.value)}
            placeholder="name@example.lk"
            aria-invalid={Boolean(firstError("customerEmail"))}
            className={`w-full rounded-xl border bg-canvas px-3.5 py-2.5 text-sm text-white placeholder:text-ink-muted focus:outline-none ${
              firstError("customerEmail")
                ? "border-brand-red"
                : "border-line focus:border-brand-red"
            }`}
          />
          {firstError("customerEmail") && (
            <p className="mt-1 text-xs text-brand-red">
              {firstError("customerEmail")}
            </p>
          )}
        </div>

        <div>
          <label
            htmlFor="inquiry-budget"
            className="mb-1.5 block text-xs font-semibold text-ink-secondary"
          >
            Offered Budget (LKR)
          </label>
          <input
            id="inquiry-budget"
            name="budget"
            type="number"
            min={0}
            value={values.budget}
            onChange={(e) => onChange("budget", e.target.value)}
            placeholder="e.g., 50000000"
            aria-invalid={Boolean(firstError("budget"))}
            className={`w-full rounded-xl border bg-canvas px-3.5 py-2.5 text-sm text-white placeholder:text-ink-muted focus:outline-none ${
              firstError("budget")
                ? "border-brand-red"
                : "border-line focus:border-brand-red"
            }`}
          />
          {firstError("budget") && (
            <p className="mt-1 text-xs text-brand-red">{firstError("budget")}</p>
          )}
        </div>

        <div>
          <label
            htmlFor="inquiry-notes"
            className="mb-1.5 block text-xs font-semibold text-ink-secondary"
          >
            Message / Preferred Date
          </label>
          <textarea
            id="inquiry-notes"
            name="notes"
            rows={3}
            value={values.notes}
            onChange={(e) => onChange("notes", e.target.value)}
            placeholder="I would like to inspect this property this weekend..."
            className="w-full rounded-xl border border-line bg-canvas px-3.5 py-2.5 text-sm text-white placeholder:text-ink-muted focus:border-brand-red focus:outline-none"
          />
          {firstError("notes") && (
            <p className="mt-1 text-xs text-brand-red">{firstError("notes")}</p>
          )}
        </div>

        <button
          type="submit"
          disabled={isSubmitting}
          className="btn-crimson w-full py-3 text-sm disabled:cursor-not-allowed disabled:opacity-60"
        >
          {isSubmitting ? (
            <>
              <Loader2 className="h-4 w-4 animate-spin" />
              <span>Submitting Request...</span>
            </>
          ) : (
            <>
              <CalendarCheck2 className="h-4 w-4" />
              <span>Request Site Visit</span>
            </>
          )}
        </button>

        <a
          href={whatsappUrl}
          target="_blank"
          rel="noopener noreferrer"
          className="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-emerald-500/40 bg-emerald-500/10 px-4 py-2.5 text-sm font-bold text-emerald-300 transition hover:bg-emerald-600 hover:text-white"
        >
          <MessageCircle className="h-4 w-4" />
          <span>Inquire on WhatsApp</span>
        </a>
      </form>
    </div>
  );
}
