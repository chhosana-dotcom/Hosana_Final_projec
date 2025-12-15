@extends('layout')

@section('title', 'Patient Details')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Patient Details</h2>
                <a href="{{ route('patients.index') }}" class="btn btn-secondary">Back</a>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6"><h6 class="text-muted">Patient ID</h6><p>{{ $patient->PatientID }}</p></div>
                        <div class="col-md-6"><h6 class="text-muted">Name</h6><p>{{ $patient->Name }}</p></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6"><h6 class="text-muted">DOB</h6><p>{{ $patient->DOB?->format('M d, Y') ?? 'N/A' }}</p></div>
                        <div class="col-md-6"><h6 class="text-muted">Age</h6><p>{{ $patient->Age }}</p></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6"><h6 class="text-muted">Sex</h6><p>{{ $patient->Sex }}</p></div>
                        <div class="col-md-6"><h6 class="text-muted">Contact Info</h6><p>{{ $patient->ContactInfo }}</p></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
