<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectReservationResource\Pages;
use App\Models\Customer;
use App\Models\ProjectLot;
use App\Models\ProjectReservation;
use App\Models\User;
use App\Services\AgreementOfSalePdfService;
use App\Services\EasyPaymentCalculator;
use App\Services\ProjectReservationService;
use App\Services\ReservationPricingCalculator;
use App\Services\SystemSettingsService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProjectReservationResource extends Resource
{
    protected static ?string $model = ProjectReservation::class;

    protected static ?string $slug = 'project-reservations';

    protected static ?string $navigationIcon = 'heroicon-o-document-check';

    protected static ?string $navigationGroup = 'Sales & Settlements';

    protected static ?string $navigationLabel = 'Sales Reservations';

    protected static ?string $modelLabel = 'Sales Reservation';

    protected static ?string $pluralModelLabel = 'Sales Reservations & Settlements';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'reservation_code';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->salesContracts();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make(2)
                    ->schema([
                        // LEFT COLUMN: Asset Specs & Buyer Identity
                        Forms\Components\Group::make()
                            ->schema([
                                Forms\Components\Section::make('Asset Specifications & Buyer')
                                    ->columns(2)
                                    ->schema([
                                        Forms\Components\TextInput::make('reservation_code')
                                            ->label('Reservation Code')
                                            ->default(fn () => ProjectReservation::generateNextCode())
                                            ->required()
                                            ->unique(ignoreRecord: true),
                                        Forms\Components\Select::make('project_id')
                                            ->label('Project')
                                            ->relationship('project', 'name')
                                            ->searchable()
                                            ->preload()
                                            ->required()
                                            ->live()
                                            ->afterStateUpdated(function (Get $get, Set $set, $state): void {
                                                $currentLotId = $get('lot_id');
                                                if ($currentLotId) {
                                                    $lotProjectId = ProjectLot::where('id', $currentLotId)->value('project_id');
                                                    if ((int) $lotProjectId !== (int) $state) {
                                                        $set('lot_id', null);
                                                    }
                                                }

                                                if ($state && empty($get('reservation_code'))) {
                                                    $set('reservation_code', ProjectReservation::generateNextCode((int) $state));
                                                }
                                            }),
                                        Forms\Components\Select::make('lot_id')
                                            ->label('Subdivided Lot / Block')
                                            ->options(function (Get $get, ?ProjectReservation $record): array {
                                                $projectId = $get('project_id');
                                                if (! $projectId) {
                                                    return [];
                                                }

                                                return ProjectLot::query()
                                                    ->where('project_id', $projectId)
                                                    ->where(function (Builder $q) use ($record): void {
                                                        $q->where('status', 'Available');
                                                        if ($record?->lot_id) {
                                                            $q->orWhere('id', $record->lot_id);
                                                        }
                                                    })
                                                    ->orderBy('lot_number')
                                                    ->get()
                                                    ->mapWithKeys(fn (ProjectLot $lot): array => [
                                                        $lot->id => sprintf(
                                                            '%s (%.2f Pcs • Rs. %s/Pc)',
                                                            $lot->lot_number,
                                                            (float) ($lot->lot_extent ?: $lot->extent_pcs),
                                                            number_format((float) ($lot->perch_price ?: $lot->price_per_perch), 0)
                                                        ),
                                                    ])
                                                    ->all();
                                            })
                                            ->searchable()
                                            ->required()
                                            ->live()
                                            ->afterStateUpdated(function (Get $get, Set $set, $state): void {
                                                if (! $state) {
                                                    return;
                                                }
                                                $lot = ProjectLot::find($state);
                                                if (! $lot) {
                                                    return;
                                                }
                                                $extent = (float) ($lot->lot_extent ?: $lot->extent_pcs);
                                                $perchPrice = (float) ($lot->perch_price ?: $lot->price_per_perch);
                                                $set('land_extent', $extent);
                                                $set('perch_price', $perchPrice);
                                                self::recalculatePricing($get, $set);
                                            }),
                                        Forms\Components\Select::make('sales_division')
                                            ->label('Sales Division')
                                            ->options([
                                                'Kegalle' => 'Kegalle Division',
                                                'Kandy' => 'Kandy Division',
                                                'Kurunegala' => 'Kurunegala Division',
                                                'Colombo' => 'Colombo Head Office',
                                                'Digital' => 'Online / Digital Desk',
                                            ])
                                            ->default('Kegalle'),
                                        Forms\Components\Select::make('sales_officer_id')
                                            ->label('Sales Officer')
                                            ->relationship('salesOfficer', 'name')
                                            ->searchable()
                                            ->preload()
                                            ->columnSpanFull(),
                                    ]),

                                Forms\Components\Section::make('Customer Details')
                                    ->columns(2)
                                    ->schema([
                                        Forms\Components\Select::make('customer_id')
                                            ->label('Select Registered Customer (Optional)')
                                            ->relationship('customer', 'full_name')
                                            ->getOptionLabelFromRecordUsing(fn (Customer $record): string => "{$record->customer_code} — {$record->full_name} ({$record->nic_or_passport})")
                                            ->searchable(['customer_code', 'full_name', 'nic_or_passport', 'phone_primary'])
                                            ->preload()
                                            ->live()
                                            ->afterStateUpdated(function (Set $set, $state): void {
                                                if ($state && $customer = Customer::find($state)) {
                                                    $set('customer_name', $customer->full_name);
                                                    $set('customer_nic', $customer->nic_or_passport);
                                                    $set('customer_phone', $customer->phone_primary);
                                                    $set('customer_email', $customer->email);
                                                    $set('customer_address', $customer->permanent_address);
                                                }
                                            })
                                            ->createOptionForm([
                                                Forms\Components\Select::make('title')
                                                    ->options(Customer::TITLES)
                                                    ->default('Mr')
                                                    ->required(),
                                                Forms\Components\TextInput::make('full_name')
                                                    ->label('Full Name')
                                                    ->required(),
                                                Forms\Components\TextInput::make('nic_or_passport')
                                                    ->label('NIC / Passport')
                                                    ->required()
                                                    ->unique('customers', 'nic_or_passport'),
                                                Forms\Components\TextInput::make('phone_primary')
                                                    ->label('Primary Phone')
                                                    ->tel()
                                                    ->required(),
                                                Forms\Components\TextInput::make('email')
                                                    ->email(),
                                                Forms\Components\Textarea::make('permanent_address')
                                                    ->label('Permanent Address')
                                                    ->required()
                                                    ->rows(2),
                                            ])
                                            ->columnSpanFull(),
                                        Forms\Components\TextInput::make('customer_name')
                                            ->label('Customer Full Name')
                                            ->required(),
                                        Forms\Components\TextInput::make('customer_nic')
                                            ->label('Customer NIC / Passport')
                                            ->required(),
                                        Forms\Components\TextInput::make('customer_phone')
                                            ->label('Contact Phone')
                                            ->tel()
                                            ->required(),
                                        Forms\Components\TextInput::make('customer_email')
                                            ->label('Email Address')
                                            ->email(),
                                        Forms\Components\Textarea::make('customer_address')
                                            ->label('Postal / Residential Address')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                    ]),

                                Forms\Components\Section::make('Lot Pricing, Taxes & Discounts')
                                    ->columns(3)
                                    ->schema([
                                        Forms\Components\TextInput::make('land_extent')
                                            ->label('Lot Extent (Pcs)')
                                            ->numeric()
                                            ->suffix('Pcs')
                                            ->required()
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(fn (Get $get, Set $set) => self::recalculatePricing($get, $set)),
                                        Forms\Components\TextInput::make('perch_price')
                                            ->label('Perch Price (Rs.)')
                                            ->numeric()
                                            ->prefix('Rs.')
                                            ->required()
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(fn (Get $get, Set $set) => self::recalculatePricing($get, $set)),
                                        Forms\Components\TextInput::make('la_tax_pct')
                                            ->label('LA Tax (%)')
                                            ->numeric()
                                            ->suffix('%')
                                            ->default(fn (): float => app(SystemSettingsService::class)->getFloat('local_authority_tax_pct', 1.0))
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(fn (Get $get, Set $set) => self::recalculatePricing($get, $set)),
                                        Forms\Components\TextInput::make('vat_pct')
                                            ->label('VAT (%)')
                                            ->numeric()
                                            ->suffix('%')
                                            ->default(fn (): float => app(SystemSettingsService::class)->getFloat('vat_rate_pct', 18.0))
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(fn (Get $get, Set $set) => self::recalculatePricing($get, $set)),
                                        Forms\Components\TextInput::make('other_tax')
                                            ->label('Other Taxes / Stamp (Rs.)')
                                            ->numeric()
                                            ->prefix('Rs.')
                                            ->default(0)
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(fn (Get $get, Set $set) => self::recalculatePricing($get, $set)),
                                        Forms\Components\TextInput::make('gross_selling_price')
                                            ->label('Gross Selling Price (Rs.)')
                                            ->numeric()
                                            ->prefix('Rs.')
                                            ->readOnly(),
                                        Forms\Components\TextInput::make('discount_amount')
                                            ->label('Discount Amount (Rs.)')
                                            ->numeric()
                                            ->prefix('Rs.')
                                            ->default(0)
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(fn (Get $get, Set $set) => self::recalculatePricing($get, $set)),
                                        Forms\Components\TextInput::make('discount_reason')
                                            ->label('Discount Reason')
                                            ->placeholder('e.g., Outright cash incentive'),
                                        Forms\Components\TextInput::make('net_selling_price')
                                            ->label('Net Selling Price (Rs.)')
                                            ->numeric()
                                            ->prefix('Rs.')
                                            ->readOnly(),
                                    ]),
                            ])
                            ->columnSpan(1),

                        // RIGHT COLUMN: Commercial Terms
                        Forms\Components\Group::make()
                            ->schema([
                                Forms\Components\Section::make('Commercial Settlement Terms')
                                    ->columns(2)
                                    ->schema([
                                        Forms\Components\Select::make('purchase_mode')
                                            ->label('Purchase Mode')
                                            ->options(ProjectReservation::PURCHASE_MODES)
                                            ->default('Outright')
                                            ->required()
                                            ->live()
                                            ->afterStateUpdated(function (Get $get, Set $set, $state): void {
                                                if ($state === 'Outright' && (float) $get('down_payment_pct') === 30.0) {
                                                    $set('down_payment_pct', 100);
                                                } elseif ($state === 'Easy_Payment' && (float) $get('down_payment_pct') === 100.0) {
                                                    $set('down_payment_pct', 30);
                                                }
                                                self::recalculatePricing($get, $set);
                                            }),
                                        Forms\Components\Select::make('status')
                                            ->label('Reservation Status')
                                            ->options(ProjectReservation::STATUSES)
                                            ->default('Confirmed')
                                            ->required(),
                                        Forms\Components\TextInput::make('down_payment_pct')
                                            ->label('Down Payment Level (%)')
                                            ->numeric()
                                            ->suffix('%')
                                            ->default(fn (): float => app(SystemSettingsService::class)->getFloat('default_down_payment_pct', 30.0))
                                            ->required()
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(fn (Get $get, Set $set) => self::recalculatePricing($get, $set)),
                                        Forms\Components\TextInput::make('non_refundable_deposit')
                                            ->label('Non-Refundable Advance Fee (Rs.)')
                                            ->numeric()
                                            ->prefix('Rs.')
                                            ->default(fn (): float => app(SystemSettingsService::class)->getFloat('default_non_refundable_deposit', 25000.0)),
                                        Forms\Components\TextInput::make('minimum_down_payment')
                                            ->label('Minimum Down Payment (Rs.)')
                                            ->numeric()
                                            ->prefix('Rs.')
                                            ->readOnly()
                                            ->helperText('Auto-calculated: Net Price × Down Payment %'),
                                        Forms\Components\TextInput::make('down_payment_paid')
                                            ->label('Down Payment Received (Rs.)')
                                            ->numeric()
                                            ->prefix('Rs.')
                                            ->default(0),
                                        Forms\Components\DatePicker::make('reservation_date')
                                            ->label('Reservation Date')
                                            ->default(now())
                                            ->required(),
                                        Forms\Components\DatePicker::make('down_payment_due_date')
                                            ->label('Down Payment Deadline')
                                            ->default(now()->addDays(14)),
                                        Forms\Components\DatePicker::make('full_payment_due_date')
                                            ->label('Settlement Target Date')
                                            ->default(now()->addDays(30)),
                                        Forms\Components\Textarea::make('remarks')
                                            ->label('Contract Notes / Special Conditions')
                                            ->rows(4)
                                            ->columnSpanFull(),
                                    ]),
                            ])
                            ->columnSpan(1),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('reservation_code')
                    ->label('Reservation Code')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->color('primary'),
                Tables\Columns\TextColumn::make('project.name')
                    ->label('Project')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('lot.lot_number')
                    ->label('Lot #')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('customer_name')
                    ->label('Customer Name')
                    ->searchable()
                    ->sortable()
                    ->description(fn (ProjectReservation $record): string => (string) ($record->customer_phone ?: $record->customer_nic ?: '')),
                Tables\Columns\TextColumn::make('reservation_date')
                    ->label('Reserve Date')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('minimum_down_payment')
                    ->label('Down Payment')
                    ->money('LKR')
                    ->description(fn (ProjectReservation $record): string => 'Paid: Rs. ' . number_format((float) $record->down_payment_paid, 0))
                    ->sortable(),
                Tables\Columns\TextColumn::make('net_selling_price')
                    ->label('Net Price')
                    ->money('LKR')
                    ->weight('bold')
                    ->sortable(),
                Tables\Columns\BadgeColumn::make('purchase_mode')
                    ->label('Purchase Type')
                    ->formatStateUsing(fn (?string $state): string => ProjectReservation::PURCHASE_MODES[$state] ?? (string) $state)
                    ->colors([
                        'success' => 'Outright',
                        'warning' => 'Easy_Payment',
                        'info' => 'Bank_Loan',
                    ]),
                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'warning' => 'Pending',
                        'info' => 'Confirmed',
                        'success' => 'Settled',
                        'danger' => 'Cancelled',
                        'gray' => 'Resold',
                    ]),
                Tables\Columns\TextColumn::make('discount_approval_status')
                    ->label('Discount Approval')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'Approved' => 'success',
                        'Pending' => 'warning',
                        'Rejected' => 'danger',
                        default => 'gray',
                    })
                    ->toggleable(),
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('project_id')
                    ->label('Project')
                    ->relationship('project', 'name'),
                Tables\Filters\SelectFilter::make('purchase_mode')
                    ->label('Purchase Mode')
                    ->options(ProjectReservation::PURCHASE_MODES),
                Tables\Filters\SelectFilter::make('status')
                    ->options(ProjectReservation::STATUSES),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\Action::make('approve_discount')
                        ->label('Approve Discount')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->visible(fn (ProjectReservation $record): bool => (float) $record->discount_amount > 0
                            && $record->discount_approval_status === 'Pending'
                            && (auth()->user()?->hasAnyRole(['Super Admin', 'Director', 'Branch Manager']) ?? false))
                        ->requiresConfirmation()
                        ->action(function (ProjectReservation $record): void {
                            app(ProjectReservationService::class)->approveDiscount($record, auth()->user());
                            Notification::make()->title("Discount Approved for {$record->reservation_code}")->success()->send();
                        }),
                    Tables\Actions\Action::make('reject_discount')
                        ->label('Reject Discount')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->visible(fn (ProjectReservation $record): bool => (float) $record->discount_amount > 0
                            && $record->discount_approval_status === 'Pending'
                            && (auth()->user()?->hasAnyRole(['Super Admin', 'Director', 'Branch Manager']) ?? false))
                        ->form([
                            Forms\Components\Textarea::make('reason')->label('Rejection Reason')->required(),
                        ])
                        ->action(function (ProjectReservation $record, array $data): void {
                            app(ProjectReservationService::class)->rejectDiscount($record, (string) $data['reason'], auth()->user());
                            Notification::make()->title("Discount Rejected for {$record->reservation_code}")->danger()->send();
                        }),
                    Tables\Actions\Action::make('agreement_pdf')
                        ->label('Download Agreement of Sale')
                        ->icon('heroicon-o-document-arrow-down')
                        ->color('info')
                        ->action(fn (ProjectReservation $record) => AgreementOfSalePdfService::download($record)),
                    Tables\Actions\Action::make('initialize_loan')
                        ->label('Init EP Loan')
                        ->icon('heroicon-o-banknotes')
                        ->color('warning')
                        ->visible(fn (ProjectReservation $record): bool => $record->purchase_mode === 'Easy_Payment' && ! $record->easyPaymentSchedule()->exists())
                        ->action(function (ProjectReservation $record): void {
                            $schedule = EasyPaymentCalculator::initializeLoanAccountForReservation($record);
                            Notification::make()
                                ->title('EP Loan Account Created')
                                ->body("Loan {$schedule->loan_number} initialized for {$record->customer_name}.")
                                ->success()
                                ->send();
                        }),
                    Tables\Actions\Action::make('cancel_refund')
                        ->label('Cancel & Refund')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->visible(fn (ProjectReservation $record): bool => ! in_array($record->status, ['Cancelled', 'Resold'], true))
                        ->form(fn (ProjectReservation $record): array => [
                            Forms\Components\TextInput::make('non_refundable_forfeited')
                                ->label('Non-Refundable Deposit Forfeited (LKR)')
                                ->numeric()
                                ->default((float) $record->non_refundable_deposit)
                                ->required(),
                            Forms\Components\TextInput::make('admin_fee_deducted')
                                ->label('Administrative Fee Deducted (LKR)')
                                ->numeric()
                                ->default(0)
                                ->required(),
                            Forms\Components\Textarea::make('reason')
                                ->label('Cancellation Reason')
                                ->required(),
                        ])
                        ->action(function (ProjectReservation $record, array $data): void {
                            $c = app(ProjectReservationService::class)->cancelAndRefund(
                                $record,
                                (float) ($data['non_refundable_forfeited'] ?? 0),
                                (float) ($data['admin_fee_deducted'] ?? 0),
                                (string) $data['reason'],
                                auth()->user()
                            );
                            Notification::make()
                                ->title("Reservation {$record->reservation_code} Cancelled")
                                ->body('Net Refundable: Rs. ' . number_format((float) $c->net_refundable_or_transfer_amount, 2))
                                ->warning()
                                ->send();
                        }),
                    Tables\Actions\Action::make('resale_transfer')
                        ->label('Resale / Transfer Equity')
                        ->icon('heroicon-o-arrow-path')
                        ->color('primary')
                        ->visible(fn (ProjectReservation $record): bool => ! in_array($record->status, ['Cancelled', 'Resold'], true))
                        ->form([
                            Forms\Components\Select::make('new_customer_id')
                                ->label('New Buyer (CRM Customer)')
                                ->options(fn (): array => Customer::query()->get()->mapWithKeys(fn (Customer $c) => [$c->id => "{$c->customer_code} — {$c->full_name}"])->all())
                                ->searchable()
                                ->required(),
                            Forms\Components\TextInput::make('admin_fee_deducted')
                                ->label('Transfer / Admin Fee (LKR)')
                                ->numeric()
                                ->default(0)
                                ->required(),
                            Forms\Components\Select::make('new_purchase_mode')
                                ->label('New Purchase Mode')
                                ->options(ProjectReservation::PURCHASE_MODES)
                                ->default('Outright'),
                            Forms\Components\Textarea::make('reason')
                                ->label('Resale / Assignment Reason')
                                ->required(),
                        ])
                        ->action(function (ProjectReservation $record, array $data): void {
                            $newCustomer = Customer::findOrFail($data['new_customer_id']);
                            $resale = app(ProjectReservationService::class)->resaleTransfer(
                                $record,
                                $newCustomer,
                                (float) ($data['admin_fee_deducted'] ?? 0),
                                (string) $data['reason'],
                                auth()->user(),
                                $data['new_purchase_mode'] ?? null
                            );
                            Notification::make()
                                ->title("Equity Transferred to {$newCustomer->full_name}")
                                ->body("New Reservation {$resale->newReservation?->reservation_code} created & Resale Letter queued.")
                                ->success()
                                ->send();
                        }),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProjectReservations::route('/'),
            'create' => Pages\CreateProjectReservation::route('/create'),
            'edit' => Pages\EditProjectReservation::route('/{record}/edit'),
        ];
    }

    protected static function recalculatePricing(Get $get, Set $set): void
    {
        $calc = ReservationPricingCalculator::calculate(
            $get('land_extent'),
            $get('perch_price'),
            $get('la_tax_pct'),
            $get('vat_pct'),
            $get('other_tax'),
            $get('discount_amount'),
            $get('down_payment_pct')
        );

        $set('gross_selling_price', $calc['gross_selling_price']);
        $set('net_selling_price', $calc['net_selling_price']);
        $set('minimum_down_payment', $calc['minimum_down_payment']);
    }
}
