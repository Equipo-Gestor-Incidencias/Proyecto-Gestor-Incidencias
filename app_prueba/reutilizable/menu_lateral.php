

<!-- menu_lateral.php -->


<aside class="sidebar">
    <div>
        <h3>Menú Principal</h3>
        <ul>
        

            <!-- Si el usuario logueado es profesor -->
            <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] == 'profesor'): ?>
                 <li><a href="dashboard_profesor.php">Inicio</a></li>
                <li><a href="nueva_incidencia.php">Crear Incidencia</a></li>
                <li><a href="dashboard_profesor.php">Mis incidencias</a></li>
            <?php endif; ?>

            <!-- Si el usuario logueado es técnico -->
            <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] == 'tecnico'): ?>
                <li><a href="dashboard_tecnico.php">Inicio</a></li>
                <li><a href="nueva_incidencia.php">Crear Incidencia</a></li>
                <li><a href="dashboard_tecnico.php">Todas las incidencias</a></li>
                <li><a href="listado_incidencias.php?estado=resuelta">Incidencias resueltas</a></li>
                <li><a href="listado_incidencias.php?estado=en_proceso">Incidencias en proceso</a></li>
            <?php endif; ?>
        </ul>
    </div>
    <div>
        <ul>
            <li><a href="../vista/perfil.php">Mi perfil</a></li>
            <li><a href="../proceso/proceso_logout.php">Cerrar Sesión</a></li>
        </ul>
    </div>

</aside>