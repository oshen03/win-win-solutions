<?php

namespace App\Filament\Clusters;

use Filament\Clusters\Cluster;

class Construction extends Cluster
{
    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?string $navigationGroup = 'Other Services';

    protected static ?string $navigationLabel = 'Construction';

    protected static ?int $navigationSort = 6;
}
