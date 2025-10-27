@extends('layouts.app')

@section('content')
<h2>Ship Management</h2>

@if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
@endif

<a href="{{ route('ships.create') }}" class="btn">➕ Add Ship</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Registration</th>
            <th>Capacity (T)</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($ships as $ship)
        <tr>
            <td>{{ $ship->id }}</td>
            <td>{{ $ship->name }}</td>
            <td>{{ $ship->registration_number }}</td>
            <td>{{ $ship->capacity_in_tonnes }}</td>
            <td>{{ ucfirst($ship->status) }}</td>
            <td>
                <a href="{{ route('ships.edit', $ship->id) }}" class="btn">✏️ Edit</a>
                <form action="{{ route('ships.destroy', $ship->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn" style="background:red;" onclick="return confirm('Decommission this ship?')">🗑️</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection


