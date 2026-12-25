<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BlockOutPlanResource\Pages;
use App\Models\BlockOutPlan;
use App\Models\Project;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BlockOutPlanResource extends Resource
{
    protected static ?string $model = BlockOutPlan::class;

    protected static ?string $slug = 'block-out-plans';

    protected static ?string $navigationIcon = 'heroicon-o-squares-plus';

    protected static ?string $navigationGroup = 'Projects';

    protected static ?string $navigationLabel = 'Block-Out Plans';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'plan_number';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Block-Out Plan Metadata')
                    ->columns(4)
                    ->schema([
                        Forms\Components\Select::make('project_id')
                            ->label('Land Development Project')
                            ->relationship('project', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (Set $set, $state): void {
                                if ($state && $project = Project::find($state)) {
                                    $set('salable_area_perch', (float) $project->saleable_perches);
                                    $set('common_area_perch', (float) $project->total_reservations_perches);
                                }
                            })
                            ->columnSpan(2),
                        Forms\Components\TextInput::make('plan_number')
                            ->label('Block-Out Plan No')
                            ->required()
                            ->placeholder('e.g., BOP-HED-2026-01'),
                        Forms\Components\Select::make('status')
                            ->label('Plan Status')
                            ->options([
                                'Draft' => 'Draft',
                                'Approved' => 'Approved',
                                'Active' => 'Active',
                            ])
                            ->default('Draft')
                            ->required(),
                        Forms\Components\TextInput::make('total_blocks')
                            ->label('Total Lots / Blocks')
                            ->numeric()
                            ->integer()
                            ->default(0)
                            ->required(),
                        Forms\Components\TextInput::make('finance_cost')
                            ->label('Finance / Development Cost (Rs.)')
                            ->numeric()
                            ->prefix('Rs.')
                            ->default(0),
                        Forms\Components\TextInput::make('drawn_by')
                            ->label('Drawn By (Licensed Surveyor)')
                            ->placeholder('e.g., T.B. Wijeratne'),
                        Forms\Components\DatePicker::make('drawn_date')
                            ->label('Drawn Date')
                            ->default(now()),
                        Forms\Components\FileUpload::make('plan_file_path')
                            ->label('Approved Block-Out Survey Plan (PDF / Image)')
                            ->disk('public')
                            ->directory('projects/block-out-plans')
                            ->acceptedFileTypes(['application/pdf', 'image/*'])
                            ->openable()
                            ->downloadable()
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Salable vs. Total Extent Reconciler')
                    ->columns(4)
                    ->schema([
                        Forms\Components\TextInput::make('salable_area_perch')
                            ->label('Salable Area (Perches)')
                            ->numeric()
                            ->suffix('Pcs')
                            ->default(0)
                            ->live(onBlur: true),
                        Forms\Components\TextInput::make('common_area_perch')
                            ->label('Common / Road Reserve (Perches)')
                            ->numeric()
                            ->suffix('Pcs')
                            ->default(0)
                            ->live(onBlur: true),
                        Forms\Components\Placeholder::make('reconciler_lots_sum')
                            ->label('Allocated Lots Sum')
                            ->content(function (Get $get): string {
                                $lots = $get('lots') ?? [];
                                $sum = 0.0;
                                foreach ($lots as $lot) {
                                    $sum += (float) ($lot['lot_extent'] ?? 0);
                                }

                                return number_format($sum, 2) . ' Pcs (' . count($lots) . ' lots)';
                            }),
                        Forms\Components\Placeholder::make('reconciler_balance')
                            ->label('Extent Variance / Balance')
                            ->content(function (Get $get): string {
                                $project = $get('project_id') ? Project::find($get('project_id')) : null;
                                $projectTotal = (float) ($project?->total_perches ?? 0);
                                $salable = (float) ($get('salable_area_perch') ?? 0);
                                $common = (float) ($get('common_area_perch') ?? 0);

                                $lots = $get('lots') ?? [];
                                $lotsSum = 0.0;
                                foreach ($lots as $lot) {
                                    $lotsSum += (float) ($lot['lot_extent'] ?? 0);
                                }

                                $lotBalance = round($salable - $lotsSum, 2);
                                $projectBalance = $projectTotal > 0 ? round($projectTotal - ($salable + $common), 2) : 0.0;

                                return sprintf(
                                    'Salable Balance: %s Pcs | Master Survey Diff: %s Pcs',
                                    number_format($lotBalance, 2),
                                    number_format($projectBalance, 2)
                                );
                            }),
                    ]),

                Forms\Components\Section::make('Lot Prices')
                    ->description('Define each subdivided block, extent in perches, perch price, and availability status. Total sale prices compute automatically.')
                    ->schema([
                        Forms\Components\Repeater::make('lots')
                            ->relationship('lots')
                            ->columns(6)
                            ->schema([
                                Forms\Components\TextInput::make('plan_sequence')
                                    ->label('Seq #')
                                    ->numeric()
                                    ->integer()
                                    ->default(1),
                                Forms\Components\TextInput::make('lot_number')
                                    ->label('Lot Number')
                                    ->placeholder('Lot 01')
                                    ->required(),
                                Forms\Components\TextInput::make('lot_extent')
                                    ->label('Extent (Pcs)')
                                    ->numeric()
                                    ->required()
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (Get $get, Set $set, $state): void {
                                        $extent = (float) ($state ?? 0);
                                        $price = (float) $get('perch_price');
                                        if ($extent > 0 && $price > 0) {
                                            $set('sale_price', round($extent * $price, 2));
                                        }
                                    }),
                                Forms\Components\TextInput::make('perch_price')
                                    ->label('Perch Price (Rs.)')
                                    ->numeric()
                                    ->prefix('Rs.')
                                    ->required()
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (Get $get, Set $set, $state): void {
                                        $price = (float) ($state ?? 0);
                                        $extent = (float) $get('lot_extent');
                                        if ($extent > 0 && $price > 0) {
                                            $set('sale_price', round($extent * $price, 2));
                                        }
                                    }),
                                Forms\Components\TextInput::make('sale_price')
                                    ->label('Sale Price (Rs.)')
                                    ->numeric()
                                    ->prefix('Rs.')
                                    ->required(),
                                Forms\Components\Select::make('status')
                                    ->label('Status (Auto)')
                                    ->options([
                                        'Available' => 'Available',
                                        'Reserved' => 'Reserved',
                                        'Sold' => 'Sold',
                                    ])
                                    ->default('Available')
                                    ->disabled()
                                    ->dehydrated(fn (string $operation): bool => $operation === 'create'),
                            ])
                            ->mutateRelationshipDataBeforeCreateUsing(function (array $data, Get $get): array {
                                $data['project_id'] = $get('project_id');
                                $data['extent_pcs'] = (float) ($data['lot_extent'] ?? 0);
                                $data['price_per_perch'] = (float) ($data['perch_price'] ?? 0);
                                $data['total_price'] = (float) ($data['sale_price'] ?? 0);

                                return $data;
                            })
                            ->mutateRelationshipDataBeforeSaveUsing(function (array $data, Get $get): array {
                                $data['project_id'] = $get('project_id');
                                $data['extent_pcs'] = (float) ($data['lot_extent'] ?? 0);
                                $data['price_per_perch'] = (float) ($data['perch_price'] ?? 0);
                                $data['total_price'] = (float) ($data['sale_price'] ?? 0);

                                return $data;
                            })
                            ->defaultItems(0)
                            ->live()
                            ->afterStateUpdated(function (Get $get, Set $set, ?array $state): void {
                                $set('total_blocks', count($state ?? []));
                            })
                            ->addActionLabel('Add Subdivided Lot'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('plan_number')
                    ->label('Plan No')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->color('primary')
                    ->copyable(),
                Tables\Columns\TextColumn::make('project.name')
                    ->label('Project')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_blocks')
                    ->label('Blocks')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('salable_area_perch')
                    ->label('Salable (Pcs)')
                    ->numeric(2)
                    ->suffix(' Pcs'),
                Tables\Columns\TextColumn::make('common_area_perch')
                    ->label('Common (Pcs)')
                    ->numeric(2)
                    ->suffix(' Pcs'),
                Tables\Columns\TextColumn::make('drawn_by')
                    ->label('Surveyor')
                    ->searchable(),
                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'secondary' => 'Draft',
                        'warning' => 'Approved',
                        'success' => 'Active',
                    ]),
            ])
            ->persistFiltersInSession()
            ->persistSearchInSession()
            ->filters([
                Tables\Filters\SelectFilter::make('project_id')
                    ->label('Project')
                    ->relationship('project', 'name'),
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'Draft' => 'Draft',
                        'Approved' => 'Approved',
                        'Active' => 'Active',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBlockOutPlans::route('/'),
            'create' => Pages\CreateBlockOutPlan::route('/create'),
            'edit' => Pages\EditBlockOutPlan::route('/{record}/edit'),
        ];
    }
}
