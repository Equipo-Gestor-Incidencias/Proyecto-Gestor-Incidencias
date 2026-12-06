# Puesta en marcha local

1. Coloca el repositorio en la carpeta de proyectos de Laragon e inicia el servidor web y MySQL.
2. Para una instalación nueva, crea una base vacía llamada `db_prueba` e importa [schema.sql](../app_prueba/database/schema.sql) con tu cliente MySQL, por ejemplo HeidiSQL o phpMyAdmin.
3. Comprueba en [conexion_bd.php](../app_prueba/proceso/conexion_bd.php) que el servidor, el nombre de la base y el usuario de MySQL coinciden con tu entorno local.
4. Abre `app_prueba/vista/index.php` desde la URL local del proyecto. Si Laragon sirve la carpeta `app_prueba` directamente, la ruta desde la raíz será `vista/index.php`.

El esquema crea las tablas vacías. Para iniciar sesión, la tabla `usuarios` necesita una cuenta con un rol válido y una contraseña almacenada como hash generado con `password_hash()`. Cada equipo puede preparar sus propias cuentas de prueba.

Si ya tienes una base creada antes de añadir el rol administrador, consulta la [migración](base-de-datos/base-de-datos.md#actualizar-una-base-existente).
