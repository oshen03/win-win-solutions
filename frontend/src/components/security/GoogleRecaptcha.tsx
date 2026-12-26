"use client";

import { useEffect, useRef } from "react";

declare global {
  interface Window {
    grecaptcha?: {
      ready: (cb: () => void) => void;
      render: (
        container: HTMLElement,
        params: {
          sitekey: string;
          theme?: "light" | "dark";
          callback?: (token: string) => void;
          "expired-callback"?: () => void;
          "error-callback"?: () => void;
        },
      ) => number;
      reset: (widgetId?: number) => void;
    };
  }
}

const SCRIPT_ID = "google-recaptcha-v2-script";
const SITE_KEY = process.env.NEXT_PUBLIC_RECAPTCHA_SITE_KEY ?? "";

interface GoogleRecaptchaProps {
  onVerify: (token: string | null) => void;
  resetSignal?: number;
  error?: string | null;
  theme?: "light" | "dark";
}

export const isRecaptchaConfigured = Boolean(SITE_KEY.trim());

export function GoogleRecaptcha({
  onVerify,
  resetSignal = 0,
  error = null,
  theme = "light",
}: GoogleRecaptchaProps) {
  const containerRef = useRef<HTMLDivElement | null>(null);
  const widgetIdRef = useRef<number | null>(null);
  const onVerifyRef = useRef(onVerify);
  onVerifyRef.current = onVerify;

  useEffect(() => {
    if (!SITE_KEY.trim()) {
      return;
    }

    let cancelled = false;

    const renderWidget = () => {
      if (
        cancelled ||
        !containerRef.current ||
        !window.grecaptcha ||
        widgetIdRef.current !== null
      ) {
        return;
      }

      window.grecaptcha.ready(() => {
        if (
          cancelled ||
          !containerRef.current ||
          widgetIdRef.current !== null ||
          !window.grecaptcha
        ) {
          return;
        }

        widgetIdRef.current = window.grecaptcha.render(containerRef.current, {
          sitekey: SITE_KEY.trim(),
          theme,
          callback: (token: string) => onVerifyRef.current(token),
          "expired-callback": () => onVerifyRef.current(null),
          "error-callback": () => onVerifyRef.current(null),
        });
      });
    };

    const existingScript = document.getElementById(SCRIPT_ID);
    if (window.grecaptcha?.render) {
      renderWidget();
    } else if (existingScript) {
      const interval = window.setInterval(() => {
        if (window.grecaptcha?.render) {
          window.clearInterval(interval);
          renderWidget();
        }
      }, 150);
      return () => {
        cancelled = true;
        window.clearInterval(interval);
      };
    } else {
      const script = document.createElement("script");
      script.id = SCRIPT_ID;
      script.src = "https://www.google.com/recaptcha/api.js?render=explicit";
      script.async = true;
      script.defer = true;
      script.onload = renderWidget;
      document.head.appendChild(script);
    }

    return () => {
      cancelled = true;
    };
  }, [theme]);

  useEffect(() => {
    if (resetSignal > 0 && widgetIdRef.current !== null && window.grecaptcha) {
      window.grecaptcha.reset(widgetIdRef.current);
      onVerifyRef.current(null);
    }
  }, [resetSignal]);

  if (!SITE_KEY.trim()) {
    return null;
  }

  return (
    <div className="space-y-1.5">
      <div className="overflow-x-auto">
        <div ref={containerRef} />
      </div>
      {error && <p className="text-xs text-brand-red">{error}</p>}
    </div>
  );
}
