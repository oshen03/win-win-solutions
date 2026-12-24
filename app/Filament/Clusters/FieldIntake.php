<?php

namespace App\Filament\Clusters;

use Filament\Clusters\Cluster;

class FieldIntake extends Cluster
{
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationGroup = 'Other Services';

    protected static ?string $navigationLabel = 'Field Forms';

    protected static ?int $navigationSort = 7;
}
