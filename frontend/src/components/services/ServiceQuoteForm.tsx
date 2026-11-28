"use client";

import { useState, type FormEvent } from "react";
import { CheckCircle2, Loader2, Send } from "lucide-react";
import { ApiRateLimitError, ApiValidationError, submitServiceQuote } from "@/lib/api";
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

  const [submitting, setSubmitting] = useState(false);
  const [successMsg, setSuccessMsg] = useState<string | null>(null);
  const [errorMsg, setErrorMsg] = useState<string | null>(null);
  const [fieldErrors, setFieldErrors] = useState<Record<string, string[]>>({});

  const handleSubmit = async (e: FormEvent) => {
    e.preventDefault();
    setSubmitting(true);
    setSuccessMsg(null);
    setErrorMsg(null);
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
      });

      setSuccessMsg(res.message);
      setCustomerName("");
      setPhone("");
      setEmail("");
      setLocation("");
      setEstimatedScope("");
      setEstimatedBudget("");
      setNotes("");
    } catch (err) {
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
        <div className="flex items-start gap-2.5 rounded-xl border border-emerald-500/40 bg-emerald-500/10 p-3.5 text-sm text-emerald-300">
          <CheckCircle2 className="mt-0.5 h-4 w-4 shrink-0" />
          <p>{successMsg}</p>
        </div>
      )}

      {errorMsg && (
        <div className="rounded-xl border border-brand-red/40 bg-brand-red/10 p-3.5 text-sm text-red-300">
          {errorMsg}
        </div>
      )}

      <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
          <label className="mb-1.5 block text-xs font-bold uppercase tracking-wider text-ink-muted">
            Full Name *
          </label>
          <input
            type="text"
            required
            value={customerName}
            onChange={(e) => setCustomerName(e.target.value)}
            placeholder="Your full name"
            className="w-full rounded-lg border border-line bg-canvas px-3.5 py-2.5 text-sm text-white placeholder:text-ink-muted focus:border-brand-red focus:outline-none"
          />
          {fieldErrors.customerName?.[0] && (
            <p className="mt-1 text-xs text-brand-red">{fieldErrors.customerName[0]}</p>
          )}
        </div>

        <div>
          <label className="mb-1.5 block text-xs font-bold uppercase tracking-wider text-ink-muted">
            Mobile Number *
          </label>
          <input
            type="tel"
            required
            value={phone}
            onChange={(e) => setPhone(e.target.value)}
            placeholder="077 123 4567"
            className="w-full rounded-lg border border-line bg-canvas px-3.5 py-2.5 text-sm text-white placeholder:text-ink-muted focus:border-brand-red focus:outline-none"
          />
          {fieldErrors.phone?.[0] && (
            <p className="mt-1 text-xs text-brand-red">{fieldErrors.phone[0]}</p>
          )}
        </div>

        <div>
          <label className="mb-1.5 block text-xs font-bold uppercase tracking-wider text-ink-muted">
            Email (Optional)
          </label>
          <input
            type="email"
            value={email}
            onChange={(e) => setEmail(e.target.value)}
            placeholder="name@example.com"
            className="w-full rounded-lg border border-line bg-canvas px-3.5 py-2.5 text-sm text-white placeholder:text-ink-muted focus:border-brand-red focus:outline-none"
          />
        </div>

        <div>
          <label className="mb-1.5 block text-xs font-bold uppercase tracking-wider text-ink-muted">
            District
          </label>
          <select
            value={district}
            onChange={(e) => setDistrict(e.target.value)}
            className="w-full rounded-lg border border-line bg-canvas px-3.5 py-2.5 text-sm text-white focus:border-brand-red focus:outline-none"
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
          <label className="mb-1.5 block text-xs font-bold uppercase tracking-wider text-ink-muted">
            Project Size / Scope
          </label>
          <input
            type="text"
            value={estimatedScope}
            onChange={(e) => setEstimatedScope(e.target.value)}
            placeholder={scopePlaceholder}
            className="w-full rounded-lg border border-line bg-canvas px-3.5 py-2.5 text-sm text-white placeholder:text-ink-muted focus:border-brand-red focus:outline-none"
          />
        </div>

        <div>
          <label className="mb-1.5 block text-xs font-bold uppercase tracking-wider text-ink-muted">
            Estimated Budget (LKR)
          </label>
          <input
            type="number"
            min={0}
            value={estimatedBudget}
            onChange={(e) => setEstimatedBudget(e.target.value)}
            placeholder="e.g. 5000000"
            className="w-full rounded-lg border border-line bg-canvas px-3.5 py-2.5 text-sm text-white placeholder:text-ink-muted focus:border-brand-red focus:outline-none"
          />
        </div>
      </div>

      <div>
        <label className="mb-1.5 block text-xs font-bold uppercase tracking-wider text-ink-muted">
          Site Address &amp; Scope Details
        </label>
        <input
          type="text"
          value={location}
          onChange={(e) => setLocation(e.target.value)}
          placeholder="Site town / street address"
          className="mb-3 w-full rounded-lg border border-line bg-canvas px-3.5 py-2.5 text-sm text-white placeholder:text-ink-muted focus:border-brand-red focus:outline-none"
        />
        <textarea
          rows={3}
          value={notes}
          onChange={(e) => setNotes(e.target.value)}
          placeholder="Share timeline, survey details, or specific technical requirements..."
          className="w-full rounded-lg border border-line bg-canvas px-3.5 py-2.5 text-sm text-white placeholder:text-ink-muted focus:border-brand-red focus:outline-none"
        />
      </div>

      <button
        type="submit"
        disabled={submitting}
        className="btn-crimson w-full justify-center px-6 py-3 text-sm sm:w-auto"
      >
        {submitting ? (
          <>
            <Loader2 className="h-4 w-4 animate-spin" />
            <span>Submitting Request...</span>
          </>
        ) : (
          <>
            <Send className="h-4 w-4" />
            <span>Request Engineering / Service Quote</span>
          </>
        )}
      </button>
    </form>
  );
}
