@extends('layout')

@section('title', 'Requisition Details')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Requisition Details</h2>
                <a href="{{ route('requisitions.index') }}" class="btn btn-secondary">Back</a>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6"><h6 class="text-muted">Requisition ID</h6><p>{{ $requisition->RequisitionID }}</p></div>
                        <div class="col-md-6"><h6 class="text-muted">Requested By</h6><p>{{ $requisition->staff->Name ?? 'N/A' }}</p></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6"><h6 class="text-muted">Item</h6><p>{{ $requisition->item->ItemID ?? 'N/A' }}</p></div>
                        <div class="col-md-6"><h6 class="text-muted">Quantity Requested</h6><p>{{ $requisition->QuantityRequested }}</p></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6"><h6 class="text-muted">Requested Date</h6><p>{{ $requisition->RequestedDate->format('M d, Y') }}</p></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
