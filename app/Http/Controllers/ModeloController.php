<?php

namespace App\Http\Controllers;

use App\Models\Modelo;
use App\Models\Marca;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ModeloController extends Controller
{
    public function index(Request $request)
    {
        if (!Session::has('usuario')) {
            return redirect()->route('login');
        }

        $query = Modelo::query();

        if ($request->has('buscar') && !empty($request->buscar)) {
            $query->where('nombre', 'LIKE', "%{$request->buscar}%");
        }

        $modelos = $query->get();
        return view('modelos.index', compact('modelos'));
    }


    public function create()
    {
        if (!$this->esAdmin()) {
            return redirect()->back()->withErrors('No tienes permiso para realizar esta acción.');
        }

        return view('modelos.create');
    }

    public function store(Request $request)
    {
        if (!$this->esAdmin()) {
            return redirect()->back()->withErrors('No tienes permiso para realizar esta acción.');
        }

        $validated = $request->validate([
            'nombre' => 'required|string|max:255'
        ]);

        Modelo::create($validated);

        return redirect()->route('modelos.index')->with('success', 'Modelo registrado correctamente');
    }

    public function edit($id)
    {
        if (!$this->esAdmin()) {
            return redirect()->back()->withErrors('No tienes permiso para realizar esta acción.');
        }

        $modelo = Modelo::findOrFail($id);

        return view('modelos.edit', compact('modelo'));
    }

    public function update(Request $request, $id)
    {
        if (!$this->esAdmin()) {
            return redirect()->back()->withErrors('No tienes permiso para realizar esta acción.');
        }

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
        ]);

        $modelo = Modelo::findOrFail($id);
        $modelo->update($validated);

        return redirect()->route('modelos.index')->with('success', 'Modelo actualizado correctamente');
    }

    public function destroy($id)
    {
        if (!$this->esAdmin()) {
            return redirect()->back()->withErrors('No tienes permiso para realizar esta acción.');
        }

        $modelo = Modelo::findOrFail($id);
        $modelo->delete();

        return redirect()->route('modelos.index')->with('success', 'Modelo eliminado correctamente');
    }

    // Verifica si el usuario tiene rol "Administrador"
    private function esAdmin(): bool
    {
        if (!Session::has('usuario')) {
            return false;
        }

        $usuario = Session::get('usuario');
        return isset($usuario['rol']) && $usuario['rol'] === 'Administrador';
    }
}
