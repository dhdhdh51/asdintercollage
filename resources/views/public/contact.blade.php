@extends('layouts.public')
@section('title', 'Contact Us')
@section('content')
@php $sName = $siteSettings['site_name'] ?? 'Our School'; @endphp

@push('styles')
<style>
    .ic-contact{width:48px;height:48px;flex:0 0 48px;border-radius:13px;background:rgba(21,57,107,.08);color:var(--brand);display:flex;align-items:center;justify-content:center;font-size:1.25rem}
</style>
@endpush

<section class="section soft">
    <div class="container">
        <div class="text-center mb-5">
            <span class="eyebrow">Get in Touch</span>
            <h1 class="section-title mt-2">Contact {{ $sName }}</h1>
            <p class="text-muted">We'd love to hear from you — for admissions, a campus visit or any question.</p>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-lg-7">
                <div class="card p-4 p-md-5 h-100">
                    <h5 class="fw-bold mb-4" style="color:var(--brand-ink)">Reach Us</h5>
                    <div class="d-flex flex-column gap-4">
                        @if(!empty($siteSettings['contact_address']))
                        <div class="d-flex gap-3"><div class="ic-contact"><i class="bi bi-geo-alt-fill"></i></div><div><div class="fw-semibold">Address</div><div class="text-muted small">{{ $siteSettings['contact_address'] }}</div></div></div>
                        @endif
                        @if(!empty($siteSettings['contact_phone']))
                        <div class="d-flex gap-3"><div class="ic-contact"><i class="bi bi-telephone-fill"></i></div><div><div class="fw-semibold">Phone</div><a class="text-muted small" href="tel:{{ preg_replace('/\s+/','',$siteSettings['contact_phone']) }}">{{ $siteSettings['contact_phone'] }}</a></div></div>
                        @endif
                        @if(!empty($siteSettings['contact_email']))
                        <div class="d-flex gap-3"><div class="ic-contact"><i class="bi bi-envelope-fill"></i></div><div><div class="fw-semibold">Email</div><a class="text-muted small" href="mailto:{{ $siteSettings['contact_email'] }}">{{ $siteSettings['contact_email'] }}</a></div></div>
                        @endif
                        <div class="d-flex gap-3"><div class="ic-contact"><i class="bi bi-clock-fill"></i></div><div><div class="fw-semibold">Office Hours</div><div class="text-muted small">Monday – Saturday, 8:00 AM – 2:00 PM</div></div></div>
                    </div>
                    @if(empty($siteSettings['contact_phone']) && empty($siteSettings['contact_email']) && empty($siteSettings['contact_address']))
                    <p class="text-muted small mt-4 mb-0"><i class="bi bi-info-circle me-1"></i>Full contact details will be published here soon. For admissions, please use the online form.</p>
                    @endif
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card p-4 p-md-5 h-100 text-white border-0" style="background:linear-gradient(135deg,var(--brand),var(--brand-2))">
                    <h5 class="fw-bold mb-2" style="font-family:'Playfair Display',serif">Admissions Enquiry</h5>
                    <p class="text-white-50">Apply online in minutes, or track an existing application. Our team will get back to you.</p>
                    <div class="d-grid gap-2 mt-3">
                        <a href="{{ route('admission.form') }}" class="btn btn-accent btn-lg"><i class="bi bi-person-plus-fill me-2"></i>Apply for Admission</a>
                        <a href="{{ route('admission.status') }}" class="btn btn-ghost"><i class="bi bi-search me-2"></i>Track Application</a>
                        @if(!empty($siteSettings['contact_phone']))<a href="tel:{{ preg_replace('/\s+/','',$siteSettings['contact_phone']) }}" class="btn btn-ghost"><i class="bi bi-telephone me-2"></i>Call Us</a>@endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
