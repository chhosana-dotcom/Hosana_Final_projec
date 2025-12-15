@extends('layout')

@section('title', 'Acknowledgments')

@section('content')
<h1 class="mb-4">Acknowledgments</h1>

@if ($acknowledgments->isEmpty())
    <div class="alert alert-info">No acknowledgments found.</div>
@else
    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Acknowledgment ID</th>
                        <th>Requisition</th>
                        <th>Staff</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($acknowledgments as $ack)
                        <tr>
                            <td>{{ $ack->AcknowledgmentID }}</td>
                            <td>{{ $ack->requisition->RequisitionID ?? 'N/A' }}</td>
                            <td>{{ $ack->staff->Name ?? 'N/A' }}</td>
                            <td><span class="badge bg-info">{{ $ack->Status }}</span></td>
                            <td>{{ $ack->AcknowledgmentDate->format('M d, Y') }}</td>
                            <td><a href="{{ route('acknowledgments.show', $ack) }}" class="btn btn-sm btn-info">View</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    {{ $acknowledgments->links() }}
@endif
@endsection
