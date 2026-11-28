<?php

namespace App\Filament\RelationManagers;

use App\Models\RegulatoryApproval;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class ApprovalsRelationManager extends RelationManager
{
    protected static string $relationship = 'regulatoryApprovals';

    protected static ?string $title = 'Regulatory & Utility Approvals';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('approval_type')
                    ->options(RegulatoryApproval::APPROVAL_TYPES)
                    ->required(),
                Forms\Components\Select::make('local_authority_id')
                    ->label('Local Authority')
                    ->relationship('localAuthority', 'name')
                    ->searchable()
                    ->preload(),
                Forms\Components\TextInput::make('authority_name')
                    ->label('Authority / Department Name'),
                Forms\Components\TextInput::make('application_ref_no'),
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
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('approval_type')
                    ->formatStateUsing(fn (?string $state): string => $state ? (RegulatoryApproval::APPROVAL_TYPES[$state] ?? $state) : '—')
                    ->badge(),
                Tables\Columns\TextColumn::make('authority_name')
                    ->default(fn (RegulatoryApproval $record): string => $record->localAuthority?->name ?? 'N/A'),
                Tables\Columns\TextColumn::make('application_ref_no')->placeholder('—'),
                Tables\Columns\TextColumn::make('expected_clearance_date')->date('d M Y')->placeholder('—'),
                Tables\Columns\TextColumn::make('fee_paid')->money('LKR'),
                Tables\Columns\TextColumn::make('status')->badge()->color(fn (?string $state): string => match ($state) {
                    'Approved' => 'success',
                    'Submitted' => 'info',
                    'Query_Raised' => 'warning',
                    'Rejected' => 'danger',
                    default => 'gray',
                }),
            ])
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }
}
