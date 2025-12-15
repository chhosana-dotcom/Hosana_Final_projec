@extends('layout')

@section('title', 'Issuances')

@section('content')
<h1 class="mb-4">Issuances</h1>

@if ($issuances->isEmpty())
    <div class="alert alert-info">No issuances found.</div>
@else
    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Issuance ID</th>
                        <th>Item</th>
                        <th>Recipient</th>
                        <th>Reason</th>
                        <th>Date Issued</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($issuances as $issuance)
                        <tr>
                            <td>{{ $issuance->IssuanceID }}</td>
                            <td>{{ $issuance->item->ItemID ?? 'N/A' }}</td>
                            <td>{{ $issuance->staff->Name ?? 'N/A' }}</td>
                            <td>{{ $issuance->ReasonOfIssuance }}</td>
                            <td>{{ $issuance->DateIssued->format('M d, Y') }}</td>
                            <td>
                                <a href="{{ route('issuances.show', $issuance) }}" class="btn btn-sm btn-info">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    {{ $issuances->links() }}
@endif
@endsection
