<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Direction;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::with('direction.entite')->get();
        return view('services.index', compact('services'));
    }

    public function create()
    {
        $directions = Direction::all();
        return view('services.create', compact('directions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'direction_id' => 'required|exists:directions,id',
            'nom' => 'required|string',
            'chef_service_nom' => 'nullable|string',
            'chef_service_email' => 'nullable|email', // Utilisé pour les alertes [cite: 2026-02-09]
            'chef_service_telephone' => 'nullable|string',
            'bureau_nom' => 'nullable|string',
            'etage' => 'nullable|string',
        ]);

        Service::create($data);
        return redirect()->route('services.index')->with('success', 'Service créé.');
    }

    public function edit(Service $service)
    {
        $directions = Direction::all();
        return view('services.edit', compact('service', 'directions'));
    }

    public function update(Request $request, Service $service)
    {
        $data = $request->validate([
            'direction_id' => 'required',
            'nom' => 'required',
            'chef_service_email' => 'nullable|email'
        ]);
        $service->update($data);
        return redirect()->route('services.index')->with('success', 'Service mis à jour.');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('services.index')->with('success', 'Service supprimé.');
    }
}