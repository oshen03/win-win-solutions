<x-filament-panels::page>
    @php
        $buckets = \App\Filament\Pages\RecoveryWorkbenchPage::summarizeOverdueBuckets();
    @endphp

    <div class="ww-grid-5 mb-4">
        <button
            type="button"
            wire:click="setBucketFilter('all')"
            class="text-left p-4 rounded-xl transition {{ $bucketFilter === 'all' ? 'ww-state-primary' : 'ww-card' }}"
        >
            <div class="text-xs ww-text-muted uppercase">All Overdue</div>
            <div class="text-lg font-bold mt-1 ww-text">{{ collect($buckets)->sum('count') }} Accounts</div>
            <div class="text-xs ww-text-muted">Rs. {{ number_format((float) collect($buckets)->sum('amount'), 2) }}</div>
        </button>

        @foreach(['1-30' => '1–30 Days', '31-60' => '31–60 Days', '61-90' => '61–90 Days', '90+' => '90+ Days'] as $key => $label)
            <button
                type="button"
                wire:click="setBucketFilter('{{ $key }}')"
                class="text-left p-4 rounded-xl transition {{ $bucketFilter === $key ? 'ww-state-primary' : 'ww-card' }}"
            >
                <div class="text-xs ww-text-muted uppercase">{{ $label }}</div>
                <div class="text-lg font-bold mt-1 {{ $key === '90+' ? 'ww-text-danger' : 'ww-text' }}">{{ $buckets[$key]['count'] }} Accounts</div>
                <div class="text-xs ww-text-muted">Rs. {{ number_format((float) $buckets[$key]['amount'], 2) }}</div>
            </button>
        @endforeach
    </div>

    {{ $this->table }}
</x-filament-panels::page>
