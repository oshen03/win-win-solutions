<?php

namespace App\Filament\Clusters;

use Filament\Clusters\Cluster;

class Accounts extends Cluster
{
    protected static ?string $navigationIcon = 'heroicon-o-calculator';

    protected static ?string $navigationGroup = 'Accounts & Cashier';

    protected static ?string $navigationLabel = 'Accounts';

    protected static ?string $slug = 'accounts';

    protected static ?int $navigationSort = 1;
}
