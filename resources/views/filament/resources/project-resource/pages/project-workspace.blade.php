<x-filament-panels::page>
    @php
        /** @var \App\Models\Project $project */
        $project = $this->record->loadMissing([
            'projectLandOwners.landOwner',
            'ownerPayments.expenseVoucher',
            'lots.salesReservations',
            'blockOutPlans',
            'regulatoryApprovals',
            'developmentPlans',
            'costItems',
            'deedTransfers',
        ]);
        $stages = \App\Models\Project::STAGES;
        $stageKeys = array_keys($stages);
        $currentStage = (string) ($project->lifecycle_stage ?: \App\Models\Project::stageFromLegacyStatus($project->status));
        $currentIdx = array_search($currentStage, $stageKeys, true);
        $checklist = $this->checklist;
        $nextStageKey = \App\Services\ProjectWorkflowService::nextStage($currentStage);
        $nextStageLabel = $nextStageKey ? ($stages[$nextStageKey] ?? $nextStageKey) : null;

        $totalLots = $project->lots->count();
        $availableLots = $project->lots->where('status', 'Available')->count();
        $reservedLots = $project->lots->where('status', 'Reserved')->count();
        $soldLots = $project->lots->where('status', 'Sold')->count();
        $ownerScheduled = (float) $project->ownerPayments->where('status', '!=', 'Cancelled')->sum('amount');
        $ownerDisbursed = (float) $project->ownerPayments->where('status', 'Disbursed')->sum('amount');
    @endphp

    <div class="space-y-6">
        {{-- 7-Stage Project Lifecycle Stepper --}}
        <x-filament::section>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-4">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-primary-600 dark:text-primary-400">
                        {{ $project->code }} &bull; {{ $project->branch }} Branch
                    </div>
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white">{{ $project->name }}</h2>
                    <div class="text-xs text-gray-500 dark:text-gray-400">
                        {{ $project->location ?: $project->district ?: 'Location not set' }} &bull;
                        {{ number_format((float) $project->total_perches, 2) }} Perches
                        ({{ (int) $project->extent_acres }}A {{ (int) $project->extent_roods }}R {{ number_format((float) $project->extent_perches, 2) }}P)
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    @if ($nextStageLabel)
                        <x-filament::button
                            wire:click="advanceStage"
                            color="{{ $checklist['ready'] ? 'success' : 'gray' }}"
                            icon="heroicon-o-arrow-right"
                            icon-position="after"
                        >
                            Move to {{ $nextStageLabel }}
                        </x-filament::button>
                    @else
                        <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300">
                            Project Closed
                        </span>
                    @endif
                </div>
            </div>

            <div class="ww-grid-7">
                @foreach ($stages as $key => $label)
                    @php
                        $idx = array_search($key, $stageKeys, true);
                        $isDone = $currentIdx !== false && $idx < $currentIdx;
                        $isCurrent = $key === $currentStage;
                        $isViewing = $key === $activeStage;
                        $btnClass = $isViewing
                            ? 'ww-state-primary'
                            : ($isDone ? 'ww-state-success' : 'ww-card');
                    @endphp
                    <button
                        type="button"
                        wire:click="selectStage('{{ $key }}')"
                        class="rounded-xl p-2.5 text-left transition {{ $btnClass }}"
                    >
                        <div class="flex items-center justify-between gap-1">
                            <span class="text-[11px] font-bold {{ $isDone ? 'ww-text-success' : ($isCurrent ? 'text-primary-600' : 'ww-text-muted') }}">
                                {{ $isDone ? '✓ Done' : ($isCurrent ? '● Active' : 'Step ' . ($idx + 1)) }}
                            </span>
                        </div>
                        <div class="mt-1 truncate text-xs font-semibold ww-text">
                            {{ preg_replace('/^\d+\.\s*/', '', $label) }}
                        </div>
                    </button>
                @endforeach
            </div>
        </x-filament::section>

        {{-- Current Stage Readiness Checklist --}}
        @if ($activeStage === $currentStage && ! empty($checklist['items']))
            <x-filament::section heading="Stage Checklist — What's Needed Before Moving On">
                <div class="grid grid-cols-1 gap-2 sm:grid-cols-3">
                    @foreach ($checklist['items'] as $item)
                        <div class="flex items-start gap-2.5 rounded-lg p-3 {{ $item['passed'] ? 'ww-state-success' : 'ww-state-warning' }}">
                            <span class="mt-0.5 text-sm font-bold {{ $item['passed'] ? 'ww-text-success' : 'ww-text-warning' }}">
                                {{ $item['passed'] ? '✓' : '○' }}
                            </span>
                            <div class="min-w-0">
                                <div class="text-xs font-semibold ww-text">{{ $item['label'] }}</div>
                                <div class="text-[11px] ww-text-muted">{{ $item['detail'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </x-filament::section>
        @endif

        {{-- STAGE 1: LAND FOUND --}}
        @if ($activeStage === 'Land_Found')
            <x-filament::section heading="Stage 1: Land Found & Initial Intake">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-3 text-sm">
                    <div>
                        <div class="text-xs text-gray-500">Property Name (Deed)</div>
                        <div class="font-semibold">{{ $project->property_name_as_per_deed ?: '—' }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500">District / Local Authority</div>
                        <div class="font-semibold">{{ $project->district ?: '—' }} / {{ $project->local_authority ?: '—' }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500">Asking / Negotiated Land Price</div>
                        <div class="font-semibold">Rs. {{ number_format((float) ($project->total_land_price ?: $project->total_purchase_price), 2) }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500">Primary Land Owner</div>
                        <div class="font-semibold">{{ $project->landowner_name ?: '—' }} {{ $project->landowner_phone ? '• ' . $project->landowner_phone : '' }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500">Introducer</div>
                        <div class="font-semibold">{{ $project->introducer?->name ?: ($project->introducer_name ?: '—') }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500">Survey Plan #</div>
                        <div class="font-semibold">{{ $project->plan_number ?: 'Not uploaded yet' }}</div>
                    </div>
                </div>
            </x-filament::section>
        @endif

        {{-- STAGE 2: FEASIBILITY --}}
        @if ($activeStage === 'Feasibility')
            <x-filament::section heading="Stage 2: Feasibility, Cost BOQ & ROI">
                <div class="grid grid-cols-2 gap-3 lg:grid-cols-5 mb-4">
                    <div class="rounded-lg border border-gray-200 dark:border-white/10 p-3">
                        <div class="text-xs text-gray-500">Land Cost</div>
                        <div class="mt-1 font-bold">Rs. {{ number_format((float) ($project->total_land_price ?: $project->total_purchase_price), 0) }}</div>
                    </div>
                    <div class="rounded-lg border border-gray-200 dark:border-white/10 p-3">
                        <div class="text-xs text-gray-500">Total Est. Cost</div>
                        <div class="mt-1 font-bold">Rs. {{ number_format((float) $project->total_estimated_cost, 0) }}</div>
                    </div>
                    <div class="rounded-lg border border-gray-200 dark:border-white/10 p-3">
                        <div class="text-xs text-gray-500">Projected Sales</div>
                        <div class="mt-1 font-bold text-info-600">Rs. {{ number_format((float) $project->total_projected_sales, 0) }}</div>
                    </div>
                    <div class="rounded-lg border border-gray-200 dark:border-white/10 p-3">
                        <div class="text-xs text-gray-500">Projected Profit</div>
                        <div class="mt-1 font-bold text-emerald-600">Rs. {{ number_format((float) $project->projected_profit, 0) }}</div>
                    </div>
                    <div class="rounded-lg border border-gray-200 dark:border-white/10 p-3">
                        <div class="text-xs text-gray-500">ROI on Cost</div>
                        <div class="mt-1 font-bold text-primary-600">{{ number_format((float) $project->roi_on_cost, 2) }}%</div>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2">
                    <x-filament::button wire:click="loadCostTemplate" color="warning" icon="heroicon-o-calculator" size="sm">
                        Load 21-Section Cost Template
                    </x-filament::button>
                    <x-filament::button
                        tag="a"
                        href="{{ \App\Filament\Resources\ProjectResource::getUrl('feasibility', ['record' => $project->id]) }}"
                        color="primary"
                        icon="heroicon-o-chart-bar"
                        size="sm"
                    >
                        Open Feasibility &amp; Variance Sheet
                    </x-filament::button>
                </div>
            </x-filament::section>
        @endif

        {{-- STAGE 3: APPROVAL --}}
        @if ($activeStage === 'Approval')
            <x-filament::section heading="Stage 3: Role-Gated Approval Sign-Off">
                <div class="mb-4 text-sm">
                    Current Sign-Off Stage:
                    <span class="ml-1 inline-flex rounded-full bg-primary-100 px-2.5 py-0.5 text-xs font-bold text-primary-700 dark:bg-primary-950 dark:text-primary-300">
                        {{ $project->approval_stage ?: 'Draft' }}
                    </span>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-4 mb-4 text-xs">
                    <div class="rounded-lg border p-3 {{ $project->assistant_manager_approved_at ? 'border-emerald-300 bg-emerald-50/50 dark:bg-emerald-950/20' : 'border-gray-200 dark:border-white/10' }}">
                        <div class="font-semibold">1. Submitted / AM Review</div>
                        <div class="mt-1 text-gray-500">{{ $project->assistant_manager_approved_at?->format('d M Y H:i') ?: 'Pending' }}</div>
                    </div>
                    <div class="rounded-lg border p-3 {{ $project->accounts_manager_approved_at ? 'border-emerald-300 bg-emerald-50/50 dark:bg-emerald-950/20' : 'border-gray-200 dark:border-white/10' }}">
                        <div class="font-semibold">2. Accounts Audit</div>
                        <div class="mt-1 text-gray-500">{{ $project->accounts_manager_approved_at?->format('d M Y H:i') ?: 'Pending' }}</div>
                    </div>
                    <div class="rounded-lg border p-3 {{ $project->branch_manager_approved_at ? 'border-emerald-300 bg-emerald-50/50 dark:bg-emerald-950/20' : 'border-gray-200 dark:border-white/10' }}">
                        <div class="font-semibold">3. Branch Manager</div>
                        <div class="mt-1 text-gray-500">{{ $project->branch_manager_approved_at?->format('d M Y H:i') ?: 'Pending' }}</div>
                    </div>
                    <div class="rounded-lg border p-3 {{ $project->director_approved_at ? 'border-emerald-300 bg-emerald-50/50 dark:bg-emerald-950/20' : 'border-gray-200 dark:border-white/10' }}">
                        <div class="font-semibold">4. Director Final</div>
                        <div class="mt-1 text-gray-500">{{ $project->director_approved_at?->format('d M Y H:i') ?: 'Pending' }}</div>
                    </div>
                </div>

                @if ($project->approval_stage !== 'Director Approved')
                    <div class="flex flex-wrap gap-2">
                        <x-filament::button wire:click="approveCurrentTier" color="success" icon="heroicon-o-check-circle">
                            {{ ($project->approval_stage ?: 'Draft') === 'Draft' ? 'Submit for Approval' : 'Approve Next Tier' }}
                        </x-filament::button>
                        @if (auth()->user()?->hasAnyRole(['Super Admin', 'Director']))
                            <x-filament::button wire:click="grantDirectorApproval" color="primary" icon="heroicon-o-shield-check">
                                Grant Director Final Approval
                            </x-filament::button>
                        @endif
                        {{ $this->rejectApprovalAction }}
                    </div>
                @endif
            </x-filament::section>
        @endif

        {{-- STAGE 4: BUY THE LAND (OWNERS, DEED & DEDICATED OWNER PAYMENT SCHEDULE) --}}
        @if ($activeStage === 'Buying_Land')
            <div class="space-y-4">
                <x-filament::section heading="Stage 4: Land Acquisition & Co-Owners">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-4 text-sm mb-4">
                        <div>
                            <div class="text-xs text-gray-500">Purchase Price</div>
                            <div class="font-bold">Rs. {{ number_format((float) ($project->total_land_price ?: $project->total_purchase_price), 2) }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500">Deed # / Plan #</div>
                            <div class="font-semibold">{{ $project->deed_number ?: 'Pending' }} / {{ $project->plan_number ?: 'Pending' }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500">Scheduled to Owners</div>
                            <div class="font-bold text-info-600">Rs. {{ number_format($ownerScheduled, 2) }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500">Disbursed (Expense Vouchers)</div>
                            <div class="font-bold text-emerald-600">Rs. {{ number_format($ownerDisbursed, 2) }}</div>
                        </div>
                    </div>

                    @if ($project->projectLandOwners->isNotEmpty())
                        <div class="flex flex-wrap gap-2">
                            @foreach ($project->projectLandOwners as $co)
                                <span class="rounded-lg border border-gray-200 dark:border-white/10 bg-gray-50 dark:bg-white/5 px-3 py-1.5 text-xs">
                                    <strong>{{ $co->landOwner?->name ?? 'Owner' }}</strong> &mdash; {{ number_format((float) $co->ownership_share_pct, 2) }}% share
                                </span>
                            @endforeach
                        </div>
                    @endif
                </x-filament::section>

                <x-filament::section heading="Owner Payment Schedule (Staged Tranches & Co-Owner Splits)">
                    <x-slot name="headerEnd">
                        {{ $this->addOwnerTrancheAction }}
                    </x-slot>

                    @if ($project->ownerPayments->isEmpty())
                        <div class="rounded-lg border border-dashed border-gray-300 dark:border-white/15 p-6 text-center text-sm text-gray-500">
                            No owner payment tranches scheduled yet. Click <strong>Add Payment Tranche</strong> to schedule staged payments split across co-owners.
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="border-b border-gray-200 dark:border-white/10 text-gray-500 uppercase">
                                    <tr>
                                        <th class="py-2 pr-3">Tranche</th>
                                        <th class="py-2 pr-3">Land Owner</th>
                                        <th class="py-2 pr-3">Share</th>
                                        <th class="py-2 pr-3">Due Date</th>
                                        <th class="py-2 pr-3">Amount (Rs.)</th>
                                        <th class="py-2 pr-3">Status</th>
                                        <th class="py-2 pr-3">Expense Voucher</th>
                                        <th class="py-2 text-right">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                                    @foreach ($project->ownerPayments as $pay)
                                        <tr>
                                            <td class="py-2.5 pr-3 font-semibold text-gray-900 dark:text-white">
                                                #{{ $pay->tranche_number }} {{ $pay->tranche_name }}
                                            </td>
                                            <td class="py-2.5 pr-3">{{ $pay->owner_name }}</td>
                                            <td class="py-2.5 pr-3">{{ number_format((float) $pay->share_pct, 2) }}%</td>
                                            <td class="py-2.5 pr-3">{{ $pay->due_date?->format('d M Y') ?: '—' }}</td>
                                            <td class="py-2.5 pr-3 font-bold">Rs. {{ number_format((float) $pay->amount, 2) }}</td>
                                            <td class="py-2.5 pr-3">
                                                <span class="rounded-full px-2 py-0.5 text-[11px] font-semibold {{ $pay->status === 'Disbursed' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300' }}">
                                                    {{ $pay->status }}
                                                </span>
                                            </td>
                                            <td class="py-2.5 pr-3">
                                                @if ($pay->expenseVoucher)
                                                    <a
                                                        href="{{ \App\Filament\Resources\ExpenseVoucherResource::getUrl('edit', ['record' => $pay->expenseVoucher->id]) }}"
                                                        class="font-semibold text-primary-600 hover:underline"
                                                    >
                                                        {{ $pay->expenseVoucher->voucher_no }}
                                                    </a>
                                                @else
                                                    <span class="text-gray-400">Auto-created on disbursement</span>
                                                @endif
                                            </td>
                                            <td class="py-2.5 text-right">
                                                @if ($pay->status === 'Scheduled')
                                                    {{ ($this->disburseOwnerPaymentAction)(['payment' => $pay->id]) }}
                                                @else
                                                    <span class="text-emerald-600 font-medium">Paid {{ $pay->paid_at?->format('d M Y') }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </x-filament::section>
            </div>
        @endif

        {{-- STAGE 5: DEVELOP --}}
        @if ($activeStage === 'Developing')
            <x-filament::section heading="Stage 5: Block-Out Plan, Approvals & Development Works">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-3 text-sm mb-4">
                    <div class="rounded-lg border border-gray-200 dark:border-white/10 p-3">
                        <div class="text-xs text-gray-500">Block-Out Plans &amp; Subdivided Lots</div>
                        <div class="mt-1 font-bold">{{ $project->blockOutPlans->count() }} Plan(s) &bull; {{ $totalLots }} Lot(s)</div>
                        <div class="mt-2">
                            @php $latestPlan = $project->blockOutPlans->sortByDesc('id')->first(); @endphp
                            <a
                                href="{{ $latestPlan ? \App\Filament\Resources\BlockOutPlanResource::getUrl('edit', ['record' => $latestPlan->id]) : \App\Filament\Resources\BlockOutPlanResource::getUrl('create', ['project_id' => $project->id]) }}"
                                class="text-xs font-semibold text-primary-600 hover:underline"
                            >
                                {{ $latestPlan ? 'Edit Block-Out Plan & Lot Prices →' : 'Create Block-Out Plan →' }}
                            </a>
                        </div>
                    </div>
                    <div class="rounded-lg border border-gray-200 dark:border-white/10 p-3">
                        <div class="text-xs text-gray-500">Regulatory Approvals</div>
                        <div class="mt-1 font-bold">
                            {{ $project->regulatoryApprovals->where('status', 'Approved')->count() }} / {{ $project->regulatoryApprovals->count() }} Cleared
                        </div>
                    </div>
                    <div class="rounded-lg border border-gray-200 dark:border-white/10 p-3">
                        <div class="text-xs text-gray-500">Development Milestones</div>
                        <div class="mt-1 font-bold">{{ $project->developmentPlans->count() }} Milestone(s)</div>
                    </div>
                </div>
            </x-filament::section>
        @endif

        {{-- STAGE 6: SELL LOTS (VISUAL INTERACTIVE LOT GRID) --}}
        @if ($activeStage === 'Selling')
            <x-filament::section heading="Stage 6: Visual Lot Grid & Live Sales">
                <x-slot name="headerEnd">
                    <x-filament::button
                        wire:click="togglePublishToWebsite"
                        color="{{ $project->publish_to_website ? 'success' : 'gray' }}"
                        size="xs"
                    >
                        {{ $project->publish_to_website ? 'Published on Website' : 'Hidden from Website' }}
                    </x-filament::button>
                </x-slot>

                <div class="flex flex-wrap items-center gap-4 mb-4 text-xs">
                    <span class="inline-flex items-center gap-1.5"><span class="h-3 w-3 rounded-full bg-emerald-500"></span> Available: <strong>{{ $availableLots }}</strong></span>
                    <span class="inline-flex items-center gap-1.5"><span class="h-3 w-3 rounded-full bg-amber-500"></span> Reserved: <strong>{{ $reservedLots }}</strong></span>
                    <span class="inline-flex items-center gap-1.5"><span class="h-3 w-3 rounded-full bg-slate-500"></span> Sold: <strong>{{ $soldLots }}</strong></span>
                </div>

                @if ($project->lots->isEmpty())
                    <div class="rounded-lg border border-dashed border-gray-300 dark:border-white/15 p-6 text-center text-sm text-gray-500">
                        No lots yet. Create a Block-Out Plan in Stage 5 to add subdivided lots.
                    </div>
                @else
                    <div class="ww-grid-5">
                        @foreach ($project->lots->sortBy('lot_number') as $lot)
                            @php
                                $activeSale = $lot->salesReservations->whereNotIn('status', ['Cancelled', 'Resold'])->sortByDesc('id')->first();
                                $tileClass = match ($lot->status) {
                                    'Available' => 'ww-state-success',
                                    'Reserved' => 'ww-state-warning',
                                    default => 'ww-card-muted',
                                };
                                $extent = (float) ($lot->lot_extent ?: $lot->extent_pcs);
                                $perchPrice = (float) ($lot->perch_price ?: $lot->price_per_perch);
                            @endphp
                            <div class="rounded-xl p-3 flex flex-col justify-between {{ $tileClass }}">
                                <div>
                                    <div class="flex items-center justify-between gap-1">
                                        <span class="font-bold text-sm ww-text">{{ $lot->lot_number }}</span>
                                        <span class="text-[10px] font-bold uppercase ww-text-muted">{{ $lot->status }}</span>
                                    </div>
                                    <div class="mt-1 text-xs ww-text-muted">
                                        {{ number_format($extent, 2) }} Pcs &bull; Rs. {{ number_format($perchPrice, 0) }}/Pc
                                    </div>
                                    @if ($activeSale)
                                        <div class="mt-1 truncate text-[11px] font-medium ww-text-muted">
                                            {{ $activeSale->customer_name }}
                                        </div>
                                    @endif
                                </div>
                                <div class="mt-3">
                                    @if ($lot->status === 'Available' && \App\Filament\Resources\ProjectReservationResource::canCreate())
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
                        @endforeach
                    </div>
                @endif
            </x-filament::section>
        @endif

        {{-- STAGE 7: CLOSE --}}
        @if ($activeStage === 'Closed')
            <x-filament::section heading="Stage 7: Project Closure & Final Handover Summary">
                <div class="grid grid-cols-2 gap-3 lg:grid-cols-4 text-sm">
                    <div class="rounded-lg border border-gray-200 dark:border-white/10 p-3">
                        <div class="text-xs text-gray-500">Lots Sold</div>
                        <div class="mt-1 font-bold">{{ $soldLots }} / {{ $totalLots }}</div>
                    </div>
                    <div class="rounded-lg border border-gray-200 dark:border-white/10 p-3">
                        <div class="text-xs text-gray-500">Deeds Handed Over</div>
                        <div class="mt-1 font-bold">{{ $project->deedTransfers->whereNotNull('issued_date')->count() }} / {{ $soldLots }}</div>
                    </div>
                    <div class="rounded-lg border border-gray-200 dark:border-white/10 p-3">
                        <div class="text-xs text-gray-500">Projected Net Profit</div>
                        <div class="mt-1 font-bold text-emerald-600">Rs. {{ number_format((float) $project->projected_profit, 0) }}</div>
                    </div>
                    <div class="rounded-lg border border-gray-200 dark:border-white/10 p-3">
                        <div class="text-xs text-gray-500">Final ROI on Cost</div>
                        <div class="mt-1 font-bold text-primary-600">{{ number_format((float) $project->roi_on_cost, 2) }}%</div>
                    </div>
                </div>
            </x-filament::section>
        @endif
    </div>

    <x-filament-actions::modals />
</x-filament-panels::page>
