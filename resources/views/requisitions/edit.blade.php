@extends('layout')

@section('title', 'Edit Requisition')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <h1 class="mb-4">Edit Requisition</h1>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('requisitions.update', $requisition) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="StaffID" class="form-label">Staff Member</label>
                        <select class="form-select @error('StaffID') is-invalid @enderror" id="StaffID" name="StaffID" required>
                            <option value="">Select Staff</option>
                            @foreach($staff as $member)
                                <option value="{{ $member->id }}" {{ old('StaffID', $requisition->StaffID) == $member->id ? 'selected' : '' }}>{{ $member->Name }} - {{ $member->Position }}</option>
                            @endforeach
                        </select>
                        @error('StaffID')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="ItemID" class="form-label">Item</label>
                        <select class="form-select @error('ItemID') is-invalid @enderror" id="ItemID" name="ItemID" required>
                            <option value="">Select Item</option>
                            @foreach($items as $item)
                                <option value="{{ $item->id }}" {{ old('ItemID', $requisition->ItemID) == $item->id ? 'selected' : '' }}>{{ $item->ItemName }} ({{ $item->ItemID }})</option>
                            @endforeach
                        </select>
                        @error('ItemID')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="QuantityRequested" class="form-label">Quantity Requested</label>
                        <input type="number" class="form-control @error('QuantityRequested') is-invalid @enderror" id="QuantityRequested" name="QuantityRequested" value="{{ old('QuantityRequested', $requisition->QuantityRequested) }}" min="1" required>
                        @error('QuantityRequested')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="RequestedDate" class="form-label">Requested Date</label>
                        <input type="date" class="form-control @error('RequestedDate') is-invalid @enderror" id="RequestedDate" name="RequestedDate" value="{{ old('RequestedDate', $requisition->RequestedDate->format('Y-m-d')) }}" required>
                        @error('RequestedDate')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Requisition
                        </button>
                        <a href="{{ route('requisitions.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
