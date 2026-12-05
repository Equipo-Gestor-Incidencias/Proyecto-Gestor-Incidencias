# Base de datos

![Diagrama de las tablas usuarios e incidencias de TicketDesk](diagrama-base-de-datos.png)

[Esquema SQL de la primera versión](../../app_prueba/database/schema-v1.sql)

La tabla `usuarios` guarda las cuentas de los tres roles. La tabla `incidencias` guarda los avisos. `id_profesor` e `id_tecnico` apuntan a `usuarios.id`. Un usuario puede estar asociado a varios avisos y cada aviso admite como máximo un profesor y un técnico. El técnico puede quedar vacío mientras el aviso esté sin asignar.

## Datos añadidos para la primera versión

| Columna de incidencias | Para qué sirve |
|---|---|
| `ubicacion` | Guarda el aula o lugar de la avería. Es obligatoria y debe contener texto. |
| `arreglo_realizado` | Guarda la descripción del arreglo. Es obligatoria al resolver el aviso. |
| `materiales_utilizados` | Guarda los materiales empleados cuando se han utilizado. |
| `sin_materiales` | Guarda la confirmación de que el técnico no utilizó materiales. |

Para resolver un aviso, el esquema exige un arreglo escrito y una de dos opciones: anotar los materiales o marcar que no se utilizaron. La asignación y el estado son datos separados, por lo que un aviso asignado puede seguir abierto. El panel docente muestra el estado, mientras que el detalle del arreglo y los materiales queda para el equipo técnico. Esa visibilidad se controla en PHP.

## Qué archivo usar

| Archivo | Uso |
|---|---|
| [schema.sql](../../app_prueba/database/schema.sql) | Esquema compatible con el código actual. |
| [schema-v1.sql](../../app_prueba/database/schema-v1.sql) | Esquema nuevo para una base vacía, con los requisitos de la primera versión. |
| [001_add_admin_role.sql](../../app_prueba/database/migrations/001_add_admin_role.sql) | Habilita el rol administrador en una base anterior que ya tiene las tablas. |

Antes de usar el esquema nuevo con la aplicación, el formulario y el proceso de guardado de PHP deben enviar la ubicación. Si se incorporan los cambios a una base con incidencias existentes, hará falta una migración que conserve los avisos y determine su ubicación.
