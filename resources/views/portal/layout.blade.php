<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Win Win Solutions | Land Sales, Real Estate & Development ERP')</title>

    <link rel="icon" href="/images/logo.png" type="image/png">
    <meta name="description" content="Win Win Solutions - Leading real estate brokering, land development project management, and financial feasibility ERP in Kegalle, Kandy, and Sri Lanka.">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />

    <!-- Brand CSS -->
    <link rel="stylesheet" href="/css/style.css">

    <style>
        :root {
            --winwin-red: #E53935;
            --winwin-dark-red: #b71c1c;
            --winwin-bg: #06080f;
            --winwin-card: #0d1117;
            --winwin-card-border: #1e2638;
        }
        body {
            background-color: var(--winwin-bg);
            color: #e2e8f0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow-x: hidden;
        }
        h1, h2, h3, h4, h5, .brand-font {
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
        }
        .text-winwin-red {
            color: var(--winwin-red) !important;
        }
        .bg-winwin-card {
            background-color: var(--winwin-card);
            border: 1px solid var(--winwin-card-border);
            border-radius: 12px;
        }
        .badge-winwin {
            background: linear-gradient(135deg, var(--winwin-red), var(--winwin-dark-red));
            color: #fff;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .btn-winwin-red {
            background: linear-gradient(135deg, #E53935 0%, #b71c1c 100%);
            color: #fff;
            font-weight: 700;
            border: none;
            padding: 10px 22px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .btn-winwin-red:hover {
            background: linear-gradient(135deg, #f44336 0%, #c62828 100%);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(229, 57, 53, 0.4);
        }
        .btn-winwin-outline {
            border: 1px solid #E53935;
            color: #E53935;
            font-weight: 700;
            padding: 9px 20px;
            border-radius: 8px;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        .btn-winwin-outline:hover {
            background-color: #E53935;
            color: #fff;
        }
        .nav-logo-img {
            height: 42px;
            width: auto;
            border-radius: 6px;
        }
        .cursor-glow {
            position: fixed;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(229, 57, 53, 0.12) 0%, transparent 70%);
            pointer-events: none;
            transform: translate(-50%, -50%);
            z-index: 9999;
            transition: opacity 0.3s ease;
        }
        .property-card {
            transition: transform 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
        }
        .property-card:hover {
            transform: translateY(-5px);
            border-color: #E53935;
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- Glow Effect -->
    <div class="cursor-glow" id="cursorGlow"></div>

    <!-- Main Navigation Bar -->
    <nav class="navbar navbar-expand-lg fixed-top py-3" style="background: rgba(6, 8, 15, 0.92); backdrop-filter: blur(12px); border-bottom: 1px solid #1a2234;">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}" style="gap: 12px; text-decoration: none;">
                <img src="/images/logo.png" alt="Win Win Solutions" class="nav-logo-img">
                <div class="d-flex flex-column justify-content-center">
                    <span class="text-white brand-font" style="font-size: 1.25rem; line-height: 1; letter-spacing: -0.5px;">WIN WIN</span>
                    <span style="font-size: 0.8rem; line-height: 1; margin-top: 3px; color: #E53935; letter-spacing: 2px; font-weight: 800;">SOLUTIONS</span>
                </div>
            </a>

            <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav ms-auto me-lg-4 mb-2 mb-lg-0 align-items-center" style="gap: 16px;">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'text-winwin-red fw-bold' : 'text-white' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('properties.*') ? 'text-winwin-red fw-bold' : 'text-white' }}" href="{{ route('properties.index') }}">Brokering Listings</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('projects.*') ? 'text-winwin-red fw-bold' : 'text-white' }}" href="{{ route('projects.index') }}">Land Projects & ERP</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('home') }}#services">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('home') }}#contact">Contact</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center" style="gap: 12px;">
                    <a href="/admin" class="btn btn-winwin-outline btn-sm">
                        <i class="fas fa-lock me-1"></i> Operations ERP
                    </a>
                    <a href="https://wa.me/94742586690" target="_blank" class="btn btn-winwin-red btn-sm">
                        <i class="fab fa-whatsapp me-1"></i> +94 74 258 6690
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Page Content Container with Top Padding for Fixed Nav -->
    <main style="padding-top: 85px; min-height: 80vh;">
        @if(session('success'))
            <div class="container mt-3">
                <div class="alert alert-success alert-dismissible fade show bg-success text-white border-0" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="py-5 mt-5" style="background-color: #03050a; border-top: 1px solid #141c2b;">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="d-flex align-items-center mb-3" style="gap: 12px;">
                        <img src="/images/logo.png" alt="Win Win Solutions" style="height: 38px;">
                        <div>
                            <span class="text-white brand-font fs-5">WIN WIN SOLUTIONS</span><br>
                            <span class="text-winwin-red small fw-bold" style="letter-spacing: 1.5px;">(PVT) LTD</span>
                        </div>
                    </div>
                    <p class="text-secondary small" style="line-height: 1.7;">
                        Sri Lanka's leading enterprise real estate brokering network and land development project management ERP. Delivering trusted title clearance, precision feasibility engineering, and verified property investments across Kegalle, Kandy, and Sabaragamuwa.
                    </p>
                </div>
                <div class="col-lg-2 col-6">
                    <h6 class="text-white fw-bold mb-3 brand-font">Quick Links</h6>
                    <ul class="list-unstyled small text-secondary" style="line-height: 2;">
                        <li><a href="{{ route('home') }}" class="text-secondary text-decoration-none">Home</a></li>
                        <li><a href="{{ route('properties.index') }}" class="text-secondary text-decoration-none">Properties For Sale</a></li>
                        <li><a href="{{ route('projects.index') }}" class="text-secondary text-decoration-none">Land Development ERP</a></li>
                        <li><a href="/admin" class="text-secondary text-decoration-none">Admin Panel</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-6">
                    <h6 class="text-white fw-bold mb-3 brand-font">Branches</h6>
                    <ul class="list-unstyled small text-secondary" style="line-height: 2;">
                        <li><i class="fas fa-map-marker-alt text-winwin-red me-2"></i> Kegalle (Head Office)</li>
                        <li><i class="fas fa-map-marker-alt text-winwin-red me-2"></i> Kandy Branch</li>
                        <li><i class="fas fa-map-marker-alt text-winwin-red me-2"></i> Kurunegala</li>
                        <li><i class="fas fa-map-marker-alt text-winwin-red me-2"></i> Colombo Office</li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h6 class="text-white fw-bold mb-3 brand-font">Head Office & Contact</h6>
                    <p class="text-secondary small mb-2">
                        <i class="fas fa-building text-winwin-red me-2"></i> No 08, Jubilee Shopping Mall, Kandy Road, Kegalle 71000
                    </p>
                    <p class="text-secondary small mb-2">
                        <i class="fas fa-phone-alt text-winwin-red me-2"></i> +94 74 258 6690 / 081 5655564
                    </p>
                    <p class="text-secondary small mb-3">
                        <i class="fas fa-envelope text-winwin-red me-2"></i> info@winwinsolutions.lk
                    </p>
                    <div class="d-flex" style="gap: 12px;">
                        <a href="https://facebook.com" class="btn btn-outline-secondary btn-sm rounded-circle"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://wa.me/94742586690" class="btn btn-outline-secondary btn-sm rounded-circle"><i class="fab fa-whatsapp"></i></a>
                        <a href="https://youtube.com" class="btn btn-outline-secondary btn-sm rounded-circle"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            <div class="border-top border-secondary border-opacity-10 mt-4 pt-3 text-center small text-secondary">
                &copy; {{ date('Y') }} Win Win Solutions (Pvt) Ltd. All rights reserved. Powered by Win Win Enterprise Web Portal.
            </div>
        </div>
    </footer>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });

        // Cursor Glow Follower
        const glow = document.getElementById('cursorGlow');
        window.addEventListener('mousemove', (e) => {
            if (glow) {
                glow.style.left = e.clientX + 'px';
                glow.style.top = e.clientY + 'px';
            }
        });
    </script>
    @yield('scripts')
</body>
</html>
