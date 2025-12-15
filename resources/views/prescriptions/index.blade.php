@extends('layout')

@section('title', 'Prescriptions')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Prescriptions</h1>
    <a href="{{ route('prescriptions.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New Prescription
    </a>
</div>

@if ($prescriptions->isEmpty())
    <div class="alert alert-info">No prescriptions found.</div>
@else
    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Prescription ID</th>
                        <th>Patient</th>
                        <th>Pharmacist</th>
                        <th>Doctor</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($prescriptions as $prescription)
                        <tr>
                            <td>{{ $prescription->PrescriptionID }}</td>
                            <td>{{ $prescription->patient->Name ?? 'N/A' }}</td>
                            <td>{{ $prescription->pharmacist->Name ?? 'N/A' }}</td>
                            <td>{{ $prescription->DocterName }}</td>
                            <td><span class="badge bg-secondary">{{ $prescription->Status }}</span></td>
                            <td>{{ $prescription->PrescriptionDate->format('M d, Y') }}</td>
                            <td>
                                <a href="{{ route('prescriptions.show', $prescription) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <a href="{{ route('prescriptions.edit', $prescription) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('prescriptions.destroy', $prescription) }}" method="POST" style="display:inline;">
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
    {{ $prescriptions->links() }}
@endif
@endsection
