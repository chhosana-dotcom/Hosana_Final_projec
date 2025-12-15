@extends('layout')

@section('title', 'Stock Adjustment Details')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Stock Adjustment Details</h2>
                <a href="{{ route('stock-adjustments.index') }}" class="btn btn-secondary">Back</a>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6"><h6 class="text-muted">Adjustment ID</h6><p>{{ $adjustment->AdjustmentID }}</p></div>
                        <div class="col-md-6"><h6 class="text-muted">Type</h6><p><span class="badge bg-primary">{{ $adjustment->AdjustmentType }}</span></p></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6"><h6 class="text-muted">Item</h6><p>{{ $adjustment->item->ItemID ?? 'N/A' }}</p></div>
                        <div class="col-md-6"><h6 class="text-muted">Quantity Adjusted</h6><p>{{ $adjustment->QuantityAdjusted }}</p></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6"><h6 class="text-muted">Date Adjusted</h6><p>{{ $adjustment->DateAdjusted->format('M d, Y H:i') }}</p></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-12"><h6 class="text-muted">Reason</h6><p>{{ $adjustment->Reason }}</p></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
