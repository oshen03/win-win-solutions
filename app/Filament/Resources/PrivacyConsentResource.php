<?php

namespace App\Filament\Resources;

use App\Filament\Clusters\Configurations;
use App\Filament\Resources\PrivacyConsentResource\Pages;
use App\Models\PrivacyConsent;
use App\Support\RoleAccess;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PrivacyConsentResource extends Resource
{
    protected static ?string $model = PrivacyConsent::class;

    protected static ?string $cluster = Configurations::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-check';

    protected static ?string $navigationLabel = 'Privacy Consents';

    protected static ?string $modelLabel = 'Privacy Consent';

    protected static ?string $pluralModelLabel = 'Privacy Consents';

    protected static ?int $navigationSort = 97;

    /**
     * @var list<string>
     */
    private const ALLOWED_ROLES = [
        'Super Admin',
        'Director',
        'Legal Officer',
    ];

    public static function canAccess(): bool
    {
        return RoleAccess::hasAny(auth()->user(), self::ALLOWED_ROLES);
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
                Tables\Columns\TextColumn::make('consented_at')
                    ->label('Consented At')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('form_source')
                    ->label('Form Source')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'property_inquiry' => 'Property Inquiry',
                        'lot_reservation' => 'Lot Reservation',
                        'seller_submission' => 'Seller Submission',
                        'service_quote' => 'Service Quote',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'property_inquiry' => 'info',
                        'lot_reservation' => 'warning',
                        'seller_submission' => 'primary',
                        'service_quote' => 'success',
                        default => 'gray',
                    })
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('full_name')
                    ->label('Name')
                    ->default('—')
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone')
                    ->label('Phone')
                    ->default('—')
                    ->searchable()
                    ->copyable(fn (PrivacyConsent $record): bool => filled($record->phone)),
                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->default('—')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\IconColumn::make('privacy_acknowledged')
                    ->label('Ack.')
                    ->boolean()
                    ->sortable(),
                Tables\Columns\TextColumn::make('marketing_consent')
                    ->label('Marketing')
                    ->badge()
                    ->formatStateUsing(function (bool $state, PrivacyConsent $record): string {
                        if (! $state) {
                            return 'No';
                        }

                        return $record->withdrawn_at ? 'Withdrawn' : 'Opted In';
                    })
                    ->color(function (bool $state, PrivacyConsent $record): string {
                        if (! $state) {
                            return 'gray';
                        }

                        return $record->withdrawn_at ? 'danger' : 'success';
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('policy_version')
                    ->label('Version')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('withdrawn_at')
                    ->label('Withdrawn At')
                    ->dateTime('d M Y H:i')
                    ->placeholder('—')
                    ->sortable()
                    ->toggleable(),
            ])
            ->defaultSort('id', 'desc')
            ->persistFiltersInSession()
            ->persistSearchInSession()
            ->filters([
                Tables\Filters\SelectFilter::make('form_source')
                    ->label('Form Source')
                    ->options([
                        'property_inquiry' => 'Property Inquiry',
                        'lot_reservation' => 'Lot Reservation',
                        'seller_submission' => 'Seller Submission',
                        'service_quote' => 'Service Quote',
                    ]),
                Tables\Filters\TernaryFilter::make('marketing_consent')
                    ->label('Marketing Consent')
                    ->trueLabel('Opted In (Any)')
                    ->falseLabel('Not Opted In'),
                Tables\Filters\Filter::make('active_marketing')
                    ->label('Active Marketing Only')
                    ->query(fn (Builder $query): Builder => $query
                        ->where('marketing_consent', true)
                        ->whereNull('withdrawn_at')),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\Action::make('withdraw_marketing')
                    ->label('Mark Marketing Withdrawn')
                    ->icon('heroicon-o-no-symbol')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Mark Marketing Consent Withdrawn')
                    ->modalDescription('This records the withdrawal timestamp under PDPA without deleting the audit entry. Proceed?')
                    ->visible(fn (PrivacyConsent $record): bool => static::canAccess() && $record->isMarketingActive())
                    ->action(function (PrivacyConsent $record): void {
                        $record->markMarketingWithdrawn();

                        Notification::make()
                            ->title('Marketing consent marked withdrawn')
                            ->success()
                            ->send();
                    }),
            ])
            ->bulkActions([]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Consent Record')
                    ->columns(3)
                    ->schema([
                        Infolists\Components\TextEntry::make('form_source')
                            ->label('Form Source')
                            ->badge(),
                        Infolists\Components\TextEntry::make('policy_version')
                            ->label('Policy Version'),
                        Infolists\Components\TextEntry::make('consented_at')
                            ->label('Consented At')
                            ->dateTime('d M Y H:i:s'),
                        Infolists\Components\TextEntry::make('full_name')
                            ->label('Full Name')
                            ->default('—'),
                        Infolists\Components\TextEntry::make('phone')
                            ->label('Phone')
                            ->default('—'),
                        Infolists\Components\TextEntry::make('email')
                            ->label('Email')
                            ->default('—'),
                        Infolists\Components\IconEntry::make('privacy_acknowledged')
                            ->label('Privacy Acknowledged')
                            ->boolean(),
                        Infolists\Components\IconEntry::make('marketing_consent')
                            ->label('Marketing Consent')
                            ->boolean(),
                        Infolists\Components\TextEntry::make('withdrawn_at')
                            ->label('Marketing Withdrawn At')
                            ->dateTime('d M Y H:i:s')
                            ->placeholder('Not withdrawn'),
                    ]),
                Infolists\Components\Section::make('Wording Snapshots (PDPA Schedule III)')
                    ->schema([
                        Infolists\Components\TextEntry::make('acknowledgment_text')
                            ->label('Acknowledgment Text Shown'),
                        Infolists\Components\TextEntry::make('marketing_text')
                            ->label('Marketing Consent Text Shown')
                            ->placeholder('Marketing consent was not granted.'),
                    ]),
                Infolists\Components\Section::make('Audit Metadata')
                    ->columns(3)
                    ->schema([
                        Infolists\Components\TextEntry::make('subject_type')
                            ->label('Linked Record')
                            ->formatStateUsing(fn ($state, PrivacyConsent $record): string => $state
                                ? trim(class_basename((string) $state) . ' #' . ($record->subject_id ?? 'N/A'))
                                : '—'),
                        Infolists\Components\TextEntry::make('ip_address')
                            ->label('IP Address')
                            ->default('—'),
                        Infolists\Components\TextEntry::make('user_agent')
                            ->label('User Agent')
                            ->default('—')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPrivacyConsents::route('/'),
        ];
    }
}
