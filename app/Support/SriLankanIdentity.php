<?php

namespace App\Support;

use Carbon\CarbonImmutable;

/**
 * Helpers for Sri Lankan personal identity data:
 *  - "Name with initials" generation (Oshen Sathsara Hettiwana => O. S. Hettiwana)
 *  - NIC normalization, validation & decoding (DOB + gender + title suggestion)
 *  - Passport format detection & validation
 */
class SriLankanIdentity
{
    public const OLD_NIC_REGEX = '/^\d{9}[VX]$/';

    public const NEW_NIC_REGEX = '/^\d{12}$/';

    public const PASSPORT_REGEX = '/^[A-Z0-9]{6,15}$/';

    /**
     * Normalize an NIC or Passport number by stripping whitespace and uppercasing.
     */
    public static function normalizeId(?string $value): ?string
    {
        $normalized = strtoupper(preg_replace('/\s+/', '', trim((string) $value)) ?? '');

        return $normalized === '' ? null : $normalized;
    }

    /**
     * Check whether the value matches Sri Lankan old (9 digits + V/X) or new (12 digits) NIC regex.
     */
    public static function matchesNicFormat(?string $nic): bool
    {
        $normalized = self::normalizeId($nic);

        if ($normalized === null) {
            return false;
        }

        return (bool) (preg_match(self::OLD_NIC_REGEX, $normalized) || preg_match(self::NEW_NIC_REGEX, $normalized));
    }

    /**
     * Check whether the value is a valid Sri Lankan NIC (format + real calendar date).
     */
    public static function isValidNic(?string $nic): bool
    {
        return self::parseNic($nic) !== null;
    }

    /**
     * Check whether the value is a valid Passport number (6-15 alphanumeric chars, at least one digit).
     */
    public static function isValidPassport(?string $passport): bool
    {
        $normalized = self::normalizeId($passport);

        if ($normalized === null) {
            return false;
        }

        return (bool) (preg_match(self::PASSPORT_REGEX, $normalized) && preg_match('/\d/', $normalized));
    }

    /**
     * Infer whether an existing stored identifier is a Sri Lankan NIC or a Passport.
     * Defaults to 'nic' when empty or NIC-shaped.
     */
    public static function detectIdType(?string $value): string
    {
        $normalized = self::normalizeId($value);

        if ($normalized === null || self::matchesNicFormat($normalized)) {
            return 'nic';
        }

        return preg_match('/^[A-Z]/', $normalized) ? 'passport' : 'nic';
    }

    /**
     * Suggest a default title key from a decoded gender.
     * Male -> Mr, Female -> Ms (never auto-selects Mrs).
     */
    public static function suggestTitleFromGender(?string $gender): ?string
    {
        return match ($gender) {
            'Male' => 'Mr',
            'Female' => 'Ms',
            default => null,
        };
    }

    /**
     * Build the "name with initials" form. The last word is treated as the surname and
     * every preceding name is reduced to an initial.
     */
    public static function nameWithInitials(?string $fullName): ?string
    {
        $parts = preg_split('/[\s.]+/u', trim((string) $fullName), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        if ($parts === []) {
            return null;
        }

        $surname = array_pop($parts);
        $surname = mb_strtoupper(mb_substr($surname, 0, 1)) . mb_substr($surname, 1);

        $initials = array_map(
            fn (string $name): string => mb_strtoupper(mb_substr($name, 0, 1)) . '.',
            $parts,
        );

        return trim(implode(' ', [...$initials, $surname]));
    }

    /**
     * Decode a Sri Lankan NIC.
     *
     * Old format: YYDDDSSSC[V|X]  (9 digits + letter), year = 19YY
     * New format: YYYYDDDSSSSC    (12 digits)
     * DDD is the day of the year (+500 for females). The Department of Registration of
     * Persons counts every year as a leap year (Feb always has 29 days).
     *
     * @return array{date_of_birth: string, gender: string, format: string, year: int, month: int, day: int}|null
     */
    public static function parseNic(?string $nic): ?array
    {
        $nic = self::normalizeId($nic);

        if ($nic === null) {
            return null;
        }

        if (preg_match('/^(\d{2})(\d{3})\d{4}[VX]$/', $nic, $m)) {
            $format = 'old';
            $year = 1900 + (int) $m[1];
            $dayCode = (int) $m[2];
        } elseif (preg_match('/^(\d{4})(\d{3})\d{5}$/', $nic, $m)) {
            $format = 'new';
            $year = (int) $m[1];
            $dayCode = (int) $m[2];
        } else {
            return null;
        }

        $gender = 'Male';
        if ($dayCode > 500) {
            $gender = 'Female';
            $dayCode -= 500;
        }

        if ($dayCode < 1 || $dayCode > 366 || $year < 1900) {
            return null;
        }

        // Map the day number onto a leap-year calendar to get month/day.
        $reference = CarbonImmutable::create(2000, 1, 1)->addDays($dayCode - 1);
        $month = $reference->month;
        $day = $reference->day;

        if (! checkdate($month, $day, $year)) {
            // e.g. day 60 (Feb 29) in a non-leap year — not a real birth date.
            return null;
        }

        return [
            'date_of_birth' => sprintf('%04d-%02d-%02d', $year, $month, $day),
            'gender' => $gender,
            'format' => $format,
            'year' => $year,
            'month' => $month,
            'day' => $day,
        ];
    }
}
