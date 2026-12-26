# SEO Phase 2 Readiness Notes — Sinhala (`/si/`) & Multilingual Expansion

Phase 1 intentionally ships complete, high-authority English (`en-LK`) SEO, AEO, and GEO architecture without half-translated routes. Below is the prepared roadmap for launching full Sinhala (`/si/`) landing pages and guides in Phase 2.

---

## 1. URL & Routing Architecture (Next.js 15 App Router)

- Keep English as the default root (`https://winwinsolutions.lk/...`) so all Phase 1 canonicals and backlinks remain permanent.
- Add dedicated Sinhala routes under `src/app/si/`:
  - `/si` (Homepage — *කෑගල්ල සහ ශ්‍රී ලංකාවේ ඉඩම් සහ නිවාස විකිණීමට*)
  - `/si/properties` and `/si/properties/[slug]`
  - `/si/locations/[slug]` (start with Kegalle District Tier 1: `kegalle`, `mawanella`, `warakapola`, `rambukkana`, `kotiyakumbura`, `uthuwankanda`, `ratnapura`, `sabaragamuwa`)
  - `/si/services/[slug]` (matching the 4 core pillars)
  - `/si/guides/[slug]` (human-reviewed Sinhala translations of the 15 buyer/legal/BOQ guides)
  - `/si/sell-your-land`, `/si/faq`, `/si/contact`, `/si/about`

---

## 2. `hreflang` & Canonical Linking

When a Sinhala counterpart is published (never add `hreflang` for unpublished stub pages):

```ts
alternates: {
  canonical: "https://winwinsolutions.lk/locations/kegalle",
  languages: {
    "en-LK": "https://winwinsolutions.lk/locations/kegalle",
    "si-LK": "https://winwinsolutions.lk/si/locations/kegalle",
    "x-default": "https://winwinsolutions.lk/locations/kegalle",
  },
}
```

And mirror `alternates.languages` inside `src/app/sitemap.ts` using Next.js `MetadataRoute.Sitemap` `alternates` entries.

---

## 3. Content & Data Separation

- Keep `src/lib/seo.ts` (`BUSINESS_IDENTITY`) as the shared single source of truth for NAP, Reg. No. `PV 00357665`, office hours, and verified phone numbers across all locales.
- Create parallel typed modules:
  - `src/data/locations.si.ts`
  - `src/data/guides.si.ts`
  - `src/data/faqs.si.ts`
- Ensure Sinhala copy is **human-reviewed** (not raw machine translation) using natural Sri Lankan legal & real estate terminology (*සින්නක්කර ඔප්පු*, *බිම් සවිය*, *පත් ඉරු පරීක්ෂාව*, *මිනින්දෝරු සැලැස්ම*, *පර්චස්*, *මුද්දර ගාස්තු*, *BOQ ඇස්තමේන්තු*).

---

## 4. Structured Data (`JSON-LD`) & AI Discovery (`llms.txt`)

- On `/si/*` pages, set `inLanguage: "si-LK"` on `WebPage`, `Article`, `FAQPage`, and `RealEstateListing` schemas, and `<html lang="si">` via a dedicated `src/app/si/layout.tsx` or locale-aware layout wrapper.
- Extend `src/app/llms.txt/route.ts` with a `## Sinhala Resources (/si/)` section once Phase 2 pages are live.

---

## 5. Laravel API Readiness (Optional Phase 2 Enhancement)

- Existing Laravel endpoints (`/api/v1/property-ads`, `/api/v1/properties`) remain 100% compatible.
- In Phase 2, optional `title_si` and `description_si` nullable columns can be added to `property_ads` / `brokerage_properties` (falling back to English when empty) with zero breaking changes to Phase 1 consumers.
