<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExpenseVoucherResource\Pages;
use App\Models\ExpenseVoucher;
use App\Models\ProjectCostItem;
use App\Services\ProjectFinancialCalculator;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ExpenseVoucherResource extends Resource
{
    protected static ?string $model = ExpenseVoucher::class;

    protected static ?string $slug = 'expense-vouchers';

    protected static ?string $navigationGroup = 'Expenses';

    protected static ?string $navigationIcon = 'heroicon-o-document-currency-dollar';

    protected static ?string $navigationLabel = 'Expense Vouchers';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Voucher Allocation')
                    ->columns(3)
                    ->schema([
                        Forms\Components\TextInput::make('voucher_no')
                            ->label('Voucher No')
                            ->placeholder('Auto-generated (EXP-00001)')
                            ->disabledOn('create')
                            ->dehydrated(fn (?string $state): bool => filled($state)),
                        Forms\Components\DatePicker::make('expense_date')
                            ->label('Expense Date')
                            ->default(now())
                            ->required(),
                        Forms\Components\Select::make('branch_id')
                            ->label('Branch')
                            ->relationship('branch', 'name')
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('project_id')
                            ->label('Project (for Feasibility Actuals)')
                            ->relationship('project', 'name')
                            ->searchable()
                            ->preload()
                            ->live(),
                        Forms\Components\Select::make('cost_category_id')
                            ->label('Cost Category')
                            ->relationship('costCategory', 'name')
                            ->searchable()
                            ->preload()
                            ->live(),
                        Forms\Components\Select::make('cost_item_id')
                            ->label('Specific Budget Line Item')
                            ->options(function (Get $get): array {
                                $projectId = $get('project_id');
                                $categoryId = $get('cost_category_id');
                                if (! $projectId) {
                                    return [];
                                }

                                return ProjectCostItem::query()
                                    ->where('project_id', $projectId)
                                    ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
                                    ->pluck('item_name', 'id')
                                    ->all();
                            })
                            ->searchable(),
                        Forms\Components\Select::make('brokerage_property_id')
                            ->label('Brokerage Property (Optional)')
                            ->relationship('brokerageProperty', 'title')
                            ->searchable(),
                        Forms\Components\Select::make('marketing_channel')
                            ->label('Marketing Channel (ROI Tracking)')
                            ->options(ExpenseVoucher::MARKETING_CHANNELS)
                            ->searchable(),
                    ]),

                Forms\Components\Section::make('Vendor, Payment & Proof')
                    ->columns(3)
                    ->schema([
                        Forms\Components\TextInput::make('vendor_name')
                            ->label('Vendor / Payee Name')
                            ->required(),
                        Forms\Components\TextInput::make('amount')
                            ->label('Amount (LKR)')
                            ->numeric()
                            ->prefix('Rs.')
                            ->required(),
                        Forms\Components\Select::make('payment_method')
                            ->options(ExpenseVoucher::PAYMENT_METHODS)
                            ->default('Cash')
                            ->required(),
                        Forms\Components\TextInput::make('payment_reference')
                            ->label('Cheque / Slip / Invoice Ref'),
                        Forms\Components\Select::make('status')
                            ->options(ExpenseVoucher::STATUSES)
                            ->default('Pending_Approval')
                            ->required(),
                        Forms\Components\FileUpload::make('receipt_file_path')
                            ->label('Receipt / Invoice Copy')
                            ->disk('public')
                            ->directory('expense-vouchers')
                            ->acceptedFileTypes(['application/pdf', 'image/*']),
                        Forms\Components\Textarea::make('description')
                            ->label('Expense Narration / Particulars')
                            ->required()
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('voucher_no')
                    ->label('Voucher No')
                    ->searchable()
                    ->weight('bold')
                    ->sortable()
                    ->copyable(),
                Tables\Columns\TextColumn::make('expense_date')
                    ->label('Date')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('project.code')
                    ->label('Project')
                    ->default('General')
                    ->sortable()
                    ->copyable(fn (ExpenseVoucher $record): bool => filled($record->project?->code)),
                Tables\Columns\TextColumn::make('costCategory.name')
                    ->label('Category')
                    ->limit(26),
                Tables\Columns\TextColumn::make('vendor_name')
                    ->label('Vendor')
                    ->searchable(),
                Tables\Columns\TextColumn::make('marketing_channel')
                    ->label('Channel')
                    ->badge()
                    ->placeholder('—'),
                Tables\Columns\TextColumn::make('amount')
                    ->money('LKR')
                    ->weight('bold')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Paid' => 'success',
                        'Approved' => 'info',
                        'Pending_Approval' => 'warning',
                        'Rejected' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->defaultSort('id', 'desc')
            ->persistFiltersInSession()
            ->persistSearchInSession()
            ->filters([
                Tables\Filters\SelectFilter::make('project_id')
                    ->label('Project')
                    ->relationship('project', 'name'),
                Tables\Filters\SelectFilter::make('marketing_channel')
                    ->options(ExpenseVoucher::MARKETING_CHANNELS),
                Tables\Filters\SelectFilter::make('status')
                    ->options(ExpenseVoucher::STATUSES),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('info')
                    ->visible(fn (ExpenseVoucher $record): bool => in_array($record->status, ['Draft', 'Pending_Approval'], true)
                        && (auth()->user()?->hasAnyRole(['Super Admin', 'Director', 'Branch Manager', 'Manager Accounts']) ?? false))
                    ->requiresConfirmation()
                    ->action(function (ExpenseVoucher $record): void {
                        $record->update([
                            'status' => 'Approved',
                            'approved_by_id' => auth()->id(),
                            'approved_at' => now(),
                            'rejection_reason' => null,
                        ]);
                        if ($record->project) {
                            ProjectFinancialCalculator::calculateCumulativeAndPerPerch($record->project);
                        }
                        Notification::make()->title("Voucher {$record->voucher_no} Approved")->success()->send();
                    }),
                Tables\Actions\Action::make('mark_paid')
                    ->label('Mark Paid')
                    ->icon('heroicon-o-banknotes')
                    ->color('success')
                    ->visible(fn (ExpenseVoucher $record): bool => $record->status === 'Approved'
                        && (auth()->user()?->hasAnyRole(['Super Admin', 'Director', 'Manager Accounts']) ?? false))
                    ->form([
                        Forms\Components\TextInput::make('payment_reference')
                            ->label('Cheque / Bank Transfer Ref'),
                    ])
                    ->action(function (ExpenseVoucher $record, array $data): void {
                        $record->update([
                            'status' => 'Paid',
                            'paid_by_id' => auth()->id(),
                            'paid_at' => now(),
                            'payment_reference' => $data['payment_reference'] ?? $record->payment_reference,
                        ]);
                        if ($record->project) {
                            ProjectFinancialCalculator::calculateCumulativeAndPerPerch($record->project);
                        }
                        Notification::make()->title("Voucher {$record->voucher_no} Paid")->success()->send();
                    }),
                Tables\Actions\Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (ExpenseVoucher $record): bool => in_array($record->status, ['Draft', 'Pending_Approval'], true)
                        && (auth()->user()?->hasAnyRole(['Super Admin', 'Director', 'Branch Manager', 'Manager Accounts']) ?? false))
                    ->form([
                        Forms\Components\Textarea::make('rejection_reason')
                            ->label('Rejection Reason')
                            ->required(),
                    ])
                    ->action(function (ExpenseVoucher $record, array $data): void {
                        $record->update([
                            'status' => 'Rejected',
                            'rejection_reason' => (string) $data['rejection_reason'],
                        ]);
                        Notification::make()->title("Voucher {$record->voucher_no} Rejected")->danger()->send();
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListExpenseVouchers::route('/'),
            'create' => Pages\CreateExpenseVoucher::route('/create'),
            'edit' => Pages\EditExpenseVoucher::route('/{record}/edit'),
        ];
    }
}
