<?php

namespace App\Filament\Resources\ProjectReservationResource\RelationManagers;

use App\Models\PaymentReceipt;
use App\Services\PaymentReceiptPdfService;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class ReceiptsRelationManager extends RelationManager
{
    protected static string $relationship = 'paymentReceipts';

    protected static ?string $title = 'Payments & Receipts';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('receipt_no')
                    ->label('Receipt #')
                    ->weight('bold')
                    ->color('primary')
                    ->searchable(),
                Tables\Columns\TextColumn::make('receipt_date')
                    ->label('Date')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('receipt_type')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => PaymentReceipt::RECEIPT_TYPES[$state] ?? (string) $state),
                Tables\Columns\TextColumn::make('payment_method')
                    ->label('Method')
                    ->formatStateUsing(fn (?string $state): string => str_replace('_', ' ', (string) $state)),
                Tables\Columns\TextColumn::make('amount')
                    ->label('Amount')
                    ->money('LKR')
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'Posted' => 'success',
                        'Pending_Clearance' => 'warning',
                        'Reversed', 'Cancelled' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (?string $state): string => str_replace('_', ' ', (string) $state)),
            ])
            ->defaultSort('id', 'desc')
            ->actions([
                Tables\Actions\Action::make('print_pdf')
                    ->label('Print Receipt')
                    ->icon('heroicon-o-printer')
                    ->color('info')
                    ->action(fn (PaymentReceipt $record) => PaymentReceiptPdfService::download($record)),
            ]);
    }
}
