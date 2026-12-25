<?php

namespace App\Rules;

use App\Support\SriLankanIdentity;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Validates Sri Lankan Old NIC (9 digits + V/X), New NIC (12 digits),
 * and optionally Passport numbers when ID type is Passport.
 */
class ValidSriLankanId implements ValidationRule
{
    public const MODE_NIC = 'nic';

    public const MODE_PASSPORT = 'passport';

    public const MODE_NIC_OR_PASSPORT = 'nic_or_passport';

    public function __construct(
        public readonly string $mode = self::MODE_NIC,
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value === null || trim((string) $value) === '') {
            return;
        }

        $normalized = SriLankanIdentity::normalizeId((string) $value);

        if ($normalized === null) {
            return;
        }

        if ($this->mode === self::MODE_PASSPORT) {
            if (! SriLankanIdentity::isValidPassport($normalized)) {
                $fail('Enter a valid passport number (6–15 letters and numbers, e.g. N1234567).');
            }

            return;
        }

        if ($this->mode === self::MODE_NIC_OR_PASSPORT && preg_match('/^[A-Z]/', $normalized)) {
            if (! SriLankanIdentity::isValidPassport($normalized)) {
                $fail('Enter a valid Sri Lankan NIC (e.g. 200012345678 or 851234567V) or passport number (e.g. N1234567).');
            }

            return;
        }

        if (! SriLankanIdentity::matchesNicFormat($normalized)) {
            $fail('Enter a valid Sri Lankan NIC: 12 digits (e.g. 200012345678) or 9 digits followed by V or X (e.g. 851234567V).');

            return;
        }

        if (! SriLankanIdentity::isValidNic($normalized)) {
            $fail('The NIC day-of-year digits do not represent a valid Sri Lankan birth date.');
        }
    }
}
