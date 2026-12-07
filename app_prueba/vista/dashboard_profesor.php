<?php
session_start();

// Comprobamos que haya sesión activa y que el rol sea profesor
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'profesor') {
    header("Location: ../vista/index.php");
    exit;
}
require_once("../proceso/conexion_bd.php");

$id_profesor = $_SESSION['id_usuario'] ?? $_SESSION['id_profesor'] ?? 0;

// 1) Tickets activos del profesor (abierta o en_proceso)
$sqlActivos = "SELECT id, asunto, ubicacion, prioridad, estado, fecha_creacion 
               FROM incidencias
               WHERE id_profesor = :id_profesor AND estado != 'resuelta'
               ORDER BY fecha_creacion DESC";

$stmtActivos = $pdo->prepare($sqlActivos);
$stmtActivos->execute([':id_profesor' => $id_profesor]);
$incidenciasActivas = $stmtActivos->fetchAll();

// 2) Tickets resueltos del profesor
$sqlResueltos = "SELECT id, asunto, ubicacion, prioridad, fecha_creacion, arreglo_realizado, materiales_utilizados, sin_materiales
                 FROM incidencias
                 WHERE id_profesor = :id_profesor AND estado = 'resuelta'
                 ORDER BY fecha_creacion DESC";

$stmtResueltos = $pdo->prepare($sqlResueltos);
$stmtResueltos->execute([':id_profesor' => $id_profesor]);
$incidenciasResueltas = $stmtResueltos->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Profesor</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body class="areas">
    <?php include("../reutilizable/header.php"); ?>
    <aside class="aside"><?php include("../reutilizable/menu_lateral.php"); ?></aside>
    <main class="main">
        <div class="contenido-panel-profesor">
            <div class="contenedor_ticket_activos">
                <h2>Mis tickets activos</h2>
                <a class="boton_nueva_incidencia boton" href="nueva_incidencia.php">Nueva incidencia</a>
            </div>
            <div class="bloque-tabla" style="margin-bottom: 40px;">
                <table class="tabla">
                    <thead>
                        <tr><th>id</th><th>DETALLE</th><th>UBICACION</th><th>PRIORIDAD</th><th>ESTADO</th><th>FECHA DE CREACION</th></tr>
                    </thead>
                    <tbody>
                        <?php if (empty($incidenciasActivas)): ?>
                            <tr>
                                <td colspan="6" style="text-align: center;">No tienes incidencias activas actualmente.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($incidenciasActivas as $incidencia): ?>
                                <tr>
                                    <td><?= htmlspecialchars($incidencia['id']) ?></td>
                                    <td><?= htmlspecialchars($incidencia['asunto']) ?></td>
                                    <td><?= htmlspecialchars($incidencia['ubicacion'] ?? 'Sin especificar') ?></td>
                                    <td><?= htmlspecialchars($incidencia['prioridad']) ?></td>
                                    <td><?= htmlspecialchars($incidencia['estado']) ?></td>
                                    <td><?= htmlspecialchars($incidencia['fecha_creacion']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="contenedor_ticket_activos">
                <h2>Mis tickets resueltos</h2>
            </div>
            <div class="bloque-tabla">
                <table class="tabla">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>DETALLE</th>
                            <th>UBICACIÓN</th>
                            <th>ARREGLO REALIZADO</th>
                            <th>MATERIALES</th>
                            <th>FECHA</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($incidenciasResueltas)): ?>
                            <tr>
                                <td colspan="6" style="text-align: center;">Aún no tienes incidencias resueltas.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($incidenciasResueltas as $resuelta): ?>
                                <tr>
                                    <td><?= htmlspecialchars($resuelta['id']) ?></td>
                                    <td><?= htmlspecialchars($resuelta['asunto']) ?></td>
                                    <td><?= htmlspecialchars($resuelta['ubicacion'] ?? 'Sin especificar') ?></td>
                                    <td><?= htmlspecialchars($resuelta['arreglo_realizado'] ?? 'Pendiente de detalle') ?></td>
                                    <td>
                                        <?php
                                        if (!empty($resuelta['sin_materiales'])) {
                                            echo "Sin materiales";
                                        } else {
                                            echo htmlspecialchars($resuelta['materiales_utilizados'] ?? 'No especificado');
                                        }
                                        ?>
                                    </td>
                                    <td><?= htmlspecialchars($resuelta['fecha_creacion']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
    <footer class="footer"><?php include("../reutilizable/footer.php"); ?></footer>
</body>
</html>