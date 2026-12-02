@extends('layouts.public')
@section('title', 'Blog & Announcements')
@section('content')
<div class="container py-5">
    <h1 class="section-title text-center mb-5">Blog & Announcements</h1>
    <div class="row g-4">
        @forelse($posts as $post)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                @if($post->image)<img src="{{ $post->image }}" class="card-img-top" style="height:180px;object-fit:cover;" alt="{{ $post->title }}">@endif
                <div class="card-body">
                    <h5 class="card-title fw-bold"><a href="{{ route('blog.show', $post->slug) }}" class="text-decoration-none text-dark">{{ $post->title }}</a></h5>
                    <p class="card-text text-muted small">{{ $post->excerpt }}</p>
                </div>
                <div class="card-footer bg-transparent d-flex justify-content-between align-items-center">
                    <small class="text-muted">{{ $post->published_at?->format('d M Y') }}</small>
                    <a href="{{ route('blog.show', $post->slug) }}" class="btn btn-sm btn-primary">Read More</a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="text-center py-5 my-4">
                <div class="d-inline-flex align-items-center justify-content-center mb-3"
                     style="width:72px;height:72px;border-radius:50%;background:rgba(13,39,72,.06);">
                    <i class="bi bi-journal-text" style="font-size:2rem;color:var(--brand-ink,#0d2748);"></i>
                </div>
                <h5 class="fw-bold mb-2" style="color:var(--brand-ink,#0d2748);">No posts published yet</h5>
                <p class="text-muted mb-4">Our latest news, announcements and events will appear here soon.</p>
                <a href="{{ route('home') }}" class="btn btn-primary">Back to Home</a>
            </div>
        </div>
        @endforelse
    </div>
    <div class="mt-4">{{ $posts->links() }}</div>
</div>
@endsection
