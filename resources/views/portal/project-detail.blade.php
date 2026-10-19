@extends('portal.layout')

@section('title', $project->name . ' | Win Win Solutions Land ERP')

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <a href="{{ route('projects.index') }}" class="text-secondary text-decoration-none small mb-2 d-inline-block">
            <i class="fas fa-arrow-left me-1"></i> Back to Land Projects
        </a>
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div>
                <span class="badge bg-danger bg-opacity-25 text-danger border border-danger border-opacity-50 fw-bold me-2">{{ $project->code }}</span>
                <span class="badge bg-secondary bg-opacity-50 text-white">{{ $project->status }}</span>
                <h1 class="text-white brand-font mt-2 fs-3">{{ $project->name }}</h1>
                <p class="text-secondary small mb-0"><i class="fas fa-map-marker-alt text-winwin-red me-1"></i> {{ $project->location }} | Branch: {{ $project->branch }}</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('projects.download-pdf', $project->id) }}" class="btn btn-danger">
                    <i class="fas fa-file-pdf me-1"></i> Printable Executive PDF
                </a>
                <a href="{{ route('projects.download-excel', $project->id) }}" class="btn btn-success">
                    <i class="fas fa-file-excel me-1"></i> Multi-Sheet Excel (.xlsx)
                </a>
            </div>
        </div>
    </div>

    <!-- Overview Financials Card -->
    <div class="bg-winwin-card p-4 mb-4">
        <h4 class="text-white brand-font mb-3">Project Financial Feasibility Summary</h4>
        <div class="row g-3 text-center">
            <div class="col-6 col-md-3">
                <div class="p-3 rounded bg-dark border border-secondary border-opacity-25">
                    <span class="text-secondary small d-block">Total Land Extent</span>
                    <strong class="text-white fs-5">{{ number_format((float) $project->total_perches, 2) }} Pcs</strong>
                    <div class="text-secondary small">{{ $project->acs }}A {{ $project->rds }}R {{ $project->pcs }}P</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 rounded bg-dark border border-secondary border-opacity-25">
                    <span class="text-secondary small d-block">Saleable Extent</span>
                    <strong class="text-white fs-5">{{ number_format((float) $project->saleable_perches, 2) }} Pcs</strong>
                    <div class="text-winwin-red small">Reservations: {{ number_format((float) $project->total_reservations_perches, 2) }} Pcs</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 rounded bg-dark border border-secondary border-opacity-25">
                    <span class="text-secondary small d-block">Estimated Total Cost</span>
                    <strong class="text-white fs-5">Rs. {{ number_format((float) $project->total_estimated_cost, 0) }}</strong>
                    <div class="text-secondary small">Rs. {{ number_format((float) $project->cost_per_perch, 2) }}/Pc</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 rounded bg-dark border border-secondary border-opacity-25">
                    <span class="text-secondary small d-block">Projected Net Profit</span>
                    <strong class="text-success fs-5">Rs. {{ number_format((float) $project->projected_profit, 0) }}</strong>
                    <div class="text-winwin-red small">ROI: {{ number_format((float) $project->roi_on_cost, 2) }}%</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Subdivided Lots Inventory -->
    <div class="bg-winwin-card p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="text-white brand-font mb-0">Subdivided Lots / Blocks ({{ $project->lots->count() }} Lots)</h4>
            <span class="text-secondary small">Average Selling Price: Rs. {{ number_format((float) $project->avg_selling_price_per_perch, 2) }} / Perch</span>
        </div>

        <div class="table-responsive">
            <table class="table table-dark table-hover mb-0">
                <thead>
                    <tr class="text-secondary small">
                        <th>Lot #</th>
                        <th>Extent (Pcs)</th>
                        <th>Price Per Perch</th>
                        <th>Total Selling Price</th>
                        <th>Status</th>
                        <th>Sales Method</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($project->lots as $lot)
                        <tr>
                            <td class="fw-bold text-white">{{ $lot->lot_number }}</td>
                            <td>{{ number_format((float) $lot->extent_pcs, 2) }} Pcs</td>
                            <td>Rs. {{ number_format((float) $lot->price_per_perch, 2) }}</td>
                            <td class="text-winwin-red fw-bold">Rs. {{ number_format((float) $lot->total_price, 2) }}</td>
                            <td>
                                @if($lot->status === 'Available')
                                    <span class="badge bg-success">Available</span>
                                @elseif($lot->status === 'Reserved')
                                    <span class="badge bg-warning text-dark">Reserved</span>
                                @else
                                    <span class="badge bg-secondary">Sold</span>
                                @endif
                            </td>
                            <td>{{ $lot->sales_method ?: 'Open' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-4">No subdivided lot blocks registered yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Multi-Tier Sign-off Box -->
    <div class="bg-winwin-card p-4">
        <h5 class="text-white brand-font mb-3">Governance & Approval Sign-offs</h5>
        <div class="row g-3 text-center">
            <div class="col-md-3">
                <div class="p-3 rounded bg-dark border border-secondary border-opacity-25">
                    <span class="text-secondary small d-block">Assistant Manager</span>
                    <strong class="text-white small">{{ $project->assistantManager?->name ?? 'Verified' }}</strong>
                    <div class="text-success small mt-1"><i class="fas fa-check-circle"></i> Signed</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3 rounded bg-dark border border-secondary border-opacity-25">
                    <span class="text-secondary small d-block">Manager Accounts</span>
                    <strong class="text-white small">{{ $project->accountsManager?->name ?? 'Accounts Audit' }}</strong>
                    <div class="text-success small mt-1"><i class="fas fa-check-circle"></i> Certified</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3 rounded bg-dark border border-secondary border-opacity-25">
                    <span class="text-secondary small d-block">Branch Manager</span>
                    <strong class="text-white small">{{ $project->branchManager?->name ?? 'Branch Review' }}</strong>
                    <div class="text-success small mt-1"><i class="fas fa-check-circle"></i> Approved</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3 rounded bg-dark border border-secondary border-opacity-25">
                    <span class="text-secondary small d-block">Director Board</span>
                    <strong class="text-white small">{{ $project->director?->name ?? 'Board Authorization' }}</strong>
                    <div class="text-winwin-red small mt-1"><i class="fas fa-stamp"></i> Authorized</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
