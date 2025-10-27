@extends('layouts.app')

@section('content')
<h2>Edit Client</h2>

<form action="{{ route('clients.update', $client->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>First Name:</label><br>
    <input type="text" name="first_name" value="{{ $client->first_name }}" required><br><br>

    <label>Last Name:</label><br>
    <input type="text" name="last_name" value="{{ $client->last_name }}" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="{{ $client->email }}"><br><br>

    <label>Phone:</label><br>
    <input type="text" name="phone" value="{{ $client->phone }}"><br><br>

    <button type="submit" class="btn">Update</button>
</form>
@endsection
