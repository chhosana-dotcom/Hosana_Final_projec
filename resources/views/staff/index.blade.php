@extends('layout')

@section('title', 'Staff Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Staff Management</h1>
    <a href="{{ route('staff.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New Staff
    </a>
</div>

@if ($staff->isEmpty())
    <div class="alert alert-info" role="alert">
        No staff members found.
    </div>
@else
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Staff List</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Staff ID</th>
                        <th>Name</th>
                        <th>Department</th>
                        <th>Position</th>
                        <th>Contact Info</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($staff as $member)
                        <tr>
                            <td><strong>{{ $member->StaffID }}</strong></td>
                            <td>{{ $member->Name }}</td>
                            <td>{{ $member->Department }}</td>
                            <td>{{ $member->Position }}</td>
                            <td>{{ $member->ContactInfo }}</td>
                            <td>
                                <a href="{{ route('staff.show', $member) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <a href="{{ route('staff.edit', $member) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('staff.destroy', $member) }}" method="POST" style="display:inline;">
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

    <div class="d-flex justify-content-center mt-4">
        {{ $staff->links() }}
    </div>
@endif
@endsection
