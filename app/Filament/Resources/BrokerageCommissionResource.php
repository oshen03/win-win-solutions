<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BrokerageCommissionResource\Pages;
use App\Filament\Resources\BrokerageCommissionResource\RelationManagers;
use App\Models\BrokerageCommission;
use App\Services\BrokerageCommissionService;
use App\Services\SystemSettingsService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BrokerageCommissionResource extends Resource
{
    protected static ?string $model = BrokerageCommission::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationGroup = 'Other Services';

    protected static ?string $navigationLabel = 'Commissions';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Brokering Deal & Commission Settlement')
                    ->columns(3)
                    ->schema([
                        Forms\Components\Select::make('property_id')
                            ->label('Closed Property')
                            ->relationship('property', 'title')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\Select::make('lead_id')
                            ->label('Client / Buyer')
                            ->relationship('lead', 'customer_name')
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('agent_user_id')
                            ->label('Closing Agent')
                            ->relationship('agent', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Forms\Components\TextInput::make('deal_value')
                            ->label('Total Executed Deal Value (Rs.)')
                            ->numeric()
                            ->prefix('Rs.')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Get $get, Set $set) => self::recalculateCommission($get, $set)),
                        Forms\Components\TextInput::make('commission_rate_pct')
                            ->label('Agreed Commission %')
                            ->numeric()
                            ->suffix('%')
                            ->default(fn (): float => app(SystemSettingsService::class)->getFloat('default_brokerage_fee_pct', 3.0))
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Get $get, Set $set) => self::recalculateCommission($get, $set)),
                        Forms\Components\TextInput::make('commission_amount')
                            ->label('Total Commission (Rs.)')
                            ->numeric()
                            ->prefix('Rs.')
                            ->readOnly(),

                        Forms\Components\TextInput::make('company_share')
                            ->label('WinWin Company Share (Rs.)')
                            ->numeric()
                            ->prefix('Rs.')
                            ->helperText('60% of total commission'),
                        Forms\Components\TextInput::make('agent_share')
                            ->label('Agent Commission Share (Rs.)')
                            ->numeric()
                            ->prefix('Rs.')
                            ->helperText('40% of total commission'),
                        Forms\Components\Select::make('status')
                            ->label('Payment Status')
                            ->options([
                                'Pending' => 'Pending Invoice',
                                'Invoiced' => 'Invoiced to Seller',
                                'Paid' => 'Settled & Paid',
                            ])
                            ->default('Pending')
                            ->required(),

                        Forms\Components\TextInput::make('invoice_number')
                            ->label('Invoice / Receipt #')
                            ->default(fn () => 'INV-COM-' . date('Y') . '-' . rand(1000, 9999)),
                        Forms\Components\DatePicker::make('paid_at')
                            ->label('Paid / Settled Date'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('invoice_number')
                    ->label('Invoice #')
                    ->searchable()
                    ->weight('bold')
                    ->copyable(),
                Tables\Columns\TextColumn::make('property.title')
                    ->label('Property')
                    ->searchable()
                    ->limit(30),
                Tables\Columns\TextColumn::make('agent.name')
                    ->label('Agent')
                    ->sortable(),
                Tables\Columns\TextColumn::make('deal_value')
                    ->label('Deal Value')
                    ->money('LKR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('commission_amount')
                    ->label('Commission')
                    ->money('LKR')
                    ->weight('bold')
                    ->color('success')
                    ->sortable(),
                Tables\Columns\TextColumn::make('company_share')
                    ->label('Company (60%)')
                    ->money('LKR'),
                Tables\Columns\TextColumn::make('agent_share')
                    ->label('Agent (40%)')
                    ->money('LKR'),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'Pending',
                        'info' => 'Invoiced',
                        'success' => 'Paid',
                    ]),
            ])
            ->persistFiltersInSession()
            ->persistSearchInSession()
            ->filters([
                Tables\Filters\SelectFilter::make('status'),
                Tables\Filters\SelectFilter::make('agent_user_id')
                    ->label('Agent')
                    ->relationship('agent', 'name'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('generate_splits')
                    ->label('Generate Commission Splits')
                    ->icon('heroicon-o-calculator')
                    ->color('primary')
                    ->requiresConfirmation()
                    ->action(function (BrokerageCommission $record): void {
                        app(BrokerageCommissionService::class)->generateCommissionSplits($record);
                        Notification::make()
                            ->title('100% Commission Splits Generated')
                            ->body("Splits generated for {$record->invoice_number} using configured System Settings percentages.")
                            ->success()
                            ->send();
                    }),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\PayoutSplitsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBrokerageCommissions::route('/'),
            'create' => Pages\CreateBrokerageCommission::route('/create'),
            'edit' => Pages\EditBrokerageCommission::route('/{record}/edit'),
        ];
    }

    protected static function recalculateCommission(Get $get, Set $set): void
    {
        $settings = app(SystemSettingsService::class);
        $val = (float) $get('deal_value');
        $rate = (float) ($get('commission_rate_pct') ?: $settings->getFloat('default_brokerage_fee_pct', 3.0));
        $totalComm = round($val * ($rate / 100), 2);
        $set('commission_amount', $totalComm);

        $companyPct = $settings->getFloat('commission_split_company_pct', 50.0);
        $companyShare = round($totalComm * ($companyPct / 100), 2);
        $agentShare = round($totalComm - $companyShare, 2);
        $set('company_share', $companyShare);
        $set('agent_share', $agentShare);
    }
}
