<?php

namespace App\Services;

use App\Models\SystemSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SystemSettingsService
{
    public const CACHE_KEY = 'system_settings.all';

    /**
     * Load all settings keyed by setting key, cached forever until mutated.
     *
     * @return array<string, mixed>
     */
    public function all(): array
    {
        try {
            if (! Schema::hasTable('system_settings')) {
                return [];
            }

            return Cache::rememberForever(self::CACHE_KEY, static function (): array {
                return SystemSetting::query()
                    ->get()
                    ->mapWithKeys(static fn (SystemSetting $setting): array => [
                        $setting->key => $setting->getTypedValue(),
                    ])
                    ->all();
            });
        } catch (\Throwable) {
            return [];
        }
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $all = $this->all();

        if (! array_key_exists($key, $all) || $all[$key] === null || $all[$key] === '') {
            return $default;
        }

        return $all[$key];
    }

    public function getFloat(string $key, float $default = 0.0): float
    {
        $val = $this->get($key);

        return is_numeric($val) ? (float) $val : $default;
    }

    public function getInt(string $key, int $default = 0): int
    {
        $val = $this->get($key);

        return is_numeric($val) ? (int) $val : $default;
    }

    public function getBool(string $key, bool $default = false): bool
    {
        $val = $this->get($key);
        if ($val === null) {
            return $default;
        }

        return filter_var($val, FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * @param  array<mixed>  $default
     * @return array<mixed>
     */
    public function getArray(string $key, array $default = []): array
    {
        $val = $this->get($key);
        if (is_array($val)) {
            return $val;
        }

        if (is_string($val) && $val !== '') {
            $decoded = json_decode($val, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return $default;
    }

    public function set(string $key, mixed $value, ?string $group = null, ?string $type = null, ?string $label = null): SystemSetting
    {
        $existing = SystemSetting::where('key', $key)->first();

        $resolvedType = $type ?? $existing?->type ?? match (true) {
            is_bool($value) => 'boolean',
            is_int($value) => 'integer',
            is_float($value) => 'float',
            is_array($value) => 'json',
            default => 'string',
        };

        $storedValue = match ($resolvedType) {
            'boolean' => $value ? '1' : '0',
            'json' => is_string($value) ? $value : json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            default => $value === null ? null : (string) $value,
        };

        $setting = SystemSetting::updateOrCreate(
            ['key' => $key],
            [
                'group' => $group ?? $existing?->group ?? 'taxes_statutory',
                'type' => $resolvedType,
                'label' => $label ?? $existing?->label ?? str($key)->replace('_', ' ')->title()->toString(),
                'value' => $storedValue,
            ]
        );

        $this->clearCache();

        return $setting;
    }

    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Calculate Sri Lanka Stamp Duty using configurable slab limits & rates.
     * Default: 3% on first Rs. 100,000 + 4% on balance (e.g. Rs. 3,800,000 -> Rs. 151,000.00).
     */
    public function calculateSriLankaStampDuty(float $amount): float
    {
        if ($amount <= 0) {
            return 0.0;
        }

        $tier1Limit = max(0.0, $this->getFloat('stamp_duty_tier1_limit', 100000.0));
        $tier1Pct = max(0.0, $this->getFloat('stamp_duty_tier1_pct', 3.0));
        $tier2Pct = max(0.0, $this->getFloat('stamp_duty_tier2_pct', 4.0));

        $tier1Amount = min($amount, $tier1Limit);
        $tier2Amount = max(0.0, $amount - $tier1Limit);

        return round(($tier1Amount * ($tier1Pct / 100)) + ($tier2Amount * ($tier2Pct / 100)), 2);
    }
}
