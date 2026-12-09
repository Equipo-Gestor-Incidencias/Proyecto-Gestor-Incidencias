<?php
session_start();

// comprobamos que haya sesion activa y que el rol sea el de tecnico
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'tecnico') {
    header("location: ../vista/index.php");
    exit;
}
require_once("../proceso/conexion_bd.php");


//ordenar segun select
$ordenar = $_GET['ordenar'] ?? '';

switch ($ordenar) {
    case 'id':
        $orderBy = 'i.id ASC';
        break;
    case 'estado':
        $orderBy = "FIELD(i.estado, 'abierta', 'en_proceso', 'resuelta'), i.fecha_creacion ASC, i.id ASC";
        break;
    case 'prioridad':
        $orderBy = "FIELD(i.prioridad, 'critica', 'alta', 'media', 'baja'), i.fecha_creacion ASC, i.id ASC";
        break;
    case 'fecha':
        $orderBy = 'i.fecha_creacion DESC, i.id DESC';
        break;
    default:
        $orderBy = "FIELD(i.prioridad, 'critica', 'alta', 'media', 'baja'), i.fecha_creacion ASC, i.id ASC";
        break;
}


//consultas para la tabla de incidencias
$sql = "SELECT i.id, i.asunto, i.ubicacion, i.prioridad, i.estado, i.fecha_creacion, i.id_tecnico, u.nombre AS nombre_tecnico
        FROM incidencias i
        LEFT JOIN usuarios u ON i.id_tecnico = u.id
        ORDER BY $orderBy";
$stmt = $pdo->query($sql);
$incidencias =$stmt->fetchAll();

?>


<?php
// consultas a la base de datos para las tarjetas 
$sqlAbiertos = "SELECT COUNT(*) FROM incidencias WHERE estado = 'abierta'";
$totalAbiertos = $pdo->query($sqlAbiertos)->fetchColumn();

$sqlProgreso = "SELECT COUNT(*) FROM incidencias WHERE estado = 'en_proceso'";
$totalProgreso = $pdo->query($sqlProgreso)->fetchColumn();

$sqlResueltos = "SELECT COUNT(*) FROM incidencias WHERE estado = 'resuelta'";
$totalResueltos = $pdo->query($sqlResueltos)->fetchColumn();

$sqlCriticos = "SELECT COUNT(*) FROM incidencias WHERE prioridad = 'critica'";
$totalCriticos = $pdo->query($sqlCriticos)->fetchColumn();

?>



<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Tecnico</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>

<body class="areas">
     <?php include("../reutilizable/header.php"); ?>
    <aside class="aside"><?php include("../reutilizable/menu_lateral.php"); ?></aside>


    <main class="main">
        <h2>DASHBOARD TECNICO</h2>
        <div class="contenedor-tecnico">
            <section class="tarjetas">
                <div class="tarjeta">
                    <a href="listado_incidencias.php?estado=abierta">
                        <h3>Tikets abiertos</h3>
                        <p><?= $totalAbiertos ?></p>
                    </a>
                </div>
                <div class="tarjeta">
                    <a href="listado_incidencias.php?estado=en_proceso">
                        <h3>Ticket En Progreso</h3>
                        <p><?= $totalProgreso ?></p>
                    </a>
                </div>
                <div class="tarjeta">
                    <a href="listado_incidencias.php?estado=resuelta">
                        <h3>Ticket Resueltos</h3>
                        <p><?= $totalResueltos ?></p>
                    </a>
                </div>
                <div class="tarjeta">
                    <a href="listado_incidencias.php?prioridad=critica">
                        <h3>Tikets criticos</h3>
                        <p style="color: red;"><?= $totalCriticos ?></p>
                    </a>
                </div>
            </section>
            <hr>
            <section>
                <div class="ticket-recientes">
                    <h2>Tickets Recientes</h2>
                    <form method="GET" action="" class="caja-opcion">
                        <select name="ordenar" onchange="this.form.submit()">
                            <option value="">Ordenar por</option>
                            <option value="id" <?= $ordenar === 'id' ? 'selected' : '' ?>>ID</option>
                            <option value="estado" <?= $ordenar === 'estado' ? 'selected' : '' ?>>Estado</option>
                            <option value="prioridad" <?= $ordenar === 'prioridad' ? 'selected' : '' ?>>Prioridad</option>
                            <option value="fecha" <?= $ordenar === 'fecha' ? 'selected' : '' ?>>Fecha</option>
                        </select>
                    </form>
                </div>
                <div class="bloque-tabla">
                    <table class="tabla">
                        <thead>
                            <tr>
                                <th>ID tickets</th>
                                <th>Asunto</th>
                                <th>Ubicación</th>
                                <th>Prioridad</th>
                                <th>Estado</th>
                                <th>Técnico asignado</th>
                                <th>Fecha de creacion</th>
                                <th>Actualizar Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($incidencias as$incidencia): ?>
                                <tr>
                                    <td><?= htmlspecialchars($incidencia['id']) ?></td>
                                    <td><?= htmlspecialchars($incidencia['asunto']) ?></td>
                                    <td><?= htmlspecialchars($incidencia['ubicacion'] ?? 'Sin especificar') ?></td>
                                    <td><?= htmlspecialchars($incidencia['prioridad']) ?></td>
                                    <td><?= htmlspecialchars($incidencia['estado']) ?></td>
                                    <td><?= htmlspecialchars(!empty($incidencia['nombre_tecnico']) ?$incidencia['nombre_tecnico'] : 'Sin asignar') ?></td>
                                    <td><?= htmlspecialchars($incidencia['fecha_creacion']) ?></td>
                                    <td>
                                        <form action="../proceso/cambiar_estado_incidencia.php" method="POST">
                                           <input type="hidden" name="id" value="<?= (int) $incidencia['id'] ?>">
                                        <select name="estado">
                                            <option value="abierta" <?= $incidencia['estado'] === 'abierta' ? 'selected' : '' ?>>abierta</option>
                                            <option value="en_proceso" <?= $incidencia['estado'] === 'en_proceso' ? 'selected' : '' ?>>en_proceso</option>
                                            <option value="resuelta" <?= $incidencia['estado'] === 'resuelta' ? 'selected' : '' ?>>resuelta</option>
                                        </select>
                                        <button class="boton" type="submit">Guardar</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>

        </div>


    </main>

    <footer class="footer"><?php include("../reutilizable/footer.php"); ?></footer>
</body>

</html>