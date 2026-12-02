<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Rol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class UsuarioController extends Controller
{
    // Mostrar lista de usuarios (requiere sesión)
    public function index(Request $request)
    {
        if (!Session::has('usuario')) {
            return redirect()->route('login');
        }

        $query = Usuario::with('rol');

        if ($request->has('buscar') && !empty($request->buscar)) {
            $busqueda = $request->buscar;
            $query->where('nombre', 'LIKE', "%$busqueda%")
                ->orWhereHas('rol', fn($q) => $q->where('nombre', 'LIKE', "%$busqueda%"));
        }

        $usuarios = $query->get();
        return view('usuarios.index', compact('usuarios'));
    }


    // Mostrar formulario para crear usuario (solo Administrador)
    public function create()
    {
        if (!$this->esAdmin()) {
            return redirect()->back()->withErrors('No tienes permiso para realizar esta acción.');
        }

        $rols = Rol::all();
        return view('usuarios.create', compact('rols'));
    }

    // Guardar nuevo usuario (solo Administrador)
    public function store(Request $request)
    {
        if (!$this->esAdmin()) {
            return redirect()->back()->withErrors('No tienes permiso para realizar esta acción.');
        }

        $request->validate([
            'nombre' => 'required|string|max:255',
            'password' => 'required|string|min:4',
            'id_rol' => 'required|exists:rols,id',
        ]);

        Usuario::create([
            'nombre' => $request->nombre,
            'password' => Hash::make($request->password),
            'id_rol' => $request->id_rol,
        ]);

        return redirect()->route('usuarios.index')->with('success', 'Usuario creado exitosamente.');
    }

    // Mostrar formulario de edición (solo Administrador)
    public function edit($id)
    {
        if (!$this->esAdmin()) {
            return redirect()->back()->withErrors('No tienes permiso para realizar esta acción.');
        }

        $usuario = Usuario::findOrFail($id);
        $rols = Rol::all();
        return view('usuarios.edit', compact('usuario', 'rols'));
    }

    // Actualizar usuario (solo Administrador)
    public function update(Request $request, $id)
    {
        if (!$this->esAdmin()) {
            return redirect()->back()->withErrors('No tienes permiso para realizar esta acción.');
        }

        $request->validate([
            'nombre' => 'required|string|max:255',
            'id_rol' => 'required|exists:rols,id',
        ]);

        $usuario = Usuario::findOrFail($id);
        $usuario->nombre = $request->nombre;
        $usuario->id_rol = $request->id_rol;

        // Solo cambiar la contraseña si se proporciona
        if (!empty($request->password)) {
            $usuario->password = Hash::make($request->password);
        }

        $usuario->save();

        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado correctamente.');
    }

    // Eliminar usuario (solo Administrador)
    public function destroy($id)
    {
        if (!$this->esAdmin()) {
            return redirect()->back()->withErrors('No tienes permiso para realizar esta acción.');
        }

        $usuario = Usuario::findOrFail($id);
        $usuario->delete();

        return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado correctamente.');
    }

    // Función de ayuda para verificar si el usuario es Administrador
    private function esAdmin(): bool
    {
        if (!Session::has('usuario')) {
            return false;
        }

        $usuario = Session::get('usuario');

        return isset($usuario['rol']) && $usuario['rol'] === 'Administrador';
    }
}
