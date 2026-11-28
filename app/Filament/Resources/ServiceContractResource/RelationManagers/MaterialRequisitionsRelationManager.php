<?php

namespace App\Filament\Resources\ServiceContractResource\RelationManagers;

use App\Models\MaterialRequisition;
use App\Services\ConstructionCostingService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class MaterialRequisitionsRelationManager extends RelationManager
{
    protected static string $relationship = 'materialRequisitions';

    protected static ?string $title = 'Material Requisitions & GRN';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('supplier_name'),
                Forms\Components\DatePicker::make('required_date')->default(now()->addDays(2)),
                Forms\Components\Hidden::make('requested_by_id')->default(fn () => auth()->id()),
                Forms\Components\Repeater::make('items_json')
                    ->label('Requested Materials')
                    ->columns(4)
                    ->schema([
                        Forms\Components\TextInput::make('item_name')->required(),
                        Forms\Components\TextInput::make('unit')->default('Nos')->required(),
                        Forms\Components\TextInput::make('qty')->numeric()->default(1)->required(),
                        Forms\Components\TextInput::make('estimated_unit_cost')->numeric()->prefix('Rs.')->required(),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('requisition_no')->weight('bold'),
                Tables\Columns\TextColumn::make('supplier_name')->placeholder('Pending'),
                Tables\Columns\TextColumn::make('total_amount')->money('LKR'),
                Tables\Columns\TextColumn::make('status')->badge(),
                Tables\Columns\TextColumn::make('expenseVoucher.voucher_no')->label('Voucher')->placeholder('—'),
            ])
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([
                Tables\Actions\Action::make('approve_mrq')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('info')
                    ->visible(fn (MaterialRequisition $r): bool => $r->status === 'Requested')
                    ->action(fn (MaterialRequisition $r) => $r->update(['status' => 'Approved', 'approved_by_id' => auth()->id()])),
                Tables\Actions\Action::make('deliver_grn')
                    ->label('Mark Delivered GRN')
                    ->icon('heroicon-o-document-check')
                    ->color('success')
                    ->visible(fn (MaterialRequisition $r): bool => in_array($r->status, ['Requested', 'Approved', 'Ordered'], true))
                    ->requiresConfirmation()
                    ->action(function (MaterialRequisition $r): void {
                        $updated = app(ConstructionCostingService::class)->markMaterialDeliveredGrn($r, auth()->user());
                        Notification::make()
                            ->title("GRN Posted & Voucher {$updated->expenseVoucher?->voucher_no} Created")
                            ->success()
                            ->send();
                    }),
            ]);
    }
}
