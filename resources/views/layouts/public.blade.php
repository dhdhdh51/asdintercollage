<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- SEO Meta Tags -->
    <title>@yield('title', $siteSettings['site_name'] ?? 'School')</title>
    <meta name="description" content="@yield('meta_description', $siteSettings['meta_description'] ?? '')">
    <meta name="keywords" content="@yield('meta_keywords', $siteSettings['meta_keywords'] ?? '')">
    <meta name="robots" content="@yield('robots', 'index, follow')">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph -->
    <meta property="og:title" content="@yield('og_title', $siteSettings['og_title'] ?? $siteSettings['site_name'] ?? 'School')">
    <meta property="og:description" content="@yield('og_description', $siteSettings['og_description'] ?? $siteSettings['meta_description'] ?? '')">
    <meta property="og:image" content="@yield('og_image', $siteSettings['og_image'] ?? '')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">

    <!-- Schema Markup -->
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "EducationalOrganization",
        "name": "{{ $siteSettings['schema_name'] ?? $siteSettings['site_name'] ?? 'School' }}",
        "description": "{{ $siteSettings['schema_description'] ?? $siteSettings['meta_description'] ?? '' }}",
        "url": "{{ $siteSettings['schema_url'] ?? url('/') }}",
        "telephone": "{{ $siteSettings['schema_phone'] ?? $siteSettings['contact_phone'] ?? '' }}",
        "address": {
            "@@type": "PostalAddress",
            "streetAddress": "{{ $siteSettings['schema_address'] ?? $siteSettings['contact_address'] ?? '' }}"
        }
    }
    </script>

    @if(!empty($siteSettings['favicon']))
        <link rel="icon" type="image/x-icon" href="{{ $siteSettings['favicon'] }}">
    @endif

    <link href="{{ asset('assets/vendor/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        :root{
            --brand:#15396b; --brand-2:#1d4e96; --brand-ink:#0d2748;
            --accent:#f0a81c; --accent-2:#d9920a;
            --ink:#15233b; --muted:#5a6b86; --line:#e7edf5; --soft:#f5f8fc;
        }
        *{scroll-behavior:smooth}
        html,body{overflow-x:hidden;max-width:100%}
        img{max-width:100%;height:auto}
        body{font-family:'Plus Jakarta Sans',system-ui,sans-serif;color:var(--ink);}
        h1,h2,h3,h4,.display-serif{font-family:'Playfair Display',Georgia,serif;}
        .text-brand{color:var(--brand)!important}
        .bg-brand{background:var(--brand)!important}
        .fw-900{font-weight:800}
        a{text-decoration:none}

        /* Top bar */
        .topbar{background:var(--brand-ink);color:#cfe0f5;font-size:.82rem}
        .topbar a{color:#cfe0f5}
        .topbar a:hover{color:#fff}

        /* Navbar */
        .navbar{background:#fff;box-shadow:0 1px 0 var(--line);transition:background .3s,box-shadow .3s,padding .3s}
        .navbar.scrolled{box-shadow:0 6px 24px rgba(13,39,72,.10)}
        /* Homepage: transparent over the hero, sticky solid on mobile */
        .navbar.nav-overlay{position:sticky;top:0;z-index:1030}
        @media(min-width:992px){
            .navbar.nav-overlay{position:absolute;top:0;left:0;right:0;background:transparent;box-shadow:none}
            .navbar.nav-overlay .nav-link{color:rgba(255,255,255,.92)}
            .navbar.nav-overlay .nav-link:hover,.navbar.nav-overlay .nav-link.active{color:#fff}
            .navbar.nav-overlay .brand-name{color:#fff}
            .navbar.nav-overlay.scrolled{position:fixed;background:#fff;box-shadow:0 6px 24px rgba(13,39,72,.10)}
            .navbar.nav-overlay.scrolled .nav-link{color:#33425c}
            .navbar.nav-overlay.scrolled .nav-link:hover,.navbar.nav-overlay.scrolled .nav-link.active{color:var(--brand)}
            .navbar.nav-overlay.scrolled .brand-name{color:var(--brand)}
        }
        .brand-name{font-family:'Playfair Display',serif;font-weight:800;color:var(--brand);font-size:1.25rem;line-height:1.05}
        .brand-sub{font-size:.62rem;letter-spacing:.14em;text-transform:uppercase;color:var(--accent-2);font-family:'Plus Jakarta Sans',sans-serif;font-weight:700}
        .navbar .nav-link{color:#33425c;font-weight:600;font-size:.94rem;padding:.4rem .9rem;border-radius:8px}
        .navbar .nav-link:hover,.navbar .nav-link.active{color:var(--brand)}
        .logo-badge{width:46px;height:46px;background:linear-gradient(135deg,var(--brand),var(--brand-2));border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-family:'Playfair Display',serif;font-weight:800;font-size:1.3rem;box-shadow:0 6px 16px rgba(21,57,107,.25)}
        .btn-accent{background:var(--accent);border:none;color:#1c1407;font-weight:700;border-radius:10px}
        .btn-accent:hover{background:var(--accent-2);color:#1c1407}
        .btn-brand{background:var(--brand);border:none;color:#fff;font-weight:700;border-radius:10px}
        .btn-brand:hover{background:var(--brand-ink);color:#fff}
        .btn-ghost{border:1.5px solid rgba(255,255,255,.6);color:#fff;font-weight:600;border-radius:10px}
        .btn-ghost:hover{background:#fff;color:var(--brand)}

        /* ---- Mobile navigation: premium dropdown panel (below lg) ---- */
        @media(max-width:991.98px){
            .navbar-toggler{border:none;padding:.3rem .45rem;line-height:1}
            .navbar-toggler:focus,.navbar-toggler:active{box-shadow:none;outline:none}
            .navbar-toggler-icon{background-image:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='%2315396b' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2.6' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e")}
            #nav{margin-top:.8rem;background:#fff;border:1px solid var(--line);border-radius:16px;box-shadow:0 20px 44px rgba(13,39,72,.16);padding:.5rem}
            #nav .navbar-nav{gap:0!important;margin-left:0!important}
            #nav .nav-link{display:flex;align-items:center;padding:.9rem 1rem!important;margin:0;border-radius:10px;font-size:1rem;font-weight:600;color:#2a3952;border-bottom:1px solid var(--line)}
            #nav .nav-item:nth-last-child(2) .nav-link{border-bottom:none}
            #nav .nav-link::after{content:"\F285";font-family:"bootstrap-icons";margin-left:auto;font-size:.8rem;opacity:.3;font-weight:400}
            #nav .nav-link:hover,#nav .nav-link.active{background:var(--soft);color:var(--brand)}
            #nav .nav-link.active::after{opacity:.55}
            #nav .nav-item.ms-lg-2{margin-top:.55rem}
            #nav .btn-accent{display:flex;width:100%;justify-content:center;align-items:center;padding:.9rem 1rem!important}
        }

        /* Sections */
        .eyebrow{color:var(--accent-2);font-weight:700;letter-spacing:.12em;text-transform:uppercase;font-size:.78rem;font-family:'Plus Jakarta Sans',sans-serif}
        .section{padding:5rem 0}
        .soft{background:var(--soft)}
        .card-elev{border:1px solid var(--line);border-radius:16px;background:#fff;box-shadow:0 10px 30px rgba(13,39,72,.05);transition:.25s}
        .card-elev:hover{transform:translateY(-4px);box-shadow:0 18px 40px rgba(13,39,72,.12)}
        footer.site-footer{background:var(--brand-ink);color:#9fb3cf}
        footer.site-footer a{color:#9fb3cf}
        footer.site-footer a:hover{color:#fff}

        /* ---- Global premium theme applied to every inner page (forms, cards, buttons) ---- */
        .btn-primary{background:var(--brand);border-color:var(--brand);color:#fff;border-radius:10px;font-weight:700}
        .btn-primary:hover,.btn-primary:focus,.btn-primary:active{background:var(--brand-ink)!important;border-color:var(--brand-ink)!important;color:#fff}
        .btn-outline-primary{color:var(--brand);border-color:var(--brand);border-radius:10px;font-weight:600}
        .btn-outline-primary:hover{background:var(--brand);border-color:var(--brand);color:#fff}
        .btn-success{background:#0e7c66;border-color:#0e7c66;border-radius:10px;font-weight:700}
        .btn-success:hover{background:#0a5f4e;border-color:#0a5f4e}
        .text-primary{color:var(--brand)!important}
        .card{border:1px solid var(--line);border-radius:16px;box-shadow:0 10px 30px rgba(13,39,72,.06)}
        .card.p-4{padding:1.75rem!important}
        .section-title{font-family:'Playfair Display',serif;font-weight:800;color:var(--brand-ink)}
        .form-label{font-weight:600;color:#33425c;font-size:.9rem;margin-bottom:.3rem}
        .form-control,.form-select{border-radius:10px;border-color:#dfe7f1;padding:.62rem .9rem;font-size:.92rem}
        .form-control:focus,.form-select:focus{border-color:var(--brand-2);box-shadow:0 0 0 3px rgba(29,78,150,.12)}
        .alert{border-radius:12px}
        .input-group-text,.badge{border-radius:8px}
        /* form section sub-headings: branded + spaced instead of cramped */
        .card h6.border-bottom{color:var(--brand)!important;font-weight:700;margin-top:1.6rem;padding-bottom:.5rem!important;border-color:var(--line)!important}
        .card .row > [class*="col"]:first-child h6.border-bottom{margin-top:.2rem}
    </style>
    @stack('styles')
</head>
<body>
    @php $sName = $siteSettings['site_name'] ?? 'Our School'; @endphp

    <!-- Top contact bar -->
    @if(!empty($siteSettings['contact_phone']) || !empty($siteSettings['contact_email']))
    <div class="topbar py-2 d-none d-md-block">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex gap-4">
                @if(!empty($siteSettings['contact_phone']))<span><i class="bi bi-telephone me-2"></i>{{ $siteSettings['contact_phone'] }}</span>@endif
                @if(!empty($siteSettings['contact_email']))<a href="mailto:{{ $siteSettings['contact_email'] }}"><i class="bi bi-envelope me-2"></i>{{ $siteSettings['contact_email'] }}</a>@endif
            </div>
            <div class="d-flex gap-3">
                @if(!empty($siteSettings['contact_address']))<span><i class="bi bi-geo-alt me-2"></i>{{ $siteSettings['contact_address'] }}</span>@endif
            </div>
        </div>
    </div>
    @endif

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg py-2 {{ request()->routeIs('home') ? 'nav-overlay' : 'sticky-top' }}" id="mainNav">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                @if(!empty($siteSettings['logo']))
                    <img src="{{ $siteSettings['logo'] }}" alt="{{ $sName }}" style="height:48px">
                @else
                    <div class="logo-badge">{{ strtoupper(substr($sName,0,1)) }}</div>
                @endif
                <span class="d-flex flex-column">
                    <span class="brand-name">{{ $sName }}</span>
                    @if(!empty($siteSettings['site_tagline']))<span class="brand-sub">{{ \Illuminate\Support\Str::limit($siteSettings['site_tagline'], 34) }}</span>@endif
                </span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#about">About</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('academics') ? 'active' : '' }}" href="{{ route('academics') }}">Academics</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('gallery') ? 'active' : '' }}" href="{{ route('gallery') }}">Gallery</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('blog*') ? 'active' : '' }}" href="{{ route('blog') }}">News</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('admission.status') ? 'active' : '' }}" href="{{ route('admission.status') }}">Track Status</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a></li>
                    <li class="nav-item ms-lg-2"><a class="btn btn-accent px-4 py-2" href="{{ route('admission.form') }}"><i class="bi bi-mortarboard-fill me-2"></i>Admissions</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if(session('success') || session('error'))
    <div class="container mt-3">
        @if(session('success'))<div class="alert alert-success alert-dismissible d-flex align-items-center"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}<button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button></div>@endif
        @if(session('error'))<div class="alert alert-danger alert-dismissible d-flex align-items-center"><i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}<button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button></div>@endif
    </div>
    @endif

    @yield('content')

    <!-- Footer -->
    <footer class="site-footer pt-5">
        <div class="container">
            <div class="row g-4 pb-4">
                <div class="col-lg-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        @if(!empty($siteSettings['logo']))
                            <img src="{{ $siteSettings['logo'] }}" alt="{{ $sName }}" style="height:44px">
                        @else
                            <div class="logo-badge">{{ strtoupper(substr($sName,0,1)) }}</div>
                        @endif
                        <span class="text-white fw-bold" style="font-family:'Playfair Display',serif;font-size:1.15rem">{{ $sName }}</span>
                    </div>
                    <p class="small">{{ $siteSettings['site_tagline'] ?? 'Nurturing knowledge, character and confidence for a brighter future.' }}</p>
                </div>
                <div class="col-6 col-lg-2">
                    <h6 class="text-white fw-semibold mb-3">Explore</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('home') }}#about">About Us</a></li>
                        <li><a href="{{ route('academics') }}">Academics</a></li>
                        <li><a href="{{ route('gallery') }}">Gallery</a></li>
                        <li><a href="{{ route('blog') }}">News &amp; Events</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-3">
                    <h6 class="text-white fw-semibold mb-3">Admissions</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        <li><a href="{{ route('admission.form') }}">Apply Online</a></li>
                        <li><a href="{{ route('admission.status') }}">Track Application</a></li>
                        <li><a href="{{ route('contact') }}">Visit Us</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h6 class="text-white fw-semibold mb-3">Get in Touch</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        @if(!empty($siteSettings['contact_address']))<li><i class="bi bi-geo-alt me-2"></i>{{ $siteSettings['contact_address'] }}</li>@endif
                        @if(!empty($siteSettings['contact_phone']))<li><i class="bi bi-telephone me-2"></i>{{ $siteSettings['contact_phone'] }}</li>@endif
                        @if(!empty($siteSettings['contact_email']))<li><i class="bi bi-envelope me-2"></i>{{ $siteSettings['contact_email'] }}</li>@endif
                        <li><i class="bi bi-clock me-2"></i>Mon – Sat, 8:00 AM – 2:00 PM</li>
                        <li><a href="{{ route('admission.form') }}"><i class="bi bi-person-plus me-2"></i>Apply online</a></li>
                    </ul>
                </div>
            </div>
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center border-top border-secondary py-3 small" style="border-color:rgba(255,255,255,.08)!important">
                <span>{{ $siteSettings['footer_text'] ?? '© ' . date('Y') . ' ' . $sName . '. All Rights Reserved.' }}</span>
                <a href="{{ route('login') }}" class="opacity-50" style="font-size:.78rem">Login</a>
            </div>
        </div>
    </footer>

    @if(!empty($siteSettings['google_analytics']))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $siteSettings['google_analytics'] }}"></script>
    <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','{{ $siteSettings['google_analytics'] }}');</script>
    @endif
    <script src="{{ asset('assets/vendor/bootstrap.bundle.min.js') }}"></script>
    <script>
        const nav=document.getElementById('mainNav');
        window.addEventListener('scroll',()=>nav.classList.toggle('scrolled',window.scrollY>10));
    </script>
    @stack('scripts')
</body>
</html>
