@extends('layouts.app')

@section('content')
<h2>Create New Shipment</h2>

@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('shipments.store') }}" method="POST">
    @csrf
    <label>Cargo:</label><br>
    <select name="cargo_id" required>
        <option value="">-- Select Cargo --</option>
        @foreach($cargo as $c)
            <option value="{{ $c->id }}">{{ $c->description }}</option>
        @endforeach
    </select><br><br>

    <label>Ship:</label><br>
    <select name="ship_id" required>
        <option value="">-- Select Ship --</option>
        @foreach($ships as $ship)
            <option value="{{ $ship->id }}">{{ $ship->name }}</option>
        @endforeach
    </select><br><br>

    <label>Origin Port:</label><br>
    <select name="origin_port_id" required>
        <option value="">-- Select Origin --</option>
        @foreach($ports as $port)
            <option value="{{ $port->id }}">{{ $port->name }}</option>
        @endforeach
    </select><br><br>

    <label>Destination Port:</label><br>
    <select name="destination_port_id" required>
        <option value="">-- Select Destination --</option>
        @foreach($ports as $port)
            <option value="{{ $port->id }}">{{ $port->name }}</option>
        @endforeach
    </select><br><br>

    <label>Departure Date:</label><br>
    <input type="date" name="departure_date" required><br><br>

    <label>Estimated Arrival Date:</label><br>
    <input type="date" name="arrival_estimate"><br><br>

    <button type="submit" class="btn">Save</button>
</form>
@endsection
