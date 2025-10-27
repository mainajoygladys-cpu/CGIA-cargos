@extends('layouts.app')

@section('content')
<h2>Shipment Management</h2>

@if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
@endif

<a href="{{ route('shipments.create') }}" class="btn">➕ Create Shipment</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Cargo</th>
            <th>Ship</th>
            <th>Origin</th>
            <th>Destination</th>
            <th>Departure</th>
            <th>Arrival (Est.)</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($shipments as $shipment)
        <tr>
            <td>{{ $shipment->id }}</td>
            <td>{{ $shipment->cargo->description ?? 'N/A' }}</td>
            <td>{{ $shipment->ship->name ?? 'N/A' }}</td>
            <td>{{ $shipment->originPort->name ?? 'N/A' }}</td>
            <td>{{ $shipment->destinationPort->name ?? 'N/A' }}</td>
            <td>{{ $shipment->departure_date }}</td>
            <td>{{ $shipment->arrival_estimate }}</td>
            <td>{{ ucfirst($shipment->status) }}</td>
            <td>
                <a href="{{ route('shipments.edit', $shipment->id) }}" class="btn">✏️ Edit</a>
                <form action="{{ route('shipments.destroy', $shipment->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn" style="background:red;" onclick="return confirm('Cancel this shipment?')">🗑️</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
