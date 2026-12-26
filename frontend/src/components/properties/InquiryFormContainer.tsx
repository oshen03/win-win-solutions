"use client";

import { useState } from "react";
import {
  ApiError,
  ApiRateLimitError,
  ApiValidationError,
  submitInquiry,
} from "@/lib/api";
import { PRIVACY_POLICY_VERSION } from "@/lib/privacy";
import { isRecaptchaConfigured } from "@/components/security/GoogleRecaptcha";
import {
  InquiryFormPresenter,
  type InquiryFormValues,
} from "./InquiryFormPresenter";

interface InquiryFormContainerProps {
  propertyId?: number | null;
  listingTitle?: string;
  defaultBudget?: number | null;
  whatsappUrl: string;
}

export function InquiryFormContainer({
  propertyId = null,
  listingTitle,
  defaultBudget,
  whatsappUrl,
}: InquiryFormContainerProps) {
  const [values, setValues] = useState<InquiryFormValues>({
    customerName: "",
    customerPhone: "",
    customerEmail: "",
    budget: defaultBudget ? String(Math.round(defaultBudget)) : "",
    notes: listingTitle ? `Inquiry regarding: ${listingTitle}` : "",
    privacyAcknowledged: false,
    marketingConsent: false,
  });

  const [fieldErrors, setFieldErrors] = useState<Record<string, string[]>>({});
  const [generalError, setGeneralError] = useState<string | null>(null);
  const [successMessage, setSuccessMessage] = useState<string | null>(null);
  const [isSubmitting, setIsSubmitting] = useState(false);
  const [recaptchaToken, setRecaptchaToken] = useState<string | null>(null);
  const [recaptchaResetSignal, setRecaptchaResetSignal] = useState(0);

  const handleChange = <K extends keyof InquiryFormValues>(
    field: K,
    value: InquiryFormValues[K],
  ) => {
    setValues((prev) => ({ ...prev, [field]: value }));
    if (fieldErrors[field]) {
      setFieldErrors((prev) => {
        const next = { ...prev };
        delete next[field];
        return next;
      });
    }
    if (field === "privacyAcknowledged" && fieldErrors.privacy_acknowledged) {
      setFieldErrors((prev) => {
        const next = { ...prev };
        delete next.privacy_acknowledged;
        return next;
      });
    }
  };

  const validateClientSide = (): Record<string, string[]> => {
    const errors: Record<string, string[]> = {};
    if (values.customerName.trim().length < 2) {
      errors.customerName = ["Please enter your full name (at least 2 characters)."];
    }
    if (values.customerPhone.trim().length < 7) {
      errors.customerPhone = ["Please enter a valid contact phone number."];
    }
    if (
      values.customerEmail.trim() &&
      !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(values.customerEmail.trim())
    ) {
      errors.customerEmail = ["Please enter a valid email address."];
    }
    if (values.budget.trim() && Number.isNaN(Number(values.budget))) {
      errors.budget = ["Budget must be a valid numeric value in LKR."];
    }
    if (!values.privacyAcknowledged) {
      errors.privacy_acknowledged = [
        "Please acknowledge the Privacy Policy before submitting.",
      ];
    }
    if (isRecaptchaConfigured && !recaptchaToken) {
      errors.recaptchaToken = [
        "Please complete the reCAPTCHA verification.",
      ];
    }
    return errors;
  };

  const handleSubmit = async (event: React.FormEvent<HTMLFormElement>) => {
    event.preventDefault();
    setGeneralError(null);
    setSuccessMessage(null);

    const clientErrors = validateClientSide();
    if (Object.keys(clientErrors).length > 0) {
      setFieldErrors(clientErrors);
      return;
    }

    setIsSubmitting(true);
    setFieldErrors({});

    try {
      const response = await submitInquiry({
        customerName: values.customerName.trim(),
        customerPhone: values.customerPhone.trim(),
        customerEmail: values.customerEmail.trim() || undefined,
        ...(propertyId ? { propertyId } : {}),
        budget: values.budget.trim() ? Number(values.budget) : undefined,
        notes: values.notes.trim() || undefined,
        formSource: "property_inquiry",
        privacyAcknowledged: values.privacyAcknowledged,
        marketingConsent: values.marketingConsent,
        privacyPolicyVersion: PRIVACY_POLICY_VERSION,
        recaptchaToken: recaptchaToken ?? undefined,
      });

      setSuccessMessage(response.message);
      setValues({
        customerName: "",
        customerPhone: "",
        customerEmail: "",
        budget: defaultBudget ? String(Math.round(defaultBudget)) : "",
        notes: "",
        privacyAcknowledged: false,
        marketingConsent: false,
      });
      setRecaptchaToken(null);
      setRecaptchaResetSignal((n) => n + 1);
    } catch (error) {
      if (isRecaptchaConfigured) {
        setRecaptchaResetSignal((n) => n + 1);
      }
      if (error instanceof ApiValidationError) {
        setFieldErrors(error.errors);
        setGeneralError(error.message);
      } else if (error instanceof ApiRateLimitError) {
        setGeneralError(error.message);
      } else if (error instanceof ApiError) {
        setGeneralError(error.message);
      } else {
        setGeneralError(
          "Unable to reach our inquiry server right now. Please try WhatsApp or call us directly.",
        );
      }
    } finally {
      setIsSubmitting(false);
    }
  };

  return (
    <InquiryFormPresenter
      values={values}
      fieldErrors={fieldErrors}
      generalError={generalError}
      successMessage={successMessage}
      isSubmitting={isSubmitting}
      whatsappUrl={whatsappUrl}
      recaptchaResetSignal={recaptchaResetSignal}
      onRecaptchaChange={(token) => {
        setRecaptchaToken(token);
        if (token && fieldErrors.recaptchaToken) {
          setFieldErrors((prev) => {
            const next = { ...prev };
            delete next.recaptchaToken;
            return next;
          });
        }
      }}
      onChange={handleChange}
      onSubmit={handleSubmit}
      onDismissSuccess={() => setSuccessMessage(null)}
    />
  );
}
