<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="facebook-domain-verification" content="ise708ccqyky4iqbyo19pa037m155z" />
    <title>Win Win Solutions | Real Estate, Land Sales &amp; Construction in Sri Lanka</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('img/win win solutions-white-bg.jpg') }}" type="image/jpeg">

    <!-- Essential SEO Meta Tags -->
    <meta name="description"
        content="Win Win Solutions offers premium land sales, property brokering, real estate, house construction, architecture, and engineering services in Kegalle, Sri Lanka. Contact our trusted experts today.">
    <meta name="keywords"
        content="land sale Kegalle, real estate Sabaragamuwa, property brokering, construction company Sri Lanka, buy land Sri Lanka, house construction Kegalle, home builders, property developers, solar panel installation, Win Win Solutions">
    <meta name="author" content="Win Win Solutions">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="language" content="English">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Win Win Solutions">
    <meta property="og:title" content="Win Win Solutions | Land Sales &amp; Construction in Sri Lanka">
    <meta property="og:description"
        content="Discover prime real estate, bare lands for sale, and expert construction services in Sri Lanka with Win Win Solutions.">
    <meta property="og:image" content="{{ asset('img/win win solutions-white-bg.jpg') }}">

    <!-- Schema Markup for Local SEO -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "RealEstateAgent",
      "name": "Win Win Solutions",
      "image": "{{ asset('img/win win solutions-white-bg.jpg') }}",
      "description": "Sri Lanka's trusted partner for land sales, real estate, and property development.",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "NO 08, Jubilee Shopping Mall, Kandy Road",
        "addressLocality": "Kegalle",
        "addressRegion": "Sabaragamuwa Province",
        "postalCode": "71000",
        "addressCountry": "LK"
      },
      "areaServed": "Sri Lanka",
      "telephone": "+94742586690",
      "url": "https://winwinsolutions.lk",
      "priceRange": "$$"
    }
    </script>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "GeneralContractor",
      "name": "Win Win Solutions Construction",
      "image": "{{ asset('img/win win solutions-white-bg.jpg') }}",
      "description": "Expert residential construction, architecture, and engineering services in Sri Lanka.",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "NO 08, Jubilee Shopping Mall, Kandy Road",
        "addressLocality": "Kegalle",
        "addressRegion": "Sabaragamuwa Province",
        "postalCode": "71000",
        "addressCountry": "LK"
      },
      "areaServed": "Sri Lanka",
      "telephone": "+94742586690",
      "url": "https://winwinsolutions.lk",
      "priceRange": "$$",
      "knowsAbout": [
        "House Construction",
        "Architecture",
        "Solar Panel Installation",
        "Electrical Wiring"
      ]
    }
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
        integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <!-- Cursor Glow -->
    <div class="cursor-glow" id="cursorGlow"></div>

    <!-- Mobile Overlay -->
    <div class="mobile-overlay" id="mobileOverlay"></div>

    <!-- ===================== NAVBAR ===================== -->
    <nav class="navbar navbar-expand-lg fixed-top" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#home" style="gap: 12px; text-decoration: none;">
                <div class="nav-logo-box">
                    <img src="{{ asset('img/win win solutions-white-bg.jpg') }}" alt="Win Win Solutions">
                </div>
                <div class="nav-brand-text d-flex flex-column justify-content-center">
                    <div style="line-height: 1;">
                        <span class="text-white"
                            style="font-family: 'Montserrat', sans-serif; font-weight: 900; font-size: 1.35rem; letter-spacing: -0.5px;">WIN
                            WIN</span>
                    </div>
                    <div style="line-height: 1; margin-top: 3px;">
                        <span
                            style="font-family: 'Montserrat', sans-serif; font-weight: 800; color: #E53935; font-size: 0.85rem; letter-spacing: 2px;">SOLUTIONS</span>
                    </div>
                </div>
            </a>
            <button class="navbar-toggler" type="button" id="navToggler" aria-controls="navbarNav" aria-expanded="false"
                aria-label="Toggle navigation">
                <div class="hamburger">
                    <span></span><span></span><span></span>
                </div>
            </button>
            <div class="navbar-collapse" id="navbarNav">
                <div class="mobile-nav-header d-lg-none">
                    <span class="fw-bold text-white">Menu</span>
                    <button class="mobile-close-btn" id="navClose" aria-label="Close menu"><i
                            class="fas fa-times"></i></button>
                </div>
                <ul class="navbar-nav ms-auto me-lg-4">
                    <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#featured-ads">Featured Properties</a></li>
                    <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>
                <a href="https://wa.me/94742586690" target="_blank" class="btn btn-cta">
                    <i class="fab fa-whatsapp me-2"></i>WhatsApp Us
                </a>
            </div>
        </div>
    </nav>

    <!-- ===================== HERO ===================== -->
    <section id="home" class="hero">
        <div class="hero-bg">
            <div class="hero-gradient"></div>
            <div class="hero-grid"></div>
            <div class="floating-orb orb-1"></div>
            <div class="floating-orb orb-2"></div>
            <div class="floating-orb orb-3"></div>
        </div>
        <div class="container hero-content">
            <div class="row align-items-center min-vh-100">
                <div class="col-lg-7">
                    <div class="hero-badge" data-aos="fade-down" data-aos-duration="600">
                        <span class="badge-dot"></span>Sri Lanka's Trusted Real Estate &amp; Construction Partner
                    </div>
                    <h1 class="hero-heading" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
                        Premium <span class="gradient-text">Land Sales</span>, Brokering &amp; Construction
                    </h1>
                    <p class="hero-desc" data-aos="fade-up" data-aos-delay="250">
                        Find prime real estate &amp; bare lands for sale in Sri Lanka. Benefit from our trusted property brokering, and build your dream home with our expert construction and engineering services.
                    </p>
                    <div class="hero-actions" data-aos="fade-up" data-aos-delay="400">
                        <a href="#featured-ads" class="btn btn-hero-primary">
                            <span>Explore Properties</span>
                            <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                        <a href="https://wa.me/94742586690" target="_blank" class="btn btn-hero-ghost">
                            <i class="fab fa-whatsapp me-2"></i>Free Consultation
                        </a>
                    </div>

                </div>
                <div class="col-lg-5 d-none d-lg-block">
                    <div class="hero-visual" data-aos="zoom-in" data-aos-delay="300" data-aos-duration="1000">
                        <div class="visual-ring ring-1"></div>
                        <div class="visual-ring ring-2"></div>
                        <div class="visual-ring ring-3"></div>
                        <div class="visual-center">
                            <img src="{{ asset('img/win win solutions.png') }}"
                                alt="Win Win Solutions - Sri Lanka Land Sales &amp; Property Developers"
                                class="hero-logo-visual">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="hero-scroll-indicator">
            <span>Scroll</span>
            <div class="scroll-line"></div>
        </div>
    </section>

    <!-- ===================== REAL ESTATE HIGHLIGHTS ===================== -->
    <section class="re-highlights">
        <div class="container">
            <div class="row g-4 justify-content-center" data-aos="fade-up">
                <div class="col-md-4">
                    <div class="re-card">
                        <div class="re-icon"><i class="fas fa-home"></i></div>
                        <h4>Land Sales</h4>
                        <p>Premium plots in prime Sri Lankan locations with clear titles and legal guidance.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="re-card">
                        <div class="re-icon"><i class="fas fa-building"></i></div>
                        <h4>Property Development</h4>
                        <p>Full-scale land development, subdivisions, and property enhancement services.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="re-card">
                        <div class="re-icon"><i class="fas fa-key"></i></div>
                        <h4>Legal &amp; Documentation</h4>
                        <p>Expert property law advice, deed preparation, and seamless ownership transfer.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================== FEATURED LANDS & HOUSES (PROPERTY ADS & ARTWORK SHOWCASE) ===================== -->
    <section id="featured-ads" class="featured-ads-section">
        <div class="ads-glow-orb"></div>
        <div class="ads-glow-orb-2"></div>
        <div class="container position-relative" style="z-index: 2;">
            <div class="row text-center mb-4">
                <div class="col-lg-8 mx-auto" data-aos="fade-up">
                    <span class="section-label">WIN WIN SOLUTIONS PROPERTY ADS</span>
                    <h2 class="section-heading">Featured <span class="gradient-text">Lands &amp; Houses</span> for Sale</h2>
                    <p class="section-desc mt-3">
                        Browse our verified promotional artwork flyers for premium bare lands, modern houses, and commercial opportunities with clear deeds, bank loans, and easy payment plans.
                    </p>
                </div>
            </div>

            <!-- Category Filter Pills -->
            <div class="ad-filter-pills" data-aos="fade-up" data-aos-delay="100">
                <button type="button" class="ad-filter-btn active" data-filter="all">
                    <i class="fas fa-th-large me-1"></i> All Showcases
                </button>
                <button type="button" class="ad-filter-btn" data-filter="Land Sale">
                    <i class="fas fa-map me-1"></i> Land Sales
                </button>
                <button type="button" class="ad-filter-btn" data-filter="House for Sale">
                    <i class="fas fa-home me-1"></i> Houses for Sale
                </button>
                <button type="button" class="ad-filter-btn" data-filter="Commercial">
                    <i class="fas fa-building me-1"></i> Commercial &amp; Hotels
                </button>
            </div>

            <!-- Showcase Cards Grid: 4 columns on lg screens, 2 columns on sm screens -->
            <div class="row g-3 g-lg-4 row-cols-1 row-cols-sm-2 row-cols-lg-4" id="adShowcaseGrid">
                @forelse($propertyAds ?? [] as $ad)
                    <div class="col ad-grid-item" data-category="{{ $ad->category }}" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 4) * 80 }}">
                        <div class="ad-card">
                            <!-- Fixed Height Artwork Container (#080c14) -->
                            <div class="ad-artwork-frame open-ad-modal"
                                 data-title="{{ $ad->title }}"
                                 data-image="{{ $ad->image_url }}"
                                 data-category="{{ $ad->category }}"
                                 data-badge="{{ $ad->badge ?? '' }}"
                                 data-price="{{ $ad->price_text }}"
                                 data-location="{{ $ad->location }}"
                                 data-specs="{{ $ad->specs_summary }}"
                                 data-desc="{{ $ad->description }}"
                                 data-map="{{ $ad->google_maps_url }}"
                                 data-whatsapp="{{ $ad->whatsapp_url }}"
                                 data-phone="{{ $ad->contact_phone }}"
                                 title="Click to view details & high-res flyer">

                                <!-- Overlay Category Badge -->
                                <span class="ad-badge-category">
                                    <span class="dot"></span>
                                    {{ $ad->category }}
                                </span>

                                @if($ad->badge)
                                    <span class="ad-badge-feature">{{ $ad->badge }}</span>
                                @endif

                                <!-- Aspect Ratio Alignment Logic:
                                     - 4:3 Portrait: Fills container with complete promotional text legible
                                     - 1:1 Square: Aligned vertically and horizontally in center with balanced letterboxing
                                -->
                                <img src="{{ $ad->image_url }}"
                                     alt="{{ $ad->title }}"
                                     class="ad-artwork-img {{ $ad->aspect_ratio === 'square' ? 'is-square' : 'is-portrait' }}"
                                     loading="lazy">

                                <span class="ad-quick-zoom">
                                    <i class="fas fa-search-plus me-1"></i> View Full Flyer
                                </span>
                            </div>

                            <!-- Card Footer / Info Area -->
                            <div class="ad-info-box">
                                <h3 class="ad-title" title="{{ $ad->title }}">{{ $ad->title }}</h3>

                                @if($ad->location)
                                    <div class="ad-location">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <span>{{ $ad->location }}</span>
                                    </div>
                                @endif

                                <div class="ad-specs-pill">
                                    <span>
                                        <i class="fas fa-layer-group text-danger me-1"></i>
                                        {{ $ad->specs_summary ?: 'Prime Property' }}
                                    </span>
                                    @if($ad->price_text)
                                        <span class="specs-badge">{{ $ad->price_text }}</span>
                                    @endif
                                </div>

                                <div class="ad-actions">
                                    <button type="button"
                                            class="btn btn-ad-details open-ad-modal"
                                            data-title="{{ $ad->title }}"
                                            data-image="{{ $ad->image_url }}"
                                            data-category="{{ $ad->category }}"
                                            data-badge="{{ $ad->badge ?? '' }}"
                                            data-price="{{ $ad->price_text }}"
                                            data-location="{{ $ad->location }}"
                                            data-specs="{{ $ad->specs_summary }}"
                                            data-desc="{{ $ad->description }}"
                                            data-map="{{ $ad->google_maps_url }}"
                                            data-whatsapp="{{ $ad->whatsapp_url }}"
                                            data-phone="{{ $ad->contact_phone }}">
                                        <i class="fas fa-info-circle"></i>
                                        <span>More Details</span>
                                    </button>

                                    <a href="{{ $ad->whatsapp_url }}"
                                       target="_blank"
                                       class="btn btn-ad-whatsapp"
                                       title="Inquire via WhatsApp regarding {{ $ad->title }}">
                                        <i class="fab fa-whatsapp"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="text-muted">No property advertisements are currently live. Please check back soon.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- ===================== SERVICES ===================== -->
    <section id="services" class="services theme-light">
        <div class="container">
            <div class="row align-items-end mb-5">
                <div class="col-lg-6" data-aos="fade-right">
                    <span class="section-label">What We Do</span>
                    <h2 class="section-heading">Complete Property &amp; <br>Business Solutions</h2>
                </div>
                <div class="col-lg-6 text-lg-end" data-aos="fade-left">
                    <p class="section-desc">Whether you're buying land, building a home, or growing your business online
                        &mdash; we handle everything.</p>
                </div>
            </div>
            <div class="row g-4">

                <!-- Card 1 -->
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="0">
                    <div class="svc-card">
                        <div class="svc-card-glow"></div>
                        <div class="svc-number">01</div>
                        <div class="svc-icon"><i class="fas fa-building"></i></div>
                        <h3 class="svc-title">Real Estate &amp; Land Sales</h3>
                        <ul class="svc-list">
                            <li>Land Sale &amp; Brokerage</li>
                            <li>Land Development &amp; Maintenance</li>
                            <li>Comprehensive Documentation</li>
                            <li>Expert Property Law Advice</li>
                        </ul>
                        <div class="svc-arrow"><i class="fas fa-arrow-right"></i></div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="svc-card">
                        <div class="svc-card-glow"></div>
                        <div class="svc-number">02</div>
                        <div class="svc-icon"><i class="fas fa-hard-hat"></i></div>
                        <h3 class="svc-title">House Construction &amp; Architecture</h3>
                        <ul class="svc-list">
                            <li>Custom House Plan Designing</li>
                            <li>Full Residential Construction</li>
                            <li>Accurate Estimations (BOQ)</li>
                        </ul>
                        <div class="svc-arrow"><i class="fas fa-arrow-right"></i></div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="svc-card">
                        <div class="svc-card-glow"></div>
                        <div class="svc-number">03</div>
                        <div class="svc-icon"><i class="fas fa-solar-panel"></i></div>
                        <h3 class="svc-title">Engineering &amp; Energy</h3>
                        <ul class="svc-list">
                            <li>Solar Panel Installation</li>
                            <li>Professional Electrical Wiring</li>
                            <li>Water &amp; Road Engineering</li>
                        </ul>
                        <div class="svc-arrow"><i class="fas fa-arrow-right"></i></div>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="svc-card">
                        <div class="svc-card-glow"></div>
                        <div class="svc-number">04</div>
                        <div class="svc-icon"><i class="fas fa-laptop-code"></i></div>
                        <h3 class="svc-title">Digital &amp; Growth</h3>
                        <ul class="svc-list">
                            <li>Professional Web Development</li>
                            <li>Strategic Advertising Services</li>
                        </ul>
                        <div class="svc-arrow"><i class="fas fa-arrow-right"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================== ABOUT ===================== -->
    <section id="about" class="about">
        <div class="container">
            <div class="row align-items-center gy-5">
                <div class="col-lg-6" data-aos="fade-right" data-aos-duration="900">
                    <div class="about-visual-wrap">
                        <div class="about-blob"></div>
                        <div class="about-card-stack">
                            <div class="about-mini-card amc-1">
                                <i class="fas fa-shield-alt"></i>
                                <div>
                                    <strong>Certified</strong>
                                    <span>Reg. Company</span>
                                </div>
                            </div>
                            <div class="about-mini-card amc-2">
                                <i class="fas fa-thumbs-up"></i>
                                <div>
                                    <strong>Trusted</strong>
                                    <span>By Clients</span>
                                </div>
                            </div>
                            <div class="about-mini-card amc-3">
                                <img src="{{ asset('img/entrance.jpeg') }}"
                                    alt="Win Win Solutions Office - Real Estate Agency in Sri Lanka" class="amc-img">
                                <div>
                                    <strong>Our Office</strong>
                                    <span>Kegalle</span>
                                </div>
                            </div>
                            <div class="about-main-card">
                                <div class="about-logo-wrap">
                                    <img src="{{ asset('img/win win solutions.png') }}" alt="Win Win Solutions" class="about-logo">
                                </div>
                                <h4>Win Win Solutions</h4>
                                <p>Registered Private Company</p>
                                <span class="reg-badge"><i class="fas fa-file-signature me-2"></i>PV 00357665</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left" data-aos-duration="900" data-aos-delay="150">
                    <span class="section-label">Who We Are</span>
                    <h2 class="section-heading">Sri Lanka's Reliable <br><span class="gradient-text">Real Estate
                            Partner</span></h2>
                    <p class="about-text">
                        Win Win Solutions is a legally registered private company in Sri Lanka, specializing in real
                        estate, land sales, and property development, and we are also brokers. We also provide full-scale construction,
                        engineering, and digital services &mdash; making us your one-stop partner for all property
                        needs.
                    </p>
                    <div class="about-features">
                        <div class="about-feature" data-aos="fade-up" data-aos-delay="100">
                            <div class="af-icon"><i class="fas fa-check-circle"></i></div>
                            <div>
                                <strong>Legally Registered</strong>
                                <p>Fully certified and government-recognized entity.</p>
                            </div>
                        </div>
                        <div class="about-feature" data-aos="fade-up" data-aos-delay="200">
                            <div class="af-icon"><i class="fas fa-check-circle"></i></div>
                            <div>
                                <strong>Real Estate Experts</strong>
                                <p>Deep market knowledge in land, property, and development.</p>
                            </div>
                        </div>
                        <div class="about-feature" data-aos="fade-up" data-aos-delay="300">
                            <div class="af-icon"><i class="fas fa-check-circle"></i></div>
                            <div>
                                <strong>End-to-End Service</strong>
                                <p>From finding land to handing you the keys &mdash; we cover it all.</p>
                            </div>
                        </div>
                    </div>
                    <a href="https://wa.me/94742586690" target="_blank" class="btn btn-hero-primary mt-4">
                        <span>Get in Touch</span><i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================== LOCATION GUIDE ===================== -->
    <section class="location-guide theme-light">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-12" data-aos="fade-up">
                    <span class="section-label">Find Us</span>
                    <h2 class="section-heading">How to Locate Our Office</h2>
                    <p class="section-desc mx-auto mt-3">Our office is located inside the Jubilee Building Complex.
                        Since it isn't directly visible from the main road, here is a quick visual guide to help you
                        find us.</p>
                </div>
            </div>
            <div class="row g-4 justify-content-center">
                <!-- Step 1 -->
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
                    <div class="loc-card">
                        <div class="loc-img-wrap">
                            <img src="{{ asset('img/Jubilee Building Kegalle.jpeg') }}" alt="Jubilee Building Complex Kegalle">
                            <div class="loc-step">1</div>
                        </div>
                        <h4>The Jubilee Building</h4>
                        <p>Look for the Jubilee Building complex from the main road. This is the main exterior.</p>
                    </div>
                </div>
                <!-- Step 2 -->
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="loc-card">
                        <div class="loc-img-wrap">
                            <img src="{{ asset('img/Main Road POV from Entrance.jpeg') }}" alt="Main Road View from Jubilee Building">
                            <div class="loc-step">2</div>
                        </div>
                        <h4>Main Road View</h4>
                        <p>This is the view of the Colombo - Kandy main road taken directly from our entrance.</p>
                    </div>
                </div>
                <!-- Step 3 -->
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="loc-card">
                        <div class="loc-img-wrap">
                            <img src="{{ asset('img/entrance.jpeg') }}" alt="Win Win Solutions Office Entrance">
                            <div class="loc-step">3</div>
                        </div>
                        <h4>Office Entrance</h4>
                        <p>Head inside the complex to find our welcoming main office entrance.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================== CTA BANNER ===================== -->
    <section class="cta-banner theme-light">
        <div class="cta-bg-anim"></div>
        <div class="container text-center position-relative" data-aos="zoom-in" data-aos-duration="800">
            <h2 class="cta-heading">Looking to Buy or Sell Land or Property in Sri Lanka?</h2>
            <p class="cta-sub">Connect with us today for expert brokering services, trusted deals, and hassle-free ownership.</p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="https://wa.me/94742586690" target="_blank" class="btn btn-cta-main">
                    <i class="fab fa-whatsapp me-2"></i>Chat on WhatsApp
                </a>
                <a href="tel:+94742586690" class="btn btn-cta-outline">
                    <i class="fas fa-phone-alt me-2"></i>Call Now
                </a>
            </div>
        </div>
    </section>

    <!-- ===================== FOOTER ===================== -->
    <footer id="contact" class="site-footer">
        <div class="footer-top-line"></div>
        <div class="container">
            <div class="row gy-5">
                <!-- Brand -->
                <div class="col-lg-4 col-md-6" data-aos="fade-up">
                    <div class="footer-logo-wrap">
                        <img src="{{ asset('img/win win solutions.png') }}"
                            alt="Win Win Solutions - Reliable Land Sale &amp; Construction Company" class="footer-logo">
                    </div>
                    <p class="footer-desc">Your one-stop partner for real estate, construction, engineering, and digital
                        growth in Sri Lanka.</p>
                    <div class="footer-socials">
                        <a href="https://web.facebook.com/winwinsolutions.lk" target="_blank" aria-label="Facebook"><i
                                class="fab fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/winwinsolutions.lk/" target="_blank"
                            aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="https://www.linkedin.com/company/win-win-solutions-lk" target="_blank"
                            aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <h5 class="footer-heading">Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <!-- Services -->
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <h5 class="footer-heading">Services</h5>
                    <ul class="footer-links">
                        <li><a href="#services">Real Estate &amp; Land</a></li>
                        <li><a href="#services">Construction</a></li>
                        <li><a href="#services">Solar &amp; Energy</a></li>
                        <li><a href="#services">Web Development</a></li>
                    </ul>
                </div>
                <!-- Contact -->
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <h5 class="footer-heading">Contact Us</h5>
                    <ul class="footer-contact">
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <span>NO 08, Jubilee Shopping Mall,<br>Kandy Road, Kegalle.</span>
                        </li>
                        <li>
                            <i class="fab fa-whatsapp"></i>
                            <a href="https://wa.me/94742586690" target="_blank">+94 74 258 6690</a>
                        </li>
                        <li>
                            <i class="fas fa-phone-alt"></i>
                            <a href="tel:+94742586690">+94 74 258 6690</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 Win Win Solutions. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <!-- ===================== PROPERTY AD DETAIL MODAL ===================== -->
    <div class="modal fade" id="propertyAdModal" tabindex="-1" aria-labelledby="propertyAdModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content ad-modal-content">
                <div class="modal-header ad-modal-header d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-danger px-3 py-2 rounded-pill" id="modalCategoryBadge">Land Sale</span>
                        <span class="badge bg-secondary px-3 py-2 rounded-pill d-none" id="modalCustomBadge">Featured</span>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body ad-modal-body">
                    <div class="row g-4 align-items-center">
                        <div class="col-lg-6">
                            <div class="ad-modal-img-container">
                                <img src="" id="modalImg" alt="Property Flyer Artwork" class="img-fluid">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="ad-modal-details">
                                <h3 class="modal-title text-white fw-bold mb-2" id="propertyAdModalLabel">Property Title</h3>
                                <div class="ad-location mb-3" id="modalLocationWrap">
                                    <i class="fas fa-map-marker-alt text-danger me-1"></i>
                                    <span id="modalLocation" class="text-light">Location</span>
                                </div>

                                <div class="ad-modal-price" id="modalPrice">Rs. 0.00</div>

                                <div class="ad-modal-specs-list" id="modalSpecsWrap">
                                    <div class="ad-modal-spec-item">
                                        <i class="fas fa-check-circle"></i>
                                        <span id="modalSpecs">Specs</span>
                                    </div>
                                </div>

                                <h6 class="text-white-50 text-uppercase fw-bold mb-2" style="font-size: 0.8rem; letter-spacing: 1px;">Property Overview &amp; Key Details</h6>
                                <p class="ad-modal-desc" id="modalDesc">Detailed description of the property.</p>

                                <div class="d-flex flex-wrap gap-2 mt-auto pt-3 border-top border-secondary border-opacity-25">
                                    <a href="#" id="modalWaBtn" target="_blank" class="ad-modal-btn-wa flex-grow-1">
                                        <i class="fab fa-whatsapp me-2"></i> Inquire on WhatsApp
                                    </a>
                                    <a href="#" id="modalPhoneBtn" class="btn btn-outline-light px-3 py-2 rounded-3 d-flex align-items-center">
                                        <i class="fas fa-phone-alt me-2"></i> Call Us
                                    </a>
                                    <a href="#" id="modalMapBtn" target="_blank" class="btn btn-outline-danger px-3 py-2 rounded-3 d-flex align-items-center d-none">
                                        <i class="fas fa-map-marked-alt me-2"></i> View Map
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
        crossorigin="anonymous"></script>
    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        (function () {
            /* ---- AOS ---- */
            AOS.init({ duration: 700, once: true, offset: 80, easing: 'ease-out-cubic' });

            /* ---- Navbar ---- */
            var navbar = document.getElementById('mainNavbar');
            var toggler = document.getElementById('navToggler');
            var collapse = document.getElementById('navbarNav');
            var overlay = document.getElementById('mobileOverlay');
            var closer = document.getElementById('navClose');
            var links = document.querySelectorAll('.nav-link');
            var sects = document.querySelectorAll('section[id], footer[id]');

            function openMenu() { collapse.classList.add('show'); overlay.classList.add('active'); toggler.setAttribute('aria-expanded', 'true'); document.body.style.overflow = 'hidden'; }
            function closeMenu() { collapse.classList.remove('show'); overlay.classList.remove('active'); toggler.setAttribute('aria-expanded', 'false'); document.body.style.overflow = ''; }
            toggler.addEventListener('click', function () { collapse.classList.contains('show') ? closeMenu() : openMenu(); });
            closer.addEventListener('click', closeMenu);
            overlay.addEventListener('click', closeMenu);

            links.forEach(function (l) {
                l.addEventListener('click', function (e) {
                    e.preventDefault();
                    var t = document.querySelector(this.getAttribute('href'));
                    if (t) { window.scrollTo({ top: t.getBoundingClientRect().top + window.pageYOffset - 80, behavior: 'smooth' }); }
                    closeMenu();
                });
            });

            /* ---- Scroll spy + navbar bg ---- */
            function onScroll() {
                navbar.classList.toggle('scrolled', window.scrollY > 50);
                var cur = '';
                sects.forEach(function (s) { if (window.pageYOffset >= s.offsetTop - 120) cur = s.id; });
                links.forEach(function (l) { l.classList.toggle('active', l.getAttribute('href') === '#' + cur); });
            }
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();

            /* ---- Counter Animation ---- */
            var counted = false;
            function animateCounters() {
                if (counted) return;
                var nums = document.querySelectorAll('.stat-number');
                if (!nums.length) return;
                var rect = nums[0].getBoundingClientRect();
                if (rect.top < window.innerHeight - 60) {
                    counted = true;
                    nums.forEach(function (el) {
                        var target = +el.getAttribute('data-count');
                        var duration = 1800, startTime = null;
                        function step(ts) {
                            if (!startTime) startTime = ts;
                            var progress = Math.min((ts - startTime) / duration, 1);
                            var eased = 1 - Math.pow(1 - progress, 3);
                            el.textContent = Math.floor(eased * target);
                            if (progress < 1) requestAnimationFrame(step);
                        }
                        requestAnimationFrame(step);
                    });
                }
            }
            window.addEventListener('scroll', animateCounters, { passive: true });
            animateCounters();

            /* ---- Cursor glow (desktop) ---- */
            if (window.matchMedia('(pointer:fine)').matches) {
                var glow = document.getElementById('cursorGlow');
                document.addEventListener('mousemove', function (e) {
                    glow.style.transform = 'translate(' + e.clientX + 'px,' + e.clientY + 'px)';
                });
            }

            /* ---- Card tilt on hover ---- */
            document.querySelectorAll('.svc-card').forEach(function (card) {
                card.addEventListener('mousemove', function (e) {
                    var r = card.getBoundingClientRect();
                    var x = (e.clientX - r.left) / r.width - 0.5;
                    var y = (e.clientY - r.top) / r.height - 0.5;
                    card.style.transform = 'perspective(800px) rotateY(' + (x * 8) + 'deg) rotateX(' + (-y * 8) + 'deg) translateY(-8px)';
                    var g = card.querySelector('.svc-card-glow');
                    if (g) g.style.background = 'radial-gradient(circle at ' + (e.clientX - r.left) + 'px ' + (e.clientY - r.top) + 'px, rgba(229,57,53,0.12), transparent 60%)';
                });
                card.addEventListener('mouseleave', function () {
                    card.style.transform = '';
                    var g = card.querySelector('.svc-card-glow');
                    if (g) g.style.background = '';
                });
            });

            /* ---- Property Ads Filter ---- */
            var filterBtns = document.querySelectorAll('.ad-filter-btn');
            var adItems = document.querySelectorAll('.ad-grid-item');

            filterBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    filterBtns.forEach(function (b) { b.classList.remove('active'); });
                    this.classList.add('active');
                    var filter = this.getAttribute('data-filter');

                    adItems.forEach(function (item) {
                        var itemCat = item.getAttribute('data-category');
                        if (filter === 'all' || itemCat === filter) {
                            item.style.display = '';
                            item.style.opacity = '1';
                        } else {
                            item.style.display = 'none';
                            item.style.opacity = '0';
                        }
                    });
                });
            });

            /* ---- Property Ads Modal Controller ---- */
            var modalEl = document.getElementById('propertyAdModal');
            var modalInstance = null;
            if (modalEl) {
                modalInstance = new bootstrap.Modal(modalEl);
            }

            document.querySelectorAll('.open-ad-modal').forEach(function (trigger) {
                trigger.addEventListener('click', function (e) {
                    e.preventDefault();
                    if (!modalInstance) return;

                    var title = this.getAttribute('data-title') || 'Property Details';
                    var image = this.getAttribute('data-image') || '';
                    var category = this.getAttribute('data-category') || 'Land Sale';
                    var badge = this.getAttribute('data-badge') || '';
                    var price = this.getAttribute('data-price') || '';
                    var location = this.getAttribute('data-location') || '';
                    var specs = this.getAttribute('data-specs') || '';
                    var desc = this.getAttribute('data-desc') || '';
                    var mapUrl = this.getAttribute('data-map') || '';
                    var waUrl = this.getAttribute('data-whatsapp') || '#';
                    var phone = this.getAttribute('data-phone') || '+94742586690';

                    document.getElementById('propertyAdModalLabel').textContent = title;
                    document.getElementById('modalImg').src = image;
                    document.getElementById('modalImg').alt = title;
                    document.getElementById('modalCategoryBadge').textContent = category;

                    var customBadgeEl = document.getElementById('modalCustomBadge');
                    if (badge && badge.trim() !== '') {
                        customBadgeEl.textContent = badge;
                        customBadgeEl.classList.remove('d-none');
                    } else {
                        customBadgeEl.classList.add('d-none');
                    }

                    document.getElementById('modalLocation').textContent = location || 'Kegalle, Sri Lanka';
                    document.getElementById('modalPrice').textContent = price || 'Price on Inquire';
                    document.getElementById('modalSpecs').textContent = specs || 'Full Clear Deeds';
                    document.getElementById('modalDesc').textContent = desc || 'Contact Win Win Solutions directly for full deeds, survey plans, and an accompanied site visit.';

                    var waBtn = document.getElementById('modalWaBtn');
                    waBtn.href = waUrl;

                    var phoneBtn = document.getElementById('modalPhoneBtn');
                    phoneBtn.href = 'tel:' + phone.replace(/[^0-9+]/g, '');

                    var mapBtn = document.getElementById('modalMapBtn');
                    if (mapUrl && mapUrl.trim() !== '') {
                        mapBtn.href = mapUrl;
                        mapBtn.classList.remove('d-none');
                    } else {
                        mapBtn.classList.add('d-none');
                    }

                    modalInstance.show();
                });
            });

        })();
    </script>
</body>

</html>
