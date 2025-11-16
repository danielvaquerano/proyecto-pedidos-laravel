<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany; // Importación necesaria para la relación

class User extends Authenticatable // Heredamos de Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Los atributos que son asignables en masa.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nombre', // Cambiado de 'name' a 'nombre' según tu migración
        'correo', // Agregado 'correo'
        'telefono', // Agregado 'telefono'
        'password',
    ];

    /**
     * Los atributos que deben ser ocultados para la serialización.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Obtiene los atributos que deben ser convertidos.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // =======================================================
    // MÉTODO DE RELACIÓN PARA LA ACTIVIDAD
    // =======================================================

    /**
     * Define la relación: Un usuario tiene muchos pedidos.
     */
    public function pedidos(): HasMany
    {
        // Usa la clave foránea 'id_usuario' que definimos en la tabla 'pedidos'
        return $this->hasMany(Pedido::class, 'id_usuario');
    }
}

