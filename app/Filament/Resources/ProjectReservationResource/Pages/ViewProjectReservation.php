<?php

namespace App\Filament\Resources\ProjectReservationResource\Pages;

use App\Filament\Pages\TakePaymentPage;
use App\Filament\Resources\CustomerLetterResource;
use App\Filament\Resources\DeedTransferResource;
use App\Filament\Resources\PaymentReceiptResource;
use App\Filament\Resources\ProjectReservationResource;
use App\Models\Customer;
use App\Models\ProjectReservation;
use App\Services\AgreementOfSalePdfService;
use App\Services\ProjectReservationService;
use Filament\Actions;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;

class ViewProjectReservation extends ViewRecord
{
    protected static string $resource = ProjectReservationResource::class;

    public function getTitle(): string
    {
        /** @var ProjectReservation $record */
        $record = $this->getRecord();

        return "Sale {$record->reservation_code} — {$record->customer_name}";
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('take_payment')
                ->label('Take Payment')
                ->icon('heroicon-o-banknotes')
                ->color('success')
                ->visible(function (): bool {
                    /** @var ProjectReservation $record */
                    $record = $this->getRecord();

                    return PaymentReceiptResource::canCreate()
                        && ! in_array($record->status, ['Cancelled', 'Resold'], true)
                        && ($record->balance_remaining > 0 || $record->purchase_mode === 'Easy_Payment');
                })
                ->url(fn (): string => TakePaymentPage::getUrl([
                    'reservation_id' => $this->getRecord()->getKey(),
                ])),

            Actions\Action::make('agreement_pdf')
                ->label('Print Agreement')
                ->icon('heroicon-o-document-arrow-down')
                ->color('info')
                ->action(fn () => AgreementOfSalePdfService::download($this->getRecord())),

            Actions\Action::make('mark_agreement_signed')
                ->label('Mark Agreement Signed')
                ->icon('heroicon-o-pencil-square')
                ->color('primary')
                ->visible(function (): bool {
                    /** @var ProjectReservation $record */
                    $record = $this->getRecord();

                    return ProjectReservationResource::canEdit($record)
                        && $record->agreement_signed_at === null
                        && in_array($record->status, ['Advance_Paid', 'Confirmed', 'Settled'], true);
                })
                ->form([
                    Forms\Components\DatePicker::make('agreement_signed_at')
                        ->label('Date Agreement Signed')
                        ->default(now())
                        ->required(),
                ])
                ->action(function (array $data): void {
                    /** @var ProjectReservation $record */
                    $record = $this->getRecord();
                    $record->update([
                        'agreement_signed_at' => $data['agreement_signed_at'],
                        'agreement_no' => $record->agreement_no ?: ('AGR-' . $record->reservation_code),
                    ]);
                    $this->refreshFormData(['agreement_signed_at', 'agreement_no']);
                    Notification::make()->title('Agreement marked as signed')->success()->send();
                }),

            Actions\Action::make('approve_discount')
                ->label('Approve Discount')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->visible(function (): bool {
                    /** @var ProjectReservation $record */
                    $record = $this->getRecord();

                    return (float) $record->discount_amount > 0
                        && $record->discount_approval_status === 'Pending'
                        && (auth()->user()?->hasAnyRole(['Super Admin', 'Director', 'Branch Manager']) ?? false);
                })
                ->requiresConfirmation()
                ->action(function (): void {
                    /** @var ProjectReservation $record */
                    $record = $this->getRecord();
                    app(ProjectReservationService::class)->approveDiscount($record, auth()->user());
                    Notification::make()->title("Discount Approved for {$record->reservation_code}")->success()->send();
                }),

            Actions\Action::make('reject_discount')
                ->label('Reject Discount')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->visible(function (): bool {
                    /** @var ProjectReservation $record */
                    $record = $this->getRecord();

                    return (float) $record->discount_amount > 0
                        && $record->discount_approval_status === 'Pending'
                        && (auth()->user()?->hasAnyRole(['Super Admin', 'Director', 'Branch Manager']) ?? false);
                })
                ->form([
                    Forms\Components\Textarea::make('reason')->label('Rejection Reason')->required(),
                ])
                ->action(function (array $data): void {
                    /** @var ProjectReservation $record */
                    $record = $this->getRecord();
                    app(ProjectReservationService::class)->rejectDiscount($record, (string) $data['reason'], auth()->user());
                    Notification::make()->title("Discount Rejected for {$record->reservation_code}")->danger()->send();
                }),

            Actions\Action::make('start_deed_transfer')
                ->label('Start Deed Transfer')
                ->icon('heroicon-o-scale')
                ->color('warning')
                ->visible(function (): bool {
                    /** @var ProjectReservation $record */
                    $record = $this->getRecord();

                    return DeedTransferResource::canCreate()
                        && $record->status === 'Settled'
                        && ! $record->deedTransfer()->exists();
                })
                ->url(fn (): string => DeedTransferResource::getUrl('create', [
                    'reservation_id' => $this->getRecord()->getKey(),
                ])),

            Actions\ActionGroup::make([
                Actions\Action::make('send_letter')
                    ->label('Send Letter / Notice')
                    ->icon('heroicon-o-envelope-open')
                    ->visible(fn (): bool => CustomerLetterResource::canCreate())
                    ->url(fn (): string => CustomerLetterResource::getUrl('create', [
                        'reservation_id' => $this->getRecord()->getKey(),
                    ])),

                Actions\Action::make('cancel_refund')
                    ->label('Cancel & Refund')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(function (): bool {
                        /** @var ProjectReservation $record */
                        $record = $this->getRecord();

                        return ProjectReservationResource::canEdit($record)
                            && ! in_array($record->status, ['Cancelled', 'Resold'], true);
                    })
                    ->form(fn (): array => [
                        Forms\Components\TextInput::make('non_refundable_forfeited')
                            ->label('Non-Refundable Deposit Forfeited (LKR)')
                            ->numeric()
                            ->default((float) $this->getRecord()->non_refundable_deposit)
                            ->required(),
                        Forms\Components\TextInput::make('admin_fee_deducted')
                            ->label('Administrative Fee Deducted (LKR)')
                            ->numeric()
                            ->default(0)
                            ->required(),
                        Forms\Components\Textarea::make('reason')
                            ->label('Cancellation Reason')
                            ->required(),
                    ])
                    ->action(function (array $data): void {
                        /** @var ProjectReservation $record */
                        $record = $this->getRecord();
                        $c = app(ProjectReservationService::class)->cancelAndRefund(
                            $record,
                            (float) ($data['non_refundable_forfeited'] ?? 0),
                            (float) ($data['admin_fee_deducted'] ?? 0),
                            (string) $data['reason'],
                            auth()->user()
                        );
                        Notification::make()
                            ->title("Sale {$record->reservation_code} Cancelled")
                            ->body('Net Refundable: Rs. ' . number_format((float) $c->net_refundable_or_transfer_amount, 2))
                            ->warning()
                            ->send();
                    }),

                Actions\Action::make('resale_transfer')
                    ->label('Transfer to New Buyer')
                    ->icon('heroicon-o-arrow-path')
                    ->color('primary')
                    ->visible(function (): bool {
                        /** @var ProjectReservation $record */
                        $record = $this->getRecord();

                        return ProjectReservationResource::canEdit($record)
                            && ! in_array($record->status, ['Cancelled', 'Resold'], true);
                    })
                    ->form([
                        Forms\Components\Select::make('new_customer_id')
                            ->label('New Buyer')
                            ->options(fn (): array => Customer::query()->get()->mapWithKeys(fn (Customer $c) => [$c->id => "{$c->customer_code} — {$c->full_name}"])->all())
                            ->searchable()
                            ->required(),
                        Forms\Components\TextInput::make('admin_fee_deducted')
                            ->label('Transfer / Admin Fee (LKR)')
                            ->numeric()
                            ->default(0)
                            ->required(),
                        Forms\Components\Select::make('new_purchase_mode')
                            ->label('New Payment Plan')
                            ->options(ProjectReservation::PURCHASE_MODES)
                            ->default('Outright'),
                        Forms\Components\Textarea::make('reason')
                            ->label('Transfer Reason')
                            ->required(),
                    ])
                    ->action(function (array $data): void {
                        /** @var ProjectReservation $record */
                        $record = $this->getRecord();
                        $newCustomer = Customer::findOrFail($data['new_customer_id']);
                        $resale = app(ProjectReservationService::class)->resaleTransfer(
                            $record,
                            $newCustomer,
                            (float) ($data['admin_fee_deducted'] ?? 0),
                            (string) $data['reason'],
                            auth()->user(),
                            $data['new_purchase_mode'] ?? null
                        );
                        Notification::make()
                            ->title("Transferred to {$newCustomer->full_name}")
                            ->body("New Sale {$resale->newReservation?->reservation_code} created.")
                            ->success()
                            ->send();
                    }),

                Actions\EditAction::make()->label('Edit Sale Details'),
            ])->label('More')->icon('heroicon-m-ellipsis-vertical'),
        ];
    }
}
