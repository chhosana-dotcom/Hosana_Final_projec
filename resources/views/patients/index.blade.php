@extends('layout')

@section('title', 'Patients')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Patients</h1>
    <a href="{{ route('patients.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New Patient
    </a>
</div>

@if ($patients->isEmpty())
    <div class="alert alert-info">No patients found.</div>
@else
    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Patient ID</th>
                        <th>Name</th>
                        <th>DOB</th>
                        <th>Age</th>
                        <th>Sex</th>
                        <th>Contact Info</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($patients as $patient)
                        <tr>
                            <td>{{ $patient->PatientID }}</td>
                            <td>{{ $patient->Name }}</td>
                            <td>{{ $patient->DOB?->format('M d, Y') ?? 'N/A' }}</td>
                            <td>{{ $patient->Age }}</td>
                            <td>{{ $patient->Sex }}</td>
                            <td>{{ $patient->ContactInfo }}</td>
                            <td>
                                <a href="{{ route('patients.show', $patient) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <a href="{{ route('patients.edit', $patient) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('patients.destroy', $patient) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    {{ $patients->links() }}
@endif
@endsection
