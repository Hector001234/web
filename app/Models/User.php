<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // 1. Apuntar a la tabla de la migración
    protected $table = 'clientes';

    // 2. Definir los campos que se pueden llenar (según tu migración)
    protected $fillable = [
        'nombre',
        'apaterno',
        'amaterno',
        'edad',
        'correo',
        'telefono',
    ];

    // Si no vas a usar contraseñas para "clientes", puedes comentar o quitar lo referente a password
    protected $hidden = [
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
        ];
    }
}