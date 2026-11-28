<x-filament-widgets::widget>
    <x-filament::section heading="Marketing ROI & Ad Spend Analytics (CPL & CPS)">
        <div class="grid grid-cols-2 md:grid-cols-5 gap-3 mb-4">
            <div class="p-3 rounded-lg bg-gray-50 dark:bg-gray-800/60">
                <div class="text-xs text-gray-500">Total Marketing Spend</div>
                <div class="text-base font-bold">Rs. {{ number_format($overall['spend'] ?? 0, 2) }}</div>
            </div>
            <div class="p-3 rounded-lg bg-gray-50 dark:bg-gray-800/60">
                <div class="text-xs text-gray-500">CRM Customers / Leads</div>
                <div class="text-base font-bold">{{ $overall['leads'] ?? 0 }}</div>
            </div>
            <div class="p-3 rounded-lg bg-gray-50 dark:bg-gray-800/60">
                <div class="text-xs text-gray-500">Confirmed / Closed Sales</div>
                <div class="text-base font-bold text-emerald-500">{{ $overall['sales'] ?? 0 }}</div>
            </div>
            <div class="p-3 rounded-lg bg-gray-50 dark:bg-gray-800/60">
                <div class="text-xs text-gray-500">Blended Cost / Lead (CPL)</div>
                <div class="text-base font-bold">Rs. {{ number_format($overall['cpl'] ?? 0, 2) }}</div>
            </div>
            <div class="p-3 rounded-lg bg-gray-50 dark:bg-gray-800/60">
                <div class="text-xs text-gray-500">Blended Cost / Sale (CPS)</div>
                <div class="text-base font-bold">Rs. {{ number_format($overall['cps'] ?? 0, 2) }}</div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="overflow-x-auto">
                <div class="text-xs font-semibold uppercase text-gray-500 mb-2">Per-Channel Marketing ROI</div>
                <table class="w-full text-xs text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-700 text-gray-500">
                            <th class="py-1.5">Channel</th>
                            <th class="py-1.5 text-right">Spend</th>
                            <th class="py-1.5 text-right">Leads</th>
                            <th class="py-1.5 text-right">Sales</th>
                            <th class="py-1.5 text-right">CPL</th>
                            <th class="py-1.5 text-right">CPS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($channelMetrics as $row)
                            <tr class="border-b border-gray-100 dark:border-gray-800">
                                <td class="py-1.5 font-medium">{{ $row['channel'] }}</td>
                                <td class="py-1.5 text-right">Rs. {{ number_format($row['ad_spend'], 0) }}</td>
                                <td class="py-1.5 text-right">{{ $row['leads'] }}</td>
                                <td class="py-1.5 text-right">{{ $row['sales'] }}</td>
                                <td class="py-1.5 text-right">{{ $row['cpl'] !== null ? 'Rs. ' . number_format($row['cpl'], 0) : '—' }}</td>
                                <td class="py-1.5 text-right">{{ $row['cps'] !== null ? 'Rs. ' . number_format($row['cps'], 0) : '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-3 text-center text-gray-500">No approved marketing spend vouchers logged yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="overflow-x-auto">
                <div class="text-xs font-semibold uppercase text-gray-500 mb-2">Per-Project Approved Expense Spend</div>
                <table class="w-full text-xs text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-700 text-gray-500">
                            <th class="py-1.5">Project</th>
                            <th class="py-1.5 text-right">Approved Spend</th>
                            <th class="py-1.5 text-right">Confirmed Sales</th>
                            <th class="py-1.5 text-right">CPS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($projectSpend as $row)
                            <tr class="border-b border-gray-100 dark:border-gray-800">
                                <td class="py-1.5 font-medium">{{ $row['project_name'] }}</td>
                                <td class="py-1.5 text-right">Rs. {{ number_format($row['ad_spend'], 0) }}</td>
                                <td class="py-1.5 text-right">{{ $row['sales'] }}</td>
                                <td class="py-1.5 text-right">{{ $row['cps'] !== null ? 'Rs. ' . number_format($row['cps'], 0) : '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-3 text-center text-gray-500">No approved project vouchers logged yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
