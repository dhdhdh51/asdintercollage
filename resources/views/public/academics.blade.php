@extends('layouts.public')
@section('title', 'Academics')
@section('content')
<section class="section">
    <div class="container">
        <div class="text-center mb-5">
            <span class="eyebrow">Academics</span>
            <h1 class="section-title mt-2">Courses, Syllabus &amp; Examinations</h1>
            <p class="text-muted">What we teach across classes, and the examination schedule.</p>
        </div>

        <h4 class="fw-bold mb-3" style="color:var(--brand-ink)"><i class="bi bi-journal-bookmark me-2"></i>Syllabus</h4>
        @if($syllabi->flatten()->isEmpty())
            <p class="text-muted mb-5">Syllabus details will be published here soon.</p>
        @else
        <div class="row g-3 mb-5">
            @foreach($classes as $c)
                @php $items = $syllabi[$c->id] ?? collect(); @endphp
                @if($items->count())
                <div class="col-md-6 col-lg-4">
                    <div class="card p-4 h-100">
                        <h6 class="fw-bold mb-3" style="color:var(--brand)">Class {{ $c->name }}</h6>
                        <ul class="list-unstyled mb-0">
                            @foreach($items as $s)
                            <li class="mb-2 d-flex justify-content-between align-items-center gap-2">
                                <span>{{ $s->title }}</span>
                                @if($s->file_path)<a href="{{ $s->file_path }}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bi bi-download"></i></a>@endif
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                @endif
            @endforeach
        </div>
        @endif

        <h4 class="fw-bold mb-3" style="color:var(--brand-ink)"><i class="bi bi-calendar-event me-2"></i>Examination Schedule</h4>
        @if($exams->isEmpty())
            <p class="text-muted">Exam dates will be announced soon.</p>
        @else
        <div class="card p-0 overflow-hidden">
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead><tr><th>Date</th><th>Examination</th><th>Class</th><th>Subject</th></tr></thead>
                    <tbody>
                    @foreach($exams as $e)
                    <tr>
                        <td class="text-nowrap fw-semibold">{{ $e->exam_date->format('d M Y') }}@if($e->start_time)<div class="small text-muted fw-normal">{{ $e->start_time }}</div>@endif</td>
                        <td>{{ $e->name }}</td>
                        <td class="text-nowrap">Class {{ $e->schoolClass->name ?? '-' }}</td>
                        <td>{{ $e->subject->name ?? '—' }}</td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>
</section>
@endsection
