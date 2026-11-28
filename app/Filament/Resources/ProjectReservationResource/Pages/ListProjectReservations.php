<?php

namespace App\Filament\Resources\ProjectReservationResource\Pages;

use App\Filament\Resources\ProjectReservationResource;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListProjectReservations extends ListRecords
{
    protected static string $resource = ProjectReservationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('New Sales Reservation'),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All Reservations'),
            'outright' => Tab::make('Outright Settlements')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('purchase_mode', 'Outright')),
            'easy_payment' => Tab::make('Easy Payment')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('purchase_mode', 'Easy_Payment')),
            'bank_loan' => Tab::make('Bank Loan')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('purchase_mode', 'Bank_Loan')),
            'settled' => Tab::make('Settled')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'Settled')),
        ];
    }
}
