@extends('portal.layout')

@section('title', $property->title . ' | Win Win Solutions')

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <a href="{{ route('properties.index') }}" class="text-secondary text-decoration-none small mb-2 d-inline-block">
            <i class="fas fa-arrow-left me-1"></i> Back to Properties Catalog
        </a>
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div>
                <span class="badge badge-winwin me-2">{{ $property->property_type }}</span>
                <span class="badge bg-secondary bg-opacity-50 text-white">{{ $property->city }}, {{ $property->district }}</span>
                <h1 class="text-white brand-font mt-2 fs-3">{{ $property->title }}</h1>
                <p class="text-secondary small mb-0"><i class="fas fa-map-marker-alt text-winwin-red me-1"></i> {{ $property->address ?: ($property->city . ', ' . $property->district) }}</p>
            </div>
            <div class="text-md-end">
                <span class="text-secondary small d-block">Asking Price</span>
                <span class="text-winwin-red fw-bold brand-font fs-3">Rs. {{ number_format((float) $property->asking_price, 0) }}</span>
                @if($property->price_per_perch)
                    <div class="text-secondary small">Rs. {{ number_format((float) $property->price_per_perch, 0) }} per perch</div>
                @endif
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Main Media & Details Column -->
        <div class="col-lg-8">
            <div class="bg-winwin-card overflow-hidden mb-4">
                <img src="/img/Main Road POV from Entrance.jpeg" alt="{{ $property->title }}" class="w-100" style="max-height: 450px; object-fit: cover;">
            </div>

            <!-- Key Specifications Card -->
            <div class="bg-winwin-card p-4 mb-4">
                <h4 class="text-white brand-font mb-3">Property Overview & Extent</h4>
                <div class="row g-3 text-center">
                    <div class="col-6 col-md-3">
                        <div class="p-3 rounded bg-dark border border-secondary border-opacity-25">
                            <span class="text-secondary small d-block">Total Extent</span>
                            <strong class="text-white fs-5">{{ number_format((float) $property->total_extent_perches, 2) }} Pcs</strong>
                            <div class="text-winwin-red small">{{ $property->extent_acres }}A {{ $property->extent_roods }}R {{ $property->extent_perches }}P</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 rounded bg-dark border border-secondary border-opacity-25">
                            <span class="text-secondary small d-block">Deed Title</span>
                            <strong class="text-white fs-5">{{ $property->deed_type }}</strong>
                            <div class="text-success small"><i class="fas fa-check-circle"></i> Verified</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 rounded bg-dark border border-secondary border-opacity-25">
                            <span class="text-secondary small d-block">Survey Plan</span>
                            <strong class="text-white fs-6">{{ $property->survey_plan_number ?: 'Surveyed' }}</strong>
                            <div class="text-secondary small">{{ $property->survey_date ? $property->survey_date->format('M Y') : 'Valid Plan' }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 rounded bg-dark border border-secondary border-opacity-25">
                            <span class="text-secondary small d-block">District</span>
                            <strong class="text-white fs-5">{{ $property->district }}</strong>
                            <div class="text-secondary small">{{ $property->province }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description & Features -->
            <div class="bg-winwin-card p-4 mb-4">
                <h4 class="text-white brand-font mb-3">Property Description</h4>
                <div class="text-secondary" style="line-height: 1.8;">
                    {!! nl2br(e($property->description)) !!}
                </div>

                @if(!empty($property->features))
                    <h5 class="text-white brand-font mt-4 mb-3">Features & Infrastructure</h5>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($property->features as $feature)
                            <span class="badge bg-dark border border-secondary border-opacity-50 text-light py-2 px-3">
                                <i class="fas fa-check text-winwin-red me-2"></i> {{ $feature }}
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Right Inquiry Sidebar -->
        <div class="col-lg-4">
            <div class="bg-winwin-card p-4 sticky-top" style="top: 100px;">
                <h5 class="text-white brand-font mb-2">Schedule Site Inspection</h5>
                <p class="text-secondary small mb-4">Our licensed brokering agent will arrange a physical inspection and provide full survey & deed document packs.</p>

                <form action="{{ route('inquiry.submit') }}" method="POST">
                    @csrf
                    <input type="hidden" name="property_id" value="{{ $property->id }}">
                    <div class="mb-3">
                        <label class="form-label text-secondary small">Your Full Name *</label>
                        <input type="text" name="customer_name" class="form-control bg-dark text-white border-secondary border-opacity-50" placeholder="Full Name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small">Contact Phone Number *</label>
                        <input type="tel" name="customer_phone" class="form-control bg-dark text-white border-secondary border-opacity-50" placeholder="07X XXXXXXX" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small">Email Address</label>
                        <input type="email" name="customer_email" class="form-control bg-dark text-white border-secondary border-opacity-50" placeholder="name@domain.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small">Your Offered Budget (Rs.)</label>
                        <input type="number" name="budget" value="{{ (int)$property->asking_price }}" class="form-control bg-dark text-white border-secondary border-opacity-50">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small">Message / Preferred Date</label>
                        <textarea name="notes" rows="2" class="form-control bg-dark text-white border-secondary border-opacity-50" placeholder="I would like to inspect this land on Saturday..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-winwin-red w-100 mb-3">
                        <i class="fas fa-calendar-check me-2"></i> Request Site Visit
                    </button>
                    <a href="https://wa.me/94742586690?text={{ urlencode('Hello Win Win Solutions, I am interested in ' . $property->title) }}" target="_blank" class="btn btn-outline-success w-100">
                        <i class="fab fa-whatsapp me-2"></i> Inquire on WhatsApp
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
