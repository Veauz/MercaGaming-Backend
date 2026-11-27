<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Videojuego;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TiendaApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_crud_de_videojuegos_y_validaciones(): void
    {
        $categoria = Categoria::create(['nombre' => 'Aventura']);
        $datos = ['categoria_id' => $categoria->id, 'nombre' => 'Juego de prueba', 'precio' => 19990, 'stock' => 2];

        $this->getJson('/api/categorias')->assertOk()->assertJsonPath('0.id', $categoria->id);
        $this->postJson('/api/videojuegos', [...$datos, 'precio' => -1])
            ->assertUnprocessable()->assertJsonValidationErrors('precio');
        $id = $this->postJson('/api/videojuegos', $datos)->assertCreated()->json('id');

        $this->getJson('/api/videojuegos?categoria_id='.$categoria->id)
            ->assertOk()->assertJsonPath('data.0.id', $id);
        $this->getJson('/api/videojuegos/'.$id)->assertOk()->assertJsonPath('categoria.nombre', 'Aventura');
        $this->putJson('/api/videojuegos/'.$id, [...$datos, 'stock' => 4])
            ->assertOk()->assertJsonPath('stock', 4);
        $this->patchJson('/api/videojuegos/'.$id, ['precio' => 24990])
            ->assertOk()->assertJsonPath('stock', 4)->assertJsonPath('precio', 24990);
        $this->deleteJson('/api/videojuegos/'.$id)->assertNoContent();
        $this->getJson('/api/videojuegos/'.$id)->assertNotFound();
    }

    public function test_un_pedido_calcula_el_total_y_descuenta_stock(): void
    {
        $juego = $this->crearJuego(3);
        $datos = ['cliente' => 'Cliente de prueba', 'items' => [['videojuego_id' => $juego->id, 'cantidad' => 2]]];
        $respuesta = $this->postJson('/api/pedidos', [...$datos, 'total' => 1])
            ->assertCreated()->assertJsonPath('total', 39980);
        $id = $respuesta->json('id');

        $this->assertSame(1, $juego->refresh()->stock);
        $this->getJson('/api/pedidos/'.$id)->assertOk()->assertJsonPath('detalles.0.precio_unitario', 19990);
        $this->deleteJson('/api/videojuegos/'.$juego->id)->assertNoContent();
        $this->getJson('/api/pedidos')->assertOk()->assertJsonPath('data.0.detalles.0.nombre_videojuego', 'Juego de prueba');
    }

    public function test_si_falta_stock_se_revierte_el_pedido_completo(): void
    {
        $disponible = $this->crearJuego(3);
        $agotado = $this->crearJuego(0);
        $datos = ['cliente' => 'Cliente de prueba', 'items' => [
            ['videojuego_id' => $disponible->id, 'cantidad' => 1],
            ['videojuego_id' => $agotado->id, 'cantidad' => 1],
        ]];

        $this->postJson('/api/pedidos', $datos)->assertConflict();
        $this->assertSame(3, $disponible->refresh()->stock);
        $this->assertDatabaseCount('pedidos', 0);
        $this->assertDatabaseCount('detalles_pedido', 0);

        $datos['items'][0]['cantidad'] = 0;
        $this->postJson('/api/pedidos', $datos)
            ->assertUnprocessable()->assertJsonValidationErrors('items.0.cantidad');
    }

    private function crearJuego(int $stock): Videojuego
    {
        $categoria = Categoria::firstOrCreate(['nombre' => 'Aventura']);

        return $categoria->videojuegos()->create(['nombre' => 'Juego de prueba', 'precio' => 19990, 'stock' => $stock]);
    }
}
