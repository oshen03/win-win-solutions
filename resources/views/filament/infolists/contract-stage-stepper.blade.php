@php
    /** @var \App\Models\ServiceContract $record */
    $record = $getRecord();
    $stages = [
        'Mobilizing' => 'Mobilizing',
        'In_Progress' => 'In Progress',
        'Handed_Over' => 'Handed Over',
        'Defects_Liability' => 'Defects Liability',
        'Completed' => 'Completed',
    ];
    $keys = array_keys($stages);
    $currentIdx = array_search((string) $record->status, $keys, true);
@endphp

<ol class="ww-grid-5">
    @foreach ($stages as $key => $label)
        @php
            $idx = array_search($key, $keys, true);
            $isDone = $currentIdx !== false && $idx < $currentIdx;
            $isCurrent = $key === $record->status;
            $cardClass = $isDone ? 'ww-state-success' : ($isCurrent ? 'ww-state-primary' : 'ww-card-muted');
            $badgeStyle = $isDone
                ? 'background:#059669;color:#ffffff;'
                : ($isCurrent ? 'background:#E53935;color:#ffffff;' : 'background:var(--ww-border);color:var(--ww-text-muted);');
        @endphp
        <li class="rounded-xl p-2.5 {{ $cardClass }}">
            <div class="flex items-center gap-2">
                <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full text-[11px] font-bold" style="{{ $badgeStyle }}">
                    {{ $isDone ? '✓' : ($idx + 1) }}
                </span>
                <span class="truncate text-xs font-semibold ww-text">{{ $label }}</span>
            </div>
        </li>
    @endforeach
</ol>
