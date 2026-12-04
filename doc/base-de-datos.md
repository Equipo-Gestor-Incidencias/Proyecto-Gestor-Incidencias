# Base de datos

El [diagrama entidad-relación](../README.md#diseño-de-la-base-de-datos) muestra el modelo de MySQL. La tabla `usuarios` guarda las cuentas y la tabla `incidencias` guarda los tickets. Una incidencia puede estar vinculada a un profesor por `id_profesor` y a un técnico por `id_tecnico`. Las dos columnas apuntan a `usuarios.id` y admiten valores vacíos.

| Archivo | Cuándo usarlo |
|---|---|
| [schema.sql](../app_prueba/database/schema.sql) | Para crear las tablas en una base vacía. |
| [001_add_admin_role.sql](../app_prueba/database/migrations/001_add_admin_role.sql) | Para habilitar el rol `admin` en una base anterior que ya contiene las tablas. |

## Actualizar una base existente

Selecciona la base del gestor en tu cliente MySQL y ejecuta la migración. El cambio añade `admin` a los valores que admite la columna `usuarios.rol`. Después, crea una cuenta de prueba con ese rol o asígnaselo a una cuenta destinada a esa función. Las cuentas siguen siendo locales a cada base de datos.
