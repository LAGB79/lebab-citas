<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    
    public function index()
    {
        return response()->json(Service::all(), 200);
    }

   
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'duration_minutes' => 'required|integer',
        ]);

        $service = Service::create($request->all());
        return response()->json($service, 201);
    }

    
    public function show(Service $service)
    {
        return response()->json($service, 200);
    }


    public function update(Request $request, Service $service)
    {
        $service->update($request->all());
        return response()->json($service, 200);
    }


    public function destroy(Service $service)
    {
        $service->delete();
        return response()->json(['message' => 'Servicio eliminado correctamente'], 200);
    }
}