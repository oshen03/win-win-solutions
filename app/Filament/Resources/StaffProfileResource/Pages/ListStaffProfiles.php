<?php

namespace App\Filament\Resources\StaffProfileResource\Pages;

use App\Filament\Resources\StaffProfileResource;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListStaffProfiles extends ListRecords
{
    protected static string $resource = StaffProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()->label('Add Staff Profile')];
    }

    public function getTabs(): array
    {
        return [
            'active' => Tab::make('Active')->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'Active')),
            'sales' => Tab::make('Sales & Field')->modifyQueryUsing(fn (Builder $query): Builder => $query->where('department', 'Real_Estate_Sales')),
            'site' => Tab::make('Site Operations')->modifyQueryUsing(fn (Builder $query): Builder => $query->whereIn('department', ['Site_Operations', 'Construction_Engineering'])),
            'on_leave' => Tab::make('On Leave')->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'On_Leave')),
            'inactive' => Tab::make('Resigned / Inactive')->modifyQueryUsing(fn (Builder $query): Builder => $query->whereIn('status', ['Resigned', 'Terminated', 'Suspended'])),
            'all' => Tab::make('All'),
        ];
    }
}
