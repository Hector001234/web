<?php

namespace App\Http\Controllers;

use App\Models\Productos; // Asegúrate de que el modelo se llame Productos o Producto
use Illuminate\Http\Request;

class ProductosController extends Controller
{
    /**
     * Muestra el formulario de registro.
     */
    public function create()
    {
        // Retornamos la vista que creamos anteriormente
        return view('registro_producto');
    }

    /**
     * Guarda el producto en la base de datos.
     */
    public function store(Request $request)
    {
        // 1. Validamos los datos que vienen del formulario
        $request->validate([
            'nombre' => 'required|string|max:255',
            'precio' => 'required|numeric',
        ]);

        // 2. Creamos el registro en la base de datos
        // Importante: Debes tener $fillable en tu Modelo
        Productos::create([
            'nombre' => $request->nombre,
            'precio' => $request->precio,
        ]);

        // 3. Redireccionamos con un mensaje
        return redirect()->route('productos.create')->with('success', 'Producto registrado!');
    }

}