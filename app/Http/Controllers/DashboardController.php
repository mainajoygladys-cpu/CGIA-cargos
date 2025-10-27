<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Cargo;
use App\Models\Ship;
use App\Models\Crew;
use App\Models\Port;
use App\Models\Shipment;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'shipCount' => Ship::count(),
            'crewCount' => Crew::count(),
            'portCount' => Port::count(),
            'cargoCount' => Cargo::count(),
            'shipmentCount' => Shipment::count(),
            'clientCount' => Client::count(),
        ]);
    }

    public function stats()
    {
        return response()->json([
            'ships' => Ship::count(),
            'crew' => Crew::count(),
            'ports' => Port::count(),
            'cargo' => Cargo::count(),
            'shipments' => Shipment::count(),
            'clients' => Client::count(),
        ]);
    }
}


