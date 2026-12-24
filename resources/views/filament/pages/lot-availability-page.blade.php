<x-filament-panels::page>
    @php
        $projects = $this->projects;
        $project = $this->selectedProject;
        $lots = $project ? $project->lots->sortBy('lot_number') : collect();
        $filteredLots = $statusFilter === 'all' ? $lots : $lots->where('status', $statusFilter);
    @endphp

    <div class="space-y-5">
        <x-filament::section>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex flex-wrap items-center gap-2">
                    @foreach ($projects as $p)
                        <button
                            type="button"
                            wire:click="$set('selectedProjectId', {{ $p->id }})"
                            class="rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ $selectedProjectId === $p->id ? 'bg-primary-600 text-white' : 'ww-btn-outline' }}"
                        >
                            {{ $p->name }} ({{ $p->lots_count }})
                        </button>
                    @endforeach
                </div>

                <div class="flex items-center gap-1.5 text-xs">
                    @foreach (['all' => 'All', 'Available' => 'Available', 'Reserved' => 'Reserved', 'Sold' => 'Sold'] as $key => $label)
                        <button
                            type="button"
                            wire:click="$set('statusFilter', '{{ $key }}')"
                            class="rounded-md px-2.5 py-1 font-medium {{ $statusFilter === $key ? 'bg-primary-600 text-white' : 'ww-btn-outline' }}"
                        >
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>
        </x-filament::section>

        @if ($project)
            <div class="ww-grid-5">
                @forelse ($filteredLots as $lot)
                    @php
                        $activeSale = $lot->salesReservations->whereNotIn('status', ['Cancelled', 'Resold'])->sortByDesc('id')->first();
                        $tileClass = match ($lot->status) {
                            'Available' => 'ww-state-success',
                            'Reserved' => 'ww-state-warning',
                            default => 'ww-card-muted',
                        };
                        $extent = (float) ($lot->lot_extent ?: $lot->extent_pcs);
                        $perchPrice = (float) ($lot->perch_price ?: $lot->price_per_perch);
                        $totalPrice = (float) ($lot->total_price ?: ($extent * $perchPrice));
                    @endphp
                    <div class="rounded-xl p-3.5 flex flex-col justify-between {{ $tileClass }}">
                        <div>
                            <div class="flex items-center justify-between gap-1">
                                <span class="font-bold text-sm ww-text">{{ $lot->lot_number }}</span>
                                <span class="text-[10px] font-bold uppercase ww-text-muted">{{ $lot->status }}</span>
                            </div>
                            <div class="mt-1 text-xs ww-text-muted">
                                {{ number_format($extent, 2) }} Pcs &bull; Rs. {{ number_format($perchPrice, 0) }}/Pc
                            </div>
                            <div class="mt-0.5 text-xs font-semibold ww-text">
                                Total: Rs. {{ number_format($totalPrice, 0) }}
                            </div>
                            @if ($activeSale)
                                <div class="mt-1 truncate text-[11px] ww-text-muted">
                                    Buyer: {{ $activeSale->customer_name }}
                                </div>
                            @endif
                        </div>

                        <div class="mt-3">
                            @if ($lot->status === 'Available' && $this->canCreateSale())
                                <a
                                    href="{{ \App\Filament\Resources\ProjectReservationResource::getUrl('create', ['project_id' => $project->id, 'lot_id' => $lot->id]) }}"
                                    class="ww-btn-emerald inline-flex w-full items-center justify-center rounded-lg px-2.5 py-1.5 text-xs font-semibold"
                                >
                                    Sell This Lot →
                                </a>
                            @elseif ($activeSale && \App\Filament\Resources\ProjectReservationResource::canViewAny())
                                <a
                                    href="{{ \App\Filament\Resources\ProjectReservationResource::getUrl('view', ['record' => $activeSale->id]) }}"
                                    class="ww-btn-outline inline-flex w-full items-center justify-center rounded-lg px-2.5 py-1.5 text-xs font-semibold"
                                >
                                    Open Sale File
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full ww-card-muted p-8 text-center text-sm ww-text-muted">
                        No lots match this filter.
                    </div>
                @endforelse
            </div>
        @endif
    </div>
</x-filament-panels::page>
