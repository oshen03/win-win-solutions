import { MessageCircle } from "lucide-react";
import { BUSINESS_IDENTITY, buildWhatsAppUrl } from "@/lib/seo";

export function FloatingWhatsAppCta() {
  const href = buildWhatsAppUrl(
    "Hello Win Win Solutions, I would like information about your properties or services.",
  );

  return (
    <a
      href={href}
      target="_blank"
      rel="noopener noreferrer"
      aria-label={`WhatsApp & Hotline ${BUSINESS_IDENTITY.primaryPhone.display}`}
      className="fixed bottom-4 right-4 z-40 inline-flex items-center gap-2.5 rounded-full bg-[#15803D] px-4 py-3 text-xs font-bold text-white shadow-xl ring-1 ring-black/10 transition hover:-translate-y-0.5 hover:bg-[#166534] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#15803D] focus-visible:ring-offset-2 sm:bottom-6 sm:right-6 sm:px-5 sm:py-3.5 sm:text-sm"
    >
      <MessageCircle className="h-5 w-5 shrink-0" aria-hidden="true" />
      <span className="flex flex-col leading-tight">
        <span>WhatsApp &amp; Hotline</span>
        <span className="text-[10px] font-medium text-emerald-100 sm:text-[11px]">
          {BUSINESS_IDENTITY.primaryPhone.display}
        </span>
      </span>
    </a>
  );
}
