@extends('layout')

@section('title', 'Issuance Details')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Issuance Details</h2>
                <a href="{{ route('issuances.index') }}" class="btn btn-secondary">Back</a>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6"><h6 class="text-muted">Issuance ID</h6><p>{{ $issuance->IssuanceID }}</p></div>
                        <div class="col-md-6"><h6 class="text-muted">Date Issued</h6><p>{{ $issuance->DateIssued->format('M d, Y H:i') }}</p></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6"><h6 class="text-muted">Item</h6><p>{{ $issuance->item->ItemID ?? 'N/A' }}</p></div>
                        <div class="col-md-6"><h6 class="text-muted">Recipient</h6><p>{{ $issuance->staff->Name ?? 'N/A' }}</p></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-12"><h6 class="text-muted">Reason</h6><p>{{ $issuance->ReasonOfIssuance }}</p></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
