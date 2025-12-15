@extends('layout')

@section('title', 'Edit Pharmacist')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <h1 class="mb-4">Edit Pharmacist</h1>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('pharmacists.update', $pharmacist) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="Name" class="form-label">Name</label>
                        <input type="text" class="form-control @error('Name') is-invalid @enderror" id="Name" name="Name" value="{{ old('Name', $pharmacist->Name) }}" required>
                        @error('Name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="LicenseNumber" class="form-label">License Number</label>
                        <input type="text" class="form-control @error('LicenseNumber') is-invalid @enderror" id="LicenseNumber" name="LicenseNumber" value="{{ old('LicenseNumber', $pharmacist->LicenseNumber) }}" required>
                        @error('LicenseNumber')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="ContactInfo" class="form-label">Contact Info</label>
                        <input type="text" class="form-control @error('ContactInfo') is-invalid @enderror" id="ContactInfo" name="ContactInfo" value="{{ old('ContactInfo', $pharmacist->ContactInfo) }}" required>
                        @error('ContactInfo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="Status" class="form-label">Status</label>
                        <select class="form-select @error('Status') is-invalid @enderror" id="Status" name="Status" required>
                            <option value="">Select Status</option>
                            <option value="Active" {{ old('Status', $pharmacist->Status) === 'Active' ? 'selected' : '' }}>Active</option>
                            <option value="Inactive" {{ old('Status', $pharmacist->Status) === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('Status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Pharmacist
                        </button>
                        <a href="{{ route('pharmacists.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
