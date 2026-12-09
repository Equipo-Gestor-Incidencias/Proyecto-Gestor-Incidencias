<?php
session_start();

if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'tecnico') {
    header("Location: index.php");
    exit;
}


require_once "../proceso/conexion_bd.php";

$estados_validos = ["abierta", "en_proceso", "resuelta"];
$prioridades_validas = ["baja", "media", "alta", "critica"];

$estados_legibles = [
    "abierta" => "Abierta",
    "en_proceso" => "En proceso",
    "resuelta" => "Resuelta"
];

$prioridades_legibles = [
    "baja" => "Baja",
    "media" => "Media",
    "alta" => "Alta",
    "critica" => "Crítica"
];

$orderBy = "FIELD(i.prioridad, 'critica', 'alta', 'media', 'baja'), i.fecha_creacion ASC, i.id ASC";

if (isset($_GET["prioridad"])) {
    $prioridad = $_GET["prioridad"];
    if (!in_array($prioridad, $prioridades_validas, true)) {
        $prioridad = "critica";
    }

    $titulo_filtro = "Incidencias con prioridad " . $prioridades_legibles[$prioridad];
    $sql = "SELECT i.id, i.asunto, i.ubicacion, i.prioridad, i.estado, i.fecha_creacion, i.id_tecnico, u.nombre AS nombre_tecnico
            FROM incidencias i
            LEFT JOIN usuarios u ON i.id_tecnico = u.id
            WHERE i.prioridad = :prioridad
            ORDER BY $orderBy";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([":prioridad" => $prioridad]);
} else {
    $estado = $_GET["estado"] ?? "abierta";
    if (!in_array($estado, $estados_validos, true)) {
        $estado = "abierta";
    }

    $titulo_filtro = "Incidencias en estado " . $estados_legibles[$estado];
    $sql = "SELECT i.id, i.asunto, i.ubicacion, i.prioridad, i.estado, i.fecha_creacion, i.id_tecnico, u.nombre AS nombre_tecnico
            FROM incidencias i
            LEFT JOIN usuarios u ON i.id_tecnico = u.id
            WHERE i.estado = :estado
            ORDER BY $orderBy";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([":estado" => $estado]);
}

$incidencias = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titulo_filtro) ?></title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>

<body class="areas">
    <?php include("../reutilizable/header.php"); ?>

    <aside class="aside">
        <?php include("../reutilizable/menu_lateral.php"); ?>
    </aside>

    <main class="main">
        <h1 class="centrar"><?= htmlspecialchars($titulo_filtro) ?></h1>

        <?php if (empty($incidencias)): ?>
            <p class="centrar">No hay incidencias en este estado.</p>
        <?php else: ?>
            <div class="bloque-tabla-incidencias">
                <table class="tabla-incidencias">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Asunto</th>
                            <th>Ubicación</th>
                            <th>Prioridad</th>
                            <th>Estado</th>
                            <th>Técnico asignado</th>
                            <th>Fecha de creación</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($incidencias as $incidencia): ?>
                            <tr>
                                <td><?= htmlspecialchars($incidencia["id"]) ?></td>
                                <td><?= htmlspecialchars($incidencia["asunto"]) ?></td>
                                <td><?= htmlspecialchars($incidencia["ubicacion"] ?? 'Sin especificar') ?></td>
                                <td><?= htmlspecialchars($prioridades_legibles[$incidencia["prioridad"]] ?? $incidencia["prioridad"]) ?></td>
                                <td><?= htmlspecialchars($estados_legibles[$incidencia["estado"]] ?? $incidencia["estado"]) ?></td>
                                <td><?= htmlspecialchars(!empty($incidencia["nombre_tecnico"]) ? $incidencia["nombre_tecnico"] : 'Sin asignar') ?></td>
                                <td><?= htmlspecialchars($incidencia["fecha_creacion"]) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>

                </table>
            </div>
        <?php endif; ?>
    </main>

    <footer class="footer">
        <?php include("../reutilizable/footer.php"); ?>
    </footer>
</body>

</html>