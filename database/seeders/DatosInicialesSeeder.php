<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatosInicialesSeeder extends Seeder
{
    public function run(): void
    {
        // 1. USUARIOS (Mínimo 5 registros)
        DB::table('users')->insert([
            // Usuario 1
            ['id' => 1, 'nombre' => 'Ana Torres', 'correo' => 'ana@mail.com', 'telefono' => '1111-1111', 'password' => Hash::make('password')],
            // Usuario 2 (CRUCIAL PARA LA CONSULTA)
            ['id' => 2, 'nombre' => 'Roberto Ríos', 'correo' => 'roberto@mail.com', 'telefono' => '2222-2222', 'password' => Hash::make('password')],
            // Usuario 3
            ['id' => 3, 'nombre' => 'Ricardo Díaz', 'correo' => 'ricardo@mail.com', 'telefono' => '3333-3333', 'password' => Hash::make('password')],
            // Usuario 4
            ['id' => 4, 'nombre' => 'Sofía Gómez', 'correo' => 'sofia@mail.com', 'telefono' => '4444-4444', 'password' => Hash::make('password')],
            // Usuario 5
            ['id' => 5, 'nombre' => 'Carlos Lima', 'correo' => 'carlos@mail.com', 'telefono' => '5555-5555', 'password' => Hash::make('password')],
        ]);

        // 2. PEDIDOS (Mínimo 5 registros)
        DB::table('pedidos')->insert([
            // Pedidos del Usuario 2 (para la primera consulta)
            ['producto' => 'Laptop Gamer', 'cantidad' => 1, 'total' => 1250.00, 'id_usuario' => 2], 
            ['producto' => 'Monitor 27"', 'cantidad' => 1, 'total' => 249.99, 'id_usuario' => 2], 
            
            // Pedidos de otros usuarios
            ['producto' => 'Teclado Mecánico', 'cantidad' => 2, 'total' => 199.99, 'id_usuario' => 1],
            ['producto' => 'Mouse inalámbrico', 'cantidad' => 1, 'total' => 45.00, 'id_usuario' => 3],
            ['producto' => 'Cable USB', 'cantidad' => 5, 'total' => 15.00, 'id_usuario' => 5], // Pedido muy económico
            ['producto' => 'Webcam HD', 'cantidad' => 1, 'total' => 75.00, 'id_usuario' => 5],
        ]);
    }
}