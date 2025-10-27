<?php

namespace App\Http\Controllers;

use App\Models\Cargo;
use App\Models\Client;
use Illuminate\Http\Request;

class CargoController extends Controller
{
    public function index()
    {
        $cargo = Cargo::with('client')->get();
        return view('cargo.index', compact('cargo'));
    }

    public function create()
    {
        $clients = Client::all();
        return view('cargo.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'description' => 'required|string',
            'weight' => 'required|numeric|min:0.1',
            'volume' => 'nullable|numeric',
            'client_id' => 'nullable|exists:clients,id',
            'cargo_type' => 'required|in:perishable,dangerous,general,other',
        ]);

        Cargo::create($validated);
        return redirect()->route('cargo.index')->with('success', 'Cargo registered successfully!');
    }
}


