<?php

namespace App\Filament\Resources\StaffSalaryAdvanceResource\Pages;

use App\Filament\Resources\StaffSalaryAdvanceResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageStaffSalaryAdvances extends ManageRecords
{
    protected static string $resource = StaffSalaryAdvanceResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()->label('New Salary Advance')];
    }
}
