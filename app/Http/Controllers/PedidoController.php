<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Videojuego;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

class PedidoController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Pedido::with('detalles')->latest('id')->paginate(20));
    }

    public function show(Pedido $pedido): JsonResponse
    {
        return response()->json($pedido->load('detalles'));
    }

    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'cliente' => ['required', 'string', 'max:120'],
            'items' => ['required', 'array', 'list', 'min:1', 'max:50'],
            'items.*' => ['required', 'array:videojuego_id,cantidad'],
            'items.*.videojuego_id' => ['required', 'integer', 'min:1', 'distinct'],
            'items.*.cantidad' => ['required', 'integer', 'between:1,1000'],
        ]);

        $pedido = DB::transaction(function () use ($datos) {
            $pedido = Pedido::create(['cliente' => $datos['cliente'], 'total' => 0]);
            $total = 0;

            // Un orden estable reduce esperas cruzadas si dos pedidos incluyen los mismos juegos.
            foreach (collect($datos['items'])->sortBy('videojuego_id') as $item) {
                $id = (int) $item['videojuego_id'];
                $cantidad = (int) $item['cantidad'];

                // La condición forma parte de la escritura y evita descontar por debajo de cero.
                $actualizados = Videojuego::whereKey($id)->where('stock', '>=', $cantidad)->decrement('stock', $cantidad);

                if ($actualizados === 0) {
                    throw new ConflictHttpException("El videojuego {$id} no está disponible en la cantidad solicitada.");
                }

                $juego = Videojuego::findOrFail($id);
                $pedido->detalles()->create([
                    'videojuego_id' => $id,
                    'nombre_videojuego' => $juego->nombre,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $juego->precio,
                ]);
                $total += $juego->precio * $cantidad;
            }

            $pedido->update(['total' => $total]);

            return $pedido->load('detalles');
        }, 3);

        return response()->json($pedido, 201);
    }
}
