@extends('layout')

@section('title', 'Returns')

@section('content')
<h1 class="mb-4">Returns</h1>

@if ($returns->isEmpty())
    <div class="alert alert-info">No returns found.</div>
@else
    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Return ID</th>
                        <th>Item</th>
                        <th>Dispense</th>
                        <th>Quantity</th>
                        <th>Condition</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($returns as $return)
                        <tr>
                            <td>{{ $return->ReturnID }}</td>
                            <td>{{ $return->item->ItemID ?? 'N/A' }}</td>
                            <td>{{ $return->dispense->DispenseID ?? 'N/A' }}</td>
                            <td>{{ $return->QuantityReturned }}</td>
                            <td>{{ $return->Condition }}</td>
                            <td>{{ $return->ReturnDate->format('M d, Y') }}</td>
                            <td><a href="{{ route('returns.show', $return) }}" class="btn btn-sm btn-info">View</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    {{ $returns->links() }}
@endif
@endsection
