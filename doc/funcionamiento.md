# Funcionamiento del gestor

El formulario de inicio de sesión está en `vista/index.php`. Envía el correo y la contraseña a `proceso/login_proceso.php`, que consulta MySQL y verifica la contraseña. Si es válida, guarda el ID y el rol en la sesión y abre el panel correspondiente. Las credenciales incorrectas devuelven al formulario.

| Rol | Acciones disponibles |
|---|---|
| Profesor | Puede crear incidencias y consultar sus incidencias activas. |
| Técnico | Puede consultar incidencias, cambiar su estado y quedar asignado como técnico al actualizarla. También puede abrir incidencias desde su panel. |
| Administrador | Puede acceder a su panel, que muestra el nombre de la cuenta y permite cerrar sesión. |

Una incidencia creada desde el formulario empieza como `abierta`. El técnico puede seleccionar `abierta`, `en_proceso` o `resuelta`. La actualización guarda el estado y el ID del técnico en la misma fila.

Algunas funciones mencionadas en la descripción general, como el archivo de incidencias, los comentarios y la gestión de usuarios desde el panel, quedan fuera del flujo documentado en esta versión.
