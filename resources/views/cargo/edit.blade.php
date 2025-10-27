@extends('layouts.app')

@section('content')
<h2>Edit Cargo</h2>

<form action="{{ route('cargo.update', $cargo->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Description:</label><br>
    <textarea name="description" required>{{ $cargo->description }}</textarea><br><br>

    <label>Weight (kg):</label><br>
    <input type="number" name="weight" value="{{ $cargo->weight }}" step="0.01" required><br><br>

    <label>Volume (m³):</label><br>
    <input type="number" name="volume" value="{{ $cargo->volume }}" step="0.01"><br><br>

    <label>Client:</label><br>
    <select name="client_id">
        <option value="">-- None --</option>
        @foreach($clients as $client)
            <option value="{{ $client->id }}" {{ $cargo->client_id == $client->id ? 'selected' : '' }}>
                {{ $client->first_name }} {{ $client->last_name }}
            </option>
        @endforeach
    </select><br><br>

    <label>Cargo Type:</label><br>
    <select name="cargo_type">
        @foreach(['general', 'perishable', 'dangerous', 'other'] as $type)
            <option value="{{ $type }}" {{ $cargo->cargo_type == $type ? 'selected' : '' }}>
                {{ ucfirst($type) }}
            </option>
        @endforeach
    </select><br><br>

    <button type="submit" class="btn">Update</button>
</form>
@endsection
