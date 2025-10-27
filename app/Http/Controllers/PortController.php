<?php

namespace App\Http\Controllers;

use App\Models\Port;
use Illuminate\Http\Request;

class PortController extends Controller
{
    // View all active ports
    public function index()
    {
        $ports = Port::where('is_active', true)->get();
        return view('ports.index', compact('ports'));
    }

    // Show create form
    public function create()
    {
        return view('ports.create');
    }

    // Store new port
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'coordinates' => ['nullable', 'regex:/^-?\d{1,3}\.\d+,\s?-?\d{1,3}\.\d+$/'], // lat,long
            'docking_capacity' => 'nullable|integer|min:1',
        ]);

        Port::create($request->all());
        return redirect()->route('ports.index')->with('success', 'Port added successfully.');
    }

    // Show edit form
    public function edit($id)
    {
        $port = Port::findOrFail($id);
        return view('ports.edit', compact('port'));
    }

    // Update port
    public function update(Request $request, $id)
    {
        $port = Port::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'coordinates' => ['nullable', 'regex:/^-?\d{1,3}\.\d+,\s?-?\d{1,3}\.\d+$/'],
            'docking_capacity' => 'nullable|integer|min:1',
            'customs_authorized' => 'boolean',
        ]);

        $port->update($request->all());
        return redirect()->route('ports.index')->with('success', 'Port updated successfully.');
    }

    // Archive (deactivate) port
    public function destroy($id)
    {
        $port = Port::findOrFail($id);
        $port->update(['is_active' => false]);
        return redirect()->route('ports.index')->with('success', 'Port archived successfully.');
    }

    // View archived ports
    public function archived()
    {
        $ports = Port::where('is_active', false)->get();
        return view('ports.archived', compact('ports'));
    }
}
