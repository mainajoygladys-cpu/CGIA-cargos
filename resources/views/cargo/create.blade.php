@extends('layouts.app')

@section('content')
<h2>Register New Cargo</h2>

<form action="{{ route('cargo.store') }}" method="POST">
    @csrf
    <label>Description:</label><br>
    <textarea name="description" required></textarea><br><br>

    <label>Weight (kg):</label><br>
    <input type="number" name="weight" step="0.01" required><br><br>

    <label>Volume (m³):</label><br>
    <input type="number" name="volume" step="0.01"><br><br>

    <label>Client:</label><br>
    <select name="client_id">
        <option value="">-- None --</option>
        @foreach($clients as $client)
            <option value="{{ $client->id }}">{{ $client->first_name }} {{ $client->last_name }}</option>
        @endforeach
    </select><br><br>

    <label>Cargo Type:</label><br>
    <select name="cargo_type" required>
        <option value="general">General</option>
        <option value="perishable">Perishable</option>
        <option value="dangerous">Dangerous</option>
        <option value="other">Other</option>
    </select><br><br>

    <button type="submit" class="btn">Save</button>
</form>
@endsection
