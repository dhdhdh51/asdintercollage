@extends('layouts.public')
@section('title', 'Photo Gallery')
@section('content')
<section class="section soft">
    <div class="container">
        <div class="text-center mb-5">
            <span class="eyebrow">Our Campus</span>
            <h1 class="section-title mt-2">Photo Gallery</h1>
            <p class="text-muted">A glimpse of life, events and facilities at {{ $siteSettings['site_name'] ?? 'our school' }}.</p>
        </div>
        @if($images->isEmpty())
            <div class="text-center py-5">
                <div class="d-inline-flex align-items-center justify-content-center mb-3" style="width:72px;height:72px;border-radius:50%;background:rgba(13,39,72,.06);">
                    <i class="bi bi-images" style="font-size:2rem;color:var(--brand-ink,#0d2748);"></i>
                </div>
                <h5 class="fw-bold" style="color:var(--brand-ink,#0d2748)">Photos coming soon</h5>
                <p class="text-muted">Our gallery will be updated shortly.</p>
            </div>
        @else
        <div class="row g-3">
            @foreach($images as $img)
            <div class="col-6 col-md-4 col-lg-3">
                <a href="{{ $img->image }}" target="_blank" class="d-block text-decoration-none">
                    <div class="card-elev overflow-hidden h-100">
                        <img src="{{ $img->image }}" alt="{{ $img->title }}" loading="lazy" style="width:100%;height:200px;object-fit:cover;">
                        @if($img->title)<div class="p-2 small fw-semibold text-center text-dark">{{ $img->title }}</div>@endif
                    </div>
                </a>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</section>
@endsection
