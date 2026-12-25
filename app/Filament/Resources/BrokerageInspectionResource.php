<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BrokerageInspectionResource\Pages;
use App\Models\BrokerageInspection;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BrokerageInspectionResource extends Resource
{
    protected static ?string $model = BrokerageInspection::class;

    protected static ?string $navigationIcon = 'heroicon-o-eye';

    protected static ?string $navigationGroup = 'Other Services';

    protected static ?string $navigationLabel = 'Site Visits';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Site Inspection Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('property_id')
                            ->label('Property Listing')
                            ->relationship('property', 'title')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\Select::make('lead_id')
                            ->label('Prospective Client / Lead')
                            ->relationship('lead', 'customer_name')
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('agent_user_id')
                            ->label('Assigned Agent')
                            ->relationship('agent', 'name')
                            ->searchable()
                            ->preload()
                            ->default(fn () => auth()->id())
                            ->required(),
                        Forms\Components\DateTimePicker::make('inspection_date')
                            ->label('Inspection Date & Time')
                            ->default(now()->addDay()->setHour(10)->setMinute(0))
                            ->required(),
                        Forms\Components\Select::make('status')
                            ->label('Visit Status')
                            ->options([
                                'Scheduled' => 'Scheduled',
                                'Completed' => 'Completed',
                                'Cancelled' => 'Cancelled',
                                'No Show' => 'No Show / Rescheduled',
                            ])
                            ->default('Scheduled')
                            ->required(),
                        Forms\Components\Textarea::make('customer_feedback')
                            ->label('Customer Feedback & Next Steps')
                            ->rows(3)
                            ->columnSpanFull()
                            ->placeholder('Customer liked boundary demarcation, requesting deed copy check...'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('inspection_date')
                    ->label('Date & Time')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),
                Tables\Columns\TextColumn::make('property.title')
                    ->label('Property')
                    ->searchable()
                    ->limit(35),
                Tables\Columns\TextColumn::make('lead.customer_name')
                    ->label('Client')
                    ->searchable()
                    ->default('Walk-in Customer'),
                Tables\Columns\TextColumn::make('agent.name')
                    ->label('Agent')
                    ->sortable(),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'Scheduled',
                        'success' => 'Completed',
                        'danger' => 'Cancelled',
                        'secondary' => 'No Show',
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
            'index' => Pages\ListBrokerageInspections::route('/'),
            'create' => Pages\CreateBrokerageInspection::route('/create'),
            'edit' => Pages\EditBrokerageInspection::route('/{record}/edit'),
        ];
    }
}
