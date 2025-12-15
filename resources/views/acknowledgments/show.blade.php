@extends('layout')

@section('title', 'Acknowledgment Details')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Acknowledgment Details</h2>
                <a href="{{ route('acknowledgments.index') }}" class="btn btn-secondary">Back</a>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6"><h6 class="text-muted">Acknowledgment ID</h6><p>{{ $acknowledgment->AcknowledgmentID }}</p></div>
                        <div class="col-md-6"><h6 class="text-muted">Status</h6><p><span class="badge bg-info">{{ $acknowledgment->Status }}</span></p></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6"><h6 class="text-muted">Requisition</h6><p>{{ $acknowledgment->requisition->RequisitionID ?? 'N/A' }}</p></div>
                        <div class="col-md-6"><h6 class="text-muted">Acknowledged By</h6><p>{{ $acknowledgment->staff->Name ?? 'N/A' }}</p></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6"><h6 class="text-muted">Acknowledgment Date</h6><p>{{ $acknowledgment->AcknowledgmentDate->format('M d, Y H:i') }}</p></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
