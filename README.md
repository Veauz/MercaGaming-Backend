# MercaGaming Backend

API REST académica para catálogo de videojuegos, inventario y pedidos. Proyecto independiente del frontend React de la Evaluación 1.

## Requisitos e instalación

PHP 8.4 o superior, Composer 2 y las extensiones requeridas por Laravel, incluyendo PDO y PDO SQLite. Desde la raíz del proyecto:

```sh
composer install
php -r "file_exists('.env') || copy('.env.example', '.env');"
php artisan key:generate
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate --seed
php artisan serve
```

La API local escucha en `http://127.0.0.1:8000/api`. El seeder crea tres categorías y tres videojuegos de demostración. Usa `Content-Type: application/json` en las solicitudes con cuerpo. Las rutas de API devuelven JSON, incluidos los errores de validación.

## Modelo de datos

- **Categoria** tiene muchos **Videojuego**. Cada juego tiene una categoría, un precio entero en CLP y unidades de stock.
- **Pedido** tiene muchos **DetallePedido**. Cada detalle pertenece a un pedido y referencia un juego. Guarda cantidad, nombre y precio al momento de la venta.
- El borrado lógico de videojuegos conserva el historial de los pedidos. Un juego borrado sale del catálogo y deja de estar disponible para comprar.

## Endpoints

| Método | Ruta | Operación | Éxito |
| --- | --- | --- | --- |
| GET | `/api/categorias` | Listar categorías y obtener sus identificadores | 200 |
| GET | `/api/videojuegos` | Listar juegos paginados. Admite `?categoria_id=1` | 200 |
| GET | `/api/videojuegos/{id}` | Consultar un juego | 200 |
| POST | `/api/videojuegos` | Crear un juego | 201 |
| PUT | `/api/videojuegos/{id}` | Actualizar nombre, categoría, precio y stock | 200 |
| PATCH | `/api/videojuegos/{id}` | Actualizar campos concretos | 200 |
| DELETE | `/api/videojuegos/{id}` | Retirar un juego del catálogo | 204 |
| GET | `/api/pedidos` | Listar pedidos paginados con sus detalles | 200 |
| GET | `/api/pedidos/{id}` | Consultar un pedido | 200 |
| POST | `/api/pedidos` | Registrar un pedido y descontar stock | 201 |

Ejemplo para `POST /api/videojuegos`. Sustituye `categoria_id` por una categoría existente.

```json
{"categoria_id": 1, "nombre": "Juego de prueba", "descripcion": "Edición estándar", "precio": 19990, "stock": 2}
```

Ejemplo para `POST /api/pedidos`. Sustituye `videojuego_id` por el ID del juego.

```json
{"cliente": "Cliente de prueba", "items": [{"videojuego_id": 1, "cantidad": 1}]}
```

Laravel devuelve `422` si el cuerpo es inválido y `404` al consultar un recurso inexistente. Un pedido devuelve `409` si algún juego ya no está disponible o si la cantidad supera su stock. El servidor calcula el total con los precios guardados. Usa un descuento de stock condicionado por la cantidad disponible y una transacción que revierte todo el pedido si cualquier línea falla.

## Pruebas

Ejecuta `php artisan test`. Las pruebas usan SQLite en memoria y cubren CRUD, validaciones, historial, cálculo del total y reversión completa de un pedido. La evidencia de las solicitudes HTTP se incluye en [docs/pruebas-http.md](docs/pruebas-http.md).

La aplicación está pensada para demostración local. Sus endpoints de escritura e historial requerirían autenticación y autorización antes de una publicación.
