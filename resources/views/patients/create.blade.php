@extends('layout')

@section('title', 'Add New Patient')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <h1 class="mb-4">Add New Patient</h1>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('patients.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="Name" class="form-label">Name</label>
                        <input type="text" class="form-control @error('Name') is-invalid @enderror" id="Name" name="Name" value="{{ old('Name') }}" required>
                        @error('Name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="DOB" class="form-label">Date of Birth</label>
                        <input type="date" class="form-control @error('DOB') is-invalid @enderror" id="DOB" name="DOB" value="{{ old('DOB') }}" required>
                        @error('DOB')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="Age" class="form-label">Age</label>
                        <input type="number" class="form-control @error('Age') is-invalid @enderror" id="Age" name="Age" value="{{ old('Age') }}" min="0" max="150" required>
                        @error('Age')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="Sex" class="form-label">Sex</label>
                        <select class="form-select @error('Sex') is-invalid @enderror" id="Sex" name="Sex" required>
                            <option value="">Select Sex</option>
                            <option value="Male" {{ old('Sex') === 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ old('Sex') === 'Female' ? 'selected' : '' }}>Female</option>
                            <option value="Other" {{ old('Sex') === 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('Sex')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="ContactInfo" class="form-label">Contact Info</label>
                        <input type="text" class="form-control @error('ContactInfo') is-invalid @enderror" id="ContactInfo" name="ContactInfo" value="{{ old('ContactInfo') }}" required>
                        @error('ContactInfo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Patient
                        </button>
                        <a href="{{ route('patients.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
