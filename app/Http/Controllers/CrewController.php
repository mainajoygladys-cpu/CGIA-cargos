<?php

namespace App\Http\Controllers;

use App\Models\Crew;
use App\Models\Ship;
use Illuminate\Http\Request;

class CrewController extends Controller
{
    // Show all active crew members
    public function index()
    {
        $crew = Crew::with('ship')->where('is_active', true)->get();
        return view('crew.index', compact('crew'));
    }

    // Show the create form
    public function create()
    {
        $ships = Ship::where('is_active', true)->get();
        return view('crew.create', compact('ships'));
    }

    // Store new crew member
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'role' => 'required|string|max:100',
            'phone_number' => 'required|unique:crew,phone_number',
            'nationality' => 'nullable|string|max:100',
            'ship_id' => 'nullable|exists:ships,id',
        ]);

        // Rule: Only one captain per ship
        if ($request->role === 'Captain' && $request->ship_id) {
            $existingCaptain = Crew::where('ship_id', $request->ship_id)
                ->where('role', 'Captain')
                ->where('is_active', true)
                ->first();

            if ($existingCaptain) {
                return back()->withErrors(['role' => 'This ship already has a Captain.']);
            }
        }

        Crew::create($request->all());
        return redirect()->route('crew.index')->with('success', 'Crew member added successfully.');
    }

    // Show edit form
    public function edit($id)
    {
        $crew = Crew::findOrFail($id);
        $ships = Ship::where('is_active', true)->get();
        return view('crew.edit', compact('crew', 'ships'));
    }

    // Update crew details
    public function update(Request $request, $id)
    {
        $crew = Crew::findOrFail($id);

        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'role' => 'required|string|max:100',
            'phone_number' => 'required|unique:crew,phone_number,' . $crew->id,
            'nationality' => 'nullable|string|max:100',
            'ship_id' => 'nullable|exists:ships,id',
        ]);

        // Ensure only one Captain per ship
        if ($request->role === 'Captain' && $request->ship_id) {
            $existingCaptain = Crew::where('ship_id', $request->ship_id)
                ->where('role', 'Captain')
                ->where('id', '!=', $crew->id)
                ->where('is_active', true)
                ->first();

            if ($existingCaptain) {
                return back()->withErrors(['role' => 'This ship already has a Captain.']);
            }
        }

        $crew->update($request->all());
        return redirect()->route('crew.index')->with('success', 'Crew details updated successfully.');
    }

    // Deactivate crew member
    public function destroy($id)
    {
        $crew = Crew::findOrFail($id);
        $crew->update(['is_active' => false]);
        return redirect()->route('crew.index')->with('success', 'Crew member deactivated.');
    }
}



