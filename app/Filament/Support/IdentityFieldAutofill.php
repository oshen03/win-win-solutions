<?php

namespace App\Filament\Support;

use App\Support\SriLankanIdentity;
use Filament\Forms\Get;
use Filament\Forms\Set;

/**
 * Reusable Filament callbacks & option helpers for identity fields.
 */
class IdentityFieldAutofill
{
    /**
     * Keep the "name with initials" field in sync with the full name, unless the user
     * has manually customised it.
     */
    public static function nameWithInitials(string $target = 'name_with_initials'): \Closure
    {
        return function (Get $get, Set $set, ?string $state, ?string $old) use ($target): void {
            $current = $get($target);

            if (blank($current) || $current === SriLankanIdentity::nameWithInitials($old)) {
                $set($target, SriLankanIdentity::nameWithInitials($state));
            }
        };
    }

    /**
     * Fill date of birth, gender, and (when empty) title from a valid Sri Lankan NIC.
     * Never overwrites an already-chosen title and never auto-selects "Mrs".
     */
    public static function fromNic(
        string $dobField = 'date_of_birth',
        ?string $genderField = 'gender',
        ?string $titleField = 'title',
        ?string $idTypeField = null,
    ): \Closure {
        return function (Get $get, Set $set, ?string $state) use ($dobField, $genderField, $titleField, $idTypeField): void {
            if ($idTypeField !== null && $get($idTypeField) === 'passport') {
                return;
            }

            $info = SriLankanIdentity::parseNic($state);

            if (! $info) {
                return;
            }

            $set($dobField, $info['date_of_birth']);

            if ($genderField !== null) {
                $set($genderField, $info['gender']);
            }

            if ($titleField !== null && blank($get($titleField))) {
                $suggestedTitle = SriLankanIdentity::suggestTitleFromGender($info['gender']);

                if ($suggestedTitle !== null) {
                    $set($titleField, $suggestedTitle);
                }
            }
        };
    }

    public static function nicHelperText(?string $state, ?string $idType = 'nic'): ?string
    {
        if ($idType === 'passport') {
            return 'Enter 6–15 letters and numbers (auto-trimmed & uppercased).';
        }

        if (blank($state)) {
            return null;
        }

        $info = SriLankanIdentity::parseNic($state);

        if (! $info) {
            return null;
        }

        return sprintf(
            '%s NIC • Born %s • %s',
            ucfirst($info['format']),
            date('d M Y', strtotime($info['date_of_birth'])),
            $info['gender'],
        );
    }

    /**
     * Preserve any unknown legacy string value stored in an existing DB row so
     * converting a free-text field to a Select never wipes legacy data or dirties the form.
     *
     * @param  array<string, string>  $standardOptions
     * @return array<string, string>
     */
    public static function optionsWithLegacy(array $standardOptions, ?string $currentValue): array
    {
        if (filled($currentValue) && ! array_key_exists($currentValue, $standardOptions)) {
            return [$currentValue => "{$currentValue} (Legacy)"] + $standardOptions;
        }

        return $standardOptions;
    }

    /**
     * Client-side Alpine attributes so Name with Initials updates instantaneously on every
     * keystroke with zero Livewire XHR roundtrips while typing (prevents eaten characters).
     *
     * @return array<string, string>
     */
    public static function nameWithInitialsAlpine(string $targetPath = 'data.name_with_initials'): array
    {
        $path = addslashes($targetPath);
        $formatter = "v => { const p = (v || '').trim().split(/[\\s.]+/).filter(Boolean); if (!p.length) return ''; const l = p.pop(); return [...p.map(w => w.charAt(0).toUpperCase() + '.'), l.charAt(0).toUpperCase() + l.slice(1)].join(' '); }";

        return [
            'x-init' => "\$el.dataset.lastAutoInitials = ({$formatter})(\$el.value)",
            'x-on:input' => "(() => { const f = {$formatter}; const cur = (\$wire.get('{$path}') || '').trim(); const prev = (\$el.dataset.lastAutoInitials || '').trim(); const next = f(\$el.value); if (cur === '' || cur === prev) { \$wire.set('{$path}', next, false); \$el.dataset.lastAutoInitials = next; } })()",
        ];
    }

    /**
     * Client-side Alpine attributes to decode Sri Lankan Old/New NIC instantly on input
     * without firing Livewire roundtrips mid-typing.
     *
     * @return array<string, string>
     */
    public static function nicAutofillAlpine(
        string $dobPath = 'data.date_of_birth',
        ?string $genderPath = 'data.gender',
        ?string $titlePath = 'data.title',
        ?string $idTypePath = null,
    ): array {
        $dob = addslashes($dobPath);
        $guardPassport = $idTypePath !== null
            ? "if (\$wire.get('" . addslashes($idTypePath) . "') === 'passport') return; "
            : '';
        $setGender = $genderPath !== null
            ? "\$wire.set('" . addslashes($genderPath) . "', g, false); "
            : '';
        $setTitle = $titlePath !== null
            ? "if (!(\$wire.get('" . addslashes($titlePath) . "') || '').trim()) { \$wire.set('" . addslashes($titlePath) . "', g === 'Female' ? 'Ms' : 'Mr', false); } "
            : '';

        return [
            'x-on:input' => "(() => { {$guardPassport}const s = (\$el.value || '').replace(/\\s+/g, '').toUpperCase(); let y, d; const o = s.match(/^(\\d{2})(\\d{3})\\d{4}[VX]\$/); const n = s.match(/^(\\d{4})(\\d{3})\\d{5}\$/); if (o) { y = 1900 + parseInt(o[1], 10); d = parseInt(o[2], 10); } else if (n) { y = parseInt(n[1], 10); d = parseInt(n[2], 10); } else return; let g = 'Male'; if (d > 500) { g = 'Female'; d -= 500; } if (d < 1 || d > 366 || y < 1900) return; const ref = new Date(Date.UTC(2000, 0, d)); const m = ref.getUTCMonth() + 1; const day = ref.getUTCDate(); const chk = new Date(Date.UTC(y, m - 1, day)); if (chk.getUTCFullYear() !== y || chk.getUTCMonth() + 1 !== m || chk.getUTCDate() !== day) return; const dob = String(y).padStart(4, '0') + '-' + String(m).padStart(2, '0') + '-' + String(day).padStart(2, '0'); \$wire.set('{$dob}', dob, false); {$setGender}{$setTitle}})()",
        ];
    }
}
