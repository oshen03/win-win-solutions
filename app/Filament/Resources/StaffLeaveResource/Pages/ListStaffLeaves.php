<?php

namespace App\Filament\Resources\StaffLeaveResource\Pages;

use App\Filament\Resources\StaffLeaveResource;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListStaffLeaves extends ListRecords
{
    protected static string $resource = StaffLeaveResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()->label('Submit Leave Request')];
    }

    public function getTabs(): array
    {
        return [
            'pending' => Tab::make('Pending Approval')->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'Pending')),
            'approved' => Tab::make('Approved')->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'Approved')),
            'rejected' => Tab::make('Rejected')->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'Rejected')),
            'all' => Tab::make('All'),
        ];
    }
}
