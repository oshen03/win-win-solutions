"use client";

import { useState, type FormEvent } from "react";
import { CheckCircle2, Loader2, MessageCircle, Send } from "lucide-react";
import {
  ApiRateLimitError,
  ApiValidationError,
  submitSellerSubmission,
} from "@/lib/api";
import {
  PrivacyConsentCheckboxes,
  WhatsAppPrivacyNote,
} from "@/components/legal/PrivacyConsentCheckboxes";
import {
  GoogleRecaptcha,
  isRecaptchaConfigured,
} from "@/components/security/GoogleRecaptcha";
import { PRIVACY_POLICY_VERSION } from "@/lib/privacy";
import type { DeedTypeOption, DistrictOption } from "@/types/api";

interface SellerSubmissionFormProps {
  districts: DistrictOption[];
  deedTypes: DeedTypeOption[];
  whatsappNumber: string;
}

export function SellerSubmissionForm({
  districts,
  deedTypes,
  whatsappNumber,
}: SellerSubmissionFormProps) {
  const [ownerName, setOwnerName] = useState("");
  const [phone, setPhone] = useState("");
  const [email, setEmail] = useState("");
  const [title, setTitle] = useState("");
  const [district, setDistrict] = useState(districts[0]?.name || "Kegalle");
  const [city, setCity] = useState("");
  const [propertyType, setPropertyType] = useState("Bare Land");
  const [acres, setAcres] = useState("0");
  const [roods, setRoods] = useState("0");
  const [perches, setPerches] = useState("20");
  const [askingPrice, setAskingPrice] = useState("");
  const [deedType, setDeedType] = useState(deedTypes[0]?.name || "Sinnakkara");
  const [notes, setNotes] = useState("");
  const [privacyAcknowledged, setPrivacyAcknowledged] = useState(false);
  const [marketingConsent, setMarketingConsent] = useState(false);
  const [recaptchaToken, setRecaptchaToken] = useState<string | null>(null);
  const [recaptchaResetSignal, setRecaptchaResetSignal] = useState(0);

  const [submitting, setSubmitting] = useState(false);
  const [successMsg, setSuccessMsg] = useState<string | null>(null);
  const [errorMsg, setErrorMsg] = useState<string | null>(null);
  const [fieldErrors, setFieldErrors] = useState<Record<string, string[]>>({});

  const totalPerches =
    Number(acres || 0) * 160 +
    Number(roods || 0) * 40 +
    Number(perches || 0);

  const whatsappDigits = whatsappNumber.replace(/\D+/g, "") || "94742586690";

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
      const res = await submitSellerSubmission({
        ownerName,
        phone,
        email: email.trim() || undefined,
        title,
        district,
        city,
        propertyType,
        acres: Number(acres || 0),
        roods: Number(roods || 0),
        perches: Number(perches || 0),
        askingPrice: Number(askingPrice || 0),
        deedType,
        notes: notes.trim() || undefined,
        privacyAcknowledged,
        marketingConsent,
        privacyPolicyVersion: PRIVACY_POLICY_VERSION,
        recaptchaToken: recaptchaToken ?? undefined,
      });

      setSuccessMsg(
        `${res.message} (Calculated extent: ${res.data.totalExtentPerches.toFixed(2)} Perches — Pending Review)`,
      );
      setOwnerName("");
      setPhone("");
      setEmail("");
      setTitle("");
      setCity("");
      setAskingPrice("");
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
        setErrorMsg("Please correct the highlighted fields below.");
      } else if (err instanceof ApiRateLimitError) {
        setErrorMsg(err.message);
      } else if (err instanceof Error) {
        setErrorMsg(err.message);
      } else {
        setErrorMsg("Unable to submit property. Please try again.");
      }
    } finally {
      setSubmitting(false);
    }
  };

  return (
    <form onSubmit={handleSubmit} className="space-y-5">
      {successMsg && (
        <div className="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-900">
          <div className="flex items-start gap-2.5">
            <CheckCircle2 className="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" />
            <div>
              <p>{successMsg}</p>
              <a
                href={`https://wa.me/${whatsappDigits}`}
                target="_blank"
                rel="noopener noreferrer"
                className="mt-2 inline-flex items-center gap-1.5 font-bold text-emerald-800 underline"
              >
                <MessageCircle className="h-3.5 w-3.5" />
                Share Deed &amp; Photos via WhatsApp
              </a>
              <WhatsAppPrivacyNote variant="light" className="mt-1.5" />
            </div>
          </div>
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
            Owner Full Name <span className="text-brand-red">*</span>
          </label>
          <input
            type="text"
            required
            value={ownerName}
            onChange={(e) => setOwnerName(e.target.value)}
            className="input-light"
          />
          {fieldErrors.ownerName?.[0] && (
            <p className="mt-1 text-xs text-brand-red">
              {fieldErrors.ownerName[0]}
            </p>
          )}
        </div>

        <div>
          <label className="mb-1.5 block text-xs font-semibold text-[#0B0B0B]">
            Contact Mobile <span className="text-brand-red">*</span>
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

        <div className="sm:col-span-2">
          <label className="mb-1.5 block text-xs font-semibold text-[#0B0B0B]">
            Property Title <span className="text-brand-red">*</span>
          </label>
          <input
            type="text"
            required
            value={title}
            onChange={(e) => setTitle(e.target.value)}
            placeholder="e.g. 40 Perch Flat Residential Land Facing Carpet Road"
            className="input-light"
          />
          {fieldErrors.title?.[0] && (
            <p className="mt-1 text-xs text-brand-red">
              {fieldErrors.title[0]}
            </p>
          )}
        </div>

        <div>
          <label className="mb-1.5 block text-xs font-semibold text-[#0B0B0B]">
            Property Type <span className="text-brand-red">*</span>
          </label>
          <select
            value={propertyType}
            onChange={(e) => setPropertyType(e.target.value)}
            className="input-light"
          >
            <option value="Bare Land">Bare Land</option>
            <option value="Residential House">Residential House</option>
            <option value="Commercial Property">Commercial Property</option>
            <option value="Agricultural / Plantation Land">
              Agricultural / Plantation Land
            </option>
            <option value="Cabana / Leisure Land">Cabana / Leisure Land</option>
          </select>
        </div>

        <div>
          <label className="mb-1.5 block text-xs font-semibold text-[#0B0B0B]">
            Deed Type
          </label>
          <select
            value={deedType}
            onChange={(e) => setDeedType(e.target.value)}
            className="input-light"
          >
            {deedTypes.map((d) => (
              <option key={d.id} value={d.name}>
                {d.name}
              </option>
            ))}
          </select>
        </div>

        <div>
          <label className="mb-1.5 block text-xs font-semibold text-[#0B0B0B]">
            District <span className="text-brand-red">*</span>
          </label>
          <select
            value={district}
            onChange={(e) => setDistrict(e.target.value)}
            className="input-light"
          >
            {districts.map((d) => (
              <option key={d.id} value={d.name}>
                {d.name}
              </option>
            ))}
          </select>
        </div>

        <div>
          <label className="mb-1.5 block text-xs font-semibold text-[#0B0B0B]">
            Town / City <span className="text-brand-red">*</span>
          </label>
          <input
            type="text"
            required
            value={city}
            onChange={(e) => setCity(e.target.value)}
            placeholder="e.g. Kegalle / Mawanella"
            className="input-light"
          />
        </div>
      </div>

      {/* Acres - Roods - Perches Live Extent */}
      <div className="rounded-2xl border border-black/10 bg-[#F6F6F5] p-4">
        <div className="flex flex-wrap items-center justify-between gap-2">
          <span className="text-xs font-bold uppercase tracking-wider text-[#0B0B0B]">
            Land Extent (A &ndash; R &ndash; P)
          </span>
          <span className="rounded-full bg-brand-red/10 px-3 py-1 text-xs font-bold text-brand-red">
            Total: {totalPerches.toFixed(2)} Perches
          </span>
        </div>

        <div className="mt-3 grid grid-cols-3 gap-2.5 sm:gap-3">
          <div>
            <label className="mb-1 block text-[11px] font-medium text-[#525252]">
              Acres
            </label>
            <input
              type="number"
              min={0}
              step="0.01"
              value={acres}
              onChange={(e) => setAcres(e.target.value)}
              className="input-light"
            />
          </div>
          <div>
            <label className="mb-1 block text-[11px] font-medium text-[#525252]">
              Roods
            </label>
            <input
              type="number"
              min={0}
              step="0.01"
              value={roods}
              onChange={(e) => setRoods(e.target.value)}
              className="input-light"
            />
          </div>
          <div>
            <label className="mb-1 block text-[11px] font-medium text-[#525252]">
              Perches
            </label>
            <input
              type="number"
              min={0}
              step="0.01"
              value={perches}
              onChange={(e) => setPerches(e.target.value)}
              className="input-light"
            />
          </div>
        </div>
      </div>

      <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
          <label className="mb-1.5 block text-xs font-semibold text-[#0B0B0B]">
            Asking Price (LKR) <span className="text-brand-red">*</span>
          </label>
          <input
            type="number"
            min={1}
            required
            value={askingPrice}
            onChange={(e) => setAskingPrice(e.target.value)}
            placeholder="e.g. 6500000"
            className="input-light"
          />
        </div>

        <div>
          <label className="mb-1.5 block text-xs font-semibold text-[#0B0B0B]">
            Email (Optional)
          </label>
          <input
            type="email"
            value={email}
            onChange={(e) => setEmail(e.target.value)}
            placeholder="owner@example.com"
            className="input-light"
          />
        </div>
      </div>

      <div>
        <label className="mb-1.5 block text-xs font-semibold text-[#0B0B0B]">
          Highlights &amp; Access Notes
        </label>
        <textarea
          rows={3}
          value={notes}
          onChange={(e) => setNotes(e.target.value)}
          className="input-light"
        />
      </div>

      <PrivacyConsentCheckboxes
        idPrefix="seller-submission"
        formSource="seller_submission"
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
            <span>Submit Property</span>
          </>
        )}
      </button>
    </form>
  );
}
