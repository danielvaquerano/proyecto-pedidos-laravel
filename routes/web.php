<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConsultaController; 

// Rutas para las consultas de la actividad
Route::get('/consultas/pedidos-usuario-2', [ConsultaController::class, 'pedidosUsuario2']);
Route::get('/consultas/info-pedidos-con-usuario', [ConsultaController::class, 'infoPedidosConUsuario']);
Route::get('/consultas/pedidos-rango-total', [ConsultaController::class, 'pedidosPorRangoTotal']);
Route::get('/consultas/usuarios-empiezan-r', [ConsultaController::class, 'usuariosQueEmpiezanConR']);
Route::get('/consultas/contar-pedidos-usuario-5', [ConsultaController::class, 'contarPedidosUsuario5']);
Route::get('/consultas/pedidos-ordenados-desc', [ConsultaController::class, 'pedidosOrdenadosDesc']);
Route::get('/consultas/suma-total-pedidos', [ConsultaController::class, 'sumaTotalPedidos']);
Route::get('/consultas/pedido-mas-economico', [ConsultaController::class, 'pedidoMasEconomico']);
Route::get('/consultas/pedidos-agrupados-por-usuario', [ConsultaController::class, 'pedidosAgrupadosPorUsuario']);