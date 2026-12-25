<?php

namespace App\Filament\Resources;

use App\Filament\Clusters\Construction;
use App\Filament\Resources\QuotationResource\Pages;
use App\Models\BoqRateItem;
use App\Models\Customer;
use App\Models\Quotation;
use App\Services\QuotationPdfService;
use App\Services\QuotationService;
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
use Illuminate\Database\Eloquent\Model;

class QuotationResource extends Resource
{
    protected static ?string $model = Quotation::class;

    protected static ?string $cluster = Construction::class;

    protected static ?string $navigationIcon = 'heroicon-o-calculator';

    protected static ?string $navigationLabel = 'BOQ Quotations';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'quotation_no';

    /**
     * @return list<string>
     */
    public static function getGloballySearchableAttributes(): array
    {
        return ['quotation_no', 'title', 'site_location', 'customer.full_name', 'customer.customer_code'];
    }

    public static function getGlobalSearchEloquentQuery(): Builder
    {
        return parent::getGlobalSearchEloquentQuery()->with(['customer']);
    }

    public static function getGlobalSearchResultTitle(Model $record): string
    {
        /** @var Quotation $record */
        return "{$record->quotation_no} — {$record->title}";
    }

    /**
     * @return array<string, string>
     */
    public static function getGlobalSearchResultDetails(Model $record): array
    {
        /** @var Quotation $record */
        return array_filter([
            'Client' => $record->customer?->full_name,
            'Total' => 'Rs. ' . number_format((float) $record->grand_total, 2),
            'Status' => Quotation::STATUSES[$record->status] ?? $record->status,
        ]);
    }

    public static function form(Form $form): Form
    {
        $settings = app(SystemSettingsService::class);

        return $form
            ->schema([
                Forms\Components\Section::make('Client & Project Header')
                    ->columns(3)
                    ->schema([
                        Forms\Components\TextInput::make('quotation_no')
                            ->label('Quotation No')
                            ->placeholder('Auto-generated (QUO-00001)')
                            ->disabledOn('create')
                            ->dehydrated(fn (?string $state): bool => filled($state)),
                        Forms\Components\Select::make('customer_id')
                            ->label('CRM Customer')
                            ->relationship('customer', 'full_name')
                            ->getOptionLabelFromRecordUsing(fn (Customer $c): string => "{$c->customer_code} — {$c->full_name}")
                            ->searchable(['customer_code', 'full_name', 'nic_or_passport'])
                            ->preload()
                            ->required(),
                        Forms\Components\Select::make('vertical')
                            ->options(Quotation::VERTICALS)
                            ->default('Residential_Construction')
                            ->required(),
                        Forms\Components\TextInput::make('title')
                            ->label('Quotation / Scope Title')
                            ->required()
                            ->columnSpan(2),
                        Forms\Components\Select::make('branch_id')
                            ->relationship('branch', 'name')
                            ->searchable()
                            ->preload(),
                        Forms\Components\TextInput::make('site_location')
                            ->label('Site Location'),
                        Forms\Components\Select::make('site_district_id')
                            ->label('Site District')
                            ->relationship('district', 'name')
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('status')
                            ->options(Quotation::STATUSES)
                            ->default('Draft')
                            ->required(),
                        Forms\Components\DatePicker::make('quotation_date')
                            ->default(now())
                            ->required(),
                        Forms\Components\DatePicker::make('valid_until_date')
                            ->default(now()->addDays(30)),
                    ]),

                Forms\Components\Section::make('Multi-Section BOQ Line Items')
                    ->schema([
                        Forms\Components\Repeater::make('items')
                            ->relationship()
                            ->columns(6)
                            ->schema([
                                Forms\Components\Select::make('boq_rate_item_id')
                                    ->label('Rate Card Quick-Select')
                                    ->options(fn (): array => BoqRateItem::where('is_active', true)->get()->mapWithKeys(fn ($r) => [$r->id => "{$r->code} — {$r->name} (Rs. " . number_format((float) $r->default_unit_rate, 0) . "/{$r->unit})"])->all())
                                    ->searchable()
                                    ->live()
                                    ->afterStateUpdated(function (Set $set, Get $get, $state): void {
                                        if ($state && $rate = BoqRateItem::find($state)) {
                                            $set('section_name', BoqRateItem::CATEGORIES[$rate->category] ?? 'General Works');
                                            $set('description', $rate->name);
                                            $set('unit', $rate->unit);
                                            $set('unit_rate', (float) $rate->default_unit_rate);
                                            $qty = (float) ($get('quantity') ?: 1);
                                            $set('line_total', round($qty * (float) $rate->default_unit_rate, 2));
                                        }
                                    })
                                    ->columnSpan(3),
                                Forms\Components\TextInput::make('section_name')
                                    ->label('BOQ Section')
                                    ->default('Civil Construction')
                                    ->required()
                                    ->columnSpan(3),
                                Forms\Components\TextInput::make('description')
                                    ->required()
                                    ->columnSpan(2),
                                Forms\Components\Select::make('unit')
                                    ->options(BoqRateItem::UNITS)
                                    ->default('Nos')
                                    ->required(),
                                Forms\Components\TextInput::make('quantity')
                                    ->numeric()
                                    ->default(1)
                                    ->required()
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (Get $get, Set $set): void {
                                        $set('line_total', round((float) $get('quantity') * (float) $get('unit_rate'), 2));
                                    }),
                                Forms\Components\TextInput::make('unit_rate')
                                    ->label('Unit Rate (LKR)')
                                    ->numeric()
                                    ->required()
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (Get $get, Set $set): void {
                                        $set('line_total', round((float) $get('quantity') * (float) $get('unit_rate'), 2));
                                    }),
                                Forms\Components\TextInput::make('line_total')
                                    ->label('Line Total')
                                    ->numeric()
                                    ->readOnly(),
                            ])
                            ->live()
                            ->afterStateUpdated(fn (Get $get, Set $set) => static::recalculateSummary($get, $set)),
                    ]),

                Forms\Components\Section::make('Margin, SSCL (2.5%), VAT (18%) & Grand Total')
                    ->columns(4)
                    ->schema([
                        Forms\Components\TextInput::make('subtotal')->numeric()->prefix('Rs.')->readOnly()->default(0),
                        Forms\Components\TextInput::make('margin_pct')->numeric()->suffix('%')->default(15.0)->live(onBlur: true)
                            ->afterStateUpdated(fn (Get $get, Set $set) => static::recalculateSummary($get, $set)),
                        Forms\Components\TextInput::make('margin_amount')->numeric()->prefix('Rs.')->readOnly()->default(0),
                        Forms\Components\TextInput::make('discount_amount')->numeric()->prefix('Rs.')->default(0)->live(onBlur: true)
                            ->afterStateUpdated(fn (Get $get, Set $set) => static::recalculateSummary($get, $set)),
                        Forms\Components\Toggle::make('apply_sscl')->label('Apply SSCL')->default(true)->live()
                            ->afterStateUpdated(fn (Get $get, Set $set) => static::recalculateSummary($get, $set)),
                        Forms\Components\TextInput::make('sscl_pct')->numeric()->suffix('%')->default($settings->getFloat('sscl_rate_pct', 2.5))->live(onBlur: true)
                            ->afterStateUpdated(fn (Get $get, Set $set) => static::recalculateSummary($get, $set)),
                        Forms\Components\TextInput::make('sscl_amount')->numeric()->prefix('Rs.')->readOnly()->default(0),
                        Forms\Components\Placeholder::make('spacer')->label(''),
                        Forms\Components\Toggle::make('apply_vat')->label('Apply VAT')->default(true)->live()
                            ->afterStateUpdated(fn (Get $get, Set $set) => static::recalculateSummary($get, $set)),
                        Forms\Components\TextInput::make('vat_pct')->numeric()->suffix('%')->default($settings->getFloat('vat_rate_pct', 18.0))->live(onBlur: true)
                            ->afterStateUpdated(fn (Get $get, Set $set) => static::recalculateSummary($get, $set)),
                        Forms\Components\TextInput::make('vat_amount')->numeric()->prefix('Rs.')->readOnly()->default(0),
                        Forms\Components\TextInput::make('grand_total')->label('Grand Total (LKR)')->numeric()->prefix('Rs.')->readOnly()->default(0),
                        Forms\Components\Textarea::make('terms_and_conditions')->rows(2)->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('quotation_no')->label('Quotation No')->searchable()->weight('bold')->sortable()->copyable(),
                Tables\Columns\TextColumn::make('customer.full_name')->label('Client')->searchable(),
                Tables\Columns\TextColumn::make('vertical')->badge(),
                Tables\Columns\TextColumn::make('title')->limit(30)->searchable(),
                Tables\Columns\TextColumn::make('grand_total')->money('LKR')->weight('bold')->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Approved' => 'success',
                        'Converted' => 'info',
                        'Sent' => 'warning',
                        'Rejected' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->defaultSort('id', 'desc')
            ->persistFiltersInSession()
            ->persistSearchInSession()
            ->emptyStateHeading('No BOQ quotations yet')
            ->emptyStateDescription('Create a quotation from the BOQ Rate Library, send it to the client, and convert approved quotes to a Service Contract.')
            ->actions([
                Tables\Actions\Action::make('mark_sent')
                    ->label('Send to Client')
                    ->icon('heroicon-o-paper-airplane')
                    ->color('warning')
                    ->visible(fn (Quotation $record): bool => $record->status === 'Draft')
                    ->action(function (Quotation $record): void {
                        $record->update(['status' => 'Sent']);
                        Notification::make()->title("Quotation {$record->quotation_no} marked Sent")->success()->send();
                    }),
                Tables\Actions\Action::make('open_contract')
                    ->label('Open Contract')
                    ->icon('heroicon-o-folder-open')
                    ->color('primary')
                    ->visible(fn (Quotation $record): bool => $record->status === 'Converted' && $record->serviceContract()->exists())
                    ->url(fn (Quotation $record): string => ServiceContractResource::getUrl('view', ['record' => $record->serviceContract->id])),
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('download_pdf')
                    ->label('Download BOQ PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('danger')
                    ->action(fn (Quotation $record) => QuotationPdfService::download($record)),
                Tables\Actions\Action::make('convert_to_contract')
                    ->label('Convert to Contract')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Quotation $record): bool => $record->status !== 'Converted')
                    ->form([
                        Forms\Components\DatePicker::make('start_date')->default(now())->required(),
                        Forms\Components\DatePicker::make('expected_completion_date')->default(now()->addMonths(3))->required(),
                        Forms\Components\TextInput::make('retention_pct')->numeric()->default(5.0)->suffix('%')->required(),
                        Forms\Components\TextInput::make('mobilization_advance_pct')->numeric()->default(20.0)->suffix('%')->required(),
                    ])
                    ->action(function (Quotation $record, array $data): void {
                        $contract = app(QuotationService::class)->convertToContract($record, [], auth()->user(), $data);
                        Notification::make()
                            ->title("Contract {$contract->contract_no} Created")
                            ->body('Stage milestones initialized automatically.')
                            ->success()
                            ->send();
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListQuotations::route('/'),
            'create' => Pages\CreateQuotation::route('/create'),
            'edit' => Pages\EditQuotation::route('/{record}/edit'),
        ];
    }

    protected static function recalculateSummary(Get $get, Set $set): void
    {
        $items = $get('items') ?? [];
        $subtotal = 0.0;
        foreach ($items as $item) {
            $subtotal += round((float) ($item['quantity'] ?? 0) * (float) ($item['unit_rate'] ?? 0), 2);
        }
        $subtotal = round($subtotal, 2);
        $marginPct = (float) ($get('margin_pct') ?? 15.0);
        $marginAmt = round($subtotal * ($marginPct / 100), 2);
        $discount = max(0.0, (float) ($get('discount_amount') ?? 0));
        $base = max(0.0, round($subtotal + $marginAmt - $discount, 2));

        $ssclAmt = $get('apply_sscl') ? round($base * ((float) ($get('sscl_pct') ?? 2.5) / 100), 2) : 0.0;
        $vatAmt = $get('apply_vat') ? round(($base + $ssclAmt) * ((float) ($get('vat_pct') ?? 18.0) / 100), 2) : 0.0;
        $grand = round($base + $ssclAmt + $vatAmt, 2);

        $set('subtotal', $subtotal);
        $set('margin_amount', $marginAmt);
        $set('sscl_amount', $ssclAmt);
        $set('vat_amount', $vatAmt);
        $set('grand_total', $grand);
    }
}
