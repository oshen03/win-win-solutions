<?php

namespace App\Filament\Resources\ProjectReservationResource\RelationManagers;

use App\Models\CustomerLetter;
use App\Services\CustomerLetterPdfService;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class LettersRelationManager extends RelationManager
{
    protected static string $relationship = 'customerLetters';

    protected static ?string $title = 'Letters & Notices';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('reference_no')
                    ->label('Reference #')
                    ->weight('bold')
                    ->searchable(),
                Tables\Columns\TextColumn::make('letter_type')
                    ->label('Letter Type')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => str_replace('_', ' ', (string) $state)),
                Tables\Columns\TextColumn::make('generated_at')
                    ->label('Issued Date')
                    ->dateTime('d M Y'),
                Tables\Columns\TextColumn::make('issuedBy.name')
                    ->label('Issued By')
                    ->placeholder('System'),
            ])
            ->defaultSort('id', 'desc')
            ->actions([
                Tables\Actions\Action::make('print_pdf')
                    ->label('Print PDF')
                    ->icon('heroicon-o-printer')
                    ->color('info')
                    ->action(fn (CustomerLetter $record) => CustomerLetterPdfService::download($record)),
            ]);
    }
}
