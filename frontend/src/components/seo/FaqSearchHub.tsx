"use client";

import { useMemo, useState } from "react";
import { Search, X } from "lucide-react";
import { FaqAccordion } from "./FaqAccordion";
import type { FaqCategory } from "@/data/faqs";

interface FaqSearchHubProps {
  categories: FaqCategory[];
}

export function FaqSearchHub({ categories }: FaqSearchHubProps) {
  const [query, setQuery] = useState("");
  const [activeCategory, setActiveCategory] = useState<string>("all");

  const filteredCategories = useMemo(() => {
    const term = query.trim().toLowerCase();
    return categories
      .filter((cat) => activeCategory === "all" || cat.id === activeCategory)
      .map((cat) => ({
        ...cat,
        items: term
          ? cat.items.filter(
              (item) =>
                item.question.toLowerCase().includes(term) ||
                item.answer.toLowerCase().includes(term),
            )
          : cat.items,
      }))
      .filter((cat) => cat.items.length > 0);
  }, [categories, query, activeCategory]);

  return (
    <div>
      {/* Search & Category Filter */}
      <div className="rounded-2xl border border-black/10 bg-[#F6F6F5] p-4">
        <div className="relative">
          <Search
            className="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#737373]"
            aria-hidden="true"
          />
          <input
            type="search"
            value={query}
            onChange={(e) => setQuery(e.target.value)}
            placeholder="Search questions (e.g., stamp duty, Bim Saviya, BOQ, solar, Kegalle)..."
            aria-label="Search frequently asked questions"
            className="input-light pl-10 pr-10"
          />
          {query && (
            <button
              type="button"
              onClick={() => setQuery("")}
              aria-label="Clear search"
              className="absolute right-3 top-1/2 -translate-y-1/2 rounded-full p-1 text-[#737373] hover:text-[#0B0B0B]"
            >
              <X className="h-4 w-4" />
            </button>
          )}
        </div>

        <div className="mt-3 flex flex-wrap gap-2">
          <button
            type="button"
            onClick={() => setActiveCategory("all")}
            className={`rounded-full px-3.5 py-1.5 text-xs font-semibold transition ${
              activeCategory === "all"
                ? "bg-[#0B0B0B] text-white"
                : "bg-white text-[#525252] hover:bg-black/10 hover:text-[#0B0B0B]"
            }`}
          >
            All Topics
          </button>
          {categories.map((cat) => (
            <button
              key={cat.id}
              type="button"
              onClick={() => setActiveCategory(cat.id)}
              className={`rounded-full px-3.5 py-1.5 text-xs font-semibold transition ${
                activeCategory === cat.id
                  ? "bg-[#0B0B0B] text-white"
                  : "bg-white text-[#525252] hover:bg-black/10 hover:text-[#0B0B0B]"
              }`}
            >
              {cat.title}
            </button>
          ))}
        </div>
      </div>

      {/* Grouped FAQ Accordions */}
      {filteredCategories.length === 0 ? (
        <div className="mt-8 rounded-2xl border border-black/10 bg-[#F6F6F5] p-8 text-center">
          <p className="font-heading text-base font-bold text-[#0B0B0B]">
            No matching questions found
          </p>
          <p className="mt-1 text-xs text-[#525252]">
            Try another keyword or contact our Kegalle desk directly on WhatsApp
            (+94 74 258 6690).
          </p>
        </div>
      ) : (
        <div className="mt-8 space-y-10">
          {filteredCategories.map((cat) => (
            <section key={cat.id} id={cat.id} aria-labelledby={`faq-${cat.id}`}>
              <h2
                id={`faq-${cat.id}`}
                className="font-heading text-xl font-extrabold text-[#0B0B0B] sm:text-2xl"
              >
                {cat.title}
              </h2>
              <p className="mt-1 text-xs text-[#525252] sm:text-sm">
                {cat.description}
              </p>
              <FaqAccordion items={cat.items} className="mt-4" />
            </section>
          ))}
        </div>
      )}
    </div>
  );
}
