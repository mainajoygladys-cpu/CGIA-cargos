@extends('layouts.app')

@section('content')
<h1>CGIA Cargo Management System</h1>

<p>Welcome, Admin! Select a module to manage below:</p>

<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 30px;">

    <a href="{{ route('ships.index') }}" class="card"> Manage Ships</a>
    <a href="{{ route('crew.index') }}" class="card">Manage Crew</a>
    <a href="{{ route('ports.index') }}" class="card"> Manage Ports</a>
    <a href="{{ route('cargo.index') }}" class="card">Manage Cargo</a>
    <a href="{{ route('shipments.index') }}" class="card">Manage Shipments</a>
    <a href="{{ route('clients.index') }}" class="card"> Manage Clients</a>

</div>

<style>
    .card {
        display: block;
        background: #f0f4f8;
        border-radius: 10px;
        text-align: center;
        padding: 30px;
        text-decoration: none;
        color: #333;
        font-weight: bold;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
    .card:hover {
        background: #cce0ff;
        transform: scale(1.03);
    }
</style>
@endsection
