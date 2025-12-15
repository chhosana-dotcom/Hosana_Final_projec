@extends('layout')

@section('title', 'Stock Adjustments')

@section('content')
<h1 class="mb-4">Stock Adjustments</h1>

@if ($adjustments->isEmpty())
    <div class="alert alert-info">No adjustments found.</div>
@else
    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Adjustment ID</th>
                        <th>Item</th>
                        <th>Type</th>
                        <th>Quantity</th>
                        <th>Reason</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($adjustments as $adj)
                        <tr>
                            <td>{{ $adj->AdjustmentID }}</td>
                            <td>{{ $adj->item->ItemID ?? 'N/A' }}</td>
                            <td><span class="badge bg-primary">{{ $adj->AdjustmentType }}</span></td>
                            <td>{{ $adj->QuantityAdjusted }}</td>
                            <td>{{ $adj->Reason }}</td>
                            <td>{{ $adj->DateAdjusted->format('M d, Y') }}</td>
                            <td><a href="{{ route('stock-adjustments.show', $adj) }}" class="btn btn-sm btn-info">View</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    {{ $adjustments->links() }}
@endif
@endsection
