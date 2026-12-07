<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function create()
    {
        return view('registro_usuario');
    }

    public function store(Request $request)
    {
        // Validación de los datos de la migración
        $validated = $request->validate([
            'nombre'   => 'required|string|max:255',
            'apaterno' => 'required|string|max:255',
            'amaterno' => 'required|string|max:255',
            'edad'     => 'required|integer|min:1',
            'correo'   => 'required|email|unique:clientes,correo',
            'telefono' => 'required|string|max:20',
        ]);

        // Guardar en la tabla clientes
        User::create($validated);

        return back()->with('success', '¡Cliente registrado con éxito!');
    }
}