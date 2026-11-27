<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Videojuego extends Model
{
    use SoftDeletes;

    protected $table = 'videojuegos';

    protected $fillable = ['categoria_id', 'nombre', 'descripcion', 'precio', 'stock'];

    protected function casts(): array
    {
        return ['precio' => 'integer', 'stock' => 'integer'];
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }
}
