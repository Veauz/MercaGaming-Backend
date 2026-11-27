<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Videojuego;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['Acción', 'Far Cry 6', 49990, 10],
            ['Sandbox', 'Minecraft', 29990, 15],
            ['RPG', 'Elden Ring', 59990, 8],
        ] as [$categoria, $nombre, $precio, $stock]) {
            $categoria = Categoria::firstOrCreate(['nombre' => $categoria]);
            Videojuego::withTrashed()->firstOrCreate(
                ['nombre' => $nombre, 'categoria_id' => $categoria->id],
                ['precio' => $precio, 'stock' => $stock],
            );
        }
    }
}
