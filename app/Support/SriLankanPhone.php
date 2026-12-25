<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

/**
 * Normalizes Sri Lankan (and international) phone numbers for tel: and wa.me links.
 * Never produces malformed links such as https://wa.me/9407...
 */
class SriLankanPhone
{
    /**
     * Normalize a phone number to international digits without leading "+" (e.g. 94771234567).
     */
    public static function normalizeInternationalDigits(?string $phone): ?string
    {
        $raw = trim((string) $phone);

        if ($raw === '') {
            return null;
        }

        $hasExplicitIntlPrefix = str_starts_with($raw, '+') || str_starts_with($raw, '00');
        $digits = preg_replace('/\D+/', '', $raw) ?? '';

        if ($digits === '' || strlen($digits) < 7) {
            return null;
        }

        // Strip international dialing prefix "00"
        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        }

        // Fix common typo: 940XXXXXXXXX (e.g. +94 (0)77 123 4567 -> 94771234567)
        if (preg_match('/^940(\d{9})$/', $digits, $m)) {
            return '94' . $m[1];
        }

        // Already normalized Sri Lankan number: 94 + 9 digits
        if (preg_match('/^94([1-9]\d{8})$/', $digits, $m)) {
            return '94' . $m[1];
        }

        // Local Sri Lankan format: 0 + 9 digits (mobile 07x or landline 011/035/etc.)
        if (! $hasExplicitIntlPrefix && preg_match('/^0([1-9]\d{8})$/', $digits, $m)) {
            return '94' . $m[1];
        }

        // Local Sri Lankan 9 digits without leading zero (e.g. 77 123 4567)
        if (! $hasExplicitIntlPrefix && preg_match('/^([1-9]\d{8})$/', $digits, $m)) {
            return '94' . $m[1];
        }

        // Explicit non-Sri-Lankan international number (e.g. +44 7700 900123)
        if ($hasExplicitIntlPrefix && strlen($digits) >= 8 && strlen($digits) <= 15 && ! str_starts_with($digits, '940')) {
            return $digits;
        }

        return null;
    }

    public static function telUrl(?string $phone): ?string
    {
        $digits = self::normalizeInternationalDigits($phone);

        return $digits !== null ? 'tel:+' . $digits : null;
    }

    public static function whatsappUrl(?string $phone): ?string
    {
        $digits = self::normalizeInternationalDigits($phone);

        return $digits !== null ? 'https://wa.me/' . $digits : null;
    }

    /**
     * Render compact inline Call & WhatsApp links suitable for a Filament TextColumn description.
     */
    public static function quickActionLinksHtml(?string $callPhone, ?string $whatsappPhone = null): ?HtmlString
    {
        $tel = self::telUrl($callPhone);
        $wa = self::whatsappUrl(filled($whatsappPhone) ? $whatsappPhone : $callPhone);

        if ($tel === null && $wa === null) {
            return null;
        }

        $links = [];

        if ($tel !== null) {
            $links[] = sprintf(
                '<a href="%s" onclick="event.stopPropagation()" class="inline-flex items-center gap-1 text-xs font-medium text-primary-600 hover:underline dark:text-primary-400">Call</a>',
                e($tel),
            );
        }

        if ($wa !== null) {
            $links[] = sprintf(
                '<a href="%s" target="_blank" rel="noopener noreferrer" onclick="event.stopPropagation()" class="inline-flex items-center gap-1 text-xs font-medium text-success-600 hover:underline dark:text-success-400">WhatsApp</a>',
                e($wa),
            );
        }

        return new HtmlString(
            '<span class="inline-flex items-center gap-2">' . implode('<span class="text-gray-400">·</span>', $links) . '</span>'
        );
    }
}
