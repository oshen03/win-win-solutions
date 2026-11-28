<x-filament-panels::page>
    @php
        $buckets = \App\Filament\Pages\RecoveryWorkbenchPage::summarizeOverdueBuckets();
    @endphp

    <div class="grid grid-cols-2 md:grid-cols-5 gap-3 mb-4">
        <button
            type="button"
            wire:click="setBucketFilter('all')"
            class="text-left p-4 rounded-xl border transition {{ $bucketFilter === 'all' ? 'border-red-600 bg-red-50 dark:bg-red-950/30' : 'border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900' }}"
        >
            <div class="text-xs text-gray-500 uppercase">All Overdue</div>
            <div class="text-lg font-bold mt-1">{{ collect($buckets)->sum('count') }} Accounts</div>
            <div class="text-xs text-gray-500">Rs. {{ number_format((float) collect($buckets)->sum('amount'), 2) }}</div>
        </button>

        @foreach(['1-30' => '1–30 Days', '31-60' => '31–60 Days', '61-90' => '61–90 Days', '90+' => '90+ Days'] as $key => $label)
            <button
                type="button"
                wire:click="setBucketFilter('{{ $key }}')"
                class="text-left p-4 rounded-xl border transition {{ $bucketFilter === $key ? 'border-red-600 bg-red-50 dark:bg-red-950/30' : 'border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900' }}"
            >
                <div class="text-xs text-gray-500 uppercase">{{ $label }}</div>
                <div class="text-lg font-bold mt-1 {{ $key === '90+' ? 'text-rose-500' : '' }}">{{ $buckets[$key]['count'] }} Accounts</div>
                <div class="text-xs text-gray-500">Rs. {{ number_format((float) $buckets[$key]['amount'], 2) }}</div>
            </button>
        @endforeach
    </div>

    {{ $this->table }}
</x-filament-panels::page>
