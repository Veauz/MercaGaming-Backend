# Uso de inteligencia artificial

Se utilizó Codex para interpretar la pauta, preparar la implementación inicial, diseñar las pruebas y redactar la documentación. El estado de esta declaración corresponde a la primera versión generada con asistencia de IA.

| Parte | Participación estimada de IA en el borrador inicial | Apoyo |
| --- | --- | --- |
| Modelos y migraciones de la tienda | 100 % | Esquema, relaciones y restricciones |
| Rutas y controladores de la tienda | 100 % | CRUD, validaciones y transacción de pedidos |
| Pruebas de la tienda | 100 % | Casos de éxito, validación y reversión |
| Documentación del proyecto | 100 % | Instalación, ejemplos y registro de verificación |

La base de Laravel proviene del esqueleto oficial instalado con Composer. Los porcentajes anteriores describen el borrador de Codex y deben actualizarse si cambia la participación de los integrantes antes de entregar.

- **Trabajo del equipo.** El proyecto y su alcance parten de MercaGaming y de la pauta proporcionada. El equipo debe añadir aquí sus aportes concretos durante la revisión.
- **Problemas detectados.** La primera instalación detectó que PHP no tenía habilitada la extensión `fileinfo`. Se habilitó en el entorno de trabajo y se repitió la instalación.
- **Verificación.** Se prepararon pruebas con SQLite y una comprobación HTTP local. Los resultados se registran en la evidencia de pruebas.
- **Aprendizajes.** Cada integrante debe completar sus aprendizajes reales. Para preparar la defensa, conviene poder explicar las relaciones Eloquent, cómo compara el servidor el stock y qué revierte una transacción.
