<?php
session_start();

//vaciar las variables de la sesion
$_SESSION = [];

//borrar las cookies de la sesion
if(ini_get('session.use_cookies')){
    $p = session_get_cookie_params();
    setcookie(session_name(),'',time() -1,
    $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}

//destruir la sesion
session_destroy();

//redirigir al login
header("Location: ../vista/index.php");
exit;