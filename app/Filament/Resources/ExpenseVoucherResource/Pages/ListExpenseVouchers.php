<?php

namespace App\Filament\Resources\ExpenseVoucherResource\Pages;

use App\Filament\Resources\ExpenseVoucherResource;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListExpenseVouchers extends ListRecords
{
    protected static string $resource = ExpenseVoucherResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('New Expense Voucher'),
        ];
    }

    public function getTabs(): array
    {
        return [
            'pending' => Tab::make('Pending Approval')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'Pending_Approval')),
            'approved' => Tab::make('Approved')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'Approved')),
            'paid' => Tab::make('Paid')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'Paid')),
            'marketing' => Tab::make('Marketing Spend')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->whereNotNull('marketing_channel')),
            'all' => Tab::make('All'),
        ];
    }
}
