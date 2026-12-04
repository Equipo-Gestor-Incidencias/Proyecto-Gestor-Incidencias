<?php
session_start();

if (($_SESSION["rol"] ?? null) !== "admin") {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de administración</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
    <header class="header">
        <h1>Panel de administración</h1>
        <nav class="navegador">
            <a href="../proceso/proceso_logout.php">Cerrar sesión</a>
        </nav>
    </header>
    <main class="main">
        <p>Sesión iniciada como <?= htmlspecialchars($_SESSION["nombre"], ENT_QUOTES, "UTF-8") ?>.</p>
    </main>
</body>
</html>
