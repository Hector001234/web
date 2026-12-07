<?php
use Illuminate\Support\Facades\Route;
// Asegúrate de que el nombre coincida con el nombre del archivo en App/Http/Controllers
use App\Http\Controllers\ProductosController; 
use App\Http\Controllers\UsuarioController;

// Cambié ProductoController por ProductosController
Route::get('/producto/nuevo', [ProductosController::class, 'create'])->name('productos.create');
Route::post('/producto/guardar', [ProductosController::class, 'store'])->name('productos.store');

Route::get('/usuario/nuevo', [UsuarioController::class, 'create'])->name('usuarios.create');
Route::post('/usuario/guardar', [UsuarioController::class, 'store'])->name('usuarios.store');