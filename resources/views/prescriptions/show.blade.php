@extends('layout')

@section('title', 'Prescription Details')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Prescription Details</h2>
                <a href="{{ route('prescriptions.index') }}" class="btn btn-secondary">Back</a>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6"><h6 class="text-muted">Prescription ID</h6><p>{{ $prescription->PrescriptionID }}</p></div>
                        <div class="col-md-6"><h6 class="text-muted">Status</h6><p><span class="badge bg-secondary">{{ $prescription->Status }}</span></p></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6"><h6 class="text-muted">Patient</h6><p>{{ $prescription->patient->Name ?? 'N/A' }}</p></div>
                        <div class="col-md-6"><h6 class="text-muted">Pharmacist</h6><p>{{ $prescription->pharmacist->Name ?? 'N/A' }}</p></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6"><h6 class="text-muted">Doctor Name</h6><p>{{ $prescription->DocterName }}</p></div>
                        <div class="col-md-6"><h6 class="text-muted">Prescription Date</h6><p>{{ $prescription->PrescriptionDate->format('M d, Y') }}</p></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
