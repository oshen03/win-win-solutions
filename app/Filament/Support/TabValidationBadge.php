<?php

namespace App\Filament\Support;

use Filament\Forms\Components\Tabs\Tab;

/**
 * Counts Livewire validation errors belonging to any field inside a Filament Form Tab
 * using $livewire->getErrorBag() (zero brittle JS DOM hacks).
 */
class TabValidationBadge
{
    public static function forTab(): \Closure
    {
        return static function (Tab $component, mixed $livewire): ?int {
            if (! is_object($livewire) || ! method_exists($livewire, 'getErrorBag')) {
                return null;
            }

            $errorBag = $livewire->getErrorBag();

            if ($errorBag->isEmpty()) {
                return null;
            }

            $errorKeys = array_keys($errorBag->messages());
            $fieldPaths = array_keys(
                $component->getChildComponentContainer()->getFlatFields(withHidden: true, withAbsolutePathKeys: true)
            );

            $count = 0;

            foreach ($errorKeys as $errorKey) {
                foreach ($fieldPaths as $fieldPath) {
                    if ($errorKey === $fieldPath || str_starts_with($errorKey, $fieldPath . '.')) {
                        $count++;
                        break;
                    }
                }
            }

            return $count > 0 ? $count : null;
        };
    }
}
