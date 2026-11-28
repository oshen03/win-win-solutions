<?php

namespace App\Filament\Resources\CustomerResource\RelationManagers;

use App\Models\CustomerLetter;
use App\Services\CustomerLetterPdfService;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class LettersRelationManager extends RelationManager
{
    protected static string $relationship = 'letters';

    protected static ?string $title = 'Customer Letters & Notices';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('reference_no')->label('Ref No')->weight('bold'),
                Tables\Columns\BadgeColumn::make('letter_type')
                    ->formatStateUsing(fn (?string $state): string => CustomerLetter::LETTER_TYPES[$state] ?? (string) $state),
                Tables\Columns\TextColumn::make('generated_at')->dateTime('d M Y'),
                Tables\Columns\TextColumn::make('printed_at')->dateTime('d M Y')->placeholder('Pending'),
            ])
            ->actions([
                Tables\Actions\Action::make('print')
                    ->label('Print PDF')
                    ->icon('heroicon-o-printer')
                    ->action(fn (CustomerLetter $record) => CustomerLetterPdfService::streamDownload($record)),
            ]);
    }
}
