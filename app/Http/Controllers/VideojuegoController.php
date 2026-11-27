<?php

namespace App\Http\Controllers;

use App\Models\Videojuego;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class VideojuegoController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $filtros = $request->validate(['categoria_id' => ['sometimes', 'integer', 'min:1']]);
        $juegos = Videojuego::with('categoria')->orderBy('id');

        if (isset($filtros['categoria_id'])) {
            $juegos->where('categoria_id', $filtros['categoria_id']);
        }

        return response()->json($juegos->paginate(20)->withQueryString());
    }

    public function store(Request $request): JsonResponse
    {
        $juego = Videojuego::create($this->validar($request));

        return response()->json($juego->load('categoria'), 201);
    }

    public function show(Videojuego $videojuego): JsonResponse
    {
        return response()->json($videojuego->load('categoria'));
    }

    public function update(Request $request, Videojuego $videojuego): JsonResponse
    {
        $videojuego->update($this->validar($request));

        return response()->json($videojuego->refresh()->load('categoria'));
    }

    public function destroy(Videojuego $videojuego): Response
    {
        $videojuego->delete();

        return response()->noContent();
    }

    private function validar(Request $request): array
    {
        $presencia = $request->isMethod('PATCH') ? 'sometimes' : 'required';

        return $request->validate([
            'categoria_id' => [$presencia, 'required', 'integer', 'exists:categorias,id'],
            'nombre' => [$presencia, 'required', 'string', 'max:150'],
            'descripcion' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'precio' => [$presencia, 'required', 'integer', 'between:1,100000000'],
            'stock' => [$presencia, 'required', 'integer', 'between:0,1000000'],
        ]);
    }
}
