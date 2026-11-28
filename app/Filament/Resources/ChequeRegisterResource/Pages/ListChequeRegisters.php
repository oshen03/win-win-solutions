<?php

namespace App\Filament\Resources\ChequeRegisterResource\Pages;

use App\Filament\Resources\ChequeRegisterResource;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListChequeRegisters extends ListRecords
{
    protected static string $resource = ChequeRegisterResource::class;

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All Cheques'),
            'due_soon' => Tab::make('Post-Dated Due Soon')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->whereIn('status', ['Received', 'Deposited'])
                    ->whereDate('cheque_date', '<=', now()->addDays(7))),
            'deposited' => Tab::make('Deposited')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'Deposited')),
            'cleared' => Tab::make('Cleared')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'Cleared')),
            'bounced' => Tab::make('Bounced')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'Bounced')),
        ];
    }
}
