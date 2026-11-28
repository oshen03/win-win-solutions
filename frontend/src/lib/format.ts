export function formatLkr(
  amount: number | null | undefined,
  options?: { compact?: boolean },
): string {
  if (amount === null || amount === undefined || Number.isNaN(amount)) {
    return "Price on Request";
  }

  if (options?.compact) {
    if (amount >= 1_000_000_000) {
      return `Rs. ${(amount / 1_000_000_000).toFixed(2)}B`;
    }
    if (amount >= 1_000_000) {
      return `Rs. ${(amount / 1_000_000).toFixed(2)}M`;
    }
  }

  return `Rs. ${new Intl.NumberFormat("en-LK", {
    maximumFractionDigits: 0,
  }).format(amount)}`;
}

export function formatPerches(value: number | null | undefined): string {
  if (value === null || value === undefined || Number.isNaN(value)) {
    return "0 Pcs";
  }
  const formatted = new Intl.NumberFormat("en-LK", {
    maximumFractionDigits: 2,
  }).format(value);
  return `${formatted} Perches`;
}

export function formatPercent(value: number | null | undefined): string {
  if (value === null || value === undefined || Number.isNaN(value)) {
    return "0.00%";
  }
  return `${value.toFixed(2)}%`;
}

export function formatDate(value: string | null | undefined): string {
  if (!value) return "—";
  const parsed = new Date(value);
  if (Number.isNaN(parsed.getTime())) return value;
  return new Intl.DateTimeFormat("en-GB", {
    day: "2-digit",
    month: "short",
    year: "numeric",
  }).format(parsed);
}

export function safeImageUrl(
  url: string | null | undefined,
  fallback = "/img/Jubilee%20Building%20Kegalle.jpeg",
): string {
  if (!url || url.trim() === "") {
    return fallback;
  }
  return url;
}
