<?php

namespace App\Filament\Resources;

use App\Filament\Clusters\HR;
use App\Filament\Resources\StaffLeaveResource\Pages;
use App\Models\StaffLeave;
use App\Services\PayrollService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class StaffLeaveResource extends Resource
{
    protected static ?string $model = StaffLeave::class;

    protected static ?string $cluster = HR::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Leave Management';

    protected static ?int $navigationSort = 2;

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole(['Super Admin', 'Director', 'Manager Accounts', 'Accounts Manager', 'Branch Manager']) ?? false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('staff_profile_id')
                    ->label('Employee')
                    ->relationship('staffProfile', 'full_name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\Select::make('leave_type')
                    ->label('Leave Type')
                    ->options(StaffLeave::LEAVE_TYPES)
                    ->default('Annual')
                    ->required(),
                Forms\Components\DatePicker::make('start_date')
                    ->label('Start Date')
                    ->required()
                    ->live(),
                Forms\Components\DatePicker::make('end_date')
                    ->label('End Date')
                    ->required()
                    ->minDate(fn (Get $get) => $get('start_date') ?: null)
                    ->afterOrEqual('start_date')
                    ->validationMessages([
                        'after_or_equal' => 'End date must be on or after the start date.',
                    ]),
                Forms\Components\TextInput::make('days_count')
                    ->label('Number of Days (supports 0.5 half-day)')
                    ->numeric()
                    ->step(0.5)
                    ->minValue(0.5)
                    ->default(1.0)
                    ->required(),
                Forms\Components\FileUpload::make('attachment_path')
                    ->label('Medical / Supporting Attachment')
                    ->disk('public')
                    ->directory('hr/leaves'),
                Forms\Components\Textarea::make('reason')
                    ->label('Reason')
                    ->placeholder('Brief reason for leave request')
                    ->required()
                    ->rows(2)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('staffProfile.full_name')->label('Employee')->searchable()->weight('bold'),
                Tables\Columns\TextColumn::make('leave_type')->badge(),
                Tables\Columns\TextColumn::make('start_date')->date('d M Y')->sortable(),
                Tables\Columns\TextColumn::make('end_date')->date('d M Y'),
                Tables\Columns\TextColumn::make('days_count')->label('Days'),
                Tables\Columns\TextColumn::make('status')->badge()->color(fn (string $state): string => match ($state) {
                    'Approved' => 'success',
                    'Pending' => 'warning',
                    'Rejected', 'Cancelled' => 'danger',
                    default => 'gray',
                }),
            ])
            ->defaultSort('id', 'desc')
            ->persistFiltersInSession()
            ->persistSearchInSession()
            ->actions([
                Tables\Actions\Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (StaffLeave $r): bool => $r->status === 'Pending')
                    ->requiresConfirmation()
                    ->action(function (StaffLeave $record): void {
                        if (in_array($record->leave_type, ['Annual', 'Casual', 'Medical'], true)) {
                            $balances = app(PayrollService::class)->getLeaveBalances($record->staffProfile, (int) $record->start_date->format('Y'));
                            $remaining = $balances[$record->leave_type]['remaining'] ?? 0.0;
                            if ((float) $record->days_count > $remaining) {
                                Notification::make()
                                    ->title("Insufficient {$record->leave_type} Leave Balance")
                                    ->body("Remaining balance is {$remaining} days (requested {$record->days_count} days). Switch type to No_Pay instead.")
                                    ->danger()
                                    ->send();

                                return;
                            }
                        }

                        $record->update([
                            'status' => 'Approved',
                            'approved_by_id' => auth()->id(),
                            'approved_at' => now(),
                            'rejection_reason' => null,
                        ]);

                        Notification::make()->title('Leave Approved')->success()->send();
                    }),
                Tables\Actions\Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (StaffLeave $r): bool => $r->status === 'Pending')
                    ->form([
                        Forms\Components\Textarea::make('rejection_reason')->required(),
                    ])
                    ->action(function (StaffLeave $record, array $data): void {
                        $record->update([
                            'status' => 'Rejected',
                            'approved_by_id' => auth()->id(),
                            'rejection_reason' => (string) $data['rejection_reason'],
                        ]);
                        Notification::make()->title('Leave Rejected')->danger()->send();
                    }),
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStaffLeaves::route('/'),
        ];
    }
}
