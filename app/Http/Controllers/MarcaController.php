<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class MarcaController extends Controller
{
    public function index(Request $request)
    {
        if (!Session::has('usuario')) {
            return redirect()->route('login');
        }

        $query = Marca::query();

        if ($request->has('buscar') && !empty($request->buscar)) {
            $query->where('nombre', 'LIKE', "%{$request->buscar}%");
        }

        $marcas = $query->get();
        return view('marcas.index', compact('marcas'));
    }


    public function create()
    {
        if (!$this->esAdmin()) {
            return redirect()->back()->withErrors('No tienes permiso para realizar esta acción.');
        }

        return view('marcas.create');
    }

    public function store(Request $request)
    {
        if (!$this->esAdmin()) {
            return redirect()->back()->withErrors('No tienes permiso para realizar esta acción.');
        }

        $validate = $request->validate([
            'nombre' => 'required|string|max:255'
        ]);

        Marca::create($validate);

        return redirect()->route('marcas.index')->with('success', 'Marca registrada correctamente');
    }

    public function edit($id)
    {
        if (!$this->esAdmin()) {
            return redirect()->back()->withErrors('No tienes permiso para realizar esta acción.');
        }

        $marca = Marca::findOrFail($id);
        return view('marcas.edit', compact('marca'));
    }

    public function update(Request $request, $id)
    {
        if (!$this->esAdmin()) {
            return redirect()->back()->withErrors('No tienes permiso para realizar esta acción.');
        }

        $validate = $request->validate([
            'nombre' => 'required|string|max:255'
        ]);

        $marca = Marca::findOrFail($id);
        $marca->update($validate);

        return redirect()->route('marcas.index')->with('success', 'Marca actualizada correctamente');
    }

    public function destroy($id)
    {
        if (!$this->esAdmin()) {
            return redirect()->back()->withErrors('No tienes permiso para realizar esta acción.');
        }

        $marca = Marca::findOrFail($id);
        $marca->delete();

        return redirect()->route('marcas.index')->with('success', 'Marca eliminada correctamente');
    }

    // Validación de administrador
    private function esAdmin(): bool
    {
        if (!Session::has('usuario')) {
            return false;
        }

        $usuario = Session::get('usuario');
        return isset($usuario['rol']) && $usuario['rol'] === 'Administrador';
    }
}
