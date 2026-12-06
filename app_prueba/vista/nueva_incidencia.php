<?php
session_start();

// Comprobamos que haya sesión activa y que el rol sea profesor o técnico
if (!isset($_SESSION['rol']) || !in_array($_SESSION['rol'], ['tecnico', 'profesor'])) {
    header("Location: ../vista/index.php");
    exit;
}

require_once("../proceso/conexion_bd.php");

// Lista cerrada de ubicaciones del instituto (1ºA a 4ºC + dependencias)
$ubicacionesInstituto = [
    "Aula 1º A",
    "Aula 1º B",
    "Aula 1º C",
    "Aula 2º A",
    "Aula 2º B",
    "Aula 2º C",
    "Aula 3º A",
    "Aula 3º B",
    "Aula 3º C",
    "Aula 4º A",
    "Aula 4º B",
    "Aula 4º C",
    "Aula de Informática 1",
    "Aula de Informática 2",
    "Sala de Profesores",
    "Secretaría",
    "Biblioteca",
    "Salón de Actos",
    "Conserjería"
];

// Consultamos todos los avisos activos del centro
$sqlActivas = "SELECT id, asunto, ubicacion, prioridad, estado, fecha_creacion
               FROM incidencias
               WHERE estado IN ('abierta', 'en_proceso')
               ORDER BY fecha_creacion DESC";
$stmtActivas = $pdo->query($sqlActivas);
$incidenciasActivas = $stmtActivas->fetchAll(PDO::FETCH_ASSOC);

// Recuperamos el borrador si hubo algún error de validación previo
$borrador = $_SESSION['borrador_incidencia'] ?? [];
unset($_SESSION['borrador_incidencia']);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Incidencia</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <style>
        .layout-incidencia {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            justify-content: center;
            align-items: flex-start;
            margin-top: 20px;
        }
        .panel-avisos-ubicacion {
            flex: 1 1 360px;
            max-width: 500px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.06);
        }
        .alerta-duplicado {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            color: #92400e;
            padding: 10px 12px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 0.95rem;
        }
        .sin-duplicados {
            background: #ecfdf5;
            border-left: 4px solid #10b981;
            color: #065f46;
            padding: 10px 12px;
            border-radius: 6px;
            font-size: 0.95rem;
        }
        .tarjeta-aviso {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 10px;
            background: #f8fafc;
        }
    </style>
</head>

<body class="areas">
    <header class="header"><?php include("../reutilizable/header.php"); ?></header>
    <aside class="aside"><?php include("../reutilizable/menu_lateral.php"); ?></aside>

    <main class="main">
        <h1 style="text-align: center;">Formulario Nueva Incidencia</h1>

        <?php if (isset($_GET['error']) && $_GET['error'] === 'campos_vacios'): ?>
            <p style="color: #b00020; text-align: center; font-weight: bold;">Por favor, completa todos los campos obligatorios.</p>
        <?php endif; ?>

        <div class="layout-incidencia">
            <!-- Columna izquierda: Formulario -->
            <div class="contenedor_nueva_incidencia" style="margin: 0;">
                <form class="form_incidencia" method="POST" action="../proceso/guardar_incidencia.php">
                    <label class="label_incidencia" for="ubicacion">Ubicación</label>
                    <select name="ubicacion" id="ubicacion" required>
                        <option value="">Selecciona una ubicación</option>
                        <?php foreach ($ubicacionesInstituto as $ubi): ?>
                            <option value="<?= htmlspecialchars($ubi) ?>" <?= (($borrador['ubicacion'] ?? '') === $ubi) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($ubi) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label class="label_incidencia" for="asunto">Asunto</label>
                    <input type="text" name="asunto" id="asunto" required placeholder="Título del problema"
                           value="<?= htmlspecialchars($borrador['asunto'] ?? '') ?>">

                    <label class="label_incidencia" for="prioridad">Prioridad</label>
                    <select name="prioridad" id="prioridad" required>
                        <option value="">Selecciona una prioridad</option>
                        <option value="baja" <?= (($borrador['prioridad'] ?? '') === 'baja') ? 'selected' : '' ?>>Baja</option>
                        <option value="media" <?= (($borrador['prioridad'] ?? '') === 'media') ? 'selected' : '' ?>>Media</option>
                        <option value="alta" <?= (($borrador['prioridad'] ?? '') === 'alta') ? 'selected' : '' ?>>Alta</option>
                        <option value="critica" <?= (($borrador['prioridad'] ?? '') === 'critica') ? 'selected' : '' ?>>Crítica</option>
                    </select>

                    <label class="label_incidencia" for="descripcion">Descripción detallada</label>
                    <textarea rows="8" cols="45" name="descripcion" id="descripcion" required placeholder="Descripción de la incidencia"><?= htmlspecialchars($borrador['descripcion'] ?? '') ?></textarea>

                    <button class="enviar" type="submit">Enviar</button>
                </form>
            </div>

            <!-- Columna derecha: Avisos dinámicos según la ubicación seleccionada -->
            <div class="panel-avisos-ubicacion">
                <h2 style="margin-top: 0;">Avisos en esta ubicación</h2>
                <div id="contenedor-avisos-dinamicos">
                    <p style="color: #64748b;">Selecciona una ubicación en el formulario para comprobar si ya existe alguna incidencia abierta en ese espacio.</p>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer"><?php include("../reutilizable/footer.php"); ?></footer>

    <script>
        // Pasamos las incidencias activas de PHP a JavaScript de forma segura
        const incidenciasActivas = <?= json_encode($incidenciasActivas, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
        const selectUbicacion = document.getElementById('ubicacion');
        const contenedorAvisos = document.getElementById('contenedor-avisos-dinamicos');

        function actualizarAvisosUbicacion() {
            const ubicacionElegida = selectUbicacion.value;

            if (!ubicacionElegida) {
                contenedorAvisos.innerHTML = '<p style="color: #64748b;">Selecciona una ubicación en el formulario para comprobar si ya existe alguna incidencia abierta en ese espacio.</p>';
                return;
            }

            const coincidencias = incidenciasActivas.filter(inc => inc.ubicacion === ubicacionElegida);

            if (coincidencias.length === 0) {
                contenedorAvisos.innerHTML = `
                    <div class="sin-duplicados">
                        No hay incidencias activas registradas en <strong>${ubicacionElegida}</strong>. Puedes crear el parte con normalidad.
                    </div>
                `;
                return;
            }

            let html = `
                <div class="alerta-duplicado">
                    Hay <strong>${coincidencias.length}</strong> incidencia(s) activa(s) en <strong>${ubicacionElegida}</strong>. Comprueba que no sea la misma antes de enviarla:
                </div>
            `;

            coincidencias.forEach(inc => {
                html += `
                    <div class="tarjeta-aviso">
                        <strong>#${inc.id} - ${inc.asunto}</strong><br>
                        <small>Estado: <b>${inc.estado}</b> | Prioridad: ${inc.prioridad}</small><br>
                        <small style="color: #64748b;">Fecha: ${inc.fecha_creacion}</small>
                    </div>
                `;
            });

            contenedorAvisos.innerHTML = html;
        }

        selectUbicacion.addEventListener('change', actualizarAvisosUbicacion);
        actualizarAvisosUbicacion();
    </script>
</body>

</html>