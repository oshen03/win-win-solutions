<x-filament-panels::page>
    <div class="space-y-6">
        {{-- Searchable Loan Account Selector --}}
        <x-filament::section>
            {{ $this->loanSelectForm }}
        </x-filament::section>

        @php
            $schedule = $this->selectedSchedule;
            $reservation = $schedule?->reservation;
        @endphp

        @if($schedule)
            {{-- Read-Only KPI Summary Cards --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <x-filament::section>
                    <div class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                        Customer Name &amp; NIC
                    </div>
                    <div class="mt-1 text-lg font-bold text-gray-900 dark:text-white">
                        {{ $reservation?->customer_name ?? 'N/A' }}
                    </div>
                    <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        NIC: {{ $reservation?->customer_nic ?? 'N/A' }} &bull;
                        Loan: <span class="font-semibold text-primary-500">{{ $schedule->loan_number }}</span>
                    </div>
                </x-filament::section>

                <x-filament::section>
                    <div class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                        Article Value &amp; Down Payment
                    </div>
                    <div class="mt-1 text-lg font-bold text-gray-900 dark:text-white">
                        Rs. {{ number_format((float) $schedule->total_amount, 2) }}
                    </div>
                    <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Down Payment ({{ number_format((float) $schedule->down_payment_pct, 0) }}%):
                        Rs. {{ number_format((float) $schedule->down_payment_amount, 2) }}
                    </div>
                </x-filament::section>

                <x-filament::section>
                    <div class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                        Capital (Principal) &amp; Total Interest
                    </div>
                    <div class="mt-1 text-lg font-bold text-gray-900 dark:text-white">
                        Rs. {{ number_format((float) $schedule->principal_amount, 2) }}
                    </div>
                    <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Total Interest: Rs. {{ number_format((float) $schedule->total_interest, 2) }}
                        &bull; {{ $schedule->tenure_months }} Mos
                    </div>
                </x-filament::section>

                <x-filament::section>
                    <div class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                        Agreed Loan Value
                    </div>
                    <div class="mt-1 text-lg font-bold text-info-600 dark:text-info-400">
                        Rs. {{ number_format($schedule->agreed_value, 2) }}
                    </div>
                    <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Monthly Rental: Rs. {{ number_format((float) $schedule->monthly_rental, 2) }}
                    </div>
                </x-filament::section>

                <x-filament::section>
                    <div class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                        Paid Capital &amp; Paid Interest
                    </div>
                    <div class="mt-1 text-lg font-bold text-success-600 dark:text-success-400">
                        Rs. {{ number_format($schedule->paid_capital, 2) }}
                    </div>
                    <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Paid Interest: Rs. {{ number_format($schedule->paid_interest, 2) }}
                        @if($schedule->paid_delay_interest > 0)
                            &bull; Delay Int: Rs. {{ number_format($schedule->paid_delay_interest, 2) }}
                        @endif
                    </div>
                </x-filament::section>

                <x-filament::section>
                    <div class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                        Outstanding Balance
                    </div>
                    <div class="mt-1 text-lg font-bold text-danger-600 dark:text-danger-400">
                        Rs. {{ number_format($schedule->outstanding_balance, 2) }}
                    </div>
                    <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Status: {{ $schedule->status }} &bull;
                        {{ $schedule->project?->name ?? '' }} ({{ $schedule->lot?->lot_number ?? '' }})
                    </div>
                </x-filament::section>
            </div>

            {{-- Cashier Quick Payment Entry Form --}}
            <form wire:submit="submitPayment" class="space-y-4">
                {{ $this->paymentForm }}

                <div class="flex justify-end">
                    <x-filament::button type="submit" color="success" icon="heroicon-o-check-circle">
                        Record Rental Receipt
                    </x-filament::button>
                </div>
            </form>

            {{-- Paginated Payment History Table --}}
            <x-filament::section heading="Instalment &amp; Payment History">
                {{ $this->table }}
            </x-filament::section>
        @else
            <x-filament::section>
                <div class="py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                    No active Easy Payment loan accounts found. Create an Easy Payment reservation to initialize a loan servicing ledger.
                </div>
            </x-filament::section>
        @endif
    </div>
</x-filament-panels::page>
