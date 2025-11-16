<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pedido extends Model
{
    use HasFactory;
    
    
    public function usuario(): BelongsTo
    {
        // Usa la clave foránea 'id_usuario' que definimos en la tabla 'pedidos'
        return $this->belongsTo(User::class, 'id_usuario');
    }
}