<?php

namespace App\Filament\Resources;

use App\Filament\Clusters\Configurations;
use App\Filament\Resources\ProjectCostCategoryResource\Pages;
use App\Filament\Resources\ProjectCostCategoryResource\RelationManagers\TemplateItemsRelationManager;
use App\Models\ProjectCostCategory;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProjectCostCategoryResource extends Resource
{
    protected static ?string $model = ProjectCostCategory::class;

    protected static ?string $cluster = Configurations::class;

    protected static ?string $navigationIcon = 'heroicon-o-list-bullet';

    protected static ?string $navigationLabel = 'Cost Categories & Templates';

    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Cost Category')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('code')->required()->unique(ignoreRecord: true),
                        Forms\Components\TextInput::make('name')->required(),
                        Forms\Components\Select::make('cost_group')
                            ->label('Cost Group')
                            ->options(ProjectCostCategory::COST_GROUPS)
                            ->default('development')
                            ->required(),
                        Forms\Components\TextInput::make('type')->default('development')->required(),
                        Forms\Components\TextInput::make('sort_order')->numeric()->integer()->default(0),
                        Forms\Components\Toggle::make('is_active')->default(true),
                        Forms\Components\Textarea::make('description')->rows(2)->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')->label('Code')->searchable()->sortable()->weight('bold')->color('primary')->copyable(),
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\BadgeColumn::make('cost_group')
                    ->label('Group')
                    ->formatStateUsing(fn (?string $state): string => ProjectCostCategory::COST_GROUPS[$state] ?? (string) $state),
                Tables\Columns\TextColumn::make('template_items_count')
                    ->counts('templateItems')
                    ->label('Template Items'),
                Tables\Columns\TextColumn::make('sort_order')->sortable(),
                Tables\Columns\IconColumn::make('is_active')->boolean(),
            ])
            ->defaultSort('sort_order', 'asc')
            ->persistFiltersInSession()
            ->persistSearchInSession()
            ->filters([
                Tables\Filters\SelectFilter::make('cost_group')->options(ProjectCostCategory::COST_GROUPS),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            TemplateItemsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProjectCostCategories::route('/'),
            'create' => Pages\CreateProjectCostCategory::route('/create'),
            'edit' => Pages\EditProjectCostCategory::route('/{record}/edit'),
        ];
    }
}
