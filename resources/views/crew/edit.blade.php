@extends('layouts.app')

@section('content')
<h2>Edit Crew Member</h2>

@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('crew.update', $crew->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>First Name:</label><br>
    <input type="text" name="first_name" value="{{ $crew->first_name }}" required><br><br>

    <label>Last Name:</label><br>
    <input type="text" name="last_name" value="{{ $crew->last_name }}" required><br><br>

    <label>Role:</label><br>
    <input type="text" name="role" value="{{ $crew->role }}" required><br><br>

    <label>Phone Number:</label><br>
    <input type="text" name="phone_number" value="{{ $crew->phone_number }}" required><br><br>

    <label>Nationality:</label><br>
    <input type="text" name="nationality" value="{{ $crew->nationality }}"><br><br>

    <label>Assign to Ship:</label><br>
    <select name="ship_id">
        <option value="">-- None --</option>
        @foreach($ships as $ship)
            <option value="{{ $ship->id }}" {{ $crew->ship_id == $ship->id ? 'selected' : '' }}>
                {{ $ship->name }}
            </option>
        @endforeach
    </select><br><br>

    <button type="submit" class="btn">Update</button>
</form>
@endsection
