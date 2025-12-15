@extends('layout')

@section('title', 'Return Details')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Return Details</h2>
                <a href="{{ route('returns.index') }}" class="btn btn-secondary">Back</a>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6"><h6 class="text-muted">Return ID</h6><p>{{ $return->ReturnID }}</p></div>
                        <div class="col-md-6"><h6 class="text-muted">Return Date</h6><p>{{ $return->ReturnDate->format('M d, Y H:i') }}</p></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6"><h6 class="text-muted">Item</h6><p>{{ $return->item->ItemID ?? 'N/A' }}</p></div>
                        <div class="col-md-6"><h6 class="text-muted">Dispense</h6><p>{{ $return->dispense->DispenseID ?? 'N/A' }}</p></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6"><h6 class="text-muted">Quantity Returned</h6><p>{{ $return->QuantityReturned }}</p></div>
                        <div class="col-md-6"><h6 class="text-muted">Condition</h6><p>{{ $return->Condition }}</p></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
