<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oshen Sathsara Hettiwana | Software Engineer & Director at Win Win Solutions</title>

    <link rel="icon" href="img/win win solutions-white-bg.jpg" type="image/jpeg">

    <!-- Essential SEO Meta Tags -->
    <meta name="description" content="Official portfolio of Oshen Sathsara Hettiwana, Director at Win Win Solutions and Software Engineer from Sri Lanka. Explore my skills, experience, and projects.">
    <meta name="keywords" content="Oshen Sathsara Hettiwana, Oshen Sathsara, Software Engineer Sri Lanka, Win Win Solutions Director, Full Stack Developer, Web Developer Kegalle">
    <meta name="author" content="Oshen Sathsara Hettiwana">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">

    <!-- Open Graph / Social SEO -->
    <meta property="og:type" content="profile">
    <meta property="og:title" content="Oshen Sathsara Hettiwana | Software Engineer & Director">
    <meta property="og:description" content="Official portfolio of Oshen Sathsara Hettiwana, Director at Win Win Solutions and Software Engineer.">
    <meta property="og:image" content="https://winwinsolutions.lk/img/oshen-sathsara-hettiwana.jpg">
    <meta property="profile:first_name" content="Oshen">
    <meta property="profile:last_name" content="Hettiwana">

    <!-- Schema Markup for Person -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Person",
      "name": "Oshen Sathsara Hettiwana",
      "jobTitle": "Director & Software Engineer",
      "worksFor": {
        "@type": "Organization",
        "name": "Win Win Solutions"
      },
      "image": "https://winwinsolutions.lk/img/oshen-sathsara-hettiwana.jpg",
      "sameAs": [
        "https://www.linkedin.com/in/oshen-sathsara03/",
        "https://github.com/oshen03",
        "https://www.instagram.com/oshen.sathsara.03/"
      ]
    }
    </script>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    
    <style>
        .text-muted {
            color: var(--text-secondary) !important;
        }
        .profile-img {
            width: 250px;
            height: 250px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid var(--accent);
            box-shadow: 0 0 25px var(--accent-glow);
        }
        .skill-badge {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border);
            color: var(--text-primary);
            font-weight: 500;
            border-radius: 20px;
            padding: 6px 14px;
            font-size: 0.85rem;
            margin: 4px;
            display: inline-block;
            transition: all 0.2s ease;
        }
        .skill-badge:hover {
            border-color: var(--accent);
            background: var(--accent-glow);
            transform: translateY(-2px);
        }
        .cert-item {
            display: flex;
            align-items: start;
            margin-bottom: 1.2rem;
        }
        .cert-item i {
            color: var(--accent);
            font-size: 1.3rem;
            margin-right: 12px;
            margin-top: 2px;
        }
        .contact-link {
            color: var(--text-secondary);
            text-decoration: none;
            transition: color 0.3s;
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
            font-size: 1.05rem;
        }
        .contact-link i {
            color: var(--accent);
            width: 25px;
        }
        .contact-link:hover {
            color: var(--accent);
        }
        .social-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-primary);
            transition: all 0.3s;
            text-decoration: none;
            border: 1px solid var(--border);
        }
        .social-btn:hover {
            background: var(--accent);
            border-color: var(--accent);
            transform: translateY(-3px);
            color: white;
        }
        .re-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 24px;
            transition: var(--transition);
            height: auto;
        }
        .re-card:hover {
            border-color: var(--border-hover);
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        .card-header-icon {
            color: var(--accent);
            margin-right: 10px;
        }
    </style>
</head>

<body>

    <!-- Cursor Glow -->
    <div class="cursor-glow" id="cursorGlow"></div>

    <!-- Mobile Overlay -->
    <div class="mobile-overlay" id="mobileOverlay"></div>

    <!-- ===================== NAVBAR ===================== -->
    <nav class="navbar navbar-expand-lg fixed-top" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.html" style="gap: 12px; text-decoration: none;">
                <div class="nav-logo-box">
                    <img src="img/win win solutions-white-bg.jpg" alt="Win Win Solutions">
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
                    <li class="nav-item"><a class="nav-link" href="index.html#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.html#services">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.html#about">About</a></li>
                </ul>
                <a href="https://wa.me/94742586690" target="_blank" class="btn btn-cta">
                    <i class="fab fa-whatsapp me-2"></i>WhatsApp Us
                </a>
            </div>
        </div>
    </nav>

    <!-- ===================== HERO ===================== -->
    <section class="hero d-flex align-items-center" style="min-height: auto; padding-top: 120px; padding-bottom: 20px;">
        <div class="hero-bg">
            <div class="hero-gradient"></div>
            <div class="hero-grid"></div>
        </div>
        <div class="container hero-content" style="padding-top: 20px;">
            <div class="row align-items-center justify-content-center text-center text-lg-start">
                <div class="col-lg-4 mb-4 mb-lg-0 d-flex justify-content-center">
                    <div class="hero-visual" data-aos="zoom-in" data-aos-duration="1000">
                        <img src="img/oshen-sathsara-hettiwana.jpg" alt="Oshen Sathsara Hettiwana" class="profile-img" onerror="this.src='img/win win solutions-white-bg.jpg'">
                    </div>
                </div>
                <div class="col-lg-8 ps-lg-5">
                    <div class="hero-badge mb-3" data-aos="fade-down" data-aos-duration="600">
                        <span class="badge-dot"></span>Director &amp; Software Engineer
                    </div>
                    <h1 class="hero-heading mb-2" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
                        Oshen Sathsara <br><span class="gradient-text">Hettiwana</span>
                    </h1>
                    <p class="hero-desc mt-4" data-aos="fade-up" data-aos-delay="250" style="font-size: 1.1rem; max-width: 700px;">
                        Director at <strong>Win Win Solutions</strong> and a motivated Software Engineering professional. 
                        Bringing together the worlds of real estate, strategic business growth, branding, digital marketing, 
                        modern full-stack development, cloud infrastructure, and AI/ML fundamentals.
                    </p>
                    <div class="hero-actions mt-4" data-aos="fade-up" data-aos-delay="400">
                        <a href="https://github.com/oshen03" target="_blank" class="social-btn me-2" title="GitHub Profile">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="https://www.linkedin.com/in/oshen-sathsara03/" target="_blank" class="social-btn me-2" title="LinkedIn Profile">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="https://www.instagram.com/oshen.sathsara.03/" target="_blank" class="social-btn me-2" title="Instagram Profile">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="mailto:oshensathsara2003@gmail.com" class="social-btn me-2" title="Send Email">
                            <i class="fas fa-envelope"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================== DETAILS SECTION ===================== -->
    <section class="pb-5 pt-3" style="position: relative; z-index: 2;">
        <div class="container">
            <div class="row g-4 justify-content-center">
                
                <!-- Left Column -->
                <div class="col-lg-4">
                    <!-- Contact Details -->
                    <div class="re-card mb-4" data-aos="fade-up">
                        <h4 class="mb-4 d-flex align-items-center"><i class="fas fa-address-book card-header-icon"></i> Contact Details</h4>
                        <a href="tel:+94774486310" class="contact-link">
                            <i class="fas fa-phone-alt"></i> +94 77 448 6310
                        </a>
                        <a href="mailto:oshensathsara2003@gmail.com" class="contact-link text-break">
                            <i class="fas fa-envelope"></i> oshensathsara2003@gmail.com
                        </a>
                        <div class="contact-link mb-0" style="cursor: default;">
                            <i class="fas fa-map-marker-alt"></i> Kegalle, Sri Lanka
                        </div>
                    </div>

                    <!-- Education -->
                    <div class="re-card mb-4" data-aos="fade-up" data-aos-delay="100">
                        <h4 class="mb-4 d-flex align-items-center"><i class="fas fa-graduation-cap card-header-icon"></i> Education</h4>
                        <div class="mb-0">
                            <h6 class="fw-bold mb-2">BSc (Hons) in Software Engineering</h6>
                            <p class="text-secondary small mb-1">Birmingham City University | Java Institute for Advanced Technology</p>
                            <span class="badge" style="background: var(--accent-glow); color: var(--accent); border: 1px solid var(--accent);">2022 - 2026</span>
                        </div>
                    </div>

                    <!-- Experience -->
                    <div class="re-card mb-4" data-aos="fade-up" data-aos-delay="150">
                        <h4 class="mb-4 d-flex align-items-center"><i class="fas fa-briefcase card-header-icon"></i> Experience</h4>
                        <div class="mb-0">
                            <h6 class="fw-bold mb-2">IT &amp; Digital Marketing Assistant</h6>
                            <p class="text-secondary small mb-0">
                                <a href="https://kvtcampus.lk" target="_blank" class="text-decoration-none" style="color: var(--accent); transition: opacity 0.3s; opacity: 0.8;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.8'">Kegalle Vocational Training Campus</a>
                            </p>
                        </div>
                    </div>

                    <!-- Languages -->
                    <div class="re-card" data-aos="fade-up" data-aos-delay="200">
                        <h4 class="mb-4 d-flex align-items-center"><i class="fas fa-language card-header-icon"></i> Languages</h4>
                        <ul class="list-unstyled mb-0" style="color: var(--text-secondary);">
                            <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Sinhala <span class="text-muted">(Native)</span></li>
                            <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> English <span class="text-muted">(Working Proficiency)</span></li>
                            <li class="mb-0"><i class="fas fa-check-circle text-success me-2"></i> Tamil <span class="text-muted">(Basic)</span></li>
                        </ul>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-lg-8">
                    <!-- Technical Skills -->
                    <div class="re-card mb-4" data-aos="fade-up">
                        <h4 class="mb-4 d-flex align-items-center"><i class="fas fa-laptop-code card-header-icon"></i> Technical Skills</h4>
                        <div class="row g-4">
                            <div class="col-md-12">
                                <h6 class="text-muted fw-bold text-uppercase mb-2" style="font-size: 0.8rem; letter-spacing: 1px;">Programming Languages</h6>
                                <div>
                                    <span class="skill-badge">Java</span>
                                    <span class="skill-badge">JavaScript/TypeScript</span>
                                    <span class="skill-badge">PHP</span>
                                    <span class="skill-badge">Python</span>
                                    <span class="skill-badge">C++</span>
                                    <span class="skill-badge">HTML/CSS</span>
                                    <span class="skill-badge">MATLAB</span>
                                </div>
                            </div>
                            
                            <div class="col-md-12">
                                <h6 class="text-muted fw-bold text-uppercase mb-2" style="font-size: 0.8rem; letter-spacing: 1px;">Frameworks &amp; Libraries</h6>
                                <div>
                                    <span class="skill-badge">React Native</span>
                                    <span class="skill-badge">Bootstrap</span>
                                    <span class="skill-badge">Java Servlets</span>
                                    <span class="skill-badge">Hibernate ORM</span>
                                    <span class="skill-badge">Java Swing</span>
                                </div>
                            </div>
                            
                            <div class="col-md-12">
                                <h6 class="text-muted fw-bold text-uppercase mb-2" style="font-size: 0.8rem; letter-spacing: 1px;">Cloud &amp; DevOps</h6>
                                <div>
                                    <span class="skill-badge">Oracle Cloud Infrastructure (OCI)</span>
                                    <span class="skill-badge">Docker</span>
                                    <span class="skill-badge">Nginx</span>
                                    <span class="skill-badge">GitHub Actions</span>
                                    <span class="skill-badge">CI/CD Pipelines</span>
                                    <span class="skill-badge">VM Deployment</span>
                                </div>
                            </div>
                            
                            <div class="col-md-12">
                                <h6 class="text-muted fw-bold text-uppercase mb-2" style="font-size: 0.8rem; letter-spacing: 1px;">AI / ML Knowledge</h6>
                                <div>
                                    <span class="skill-badge">Machine Learning</span>
                                    <span class="skill-badge">Deep Learning</span>
                                    <span class="skill-badge">NLP</span>
                                    <span class="skill-badge">Computer Vision</span>
                                    <span class="skill-badge">LLMs</span>
                                    <span class="skill-badge">Generative AI</span>
                                </div>
                            </div>
                            
                            <div class="col-md-12">
                                <h6 class="text-muted fw-bold text-uppercase mb-2" style="font-size: 0.8rem; letter-spacing: 1px;">Branding &amp; Digital Marketing</h6>
                                <div>
                                    <span class="skill-badge">Digital Marketing</span>
                                    <span class="skill-badge">Brand Strategy</span>
                                    <span class="skill-badge">SEO Optimization</span>
                                    <span class="skill-badge">Social Media Management</span>
                                </div>
                            </div>
                            
                            <div class="col-md-12">
                                <h6 class="text-muted fw-bold text-uppercase mb-2" style="font-size: 0.8rem; letter-spacing: 1px;">Tools &amp; Platforms</h6>
                                <div>
                                    <span class="skill-badge">Git/GitHub</span>
                                    <span class="skill-badge">Postman</span>
                                    <span class="skill-badge">Microsoft Office</span>
                                    <span class="skill-badge">Adobe Photoshop</span>
                                    <span class="skill-badge">Adobe Illustrator</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Certifications -->
                    <div class="re-card" data-aos="fade-up" data-aos-delay="100">
                        <h4 class="mb-4 d-flex align-items-center"><i class="fas fa-award card-header-icon"></i> Certifications</h4>
                        
                        <div class="cert-item">
                            <i class="fas fa-certificate text-warning"></i>
                            <div>
                                <h6 class="fw-bold mb-1 text-white">Oracle Cloud Infrastructure 2025 Certified AI Foundations Associate</h6>
                                <span class="badge" style="background: rgba(255, 255, 255, 0.1); border: 1px solid var(--border);">Oracle</span>
                            </div>
                        </div>
                        <div class="cert-item">
                            <i class="fas fa-certificate text-warning"></i>
                            <div>
                                <h6 class="fw-bold mb-1 text-white">Oracle Cloud Infrastructure 2025 Certified Foundations Associate</h6>
                                <span class="badge" style="background: rgba(255, 255, 255, 0.1); border: 1px solid var(--border);">Oracle</span>
                            </div>
                        </div>
                        <div class="cert-item mb-0">
                            <i class="fas fa-certificate text-warning"></i>
                            <div>
                                <h6 class="fw-bold mb-1 text-white">Postman API Fundamentals Student Expert</h6>
                                <span class="badge" style="background: rgba(255, 255, 255, 0.1); border: 1px solid var(--border);">Postman</span>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <!-- Script Initializations -->
    <script>
        AOS.init();

        /* Navbar Scrolled effect */
        window.addEventListener('scroll', function () {
            const navbar = document.getElementById('mainNavbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        /* Cursor Glow effect */
        const cursorGlow = document.getElementById('cursorGlow');
        document.addEventListener('mousemove', (e) => {
            cursorGlow.style.transform = `translate(${e.clientX}px, ${e.clientY}px)`;
        });

        /* Mobile Menu */
        const toggler = document.getElementById('navToggler');
        const closeBtn = document.getElementById('navClose');
        const navbarNav = document.getElementById('navbarNav');
        const overlay = document.getElementById('mobileOverlay');

        function toggleMenu() {
            navbarNav.classList.toggle('show');
            overlay.classList.toggle('active');
            toggler.classList.toggle('active');
        }

        if (toggler) toggler.addEventListener('click', toggleMenu);
        if (closeBtn) closeBtn.addEventListener('click', toggleMenu);
        if (overlay) overlay.addEventListener('click', toggleMenu);
    </script>
</body>
</html>