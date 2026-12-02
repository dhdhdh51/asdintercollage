@extends('layouts.public')
@section('title', ($siteSettings['meta_title'] ?? $siteSettings['site_name'] ?? 'Welcome'))
@section('meta_description', $siteSettings['meta_description'] ?? ('Welcome to ' . ($siteSettings['site_name'] ?? 'our school') . ' — admissions, academics, news and more.'))

@php
    $sName = $siteSettings['site_name'] ?? 'Our School';
    $year  = $siteSettings['academic_year'] ?? (date('Y') . '-' . substr(date('Y')+1, 2));
@endphp

@push('styles')
<style>
    .hero{position:relative;background:linear-gradient(135deg,var(--brand-ink) 0%,var(--brand) 45%,var(--brand-2) 100%);color:#fff;overflow:hidden}
    .hero.has-image{background-image:linear-gradient(120deg,rgba(13,39,72,.92),rgba(21,57,107,.72)),var(--hero-img);background-size:cover;background-position:center}
    .hero::before{content:'';position:absolute;inset:0;background-image:url("data:image/svg+xml,%3Csvg width='48' height='48' viewBox='0 0 48 48' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.045'%3E%3Ccircle cx='24' cy='24' r='3'/%3E%3C/g%3E%3C/svg%3E");}
    .hero::after{content:'';position:absolute;right:-120px;top:-120px;width:420px;height:420px;background:radial-gradient(circle,rgba(240,168,28,.25),transparent 70%);border-radius:50%}
    .hero-inner{position:relative;padding-top:5.5rem;padding-bottom:5.5rem}
    .hero h1{font-size:clamp(2.2rem,4.6vw,3.6rem);line-height:1.08;font-weight:800}
    .hero .lead{color:#d7e4f6}
    .badge-soft{background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.22);color:#fff;border-radius:999px;padding:.4rem 1rem;font-size:.8rem;font-weight:600}
    .glass{background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.18);border-radius:20px;backdrop-filter:blur(6px)}
    .stat-num{font-family:'Playfair Display',serif;font-weight:800;font-size:2rem;color:#fff}
    .hl-card{margin-top:-3.5rem;position:relative;z-index:3}
    .ic{width:54px;height:54px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:1.5rem}
    .why-ic{width:58px;height:58px;border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:1.6rem;color:var(--brand);background:rgba(21,57,107,.08)}
    .prog{border-radius:18px;overflow:hidden;border:1px solid var(--line);background:#fff;transition:.25s}
    .prog:hover{transform:translateY(-5px);box-shadow:0 20px 44px rgba(13,39,72,.14)}
    .prog .top{height:96px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:2.2rem}
    .cta-band{background:linear-gradient(120deg,var(--brand) 0%,var(--brand-2) 100%);border-radius:24px;color:#fff;position:relative;overflow:hidden}
    .cta-band::after{content:'';position:absolute;left:-80px;bottom:-80px;width:260px;height:260px;background:radial-gradient(circle,rgba(240,168,28,.3),transparent 70%);border-radius:50%}
    .stats-band{background:var(--brand-ink);color:#fff}
    @media(max-width:991.98px){
        .hero-inner{padding-top:3.25rem;padding-bottom:3.25rem}
        .hero h1{font-size:2rem}
        .hl-card{margin-top:1.25rem}
        .float-badge{position:static!important;right:auto!important;bottom:auto!important;margin-top:1rem;max-width:100%!important}
        .section{padding:3rem 0}
    }
</style>
@endpush

@section('content')
<!-- HERO -->
<section class="hero @if(!empty($siteSettings['hero_image'])) has-image @endif" @if(!empty($siteSettings['hero_image'])) style="--hero-img:url('{{ $siteSettings['hero_image'] }}')" @endif>
    <div class="container hero-inner">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-7">
                <span class="badge-soft mb-3 d-inline-block"><i class="bi bi-stars me-1 text-warning"></i>Admissions open for {{ $year }}</span>
                <h1 class="mb-3">Welcome to {{ $sName }}</h1>
                <p class="lead fs-5 mb-4 pe-lg-5">{{ $siteSettings['site_tagline'] ?? 'A place where young minds grow with knowledge, values and confidence — guided by dedicated teachers in a safe, modern campus.' }}</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('admission.form') }}" class="btn btn-accent btn-lg px-4"><i class="bi bi-person-plus-fill me-2"></i>Apply for Admission</a>
                    <a href="{{ route('admission.status') }}" class="btn btn-ghost btn-lg px-4"><i class="bi bi-search me-2"></i>Track Application</a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div class="glass p-4">
                    <div class="row text-center g-3">
                        <div class="col-6"><div class="stat-num">1,200+</div><div class="small text-white-50">Students</div></div>
                        <div class="col-6"><div class="stat-num">60+</div><div class="small text-white-50">Expert Teachers</div></div>
                        <div class="col-6"><div class="stat-num">25+</div><div class="small text-white-50">Years of Excellence</div></div>
                        <div class="col-6"><div class="stat-num">98%</div><div class="small text-white-50">Board Results</div></div>
                    </div>
                    <hr class="border-light opacity-25">
                    <p class="small text-white-50 mb-0 text-center"><i class="bi bi-shield-check me-1"></i>Safe campus · Smart classrooms · Sports &amp; arts</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- HIGHLIGHT CARDS -->
<div class="container hl-card">
    <div class="row g-3">
        @foreach([
            ['mortarboard-fill','Academic Excellence','Strong fundamentals &amp; consistent board results','#15396b'],
            ['people-fill','Qualified Faculty','Experienced, caring and dedicated teachers','#0e7c66'],
            ['buildings-fill','Modern Campus','Smart classrooms, labs, library &amp; sports','#b9790a'],
            ['heart-fill','Values &amp; Care','Discipline, confidence and holistic growth','#b4324f'],
        ] as $h)
        <div class="col-md-6 col-lg-3">
            <div class="card-elev p-4 h-100">
                <div class="ic mb-3" style="background:{{ $h[3] }}14;color:{{ $h[3] }}"><i class="bi bi-{{ $h[0] }}"></i></div>
                <h5 class="fw-bold mb-1" style="font-size:1.05rem">{!! $h[1] !!}</h5>
                <p class="text-muted small mb-0">{!! $h[2] !!}</p>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- ABOUT -->
<section class="section" id="about">
    <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-6">
                <div class="position-relative">
                    @if(!empty($siteSettings['about_image']))
                    <div style="border-radius:22px;aspect-ratio:4/3;background:url('{{ $siteSettings['about_image'] }}') center/cover;box-shadow:0 24px 50px rgba(13,39,72,.2)"></div>
                    @else
                    <div style="border-radius:22px;background:linear-gradient(135deg,var(--brand),var(--brand-2));aspect-ratio:4/3;display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.9);box-shadow:0 24px 50px rgba(13,39,72,.2)">
                        <i class="bi bi-mortarboard" style="font-size:7rem;opacity:.85"></i>
                    </div>
                    @endif
                    <div class="card-elev p-3 position-absolute float-badge" style="right:-10px;bottom:-22px;max-width:220px">
                        <div class="d-flex align-items-center gap-2">
                            <div class="ic" style="background:var(--accent);color:#1c1407;width:44px;height:44px;font-size:1.2rem"><i class="bi bi-award-fill"></i></div>
                            <div><div class="fw-bold" style="font-size:.95rem">Trusted by families</div><div class="text-muted small">for over 25 years</div></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <span class="eyebrow">About {{ $sName }}</span>
                <h2 class="fw-900 mt-2 mb-3" style="color:var(--brand-ink)">A nurturing environment for every child</h2>
                <p class="text-muted">{{ $siteSettings['about_intro'] ?? ($sName . ' is committed to providing quality education that balances academic rigour with character building. Our students learn in a safe, inclusive and inspiring environment designed to bring out their very best.') }}</p>
                <div class="row g-3 mt-1">
                    @foreach(['Experienced &amp; caring teachers','Activity-based, modern teaching','Sports, arts &amp; life-skills','Strong parent–school partnership'] as $p)
                    <div class="col-sm-6"><div class="d-flex align-items-start gap-2"><i class="bi bi-check-circle-fill text-success mt-1"></i><span class="small">{!! $p !!}</span></div></div>
                    @endforeach
                </div>
                <a href="{{ route('admission.form') }}" class="btn btn-brand mt-4 px-4 py-2">Join Our School <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- WHY CHOOSE US -->
<section class="section soft">
    <div class="container">
        <div class="text-center mb-5">
            <span class="eyebrow">Why Choose Us</span>
            <h2 class="fw-900 mt-2" style="color:var(--brand-ink)">Everything your child needs to thrive</h2>
        </div>
        <div class="row g-4">
            @foreach([
                ['book-half','Academic Excellence','A balanced, concept-first curriculum with regular assessment and personal attention.'],
                ['person-video3','Qualified Teachers','Dedicated, well-trained educators who mentor every student with care.'],
                ['shield-check','Safe &amp; Caring Campus','Secure premises, CCTV, and a warm, disciplined environment for learning.'],
                ['trophy','Sports &amp; Arts','Games, music, dance and clubs that build confidence and teamwork.'],
                ['pc-display','Smart Classrooms','Digital, activity-based learning with modern labs and a rich library.'],
                ['heart','Values &amp; Discipline','We nurture honesty, respect and responsibility alongside academics.'],
            ] as $w)
            <div class="col-md-6 col-lg-4">
                <div class="card-elev p-4 h-100">
                    <div class="why-ic mb-3"><i class="bi bi-{{ $w[0] }}"></i></div>
                    <h5 class="fw-bold" style="font-size:1.1rem">{!! $w[1] !!}</h5>
                    <p class="text-muted small mb-0">{!! $w[2] !!}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- STATS -->
<section class="stats-band py-5">
    <div class="container">
        <div class="row text-center g-4">
            @foreach([['1,200+','Happy Students'],['60+','Expert Faculty'],['25+','Years of Excellence'],['98%','Board Results']] as $s)
            <div class="col-6 col-md-3">
                <div class="stat-num" style="font-size:2.6rem">{{ $s[0] }}</div>
                <div class="text-white-50">{{ $s[1] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ACADEMICS -->
<section class="section" id="academics">
    <div class="container">
        <div class="text-center mb-5">
            <span class="eyebrow">Academics</span>
            <h2 class="fw-900 mt-2" style="color:var(--brand-ink)">Programs for every stage</h2>
            <p class="text-muted">A continuous learning journey from early years to senior school.</p>
        </div>
        <div class="row g-4">
            @foreach([
                ['Pre-Primary','Nursery · LKG · UKG','flower1','#b9790a'],
                ['Primary','Class 1 to 5','pencil-fill','#15396b'],
                ['Middle School','Class 6 to 8','journal-bookmark-fill','#0e7c66'],
                ['Senior School','Class 9 to 12','mortarboard-fill','#b4324f'],
            ] as $p)
            <div class="col-md-6 col-lg-3">
                <div class="prog h-100">
                    <div class="top" style="background:linear-gradient(135deg,{{ $p[3] }},{{ $p[3] }}cc)"><i class="bi bi-{{ $p[2] }}"></i></div>
                    <div class="p-4">
                        <h5 class="fw-bold mb-1" style="font-size:1.1rem">{{ $p[0] }}</h5>
                        <p class="text-muted small mb-0">{{ $p[1] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ADMISSIONS CTA -->
<section class="pb-5">
    <div class="container">
        <div class="cta-band p-5 text-center text-lg-start">
            <div class="row align-items-center g-4 position-relative">
                <div class="col-lg-8">
                    <span class="badge-soft mb-2 d-inline-block">Admissions {{ $year }}</span>
                    <h2 class="fw-900 mb-2 text-white">Give your child the right start</h2>
                    <p class="mb-0 text-white-50">Apply online in minutes and track your application status anytime.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('admission.form') }}" class="btn btn-accent btn-lg px-4"><i class="bi bi-person-plus-fill me-2"></i>Apply Now</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- NEWS -->
@if($posts->count() > 0)
<section class="section soft">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div><span class="eyebrow">Latest Updates</span><h2 class="fw-900 mt-2 mb-0" style="color:var(--brand-ink)">News &amp; Announcements</h2></div>
            <a href="{{ route('blog') }}" class="btn btn-outline-secondary">View All</a>
        </div>
        <div class="row g-4">
            @foreach($posts as $post)
            <div class="col-md-4">
                <div class="card-elev h-100 overflow-hidden">
                    @if($post->image)<img src="{{ $post->image }}" style="height:190px;object-fit:cover;width:100%" alt="{{ $post->title }}">@endif
                    <div class="p-4">
                        <div class="small text-muted mb-2"><i class="bi bi-calendar3 me-1"></i>{{ $post->published_at?->format('d M Y') }}</div>
                        <h5 class="fw-bold" style="font-size:1.12rem"><a href="{{ route('blog.show', $post->slug) }}" class="text-dark">{{ $post->title }}</a></h5>
                        <p class="text-muted small">{{ $post->excerpt }}</p>
                        <a href="{{ route('blog.show', $post->slug) }}" class="fw-semibold text-brand small">Read more <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($gallery->count() > 0)
<section class="section">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div><span class="eyebrow">Our Campus</span><h2 class="fw-900 mt-2 mb-0" style="color:var(--brand-ink)">Photo Gallery</h2></div>
            <a href="{{ route('gallery') }}" class="btn btn-outline-secondary">View All</a>
        </div>
        <div class="row g-3">
            @foreach($gallery as $img)
            <div class="col-6 col-md-3">
                <a href="{{ route('gallery') }}" class="d-block">
                    <div class="card-elev overflow-hidden">
                        <img src="{{ $img->image }}" loading="lazy" style="height:160px;object-fit:cover;width:100%" alt="{{ $img->title }}">
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
