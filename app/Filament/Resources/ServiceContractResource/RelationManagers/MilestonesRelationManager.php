<?php

namespace App\Filament\Resources\ServiceContractResource\RelationManagers;

use App\Models\ContractMilestone;
use App\Models\PaymentReceipt;
use App\Services\CashierService;
use App\Services\ContractMilestoneInvoicePdfService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class MilestonesRelationManager extends RelationManager
{
    protected static string $relationship = 'milestones';

    protected static ?string $title = 'Stage-Wise Billing Milestones';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('stage_name')->required(),
                Forms\Components\TextInput::make('weight_pct')->numeric()->suffix('%')->required(),
                Forms\Components\TextInput::make('gross_amount')->numeric()->prefix('Rs.')->required(),
                Forms\Components\TextInput::make('retention_deducted')->numeric()->prefix('Rs.')->default(0),
                Forms\Components\TextInput::make('net_payable')->numeric()->prefix('Rs.')->required(),
                Forms\Components\DatePicker::make('due_date'),
                Forms\Components\TextInput::make('sort_order')->numeric()->default(1),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('stage_name')->weight('bold'),
                Tables\Columns\TextColumn::make('weight_pct')->suffix('%'),
                Tables\Columns\TextColumn::make('net_payable')->money('LKR'),
                Tables\Columns\TextColumn::make('paid_amount')->money('LKR')->color('success'),
                Tables\Columns\TextColumn::make('invoice_no')->placeholder('Not Invoiced'),
                Tables\Columns\TextColumn::make('status')->badge(),
            ])
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([
                Tables\Actions\Action::make('issue_invoice')
                    ->label('Issue Invoice PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('info')
                    ->action(fn (ContractMilestone $record) => ContractMilestoneInvoicePdfService::download($record)),
                Tables\Actions\Action::make('record_receipt')
                    ->label('Record Receipt')
                    ->icon('heroicon-o-banknotes')
                    ->color('success')
                    ->visible(fn (ContractMilestone $record): bool => $record->status !== 'Paid')
                    ->form(fn (ContractMilestone $record): array => [
                        Forms\Components\TextInput::make('amount')
                            ->numeric()
                            ->prefix('Rs.')
                            ->default(max(0, round((float) $record->net_payable - (float) $record->paid_amount, 2)))
                            ->required(),
                        Forms\Components\Select::make('payment_method')
                            ->options(PaymentReceipt::PAYMENT_METHODS)
                            ->default('Bank_Transfer')
                            ->required(),
                        Forms\Components\TextInput::make('bank_reference'),
                        Forms\Components\TextInput::make('cheque_no'),
                        Forms\Components\TextInput::make('bank_name'),
                        Forms\Components\DatePicker::make('cheque_date')->default(now()),
                    ])
                    ->action(function (ContractMilestone $record, array $data): void {
                        $receipt = app(CashierService::class)->recordReceipt(array_merge($data, [
                            'receipt_type' => 'Contract_Milestone',
                            'service_contract_id' => $record->service_contract_id,
                            'contract_milestone_id' => $record->id,
                            'received_by_id' => auth()->id(),
                        ]));
                        Notification::make()
                            ->title("Receipt {$receipt->receipt_no} Recorded")
                            ->success()
                            ->send();
                    }),
                Tables\Actions\EditAction::make(),
            ]);
    }
}
