<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\Cargo;
use App\Models\Ship;
use App\Models\Port;
use Illuminate\Http\Request;

class ShipmentController extends Controller
{
    // View all active shipments
    public function index()
    {
        $shipments = Shipment::with(['cargo', 'ship', 'originPort', 'destinationPort'])
                             ->where('is_active', true)
                             ->get();
        return view('shipments.index', compact('shipments'));
    }

    // Show create form
    public function create()
    {
        $cargo = Cargo::where('is_active', true)->get();
        $ships = Ship::where('is_active', true)->get();
        $ports = Port::where('is_active', true)->get();
        return view('shipments.create', compact('cargo', 'ships', 'ports'));
    }

    // Store new shipment
    public function store(Request $request)
    {
        $request->validate([
            'cargo_id' => 'required|exists:cargo,id',
            'ship_id' => 'required|exists:ships,id',
            'origin_port_id' => 'required|exists:ports,id',
            'destination_port_id' => 'required|exists:ports,id|different:origin_port_id',
            'departure_date' => 'required|date',
            'arrival_estimate' => 'nullable|date|after_or_equal:departure_date',
        ]);

        Shipment::create($request->all());
        return redirect()->route('shipments.index')->with('success', 'Shipment created successfully.');
    }

    // Show edit form
    public function edit($id)
    {
        $shipment = Shipment::findOrFail($id);
        $cargo = Cargo::where('is_active', true)->get();
        $ships = Ship::where('is_active', true)->get();
        $ports = Port::where('is_active', true)->get();

        return view('shipments.edit', compact('shipment', 'cargo', 'ships', 'ports'));
    }

    // Update shipment
    public function update(Request $request, $id)
    {
        $shipment = Shipment::findOrFail($id);

        $request->validate([
            'cargo_id' => 'required|exists:cargo,id',
            'ship_id' => 'required|exists:ships,id',
            'origin_port_id' => 'required|exists:ports,id',
            'destination_port_id' => 'required|exists:ports,id|different:origin_port_id',
            'departure_date' => 'required|date',
            'arrival_estimate' => 'nullable|date|after_or_equal:departure_date',
            'status' => 'required|in:pending,in_transit,delivered,delayed,cancelled',
        ]);

        $shipment->update($request->all());
        return redirect()->route('shipments.index')->with('success', 'Shipment updated successfully.');
    }

    // Cancel (Deactivate) shipment
    public function destroy($id)
    {
        $shipment = Shipment::findOrFail($id);
        $shipment->update(['status' => 'cancelled', 'is_active' => false]);
        return redirect()->route('shipments.index')->with('success', 'Shipment cancelled successfully.');
    }
}
