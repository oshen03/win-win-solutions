<?php

namespace App\Filament\Resources;

use App\Filament\Clusters\Configurations;
use App\Filament\Resources\ActivityLogResource\Pages;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Spatie\Activitylog\Models\Activity;

class ActivityLogResource extends Resource
{
    protected static ?string $model = Activity::class;

    protected static ?string $cluster = Configurations::class;

    protected static ?string $navigationIcon = 'heroicon-o-shield-check';

    protected static ?string $navigationLabel = 'Audit Log';

    protected static ?string $modelLabel = 'Audit Log Entry';

    protected static ?string $pluralModelLabel = 'Audit Log';

    protected static ?int $navigationSort = 99;

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole(['Super Admin', 'Director']) ?? false;
    }

    public static function canViewAny(): bool
    {
        return static::canAccess();
    }

    public static function canView(Model $record): bool
    {
        return static::canAccess();
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Timestamp')
                    ->dateTime('d M Y H:i:s')
                    ->sortable(),
                Tables\Columns\TextColumn::make('causer.name')
                    ->label('User')
                    ->default('System / CLI')
                    ->searchable(),
                Tables\Columns\TextColumn::make('event')
                    ->label('Action')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'created' => 'success',
                        'updated' => 'warning',
                        'deleted' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('subject_type')
                    ->label('Module / Model')
                    ->formatStateUsing(fn (?string $state): string => $state ? class_basename($state) : '—')
                    ->sortable(),
                Tables\Columns\TextColumn::make('subject_id')
                    ->label('Record #')
                    ->sortable(),
                Tables\Columns\TextColumn::make('description')
                    ->label('Summary')
                    ->limit(60)
                    ->searchable(),
            ])
            ->defaultSort('id', 'desc')
            ->persistFiltersInSession()
            ->persistSearchInSession()
            ->filters([
                Tables\Filters\SelectFilter::make('event')
                    ->options([
                        'created' => 'Created',
                        'updated' => 'Updated',
                        'deleted' => 'Deleted',
                    ]),
                Tables\Filters\SelectFilter::make('subject_type')
                    ->label('Model Type')
                    ->options(fn (): array => Activity::query()
                        ->whereNotNull('subject_type')
                        ->distinct()
                        ->pluck('subject_type')
                        ->mapWithKeys(fn (string $type): array => [$type => Str::headline(class_basename($type))])
                        ->all()),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Audit Metadata')
                    ->columns(4)
                    ->schema([
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('Recorded At')
                            ->dateTime('d M Y H:i:s'),
                        Infolists\Components\TextEntry::make('causer.name')
                            ->label('Actor')
                            ->default('System / CLI'),
                        Infolists\Components\TextEntry::make('event')
                            ->badge(),
                        Infolists\Components\TextEntry::make('subject_type')
                            ->label('Model & ID')
                            ->formatStateUsing(fn ($state, Activity $record): string => trim(class_basename((string) $state) . ' #' . ($record->subject_id ?? 'N/A'))),
                        Infolists\Components\TextEntry::make('description')
                            ->columnSpanFull(),
                    ]),
                Infolists\Components\Section::make('Field Diff (Old vs. New)')
                    ->columns(2)
                    ->schema([
                        Infolists\Components\KeyValueEntry::make('properties.old')
                            ->label('Previous Values')
                            ->state(fn (Activity $record): array => static::formatAttributeMap((array) ($record->properties['old'] ?? []))),
                        Infolists\Components\KeyValueEntry::make('properties.attributes')
                            ->label('New / Recorded Values')
                            ->state(fn (Activity $record): array => static::formatAttributeMap((array) ($record->properties['attributes'] ?? []))),
                    ]),
            ]);
    }

    /**
     * Normalize nested/boolean values to scalar strings for KeyValueEntry rendering.
     *
     * @param  array<string, mixed>  $values
     * @return array<string, string>
     */
    protected static function formatAttributeMap(array $values): array
    {
        $formatted = [];

        foreach ($values as $key => $value) {
            if (is_bool($value)) {
                $formatted[$key] = $value ? 'true' : 'false';
            } elseif (is_array($value) || is_object($value)) {
                $formatted[$key] = json_encode($value) ?: '[]';
            } elseif ($value === null) {
                $formatted[$key] = 'null';
            } else {
                $formatted[$key] = (string) $value;
            }
        }

        return $formatted;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListActivityLogs::route('/'),
        ];
    }
}
