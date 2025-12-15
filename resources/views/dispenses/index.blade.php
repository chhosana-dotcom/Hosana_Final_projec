@extends('layout')

@section('title', 'Dispenses')

@section('content')
<h1 class="mb-4">Dispenses</h1>

@if ($dispenses->isEmpty())
    <div class="alert alert-info">No dispenses found.</div>
@else
    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Dispense ID</th>
                        <th>Item</th>
                        <th>Prescription</th>
                        <th>Quantity</th>
                        <th>Batch Number</th>
                        <th>Expiry Date</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($dispenses as $dispense)
                        <tr>
                            <td>{{ $dispense->DispenseID }}</td>
                            <td>{{ $dispense->item->ItemID ?? 'N/A' }}</td>
                            <td>{{ $dispense->prescription->PrescriptionID ?? 'N/A' }}</td>
                            <td>{{ $dispense->QuantityDispensed }}</td>
                            <td>{{ $dispense->BatchNumber ?? 'N/A' }}</td>
                            <td>{{ $dispense->ExpiryDate?->format('M d, Y') ?? 'N/A' }}</td>
                            <td>{{ $dispense->DispenseDate->format('M d, Y') }}</td>
                            <td><a href="{{ route('dispenses.show', $dispense) }}" class="btn btn-sm btn-info">View</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    {{ $dispenses->links() }}
@endif
@endsection
