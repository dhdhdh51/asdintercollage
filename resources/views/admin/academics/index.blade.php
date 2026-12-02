@extends('layouts.app')
@section('title', 'Academics')
@section('page-title', 'Academics — Syllabus & Exams')
@section('sidebar-menu') @include('admin.partials.sidebar') @endsection
@section('content')
<ul class="nav nav-pills mb-3" role="tablist">
    <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab-syllabus" type="button">Syllabus</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-exams" type="button">Exam Dates</button></li>
</ul>
<div class="tab-content">
    {{-- Syllabus --}}
    <div class="tab-pane fade show active" id="tab-syllabus">
        <div class="row g-3">
            <div class="col-lg-4">
                <div class="form-card">
                    <h6 class="fw-semibold mb-3">Add Syllabus</h6>
                    <form method="POST" action="{{ route('admin.academics.syllabus.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label">Class</label>
                            <select name="class_id" class="form-select" required>
                                <option value="">Select...</option>
                                @foreach($classes as $c)<option value="{{ $c->id }}">Class {{ $c->name }}</option>@endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" placeholder="e.g. Mathematics Syllabus 2026-27" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">File (PDF / image, optional)</label>
                            <input type="file" name="file" class="form-control" accept=".pdf,image/*">
                        </div>
                        <button class="btn btn-primary w-100">Add Syllabus</button>
                    </form>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="table-card">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead><tr><th>Class</th><th>Title</th><th>File</th><th></th></tr></thead>
                            <tbody>
                            @forelse($syllabi as $s)
                            <tr>
                                <td class="text-nowrap">Class {{ $s->schoolClass->name ?? '-' }}</td>
                                <td>{{ $s->title }}</td>
                                <td>@if($s->file_path)<a href="{{ $s->file_path }}" target="_blank">View</a>@else<span class="text-muted">—</span>@endif</td>
                                <td><form method="POST" action="{{ route('admin.academics.syllabus.destroy', $s) }}" onsubmit="return confirm('Delete this syllabus?')">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></form></td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">No syllabus added yet</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Exams --}}
    <div class="tab-pane fade" id="tab-exams">
        <div class="row g-3">
            <div class="col-lg-4">
                <div class="form-card">
                    <h6 class="fw-semibold mb-3">Add Exam Date</h6>
                    <form method="POST" action="{{ route('admin.academics.exam.store') }}">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label">Exam Name</label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. Half-Yearly Examination" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Class</label>
                            <select name="class_id" class="form-select" required>
                                <option value="">Select...</option>
                                @foreach($classes as $c)<option value="{{ $c->id }}">Class {{ $c->name }}</option>@endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Subject (optional)</label>
                            <select name="subject_id" class="form-select">
                                <option value="">—</option>
                                @foreach($subjects as $sub)<option value="{{ $sub->id }}">{{ $sub->name }} (Class {{ optional($classes->firstWhere('id', $sub->class_id))->name }})</option>@endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Date</label>
                            <input type="date" name="exam_date" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Time (optional)</label>
                            <input type="text" name="start_time" class="form-control" placeholder="e.g. 10:00 AM">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Notes (optional)</label>
                            <input type="text" name="notes" class="form-control">
                        </div>
                        <button class="btn btn-primary w-100">Add Exam</button>
                    </form>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="table-card">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead><tr><th>Date</th><th>Exam</th><th>Class</th><th>Subject</th><th></th></tr></thead>
                            <tbody>
                            @forelse($exams as $e)
                            <tr>
                                <td class="text-nowrap">{{ $e->exam_date->format('d M Y') }}@if($e->start_time)<div class="small text-muted">{{ $e->start_time }}</div>@endif</td>
                                <td>{{ $e->name }}</td>
                                <td class="text-nowrap">Class {{ $e->schoolClass->name ?? '-' }}</td>
                                <td>{{ $e->subject->name ?? '—' }}</td>
                                <td><form method="POST" action="{{ route('admin.academics.exam.destroy', $e) }}" onsubmit="return confirm('Delete this exam date?')">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></form></td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center text-muted py-3">No exam dates added yet</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
