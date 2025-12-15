@extends('layout')

@section('title', 'Pharmacists')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Pharmacists</h1>
    <a href="{{ route('pharmacists.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New Pharmacist
    </a>
</div>

@if ($pharmacists->isEmpty())
    <div class="alert alert-info">No pharmacists found.</div>
@else
    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Pharmacist ID</th>
                        <th>Name</th>
                        <th>License Number</th>
                        <th>Contact Info</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pharmacists as $pharmacist)
                        <tr>
                            <td>{{ $pharmacist->PharmacistID }}</td>
                            <td>{{ $pharmacist->Name }}</td>
                            <td>{{ $pharmacist->LicenseNumber }}</td>
                            <td>{{ $pharmacist->ContactInfo }}</td>
                            <td><span class="badge bg-success">{{ $pharmacist->Status }}</span></td>
                            <td>
                                <a href="{{ route('pharmacists.show', $pharmacist) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <a href="{{ route('pharmacists.edit', $pharmacist) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('pharmacists.destroy', $pharmacist) }}" method="POST" style="display:inline;">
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
    {{ $pharmacists->links() }}
@endif
@endsection
