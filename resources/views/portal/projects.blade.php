@extends('portal.layout')

@section('title', 'Land Development Projects & Feasibility ERP | Win Win Solutions')

@section('content')
<div class="container py-5">
    <div class="mb-5">
        <span class="text-winwin-red text-uppercase fw-bold small" style="letter-spacing: 2px;">Land Feasibility ERP</span>
        <h1 class="text-white brand-font mt-1">Land Development Projects</h1>
        <p class="text-secondary max-w-2xl">
            Each project is systematically calculated via our enterprise Feasibility ERP: from raw acreage survey conversions, multi-category BOQ ledgers, and subdivided lot yields to 5-Year Easy Payment (EP) capital recovery models.
        </p>
    </div>

    <div class="row g-4">
        @foreach($projects as $project)
            <div class="col-lg-6">
                <div class="bg-winwin-card p-4 h-100 d-flex flex-column border-start border-4 border-danger">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <span class="badge bg-danger bg-opacity-25 text-danger border border-danger border-opacity-50 fw-bold me-2">{{ $project->code }}</span>
                            <span class="badge bg-secondary bg-opacity-25 text-white">{{ $project->status }}</span>
                            <h3 class="text-white brand-font mt-2 mb-1 fs-4">{{ $project->name }}</h3>
                            <div class="text-secondary small">
                                <i class="fas fa-map-pin text-winwin-red me-1"></i> {{ $project->location }} | Branch: {{ $project->branch }}
                            </div>
                        </div>
                        <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-50 px-2 py-1">
                            {{ $project->approval_stage }}
                        </span>
                    </div>

                    <!-- Metrics Table -->
                    <div class="row g-2 text-center my-3 p-3 rounded" style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05);">
                        <div class="col-3">
                            <span class="text-secondary small d-block">Total Extent</span>
                            <strong class="text-white">{{ number_format((float) $project->total_perches, 1) }} Pcs</strong>
                        </div>
                        <div class="col-3">
                            <span class="text-secondary small d-block">Saleable Extent</span>
                            <strong class="text-white">{{ number_format((float) $project->saleable_perches, 1) }} Pcs</strong>
                        </div>
                        <div class="col-3">
                            <span class="text-secondary small d-block">Estimated Cost</span>
                            <strong class="text-white">Rs. {{ number_format((float) $project->total_estimated_cost / 1000000, 2) }}M</strong>
                        </div>
                        <div class="col-3">
                            <span class="text-secondary small d-block">Projected Sales</span>
                            <strong class="text-white">Rs. {{ number_format((float) $project->total_projected_sales / 1000000, 2) }}M</strong>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center p-2 mb-3 rounded bg-dark border border-secondary border-opacity-25 small">
                        <div>
                            <span class="text-secondary">Projected Net Profit:</span>
                            <strong class="text-success ms-1">Rs. {{ number_format((float) $project->projected_profit, 2) }}</strong>
                        </div>
                        <div>
                            <span class="text-secondary">ROI on Cost:</span>
                            <strong class="text-winwin-red ms-1">{{ number_format((float) $project->roi_on_cost, 2) }}%</strong>
                        </div>
                    </div>

                    <p class="text-secondary small flex-grow-1">
                        {{ $project->notes ?: 'Fully subdivided lot plan with access road, drainage, and utility approvals. Financial feasibility certified by Director board.' }}
                    </p>

                    <!-- Export and View Actions -->
                    <div class="mt-auto pt-3 border-top border-secondary border-opacity-25 d-flex flex-wrap gap-2">
                        <a href="{{ route('projects.show', $project->code) }}" class="btn btn-sm btn-outline-light">
                            <i class="fas fa-th-list me-1"></i> View Lot Blocks ({{ $project->lots->count() }})
                        </a>
                        <a href="{{ route('projects.download-pdf', $project->id) }}" class="btn btn-sm btn-danger">
                            <i class="fas fa-file-pdf me-1"></i> Executive PDF
                        </a>
                        <a href="{{ route('projects.download-excel', $project->id) }}" class="btn btn-sm btn-success">
                            <i class="fas fa-file-excel me-1"></i> Feasibility Excel (.xlsx)
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
