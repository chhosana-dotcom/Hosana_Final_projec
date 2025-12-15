@extends('layout')

@section('title', 'Pharmacist Details')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Pharmacist Details</h2>
                <a href="{{ route('pharmacists.index') }}" class="btn btn-secondary">Back</a>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6"><h6 class="text-muted">Pharmacist ID</h6><p>{{ $pharmacist->PharmacistID }}</p></div>
                        <div class="col-md-6"><h6 class="text-muted">Name</h6><p>{{ $pharmacist->Name }}</p></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6"><h6 class="text-muted">License Number</h6><p>{{ $pharmacist->LicenseNumber }}</p></div>
                        <div class="col-md-6"><h6 class="text-muted">Status</h6><p><span class="badge bg-success">{{ $pharmacist->Status }}</span></p></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6"><h6 class="text-muted">Contact Info</h6><p>{{ $pharmacist->ContactInfo }}</p></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
