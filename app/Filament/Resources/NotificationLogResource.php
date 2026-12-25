<?php

namespace App\Filament\Resources;

use App\Filament\Clusters\Configurations;
use App\Filament\Resources\NotificationLogResource\Pages;
use App\Models\NotificationLog;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class NotificationLogResource extends Resource
{
    protected static ?string $model = NotificationLog::class;

    protected static ?string $cluster = Configurations::class;

    protected static ?string $navigationIcon = 'heroicon-o-envelope-open';

    protected static ?string $navigationLabel = 'Notification Logs';

    protected static ?int $navigationSort = 98;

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

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('created_at')->label('Queued At')->dateTime('d M Y H:i')->sortable(),
                Tables\Columns\TextColumn::make('channel')->badge()->color(fn (string $state): string => $state === 'sms' ? 'info' : 'primary'),
                Tables\Columns\TextColumn::make('event_type')->label('Event')->badge(),
                Tables\Columns\TextColumn::make('recipient_name')->placeholder('—')->searchable(),
                Tables\Columns\TextColumn::make('recipient_contact')->label('To')->searchable()->copyable(),
                Tables\Columns\TextColumn::make('message_body')->label('Message')->limit(50),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Sent' => 'success',
                        'Simulated' => 'info',
                        'Queued' => 'warning',
                        'Failed' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->defaultSort('id', 'desc')
            ->persistFiltersInSession()
            ->persistSearchInSession()
            ->filters([
                Tables\Filters\SelectFilter::make('channel')->options(NotificationLog::CHANNELS),
                Tables\Filters\SelectFilter::make('status')->options(NotificationLog::STATUSES),
                Tables\Filters\SelectFilter::make('event_type')->options([
                    'receipt_posted' => 'Receipt Posted',
                    'cheque_cleared' => 'Cheque Cleared',
                    'cheque_bounced' => 'Cheque Bounced',
                    'ep_reminder' => 'EP Reminder',
                    'web_inquiry' => 'Web Inquiry',
                    'seller_submission' => 'Seller Submission',
                    'service_quote' => 'Service Quote',
                    'milestone_invoice' => 'Milestone Invoice',
                ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Outbound Notification Payload')
                    ->columns(3)
                    ->schema([
                        Infolists\Components\TextEntry::make('channel')->badge(),
                        Infolists\Components\TextEntry::make('event_type')->badge(),
                        Infolists\Components\TextEntry::make('status')->badge(),
                        Infolists\Components\TextEntry::make('recipient_name'),
                        Infolists\Components\TextEntry::make('recipient_contact'),
                        Infolists\Components\TextEntry::make('sent_at')->dateTime('d M Y H:i:s'),
                        Infolists\Components\TextEntry::make('subject')->columnSpanFull(),
                        Infolists\Components\TextEntry::make('message_body')->columnSpanFull(),
                        Infolists\Components\TextEntry::make('provider_response')->columnSpanFull(),
                    ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNotificationLogs::route('/'),
        ];
    }
}
