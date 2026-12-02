<?php
session_start();

if (!isset($_SESSION['rol'] )|| $_SESSION['rol'] !== 'tecnico'){
    header("Location: index.php");
    exit;
}


require_once "../proceso/conexion_bd.php";

$estados_validos = ["abierta", "en_proceso", "resuelta"];
$prioridades_validas = ["baja", "media", "alta", "critica"];



if (isset($_GET["prioridad"])) {
    $prioridad = $_GET["prioridad"];
    if (!in_array($prioridad, $prioridades_validas, true)) {
        $prioridad = "critica";
    }

    $titulo_filtro = "prioridad: " . $prioridad;
    $sql = "SELECT id, asunto, prioridad, estado, fecha_creacion
            FROM incidencias
            WHERE prioridad = :prioridad
            ORDER BY fecha_creacion DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([":prioridad" => $prioridad]);
} else {
    $estado = $_GET["estado"] ?? "abierta";
    if (!in_array($estado, $estados_validos, true)) {
        $estado = "abierta";
    }

    $titulo_filtro = "estado: " . $estado;
    $sql = "SELECT id, asunto, prioridad, estado, fecha_creacion
            FROM incidencias
            WHERE estado = :estado
            ORDER BY fecha_creacion DESC";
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
    <title>Listado de incidencias - <?= htmlspecialchars($titulo_filtro) ?></title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
    <h1>Incidencias en estado <?= htmlspecialchars($titulo_filtro) ?></h1>

    <a href="dashboard_tecnico.php">Volver al panel</a>

    <?php 
        if (empty($incidencias)): ?>
        <p>No hay incidencias en este estado.</p>

    <?php else: ?>
        
        <table border="1" >

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Asunto</th>
                    <th>Prioridad</th>
                    <th>Estado</th>
                    <th>Fecha de creacion</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($incidencias as $incidencia): ?>
                <tr>
                    <td><?= htmlspecialchars($incidencia["id"]) ?></td>
                    <td><?= htmlspecialchars($incidencia["asunto"]) ?></td>
                    <td><?= htmlspecialchars($incidencia["prioridad"]) ?></td>
                    <td><?= htmlspecialchars($incidencia["estado"]) ?></td>
                    <td><?= htmlspecialchars($incidencia["fecha_creacion"]) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>

        </table>
    <?php endif; ?>              
</body>
</html>