<x-filament-widgets::widget>
    <div class="space-y-6">
        {{-- 1. Portfolio Profit & Loss Summary --}}
        <x-filament::section heading="Portfolio Profit & Loss Overview">
            <div class="ww-grid-5">
                <div class="ww-card-muted p-3.5">
                    <div class="text-xs ww-text-muted">Total Budgeted Cost</div>
                    <div class="mt-1 text-base font-bold ww-text">Rs. {{ number_format($portfolio['budgeted_cost'], 0) }}</div>
                    <div class="mt-0.5 text-[11px] ww-text-muted">Actual Spend: Rs. {{ number_format($portfolio['actual_spend'], 0) }}</div>
                </div>
                <div class="ww-card-muted p-3.5">
                    <div class="text-xs ww-text-muted">Projected Revenue</div>
                    <div class="mt-1 text-base font-bold ww-text-info">Rs. {{ number_format($portfolio['projected_revenue'], 0) }}</div>
                    <div class="mt-0.5 text-[11px] ww-text-muted">Contracted: Rs. {{ number_format($portfolio['contracted_sales'], 0) }}</div>
                </div>
                <div class="ww-card-muted p-3.5">
                    <div class="text-xs ww-text-muted">Actual Cash Collected</div>
                    <div class="mt-1 text-base font-bold ww-text-success">Rs. {{ number_format($portfolio['cash_collected'], 0) }}</div>
                    <div class="mt-0.5 text-[11px] ww-text-muted">{{ $portfolio['sold_lots'] }} Sold &bull; {{ $portfolio['reserved_lots'] }} Reserved</div>
                </div>
                <div class="ww-card-muted p-3.5">
                    <div class="text-xs ww-text-muted">Projected Net Profit</div>
                    <div class="mt-1 text-base font-bold {{ $portfolio['projected_profit'] >= 0 ? 'ww-text-success' : 'ww-text-danger' }}">
                        Rs. {{ number_format($portfolio['projected_profit'], 0) }}
                    </div>
                    <div class="mt-0.5 text-[11px] ww-text-muted">Portfolio ROI: {{ number_format($portfolio['avg_roi_pct'], 2) }}%</div>
                </div>
                <div class="ww-card-muted p-3.5">
                    <div class="text-xs ww-text-muted">Cash-Flow P&amp;L (Net)</div>
                    <div class="mt-1 text-base font-bold {{ $portfolio['cash_pnl'] >= 0 ? 'ww-text-success' : 'ww-text-warning' }}">
                        {{ $portfolio['cash_pnl'] >= 0 ? '+' : '' }}Rs. {{ number_format($portfolio['cash_pnl'], 0) }}
                    </div>
                    <div class="mt-0.5 text-[11px] ww-text-muted">Cash Collected &minus; Actual Spend</div>
                </div>
            </div>
        </x-filament::section>

        {{-- 2. Per-Project Profit & Loss Comparison Table --}}
        <x-filament::section heading="Per-Project Profit & Loss Analysis (Click any project for full P&L statement)">
            @if (empty($projects))
                <p class="text-sm ww-text-muted py-4 text-center">No projects found yet.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="ww-table w-full text-xs text-left border-collapse">
                        <thead>
                            <tr class="uppercase">
                                <th class="py-2 pr-3">Project</th>
                                <th class="py-2 pr-3">Inventory</th>
                                <th class="py-2 pr-3 text-right">Budget Cost</th>
                                <th class="py-2 pr-3 text-right">Actual Spend</th>
                                <th class="py-2 pr-3 text-right">Contracted Sales</th>
                                <th class="py-2 pr-3 text-right">Cash Collected</th>
                                <th class="py-2 pr-3 text-right">Projected Profit (ROI)</th>
                                <th class="py-2 pr-3 text-right">Cash P&amp;L</th>
                                <th class="py-2 text-right">Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($projects as $row)
                                @php $isSelected = $selected && $selected['id'] === $row['id']; @endphp
                                <tr class="{{ $isSelected ? 'ww-state-primary' : '' }}">
                                    <td class="py-2.5 pr-3">
                                        <div class="font-bold ww-text">{{ $row['name'] }}</div>
                                        <div class="text-[11px] ww-text-muted">{{ $row['code'] }} &bull; {{ $row['stage'] }}</div>
                                    </td>
                                    <td class="py-2.5 pr-3">
                                        <div class="font-semibold">{{ $row['sold_lots'] + $row['reserved_lots'] }}/{{ $row['total_lots'] }} ({{ $row['sold_pct'] }}%)</div>
                                        <div class="text-[11px] ww-text-muted">{{ $row['available_lots'] }} Available</div>
                                    </td>
                                    <td class="py-2.5 pr-3 text-right">Rs. {{ number_format($row['budgeted_cost'], 0) }}</td>
                                    <td class="py-2.5 pr-3 text-right">
                                        <div>Rs. {{ number_format($row['actual_spend'], 0) }}</div>
                                        <div class="text-[11px] {{ $row['budget_variance'] >= 0 ? 'ww-text-success' : 'ww-text-danger' }}">
                                            {{ $row['budget_variance'] >= 0 ? 'Under' : 'Over' }} Rs. {{ number_format(abs($row['budget_variance']), 0) }}
                                        </div>
                                    </td>
                                    <td class="py-2.5 pr-3 text-right font-semibold">Rs. {{ number_format($row['contracted_sales'], 0) }}</td>
                                    <td class="py-2.5 pr-3 text-right font-semibold ww-text-success">Rs. {{ number_format($row['cash_collected'], 0) }}</td>
                                    <td class="py-2.5 pr-3 text-right">
                                        <div class="font-bold {{ $row['projected_profit'] >= 0 ? 'ww-text-success' : 'ww-text-danger' }}">
                                            Rs. {{ number_format($row['projected_profit'], 0) }}
                                        </div>
                                        <div class="text-[11px] ww-text-muted">{{ number_format($row['roi_on_cost_pct'], 1) }}% ROI</div>
                                    </td>
                                    <td class="py-2.5 pr-3 text-right font-bold {{ $row['cash_pnl'] >= 0 ? 'ww-text-success' : 'ww-text-warning' }}">
                                        {{ $row['cash_pnl'] >= 0 ? '+' : '' }}Rs. {{ number_format($row['cash_pnl'], 0) }}
                                    </td>
                                    <td class="py-2.5 text-right">
                                        <button
                                            type="button"
                                            wire:click="selectProject({{ $row['id'] }})"
                                            class="rounded-lg px-2.5 py-1 text-xs font-semibold {{ $isSelected ? 'bg-primary-600 text-white' : 'ww-btn-outline' }}"
                                        >
                                            {{ $isSelected ? 'Viewing' : 'Inspect P&L' }}
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-filament::section>

        {{-- 3. Selected Project Deep-Dive Profit & Loss Statement --}}
        @if ($selected)
            <x-filament::section heading="Project P&L Statement: {{ $selected['name'] }} ({{ $selected['code'] }})">
                <x-slot name="headerEnd">
                    <div class="flex flex-wrap items-center gap-2">
                        <a
                            href="{{ \App\Filament\Resources\ProjectResource::getUrl('view', ['record' => $selected['id']]) }}"
                            class="ww-btn-outline rounded-lg px-3 py-1.5 text-xs font-semibold"
                        >
                            Open Workspace →
                        </a>
                        <a
                            href="{{ \App\Filament\Resources\ProjectResource::getUrl('feasibility', ['record' => $selected['id']]) }}"
                            class="rounded-lg bg-primary-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-primary-500"
                        >
                            Feasibility &amp; Variance
                        </a>
                    </div>
                </x-slot>

                {{-- Deep-Dive KPI Row --}}
                <div class="ww-grid-5 mb-6">
                    <div class="ww-card-muted p-3">
                        <div class="text-xs ww-text-muted">Projected Net Profit</div>
                        <div class="mt-1 text-base font-bold {{ $selected['projected_profit'] >= 0 ? 'ww-text-success' : 'ww-text-danger' }}">
                            Rs. {{ number_format($selected['projected_profit'], 0) }}
                        </div>
                        <div class="text-[11px] ww-text-muted">ROI on Cost: {{ number_format($selected['roi_on_cost_pct'], 2) }}%</div>
                    </div>
                    <div class="ww-card-muted p-3">
                        <div class="text-xs ww-text-muted">Contracted vs Budget</div>
                        <div class="mt-1 text-base font-bold {{ $selected['contracted_profit'] >= 0 ? 'ww-text-success' : 'ww-text-warning' }}">
                            {{ $selected['contracted_profit'] >= 0 ? '+' : '' }}Rs. {{ number_format($selected['contracted_profit'], 0) }}
                        </div>
                        <div class="text-[11px] ww-text-muted">Contracted &minus; Total Budget</div>
                    </div>
                    <div class="ww-card-muted p-3">
                        <div class="text-xs ww-text-muted">Cash Recovery (Breakeven)</div>
                        <div class="mt-1 text-base font-bold ww-text-info">{{ number_format($selected['cost_recovery_pct'], 1) }}%</div>
                        <div class="text-[11px] ww-text-muted">Rs. {{ number_format($selected['cash_collected'], 0) }} collected</div>
                    </div>
                    <div class="ww-card-muted p-3">
                        <div class="text-xs ww-text-muted">Receivables (Unpaid Sales)</div>
                        <div class="mt-1 text-base font-bold ww-text-warning">Rs. {{ number_format($selected['receivables'], 0) }}</div>
                        <div class="text-[11px] ww-text-muted">Unsold Lots: Rs. {{ number_format($selected['unsold_inventory_value'], 0) }}</div>
                    </div>
                    <div class="ww-card-muted p-3">
                        <div class="text-xs ww-text-muted">Owner Payments Disbursed</div>
                        <div class="mt-1 text-base font-bold ww-text">Rs. {{ number_format($selected['owner_disbursed'], 0) }}</div>
                        <div class="text-[11px] ww-text-muted">Scheduled: Rs. {{ number_format($selected['owner_scheduled'], 0) }}</div>
                    </div>
                </div>

                {{-- Two-Column Revenue & Cost Breakdown --}}
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                    {{-- Revenue by Payment Plan --}}
                    <div class="ww-card-muted p-4">
                        <div class="text-xs font-bold uppercase tracking-wider ww-text-muted mb-3">
                            Revenue Breakdown (By Payment Plan)
                        </div>
                        <div class="overflow-x-auto">
                            <table class="ww-table w-full text-xs text-left border-collapse">
                                <thead>
                                    <tr>
                                        <th class="py-1.5 pr-2">Plan</th>
                                        <th class="py-1.5 pr-2 text-right">Sales</th>
                                        <th class="py-1.5 pr-2 text-right">Contracted</th>
                                        <th class="py-1.5 pr-2 text-right">Collected</th>
                                        <th class="py-1.5 text-right">Receivable</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($selected['revenue_by_mode'] as $m)
                                        <tr>
                                            <td class="py-2 pr-2 font-medium">{{ $m['mode'] }}</td>
                                            <td class="py-2 pr-2 text-right">{{ $m['count'] }}</td>
                                            <td class="py-2 pr-2 text-right">Rs. {{ number_format($m['contracted'], 0) }}</td>
                                            <td class="py-2 pr-2 text-right ww-text-success font-semibold">Rs. {{ number_format($m['collected'], 0) }}</td>
                                            <td class="py-2 text-right ww-text-warning">Rs. {{ number_format($m['receivable'], 0) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Cost Breakdown (Budget vs Actual Expense Vouchers) --}}
                    <div class="ww-card-muted p-4">
                        <div class="text-xs font-bold uppercase tracking-wider ww-text-muted mb-3">
                            Cost Breakdown (Budget vs Actual Spend &amp; Variance)
                        </div>
                        @if (empty($selected['cost_breakdown']))
                            <p class="text-xs ww-text-muted py-4 text-center">No cost BOQ lines or expense vouchers recorded for this project yet.</p>
                        @else
                            <div class="overflow-x-auto">
                                <table class="ww-table w-full text-xs text-left border-collapse">
                                    <thead>
                                        <tr>
                                            <th class="py-1.5 pr-2">Cost Category</th>
                                            <th class="py-1.5 pr-2 text-right">Budgeted</th>
                                            <th class="py-1.5 pr-2 text-right">Actual Spent</th>
                                            <th class="py-1.5 text-right">Variance</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($selected['cost_breakdown'] as $c)
                                            <tr>
                                                <td class="py-2 pr-2 font-medium">{{ $c['category'] }}</td>
                                                <td class="py-2 pr-2 text-right">Rs. {{ number_format($c['budget'], 0) }}</td>
                                                <td class="py-2 pr-2 text-right">Rs. {{ number_format($c['actual'], 0) }}</td>
                                                <td class="py-2 text-right font-semibold {{ $c['variance'] >= 0 ? 'ww-text-success' : 'ww-text-danger' }}">
                                                    {{ $c['variance'] >= 0 ? '+' : '' }}Rs. {{ number_format($c['variance'], 0) }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </x-filament::section>
        @endif
    </div>
</x-filament-widgets::widget>
