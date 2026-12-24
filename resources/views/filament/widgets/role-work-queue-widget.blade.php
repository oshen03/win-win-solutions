<x-filament-widgets::widget>
    <x-filament::section heading="What To Do Today">
        @if ($roleMode === 'management')
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
                <div class="ww-card-muted p-4">
                    <div class="text-xs font-bold uppercase tracking-wider ww-text-muted">
                        Projects Waiting Approval ({{ $projectsAwaitingApproval->count() }})
                    </div>
                    <div class="mt-3 space-y-2">
                        @forelse ($projectsAwaitingApproval as $proj)
                            <a
                                href="{{ \App\Filament\Resources\ProjectResource::getUrl('view', ['record' => $proj->id]) }}"
                                class="ww-card flex items-center justify-between px-3 py-2 text-xs transition"
                            >
                                <span class="font-semibold ww-text truncate">{{ $proj->name }}</span>
                                <span class="shrink-0 font-semibold text-primary-600">Review →</span>
                            </a>
                        @empty
                            <p class="text-xs ww-text-muted">All projects reviewed.</p>
                        @endforelse
                    </div>
                </div>

                <div class="ww-card-muted p-4">
                    <div class="text-xs font-bold uppercase tracking-wider ww-text-muted">
                        Sales Discounts Waiting Approval ({{ $pendingDiscounts->count() }})
                    </div>
                    <div class="mt-3 space-y-2">
                        @forelse ($pendingDiscounts as $sale)
                            <a
                                href="{{ \App\Filament\Resources\ProjectReservationResource::getUrl('view', ['record' => $sale->id]) }}"
                                class="ww-card flex items-center justify-between px-3 py-2 text-xs transition"
                            >
                                <span class="truncate">
                                    <strong class="ww-text">{{ $sale->reservation_code }}</strong>
                                    <span class="ww-text-muted">&bull; Rs. {{ number_format((float) $sale->discount_amount, 0) }}</span>
                                </span>
                                <span class="shrink-0 font-semibold ww-text-warning">Decide →</span>
                            </a>
                        @empty
                            <p class="text-xs ww-text-muted">No discounts waiting.</p>
                        @endforelse
                    </div>
                </div>

                <div class="ww-card-muted p-4">
                    <div class="text-xs font-bold uppercase tracking-wider ww-text-muted">
                        Expenses Waiting Approval ({{ $pendingExpenses->count() }})
                    </div>
                    <div class="mt-3 space-y-2">
                        @forelse ($pendingExpenses as $exp)
                            <a
                                href="{{ \App\Filament\Resources\ExpenseVoucherResource::getUrl('index') }}"
                                class="ww-card flex items-center justify-between px-3 py-2 text-xs transition"
                            >
                                <span class="truncate">
                                    <strong class="ww-text">{{ $exp->vendor_name }}</strong>
                                    <span class="ww-text-muted">&bull; Rs. {{ number_format((float) $exp->amount, 0) }}</span>
                                </span>
                                <span class="shrink-0 font-semibold text-primary-600">Open →</span>
                            </a>
                        @empty
                            <p class="text-xs ww-text-muted">No pending expense vouchers.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        @elseif ($roleMode === 'cashier')
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                <div class="ww-card-muted p-4">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider ww-text-muted">Bookings Waiting Advance</span>
                        @if ($canTakePayment)
                            <a href="{{ \App\Filament\Pages\TakePaymentPage::getUrl() }}" class="text-xs font-semibold ww-text-success hover:underline">Open Take Payment →</a>
                        @endif
                    </div>
                    <div class="mt-3 space-y-2">
                        @forelse ($pendingAdvanceBookings as $booking)
                            <a
                                href="{{ \App\Filament\Pages\TakePaymentPage::getUrl(['reservation_id' => $booking->id]) }}"
                                class="ww-card flex items-center justify-between px-3 py-2 text-xs transition"
                            >
                                <span class="truncate ww-text">
                                    <strong>{{ $booking->reservation_code }}</strong> — {{ $booking->customer_name }}
                                    ({{ $booking->project?->name }} / {{ $booking->lot?->lot_number }})
                                </span>
                                <span class="shrink-0 font-semibold ww-text-success">Collect →</span>
                            </a>
                        @empty
                            <p class="text-xs ww-text-muted">No bookings waiting for advance.</p>
                        @endforelse
                    </div>
                </div>

                <div class="ww-card-muted p-4">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider ww-text-muted">Cheques Pending Clearance</span>
                        @if ($canViewCheques)
                            <a href="{{ \App\Filament\Resources\ChequeRegisterResource::getUrl('index') }}" class="text-xs font-semibold text-primary-600 hover:underline">All Cheques →</a>
                        @endif
                    </div>
                    <div class="mt-3 space-y-2">
                        @forelse ($pendingCheques as $chq)
                            <div class="ww-card flex items-center justify-between px-3 py-2 text-xs">
                                <span class="truncate ww-text">
                                    <strong>{{ $chq->cheque_no }}</strong> ({{ $chq->bank_name }}) &bull; Rs. {{ number_format((float) $chq->amount, 0) }}
                                </span>
                                <span class="shrink-0 ww-text-warning font-semibold">{{ $chq->cheque_date?->format('d M') }}</span>
                            </div>
                        @empty
                            <p class="text-xs ww-text-muted">No cheques waiting clearance.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        @elseif ($roleMode === 'projects')
            <div class="grid grid-cols-1 gap-3 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($activeProjects as $proj)
                    <a
                        href="{{ \App\Filament\Resources\ProjectResource::getUrl('view', ['record' => $proj->id]) }}"
                        class="ww-card p-3.5 transition"
                    >
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold text-primary-600">{{ $proj->code }}</span>
                            <span class="ww-pill-muted rounded-full px-2 py-0.5 text-[11px] font-semibold">
                                {{ \App\Models\Project::STAGES[$proj->lifecycle_stage] ?? $proj->lifecycle_stage }}
                            </span>
                        </div>
                        <div class="mt-1 font-semibold text-sm ww-text truncate">{{ $proj->name }}</div>
                        <div class="mt-1 text-xs ww-text-muted">{{ $proj->location ?: $proj->district }}</div>
                    </a>
                @empty
                    <p class="text-xs ww-text-muted">No active projects yet.</p>
                @endforelse
            </div>
        @else
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider ww-text-muted">Bookings Waiting for Advance (14-Day Holds)</span>
                    @if ($canNewSale)
                        <a href="{{ \App\Filament\Resources\ProjectReservationResource::getUrl('create') }}" class="text-xs font-semibold text-primary-600 hover:underline">+ New Sale →</a>
                    @endif
                </div>
                <div class="grid grid-cols-1 gap-2 md:grid-cols-2">
                    @forelse ($pendingAdvanceBookings as $booking)
                        <a
                            href="{{ \App\Filament\Resources\ProjectReservationResource::getUrl('view', ['record' => $booking->id]) }}"
                            class="ww-card flex items-center justify-between px-3 py-2.5 text-xs transition"
                        >
                            <span class="truncate ww-text">
                                <strong>{{ $booking->reservation_code }}</strong> — {{ $booking->customer_name }}
                                <span class="ww-text-muted">({{ $booking->lot?->lot_number }})</span>
                            </span>
                            <span class="shrink-0 font-semibold {{ $booking->isBookingExpired() ? 'ww-text-danger' : 'ww-text-warning' }}">
                                {{ $booking->isBookingExpired() ? 'Expired' : ('Due ' . $booking->down_payment_due_date?->format('d M')) }}
                            </span>
                        </a>
                    @empty
                        <p class="text-xs ww-text-muted">All bookings have received their advance payment.</p>
                    @endforelse
                </div>
            </div>
        @endif
    </x-filament::section>
</x-filament-widgets::widget>
