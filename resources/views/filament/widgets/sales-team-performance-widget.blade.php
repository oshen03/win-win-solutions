<x-filament-widgets::widget>
    <x-filament::section heading="Sales Team Performance & Monthly Target Leaderboard ({{ $month }})">
        <div class="overflow-x-auto">
            <table class="ww-table w-full text-xs text-left border-collapse">
                <thead>
                    <tr class="uppercase">
                        <th class="py-2 pr-3">Code</th>
                        <th class="py-2 pr-3">Officer</th>
                        <th class="py-2 pr-3 text-right">Target (LKR)</th>
                        <th class="py-2 pr-3 text-right">Actual Confirmed (LKR)</th>
                        <th class="py-2 pr-3 text-right">Achievement</th>
                        <th class="py-2 text-right">Commissions Earned</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leaderboard as $row)
                        <tr>
                            <td class="py-2 pr-3 font-bold">{{ $row['employee_code'] }}</td>
                            <td class="py-2 pr-3">{{ $row['name'] }} ({{ $row['designation'] }})</td>
                            <td class="py-2 pr-3 text-right">Rs. {{ number_format($row['target_value'], 0) }}</td>
                            <td class="py-2 pr-3 text-right font-bold ww-text-success">Rs. {{ number_format($row['actual_sales'], 0) }}</td>
                            <td class="py-2 pr-3 text-right">{{ number_format($row['achievement_pct'], 1) }}%</td>
                            <td class="py-2 text-right">Rs. {{ number_format($row['commissions'], 0) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-4 text-center ww-text-muted">No active sales team targets registered for this month.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
