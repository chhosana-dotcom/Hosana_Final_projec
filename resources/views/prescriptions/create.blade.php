@extends('layout')

@section('title', 'Add New Prescription')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <h1 class="mb-4">Add New Prescription</h1>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('prescriptions.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="PatientID" class="form-label">Patient</label>
                        <select class="form-select @error('PatientID') is-invalid @enderror" id="PatientID" name="PatientID" required>
                            <option value="">Select Patient</option>
                            @foreach($patients as $patient)
                                <option value="{{ $patient->id }}" {{ old('PatientID') == $patient->id ? 'selected' : '' }}>{{ $patient->Name }}</option>
                            @endforeach
                        </select>
                        @error('PatientID')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="PharmacistID" class="form-label">Pharmacist</label>
                        <select class="form-select @error('PharmacistID') is-invalid @enderror" id="PharmacistID" name="PharmacistID" required>
                            <option value="">Select Pharmacist</option>
                            @foreach($pharmacists as $pharmacist)
                                <option value="{{ $pharmacist->id }}" {{ old('PharmacistID') == $pharmacist->id ? 'selected' : '' }}>{{ $pharmacist->Name }}</option>
                            @endforeach
                        </select>
                        @error('PharmacistID')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="DocterName" class="form-label">Doctor Name</label>
                        <input type="text" class="form-control @error('DocterName') is-invalid @enderror" id="DocterName" name="DocterName" value="{{ old('DocterName') }}" required>
                        @error('DocterName')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="PrescriptionDate" class="form-label">Prescription Date</label>
                        <input type="date" class="form-control @error('PrescriptionDate') is-invalid @enderror" id="PrescriptionDate" name="PrescriptionDate" value="{{ old('PrescriptionDate', date('Y-m-d')) }}" required>
                        @error('PrescriptionDate')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="Status" class="form-label">Status</label>
                        <select class="form-select @error('Status') is-invalid @enderror" id="Status" name="Status" required>
                            <option value="">Select Status</option>
                            <option value="Pending" {{ old('Status') === 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Completed" {{ old('Status') === 'Completed' ? 'selected' : '' }}>Completed</option>
                            <option value="Cancelled" {{ old('Status') === 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        @error('Status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Prescription
                        </button>
                        <a href="{{ route('prescriptions.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
