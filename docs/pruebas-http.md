# Evidencia de pruebas HTTP

Solicitudes ejecutadas con el cliente HTTP de Node.js contra Laravel local, usando una base SQLite temporal con datos de demostración.

| Solicitud | Estado observado | Resultado verificado |
| --- | --- | --- |
| `GET /api/categorias` | 200 | Tres categorías de demostración. |
| `POST /api/videojuegos` | 422 | El precio negativo fue rechazado. |
| `POST /api/videojuegos` | 201 | Juego creado con dos unidades. |
| `PATCH /api/videojuegos/4` | 200 | Precio actualizado a $24.990. |
| `POST /api/pedidos` | 201 | Total de $24.990 calculado con el precio de la base. |
| `POST /api/pedidos` | 409 | Se rechazó la compra de dos unidades. |
| `GET /api/videojuegos/4` | 200 | Quedó una unidad tras la venta y el rechazo. |
| `DELETE /api/videojuegos/4` | 204 | Juego retirado del catálogo. |
| `GET /api/videojuegos/4` | 404 | El juego retirado dejó de aparecer. |
| `GET /api/pedidos/1` | 200 | El pedido conservó el nombre del juego retirado. |
| `GET /api/pedidos` | 200 | Solo se registró el pedido exitoso. |

Los casos automatizados se pueden volver a ejecutar con `php artisan test`.
