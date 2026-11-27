<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetallePedido extends Model
{
    protected $table = 'detalles_pedido';

    protected $fillable = ['videojuego_id', 'nombre_videojuego', 'cantidad', 'precio_unitario'];

    protected function casts(): array
    {
        return ['cantidad' => 'integer', 'precio_unitario' => 'integer'];
    }

    public function pedido(): BelongsTo
    {
        return $this->belongsTo(Pedido::class);
    }

    public function videojuego(): BelongsTo
    {
        return $this->belongsTo(Videojuego::class)->withTrashed();
    }
}
