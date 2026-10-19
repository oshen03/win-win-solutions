@extends('portal.layout')

@section('title', 'Win Win Solutions | Real Estate, Land Sales & Development ERP')

@section('content')

<!-- ===================== HERO SECTION ===================== -->
<section class="py-5" style="background: radial-gradient(circle at 80% 20%, rgba(229, 57, 53, 0.15) 0%, transparent 60%);">
    <div class="container py-lg-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-7" data-aos="fade-right">
                <div class="d-inline-flex align-items-center mb-3 px-3 py-1 bg-dark bg-opacity-75 rounded-pill border border-secondary border-opacity-25" style="gap: 8px;">
                    <span class="badge badge-winwin">Trusted ERP</span>
                    <span class="text-secondary small fw-medium">Sabaragamuwa & Central Province Real Estate Leaders</span>
                </div>
                <h1 class="display-4 text-white brand-font mb-4" style="line-height: 1.15;">
                    Empowering Sri Lanka Through <span class="text-winwin-red">Land Development</span> & Precision Real Estate
                </h1>
                <p class="lead text-secondary mb-5" style="font-size: 1.1rem; line-height: 1.7;">
                    From high-return tourism cabana enclaves in Kandy to commercial plots in Kegalle — Win Win Solutions combines bank-grade financial feasibility models, clear Sinnakkara deeds, and turnkey property brokering.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('properties.index') }}" class="btn btn-winwin-red btn-lg">
                        <i class="fas fa-search me-2"></i> Browse Properties
                    </a>
                    <a href="{{ route('projects.index') }}" class="btn btn-winwin-outline btn-lg">
                        <i class="fas fa-chart-pie me-2"></i> Land Projects & Feasibility
                    </a>
                    <a href="/admin" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-lock me-2"></i> Operations ERP
                    </a>
                </div>
            </div>
            <div class="col-lg-5" data-aos="fade-left">
                <div class="position-relative p-2 bg-winwin-card shadow-lg">
                    <img src="/img/entrance.jpeg" alt="Win Win Solutions Projects" class="img-fluid rounded" style="width: 100%; height: 380px; object-fit: cover;">
                    <div class="position-absolute bottom-0 start-0 m-3 p-3 bg-dark bg-opacity-90 rounded border border-secondary border-opacity-25" style="backdrop-filter: blur(8px);">
                        <div class="text-white fw-bold brand-font">FT Cabana Mailapitiya</div>
                        <div class="text-winwin-red small fw-bold">169.5 Perches | 38.98% Projected ROI</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== LIVE METRICS COUNTER ===================== -->
<section class="py-4" style="background-color: #04070d; border-y: 1px solid #141c2b;">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-6 col-md-3">
                <div class="brand-font fs-2 text-white">{{ number_format($totalPerches, 1) }} <span class="text-winwin-red">Pcs</span></div>
                <div class="text-secondary small text-uppercase fw-bold">Active Land Under Development</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="brand-font fs-2 text-white">Rs. {{ number_format($totalProjectValue / 1000000, 1) }} <span class="text-winwin-red">M</span></div>
                <div class="text-secondary small text-uppercase fw-bold">Projected Portfolio Value</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="brand-font fs-2 text-white">100<span class="text-winwin-red">%</span></div>
                <div class="text-secondary small text-uppercase fw-bold">Clear Sinnakkara Deeds</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="brand-font fs-2 text-white">4<span class="text-winwin-red">+</span></div>
                <div class="text-secondary small text-uppercase fw-bold">Key Operating Districts</div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== FEATURED REAL ESTATE LISTINGS ===================== -->
<section class="py-5" id="properties">
    <div class="container py-lg-4">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4">
            <div>
                <span class="text-winwin-red text-uppercase fw-bold small" style="letter-spacing: 2px;">Real Estate Brokering</span>
                <h2 class="text-white brand-font mt-1">Featured Properties & Land Plots</h2>
            </div>
            <a href="{{ route('properties.index') }}" class="btn btn-winwin-outline">
                View All Listings <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>

        <div class="row g-4">
            @forelse($featuredProperties as $prop)
                <div class="col-md-6 col-lg-4" data-aos="fade-up">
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
                                    Details <i class="fas fa-chevron-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5 text-secondary">
                    No properties currently featured.
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- ===================== LAND DEVELOPMENT PROJECTS (CORE ERP SPOTLIGHT) ===================== -->
<section class="py-5" style="background-color: #03050a;" id="projects">
    <div class="container py-lg-4">
        <div class="text-center max-w-xl mx-auto mb-5">
            <span class="text-winwin-red text-uppercase fw-bold small" style="letter-spacing: 2px;">Land Feasibility ERP</span>
            <h2 class="text-white brand-font mt-1">Active Land Development Projects</h2>
            <p class="text-secondary">Fully modeled and audited via Win Win Solutions Feasibility Engine. Direct downloads available for investors and banks.</p>
        </div>

        <div class="row g-4">
            @foreach($activeProjects as $project)
                <div class="col-lg-6" data-aos="fade-up">
                    <div class="bg-winwin-card p-4 h-100 border-start border-4 border-danger">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <span class="badge bg-danger bg-opacity-25 text-danger border border-danger border-opacity-50 fw-bold me-2">{{ $project->code }}</span>
                                <span class="badge bg-secondary bg-opacity-25 text-white">{{ $project->status }}</span>
                                <h4 class="text-white brand-font mt-2 mb-1">{{ $project->name }}</h4>
                                <div class="text-secondary small"><i class="fas fa-map-pin text-winwin-red me-1"></i> {{ $project->location }} ({{ $project->branch }} Branch)</div>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-50 px-2 py-1">
                                    {{ $project->approval_stage }}
                                </span>
                            </div>
                        </div>

                        <!-- Key Figures Grid -->
                        <div class="row g-2 text-center my-3 p-3 rounded" style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05);">
                            <div class="col-3">
                                <span class="text-secondary small d-block">Total Extent</span>
                                <strong class="text-white">{{ number_format((float) $project->total_perches, 1) }} Pcs</strong>
                            </div>
                            <div class="col-3">
                                <span class="text-secondary small d-block">Estimated Cost</span>
                                <strong class="text-white">Rs. {{ number_format((float) $project->total_estimated_cost / 1000000, 2) }}M</strong>
                            </div>
                            <div class="col-3">
                                <span class="text-secondary small d-block">Projected Sales</span>
                                <strong class="text-white">Rs. {{ number_format((float) $project->total_projected_sales / 1000000, 2) }}M</strong>
                            </div>
                            <div class="col-3">
                                <span class="text-secondary small d-block">Net ROI</span>
                                <strong class="text-winwin-red">{{ number_format((float) $project->roi_on_cost, 2) }}%</strong>
                            </div>
                        </div>

                        <p class="text-secondary small mb-4">
                            {{ $project->notes ?: 'Turnkey subdivision and development project with complete BOQ cost ledger and 5-Year Easy Payment financing distribution.' }}
                        </p>

                        <!-- Action Buttons -->
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('projects.show', $project->code) }}" class="btn btn-sm btn-outline-light">
                                <i class="fas fa-layer-group me-1"></i> View Lot Blocks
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
</section>

<!-- ===================== SERVICES GRID ===================== -->
<section class="py-5" id="services">
    <div class="container py-lg-4">
        <div class="text-center max-w-xl mx-auto mb-5">
            <span class="text-winwin-red text-uppercase fw-bold small" style="letter-spacing: 2px;">Our Expertise</span>
            <h2 class="text-white brand-font mt-1">Complete Real Estate Solutions</h2>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="bg-winwin-card p-4 h-100 text-center">
                    <div class="fs-1 text-winwin-red mb-3"><i class="fas fa-map-marked-alt"></i></div>
                    <h5 class="text-white brand-font mb-2">Land Development</h5>
                    <p class="text-secondary small">Blocking-out plans, perimeter boundary post demarcations, access roads, and Pradeshiya Sabha approvals.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="bg-winwin-card p-4 h-100 text-center">
                    <div class="fs-1 text-winwin-red mb-3"><i class="fas fa-handshake"></i></div>
                    <h5 class="text-white brand-font mb-2">Property Brokering</h5>
                    <p class="text-secondary small">Confidential representation, buyer inspections, clear title deed verification, and standard 3% agreements.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="bg-winwin-card p-4 h-100 text-center">
                    <div class="fs-1 text-winwin-red mb-3"><i class="fas fa-calculator"></i></div>
                    <h5 class="text-white brand-font mb-2">Financial Feasibility</h5>
                    <p class="text-secondary small">Bank-grade ROI modeling on cost and sales, BOQ ledgering, and 5-Year Easy Payment (EP) amortization.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="bg-winwin-card p-4 h-100 text-center">
                    <div class="fs-1 text-winwin-red mb-3"><i class="fas fa-drafting-compass"></i></div>
                    <h5 class="text-white brand-font mb-2">House Construction</h5>
                    <p class="text-secondary small">Complete architectural drawings, engineering estimates, solar panel wiring, and turnkey construction.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== QUICK INQUIRY & LEAD CAPTURE FORM ===================== -->
<section class="py-5" id="contact" style="background-color: #03050a;">
    <div class="container py-lg-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="bg-winwin-card p-4 p-md-5 border border-secondary border-opacity-25">
                    <div class="text-center mb-4">
                        <span class="badge badge-winwin mb-2">Get In Touch</span>
                        <h3 class="text-white brand-font">Speak With a Real Estate Specialist</h3>
                        <p class="text-secondary small">Looking to buy, sell, or invest in Sri Lankan real estate? Fill out the form below and our team will get back to you within 24 hours.</p>
                    </div>

                    <form action="{{ route('inquiry.submit') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label text-secondary small">Full Name *</label>
                                <input type="text" name="customer_name" class="form-control bg-dark text-white border-secondary border-opacity-50" placeholder="e.g., Dr. Samantha Wickramasinghe" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-secondary small">Contact Phone Number *</label>
                                <input type="tel" name="customer_phone" class="form-control bg-dark text-white border-secondary border-opacity-50" placeholder="07X XXXXXXX" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-secondary small">Email Address</label>
                                <input type="email" name="customer_email" class="form-control bg-dark text-white border-secondary border-opacity-50" placeholder="name@domain.com">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-secondary small">Investment Budget (Rs.)</label>
                                <input type="number" name="budget" class="form-control bg-dark text-white border-secondary border-opacity-50" placeholder="e.g., 25000000">
                            </div>
                            <div class="col-12">
                                <label class="form-label text-secondary small">Property Requirements / Notes</label>
                                <textarea name="notes" rows="3" class="form-control bg-dark text-white border-secondary border-opacity-50" placeholder="Tell us about the property location or extent you are seeking..."></textarea>
                            </div>
                            <div class="col-12 text-center mt-4">
                                <button type="submit" class="btn btn-winwin-red btn-lg w-100">
                                    <i class="fas fa-paper-plane me-2"></i> Submit Property Inquiry
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
