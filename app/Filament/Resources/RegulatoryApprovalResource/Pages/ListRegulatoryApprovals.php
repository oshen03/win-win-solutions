<?php

namespace App\Filament\Resources\RegulatoryApprovalResource\Pages;

use App\Filament\Resources\RegulatoryApprovalResource;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListRegulatoryApprovals extends ListRecords
{
    protected static string $resource = RegulatoryApprovalResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()->label('Log Regulatory Approval')];
    }

    public function getTabs(): array
    {
        return [
            'pending' => Tab::make('Pending / Submitted')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->whereIn('status', ['Not_Started', 'Submitted'])),
            'query' => Tab::make('Query Raised')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'Query_Raised')),
            'approved' => Tab::make('Approved')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'Approved')),
            'expiring' => Tab::make('Expiring Soon')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->whereNotNull('expiry_date')
                    ->whereDate('expiry_date', '<=', now()->addDays(30))),
            'all' => Tab::make('All'),
        ];
    }
}
