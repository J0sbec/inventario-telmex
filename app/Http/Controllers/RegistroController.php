<?php

namespace App\Http\Controllers;

use App\Models\Registro;
use App\Models\Marca;
use App\Models\Modelo;
use App\Models\Estado;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class RegistroController extends Controller
{
    public function index(Request $request)
    {
        if (!Session::has('usuario')) {
            return redirect()->route('login');
        }

        $query = Registro::with(['marca', 'modelo', 'estado', 'location']);

        if ($request->has('buscar') && !empty($request->buscar)) {
            $busqueda = $request->buscar;
            $query->where(function ($q) use ($busqueda) {
                $q->where('articulo', 'LIKE', "%$busqueda%")
                    ->orWhere('num_serie', 'LIKE', "%$busqueda%")
                    ->orWhereHas('marca', fn($q) => $q->where('nombre', 'LIKE', "%$busqueda%"))
                    ->orWhereHas('modelo', fn($q) => $q->where('nombre', 'LIKE', "%$busqueda%"))
                    ->orWhereHas('estado', fn($q) => $q->where('nombre', 'LIKE', "%$busqueda%"))
                    ->orWhereHas('location', fn($q) => $q->where('nombre', 'LIKE', "%$busqueda%"));
            });
        }

        $registros = $query->get();

        return view('registros.index', compact('registros'));
    }

    public function create()
    {
        if (!$this->esAdmin()) {
            return redirect()->back()->withErrors('No tienes permiso para realizar esta acción.');
        }

        $marcas = Marca::all();
        $modelos = Modelo::all();
        $estados = Estado::all();
        $locations = Location::all();

        return view('registros.create', compact('marcas', 'modelos', 'estados', 'locations'));
    }

    public function store(Request $request)
    {
        if (!$this->esAdmin()) {
            return redirect()->back()->withErrors('No tienes permiso para realizar esta acción.');
        }

        $validated = $request->validate([
            'articulo' => 'required|string|max:255',
            'id_marca' => 'required|exists:marcas,id',
            'id_modelo' => 'required|exists:modelos,id',
            'num_serie' => 'required|string|max:255',
            'id_estado' => 'required|exists:estados,id',
            'id_location' => 'required|exists:locations,id',
            'cantidad' => 'required|integer|min:1',
            'observaciones' => 'nullable|string',
        ]);

        Registro::create($validated);

        return redirect()->route('registros.index')->with('success', 'Registro creado correctamente.');
    }

    public function edit($id)
    {
        if (!$this->esAdmin()) {
            return redirect()->back()->withErrors('No tienes permiso para realizar esta acción.');
        }

        $registro = Registro::findOrFail($id);
        $marcas = Marca::all();
        $modelos = Modelo::all();
        $estados = Estado::all();
        $locations = Location::all();

        return view('registros.edit', compact('registro', 'marcas', 'modelos', 'estados', 'locations'));
    }

    public function update(Request $request, $id)
    {
        if (!$this->esAdmin()) {
            return redirect()->back()->withErrors('No tienes permiso para realizar esta acción.');
        }

        $validated = $request->validate([
            'articulo' => 'required|string|max:255',
            'id_marca' => 'required|exists:marcas,id',
            'id_modelo' => 'required|exists:modelos,id',
            'num_serie' => 'required|string|max:255',
            'id_estado' => 'required|exists:estados,id',
            'id_location' => 'required|exists:locations,id',
            'cantidad' => 'required|integer|min:1',
            'observaciones' => 'nullable|string',
        ]);

        $registro = Registro::findOrFail($id);
        $registro->update($validated);

        return redirect()->route('registros.index')->with('success', 'Registro actualizado correctamente.');
    }

    public function destroy($id)
    {
        if (!$this->esAdmin()) {
            return redirect()->back()->withErrors('No tienes permiso para realizar esta acción.');
        }

        $registro = Registro::findOrFail($id);
        $registro->delete();

        return redirect()->route('registros.index')->with('success', 'Registro eliminado correctamente.');
    }

    // Función para validar si el usuario tiene rol "Administrador"
    private function esAdmin(): bool
    {
        if (!Session::has('usuario')) {
            return false;
        }

        $usuario = Session::get('usuario');

        return isset($usuario['rol']) && $usuario['rol'] === 'Administrador';
    }
}
