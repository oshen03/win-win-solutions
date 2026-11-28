<?php

namespace App\Filament\Resources\ProjectCostCategoryResource\Pages;

use App\Filament\Resources\ProjectCostCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProjectCostCategory extends EditRecord
{
    protected static string $resource = ProjectCostCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
