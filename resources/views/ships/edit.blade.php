@extends('layouts.app')

@section('content')
<h2>Edit Ship Details</h2>

<form action="{{ route('ships.update', $ship->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Name:</label><br>
    <input type="text" name="name" value="{{ $ship->name }}" required><br><br>

    <label>Registration Number:</label><br>
    <input type="text" name="registration_number" value="{{ $ship->registration_number }}" required><br><br>

    <label>Capacity (Tonnes):</label><br>
    <input type="number" name="capacity_in_tonnes" step="0.01" value="{{ $ship->capacity_in_tonnes }}" required><br><br>

    <label>Type:</label><br>
    <input type="text" name="type" value="{{ $ship->type }}"><br><br>

    <label>Status:</label><br>
    <select name="status">
        <option value="active" {{ $ship->status == 'active' ? 'selected' : '' }}>Active</option>
        <option value="under maintenance" {{ $ship->status == 'under maintenance' ? 'selected' : '' }}>Under Maintenance</option>
        <option value="decommissioned" {{ $ship->status == 'decommissioned' ? 'selected' : '' }}>Decommissioned</option>
    </select><br><br>

    <button type="submit" class="btn">Update</button>
</form>
@endsection
