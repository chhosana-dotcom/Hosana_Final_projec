@extends('layout')

@section('title', 'Items Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Items Management</h1>
    <a href="{{ route('items.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New Item
    </a>
</div>

@if ($items->isEmpty())
    <div class="alert alert-info" role="alert">
        No items found. <a href="{{ route('items.create') }}">Create the first item</a>
    </div>
@else
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Items List</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Item ID</th>
                        <th>Item Name</th>
                        <th>Category</th>
                        <th>Description</th>
                        <th>Supplier</th>
                        <th>Unit Price</th>
                        <th>Current Stock</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr>
                            <td><strong>{{ $item->ItemID }}</strong></td>
                            <td>{{ $item->ItemName }}</td>
                            <td>{{ $item->Category }}</td>
                            <td>{{ Str::limit($item->Description, 30) }}</td>
                            <td>{{ $item->Supplier }}</td>
                            <td>${{ number_format($item->UnitPrice, 2) }}</td>
                            <td>
                                <span class="badge {{ $item->CurrentStock <= $item->ReorderLevel ? 'bg-warning' : 'bg-success' }}">
                                    {{ $item->CurrentStock }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $item->Status === 'Active' ? 'bg-success' : ($item->Status === 'Inactive' ? 'bg-warning' : 'bg-danger') }}">
                                    {{ $item->Status }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('items.show', $item) }}" class="btn btn-sm btn-info btn-action">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <a href="{{ route('items.edit', $item) }}" class="btn btn-sm btn-warning btn-action">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('items.destroy', $item) }}" method="POST" style="display:inline;" 
                                      onsubmit="return confirm('Are you sure you want to delete this item?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger btn-action">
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
        {{ $items->links() }}
    </div>
@endif
@endsection
