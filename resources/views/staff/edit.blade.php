@extends('layout')

@section('title', 'Edit Staff')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <h1 class="mb-4">Edit Staff Member</h1>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('staff.update', $staff) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="Name" class="form-label">Name</label>
                        <input type="text" class="form-control @error('Name') is-invalid @enderror" id="Name" name="Name" value="{{ old('Name', $staff->Name) }}" required>
                        @error('Name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="Department" class="form-label">Department</label>
                        <input type="text" class="form-control @error('Department') is-invalid @enderror" id="Department" name="Department" value="{{ old('Department', $staff->Department) }}" required>
                        @error('Department')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="Position" class="form-label">Position</label>
                        <input type="text" class="form-control @error('Position') is-invalid @enderror" id="Position" name="Position" value="{{ old('Position', $staff->Position) }}" required>
                        @error('Position')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="ContactInfo" class="form-label">Contact Info</label>
                        <input type="text" class="form-control @error('ContactInfo') is-invalid @enderror" id="ContactInfo" name="ContactInfo" value="{{ old('ContactInfo', $staff->ContactInfo) }}" required>
                        @error('ContactInfo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Staff Member
                        </button>
                        <a href="{{ route('staff.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
