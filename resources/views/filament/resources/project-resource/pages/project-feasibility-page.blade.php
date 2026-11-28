<x-filament-panels::page>
    @php
        $summary = $report['summary'] ?? [];
        $tab1 = $report['tab1_cost_estimate'] ?? [];
        $tab2 = $report['tab2_development_plan'] ?? [];
        $tab3 = $report['tab3_sales_report'] ?? [];
        $tab4 = $report['tab4_financial_report'] ?? [];
        $tab5 = $report['tab5_costing_marketing'] ?? [];
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
        <div class="p-4 rounded-xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800">
            <div class="text-xs text-gray-500 uppercase">Total Budgeted Cost</div>
            <div class="text-xl font-bold mt-1">Rs. {{ number_format((float) ($summary['total_budgeted_cost'] ?? 0), 2) }}</div>
        </div>
        <div class="p-4 rounded-xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800">
            <div class="text-xs text-gray-500 uppercase">Actual Approved Spend</div>
            <div class="text-xl font-bold mt-1 text-amber-500">Rs. {{ number_format((float) ($summary['total_actual_cost'] ?? 0), 2) }}</div>
        </div>
        <div class="p-4 rounded-xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800">
            <div class="text-xs text-gray-500 uppercase">Budget Variance</div>
            <div class="text-xl font-bold mt-1 {{ ($summary['total_variance_amount'] ?? 0) >= 0 ? 'text-emerald-500' : 'text-rose-500' }}">
                Rs. {{ number_format((float) ($summary['total_variance_amount'] ?? 0), 2) }}
                ({{ number_format((float) ($summary['total_variance_pct'] ?? 0), 1) }}%)
            </div>
        </div>
        <div class="p-4 rounded-xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800">
            <div class="text-xs text-gray-500 uppercase">Projected Profit After Finance</div>
            <div class="text-xl font-bold mt-1 text-emerald-500">Rs. {{ number_format((float) ($tab4['profit_after_finance'] ?? 0), 2) }}</div>
        </div>
    </div>

    <div class="flex flex-wrap gap-2 mb-4">
        @foreach([
            'tab1' => '1. Cost Estimate & Variance',
            'tab2' => '2. Development Plan',
            'tab3' => '3. Sales Report',
            'tab4' => '4. Financial Report & 5Y EP',
            'tab5' => '5. Costing & Marketing Summary',
        ] as $key => $label)
            <button
                type="button"
                wire:click="$set('activeTab', '{{ $key }}')"
                class="px-4 py-2 rounded-lg text-sm font-semibold border transition {{ $activeTab === $key ? 'bg-red-600 text-white border-red-600' : 'bg-white dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-gray-700 dark:text-gray-200' }}"
            >
                {{ $label }}
            </button>
        @endforeach
    </div>

    @if($activeTab === 'tab1')
        <x-filament::section heading="21-Section Cost Estimate vs. Approved Expense Vouchers">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-700 text-xs uppercase text-gray-500">
                            <th class="py-2 px-3">Category / Item</th>
                            <th class="py-2 px-3 text-right">Budgeted (LKR)</th>
                            <th class="py-2 px-3 text-right">Actual Vouchers (LKR)</th>
                            <th class="py-2 px-3 text-right">Variance (LKR)</th>
                            <th class="py-2 px-3 text-right">Per Perch (LKR)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tab1 as $cat)
                            <tr class="bg-gray-50 dark:bg-gray-800/60 font-semibold border-b border-gray-200 dark:border-gray-700">
                                <td class="py-2 px-3">{{ $cat['code'] }} — {{ $cat['name'] }}</td>
                                <td class="py-2 px-3 text-right">{{ number_format($cat['budgeted_total'], 2) }}</td>
                                <td class="py-2 px-3 text-right">{{ number_format($cat['actual_total'], 2) }}</td>
                                <td class="py-2 px-3 text-right {{ $cat['variance_amount'] >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ number_format($cat['variance_amount'], 2) }}
                                </td>
                                <td class="py-2 px-3 text-right">{{ number_format($cat['cost_per_perch'], 2) }}</td>
                            </tr>
                            @foreach($cat['items'] as $item)
                                <tr class="border-b border-gray-100 dark:border-gray-800 text-xs">
                                    <td class="py-1.5 px-6 text-gray-600 dark:text-gray-300">{{ $item['item_name'] }}</td>
                                    <td class="py-1.5 px-3 text-right">{{ number_format($item['budgeted_amount'], 2) }}</td>
                                    <td class="py-1.5 px-3 text-right">{{ number_format($item['actual_amount'], 2) }}</td>
                                    <td class="py-1.5 px-3 text-right">{{ number_format($item['variance_amount'], 2) }}</td>
                                    <td class="py-1.5 px-3 text-right">{{ number_format($item['cost_per_perch_cache'], 2) }}</td>
                                </tr>
                            @endforeach
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-gray-500">No cost items added yet. Click "Load 21-Section Cost Template" above to initialize.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-filament::section>
    @elseif($activeTab === 'tab2')
        <x-filament::section heading="Monthly Development Phasing & Cash Outflows">
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-700 text-gray-500 uppercase">
                            <th class="py-2 px-2">Activity</th>
                            <th class="py-2 px-2 text-right">Budget</th>
                            @for($m = 1; $m <= ($tab2['months_count'] ?? 9); $m++)
                                <th class="py-2 px-2 text-right">M{{ $m }} (%)</th>
                            @endfor
                            <th class="py-2 px-2 text-right">Row Sum</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tab2['rows'] ?? [] as $row)
                            <tr class="border-b border-gray-100 dark:border-gray-800">
                                <td class="py-2 px-2 font-medium">{{ $row['title'] }}</td>
                                <td class="py-2 px-2 text-right">{{ number_format($row['budgeted_amount'], 0) }}</td>
                                @for($m = 1; $m <= ($tab2['months_count'] ?? 9); $m++)
                                    <td class="py-2 px-2 text-right">{{ number_format($row['months'][$m] ?? 0, 1) }}%</td>
                                @endfor
                                <td class="py-2 px-2 text-right font-bold {{ $row['is_valid_100'] ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ number_format($row['total_pct'], 1) }}%
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="12" class="py-6 text-center text-gray-500">No monthly development schedule rows configured.</td></tr>
                        @endforelse
                        <tr class="bg-gray-50 dark:bg-gray-800/60 font-bold">
                            <td class="py-2 px-2">Monthly Cash Outflow (LKR)</td>
                            <td class="py-2 px-2"></td>
                            @for($m = 1; $m <= ($tab2['months_count'] ?? 9); $m++)
                                <td class="py-2 px-2 text-right">{{ number_format($tab2['monthly_cash_outflows'][$m] ?? 0, 0) }}</td>
                            @endfor
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </x-filament::section>
    @elseif($activeTab === 'tab3')
        <x-filament::section heading="Extent, Lot Inventory & Sales Valuation Report">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                <div><span class="text-gray-500">Total Extent:</span> <strong>{{ number_format($tab3['total_perches'] ?? 0, 2) }} Pcs</strong></div>
                <div><span class="text-gray-500">Reserves Deducted:</span> <strong>{{ number_format($tab3['reservations_perches'] ?? 0, 2) }} Pcs</strong></div>
                <div><span class="text-gray-500">Salable Extent:</span> <strong>{{ number_format($tab3['saleable_perches'] ?? 0, 2) }} Pcs</strong></div>
                <div><span class="text-gray-500">Avg Cost / Perch:</span> <strong>Rs. {{ number_format($tab3['avg_cost_per_perch'] ?? 0, 2) }}</strong></div>
                <div><span class="text-gray-500">Total Selling Value:</span> <strong>Rs. {{ number_format($tab3['total_selling_value'] ?? 0, 2) }}</strong></div>
                <div><span class="text-gray-500">Avg Selling Price / Pcs:</span> <strong>Rs. {{ number_format($tab3['avg_selling_price_per_perch'] ?? 0, 2) }}</strong></div>
                <div><span class="text-gray-500">Gross Profit:</span> <strong class="text-emerald-500">Rs. {{ number_format($tab3['gross_profit'] ?? 0, 2) }}</strong></div>
                <div><span class="text-gray-500">Lots (Avail / Res / Sold):</span> <strong>{{ $tab3['lot_summary']['available'] ?? 0 }} / {{ $tab3['lot_summary']['reserved'] ?? 0 }} / {{ $tab3['lot_summary']['sold'] ?? 0 }}</strong></div>
            </div>
        </x-filament::section>
    @elseif($activeTab === 'tab4')
        <x-filament::section heading="Financial Performance, ROI & 5-Year Easy Payment Schedule">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4 text-sm">
                <div><span class="text-gray-500">ROI on Cost (Overall):</span> <strong>{{ number_format($tab4['roi_before_finance']['on_cost_pct'] ?? 0, 2) }}%</strong></div>
                <div><span class="text-gray-500">ROI on Sales (Overall):</span> <strong>{{ number_format($tab4['roi_before_finance']['on_sales_pct'] ?? 0, 2) }}%</strong></div>
                <div><span class="text-gray-500">Monthly ROI on Cost:</span> <strong>{{ number_format($tab4['roi_before_finance']['monthly_on_cost_pct'] ?? 0, 2) }}%</strong></div>
                <div><span class="text-gray-500">Net EP Interest:</span> <strong class="text-emerald-500">Rs. {{ number_format($tab4['ep_summary']['net_ep_interest'] ?? 0, 2) }}</strong></div>
            </div>
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-gray-700 text-xs uppercase text-gray-500">
                        <th class="py-2 px-3">Year</th>
                        <th class="py-2 px-3 text-right">Real Est. Inc. (LKR)</th>
                        <th class="py-2 px-3 text-right">EP Income Rental (LKR)</th>
                        <th class="py-2 px-3 text-right">EP Income Interest (LKR)</th>
                        <th class="py-2 px-3 text-right">Total Income (LKR)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tab4['five_year_income_table'] ?? [] as $row)
                        <tr class="border-b border-gray-100 dark:border-gray-800">
                            <td class="py-2 px-3 font-semibold">Year {{ $row['year'] }}</td>
                            <td class="py-2 px-3 text-right">{{ number_format($row['real_estate_income'], 2) }}</td>
                            <td class="py-2 px-3 text-right">{{ number_format($row['ep_income_rental'], 2) }}</td>
                            <td class="py-2 px-3 text-right">{{ number_format($row['ep_income_interest'], 2) }}</td>
                            <td class="py-2 px-3 text-right font-bold">{{ number_format($row['total'], 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </x-filament::section>
    @else
        <x-filament::section heading="5-Group High-Level Cost Summary & Sales Mix">
            <table class="w-full text-sm text-left border-collapse mb-4">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-gray-700 text-xs uppercase text-gray-500">
                        <th class="py-2 px-3">Cost Group</th>
                        <th class="py-2 px-3 text-right">Budgeted (LKR)</th>
                        <th class="py-2 px-3 text-right">Actual (LKR)</th>
                        <th class="py-2 px-3 text-right">Variance (LKR)</th>
                        <th class="py-2 px-3 text-right">Cost / Perch (LKR)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tab5['cost_groups'] ?? [] as $grp)
                        <tr class="border-b border-gray-100 dark:border-gray-800">
                            <td class="py-2 px-3 font-medium">{{ $grp['label'] }}</td>
                            <td class="py-2 px-3 text-right">{{ number_format($grp['budgeted_total'], 2) }}</td>
                            <td class="py-2 px-3 text-right">{{ number_format($grp['actual_total'], 2) }}</td>
                            <td class="py-2 px-3 text-right">{{ number_format($grp['variance_amount'], 2) }}</td>
                            <td class="py-2 px-3 text-right">{{ number_format($grp['per_perch'], 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </x-filament::section>
    @endif
</x-filament-panels::page>
