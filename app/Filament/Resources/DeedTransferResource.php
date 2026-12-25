<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DeedTransferResource\Pages;
use App\Models\DeedTransfer;
use App\Models\ProjectLot;
use App\Models\ProjectReservation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ColumnGroup;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class DeedTransferResource extends Resource
{
    protected static ?string $model = DeedTransfer::class;

    protected static ?string $slug = 'deed-transfers';

    protected static ?string $navigationIcon = 'heroicon-o-scale';

    protected static ?string $navigationGroup = 'After Sale';

    protected static ?string $navigationLabel = 'Deeds & Handover';

    protected static ?string $modelLabel = 'Deed Transfer';

    protected static ?string $pluralModelLabel = 'Deeds & Handover';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'deed_no';

    /**
     * @return list<string>
     */
    public static function getGloballySearchableAttributes(): array
    {
        return ['deed_no', 'folio_reference', 'buyer_name', 'lot.lot_number', 'project.name'];
    }

    public static function getGlobalSearchEloquentQuery(): Builder
    {
        return parent::getGlobalSearchEloquentQuery()->with(['project', 'lot']);
    }

    /**
     * @return array<string, string>
     */
    public static function getGlobalSearchResultDetails(Model $record): array
    {
        /** @var DeedTransfer $record */
        return array_filter([
            'Buyer' => $record->buyer_name,
            'Project' => $record->project?->name,
            'Lot' => $record->lot?->lot_number,
        ]);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Basic & Lot Assignment')
                    ->columns(4)
                    ->schema([
                        Forms\Components\Select::make('project_id')
                            ->label('Project')
                            ->relationship('project', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live()
                            ->afterStateUpdated(fn (Set $set) => $set('lot_id', null)),
                        Forms\Components\Select::make('lot_id')
                            ->label('Lot Number')
                            ->options(function (Get $get): array {
                                $projectId = $get('project_id');
                                if (! $projectId) {
                                    return [];
                                }

                                return ProjectLot::where('project_id', $projectId)
                                    ->orderBy('lot_number')
                                    ->pluck('lot_number', 'id')
                                    ->all();
                            })
                            ->searchable()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (Set $set, $state): void {
                                if ($state) {
                                    $res = ProjectReservation::salesContracts()->where('lot_id', $state)->latest('id')->first();
                                    if ($res) {
                                        $set('reservation_id', $res->id);
                                        $set('received_by_name', $res->customer_name);
                                    }
                                }
                            }),
                        Forms\Components\Select::make('reservation_id')
                            ->label('Linked Reservation')
                            ->options(function (Get $get): array {
                                $query = ProjectReservation::salesContracts();
                                if ($get('project_id')) {
                                    $query->where('project_id', $get('project_id'));
                                }

                                return $query->get()
                                    ->mapWithKeys(fn (ProjectReservation $r): array => [
                                        $r->id => "{$r->reservation_code} — {$r->customer_name}",
                                    ])
                                    ->all();
                            })
                            ->searchable(),
                        Forms\Components\DatePicker::make('instruction_received_date')
                            ->label('Instruction Received Date')
                            ->default(now()),
                    ]),

                Forms\Components\Section::make('Stamp Duty Tracking')
                    ->columns(4)
                    ->schema([
                        Forms\Components\TextInput::make('stamp_payable_amount')
                            ->label('Stamp Payable Amount (Rs.)')
                            ->numeric()
                            ->prefix('Rs.')
                            ->default(0),
                        Forms\Components\TextInput::make('stamp_paid_amount')
                            ->label('Stamp Paid Amount (Rs.)')
                            ->numeric()
                            ->prefix('Rs.')
                            ->default(0),
                        Forms\Components\DatePicker::make('stamp_request_date')
                            ->label('Stamp Request Date'),
                        Forms\Components\DatePicker::make('stamp_paid_date')
                            ->label('Stamp Paid Date'),
                    ]),

                Forms\Components\Section::make('Deed Execution & Land Registry Folio')
                    ->columns(4)
                    ->schema([
                        Forms\Components\TextInput::make('assigned_lawyer')
                            ->label('Assigned Lawyer / Notary')
                            ->placeholder('e.g., AAL K. Perera'),
                        Forms\Components\TextInput::make('deed_no')
                            ->label('Deed No'),
                        Forms\Components\DatePicker::make('deed_date')
                            ->label('Deed Date'),
                        Forms\Components\TextInput::make('daybook_no')
                            ->label('Daybook No'),
                        Forms\Components\DatePicker::make('lr_submission_date')
                            ->label('LR Submission Date'),
                        Forms\Components\DatePicker::make('lr_registered_date')
                            ->label('LR Registered / Received Date'),
                        Forms\Components\TextInput::make('registered_folio_no')
                            ->label('Registered Folio No'),
                        Forms\Components\Select::make('registered_by_staff_id')
                            ->label('Registered By Staff')
                            ->relationship('registeredByStaff', 'name')
                            ->searchable()
                            ->preload(),
                    ]),

                Forms\Components\Section::make('Deed Issuance & Handover')
                    ->columns(4)
                    ->schema([
                        Forms\Components\Select::make('handover_method')
                            ->label('Handover Method')
                            ->options(DeedTransfer::HANDOVER_METHODS),
                        Forms\Components\DatePicker::make('handover_date')
                            ->label('Handover Date'),
                        Forms\Components\Select::make('issued_by_staff_id')
                            ->label('Issued By Staff')
                            ->relationship('issuedByStaff', 'name')
                            ->searchable()
                            ->preload(),
                        Forms\Components\TextInput::make('received_by_name')
                            ->label('Issued To / Received By'),
                        Forms\Components\Textarea::make('remarks')
                            ->label('Legal & Registry Remarks')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ColumnGroup::make('Basic', [
                    Tables\Columns\TextColumn::make('project.name')
                        ->label('Project')
                        ->searchable()
                        ->sortable(),
                    Tables\Columns\TextColumn::make('lot.lot_number')
                        ->label('Lot Number')
                        ->searchable()
                        ->weight('bold')
                        ->color('primary'),
                    Tables\Columns\TextColumn::make('instruction_received_date')
                        ->label('Instruction Date')
                        ->date('d M Y')
                        ->sortable(),
                ]),

                ColumnGroup::make('Stamp Duty', [
                    Tables\Columns\TextColumn::make('stamp_payable_amount')
                        ->label('Payable')
                        ->money('LKR'),
                    Tables\Columns\TextColumn::make('stamp_paid_amount')
                        ->label('Paid')
                        ->money('LKR'),
                    Tables\Columns\TextColumn::make('stamp_request_date')
                        ->label('Req. Date')
                        ->date('d M Y'),
                    Tables\Columns\TextColumn::make('stamp_paid_date')
                        ->label('Paid Date')
                        ->date('d M Y'),
                ]),

                ColumnGroup::make('Deed Details', [
                    Tables\Columns\TextColumn::make('assigned_lawyer')
                        ->label('Lawyer')
                        ->searchable(),
                    Tables\Columns\TextColumn::make('deed_no')
                        ->label('Deed No')
                        ->searchable()
                        ->weight('bold')
                        ->copyable(),
                    Tables\Columns\TextColumn::make('deed_date')
                        ->label('Deed Date')
                        ->date('d M Y'),
                    Tables\Columns\TextColumn::make('daybook_no')
                        ->label('Daybook No')
                        ->searchable()
                        ->copyable(),
                    Tables\Columns\TextColumn::make('lr_registered_date')
                        ->label('Received Date')
                        ->date('d M Y'),
                    Tables\Columns\TextColumn::make('registered_folio_no')
                        ->label('Folio No')
                        ->searchable()
                        ->copyable(),
                ]),

                ColumnGroup::make('Issuance', [
                    Tables\Columns\BadgeColumn::make('handover_method')
                        ->label('Method')
                        ->formatStateUsing(fn (?string $state): string => DeedTransfer::HANDOVER_METHODS[$state] ?? ($state ?: 'Pending'))
                        ->colors([
                            'success' => 'Hand_Delivery',
                            'info' => 'Registered_Post',
                            'warning' => 'Call_Collection',
                        ]),
                    Tables\Columns\TextColumn::make('handover_date')
                        ->label('Date')
                        ->date('d M Y'),
                    Tables\Columns\TextColumn::make('issuedByStaff.name')
                        ->label('Issued By'),
                    Tables\Columns\TextColumn::make('received_by_name')
                        ->label('Issued To'),
                    Tables\Columns\TextColumn::make('remarks')
                        ->label('Remarks')
                        ->limit(25),
                ]),
            ])
            ->defaultSort('id', 'desc')
            ->persistFiltersInSession()
            ->persistSearchInSession()
            ->emptyStateHeading('No deed transfers yet')
            ->emptyStateDescription('Once a sale is fully settled, click Start Deed Transfer on its Sale File to track stamp duty and registration.')
            ->filters([
                Tables\Filters\SelectFilter::make('project_id')
                    ->label('Project')
                    ->relationship('project', 'name')
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('handover_method')
                    ->label('Handover Method')
                    ->options(DeedTransfer::HANDOVER_METHODS),
            ])
            ->actions([
                Tables\Actions\Action::make('open_sale')
                    ->label('Sale File')
                    ->icon('heroicon-o-folder-open')
                    ->visible(fn (DeedTransfer $record): bool => (bool) $record->reservation_id && ProjectReservationResource::canViewAny())
                    ->url(fn (DeedTransfer $record): string => ProjectReservationResource::getUrl('view', ['record' => $record->reservation_id])),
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
            'index' => Pages\ListDeedTransfers::route('/'),
            'create' => Pages\CreateDeedTransfer::route('/create'),
            'edit' => Pages\EditDeedTransfer::route('/{record}/edit'),
        ];
    }
}
