<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaymentReceiptResource\Pages;
use App\Models\Customer;
use App\Models\PaymentReceipt;
use App\Models\ProjectReservation;
use App\Services\PaymentReceiptPdfService;
use App\Services\SystemSettingsService;
use App\Support\SriLankanPhone;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class PaymentReceiptResource extends Resource
{
    protected static ?string $model = PaymentReceipt::class;

    protected static ?string $slug = 'payment-receipts';

    protected static ?string $navigationGroup = 'Collect';

    protected static ?string $navigationIcon = 'heroicon-o-receipt-percent';

    protected static ?string $navigationLabel = 'Receipts';

    protected static ?string $modelLabel = 'Receipt';

    protected static ?string $pluralModelLabel = 'Receipts';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'receipt_no';

    /**
     * @return list<string>
     */
    public static function getGloballySearchableAttributes(): array
    {
        return ['receipt_no', 'payer_name', 'payer_nic', 'payer_phone', 'bank_reference'];
    }

    public static function getGlobalSearchResultTitle(Model $record): string
    {
        /** @var PaymentReceipt $record */
        return "{$record->receipt_no} — {$record->payer_name}";
    }

    /**
     * @return array<string, string>
     */
    public static function getGlobalSearchResultDetails(Model $record): array
    {
        /** @var PaymentReceipt $record */
        return array_filter([
            'Amount' => 'Rs. ' . number_format((float) $record->amount, 2),
            'Date' => $record->receipt_date?->format('d M Y'),
            'Method' => str_replace('_', ' ', (string) $record->payment_method),
        ]);
    }

    public static function form(Form $form): Form
    {
        $settings = app(SystemSettingsService::class);
        $bankAccounts = collect($settings->getArray('company_bank_accounts_json', []))
            ->mapWithKeys(function (array $row): array {
                $label = trim(($row['bank_name'] ?? 'Bank') . ' - ' . ($row['account_number'] ?? ''));

                return [$label => $label];
            })
            ->all();

        return $form
            ->schema([
                Forms\Components\Section::make('Receipt Allocation & Reference')
                    ->columns(3)
                    ->schema([
                        Forms\Components\TextInput::make('receipt_no')
                            ->label('Receipt No')
                            ->placeholder('Auto-generated (RCP-00001)')
                            ->disabledOn('create')
                            ->dehydrated(fn (?string $state): bool => filled($state)),
                        Forms\Components\DatePicker::make('receipt_date')
                            ->label('Receipt Date')
                            ->default(now())
                            ->required(),
                        Forms\Components\Select::make('receipt_type')
                            ->label('Receipt Type')
                            ->options(PaymentReceipt::RECEIPT_TYPES)
                            ->default('Reservation_Deposit')
                            ->required()
                            ->live(),
                        Forms\Components\Select::make('branch_id')
                            ->label('Branch')
                            ->relationship('branch', 'name')
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('project_reservation_id')
                            ->label('Linked Sales Reservation')
                            ->relationship('reservation', 'reservation_code')
                            ->getOptionLabelFromRecordUsing(fn (ProjectReservation $r): string => "{$r->reservation_code} — {$r->customer_name}")
                            ->searchable(['reservation_code', 'customer_name', 'customer_nic'])
                            ->preload()
                            ->live()
                            ->afterStateUpdated(function (Set $set, $state): void {
                                if ($state && $res = ProjectReservation::with('customer')->find($state)) {
                                    $set('project_id', $res->project_id);
                                    $set('customer_id', $res->customer_id);
                                    $set('payer_name', $res->customer_name);
                                    $set('payer_nic', $res->customer_nic);
                                    $set('payer_phone', $res->customer_phone);
                                }
                            }),
                        Forms\Components\Select::make('customer_id')
                            ->label('CRM Customer')
                            ->relationship('customer', 'full_name')
                            ->getOptionLabelFromRecordUsing(fn (Customer $c): string => "{$c->customer_code} — {$c->full_name}")
                            ->searchable(['customer_code', 'full_name', 'nic_or_passport'])
                            ->preload()
                            ->live()
                            ->afterStateUpdated(function (Set $set, $state): void {
                                if ($state && $cust = Customer::find($state)) {
                                    $set('payer_name', $cust->full_name);
                                    $set('payer_nic', $cust->nic_or_passport);
                                    $set('payer_phone', $cust->phone_primary);
                                }
                            }),
                        Forms\Components\Select::make('project_id')
                            ->label('Project')
                            ->relationship('project', 'name')
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('brokerage_commission_id')
                            ->label('Brokerage Commission (if applicable)')
                            ->relationship('brokerageCommission', 'id')
                            ->visible(fn (Get $get): bool => $get('receipt_type') === 'Brokerage_Commission'),
                    ]),

                Forms\Components\Section::make('Payer & Payment Details')
                    ->columns(3)
                    ->schema([
                        Forms\Components\TextInput::make('payer_name')
                            ->label('Payer Name')
                            ->required(),
                        Forms\Components\TextInput::make('payer_nic')
                            ->label('Payer NIC / Passport'),
                        Forms\Components\TextInput::make('payer_phone')
                            ->label('Payer Phone'),
                        Forms\Components\TextInput::make('amount')
                            ->label('Amount Received (LKR)')
                            ->numeric()
                            ->prefix('Rs.')
                            ->required(),
                        Forms\Components\Select::make('payment_method')
                            ->label('Payment Method')
                            ->options(PaymentReceipt::PAYMENT_METHODS)
                            ->default('Cash')
                            ->required()
                            ->live(),
                        Forms\Components\Select::make('bank_account_label')
                            ->label('Company Bank Account')
                            ->options($bankAccounts)
                            ->searchable()
                            ->visible(fn (Get $get): bool => in_array($get('payment_method'), ['Bank_Transfer', 'Cheque', 'Card'], true)),
                        Forms\Components\TextInput::make('bank_reference')
                            ->label('Bank Slip / Transfer Ref')
                            ->visible(fn (Get $get): bool => in_array($get('payment_method'), ['Bank_Transfer', 'Card'], true)),
                        Forms\Components\Textarea::make('notes')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Cheque / Post-Dated Cheque Details')
                    ->columns(4)
                    ->visible(fn (Get $get): bool => $get('payment_method') === 'Cheque')
                    ->schema([
                        Forms\Components\TextInput::make('cheque_no')
                            ->label('Cheque No')
                            ->required(fn (Get $get): bool => $get('payment_method') === 'Cheque'),
                        Forms\Components\TextInput::make('bank_name')
                            ->label('Drawn Bank Name')
                            ->required(fn (Get $get): bool => $get('payment_method') === 'Cheque'),
                        Forms\Components\TextInput::make('branch_name')
                            ->label('Drawn Branch'),
                        Forms\Components\DatePicker::make('cheque_date')
                            ->label('Cheque / PD Date')
                            ->default(now())
                            ->required(fn (Get $get): bool => $get('payment_method') === 'Cheque'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('receipt_no')
                    ->label('Receipt No')
                    ->searchable()
                    ->weight('bold')
                    ->sortable()
                    ->copyable(),
                Tables\Columns\TextColumn::make('receipt_date')
                    ->label('Date')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('payer_name')
                    ->label('Payer')
                    ->searchable(),
                Tables\Columns\TextColumn::make('payer_nic')
                    ->label('Payer NIC')
                    ->searchable()
                    ->copyable()
                    ->placeholder('—')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('payer_phone')
                    ->label('Payer Phone')
                    ->searchable()
                    ->copyable()
                    ->placeholder('—')
                    ->description(fn (PaymentReceipt $record) => SriLankanPhone::quickActionLinksHtml($record->payer_phone))
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('receipt_type')
                    ->label('Type')
                    ->formatStateUsing(fn (string $state): string => PaymentReceipt::RECEIPT_TYPES[$state] ?? $state)
                    ->badge(),
                Tables\Columns\TextColumn::make('payment_method')
                    ->label('Method')
                    ->formatStateUsing(fn (string $state): string => PaymentReceipt::PAYMENT_METHODS[$state] ?? $state),
                Tables\Columns\TextColumn::make('amount')
                    ->label('Amount')
                    ->money('LKR')
                    ->weight('bold')
                    ->sortable(),
                Tables\Columns\IconColumn::make('stamp_duty_applicable')
                    ->label('Rs.25 Stamp')
                    ->boolean(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Posted' => 'success',
                        'Pending_Clearance' => 'warning',
                        'Reversed', 'Cancelled' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->defaultSort('id', 'desc')
            ->persistFiltersInSession()
            ->persistSearchInSession()
            ->filters([
                Tables\Filters\SelectFilter::make('receipt_type')
                    ->options(PaymentReceipt::RECEIPT_TYPES),
                Tables\Filters\SelectFilter::make('payment_method')
                    ->options(PaymentReceipt::PAYMENT_METHODS),
                Tables\Filters\SelectFilter::make('status')
                    ->options(PaymentReceipt::STATUSES),
            ])
            ->actions([
                Tables\Actions\Action::make('print_pdf')
                    ->label('Print Receipt PDF')
                    ->icon('heroicon-o-printer')
                    ->color('danger')
                    ->action(fn (PaymentReceipt $record) => PaymentReceiptPdfService::download($record)),
                Tables\Actions\ViewAction::make(),
            ]);
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPaymentReceipts::route('/'),
            'create' => Pages\CreatePaymentReceipt::route('/create'),
        ];
    }
}
