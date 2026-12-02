<?php
session_start();

if (!isset($_SESSION['id_usuario'], $_SESSION['rol'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi perfil</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>

<body class="areas">
    <?php include("../reutilizable/header.php"); ?>

    <aside class="aside">
        <?php include("../reutilizable/menu_lateral.php"); ?>
    </aside>

    <main class="main">
        <h1>Mi perfil</h1>

        <p>
            <strong>Nombre:</strong>
            <?= htmlspecialchars($_SESSION['nombre'] ?? 'No disponible') ?>
        </p>

        <p>
            <strong>Email:</strong>
            <?= htmlspecialchars($_SESSION['email'] ?? 'No disponible') ?>
        </p>

        <p>
            <strong>Rol:</strong>
            <?= htmlspecialchars($_SESSION['rol']) ?>
        </p>
    </main>

    <footer class="footer">
        <?php include("../reutilizable/footer.php"); ?>
    </footer>
</body>
</html>