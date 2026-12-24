<x-filament-panels::page>
    @php
        $selected = $this->selectedReservation;
        $lastReceipt = $this->lastReceipt;
        $accounts = $this->matchingAccounts;
    @endphp

    <div class="space-y-6">
        {{-- Confirmation Banner after issuing an official receipt --}}
        @if ($lastReceipt)
            <div class="ww-state-success rounded-xl p-4">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <div class="text-sm font-bold ww-text-success">
                            Official Receipt {{ $lastReceipt->receipt_no }} Issued
                        </div>
                        <div class="mt-0.5 text-xs ww-text">
                            Rs. {{ number_format((float) $lastReceipt->amount, 2) }} &bull;
                            {{ str_replace('_', ' ', (string) $lastReceipt->payment_method) }} &bull;
                            Status: {{ str_replace('_', ' ', (string) $lastReceipt->status) }}
                            @if ($lastReceipt->stamp_duty_applicable)
                                &bull; Stamp Duty: Rs. {{ number_format((float) $lastReceipt->stamp_duty_fee, 2) }}
                            @endif
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <x-filament::button wire:click="downloadLastReceipt" color="success" icon="heroicon-o-printer" size="sm">
                            Print Receipt PDF
                        </x-filament::button>
                        @if ($lastReceipt->project_reservation_id)
                            <x-filament::button
                                tag="a"
                                href="{{ \App\Filament\Resources\ProjectReservationResource::getUrl('view', ['record' => $lastReceipt->project_reservation_id]) }}"
                                color="gray"
                                icon="heroicon-o-folder-open"
                                size="sm"
                            >
                                Open Sale File
                            </x-filament::button>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        {{-- Step 1: Search Customer / Sale / Loan --}}
        <x-filament::section heading="1. Find Customer, Sale, or Loan Account">
            <div class="space-y-4">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                    <div class="flex-1">
                        <input
                            type="text"
                            wire:model.live.debounce.300ms="search"
                            placeholder="Type NIC, phone, customer name, sale code (e.g. HED00466), lot #, or loan #..."
                            class="w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-900 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-white/15 dark:bg-white/5 dark:text-white"
                        />
                    </div>
                    @if ($selected)
                        <x-filament::button wire:click="clearSelection" color="gray" size="sm">
                            Change Account
                        </x-filament::button>
                    @endif
                </div>

                @if ($accounts->isEmpty())
                    <div class="rounded-lg border border-dashed border-gray-300 p-6 text-center text-sm text-gray-500 dark:border-white/15 dark:text-gray-400">
                        No open sales or loan accounts match your search.
                    </div>
                @else
                    <div class="grid grid-cols-1 gap-3 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($accounts as $acc)
                            @php
                                $isPicked = $selected && $selected->id === $acc->id;
                                $ep = $acc->easyPaymentSchedule;
                                $dueLabel = $ep && $ep->status === 'Active'
                                    ? 'EP Loan ' . $ep->loan_number . ' • Bal Rs. ' . number_format($ep->outstanding_balance, 0)
                                    : 'Bal Rs. ' . number_format($acc->balance_remaining, 0);
                            @endphp
                            <button
                                type="button"
                                wire:click="selectReservation({{ $acc->id }})"
                                class="text-left rounded-xl p-3.5 transition {{ $isPicked ? 'ww-state-primary' : 'ww-card' }}"
                            >
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold text-primary-600">{{ $acc->reservation_code }}</span>
                                    <span class="ww-pill-muted rounded-full px-2 py-0.5 text-[11px] font-medium">
                                        {{ \App\Models\ProjectReservation::STATUSES[$acc->status] ?? $acc->status }}
                                    </span>
                                </div>
                                <div class="mt-1 font-semibold text-sm ww-text truncate">
                                    {{ $acc->customer_name }}
                                </div>
                                <div class="mt-0.5 text-xs ww-text-muted truncate">
                                    {{ $acc->project?->name ?? 'Project' }} &bull; {{ $acc->lot?->lot_number ?? 'Lot' }} &bull; {{ $acc->customer_phone }}
                                </div>
                                <div class="mt-2 flex items-center justify-between pt-2 text-xs" style="border-top:1px solid var(--ww-border);">
                                    <span class="ww-text-muted">Paid: Rs. {{ number_format($acc->total_paid_effective, 0) }}</span>
                                    <span class="font-semibold ww-text">{{ $dueLabel }}</span>
                                </div>
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>
        </x-filament::section>

        {{-- Step 2: Selected Account Snapshot & Payment Entry --}}
        @if ($selected)
            @php
                $ep = $selected->easyPaymentSchedule;
                $arrears = $ep ? \App\Filament\Pages\RecoveryWorkbenchPage::computeScheduleArrears($ep) : null;
            @endphp

            <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
                <x-filament::section>
                    <div class="text-xs uppercase text-gray-500 dark:text-gray-400">Net Price</div>
                    <div class="mt-1 text-base font-bold text-gray-900 dark:text-white">Rs. {{ number_format((float) $selected->net_selling_price, 2) }}</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">{{ $selected->project?->name }} ({{ $selected->lot?->lot_number }})</div>
                </x-filament::section>

                <x-filament::section>
                    <div class="text-xs uppercase text-gray-500 dark:text-gray-400">Total Paid (Receipts)</div>
                    <div class="mt-1 text-base font-bold text-emerald-600 dark:text-emerald-400">Rs. {{ number_format($selected->total_paid_effective, 2) }}</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">Min DP: Rs. {{ number_format((float) $selected->minimum_down_payment, 2) }}</div>
                </x-filament::section>

                <x-filament::section>
                    <div class="text-xs uppercase text-gray-500 dark:text-gray-400">
                        {{ $ep ? 'Loan Balance' : 'Balance Remaining' }}
                    </div>
                    <div class="mt-1 text-base font-bold text-amber-600 dark:text-amber-400">
                        Rs. {{ number_format($ep ? $ep->outstanding_balance : $selected->balance_remaining, 2) }}
                    </div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">
                        {{ \App\Models\ProjectReservation::PURCHASE_MODES[$selected->purchase_mode] ?? $selected->purchase_mode }}
                    </div>
                </x-filament::section>

                <x-filament::section>
                    <div class="text-xs uppercase text-gray-500 dark:text-gray-400">Status / Arrears</div>
                    <div class="mt-1 text-base font-bold {{ ($arrears && $arrears['overdue_amount'] > 0) ? 'text-danger-600' : 'text-gray-900 dark:text-white' }}">
                        @if ($arrears && $arrears['overdue_amount'] > 0)
                            Rs. {{ number_format($arrears['overdue_amount'] + $arrears['delay_interest_accrued'], 2) }} Overdue
                        @else
                            {{ \App\Models\ProjectReservation::STATUSES[$selected->status] ?? $selected->status }}
                        @endif
                    </div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">
                        @if ($ep)
                            Loan {{ $ep->loan_number }} &bull; Monthly Rs. {{ number_format((float) $ep->monthly_rental, 0) }}
                        @else
                            Sale {{ $selected->reservation_code }}
                        @endif
                    </div>
                </x-filament::section>
            </div>

            <form wire:submit="submitPayment" class="space-y-4">
                {{ $this->paymentForm }}

                <div class="flex items-center justify-end gap-3">
                    <x-filament::button
                        tag="a"
                        href="{{ \App\Filament\Resources\ProjectReservationResource::getUrl('view', ['record' => $selected->id]) }}"
                        color="gray"
                    >
                        View Sale File
                    </x-filament::button>
                    <x-filament::button type="submit" color="success" icon="heroicon-o-check-circle" size="lg">
                        Record Official Receipt
                    </x-filament::button>
                </div>
            </form>
        @endif
    </div>
</x-filament-panels::page>
