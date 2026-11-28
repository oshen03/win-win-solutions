<?php

namespace App\Filament\Resources\ServiceContractResource\RelationManagers;

use App\Models\SubcontractorClaim;
use App\Services\ConstructionCostingService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class SubcontractorClaimsRelationManager extends RelationManager
{
    protected static string $relationship = 'subcontractorClaims';

    protected static ?string $title = 'Subcontractor Progress Claims';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('subcontractor_name')->required(),
                Forms\Components\TextInput::make('subcontractor_phone'),
                Forms\Components\DatePicker::make('claim_date')->default(now())->required(),
                Forms\Components\TextInput::make('claimed_amount')->numeric()->prefix('Rs.')->required(),
                Forms\Components\Textarea::make('work_description')->required()->rows(2)->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('claim_no')->weight('bold'),
                Tables\Columns\TextColumn::make('subcontractor_name'),
                Tables\Columns\TextColumn::make('claimed_amount')->money('LKR'),
                Tables\Columns\TextColumn::make('certified_amount')->money('LKR')->placeholder('—'),
                Tables\Columns\TextColumn::make('status')->badge(),
                Tables\Columns\TextColumn::make('expenseVoucher.voucher_no')->label('Voucher')->placeholder('—'),
            ])
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([
                Tables\Actions\Action::make('certify')
                    ->label('Certify & Create Voucher')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (SubcontractorClaim $r): bool => $r->status === 'Submitted')
                    ->form(fn (SubcontractorClaim $r): array => [
                        Forms\Components\TextInput::make('certified_amount')
                            ->numeric()
                            ->prefix('Rs.')
                            ->default((float) $r->claimed_amount)
                            ->required(),
                    ])
                    ->action(function (SubcontractorClaim $r, array $data): void {
                        $updated = app(ConstructionCostingService::class)->certifySubcontractorClaim($r, (float) $data['certified_amount'], auth()->user());
                        Notification::make()
                            ->title("Claim Certified & Voucher {$updated->expenseVoucher?->voucher_no} Created")
                            ->success()
                            ->send();
                    }),
            ]);
    }
}
