<?php

namespace App\Http\Controllers;

use App\Models\Ship;
use Illuminate\Http\Request;

class ShipController extends Controller
{
    // List all ships
    public function index()
    {
        $ships = Ship::where('is_active', true)->get();
        return view('ships.index', compact('ships'));
    }

    // Show form to create a new ship
    public function create()
    {
        return view('ships.create');
    }

   public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'registration_number' => 'required|unique:ships',
        'capacity_in_tonnes' => 'required|numeric|min:1',
    ]);

    Ship::create($request->all());

    return redirect()->route('ships.index')->with('success', 'Ship added successfully.');
}


    // Show form to edit a ship
    public function edit($id)
    {
        $ship = Ship::findOrFail($id);
        return view('ships.edit', compact('ship'));
    }

    // Update ship details
    public function update(Request $request, $id)
    {
        $ship = Ship::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'registration_number' => 'required|unique:ships,registration_number,' . $ship->id,
            'capacity_in_tonnes' => 'required|numeric|min:1',
        ]);

        $ship->update($request->all());

        return redirect()->route('ships.index')->with('success', 'Ship updated successfully.');
    }

    // Decommission a ship
    public function destroy($id)
    {
        $ship = Ship::findOrFail($id);
        $ship->update(['is_active' => false, 'status' => 'decommissioned']);

        return redirect()->route('ships.index')->with('success', 'Ship decommissioned successfully.');
    }
}


