"use client";

import { useState, type FormEvent } from "react";
import { CheckCircle2, Loader2, MessageCircle, Send } from "lucide-react";
import { ApiRateLimitError, ApiValidationError, submitSellerSubmission } from "@/lib/api";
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

  const [submitting, setSubmitting] = useState(false);
  const [successMsg, setSuccessMsg] = useState<string | null>(null);
  const [errorMsg, setErrorMsg] = useState<string | null>(null);
  const [fieldErrors, setFieldErrors] = useState<Record<string, string[]>>({});

  const totalPerches =
    (Number(acres || 0) * 160) + (Number(roods || 0) * 40) + Number(perches || 0);

  const whatsappDigits = whatsappNumber.replace(/\D+/g, "");

  const handleSubmit = async (e: FormEvent) => {
    e.preventDefault();
    setSubmitting(true);
    setSuccessMsg(null);
    setErrorMsg(null);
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
      });

      setSuccessMsg(`${res.message} (Calculated extent: ${res.data.totalExtentPerches.toFixed(2)} Perches — Pending Review)`);
      setOwnerName("");
      setPhone("");
      setEmail("");
      setTitle("");
      setCity("");
      setAskingPrice("");
      setNotes("");
    } catch (err) {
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
        <div className="rounded-xl border border-emerald-500/40 bg-emerald-500/10 p-4 text-sm text-emerald-300">
          <div className="flex items-start gap-2.5">
            <CheckCircle2 className="mt-0.5 h-4 w-4 shrink-0" />
            <div>
              <p>{successMsg}</p>
              {whatsappDigits && (
                <a
                  href={`https://wa.me/${whatsappDigits}`}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="mt-2 inline-flex items-center gap-1.5 font-bold text-white underline"
                >
                  <MessageCircle className="h-3.5 w-3.5 text-emerald-400" />
                  Share Deed &amp; Photos via WhatsApp Direct
                </a>
              )}
            </div>
          </div>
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
            Owner Full Name *
          </label>
          <input
            type="text"
            required
            value={ownerName}
            onChange={(e) => setOwnerName(e.target.value)}
            className="w-full rounded-lg border border-line bg-canvas px-3.5 py-2.5 text-sm text-white focus:border-brand-red focus:outline-none"
          />
          {fieldErrors.ownerName?.[0] && (
            <p className="mt-1 text-xs text-brand-red">{fieldErrors.ownerName[0]}</p>
          )}
        </div>

        <div>
          <label className="mb-1.5 block text-xs font-bold uppercase tracking-wider text-ink-muted">
            Contact Mobile *
          </label>
          <input
            type="tel"
            required
            value={phone}
            onChange={(e) => setPhone(e.target.value)}
            placeholder="077 123 4567"
            className="w-full rounded-lg border border-line bg-canvas px-3.5 py-2.5 text-sm text-white focus:border-brand-red focus:outline-none"
          />
          {fieldErrors.phone?.[0] && (
            <p className="mt-1 text-xs text-brand-red">{fieldErrors.phone[0]}</p>
          )}
        </div>

        <div className="sm:col-span-2">
          <label className="mb-1.5 block text-xs font-bold uppercase tracking-wider text-ink-muted">
            Property Title *
          </label>
          <input
            type="text"
            required
            value={title}
            onChange={(e) => setTitle(e.target.value)}
            placeholder="e.g. 40 Perch Square Flat Residential Land Facing Carpet Road"
            className="w-full rounded-lg border border-line bg-canvas px-3.5 py-2.5 text-sm text-white focus:border-brand-red focus:outline-none"
          />
          {fieldErrors.title?.[0] && (
            <p className="mt-1 text-xs text-brand-red">{fieldErrors.title[0]}</p>
          )}
        </div>

        <div>
          <label className="mb-1.5 block text-xs font-bold uppercase tracking-wider text-ink-muted">
            Property Type *
          </label>
          <select
            value={propertyType}
            onChange={(e) => setPropertyType(e.target.value)}
            className="w-full rounded-lg border border-line bg-canvas px-3.5 py-2.5 text-sm text-white focus:border-brand-red focus:outline-none"
          >
            <option value="Bare Land">Bare Land</option>
            <option value="Residential House">Residential House</option>
            <option value="Commercial Property">Commercial Property</option>
            <option value="Agricultural / Plantation Land">Agricultural / Plantation Land</option>
            <option value="Cabana / Leisure Land">Cabana / Leisure Land</option>
          </select>
        </div>

        <div>
          <label className="mb-1.5 block text-xs font-bold uppercase tracking-wider text-ink-muted">
            Deed Type
          </label>
          <select
            value={deedType}
            onChange={(e) => setDeedType(e.target.value)}
            className="w-full rounded-lg border border-line bg-canvas px-3.5 py-2.5 text-sm text-white focus:border-brand-red focus:outline-none"
          >
            {deedTypes.map((d) => (
              <option key={d.id} value={d.name}>
                {d.name}
              </option>
            ))}
          </select>
        </div>

        <div>
          <label className="mb-1.5 block text-xs font-bold uppercase tracking-wider text-ink-muted">
            District *
          </label>
          <select
            value={district}
            onChange={(e) => setDistrict(e.target.value)}
            className="w-full rounded-lg border border-line bg-canvas px-3.5 py-2.5 text-sm text-white focus:border-brand-red focus:outline-none"
          >
            {districts.map((d) => (
              <option key={d.id} value={d.name}>
                {d.name}
              </option>
            ))}
          </select>
        </div>

        <div>
          <label className="mb-1.5 block text-xs font-bold uppercase tracking-wider text-ink-muted">
            Town / City *
          </label>
          <input
            type="text"
            required
            value={city}
            onChange={(e) => setCity(e.target.value)}
            placeholder="e.g. Kegalle / Mawanella"
            className="w-full rounded-lg border border-line bg-canvas px-3.5 py-2.5 text-sm text-white focus:border-brand-red focus:outline-none"
          />
        </div>
      </div>

      {/* Acres - Roods - Perches Live Extent */}
      <div className="rounded-xl border border-line bg-canvas p-4">
        <div className="flex flex-wrap items-center justify-between gap-2">
          <span className="text-xs font-bold uppercase tracking-wider text-white">
            Land Extent (A - R - P)
          </span>
          <span className="rounded-md bg-brand-red/15 px-2.5 py-1 text-xs font-extrabold text-brand-red">
            Total Extent: {totalPerches.toFixed(2)} Perches
          </span>
        </div>

        <div className="mt-3 grid grid-cols-3 gap-3">
          <div>
            <label className="mb-1 block text-[11px] text-ink-muted">Acres</label>
            <input
              type="number"
              min={0}
              step="0.01"
              value={acres}
              onChange={(e) => setAcres(e.target.value)}
              className="w-full rounded-lg border border-line bg-canvas-surface px-3 py-2 text-sm text-white"
            />
          </div>
          <div>
            <label className="mb-1 block text-[11px] text-ink-muted">Roods</label>
            <input
              type="number"
              min={0}
              step="0.01"
              value={roods}
              onChange={(e) => setRoods(e.target.value)}
              className="w-full rounded-lg border border-line bg-canvas-surface px-3 py-2 text-sm text-white"
            />
          </div>
          <div>
            <label className="mb-1 block text-[11px] text-ink-muted">Perches</label>
            <input
              type="number"
              min={0}
              step="0.01"
              value={perches}
              onChange={(e) => setPerches(e.target.value)}
              className="w-full rounded-lg border border-line bg-canvas-surface px-3 py-2 text-sm text-white"
            />
          </div>
        </div>
      </div>

      <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
          <label className="mb-1.5 block text-xs font-bold uppercase tracking-wider text-ink-muted">
            Asking Net Price (LKR) *
          </label>
          <input
            type="number"
            min={1}
            required
            value={askingPrice}
            onChange={(e) => setAskingPrice(e.target.value)}
            placeholder="e.g. 6500000"
            className="w-full rounded-lg border border-line bg-canvas px-3.5 py-2.5 text-sm text-white focus:border-brand-red focus:outline-none"
          />
        </div>

        <div>
          <label className="mb-1.5 block text-xs font-bold uppercase tracking-wider text-ink-muted">
            Email (Optional)
          </label>
          <input
            type="email"
            value={email}
            onChange={(e) => setEmail(e.target.value)}
            placeholder="owner@example.com"
            className="w-full rounded-lg border border-line bg-canvas px-3.5 py-2.5 text-sm text-white focus:border-brand-red focus:outline-none"
          />
        </div>
      </div>

      <div>
        <label className="mb-1.5 block text-xs font-bold uppercase tracking-wider text-ink-muted">
          Road Access, Clear Title &amp; Property Highlights
        </label>
        <textarea
          rows={3}
          value={notes}
          onChange={(e) => setNotes(e.target.value)}
          className="w-full rounded-lg border border-line bg-canvas px-3.5 py-2.5 text-sm text-white focus:border-brand-red focus:outline-none"
        />
      </div>

      <button type="submit" disabled={submitting} className="btn-crimson px-6 py-3 text-sm">
        {submitting ? (
          <>
            <Loader2 className="h-4 w-4 animate-spin" />
            <span>Submitting Property...</span>
          </>
        ) : (
          <>
            <Send className="h-4 w-4" />
            <span>Submit Property for Verification</span>
          </>
        )}
      </button>
    </form>
  );
}
