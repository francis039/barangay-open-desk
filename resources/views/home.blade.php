<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#123a66">
    <meta property="og:title" content="Barangay Bagacay | Community Open Desk">
    <meta property="og:description" content="Find local updates, meet your barangay officials, and access your resident portal in one place.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ route('home') }}">
    <meta property="og:image" content="{{ asset('images/officials/pro1.jpg') }}">
    <meta property="og:image:alt" content="Barangay Bagacay official">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Barangay Bagacay | Community Open Desk">
    <meta name="twitter:description" content="Find local updates, meet your barangay officials, and access your resident portal in one place.">
    <meta name="twitter:image" content="{{ asset('images/officials/pro1.jpg') }}">
    <title>Barangay Bagacay | Community Open Desk</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/brgy_logo/Bagacay%20logo.jpg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --barangay-navy: #123a66;
            --barangay-blue: #1769aa;
            --barangay-gold: #f2bd56;
            --barangay-ink: #18324b;
            --barangay-muted: #63758a;
            --barangay-cloud: #f3f7fb;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            color: var(--barangay-ink);
            background: #fff;
            font-family: "Instrument Sans", "Segoe UI", sans-serif;
        }

        .site-navbar {
            background: rgba(255, 255, 255, .96);
            border-bottom: 1px solid rgba(18, 58, 102, .08);
            backdrop-filter: blur(12px);
        }

        .brand-mark {
            display: inline-grid;
            width: 42px;
            height: 42px;
            place-items: center;
            color: #fff;
            background: var(--barangay-navy);
            border-radius: 14px;
            font-size: 1.15rem;
        }

        .navbar-brand {
            color: var(--barangay-navy);
            letter-spacing: -.025em;
        }

        .site-navbar .nav-link {
            color: #52677e;
            font-weight: 600;
        }

        .site-navbar .nav-link:hover,
        .site-navbar .nav-link:focus {
            color: var(--barangay-blue);
        }

        .hero {
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(ellipse at 12% 5%, rgba(242, 189, 86, .18), transparent 33%),
                linear-gradient(135deg, #f6f9fc 0%, #eaf3fb 58%, #f7f8f5 100%);
        }

        .hero::after {
            position: absolute;
            right: -9rem;
            bottom: -16rem;
            width: 34rem;
            height: 34rem;
            border: 1px solid rgba(23, 105, 170, .12);
            border-radius: 50%;
            content: "";
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .location-pill {
            display: inline-flex;
            align-items: center;
            gap: .55rem;
            padding: .6rem .9rem;
            color: var(--barangay-navy);
            background: #fff;
            border: 1px solid rgba(18, 58, 102, .1);
            border-radius: 999px;
            box-shadow: 0 8px 24px rgba(27, 59, 91, .06);
            font-size: .88rem;
            font-weight: 600;
        }

        .hero-title {
            max-width: 650px;
            color: var(--barangay-navy);
            font-size: clamp(2.5rem, 5vw, 4.25rem);
            letter-spacing: -.055em;
            line-height: 1.06;
        }

        .hero-title span {
            color: var(--barangay-blue);
        }

        .hero-copy {
            max-width: 560px;
            color: var(--barangay-muted);
            font-size: 1.1rem;
            line-height: 1.75;
        }

        .btn-community {
            color: #fff;
            background: var(--barangay-blue);
            border-color: var(--barangay-blue);
            box-shadow: 0 10px 22px rgba(23, 105, 170, .18);
        }

        .btn-community:hover,
        .btn-community:focus {
            color: #fff;
            background: var(--barangay-navy);
            border-color: var(--barangay-navy);
        }

        .btn-login {
            color: var(--barangay-navy);
            background: rgba(255, 255, 255, .7);
            border: 1px solid rgba(18, 58, 102, .18);
        }

        .btn-login:hover,
        .btn-login:focus {
            color: var(--barangay-blue);
            background: #fff;
            border-color: var(--barangay-blue);
        }

        .hero-note {
            color: #718298;
            font-size: .9rem;
        }

        .map-card {
            border: 1px solid rgba(18, 58, 102, .08);
            border-radius: 1.25rem;
            box-shadow: 0 24px 60px rgba(22, 54, 84, .14);
        }

        .map-heading-icon {
            display: inline-grid;
            width: 48px;
            height: 48px;
            place-items: center;
            color: var(--barangay-blue);
            background: #eaf3fb;
            border-radius: 15px;
            font-size: 1.3rem;
        }

        .map-frame {
            min-height: 300px;
        }

        .map-frame iframe {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }

        .section-intro {
            color: var(--barangay-muted);
        }

        .availability-badge-out {
            color: #212529;
            background-color: #fd7e14;
        }

        .quick-links {
            background: var(--barangay-cloud);
        }

        .quick-link-card {
            height: 100%;
            padding: 1.35rem;
            background: #fff;
            border: 1px solid rgba(18, 58, 102, .08);
            border-radius: 1rem;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .quick-link-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 16px 35px rgba(22, 54, 84, .09);
        }

        .quick-link-icon {
            display: inline-grid;
            width: 44px;
            height: 44px;
            place-items: center;
            color: var(--barangay-blue);
            background: #eaf3fb;
            border-radius: 13px;
            font-size: 1.15rem;
        }

        .quick-link-card a {
            color: var(--barangay-navy);
            text-decoration: none;
        }

        .quick-link-card a:hover {
            color: var(--barangay-blue);
        }

        .site-footer {
            color: rgba(255, 255, 255, .76);
            background: #102d4d;
        }

        .site-footer a {
            color: #fff;
        }

        @media (max-width: 575.98px) {
            .hero-title {
                font-size: 2.65rem;
            }

            .map-frame {
                min-height: 250px;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg site-navbar sticky-top">
        <div class="container py-2">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ route('home') }}">
                <span class="brand-mark"><i class="bi bi-buildings-fill"></i></span>
                <span>Barangay Bagacay <small class="d-block text-secondary fw-normal">Community Open Desk</small></span>
            </a>
            <button class="navbar-toggler border-0 shadow-none" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarContent"
                aria-controls="navbarContent"
                aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3 py-3 py-lg-0">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#officials">Officials</a></li>
                    <li class="nav-item"><a class="nav-link" href="#announcements">Announcements</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Location</a></li>
                    <li class="nav-item">
                        <a href="{{ route('resident.login') }}" class="btn btn-community rounded-pill px-4">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Resident Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        <section class="hero py-5" id="home">
            <div class="container py-lg-5">
                <div class="row align-items-center g-5 hero-content">
                    <div class="col-12 col-lg-6">
                        <span class="location-pill mb-4">
                            <i class="bi bi-geo-alt-fill text-danger"></i>
                            Calbayog City, Samar
                        </span>

                        <h1 class="hero-title fw-bold mb-4">
                            Your barangay,<br>
                            <span>closer to home.</span>
                        </h1>

                        <p class="hero-copy mb-4">
                            Welcome to the Barangay Bagacay Community Open Desk.
                            Find local updates, meet your barangay officials, and access your resident portal in one place.
                        </p>

                        <div class="d-flex flex-column flex-sm-row gap-3">
                            <a href="{{ route('residents.register') }}" class="btn btn-community btn-lg rounded-pill px-4">
                                <i class="bi bi-person-plus me-2"></i>Register as a Resident
                            </a>
                            <a href="{{ route('resident.login') }}" class="btn btn-login btn-lg rounded-pill px-4">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Resident Login
                            </a>
                        </div>

                        <p class="hero-note mt-4 mb-0">
                            <i class="bi bi-shield-check text-success me-1"></i>
                            Registration requests are reviewed by the barangay admin.
                        </p>
                    </div>

                    <div class="col-12 col-lg-6" id="contact">
                        <div class="card map-card overflow-hidden">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="map-heading-icon"><i class="bi bi-geo-alt-fill"></i></span>
                                    <div>
                                        <h2 class="h5 fw-bold mb-1">Find Barangay Bagacay</h2>
                                        <p class="text-secondary small mb-0">Calbayog City, Samar</p>
                                    </div>
                                </div>
                            </div>
                            <div class="map-frame position-relative">
                                <iframe
                                    src="https://www.google.com/maps?q=12.0593,124.6144&output=embed"
                                    title="Map showing Barangay Bagacay"
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"
                                    allowfullscreen>
                                </iframe>
                            </div>
                            <div class="card-body px-4 py-3 d-flex justify-content-between align-items-center gap-3 flex-wrap">
                                <span class="small text-secondary">
                                    <i class="bi bi-pin-map-fill text-danger me-1"></i>Barangay Bagacay
                                </span>
                                <a href="https://www.google.com/maps?q=12.0593,124.6144"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                    Get Directions <i class="bi bi-arrow-up-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="quick-links py-5">
            <div class="container">
                <div class="row g-3">
                    <div class="col-12 col-md-4">
                        <div class="quick-link-card d-flex gap-3">
                            <span class="quick-link-icon flex-shrink-0"><i class="bi bi-person-vcard"></i></span>
                            <div>
                                <h2 class="h6 fw-bold mb-1">Resident Registration</h2>
                                <p class="small text-secondary mb-2">Create an account to access the resident portal.</p>
                                <a href="{{ route('residents.register') }}" class="small fw-semibold">Get started <i class="bi bi-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="quick-link-card d-flex gap-3">
                            <span class="quick-link-icon flex-shrink-0"><i class="bi bi-megaphone"></i></span>
                            <div>
                                <h2 class="h6 fw-bold mb-1">Community Updates</h2>
                                <p class="small text-secondary mb-2">Read the latest barangay news and announcements.</p>
                                <a href="#announcements" class="small fw-semibold">See updates <i class="bi bi-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="quick-link-card d-flex gap-3">
                            <span class="quick-link-icon flex-shrink-0"><i class="bi bi-people"></i></span>
                            <div>
                                <h2 class="h6 fw-bold mb-1">Barangay Officials</h2>
                                <p class="small text-secondary mb-2">Meet the public servants representing the community.</p>
                                <a href="#officials" class="small fw-semibold">Meet the team <i class="bi bi-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @include('partials.about')

        </section>
        @include('partials.officials')
        @include('partials.announcements')
    </main>

    <footer class="site-footer py-4">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
            <p class="small mb-0">&copy; {{ date('Y') }} Barangay Bagacay. All rights reserved.</p>
            <a href="{{ route('admin.login') }}" class="btn btn-outline-light btn-sm rounded-pill px-3">
                <i class="bi bi-shield-lock me-1"></i>Admin Login
            </a>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>