<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class LocationController extends Controller
{
    public function index(Request $request)
{
    if (!Session::has('usuario')) {
        return redirect()->route('login');
    }

    $query = Location::query();

    if ($request->has('buscar') && !empty($request->buscar)) {
        $query->where('nombre', 'LIKE', "%{$request->buscar}%")
              ->orWhere('piso', 'LIKE', "%{$request->buscar}%");
    }

    $locations = $query->get();
    return view('locations.index', compact('locations'));
}


    public function create()
    {
        if (!$this->esAdmin()) {
            return redirect()->back()->withErrors('No tienes permiso para realizar esta acción.');
        }

        return view('locations.create');
    }

    public function store(Request $request)
    {
        if (!$this->esAdmin()) {
            return redirect()->back()->withErrors('No tienes permiso para realizar esta acción.');
        }

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'piso' => 'required|string|max:2'
        ]);

        Location::create($validated);

        return redirect()->route('locations.index')->with('success', 'Ubicación creada correctamente');
    }

    public function edit($id)
    {
        if (!$this->esAdmin()) {
            return redirect()->back()->withErrors('No tienes permiso para realizar esta acción.');
        }

        $location = Location::findOrFail($id);
        return view('locations.edit', compact('location'));
    }

    public function update(Request $request, $id)
    {
        if (!$this->esAdmin()) {
            return redirect()->back()->withErrors('No tienes permiso para realizar esta acción.');
        }

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'piso' => 'required|string|max:2'
        ]);

        $location = Location::findOrFail($id);
        $location->update($validated);

        return redirect()->route('locations.index')->with('success', 'Ubicación actualizada correctamente');
    }

    public function destroy($id)
    {
        if (!$this->esAdmin()) {
            return redirect()->back()->withErrors('No tienes permiso para realizar esta acción.');
        }

        $location = Location::findOrFail($id);
        $location->delete();

        return redirect()->route('locations.index')->with('success', 'Ubicación eliminada correctamente');
    }

    private function esAdmin(): bool
    {
        if (!Session::has('usuario')) {
            return false;
        }

        $usuario = Session::get('usuario');
        return isset($usuario['rol']) && $usuario['rol'] === 'Administrador';
    }
}
