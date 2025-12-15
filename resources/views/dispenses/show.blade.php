@extends('layout')

@section('title', 'Dispense Details')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Dispense Details</h2>
                <a href="{{ route('dispenses.index') }}" class="btn btn-secondary">Back</a>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6"><h6 class="text-muted">Dispense ID</h6><p>{{ $dispense->DispenseID }}</p></div>
                        <div class="col-md-6"><h6 class="text-muted">Date</h6><p>{{ $dispense->DispenseDate->format('M d, Y H:i') }}</p></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6"><h6 class="text-muted">Item</h6><p>{{ $dispense->item->ItemID ?? 'N/A' }}</p></div>
                        <div class="col-md-6"><h6 class="text-muted">Prescription</h6><p>{{ $dispense->prescription->PrescriptionID ?? 'N/A' }}</p></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6"><h6 class="text-muted">Quantity Dispensed</h6><p>{{ $dispense->QuantityDispensed }}</p></div>
                        <div class="col-md-6"><h6 class="text-muted">Batch Number</h6><p>{{ $dispense->BatchNumber ?? 'N/A' }}</p></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6"><h6 class="text-muted">Expiry Date</h6><p>{{ $dispense->ExpiryDate?->format('M d, Y') ?? 'N/A' }}</p></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
