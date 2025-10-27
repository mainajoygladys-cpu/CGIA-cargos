@extends('layouts.app')

@section('content')
<h2>Add New Port</h2>

@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('ports.store') }}" method="POST">
    @csrf
    <label>Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Country:</label><br>
    <input type="text" name="country" required><br><br>

    <label>Coordinates (lat,long):</label><br>
    <input type="text" name="coordinates" placeholder="-1.286389, 36.817223"><br><br>

    <label>Docking Capacity:</label><br>
    <input type="number" name="docking_capacity" min="1"><br><br>

    <label>Customs Authorized:</label><br>
    <input type="checkbox" name="customs_authorized" value="1"> Yes<br><br>

    <button type="submit" class="btn">Save</button>
</form>
@endsection
