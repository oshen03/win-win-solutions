"use client";

import Link from "next/link";
import { Info } from "lucide-react";
import {
  MARKETING_CONSENT_TEXT,
  PRIVACY_ACKNOWLEDGMENT_TEXTS,
  type PrivacyFormSource,
} from "@/lib/privacy";

export interface PrivacyConsentCheckboxesProps {
  idPrefix: string;
  formSource: PrivacyFormSource;
  privacyAcknowledged: boolean;
  marketingConsent: boolean;
  onPrivacyChange: (checked: boolean) => void;
  onMarketingChange: (checked: boolean) => void;
  privacyError?: string | null;
  variant?: "light" | "dark";
}

function renderWithPrivacyLink(text: string, isDark: boolean) {
  const token = "Privacy Policy";
  const index = text.indexOf(token);
  if (index === -1) return text;

  const before = text.slice(0, index);
  const after = text.slice(index + token.length);

  return (
    <>
      {before}
      <Link
        href="/privacy-policy"
        target="_blank"
        rel="noopener noreferrer"
        className={`font-semibold underline underline-offset-2 transition ${
          isDark
            ? "text-white hover:text-brand-red"
            : "text-[#0B0B0B] hover:text-brand-red"
        }`}
      >
        {token}
      </Link>
      {after}
    </>
  );
}

export function PrivacyConsentCheckboxes({
  idPrefix,
  formSource,
  privacyAcknowledged,
  marketingConsent,
  onPrivacyChange,
  onMarketingChange,
  privacyError,
  variant = "light",
}: PrivacyConsentCheckboxesProps) {
  const isDark = variant === "dark";
  const ackId = `${idPrefix}-privacy-ack`;
  const ackErrorId = `${idPrefix}-privacy-ack-error`;
  const mktId = `${idPrefix}-marketing-consent`;
  const ackText = PRIVACY_ACKNOWLEDGMENT_TEXTS[formSource];

  return (
    <div
      className={`space-y-3 rounded-2xl border p-3.5 sm:p-4 ${
        isDark
          ? "border-white/15 bg-white/5 text-neutral-200"
          : "border-black/10 bg-[#F6F6F5] text-[#0B0B0B]"
      }`}
    >
      {/* Checkbox 1: Required Privacy Policy Acknowledgment */}
      <div>
        <label
          htmlFor={ackId}
          className="flex cursor-pointer items-start gap-2.5 text-xs leading-relaxed"
        >
          <input
            id={ackId}
            name="privacy_acknowledged"
            type="checkbox"
            checked={privacyAcknowledged}
            onChange={(e) => onPrivacyChange(e.target.checked)}
            aria-required="true"
            aria-invalid={Boolean(privacyError)}
            aria-describedby={privacyError ? ackErrorId : undefined}
            className={`mt-0.5 h-4 w-4 shrink-0 cursor-pointer rounded accent-[#CB2C2D] focus:outline-none focus:ring-2 focus:ring-brand-red focus:ring-offset-1 ${
              isDark
                ? "border-white/30 bg-white/10 focus:ring-offset-[#0B0B0B]"
                : "border-black/25 bg-white focus:ring-offset-[#F6F6F5]"
            }`}
          />
          <span className={isDark ? "text-neutral-200" : "text-[#0B0B0B]"}>
            {renderWithPrivacyLink(ackText, isDark)}{" "}
            <span className="font-bold text-brand-red" aria-hidden="true">
              *
            </span>
          </span>
        </label>
        {privacyError && (
          <p
            id={ackErrorId}
            role="alert"
            className="mt-1.5 pl-6 text-xs font-medium text-brand-red"
          >
            {privacyError}
          </p>
        )}
      </div>

      {/* Separator between Required Acknowledgment & Optional Marketing Consent */}
      <div
        className={`border-t pt-3 ${
          isDark ? "border-white/10" : "border-black/10"
        }`}
      >
        {/* Checkbox 2: Optional Direct Marketing Consent */}
        <label
          htmlFor={mktId}
          className="flex cursor-pointer items-start gap-2.5 text-xs leading-relaxed"
        >
          <input
            id={mktId}
            name="marketing_consent"
            type="checkbox"
            checked={marketingConsent}
            onChange={(e) => onMarketingChange(e.target.checked)}
            className={`mt-0.5 h-4 w-4 shrink-0 cursor-pointer rounded accent-[#CB2C2D] focus:outline-none focus:ring-2 focus:ring-brand-red focus:ring-offset-1 ${
              isDark
                ? "border-white/30 bg-white/10 focus:ring-offset-[#0B0B0B]"
                : "border-black/25 bg-white focus:ring-offset-[#F6F6F5]"
            }`}
          />
          <span className={isDark ? "text-neutral-300" : "text-[#525252]"}>
            {MARKETING_CONSENT_TEXT}
          </span>
        </label>
      </div>
    </div>
  );
}

export interface WhatsAppPrivacyNoteProps {
  variant?: "light" | "dark";
  className?: string;
}

export function WhatsAppPrivacyNote({
  variant = "light",
  className = "",
}: WhatsAppPrivacyNoteProps) {
  const isDark = variant === "dark";

  return (
    <p
      className={`flex items-start gap-1.5 text-[11px] leading-snug ${
        isDark ? "text-neutral-300" : "text-[#525252]"
      } ${className}`}
    >
      <Info
        aria-hidden="true"
        className={`mt-0.5 h-3 w-3 shrink-0 ${
          isDark ? "text-neutral-400" : "text-[#737373]"
        }`}
      />
      <span>
        WhatsApp chats are processed by Meta Platforms (international data
        processing). See our{" "}
        <Link
          href="/privacy-policy#cross-border"
          className={`underline underline-offset-2 transition ${
            isDark
              ? "text-white hover:text-brand-red"
              : "text-[#0B0B0B] hover:text-brand-red"
          }`}
        >
          Privacy Policy
        </Link>
        .
      </span>
    </p>
  );
}
