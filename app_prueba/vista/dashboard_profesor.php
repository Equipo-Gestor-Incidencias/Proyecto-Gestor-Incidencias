<?php
session_start();

// comprobamos que haya sesion activa y que el rol sea el de tecnico
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'profesor') {
    header("location: ../vista/index.php");
    exit;
}
require_once("../proceso/conexion_bd.php");

$id_profesor = $_SESSION['id_usuario'] ?? $_SESSION['id_profesor'] ?? 0;

$sql = "SELECT id, asunto, prioridad, estado, fecha_creacion 
        FROM incidencias
        WHERE id_profesor = :id_profesor
            AND estado IN ('abierta', 'en_proceso')
        ORDER BY fecha_creacion DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([':id_profesor' => $id_profesor]);
$incidencias = $stmt->fetchAll();




?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Profesor</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body class="areas">
    <header class="header"><?php include("../reutilizable/header.php"); ?></header>
    <aside class="aside"><?php include("../reutilizable/menu_lateral.php"); ?></aside>
    <main class="main">
        <div class="contenedor_ticket_activos">
            <h1>Mis ticket activos</h1>
            <a class="boton_nueva_incidencia" href="nueva_incidencia.php">Nueva incidencia</a>
        </div>
        <div class="bloque-tabla">
            <table class="tabla">
                <thead>
                    <tr><th>id</th><th>DETALLE</th><th>PRIORIDAD</th><th>ESTADO</th><tr>FECHA DE CREACION</tr>
                </thead>
                
                <tbody>
                    <?php foreach ($incidencias as $incidencia): ?>
                            <tr>
                                <td><?= htmlspecialchars($incidencia ['id']) ?></td>
                                <td><?= htmlspecialchars($incidencia ['asunto']) ?></td>
                                <td><?= htmlspecialchars($incidencia ['prioridad']) ?></td>
                                <td><?= htmlspecialchars($incidencia ['estado']) ?></td>
                                <td><?= htmlspecialchars($incidencia ['fecha_creacion']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                </tbody>
                
                
            </table>
        </div>



</main>
    <footer class="footer"><?php include("../reutilizable/footer.php"); ?></footer>
</body>
</html>