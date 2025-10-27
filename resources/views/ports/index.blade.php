@extends('layouts.app')

@section('content')
<h2>Ports Management</h2>

@if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
@endif

<a href="{{ route('ports.create') }}" class="btn">➕ Add New Port</a>
<a href="{{ route('ports.archived') }}" class="btn">📁 View Archived Ports</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Country</th>
            <th>Coordinates</th>
            <th>Capacity</th>
            <th>Customs Authorized</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($ports as $port)
        <tr>
            <td>{{ $port->id }}</td>
            <td>{{ $port->name }}</td>
            <td>{{ $port->country }}</td>
            <td>{{ $port->coordinates ?? 'N/A' }}</td>
            <td>{{ $port->docking_capacity ?? 'N/A' }}</td>
            <td>{{ $port->customs_authorized ? '✅ Yes' : '❌ No' }}</td>
            <td>
                <a href="{{ route('ports.edit', $port->id) }}" class="btn">✏️ Edit</a>
                <form action="{{ route('ports.destroy', $port->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn" style="background:red;" onclick="return confirm('Archive this port?')">🗑️ Archive</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
