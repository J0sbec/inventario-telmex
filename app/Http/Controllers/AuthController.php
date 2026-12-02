<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
{
    $request->validate([
        'nombre' => 'required',
        'password' => 'required',
    ]);

    $usuario = Usuario::where('nombre', $request->nombre)->with('rol')->first();

    if ($usuario && Hash::check($request->password, $usuario->password)) {
        // Guardar solo datos necesarios
        Session::put('usuario', [
            'id' => $usuario->id,
            'nombre' => $usuario->nombre,
            'rol' => $usuario->rol->nombre,
        ]);

        return redirect()->route('index')->with('success', 'Sesión iniciada correctamente.');
    } else {
        return back()->withErrors(['error' => 'Credenciales inválidas']);
    }
}


    public function logout()
    {
        Session::forget('usuario');
        return redirect()->route('login')->with('success', 'Sesión cerrada correctamente.');
    }
}
