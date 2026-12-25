<?php

namespace App\Filament\Resources;

use App\Filament\Clusters\Construction;
use App\Filament\Resources\RegulatoryApprovalResource\Pages;
use App\Models\Project;
use App\Models\RegulatoryApproval;
use App\Models\ServiceContract;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RegulatoryApprovalResource extends Resource
{
    protected static ?string $model = RegulatoryApproval::class;

    protected static ?string $cluster = Construction::class;

    protected static ?string $navigationIcon = 'heroicon-o-shield-check';

    protected static ?string $navigationLabel = 'Regulatory Approvals';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Entity & Authority')
                    ->columns(2)
                    ->schema([
                        Forms\Components\MorphToSelect::make('approvable')
                            ->label('Linked Project or Service Contract')
                            ->types([
                                Forms\Components\MorphToSelect\Type::make(Project::class)->titleAttribute('name'),
                                Forms\Components\MorphToSelect\Type::make(ServiceContract::class)->titleAttribute('contract_no'),
                            ])
                            ->searchable()
                            ->preload()
                            ->required()
                            ->columnSpanFull(),
                        Forms\Components\Select::make('approval_type')
                            ->options(RegulatoryApproval::APPROVAL_TYPES)
                            ->required(),
                        Forms\Components\Select::make('local_authority_id')
                            ->relationship('localAuthority', 'name')
                            ->searchable()
                            ->preload(),
                        Forms\Components\TextInput::make('authority_name'),
                        Forms\Components\TextInput::make('application_ref_no'),
                    ]),
                Forms\Components\Section::make('Dates, Fees & Status')
                    ->columns(3)
                    ->schema([
                        Forms\Components\DatePicker::make('submitted_date'),
                        Forms\Components\DatePicker::make('expected_clearance_date'),
                        Forms\Components\DatePicker::make('cleared_date'),
                        Forms\Components\DatePicker::make('expiry_date'),
                        Forms\Components\TextInput::make('fee_paid')->numeric()->prefix('Rs.')->default(0),
                        Forms\Components\Select::make('status')
                            ->options(RegulatoryApproval::STATUSES)
                            ->default('Not_Started')
                            ->required(),
                        Forms\Components\Select::make('assigned_officer_id')
                            ->relationship('assignedOfficer', 'name')
                            ->searchable()
                            ->preload(),
                        Forms\Components\FileUpload::make('document_path')
                            ->disk('public')
                            ->directory('regulatory-approvals'),
                        Forms\Components\Textarea::make('remarks')->rows(2)->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('approvable_type')
                    ->label('Module')
                    ->formatStateUsing(fn (?string $state): string => $state ? class_basename($state) : '—'),
                Tables\Columns\TextColumn::make('approvable_id')->label('Record #'),
                Tables\Columns\TextColumn::make('approval_type')
                    ->formatStateUsing(fn (?string $state): string => $state ? (RegulatoryApproval::APPROVAL_TYPES[$state] ?? $state) : '—')
                    ->badge(),
                Tables\Columns\TextColumn::make('authority_name')
                    ->default(fn (RegulatoryApproval $record): string => $record->localAuthority?->name ?? 'N/A'),
                Tables\Columns\TextColumn::make('application_ref_no')->label('Application Ref No')->placeholder('—')->copyable(),
                Tables\Columns\TextColumn::make('expected_clearance_date')->date('d M Y')->placeholder('—'),
                Tables\Columns\TextColumn::make('expiry_date')->date('d M Y')->placeholder('—'),
                Tables\Columns\TextColumn::make('status')->badge()->color(fn (?string $state): string => match ($state) {
                    'Approved' => 'success',
                    'Submitted' => 'info',
                    'Query_Raised' => 'warning',
                    'Rejected' => 'danger',
                    default => 'gray',
                }),
            ])
            ->defaultSort('id', 'desc')
            ->persistFiltersInSession()
            ->persistSearchInSession()
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRegulatoryApprovals::route('/'),
        ];
    }
}
