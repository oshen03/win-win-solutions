<?php

namespace App\Filament\Clusters;

use Filament\Clusters\Cluster;

/**
 * Legacy cluster retained so any existing class references remain safe.
 * All Collect & Expense resources now sit directly in the main sidebar.
 */
class Accounts extends Cluster
{
    protected static ?string $navigationIcon = 'heroicon-o-calculator';

    protected static ?string $navigationGroup = 'Collect';

    protected static ?string $navigationLabel = 'Accounts';

    protected static ?string $slug = 'accounts';

    protected static ?int $navigationSort = 99;

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }
}
