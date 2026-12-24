@php
    /** @var \App\Models\ProjectReservation $record */
    $record = $getRecord();
    $steps = $record->journey_steps;
    $isExpired = $record->isBookingExpired();
    $isCancelled = $record->status === 'Cancelled';
    $isResold = $record->status === 'Resold';
@endphp

<div class="space-y-3">
    @if ($isExpired)
        <div class="ww-state-danger flex items-center gap-2 rounded-lg px-3 py-2 text-xs font-medium">
            <x-filament::icon icon="heroicon-m-exclamation-triangle" class="h-4 w-4 shrink-0 ww-text-danger" />
            <span>Booking hold expired on {{ $record->down_payment_due_date?->format('d M Y') }}. Take an advance payment or cancel to release the lot.</span>
        </div>
    @elseif ($isCancelled)
        <div class="ww-state-danger flex items-center gap-2 rounded-lg px-3 py-2 text-xs font-medium">
            <x-filament::icon icon="heroicon-m-x-circle" class="h-4 w-4 shrink-0 ww-text-danger" />
            <span>This sale was cancelled and the lot was released back to Available.</span>
        </div>
    @elseif ($isResold)
        <div class="ww-card-muted flex items-center gap-2 rounded-lg px-3 py-2 text-xs font-medium">
            <x-filament::icon icon="heroicon-m-arrow-path" class="h-4 w-4 shrink-0" />
            <span>Equity on this sale was transferred to a new buyer.</span>
        </div>
    @elseif ((float) $record->discount_amount > 0 && $record->discount_approval_status === 'Pending')
        <div class="ww-state-warning flex items-center gap-2 rounded-lg px-3 py-2 text-xs font-medium">
            <x-filament::icon icon="heroicon-m-clock" class="h-4 w-4 shrink-0 ww-text-warning" />
            <span>Discount of Rs. {{ number_format((float) $record->discount_amount, 2) }} is waiting for Director or Branch Manager approval.</span>
        </div>
    @endif

    <ol class="ww-grid-6">
        @foreach ($steps as $idx => $step)
            @php
                $cardClass = match ($step['state']) {
                    'done' => 'ww-state-success',
                    'current' => 'ww-state-primary',
                    default => 'ww-card-muted',
                };
                $badgeStyle = match ($step['state']) {
                    'done' => 'background:#059669;color:#ffffff;',
                    'current' => 'background:#E53935;color:#ffffff;',
                    default => 'background:var(--ww-border);color:var(--ww-text-muted);',
                };
            @endphp
            <li class="rounded-xl p-2.5 {{ $cardClass }}">
                <div class="flex items-center gap-2">
                    <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full text-[11px] font-bold" style="{{ $badgeStyle }}">
                        {{ $step['state'] === 'done' ? '✓' : ($idx + 1) }}
                    </span>
                    <span class="truncate text-xs font-semibold ww-text">{{ $step['label'] }}</span>
                </div>
                <p class="mt-1 truncate pl-7 text-[11px] ww-text-muted">{{ $step['hint'] }}</p>
            </li>
        @endforeach
    </ol>
</div>
