<header class="header">
    <h1>Panel de Control - Instituto</h1>
    <nav class="navegador">
        <?php  if (isset($_SESSION['rol']) && $_SESSION['rol'] === "tecnico"):?>
            <a href="../vista/dashboard_tecnico.php">Inicio</a> |
        <?php else: ?>
            <a href="../vista/dashboard_profesor.php">Inicio</a> |
        <?php endif;?>
            <a href="perfil.php">Mi Perfil</a> |
        <a href="../proceso/proceso_logout.php">Cerrar Sesión</a>
    </nav>
</header>



