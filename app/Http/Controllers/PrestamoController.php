<?php

namespace App\Http\Controllers;

use App\Models\Registro;
use App\Models\Prestamo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class PrestamoController extends Controller
{
    public function index(Request $request)
    {
        $query = Prestamo::with('articulo')->orderBy('created_at', 'desc');

        if ($request->has('buscar') && !empty($request->buscar)) {
            $query->where('persona_a_prestar', 'LIKE', "%{$request->buscar}%")
                ->orWhereHas('articulo', fn($q) => $q->where('articulo', 'LIKE', "%{$request->buscar}%"));
        }

        $prestamos = $query->get();
        return view('prestamos.index', compact('prestamos'));
    }


    public function devolver($id)
    {
        if (!$this->esAdmin()) {
            return redirect()->back()->withErrors('No tienes permiso para realizar esta acción.');
        }

        $prestamo = Prestamo::findOrFail($id);
        $prestamo->fecha_devolucion = now();
        $prestamo->save();

        $registro = $prestamo->articulo;
        $textoAEliminar = ', Se prestó a ' . $prestamo->persona_a_prestar;

        if (str_contains($registro->observaciones, $textoAEliminar)) {
            $registro->observaciones = str_replace($textoAEliminar, '', $registro->observaciones);
            $registro->save();
        }

        return redirect()->route('prestamos.index')->with('success', 'Artículo devuelto correctamente.');
    }

    public function create()
    {
        if (!$this->esAdmin()) {
            return redirect()->back()->withErrors('No tienes permiso para realizar esta acción.');
        }

        $articulos = Registro::whereDoesntHave('prestamos', function ($query) {
            $query->whereNull('fecha_devolucion');
        })->get();

        return view('prestamos.create', compact('articulos'));
    }

    public function store(Request $request)
    {
        if (!$this->esAdmin()) {
            return redirect()->back()->withErrors('No tienes permiso para realizar esta acción.');
        }

        $request->validate([
            'id_articulo' => 'required|exists:registros,id',
            'persona_a_prestar' => 'required|string|max:255',
        ]);

        $prestado = Prestamo::where('id_articulo', $request->id_articulo)
            ->whereNull('fecha_devolucion')
            ->exists();

        if ($prestado) {
            return redirect()->back()->withErrors('Este artículo ya se encuentra prestado.');
        }

        Prestamo::create([
            'id_articulo' => $request->id_articulo,
            'persona_a_prestar' => $request->persona_a_prestar,
        ]);

        $registro = Registro::find($request->id_articulo);
        $registro->observaciones .= ', Se prestó a ' . $request->persona_a_prestar;
        $registro->save();

        return redirect()->route('prestamos.index')->with('success', 'Préstamo registrado exitosamente.');
    }

    public function destroy($id)
    {
        if (!$this->esAdmin()) {
            return redirect()->back()->withErrors('No tienes permiso para realizar esta acción.');
        }

        $prestamo = Prestamo::findOrFail($id);

        if (is_null($prestamo->fecha_devolucion)) {
            return redirect()->route('prestamos.index')->withErrors('Solo puedes eliminar préstamos que ya fueron devueltos.');
        }

        $registro = $prestamo->articulo;
        $texto = ', Se prestó a ' . $prestamo->persona_a_prestar;

        if (str_contains($registro->observaciones, $texto)) {
            $registro->observaciones = str_replace($texto, '', $registro->observaciones);
            $registro->save();
        }

        $prestamo->delete();

        return redirect()->route('prestamos.index')->with('success', 'Préstamo eliminado correctamente.');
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
