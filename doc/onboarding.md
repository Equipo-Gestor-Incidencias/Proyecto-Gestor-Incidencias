# Primeros pasos con TicketDesk

TicketDesk es un gestor de incidencias informáticas para un instituto. Si una profesora detecta una avería y el técnico está ocupado, puede dejar un aviso guardado para que el equipo técnico lo consulte desde su panel.

## Estado del proyecto

**La primera versión está en desarrollo.** El gestor ya permite recorrer el flujo básico. Los bocetos y el nuevo esquema de datos describen el resultado que queremos alcanzar.

| Área | Qué hay hoy | Qué falta para cerrar la V1 |
|---|---|---|
| Inicio de sesión | Profesor, técnico y administrador acceden a sus paneles. | Preparar y probar el flujo con cuatro cuentas de profesor, dos de técnico y una de administrador. |
| Profesorado | Puede crear incidencias y consultar sus avisos activos. En la copia local, el formulario ya muestra el campo obligatorio «Aula o ubicación». | Guardar la ubicación en MySQL y mostrarla en el panel técnico. Permitir consultar los avisos activos al abrir el formulario para evitar duplicados, y mostrar también el estado de los avisos propios resueltos. |
| Técnicos | Pueden ver avisos y cambiar su estado. El código actual registra la asignación al actualizar el estado. | Separar «Asignármela» de «Empezar». Mostrar la asignación a ambos técnicos y ordenar por prioridad, con el aviso más antiguo primero en caso de empate. Registrar el arreglo y los materiales al resolver. |
| Administración | El administrador puede iniciar sesión y abrir su panel. | Añadir el formulario de alta de profesores y técnicos, con nombre, correo, rol y contraseña inicial. |

## El recorrido previsto para la V1

1. Una profesora abre «Nueva incidencia». Revisa los avisos activos y, si la avería aún no figura, rellena asunto, descripción, ubicación y prioridad.
2. Los técnicos ven el aviso **Abierto** y **Sin asignar**. El orden es crítica, alta, media y baja. A igual prioridad, aparece primero el más antiguo.
3. Un técnico pulsa **Asignármela**. Ambos técnicos ven quién lo atiende. El estado sigue **Abierta** hasta que el técnico pulsa **Empezar**.
4. Mientras se trabaja o se espera un repuesto, el aviso sigue **En proceso**. Para pasarlo a **Resuelta**, el técnico describe el arreglo e indica qué materiales usó o marca **No he utilizado materiales**. La profesora ve el estado Resuelta en su panel.

## Tu primera prueba

Sigue la [guía de instalación](instalacion.md) para arrancar Laragon, preparar MySQL y abrir la pantalla de inicio de sesión. Usa cuentas y datos ficticios.

1. Entra como profesora y registra «Proyector sin imagen» con prioridad alta.
2. Entra como técnico y comprueba que aparece el aviso.
3. Cambia su estado a **En proceso** y comprueba que el cambio sigue visible al recargar la página.

Este ejercicio comprueba el recorrido básico que ya existe. Consulta el [registro de pruebas](pruebas/pruebas.md) para ver en qué entorno se ejecutó cada comprobación y cuáles quedan pendientes.

## Próxima tarea y mejoras posteriores

**Próxima tarea de la V1.** Conectar «Aula o ubicación» con MySQL y mostrar ese dato en el panel técnico. El campo ya aparece en el formulario local y el esquema nuevo está preparado por separado.

| Mejora posterior a la V1 | Qué aporta |
|---|---|
| Avisos por correo | Informa al técnico de una avería nueva sin esperar a que abra el panel. |
| Filtro por prioridad | Permite ver, por ejemplo, solo los avisos críticos. |
| Más acciones de administración | Amplía el panel cuando el equipo decida qué tareas necesita además del alta de cuentas. |

Para profundizar, consulta [Funcionamiento](funcionamiento.md) y [Base de datos](base-de-datos/base-de-datos.md).
