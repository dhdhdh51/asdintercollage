@extends('layouts.app')
@section('title', 'Photo Gallery')
@section('page-title', 'Photo Gallery')
@section('sidebar-menu') @include('admin.partials.sidebar') @endsection
@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="form-card">
            <h6 class="fw-semibold mb-3"><i class="bi bi-cloud-arrow-up me-2"></i>Add Photo</h6>
            <form method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Title (optional)</label>
                    <input type="text" name="title" class="form-control" placeholder="e.g. Annual Day 2026">
                </div>
                <div class="mb-3">
                    <label class="form-label">Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*" required>
                    <div class="form-text">JPG, PNG or WEBP — max 4MB.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Sort order</label>
                    <input type="number" name="sort_order" class="form-control" value="0">
                </div>
                <button class="btn btn-primary w-100"><i class="bi bi-plus-lg me-1"></i>Upload</button>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="form-card">
            <h6 class="fw-semibold mb-3">Gallery ({{ $images->count() }})</h6>
            @if($images->isEmpty())
                <div class="text-center text-muted py-5">No photos yet. Upload the first one on the left.</div>
            @else
            <div class="row g-3">
                @foreach($images as $img)
                <div class="col-6 col-md-4">
                    <div class="border rounded overflow-hidden position-relative h-100">
                        <img src="{{ $img->image }}" alt="{{ $img->title }}" style="width:100%;height:120px;object-fit:cover;">
                        <div class="p-2 small text-truncate">{{ $img->title ?? '—' }}</div>
                        <form method="POST" action="{{ route('admin.gallery.destroy', $img) }}" onsubmit="return confirm('Remove this photo?')" class="position-absolute top-0 end-0 m-1">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger py-0 px-1"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
