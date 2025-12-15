@extends('layout')

@section('title', 'View Staff')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Staff Details</h2>
                <a href="{{ route('staff.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6 class="text-muted">Staff ID</h6>
                            <p class="h5">{{ $staff->StaffID }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Name</h6>
                            <p class="h5">{{ $staff->Name }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6 class="text-muted">Department</h6>
                            <p class="h5">{{ $staff->Department }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Position</h6>
                            <p class="h5">{{ $staff->Position }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6 class="text-muted">Contact Info</h6>
                            <p class="h5">{{ $staff->ContactInfo }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-12">
                            <h6 class="text-muted">Created</h6>
                            <p>{{ $staff->created_at->format('M d, Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
