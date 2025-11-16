<?php

namespace App\Http\Controllers;
// app/Http/Controllers/ConsultaController.php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ConsultaController extends Controller
{
    // 2. Recupera todos los pedidos asociados al usuario con ID 2. (Eloquent)
    public function pedidosUsuario2()
        {
            // CÓDIGO FINAL CORRECTO
            $pedidos = \App\Models\User::with('pedidos')->findOrFail(2)->pedidos;
            return response()->json($pedidos);
        }

    // 3. Obtén la información detallada de los pedidos, incluyendo el nombre y correo electrónico de los usuarios. (Query Builder - Join)
    public function infoPedidosConUsuario()
    {
        // Usando Query Builder: Se hace un JOIN para combinar datos de ambas tablas
        $pedidosConInfo = DB::table('pedidos')
            ->join('users', 'pedidos.id_usuario', '=', 'users.id')
            ->select('pedidos.*', 'users.nombre', 'users.correo')
            ->get();

        return response()->json($pedidosConInfo);
    }

    // 4. Recupera todos los pedidos cuyo total esté en el rango de $100 a $250. (Eloquent - whereBetween)
    public function pedidosPorRangoTotal()
    {
        // Usando Eloquent: Utiliza whereBetween para filtrar por un rango numérico
        $pedidos = Pedido::whereBetween('total', [100.00, 250.00])->get();

        return response()->json($pedidos);
    }

    // 5. Encuentra todos los usuarios cuyos nombres comiencen con la letra "R". (Query Builder - Like)
    public function usuariosQueEmpiezanConR()
    {
        // Usando Query Builder: Utiliza el operador LIKE con comodines (wildcards)
        $usuarios = DB::table('users')
            ->where('nombre', 'LIKE', 'R%')
            ->get();

        return response()->json($usuarios);
    }

    // 6. Calcula el total de registros en la tabla de pedidos para el usuario con ID 5. (Eloquent - Count)
    public function contarPedidosUsuario5()
    {
        // Usando Eloquent: Utiliza where para filtrar por el usuario y count para obtener la cuenta
        $conteo = Pedido::where('id_usuario', 5)->count();

        return response()->json(['total_pedidos_usuario_5' => $conteo]);
    }

    // 7. Recupera todos los pedidos junto con la información de los usuarios, ordenándolos de forma descendente según el total del pedido. (Eloquent - Eager Loading y orderBy)
    public function pedidosOrdenadosDesc()
    {
        // Usando Eloquent: with('usuario') evita N+1 y orderBy ordena los resultados
        $pedidosOrdenados = Pedido::with('usuario')
            ->orderBy('total', 'desc')
            ->get();

        return response()->json($pedidosOrdenados);
    }

    // 8. Obtén la suma total del campo "total" en la tabla de pedidos. (Query Builder - Aggregate Sum)
    public function sumaTotalPedidos()
    {
        // Usando Query Builder: Utiliza la función agregada sum()
        $sumaTotal = DB::table('pedidos')->sum('total');

        return response()->json(['suma_total_general' => $sumaTotal]);
    }

    public function pedidoMasEconomico()
    {
        $minTotal = Pedido::min('total');

        $pedidoMasEconomico = Pedido::with('usuario')
            ->where('total', $minTotal)
            ->first(); // Obtenemos el primero si hay varios con el mismo precio

        $resultado = [
            'producto' => $pedidoMasEconomico->producto,
            'total' => $pedidoMasEconomico->total,
            'usuario' => $pedidoMasEconomico->usuario->nombre,
            'correo_usuario' => $pedidoMasEconomico->usuario->correo,
        ];

        return response()->json($resultado);
    }

    public function pedidosAgrupadosPorUsuario()
    {
        $pedidosAgrupados = DB::table('pedidos')
            ->join('users', 'pedidos.id_usuario', '=', 'users.id')
            ->select(
                'users.id AS id_usuario',
                'users.nombre AS usuario',
                DB::raw('COUNT(pedidos.id) as total_pedidos'),
                DB::raw('SUM(pedidos.total) as total_gastado')
            )
            ->groupBy('users.id', 'users.nombre')
            ->get();

        return response()->json($pedidosAgrupados);

    }
}