<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // Opcional pero recomendado
use Illuminate\Database\Eloquent\Model;

class Productos extends Model
{
    use HasFactory;

    // Esto permite que el controlador guarde estos campos en la BD
    protected $fillable = [
        'nombre', 
        'precio'
    ];
}