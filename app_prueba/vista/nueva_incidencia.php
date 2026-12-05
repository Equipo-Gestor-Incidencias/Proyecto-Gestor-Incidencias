<?php
session_start();

// comprobamos que haya sesion activa y que el rol sea el de tecnico
if (!isset($_SESSION['rol']) || !in_array($_SESSION['rol'], ['tecnico', 'profesor'])){
    header(("Location: ../vista/index.php"));
    exit;
}


require_once("../proceso/conexion_bd.php");

$borrador = $_SESSION["borrador_incidencia"] ?? [];
unset($_SESSION["borrador_incidencia"]);


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>

<body class="areas">
   <?php include("../reutilizable/header.php"); ?>
    <aside class="aside"><?php include("../reutilizable/menu_lateral.php"); ?></aside>

    <main class="main">
        <h1 style="text-align: center;">Formulario Nueva Incidencia</h1>
    <div class="contenedor_nueva_incidencia">
       
        <?php if (($_GET["error"] ?? "") === "ubicacion_invalida"): ?>
            <p role="alert">Indica el aula o la ubicación (máximo 150 caracteres).</p>
        <?php endif; ?>
        <form class="form_incidencia" method="POST" action="../proceso/guardar_incidencia.php">
            <label class="label_incidencia" for="asunto">Asunto</label>
            <input type="text" name="asunto" id="asunto" value="<?= htmlspecialchars($borrador["asunto"] ?? "", ENT_QUOTES, "UTF-8") ?>" required placeholder="titulo del problema">

            <label class="label_incidencia" for="prioridad">Prioridad</label>
            <select name="prioridad" id="prioridad" required>
                <option value="">Selecciona una prioridad</option>
                <option value="media" <?= ($borrador["prioridad"] ?? "") === "media" ? "selected" : "" ?>>Media</option>
                <option value="baja" <?= ($borrador["prioridad"] ?? "") === "baja" ? "selected" : "" ?>>Baja</option>
                <option value="critica" <?= ($borrador["prioridad"] ?? "") === "critica" ? "selected" : "" ?>>Critica</option>
                <option value="alta" <?= ($borrador["prioridad"] ?? "") === "alta" ? "selected" : "" ?>>Alta</option>
            </select>
            

            <label class="label_incidencia" for="descripcion">Descripcion detallada</label>
            <textarea rows="10" cols="50" type="textarea" name="descripcion" id="descripcion" required placeholder="descripcion de la incidencia"><?= htmlspecialchars($borrador["descripcion"] ?? "", ENT_QUOTES, "UTF-8") ?></textarea>

            <label class="label_incidencia" for="ubicacion">Aula o ubicación (obligatorio)</label>
            <input type="text" name="ubicacion" id="ubicacion" maxlength="150" required placeholder="Ejemplo: Aula 12">

            <label class="label_incidencia" for="ubicacion">Aula o ubicación (obligatorio)</label>
            <input type="text" name="ubicacion" id="ubicacion" maxlength="150" required placeholder="Ejemplo: Aula 12">

            <button class="enviar" type="submit">enviar</button>


        </form>

    </div>
    </main>

    <footer class="footer"><?php include("../reutilizable/footer.php"); ?></footer>
</body>

</html>