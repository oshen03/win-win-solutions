<?php

namespace App\Filament\Clusters;

use Filament\Clusters\Cluster;

class HR extends Cluster
{
    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationGroup = 'Team';

    protected static ?string $navigationLabel = 'Staff & Payroll';

    protected static ?int $navigationSort = 1;
}
