@extends('layout')

@section('title', 'View Item')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Item Details</h2>
                <div>
                    <a href="{{ route('items.edit', $item) }}" class="btn btn-warning btn-action">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="{{ route('items.index') }}" class="btn btn-secondary btn-action">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6 class="text-muted">Item ID</h6>
                            <p class="h5">{{ $item->ItemID }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Item Name</h6>
                            <p class="h5">{{ $item->ItemName }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6 class="text-muted">Category</h6>
                            <p class="h5">{{ $item->Category }}</p>
                        </div>

                    <div class="row mb-3">
                        <div class="col-12">
                            <h6 class="text-muted">Description</h6>
                            <p>{{ $item->Description ?? 'N/A' }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6 class="text-muted">Supplier</h6>
                            <p class="h5">{{ $item->Supplier }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Unit Price</h6>
                            <p class="h5">${{ number_format($item->UnitPrice, 2) }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6 class="text-muted">Current Stock</h6>
                            <p class="h5">
                                <span class="badge {{ $item->CurrentStock <= $item->ReorderLevel ? 'bg-warning' : 'bg-success' }}">
                                    {{ $item->CurrentStock }}
                                </span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Reorder Level</h6>
                            <p class="h5">{{ $item->ReorderLevel }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6 class="text-muted">Expiry Date</h6>
                            <p class="h5">
                                @if ($item->ExpiryDate)
                                    {{ $item->ExpiryDate->format('M d, Y') }}
                                @else
                                    N/A
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Status</h6>
                            <p class="h5">
                                <span class="badge {{ $item->Status === 'Active' ? 'bg-success' : ($item->Status === 'Inactive' ? 'bg-warning' : 'bg-danger') }}">
                                    {{ $item->Status }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6 class="text-muted">Created</h6>
                            <p>{{ $item->created_at->format('M d, Y H:i') }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Last Updated</h6>
                            <p>{{ $item->updated_at->format('M d, Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <form action="{{ route('items.destroy', $item) }}" method="POST" 
                      onsubmit="return confirm('Are you sure you want to delete this item?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Delete Item
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
