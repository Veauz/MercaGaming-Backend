# Vista previa del backend en Vercel

Vincula el repositorio independiente del backend a un proyecto de Vercel con el preset **Other**. La función usa PHP 8.4 mediante el runtime comunitario.

Conecta una base PostgreSQL persistente a ese proyecto. Define `DB_URL`, `DATABASE_URL` o `POSTGRES_URL` con su cadena de conexión, `APP_KEY` con una clave generada mediante `php artisan key:generate --show` y `MERCAGAMING_DEMO_TOKEN` con un valor aleatorio de al menos 32 caracteres. Configura las variables como secretos en el entorno de Vercel donde harás la demo.

Desde un entorno con PHP y PDO PostgreSQL, aplica las migraciones usando la misma conexión como `DB_URL` y `DB_CONNECTION=pgsql`. Ejecuta `php artisan migrate --seed --force` para dejar las categorías y el catálogo inicial. A continuación despliega el proyecto de prueba y comprueba `GET /api/videojuegos`.

El catálogo se puede consultar sin autenticación. Para crear, actualizar o eliminar juegos, y para registrar o consultar pedidos, envía la clave de prueba en el encabezado `Authorization: Bearer <clave>`. Esta clave es para la demo del backend y no representa cuentas de compradores.
