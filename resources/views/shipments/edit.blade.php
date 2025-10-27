@extends('layouts.app')

@section('content')
<h2>Edit Shipment</h2>

@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('shipments.update', $shipment->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Cargo:</label><br>
    <select name="cargo_id" required>
        @foreach($cargo as $c)
            <option value="{{ $c->id }}" {{ $shipment->cargo_id == $c->id ? 'selected' : '' }}>
                {{ $c->description }}
            </option>
        @endforeach
    </select><br><br>

    <label>Ship:</label><br>
    <select name="ship_id" required>
        @foreach($ships as $ship)
            <option value="{{ $ship->id }}" {{ $shipment->ship_id == $ship->id ? 'selected' : '' }}>
                {{ $ship->name }}
            </option>
        @endforeach
    </select><br><br>

    <label>Origin Port:</label><br>
    <select name="origin_port_id" required>
        @foreach($ports as $port)
            <option value="{{ $port->id }}" {{ $shipment->origin_port_id == $port->id ? 'selected' : '' }}>
                {{ $port->name }}
            </option>
        @endforeach
    </select><br><br>

    <label>Destination Port:</label><br>
    <select name="destination_port_id" required>
        @foreach($ports as $port)
            <option value="{{ $port->id }}" {{ $shipment->destination_port_id == $port->id ? 'selected' : '' }}>
                {{ $port->name }}
            </option>
        @endforeach
    </select><br><br>

    <label>Status:</label><br>
    <select name="status" required>
        @foreach(['pending','in_transit','delivered','delayed','cancelled'] as $status)
            <option value="{{ $status }}" {{ $shipment->status == $status ? 'selected' : '' }}>
                {{ ucfirst($status) }}
            </option>
        @endforeach
    </select><br><br>

    <label>Departure Date:</label><br>
    <input type="date" name="departure_date" value="{{ $shipment->departure_date }}" required><br><br>

    <label>Estimated Arrival:</label><br>
    <input type="date" name="arrival_estimate" value="{{ $shipment->arrival_estimate }}"><br><br>

    <label>Actual Arrival:</label><br>
    <input type="date" name="actual_arrival_date" value="{{ $shipment->actual_arrival_date }}"><br><br>

    <button type="submit" class="btn">Update</button>
</form>
@endsection
