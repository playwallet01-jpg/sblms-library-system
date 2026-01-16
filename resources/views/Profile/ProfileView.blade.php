@extends('Layouts.vuexy')

@section('title', 'My Profile')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">Account /</span> My Profile
    </h4>

    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4">
                <h5 class="card-header">Profile Details</h5>
                <div class="card-body">
                    <div class="d-flex align-items-start align-items-sm-center gap-4 mb-4">
                        <img src="{{ $user->profile_picture ? asset($user->profile_picture) : asset('assets/img/avatars/1.png') }}" 
                             alt="user-avatar" 
                             class="d-block w-px-120 h-px-120 rounded" 
                             id="uploadedAvatar" />
                        <div class="flex-grow-1">
                            <h5 class="mb-1">{{ $user->fullname }}</h5>
                            <span class="badge bg-label-primary">{{ $user->role }}</span>
                        </div>
                    </div>
                </div>
                <hr class="my-0" />
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Full Name</label>
                            <p class="form-control-static">{{ $user->fullname ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <p class="form-control-static">{{ $user->email ?? 'N/A' }}</p>
                        </div>
                        @if($user->role === 'Student')
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Student Number</label>
                            <p class="form-control-static">{{ $user->student_no ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Grade Level</label>
                            <p class="form-control-static">{{ $user->grade_level ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Year Level</label>
                            <p class="form-control-static">{{ $user->year_level ?? 'N/A' }}</p>
                        </div>
                        @elseif($user->role === 'Faculty')
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Faculty Number</label>
                            <p class="form-control-static">{{ $user->faculty_no ?? 'N/A' }}</p>
                        </div>
                        @endif
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Address</label>
                            <p class="form-control-static">{{ $user->address ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Account Status</label>
                            <p class="form-control-static">
                                <span class="badge bg-label-success">{{ $user->account_status ?? 'N/A' }}</span>
                            </p>
                        </div>
                        @if($user->role === 'Student')
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Education Level</label>
                            <p class="form-control-static">{{ $user->education_level ?? 'N/A' }}</p>
                        </div>
                        @endif
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('dashboard.index') }}" class="btn btn-label-secondary">
                            <i class="ti ti-arrow-left me-1"></i> Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
