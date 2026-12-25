<?php

namespace App\Filament\Resources;

use App\Filament\Clusters\Construction;
use App\Filament\RelationManagers\ApprovalsRelationManager;
use App\Filament\Resources\ServiceContractResource\Pages;
use App\Filament\Resources\ServiceContractResource\RelationManagers;
use App\Models\Customer;
use App\Models\ServiceContract;
use App\Services\ConstructionCostingService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ServiceContractResource extends Resource
{
    protected static ?string $model = ServiceContract::class;

    protected static ?string $cluster = Construction::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-check';

    protected static ?string $navigationLabel = 'Service Contracts';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'contract_no';

    /**
     * @return list<string>
     */
    public static function getGloballySearchableAttributes(): array
    {
        return ['contract_no', 'title', 'site_location', 'customer.full_name', 'customer.customer_code'];
    }

    public static function getGlobalSearchEloquentQuery(): Builder
    {
        return parent::getGlobalSearchEloquentQuery()->with(['customer']);
    }

    public static function getGlobalSearchResultTitle(Model $record): string
    {
        /** @var ServiceContract $record */
        return "{$record->contract_no} — {$record->title}";
    }

    /**
     * @return array<string, string>
     */
    public static function getGlobalSearchResultDetails(Model $record): array
    {
        /** @var ServiceContract $record */
        return array_filter([
            'Client' => $record->customer?->full_name,
            'Value' => 'Rs. ' . number_format((float) $record->contract_value, 2),
            'Status' => ServiceContract::STATUSES[$record->status] ?? $record->status,
        ]);
    }

    public static function getGlobalSearchResultUrl(Model $record): string
    {
        return static::getUrl('view', ['record' => $record]);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Contract & Assignment')
                    ->columns(3)
                    ->schema([
                        Forms\Components\TextInput::make('contract_no')
                            ->label('Contract / Job No')
                            ->placeholder('Auto-generated (JOB-00001)')
                            ->disabledOn('create')
                            ->dehydrated(fn (?string $state): bool => filled($state)),
                        Forms\Components\Select::make('customer_id')
                            ->label('Client (CRM Customer)')
                            ->relationship('customer', 'full_name')
                            ->getOptionLabelFromRecordUsing(fn (Customer $c): string => "{$c->customer_code} — {$c->full_name}")
                            ->searchable(['customer_code', 'full_name', 'nic_or_passport'])
                            ->preload()
                            ->required(),
                        Forms\Components\Select::make('vertical')
                            ->options(\App\Models\Quotation::VERTICALS)
                            ->default('Residential_Construction')
                            ->required(),
                        Forms\Components\TextInput::make('title')->required()->columnSpan(2),
                        Forms\Components\TextInput::make('site_location'),
                        Forms\Components\Select::make('branch_id')->relationship('branch', 'name')->searchable()->preload(),
                        Forms\Components\Select::make('site_engineer_id')->label('Site Engineer')->relationship('siteEngineer', 'name')->searchable()->preload(),
                        Forms\Components\Select::make('status')->options(ServiceContract::STATUSES)->default('Mobilizing')->required(),
                    ]),

                Forms\Components\Section::make('Contract Value, Retention & Timeline')
                    ->columns(4)
                    ->schema([
                        Forms\Components\TextInput::make('contract_value')->numeric()->prefix('Rs.')->required(),
                        Forms\Components\TextInput::make('retention_pct')->numeric()->suffix('%')->default(5.0)->required(),
                        Forms\Components\TextInput::make('mobilization_advance_pct')->numeric()->suffix('%')->default(20.0)->required(),
                        Forms\Components\TextInput::make('progress_pct')->numeric()->suffix('%')->default(0),
                        Forms\Components\DatePicker::make('start_date')->default(now()),
                        Forms\Components\DatePicker::make('expected_completion_date'),
                        Forms\Components\DatePicker::make('actual_completion_date'),
                    ]),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Contract Progress')
                    ->schema([
                        Infolists\Components\ViewEntry::make('stage_stepper')
                            ->hiddenLabel()
                            ->view('filament.infolists.contract-stage-stepper'),
                    ]),

                Infolists\Components\Section::make('Contract Value & Job Costing')
                    ->columns(4)
                    ->schema([
                        Infolists\Components\TextEntry::make('revised_value')
                            ->label('Revised Contract Value')
                            ->state(fn (ServiceContract $r): float => app(ConstructionCostingService::class)->summarizeContract($r)['revised_contract_value'])
                            ->money('LKR')
                            ->weight('bold'),
                        Infolists\Components\TextEntry::make('total_invoiced_live')
                            ->label('Total Invoiced')
                            ->state(fn (ServiceContract $r): float => app(ConstructionCostingService::class)->summarizeContract($r)['total_invoiced'])
                            ->money('LKR'),
                        Infolists\Components\TextEntry::make('total_collected_live')
                            ->label('Total Collected')
                            ->state(fn (ServiceContract $r): float => app(ConstructionCostingService::class)->summarizeContract($r)['total_collected'])
                            ->money('LKR')
                            ->color('success'),
                        Infolists\Components\TextEntry::make('job_costs')
                            ->label('Approved Job Costs')
                            ->state(fn (ServiceContract $r): float => app(ConstructionCostingService::class)->summarizeContract($r)['total_approved_job_costs'])
                            ->money('LKR')
                            ->color('warning'),
                        Infolists\Components\TextEntry::make('gross_profit')
                            ->label('Gross Job Profit')
                            ->state(fn (ServiceContract $r): float => app(ConstructionCostingService::class)->summarizeContract($r)['gross_job_profit'])
                            ->money('LKR')
                            ->weight('bold')
                            ->color('success'),
                        Infolists\Components\TextEntry::make('job_margin')
                            ->label('Job Margin (%)')
                            ->state(fn (ServiceContract $r): string => number_format(app(ConstructionCostingService::class)->summarizeContract($r)['job_margin_pct'], 2) . '%'),
                        Infolists\Components\TextEntry::make('retention_held')
                            ->label('Retention Deducted')
                            ->state(fn (ServiceContract $r): float => app(ConstructionCostingService::class)->summarizeContract($r)['retention_held'])
                            ->money('LKR'),
                        Infolists\Components\TextEntry::make('progress_pct')
                            ->label('Physical Progress')
                            ->suffix('%'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('contract_no')->label('Contract No')->searchable()->weight('bold')->sortable()->copyable(),
                Tables\Columns\TextColumn::make('customer.full_name')->label('Client')->searchable(),
                Tables\Columns\TextColumn::make('title')->limit(28)->searchable(),
                Tables\Columns\TextColumn::make('contract_value')->money('LKR')->sortable(),
                Tables\Columns\TextColumn::make('total_collected')->label('Collected')->money('LKR')->color('success'),
                Tables\Columns\TextColumn::make('progress_pct')->label('Progress')->suffix('%')->sortable(),
                Tables\Columns\TextColumn::make('status')->badge(),
            ])
            ->defaultSort('id', 'desc')
            ->persistFiltersInSession()
            ->persistSearchInSession()
            ->recordUrl(fn (ServiceContract $record): string => static::getUrl('view', ['record' => $record]))
            ->emptyStateHeading('No construction contracts yet')
            ->emptyStateDescription('Create a BOQ Quotation and convert it into a Service Contract to track milestones and job costing.')
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\MilestonesRelationManager::class,
            RelationManagers\VariationsRelationManager::class,
            RelationManagers\DailySiteLogsRelationManager::class,
            RelationManagers\MaterialRequisitionsRelationManager::class,
            RelationManagers\SubcontractorClaimsRelationManager::class,
            RelationManagers\SolarInstallationRelationManager::class,
            ApprovalsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListServiceContracts::route('/'),
            'create' => Pages\CreateServiceContract::route('/create'),
            'view' => Pages\ViewServiceContract::route('/{record}'),
            'edit' => Pages\EditServiceContract::route('/{record}/edit'),
        ];
    }
}
