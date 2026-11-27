<?php

use App\Http\Controllers\PedidoController;
use App\Http\Controllers\VideojuegoController;
use App\Models\Categoria;
use Illuminate\Support\Facades\Route;

Route::get('categorias', fn () => Categoria::orderBy('nombre')->get());
Route::apiResource('videojuegos', VideojuegoController::class)->parameters(['videojuegos' => 'videojuego']);
Route::apiResource('pedidos', PedidoController::class)->only(['index', 'show', 'store'])->parameters(['pedidos' => 'pedido']);
