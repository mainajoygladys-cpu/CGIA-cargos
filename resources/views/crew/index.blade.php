@extends('layouts.app')

@section('content')
<h2>Crew Management</h2>

@if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
@endif

<a href="{{ route('crew.create') }}" class="btn">➕ Add Crew Member</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Role</th>
            <th>Phone</th>
            <th>Ship</th>
            <th>Nationality</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($crew as $member)
        <tr>
            <td>{{ $member->id }}</td>
            <td>{{ $member->first_name }} {{ $member->last_name }}</td>
            <td>{{ $member->role }}</td>
            <td>{{ $member->phone_number }}</td>
            <td>{{ $member->ship->name ?? 'Unassigned' }}</td>
            <td>{{ $member->nationality }}</td>
            <td>
                <a href="{{ route('crew.edit', $member->id) }}" class="btn">✏️ Edit</a>
                <form action="{{ route('crew.destroy', $member->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn" style="background:red;" onclick="return confirm('Deactivate this crew member?')">🗑️</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
