import { ChevronDown } from "lucide-react";
import type { FaqEntry } from "@/lib/schema";

interface FaqAccordionProps {
  items: FaqEntry[];
  className?: string;
}

export function FaqAccordion({ items, className = "" }: FaqAccordionProps) {
  return (
    <div className={`space-y-3 ${className}`}>
      {items.map((faq, idx) => (
        <details
          key={faq.question}
          open={idx === 0}
          className="group rounded-2xl border border-black/10 bg-white transition hover:border-black/20"
        >
          <summary className="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-4 text-left font-heading text-sm font-bold text-[#0B0B0B] sm:px-6 sm:text-base [&::-webkit-details-marker]:hidden">
            <span>{faq.question}</span>
            <ChevronDown
              className="h-4 w-4 shrink-0 text-brand-red transition-transform duration-200 group-open:rotate-180"
              aria-hidden="true"
            />
          </summary>
          <div className="border-t border-black/5 px-5 pb-5 pt-3 text-sm leading-relaxed text-[#525252] sm:px-6">
            {faq.answer}
          </div>
        </details>
      ))}
    </div>
  );
}
