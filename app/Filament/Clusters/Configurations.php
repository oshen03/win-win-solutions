<?php

namespace App\Filament\Clusters;

use Filament\Clusters\Cluster;

class Configurations extends Cluster
{
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'System & Lookups';

    protected static ?string $slug = 'configurations';

    protected static ?int $navigationSort = 2;
}
