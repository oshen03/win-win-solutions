@extends('portal.layout')

@section('title', 'Real Estate Brokering & Land Listings | Win Win Solutions')

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <span class="text-winwin-red text-uppercase fw-bold small" style="letter-spacing: 2px;">Real Estate Catalog</span>
        <h2 class="text-white brand-font mt-1">Verified Properties For Sale</h2>
        <p class="text-secondary">Explore clear deed lands, commercial plots, and plantation estates across Sri Lanka.</p>
    </div>

    <!-- Filters Bar -->
    <div class="bg-winwin-card p-3 mb-4">
        <form action="{{ route('properties.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-3">
                <select name="district" class="form-select bg-dark text-white border-secondary border-opacity-50">
                    <option value="">All Districts</option>
                    <option value="Kegalle" {{ request('district') == 'Kegalle' ? 'selected' : '' }}>Kegalle</option>
                    <option value="Kandy" {{ request('district') == 'Kandy' ? 'selected' : '' }}>Kandy</option>
                    <option value="Kurunegala" {{ request('district') == 'Kurunegala' ? 'selected' : '' }}>Kurunegala</option>
                    <option value="Colombo" {{ request('district') == 'Colombo' ? 'selected' : '' }}>Colombo</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="property_type" class="form-select bg-dark text-white border-secondary border-opacity-50">
                    <option value="">All Property Types</option>
                    <option value="Bare Land" {{ request('property_type') == 'Bare Land' ? 'selected' : '' }}>Bare Land</option>
                    <option value="Commercial Property" {{ request('property_type') == 'Commercial Property' ? 'selected' : '' }}>Commercial Property</option>
                    <option value="Residential House" {{ request('property_type') == 'Residential House' ? 'selected' : '' }}>Residential House</option>
                    <option value="Agricultural / Plantation Land" {{ request('property_type') == 'Agricultural / Plantation Land' ? 'selected' : '' }}>Plantation Land</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="price_range" class="form-select bg-dark text-white border-secondary border-opacity-50">
                    <option value="">Any Price Range</option>
                    <option value="under_20m" {{ request('price_range') == 'under_20m' ? 'selected' : '' }}>Under Rs. 20 Million</option>
                    <option value="20m_50m" {{ request('price_range') == '20m_50m' ? 'selected' : '' }}>Rs. 20M - Rs. 50M</option>
                    <option value="above_50m" {{ request('price_range') == 'above_50m' ? 'selected' : '' }}>Above Rs. 50 Million</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-winwin-red w-100"><i class="fas fa-filter me-1"></i> Filter</button>
                <a href="{{ route('properties.index') }}" class="btn btn-outline-secondary"><i class="fas fa-undo"></i></a>
            </div>
        </form>
    </div>

    <!-- Properties Grid -->
    <div class="row g-4">
        @forelse($properties as $prop)
            <div class="col-md-6 col-lg-4">
                <div class="bg-winwin-card h-100 d-flex flex-column property-card overflow-hidden">
                    <div class="position-relative" style="height: 220px; overflow: hidden;">
                        <img src="/img/Jubilee Building Kegalle.jpeg" alt="{{ $prop->title }}" class="w-100 h-100" style="object-fit: cover;">
                        <span class="position-absolute top-0 start-0 m-3 badge badge-winwin">
                            {{ $prop->property_type }}
                        </span>
                        <span class="position-absolute bottom-0 end-0 m-3 badge bg-dark bg-opacity-75 text-white border border-secondary border-opacity-25">
                            <i class="fas fa-file-contract text-winwin-red me-1"></i> {{ $prop->deed_type }}
                        </span>
                    </div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <div class="text-secondary small mb-1">
                            <i class="fas fa-map-marker-alt text-winwin-red me-1"></i> {{ $prop->city }}, {{ $prop->district }}
                        </div>
                        <h5 class="text-white brand-font mb-2" style="font-size: 1.1rem; line-height: 1.4;">
                            <a href="{{ route('properties.show', $prop->slug) }}" class="text-white text-decoration-none">
                                {{ Str::limit($prop->title, 55) }}
                            </a>
                        </h5>
                        <div class="d-flex justify-content-between align-items-center my-3 py-2 border-top border-bottom border-secondary border-opacity-25 small text-secondary">
                            <div><i class="fas fa-ruler-combined text-winwin-red me-1"></i> {{ number_format((float) $prop->total_extent_perches, 1) }} Perches</div>
                            <div><i class="fas fa-tag text-winwin-red me-1"></i> Rs. {{ number_format((float) $prop->price_per_perch, 0) }}/Pc</div>
                        </div>
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-secondary small d-block">Asking Price</span>
                                <span class="text-winwin-red fw-bold brand-font fs-5">
                                    Rs. {{ number_format((float) $prop->asking_price, 0) }}
                                </span>
                            </div>
                            <a href="{{ route('properties.show', $prop->slug) }}" class="btn btn-sm btn-winwin-red">
                                View Details <i class="fas fa-chevron-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="fas fa-search fs-1 text-secondary mb-3"></i>
                <h5 class="text-white">No properties match your filter criteria.</h5>
                <p class="text-secondary">Try adjusting your filters or browse all available properties.</p>
                <a href="{{ route('properties.index') }}" class="btn btn-winwin-red mt-2">Reset Filters</a>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $properties->links() }}
    </div>
</div>
@endsection
