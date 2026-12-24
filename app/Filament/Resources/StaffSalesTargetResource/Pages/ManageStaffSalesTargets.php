<?php

namespace App\Filament\Resources\StaffSalesTargetResource\Pages;

use App\Filament\Resources\StaffSalesTargetResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageStaffSalesTargets extends ManageRecords
{
    protected static string $resource = StaffSalesTargetResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()->label('Assign Sales Target')];
    }
}
