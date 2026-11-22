<?php
session_start();

// 1) iniciar sesión y comprobar que el usuario esté logueado

if (!isset($_SESSION["id_usuario"]) || $_SERVER["REQUEST_METHOD"]!== "POST") {
    header("Location: ../vista/nueva_incidencia.php");
    exit;
}




//2) recoger y validar los datos que llegan por POST desde el formulario 

$descripcion = trim($_POST["descripcion"] ?? "");
$prioridad = trim($_POST["prioridad"] ?? "");
$id_profesor = $_SESSION["id_profesor"];
$asunto = trim($_POST["asunto"] ?? ""); 


if ($descripcion === "" || $prioridad === "") {
    header("Location: ../vista/dashboard_profesor.php?error=campos_vacios");
    exit;
}



// 3) conectar a la base de datos con PDO y ejecutar un INSERT usando consultas preparadas 

require_once "conexion_bd.php";

$sql = "INSERT INTO incidencias (id_profesor,asunto, descripcion, prioridad)
        VALUES (:id_profesor, :asunto, :descripcion, :prioridad)";

$stmt = $pdo->prepare($sql);
$stmt->execute ([
    ":id_profesor" => $id_profesor,
    ":asunto"      => $asunto,  
    ":descripcion" => $descripcion,
    ":prioridad"   => $prioridad
]);


// 4) redirigir de vuelta al panel del profesor.

header("Location: ../vista/dashboard_profesor.php?incidencia=guardada");
exit;