@extends('layout')

@section('title', 'Requisitions')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Requisitions</h1>
    <a href="{{ route('requisitions.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New Requisition
    </a>
</div>

@if ($requisitions->isEmpty())
    <div class="alert alert-info">No requisitions found.</div>
@else
    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Requisition ID</th>
                        <th>Staff</th>
                        <th>Item</th>
                        <th>Quantity</th>
                        <th>Date Requested</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($requisitions as $req)
                        <tr>
                            <td>{{ $req->RequisitionID }}</td>
                            <td>{{ $req->staff->Name ?? 'N/A' }}</td>
                            <td>{{ $req->item->ItemID ?? 'N/A' }}</td>
                            <td>{{ $req->QuantityRequested }}</td>
                            <td>{{ $req->RequestedDate->format('M d, Y') }}</td>
                            <td>
                                <a href="{{ route('requisitions.show', $req) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <a href="{{ route('requisitions.edit', $req) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('requisitions.destroy', $req) }}" method="POST" style="display:inline;">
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
    {{ $requisitions->links() }}
@endif
@endsection
