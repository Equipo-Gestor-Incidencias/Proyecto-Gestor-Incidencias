# Pruebas del gestor

## Resultados comprobados

| Prueba | Resultado | Entorno |
|---|---|---|
| Sintaxis PHP | Los 14 archivos de `649941f` pasaron `php -l`. Los tres archivos PHP del cambio de administrador también pasaron. | PHP 8.3 |
| Login de profesora y técnico | Cada cuenta abrió el panel correspondiente. Una contraseña incorrecta devolvió un error. | Copia temporal de `649941f` con SQLite y datos ficticios |
| Creación de incidencia | La incidencia se guardó asociada a la profesora y apareció en los dos paneles. | Misma copia temporal |
| Cambio de estado | El cambio a `en_proceso` guardó el estado y la asignación al técnico. | Misma copia temporal |
| Cierre de sesión | Al intentar reabrir el panel, se volvió al login. | Misma copia temporal |
| Acceso al panel de administración | El panel abrió con sesión de administrador. Las sesiones de profesor y técnico, y una visita sin sesión, fueron al login. | Copia temporal del cambio de administrador con SQLite |
| Migración y login de administrador | MySQL aceptó el rol `admin`. El login con la cuenta local redirigió al panel y el panel respondió correctamente. | MySQL de Laragon y PHP 8.3 |

## Próxima ejecución

- [ ] Repetir el flujo completo de profesora y técnico con una base MySQL de prueba.
- [ ] Comprobar los casos de campos obligatorios y prioridad inválida.
- [ ] Comprobar los permisos de cada panel con los tres roles.
- [ ] Revisar el formulario y los paneles en una ventana estrecha y con el teclado.

Para registrar una prueba, anota la rama o commit, el entorno, los datos iniciales, los pasos, el resultado esperado y el resultado real. Marca el caso como aprobado, fallido, bloqueado o pendiente.
