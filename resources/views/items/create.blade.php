@extends('layout')

@section('title', 'Create New Item')

@section('content')
<div class="form-section">
    <h2 class="mb-4">Add New Item</h2>

    <form action="{{ route('items.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="ItemName" class="form-label">Item Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('ItemName') is-invalid @enderror" id="ItemName" 
                   name="ItemName" value="{{ old('ItemName') }}" required>
            @error('ItemName')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="Category" class="form-label">Category <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('Category') is-invalid @enderror" id="Category" 
                   name="Category" value="{{ old('Category') }}" required>
            @error('Category')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="Description" class="form-label">Description</label>
            <textarea class="form-control @error('Description') is-invalid @enderror" id="Description" 
                      name="Description" rows="3">{{ old('Description') }}</textarea>
            @error('Description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="Supplier" class="form-label">Supplier <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('Supplier') is-invalid @enderror" id="Supplier" 
                   name="Supplier" value="{{ old('Supplier') }}" required>
            @error('Supplier')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="UnitPrice" class="form-label">Unit Price <span class="text-danger">*</span></label>
            <input type="number" class="form-control @error('UnitPrice') is-invalid @enderror" id="UnitPrice" 
                   name="UnitPrice" value="{{ old('UnitPrice') }}" step="0.01" min="0" required>
            @error('UnitPrice')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="InitialQuantity" class="form-label">Initial Quantity <span class="text-danger">*</span></label>
            <input type="number" class="form-control @error('InitialQuantity') is-invalid @enderror" id="InitialQuantity" 
                   name="InitialQuantity" value="{{ old('InitialQuantity', 0) }}" min="0" required>
            @error('InitialQuantity')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="ExpiryDate" class="form-label">Expiry Date</label>
            <input type="date" class="form-control @error('ExpiryDate') is-invalid @enderror" id="ExpiryDate" 
                   name="ExpiryDate" value="{{ old('ExpiryDate') }}">
            @error('ExpiryDate')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="CurrentStock" class="form-label">Current Stock <span class="text-danger">*</span></label>
            <input type="number" class="form-control @error('CurrentStock') is-invalid @enderror" id="CurrentStock" 
                   name="CurrentStock" value="{{ old('CurrentStock', 0) }}" min="0" required>
            @error('CurrentStock')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="ReorderLevel" class="form-label">Reorder Level <span class="text-danger">*</span></label>
            <input type="number" class="form-control @error('ReorderLevel') is-invalid @enderror" id="ReorderLevel" 
                   name="ReorderLevel" value="{{ old('ReorderLevel', 10) }}" min="0" required>
            @error('ReorderLevel')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="Status" class="form-label">Status <span class="text-danger">*</span></label>
            <select class="form-select @error('Status') is-invalid @enderror" id="Status" name="Status" required>
                <option value="">-- Select Status --</option>
                <option value="Active" {{ old('Status') === 'Active' ? 'selected' : '' }}>Active</option>
                <option value="Inactive" {{ old('Status') === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                <option value="Discontinued" {{ old('Status') === 'Discontinued' ? 'selected' : '' }}>Discontinued</option>
            </select>
            @error('Status')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-grid gap-2 d-sm-flex justify-content-center">
            <button type="submit" class="btn btn-primary btn-lg">Create Item</button>
            <a href="{{ route('items.index') }}" class="btn btn-secondary btn-lg">Cancel</a>
        </div>
    </form>
</div>
@endsection
