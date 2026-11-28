<?php

namespace App\Filament\Clusters;

use Filament\Clusters\Cluster;

class FieldIntake extends Cluster
{
    protected static ?string $navigationIcon = 'heroicon-o-map-pin';

    protected static ?string $navigationLabel = 'Field Intake Hub';

    protected static ?int $navigationSort = 5;
}
