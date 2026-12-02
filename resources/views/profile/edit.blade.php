@extends('layouts.app')
@section('title', 'My Profile')
@section('page-title', 'My Profile')

@section('sidebar-menu')
@php $u = auth()->user(); @endphp
@if($u->isAdmin())
    @include('admin.partials.sidebar')
@elseif($u->isTeacher())
    <div class="nav-section-title">Main</div>
    <a href="{{ route('teacher.dashboard') }}" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="{{ route('teacher.attendance') }}" class="nav-link"><i class="bi bi-calendar-check"></i> Mark Attendance</a>
    <a href="{{ route('teacher.homeworks') }}" class="nav-link"><i class="bi bi-journal-text"></i> Homeworks</a>
    <a href="{{ route('profile.edit') }}" class="nav-link active"><i class="bi bi-person"></i> My Profile</a>
@elseif($u->isStudent())
    <div class="nav-section-title">Main</div>
    <a href="{{ route('student.dashboard') }}" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="{{ route('profile.edit') }}" class="nav-link active"><i class="bi bi-person"></i> My Profile</a>
    <a href="{{ route('student.attendance') }}" class="nav-link"><i class="bi bi-calendar-check"></i> Attendance</a>
    <a href="{{ route('student.fees') }}" class="nav-link"><i class="bi bi-cash-stack"></i> Fee & Payments</a>
@endif
@endsection

@section('content')
@php $u = auth()->user(); @endphp
<div class="row g-3">
    <div class="col-lg-4">
        <div class="form-card text-center">
            <div style="width:110px;height:110px;border-radius:50%;margin:0 auto 1rem;overflow:hidden;background:#4f46e5;display:flex;align-items:center;justify-content:center;color:#fff;font-size:2.5rem;font-weight:700;">
                @if(!empty($u->avatar))
                    <img src="{{ $u->avatar }}" alt="{{ $u->name }}" style="width:100%;height:100%;object-fit:cover;">
                @else
                    {{ strtoupper(substr($u->name, 0, 1)) }}
                @endif
            </div>
            <h5 class="fw-bold mb-1">{{ $u->name }}</h5>
            <div class="text-muted small mb-2">{{ $u->email }}</div>
            <span class="badge bg-primary">{{ ucfirst($u->role) }}</span>
            @if($u->student)
                <div class="mt-2 small text-muted">{{ $u->student->student_id }} · Class {{ $u->student->class->name ?? '' }}{{ $u->student->section ? ' - '.$u->student->section->name : '' }}</div>
            @elseif($u->teacher)
                <div class="mt-2 small text-muted">{{ $u->teacher->employee_id }}</div>
            @endif
        </div>
    </div>
    <div class="col-lg-8">
        <div class="form-card mb-3">
            <h6 class="fw-semibold mb-3"><i class="bi bi-person-gear me-2"></i>Edit Profile</h6>
            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $u->name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $u->email) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $u->phone) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Profile Photo</label>
                        <input type="file" name="avatar" class="form-control" accept="image/*">
                        <div class="form-text">JPG, PNG or WEBP — max 2MB.</div>
                    </div>
                </div>
                <button class="btn btn-primary mt-3"><i class="bi bi-check-lg me-1"></i>Save Changes</button>
            </form>
        </div>
        <div class="form-card">
            <h6 class="fw-semibold mb-3"><i class="bi bi-shield-lock me-2"></i>Change Password</h6>
            <form method="POST" action="{{ route('profile.password') }}">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Current Password</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">New Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                </div>
                <button class="btn btn-primary mt-3"><i class="bi bi-key me-1"></i>Update Password</button>
            </form>
        </div>
    </div>
</div>
@endsection
