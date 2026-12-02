<?php

use App\Http\Controllers\LocationController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\ModeloController;
use App\Http\Controllers\RegistroController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PrestamoController;

Route::get('/', function () {
    if (!Session::has('usuario')) {
        return redirect()->route('login');
    }
    return view('index');
})->name('index');


Route::resource('registros', RegistroController::class);
Route::resource('modelos', ModeloController::class);
Route::resource('marcas', MarcaController::class);
Route::resource('locations', LocationController::class);
Route::resource('usuarios', UsuarioController::class);

Route::resource('prestamos', PrestamoController::class);
Route::patch('/prestamos/{id}/devolver', [PrestamoController::class, 'devolver'])->name('prestamos.devolver');
Route::delete('/prestamos/{id}', [PrestamoController::class, 'destroy'])->name('prestamos.destroy');




Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
