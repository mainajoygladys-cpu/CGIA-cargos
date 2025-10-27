@extends('layouts.app')

@section('content')
<h2>Add New Client</h2>

<form action="{{ route('clients.store') }}" method="POST">
    @csrf
    <label>First Name:</label><br>
    <input type="text" name="first_name" required><br><br>

    <label>Last Name:</label><br>
    <input type="text" name="last_name" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email"><br><br>

    <label>Phone:</label><br>
    <input type="text" name="phone"><br><br>

    <button type="submit" class="btn">Save</button>
</form>
@endsection
