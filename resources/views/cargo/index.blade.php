@extends('layouts.app')

@section('content')
<h2>Cargo Management</h2>

@if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
@endif

<a href="{{ route('cargo.create') }}" class="btn">➕ Register Cargo</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Description</th>
            <th>Weight (kg)</th>
            <th>Type</th>
            <th>Client</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($cargo as $item)
        <tr>
            <td>{{ $item->id }}</td>
            <td>{{ $item->description }}</td>
            <td>{{ $item->weight }}</td>
            <td>{{ ucfirst($item->cargo_type) }}</td>
            <td>{{ $item->client->first_name ?? 'N/A' }}</td>
            <td>
                <a href="{{ route('cargo.edit', $item->id) }}" class="btn">✏️ Edit</a>
                <form action="{{ route('cargo.destroy', $item->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn" style="background:red;" onclick="return confirm('Deactivate this cargo?')">🗑️</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection

